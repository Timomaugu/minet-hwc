<?php
/**
 * POST /hwc/claims_status
 * Mavuno -> Claims Hub claim status, screening and review updates.
 */

header("X-XSS-Protection: 1; mode=block");
ob_start();
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include_once("ds/db_connect.php");
include_once("hwc_api.php");

date_default_timezone_set("Africa/Nairobi");

function hwc_status_respond($code, $body) {
	http_response_code($code);
	echo json_encode($body);
	exit;
}

if (!isset($_SERVER['REQUEST_METHOD']) || strtoupper($_SERVER['REQUEST_METHOD']) !== 'POST') {
	hwc_status_respond(405, array('status' => 0, 'message' => 'Wrong Request Method used. Kindly use POST'));
}

$rawBody = file_get_contents('php://input');
$payload = json_decode($rawBody, true);
if (!is_array($payload) || json_last_error() !== JSON_ERROR_NONE) {
	hwc_status_respond(400, array('status' => 0, 'message' => 'Invalid JSON payload'));
}

$auth = hwc_authenticate($dbc);
if (!$auth['ok']) {
	hwc_log('claims_status auth rejected: ' . $auth['message']);
	hwc_status_respond($auth['code'], array('status' => 0, 'message' => $auth['message']));
}

$identity = isset($payload['unique_identifier']) ? trim((string) $payload['unique_identifier']) : '';
$rawHash = hwc_sha256($rawBody);

$inbound = hwc_inbound_begin($dbc, 'claims_status', $identity, $identity, $rawBody, $rawHash);
if ($inbound['duplicate']) {
	if ($inbound['result'] !== 'accepted') {
		// Replay the stored rejection/conflict instead of pretending success.
		$code = $inbound['http_code'] ? $inbound['http_code'] : 400;
		hwc_status_respond($code, array(
			'status' => 0,
			'message' => $inbound['message'],
			'claim_identity' => $identity,
			'duplicate' => true,
		));
	}
	$stateClaim = hwc_claim_by_identity($dbc, $identity);
	$current = $stateClaim ? hwc_state_reload($dbc, $stateClaim['idclaims']) : null;
	hwc_log("claims_status duplicate ignored for $identity");
	hwc_status_respond(200, array(
		'status' => 1,
		'message' => 'Record already Received',
		'claim_identity' => $identity,
		'claim_status' => $current ? $current['claim_status'] : null,
		'duplicate' => true,
	));
}

$result = hwc_claims_status_handle($dbc, $payload, $rawHash);
$http = (int) $result['http'];
$body = $result['body'];

if ($http === 200) {
	$logResult = 'accepted';
} elseif ($http === 409) {
	$logResult = 'conflict';
} elseif ($http === 400) {
	$logResult = 'rejected';
} else {
	$logResult = 'error';
}
hwc_inbound_finish($dbc, 'claims_status', $rawHash, $logResult, $http, isset($body['message']) ? $body['message'] : '', $identity);

hwc_status_respond($http, $body);
