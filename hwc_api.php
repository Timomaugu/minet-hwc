<?php
/**
 * HWC <-> Mavuno integration module.
 *
 * Owns:
 *   - bearer authentication for inbound calls
 *   - UTC parsing/formatting at the API boundary
 *   - hwc_claim_state load/apply
 *   - legacy claims.status synchronisation
 *   - the outbound workflow-status outbox and dispatcher
 *
 * The endpoint files and the legacy decision screens stay thin and call the
 * hwc_* helpers below. All timestamps are stored in UTC as DATETIME(3).
 */

require_once(__DIR__ . '/config/HwcIntegration.php');
// Defines hwc_mavuno_login() only; performs no network I/O at include time.
require_once(__DIR__ . '/hwc_mavuno_auth.php');

const HWC_REVIEW_VALUES = array('Approved', 'Returned', 'Deferred');
const HWC_INCIDENT_VALUES = array('Valid', 'Invalid', 'Test');
const HWC_PAYMENT_VALUES = array('NOT_PAID', 'PARTIALLY_PAID', 'FULLY_PAID');
const HWC_REVIEW_FIELDS = array('regional_review', 'kws_warden_review', 'claim_analyst_review', 'aie_review', 'ps_review', 'cfo_review', 'hoa_review');
const HWC_HUB_REVIEW_FIELDS = array('aie_review', 'ps_review', 'cfo_review', 'hoa_review');
const HWC_CLAIM_STATUSES = array(
	'PENDING_VO_ASSIGNMENT',
	'PENDING_DATA_COLLECTION',
	'PENDING_REGIONAL_REVIEW',
	'PENDING_KWS_WARDEN_REVIEW',
	'PENDING_CLAIM_ANALYST_REVIEW',
	'PENDING_AIE_REVIEW',
	'PENDING_PS_REVIEW',
	'PENDING_CFO_REVIEW',
	'PENDING_HOA_REVIEW',
	'DEFERRED',
	'APPROVED',
	'CLOSED',
);
// Statuses Mavuno is allowed to set on its own.
const HWC_MAVUNO_STATUSES = array(
	'PENDING_VO_ASSIGNMENT',
	'PENDING_DATA_COLLECTION',
	'PENDING_REGIONAL_REVIEW',
	'PENDING_KWS_WARDEN_REVIEW',
	'PENDING_CLAIM_ANALYST_REVIEW',
	'PENDING_AIE_REVIEW',
	'DEFERRED',
);

/* ------------------------------------------------------------------------- */
/* Small utilities                                                            */
/* ------------------------------------------------------------------------- */

function hwc_log($message) {
	$line = "[HWC] " . gmdate('Y-m-d H:i:s') . " " . $message . "\n";
	$path = __DIR__ . '/' . HWC_LOG_FILE;
	$dir = dirname($path);
	if (!is_dir($dir)) {
		@mkdir($dir, 0777, true);
	}
	@error_log($line, 3, $path);
}

function hwc_now_utc() {
	return hwc_utc_to_db(new DateTimeImmutable('now', new DateTimeZone('UTC')));
}

function hwc_utc_to_db($dt) {
	if (!$dt instanceof DateTimeImmutable) {
		return null;
	}
	return $dt->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s.v');
}

/**
 * Parse a required ISO-8601 value into a UTC DATETIME(3) string.
 * Returns array($ok, $value, $error). Null/empty input is accepted as null.
 */
function hwc_parse_ts($value) {
	if ($value === null) {
		return array(true, null, null);
	}
	if (!is_string($value)) {
		return array(false, null, 'timestamp must be a string');
	}
	$value = trim($value);
	if ($value === '') {
		return array(true, null, null);
	}
	if (!preg_match('/(Z|[+-]\d{2}:?\d{2})$/i', $value)) {
		return array(false, null, 'timestamp must be ISO 8601 UTC, for example 2026-10-15T06:00:00Z');
	}
	try {
		$dt = new DateTimeImmutable($value);
	} catch (Exception $e) {
		return array(false, null, 'timestamp is not a valid date');
	}
	return array(true, hwc_utc_to_db($dt), null);
}

function hwc_db_to_iso($value) {
	if ($value === null || $value === '') {
		return null;
	}
	try {
		$dt = new DateTimeImmutable($value, new DateTimeZone('UTC'));
	} catch (Exception $e) {
		return null;
	}
	return $dt->format('Y-m-d\TH:i:s\Z');
}

/**
 * Return a scalar string for legacy VARCHAR columns. The contract sends some
 * values (wild_animal_responsible, mitigation_measures_description, ...) either
 * as a single string or as a list, so normalise before trim()/escape/SQL.
 */
function hwc_text_value($value, $separator = ', ') {
	if (is_array($value)) {
		$parts = array();
		foreach ($value as $item) {
			if (!is_scalar($item) || $item === null) {
				continue;
			}
			$item = trim((string) $item);
			if ($item !== '') {
				$parts[] = $item;
			}
		}
		return implode($separator, $parts);
	}
	if (!is_scalar($value) || $value === null) {
		return '';
	}
	return trim((string) $value);
}

/**
 * Return a numeric string suitable for FLOAT/DECIMAL columns. Removes common
 * separators/currency decorations and falls back when the value is not numeric.
 */
function hwc_number_value($value, $fallback = '0') {
	$text = preg_replace('/[^0-9.\-]/', '', hwc_text_value($value, ''));
	if ($text === '' || !is_numeric($text)) {
		return (string) $fallback;
	}
	return $text;
}

function hwc_sql_value($dbc, $value) {
	if ($value === null || $value === '') {
		return 'NULL';
	}
	return "'" . mysqli_real_escape_string($dbc, (string) $value) . "'";
}

function hwc_sha256($raw) {
	return hash('sha256', (string) $raw);
}

function hwc_result($ok, $message, $extra = array()) {
	return array_merge(array('ok' => $ok, 'message' => $message), $extra);
}

function hwc_details_status($row) {
	if (isset($row['claim_status']) && $row['claim_status'] !== '') {
		return $row['claim_status'];
	}
	return isset($row['progress_status']) ? $row['progress_status'] : null;
}

function hwc_details_comment($row) {
	if (isset($row['claim_comments']) && $row['claim_comments'] !== '') {
		return $row['claim_comments'];
	}
	return isset($row['progress_comment']) ? $row['progress_comment'] : null;
}

/* ------------------------------------------------------------------------- */
/* Authentication                                                             */
/* ------------------------------------------------------------------------- */

function hwc_authorization_header() {
	$header = '';
	if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
		$header = trim($_SERVER['HTTP_AUTHORIZATION']);
	} elseif (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
		$header = trim($_SERVER['REDIRECT_HTTP_AUTHORIZATION']);
	} elseif (function_exists('getallheaders')) {
		$headers = getallheaders();
		if (isset($headers['Authorization'])) {
			$header = trim($headers['Authorization']);
		}
	}
	return $header;
}

function hwc_bearer_token() {
	$header = hwc_authorization_header();
	if ($header !== '' && stripos($header, 'Bearer ') === 0) {
		$header = trim(substr($header, 7));
	}
	return $header;
}

/**
 * Validate an inbound token against inter_tokens.
 * Returns array('ok'=>bool, 'code'=>int, 'message'=>string, 'username'=>string).
 */
function hwc_authenticate($dbc, $token = null) {
	$fromHeader = ($token === null);
	if ($fromHeader) {
		$token = hwc_bearer_token();
	}
	if ($token === '') {
		return hwc_result(false, 'Token Bearer Missing', array('code' => 401));
	}

	// get_token.php issues (and stores) tokens that already begin with "Bearer ".
	// hwc_bearer_token() strips one leading scheme, so a client sending the
	// stored value verbatim would otherwise be rejected. Accept both forms:
	// the normalised token and the raw Authorization header. Both must still
	// match a row in inter_tokens, so this does not weaken authentication.
	$candidates = array($token);
	if ($fromHeader) {
		$raw = hwc_authorization_header();
		if ($raw !== '' && $raw !== $token) {
			$candidates[] = $raw;
		}
	}

	$sql = "SELECT tokens, username, date_tok_created FROM inter_tokens WHERE tokens = ? LIMIT 1";
	$stmt = mysqli_prepare($dbc, $sql);
	if (!$stmt) {
		return hwc_result(false, 'Authentication unavailable', array('code' => 500));
	}

	$expired = false;
	foreach ($candidates as $candidate) {
		mysqli_stmt_bind_param($stmt, 's', $candidate);
		mysqli_stmt_execute($stmt);
		$res = mysqli_stmt_get_result($stmt);
		$row = $res ? mysqli_fetch_assoc($res) : null;
		if (!$row || !hash_equals((string) $row['tokens'], (string) $candidate)) {
			continue;
		}

		$created = strtotime($row['date_tok_created']);
		if ($created === false || $created < strtotime('-' . HWC_TOKEN_TTL_DAYS . ' days')) {
			$expired = true;
			continue;
		}
		mysqli_stmt_close($stmt);
		return hwc_result(true, 'OK', array('code' => 200, 'username' => $row['username']));
	}
	mysqli_stmt_close($stmt);

	if ($expired) {
		return hwc_result(false, 'Unauthorized. Token Expired', array('code' => 403));
	}
	return hwc_result(false, 'Unauthorized. Check token', array('code' => 403));
}

/* ------------------------------------------------------------------------- */
/* Claim / state access                                                       */
/* ------------------------------------------------------------------------- */

function hwc_claim_by_id($dbc, $claimId) {
	$claimId = (int) $claimId;
	if ($claimId < 1) {
		return null;
	}
	$q = mysqli_query($dbc, "SELECT * FROM claims WHERE idclaims = $claimId LIMIT 1");
	return $q ? mysqli_fetch_assoc($q) : null;
}

/**
 * Mavuno sends `unique_identifier` as TAS<idclaims>, but many Hub claims only
 * carry a task_id (e.g. CMD8C3VV) and have no claim_identity to match. Accept
 * the numeric suffix as an idclaims lookup after the exact identity lookup
 * fails. Only a numeric suffix is treated as an alias, so genuine task ids
 * such as TAS-EXAMPLE-001 keep their normal exact-match semantics.
 */
function hwc_claim_id_from_tas_identity($identity) {
	$identity = trim((string) $identity);
	if (!preg_match('/^TAS[\s_-]*(\d+)$/i', $identity, $matches)) {
		return 0;
	}
	return (int) $matches[1];
}

function hwc_claim_by_identity($dbc, $identity) {
	$identity = trim((string) $identity);
	if ($identity === '') {
		return null;
	}
	$esc = mysqli_real_escape_string($dbc, $identity);
	$numeric = ctype_digit($identity) ? " OR idclaims = " . (int) $identity : '';
	$q = mysqli_query($dbc, "SELECT * FROM claims WHERE task_id = '$esc' OR claim_identity = '$esc'$numeric ORDER BY idclaims DESC LIMIT 1");
	$claim = $q ? mysqli_fetch_assoc($q) : null;
	if ($claim) {
		return $claim;
	}

	$claimId = hwc_claim_id_from_tas_identity($identity);
	if ($claimId > 0) {
		$q = mysqli_query($dbc, "SELECT * FROM claims WHERE idclaims = $claimId LIMIT 1");
		return $q ? mysqli_fetch_assoc($q) : null;
	}
	return null;
}

function hwc_claim_identity_value($claim) {
	$identity = isset($claim['claim_identity']) ? trim((string) $claim['claim_identity']) : '';
	if ($identity === '' && isset($claim['task_id'])) {
		$identity = trim((string) $claim['task_id']);
	}
	if ($identity === '') {
		$identity = 'TAS' . (int) $claim['idclaims'];
	}
	return $identity;
}

/**
 * Create the state row on first use and return it. When $lock is true the row
 * is selected FOR UPDATE, so call inside a transaction.
 */
function hwc_state_ensure($dbc, $claim, $lock = true) {
	$claimId = (int) $claim['idclaims'];
	$identity = hwc_claim_identity_value($claim);
	$unique = isset($claim['unique_identifier']) ? trim((string) $claim['unique_identifier']) : '';
	$reference = isset($claim['claim_reference_number']) ? trim((string) $claim['claim_reference_number']) : '';

	$sql = "INSERT INTO hwc_claim_state (claim_id, claim_identity, unique_identifier, claim_reference_number)
			VALUES (?, ?, ?, ?)
			ON DUPLICATE KEY UPDATE claim_id = claim_id";
	$stmt = mysqli_prepare($dbc, $sql);
	if (!$stmt) {
		return null;
	}
	$u = $unique === '' ? null : $unique;
	$r = $reference === '' ? null : $reference;
	mysqli_stmt_bind_param($stmt, 'isss', $claimId, $identity, $u, $r);
	mysqli_stmt_execute($stmt);
	mysqli_stmt_close($stmt);

	$sql = "SELECT * FROM hwc_claim_state WHERE claim_id = $claimId" . ($lock ? ' FOR UPDATE' : '');
	$q = mysqli_query($dbc, $sql);
	$row = $q ? mysqli_fetch_assoc($q) : null;
	return $row ? $row : null;
}

function hwc_state_reload($dbc, $claimId) {
	$claimId = (int) $claimId;
	$q = mysqli_query($dbc, "SELECT * FROM hwc_claim_state WHERE claim_id = $claimId LIMIT 1");
	$row = $q ? mysqli_fetch_assoc($q) : null;
	return $row ? $row : null;
}

function hwc_state_audit($dbc, $claimId, $action, $message) {
	$time = date('Y/m/d H:i:s');
	$actionEsc = mysqli_real_escape_string($dbc, $action);
	$msgEsc = mysqli_real_escape_string($dbc, $message);
	$claimId = (int) $claimId;
	mysqli_query($dbc, "INSERT INTO audit (action, date_time, user, msg, claim_id)
		VALUES ('$actionEsc', '$time', 'HWC-API', '$msgEsc', $claimId)");
}

/* ------------------------------------------------------------------------- */
/* Inbound log / idempotency                                                  */
/* ------------------------------------------------------------------------- */

/**
 * Record an inbound request. Returns array('duplicate'=>bool, 'id'=>int).
 * The unique key (endpoint, payload_hash) makes an identical retry a no-op.
 */
function hwc_inbound_begin($dbc, $endpoint, $claimIdentity, $uniqueIdentifier, $rawBody, $payloadHash) {
	$endpointEsc = mysqli_real_escape_string($dbc, $endpoint);
	$identityEsc = mysqli_real_escape_string($dbc, (string) $claimIdentity);
	$uniqueEsc = mysqli_real_escape_string($dbc, (string) $uniqueIdentifier);
	$bodyEsc = mysqli_real_escape_string($dbc, (string) $rawBody);
	$hashEsc = mysqli_real_escape_string($dbc, (string) $payloadHash);

	$sql = "INSERT INTO hwc_inbound_log (endpoint, claim_identity, unique_identifier, payload, payload_hash, result, http_code, response_message)
			VALUES ('$endpointEsc', '$identityEsc', '$uniqueEsc', '$bodyEsc', '$hashEsc', 'pending', 0, NULL)
			ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id), duplicate_count = duplicate_count + 1";
	if (!mysqli_query($dbc, $sql)) {
		hwc_log("inbound log insert failed for $endpoint: " . mysqli_error($dbc));
		return array('duplicate' => false, 'id' => 0);
	}
	$affected = mysqli_affected_rows($dbc);
	$id = (int) mysqli_insert_id($dbc);

	$existing = null;
	if ($affected !== 1) {
		$q = mysqli_query($dbc, "SELECT result, http_code, response_message FROM hwc_inbound_log
			WHERE endpoint = '$endpointEsc' AND payload_hash = '$hashEsc' LIMIT 1");
		$existing = $q ? mysqli_fetch_assoc($q) : null;
	}

	// A row left pending means an earlier attempt died before completing, so the
	// retry must be applied again. Completed results are replayed instead.
	$finished = $existing && in_array($existing['result'], array('accepted', 'conflict', 'rejected'), true);
	return array(
		'duplicate' => ($affected !== 1 && $finished),
		'id' => $id,
		'result' => $existing ? $existing['result'] : null,
		'http_code' => $existing ? (int) $existing['http_code'] : 0,
		'message' => $existing ? $existing['response_message'] : null,
	);
}

function hwc_inbound_finish($dbc, $endpoint, $payloadHash, $result, $httpCode, $message, $claimIdentity = null) {
	$endpointEsc = mysqli_real_escape_string($dbc, $endpoint);
	$hashEsc = mysqli_real_escape_string($dbc, $payloadHash);
	$resultEsc = mysqli_real_escape_string($dbc, $result);
	$msgEsc = mysqli_real_escape_string($dbc, substr((string) $message, 0, 255));
	$httpCode = (int) $httpCode;
	$identitySql = '';
	if ($claimIdentity !== null && $claimIdentity !== '') {
		$identitySql = ", claim_identity = " . hwc_sql_value($dbc, $claimIdentity);
	}
	mysqli_query($dbc, "UPDATE hwc_inbound_log SET result = '$resultEsc', http_code = $httpCode,
		response_message = '$msgEsc'$identitySql
		WHERE endpoint = '$endpointEsc' AND payload_hash = '$hashEsc'");
}

/* ------------------------------------------------------------------------- */
/* Inbound: POST /hwc/claims_status                                           */
/* ------------------------------------------------------------------------- */

/**
 * Validate the SHAPE of a claims_status payload.
 *
 * The endpoint is an event feed, not a full-snapshot PUT: Mavuno calls it
 * "immediately every time an incident status, claim status or Mavuno review
 * decision changes" and "Send each change immediately; it should not wait for
 * the next reviewer". "Test updates are status-only".
 * A request therefore carries one or more coherent field GROUPS; the fields
 * are NOT all required at the same time:
 *
 *   identity   unique_identifier + source_of_data         (always required)
 *   screening  incident_status + incident_status_timestamp
 *   review     <review> + <review>_timestamp              (one group per review)
 *   status     claim_status + claim_status_timestamp
 *   comments   claim_comments (optional; conditionally required by apply rules)
 *
 * Only the groups actually present are validated here. Cross-group rules
 * (prerequisites, comments, Hub-owned echoes) are checked in
 * hwc_claims_status_apply() against the stored hwc_claim_state row, so an
 * omitted group falls back to what is already recorded rather than being
 * rejected as "incomplete".
 *
 * Returns a list of machine-readable error strings for the response errors[].
 */
function hwc_status_envelope_errors($payload) {
	$errors = array();

	$groups = array(
		'incident_status' => 'incident_status_timestamp',
		'claim_status' => 'claim_status_timestamp',
	);
	foreach (HWC_REVIEW_FIELDS as $field) {
		$groups[$field] = $field . '_timestamp';
	}

	// A timestamp is only meaningful together with the value it belongs to.
	// Never demand a partner from a different group (e.g. claim_status when
	// only a review changed).
	foreach ($groups as $field => $tsKey) {
		if (array_key_exists($tsKey, $payload) && !array_key_exists($field, $payload)) {
			$errors[] = "$tsKey was sent without $field";
		}
	}

	// Identity + comments alone is not a status update. Rejecting it closes
	// the silent no-op that earlier versions accepted with claim_status NULL.
	$hasGroup = false;
	foreach (array_keys($groups) as $field) {
		if (array_key_exists($field, $payload)) {
			$hasGroup = true;
			break;
		}
	}
	if (!$hasGroup) {
		$errors[] = 'no incident_status, claim_status or review field was supplied';
	}

	// Opt-in strict mode for a deployment where both sides agreed to send the
	// WHOLE snapshot on every call. Off by default; see HwcIntegration.php.
	if (HWC_REQUIRE_FULL_STATUS_ENVELOPE) {
		$required = array(
			'unique_identifier', 'source_of_data',
			'incident_status', 'incident_status_timestamp',
			'regional_review', 'regional_review_timestamp',
			'kws_warden_review', 'kws_warden_review_timestamp',
			'claim_analyst_review', 'claim_analyst_review_timestamp',
			'claim_status', 'claim_status_timestamp', 'claim_comments',
		);
		foreach ($required as $key) {
			if (!array_key_exists($key, $payload)) {
				$errors[] = "$key is required in full-snapshot mode";
			}
		}
	}
	return $errors;
}

function hwc_claims_status_handle($dbc, $payload, $rawHash) {
	if (!is_array($payload) || !$payload) {
		return array('http' => 400, 'body' => array('status' => 0, 'message' => 'Empty data set shared', 'errors' => array('payload')));
	}

	$identity = isset($payload['unique_identifier']) ? trim((string) $payload['unique_identifier']) : '';
	if ($identity === '') {
		return array('http' => 400, 'body' => array('status' => 0, 'message' => 'unique_identifier is required', 'errors' => array('unique_identifier')));
	}

	$source = isset($payload['source_of_data']) ? strtoupper(trim((string) $payload['source_of_data'])) : '';
	if ($source !== 'PULA') {
		return array('http' => 400, 'body' => array('status' => 0, 'message' => 'source_of_data must be PULA', 'errors' => array('source_of_data')));
	}

	$groupErrors = hwc_status_envelope_errors($payload);
	if ($groupErrors) {
		return array('http' => 400, 'body' => array(
			'status' => 0,
			'message' => 'Invalid Claim Status Update payload: ' . implode('; ', $groupErrors),
			'errors' => $groupErrors,
		));
	}

	$claim = hwc_claim_by_identity($dbc, $identity);
	if (!$claim) {
		return array('http' => 400, 'body' => array('status' => 0, 'message' => 'Claim does not exist in Claims Hub', 'claim_identity' => $identity));
	}

	mysqli_begin_transaction($dbc);
	try {
		$state = hwc_state_ensure($dbc, $claim, true);
		if (!$state) {
			mysqli_rollback($dbc);
			return array('http' => 409, 'body' => array('status' => 0, 'conflict' => 'claim identity is already assigned to another Hub claim', 'reconciliation_required' => true));
		}

		$result = hwc_claims_status_apply($dbc, $claim, $state, $payload);
		if (!$result['ok']) {
			mysqli_rollback($dbc);
			$body = array('status' => 0, 'message' => $result['message'], 'claim_identity' => $identity);
			if (isset($result['errors'])) {
				$body['errors'] = $result['errors'];
			}
			if (isset($result['conflict'])) {
				$body['conflict'] = $result['conflict'];
				$body['reconciliation_required'] = true;
			}
			return array('http' => $result['code'], 'body' => $body);
		}

		mysqli_commit($dbc);
		$fresh = hwc_state_reload($dbc, $claim['idclaims']);
		return array('http' => 200, 'body' => array(
			'status' => 1,
			'message' => 'Record Received',
			'claim_identity' => $identity,
			'claim_status' => $fresh ? $fresh['claim_status'] : null,
			'duplicate' => false,
		));
	} catch (Throwable $e) {
		mysqli_rollback($dbc);
		hwc_log('claims_status apply failed: ' . $e->getMessage());
		return array('http' => 500, 'body' => array('status' => 0, 'message' => 'Record could not be processed'));
	}
}

/**
 * Validate and persist one claims_status payload. Assumes the caller holds the
 * state row lock inside a transaction.
 */
function hwc_claims_status_apply($dbc, $claim, $state, $payload) {
	$provided = array();
	$value = array();
	$ts = array();

	foreach (HWC_REVIEW_FIELDS as $field) {
		if (!array_key_exists($field, $payload)) {
			continue;
		}
		$provided[$field] = true;
		$incoming = $payload[$field];
		if ($incoming === null || $incoming === '') {
			$value[$field] = null;
		} elseif (is_string($incoming) && in_array($incoming, HWC_REVIEW_VALUES, true)) {
			$value[$field] = $incoming;
		} else {
			return hwc_result(false, "Invalid value for $field", array('code' => 400, 'errors' => array($field)));
		}

		$tsKey = $field . '_timestamp';
		$parsed = hwc_parse_ts(array_key_exists($tsKey, $payload) ? $payload[$tsKey] : null);
		if (!$parsed[0]) {
			return hwc_result(false, $parsed[2], array('code' => 400, 'errors' => array($tsKey)));
		}
		$ts[$field] = $parsed[1];
		if ($value[$field] === null && $ts[$field] !== null) {
			return hwc_result(false, "$field timestamp must be null when the decision is null", array('code' => 400, 'errors' => array($tsKey)));
		}
		// An echoed decision belongs to the ORIGINAL event, so keep its stored
		// timestamp even when this group was sent without a timestamp key. Only
		// a NEW or changed non-null decision must carry its own timestamp.
		$isEcho = ($value[$field] === $state[$field] && $state[$tsKey] !== null);
		if ($isEcho) {
			$ts[$field] = $state[$tsKey];
		} elseif ($value[$field] !== null && $ts[$field] === null) {
			return hwc_result(false, "$field requires $tsKey", array('code' => 400, 'errors' => array($tsKey)));
		}
	}

	// Claims Hub owns these fields; Mavuno may only echo the stored values.
	foreach (HWC_HUB_REVIEW_FIELDS as $field) {
		if (isset($provided[$field]) && $value[$field] !== $state[$field]) {
			return hwc_result(false, "Conflicting $field: Claims Hub owns this decision", array(
				'code' => 409,
				'conflict' => $field,
			));
		}
	}

	$incidentProvided = array_key_exists('incident_status', $payload);
	$incidentValue = $state['incident_status'];
	$incidentTs = $state['incident_status_timestamp'];
	if ($incidentProvided) {
		$incoming = $payload['incident_status'];
		if ($incoming === null || $incoming === '') {
			$incidentValue = $state['incident_status'];
		} elseif (is_string($incoming) && in_array($incoming, HWC_INCIDENT_VALUES, true)) {
			$incidentValue = $incoming;
		} else {
			return hwc_result(false, 'Invalid value for incident_status', array('code' => 400, 'errors' => array('incident_status')));
		}
		$parsed = hwc_parse_ts(isset($payload['incident_status_timestamp']) ? $payload['incident_status_timestamp'] : null);
		if (!$parsed[0]) {
			return hwc_result(false, $parsed[2], array('code' => 400, 'errors' => array('incident_status_timestamp')));
		}
		if (($incoming === null || $incoming === '') && $parsed[1] !== null) {
			return hwc_result(false, 'incident_status_timestamp must be null when incident_status is null', array('code' => 400, 'errors' => array('incident_status_timestamp')));
		}
		if ($incidentValue !== $state['incident_status'] && $parsed[1] === null) {
			return hwc_result(false, 'incident_status requires incident_status_timestamp', array('code' => 400, 'errors' => array('incident_status_timestamp')));
		}
		if ($incidentValue === $state['incident_status'] && $state['incident_status_timestamp'] !== null) {
			$incidentTs = $state['incident_status_timestamp'];
		} elseif ($parsed[1] !== null) {
			$incidentTs = $parsed[1];
		}
		if ($incidentTs !== null && $state['incident_status_timestamp'] !== null
			&& strcmp($incidentTs, $state['incident_status_timestamp']) < 0
			&& $incidentValue !== $state['incident_status']) {
			return hwc_result(false, 'incident_status is older than the recorded screening', array('code' => 409, 'conflict' => 'incident_status'));
		}
	}

	// Reject older decisions for the same field.
	foreach ($provided as $field => $set) {
		if ($ts[$field] !== null && $state[$field . '_timestamp'] !== null
			&& strcmp($ts[$field], $state[$field . '_timestamp']) < 0
			&& $value[$field] !== $state[$field]) {
			return hwc_result(false, "$field is older than the recorded decision", array('code' => 409, 'conflict' => $field));
		}
	}

	$statusProvided = array_key_exists('claim_status', $payload);
	$newStatus = $state['claim_status'];
	$newStatusTs = $state['claim_status_timestamp'];
	if ($statusProvided) {
		$incoming = $payload['claim_status'];
		if (!is_string($incoming) || !in_array($incoming, HWC_CLAIM_STATUSES, true)) {
			return hwc_result(false, 'Invalid claim_status', array('code' => 400, 'errors' => array('claim_status')));
		}
		$parsed = hwc_parse_ts(isset($payload['claim_status_timestamp']) ? $payload['claim_status_timestamp'] : null);
		if (!$parsed[0]) {
			return hwc_result(false, $parsed[2], array('code' => 400, 'errors' => array('claim_status_timestamp')));
		}

		if ($incoming !== $state['claim_status']) {
			if (!in_array($incoming, HWC_MAVUNO_STATUSES, true)) {
				return hwc_result(false, "claim_status $incoming cannot be set by Mavuno", array('code' => 409, 'conflict' => 'claim_status'));
			}
			if ($parsed[1] === null) {
				return hwc_result(false, 'claim_status requires claim_status_timestamp', array('code' => 400, 'errors' => array('claim_status_timestamp')));
			}
			if ($state['claim_status_timestamp'] !== null && strcmp($parsed[1], $state['claim_status_timestamp']) < 0) {
				return hwc_result(false, 'claim_status is older than the recorded status', array('code' => 409, 'conflict' => 'claim_status'));
			}

			$prereq = hwc_status_prerequisites($incoming, $incidentValue, $provided, $value, $state);
			if ($prereq !== null) {
				return hwc_result(false, $prereq, array('code' => 400, 'errors' => array('claim_status')));
			}
			$newStatus = $incoming;
			$newStatusTs = $parsed[1];
		} else {
			$newStatusTs = $state['claim_status_timestamp'];
		}
	}

	// A reason is required for corrections, adverse outcomes, screening failures
	// and a Test flag. With group-scoped payloads an echo of an already recorded
	// adverse decision may rely on the reason stored for that earlier event.
	$needsComment = ($incidentProvided && in_array($incidentValue, array('Invalid', 'Test'), true));
	foreach ($provided as $field => $set) {
		if (in_array($value[$field], array('Returned', 'Deferred'), true)) {
			$needsComment = true;
		}
	}
	if ($statusProvided && $newStatus === 'DEFERRED') {
		$needsComment = true;
	}
	$commentProvided = array_key_exists('claim_comments', $payload);
	$comment = $commentProvided ? trim((string) $payload['claim_comments']) : '';
	$storedComment = isset($state['claim_comments']) ? trim((string) $state['claim_comments']) : '';
	$availableComment = $comment !== '' ? $comment : ($commentProvided ? '' : $storedComment);
	if ($needsComment && $availableComment === '') {
		return hwc_result(false, 'claim_comments is required for this update', array('code' => 400, 'errors' => array('claim_comments')));
	}

	// Nothing may move a closed claim.
	$changed = false;
	foreach ($provided as $field => $set) {
		if ($value[$field] !== $state[$field] || ($ts[$field] !== null && $ts[$field] !== $state[$field . '_timestamp'])) {
			$changed = true;
		}
	}
	if ($incidentProvided && $incidentValue !== $state['incident_status']) {
		$changed = true;
	}
	if ($statusProvided && $newStatus !== $state['claim_status']) {
		$changed = true;
	}
	if ($state['claim_status'] === 'CLOSED' && $changed) {
		return hwc_result(false, 'Claim is closed; changes require reconciliation', array('code' => 409, 'conflict' => 'claim_status'));
	}

	// A deferred claim can only be closed here (reopening rules are not defined).
	if ($state['claim_status'] === 'DEFERRED' && $statusProvided
		&& !in_array($newStatus, array('DEFERRED', 'CLOSED'), true)) {
		return hwc_result(false, 'Claim is deferred; it must be reopened or closed explicitly', array('code' => 409, 'conflict' => 'claim_status'));
	}

	$now = hwc_now_utc();
	$sets = array();
	foreach ($provided as $field => $set) {
		$sets[] = "$field = " . hwc_sql_value($dbc, $value[$field]);
		$sets[] = "{$field}_timestamp = " . hwc_sql_value($dbc, $ts[$field]);
	}
	if ($incidentProvided) {
		$sets[] = 'incident_status = ' . hwc_sql_value($dbc, $incidentValue);
		if ($incidentTs !== $state['incident_status_timestamp']) {
			$sets[] = 'incident_status_timestamp = ' . hwc_sql_value($dbc, $incidentTs);
		}
	}

	// Invalid and Test screening stop live processing: keep the last status.
	$frozen = ($incidentProvided && in_array($incidentValue, array('Invalid', 'Test'), true));
	if ($statusProvided && !$frozen && $newStatus !== $state['claim_status']) {
		$sets[] = 'claim_status = ' . hwc_sql_value($dbc, $newStatus);
		$sets[] = 'claim_status_timestamp = ' . hwc_sql_value($dbc, $newStatusTs);
	}
	if (array_key_exists('claim_comments', $payload)) {
		$sets[] = 'claim_comments = ' . hwc_sql_value($dbc, $comment);
	}
	$sets[] = 'last_inbound_at = ' . hwc_sql_value($dbc, $now);

	$claimId = (int) $claim['idclaims'];
	mysqli_query($dbc, "UPDATE hwc_claim_state SET " . implode(', ', $sets) . " WHERE claim_id = $claimId");

	// Mavuno-owned adverse/return states must also be visible in the legacy
	// worklists; collection stages deliberately do not touch claims.status.
	if (HWC_SYNC_LEGACY_STATUS && $statusProvided
		&& in_array($newStatus, array('DEFERRED', 'PENDING_CLAIM_ANALYST_REVIEW'), true)
		&& $state['claim_status'] !== 'CLOSED') {
		$legacy = hwc_legacy_status_label($newStatus, $value);
		if ($legacy !== null) {
			$legacyEsc = mysqli_real_escape_string($dbc, $legacy);
			mysqli_query($dbc, "UPDATE claims SET status = '$legacyEsc'
				WHERE idclaims = $claimId AND LOWER(status) <> 'closed'");
		}
	}

	$identity = hwc_claim_identity_value($claim);
	$action = 'HWC status update (' . $identity . ')';
	hwc_state_audit($dbc, $claimId, $action, $availableComment !== '' ? $availableComment : 'Claims Hub API status update');
	hwc_log("claims_status accepted for $identity (status=" . ($statusProvided && !$frozen ? $newStatus : $state['claim_status']) . ")");

	return hwc_result(true, 'Record Received');
}

function hwc_status_prerequisites($status, $incidentStatus, $provided, $value, $state) {
	$effective = function ($field) use ($provided, $value, $state) {
		return isset($provided[$field]) ? $value[$field] : $state[$field];
	};

	if ($status === 'PENDING_KWS_WARDEN_REVIEW' && $effective('regional_review') !== 'Approved') {
		return 'PENDING_KWS_WARDEN_REVIEW requires regional_review Approved';
	}
	if ($status === 'PENDING_CLAIM_ANALYST_REVIEW' && $effective('kws_warden_review') !== 'Approved') {
		return 'PENDING_CLAIM_ANALYST_REVIEW requires kws_warden_review Approved';
	}
	if ($status === 'PENDING_AIE_REVIEW') {
		if ($incidentStatus !== 'Valid') {
			return 'PENDING_AIE_REVIEW requires incident_status Valid';
		}
		foreach (array('regional_review', 'kws_warden_review', 'claim_analyst_review') as $field) {
			if ($effective($field) !== 'Approved') {
				return "PENDING_AIE_REVIEW requires $field Approved";
			}
		}
	}
	return null;
}

/* ------------------------------------------------------------------------- */
/* VO collected data                                                          */
/* ------------------------------------------------------------------------- */

/**
 * Return a conflict message when a collected-data submission must not be
 * applied to this claim, or null when it is safe.
 */
function hwc_field_data_conflict($dbc, $claim, $uniqueIdentifier, $referenceNumber) {
	$claimId = (int) $claim['idclaims'];

	$state = hwc_state_reload($dbc, $claimId);
	if ($state && $state['claim_status'] === 'CLOSED') {
		return 'Claim is closed';
	}
	if (isset($claim['status']) && strtolower(trim((string) $claim['status'])) === 'closed') {
		return 'Claim is closed';
	}

	if ($referenceNumber !== '') {
		$esc = mysqli_real_escape_string($dbc, $referenceNumber);
		$q = mysqli_query($dbc, "SELECT idclaims FROM claims WHERE claim_reference_number = '$esc' AND idclaims <> $claimId LIMIT 1");
		if ($q && mysqli_num_rows($q) > 0) {
			return 'claim_reference_number belongs to another claim';
		}
	}

	if ($uniqueIdentifier !== '') {
		$esc = mysqli_real_escape_string($dbc, $uniqueIdentifier);
		$q = mysqli_query($dbc, "SELECT idclaims FROM claims WHERE unique_identifier = '$esc' AND idclaims <> $claimId LIMIT 1");
		if ($q && mysqli_num_rows($q) > 0) {
			return 'unique_identifier belongs to another claim';
		}
	}

	return null;
}

function hwc_field_data_accepted($dbc, $claimId, $uniqueIdentifier, $referenceNumber, $hasMpesaNumber = false, $mpesaNumber = null) {
	$claimId = (int) $claimId;
	$now = hwc_now_utc();
	$unique = trim((string) $uniqueIdentifier);
	$reference = trim((string) $referenceNumber);

	$claim = hwc_claim_by_id($dbc, $claimId);
	if (!$claim) {
		return false;
	}
	$identity = hwc_claim_identity_value($claim);

	$existing = hwc_state_reload($dbc, $claimId);
	$storedReference = $existing ? trim((string) $existing['claim_reference_number']) : '';
	if ($storedReference === '' && isset($claim['claim_reference_number'])) {
		$storedReference = trim((string) $claim['claim_reference_number']);
	}
	if ($reference === '') {
		$reference = $storedReference;
	}
	$storedUnique = $existing ? trim((string) $existing['unique_identifier']) : '';
	if ($storedUnique === '' && isset($claim['unique_identifier'])) {
		$storedUnique = trim((string) $claim['unique_identifier']);
	}
	if ($unique === '') {
		$unique = $storedUnique;
	}

	$mpesaColumn = $hasMpesaNumber ? ', mpesa_number' : '';
	$mpesaValue = $hasMpesaNumber ? ', ' . hwc_sql_value($dbc, $mpesaNumber) : '';
	$mpesaUpdate = $hasMpesaNumber ? ', mpesa_number = VALUES(mpesa_number)' : '';
	$sql = "INSERT INTO hwc_claim_state (claim_id, claim_identity, unique_identifier, claim_reference_number, field_data_accepted_at, last_inbound_at$mpesaColumn)
			VALUES (?, ?, ?, ?, ?, ?$mpesaValue)
			ON DUPLICATE KEY UPDATE
				unique_identifier = VALUES(unique_identifier),
				claim_reference_number = VALUES(claim_reference_number),
				field_data_accepted_at = VALUES(field_data_accepted_at),
				last_inbound_at = VALUES(last_inbound_at)$mpesaUpdate";
	$stmt = mysqli_prepare($dbc, $sql);
	if (!$stmt) {
		return false;
	}
	$u = $unique === '' ? null : $unique;
	$r = $reference === '' ? null : $reference;
	mysqli_stmt_bind_param($stmt, 'isssss', $claimId, $identity, $u, $r, $now, $now);
	mysqli_stmt_execute($stmt);
	mysqli_stmt_close($stmt);
	return true;
}

/* ------------------------------------------------------------------------- */
/* Outbound workflow status                                                   */
/* ------------------------------------------------------------------------- */

/** Map a legacy claims.status label to array(review field, decision). */
function hwc_review_from_legacy_status($status) {
	$status = trim((string) $status);
	if ($status === '') {
		return null;
	}
	$map = array(
		'Approved By AIE' => array('aie_review', 'Approved'),
		'Returned By AIE' => array('aie_review', 'Returned'),
		'Declined By AIE' => array('aie_review', 'Deferred'),
		'Deferred By AIE' => array('aie_review', 'Deferred'),
		'Approved By PS' => array('ps_review', 'Approved'),
		'Returned By PS' => array('ps_review', 'Returned'),
		'Declined By PS' => array('ps_review', 'Deferred'),
		'Deferred By PS' => array('ps_review', 'Deferred'),
		'Approved By CFO' => array('cfo_review', 'Approved'),
		'Returned By CFO' => array('cfo_review', 'Returned'),
		'Declined By CFO' => array('cfo_review', 'Deferred'),
		'Deferred By CFO' => array('cfo_review', 'Deferred'),
		'Approved By Finance' => array('hoa_review', 'Approved'),
		'Returned By Finance' => array('hoa_review', 'Returned'),
		'Declined By Finance' => array('hoa_review', 'Deferred'),
		'Deferred By Finance' => array('hoa_review', 'Deferred'),
	);
	return isset($map[$status]) ? $map[$status] : null;
}

/** Map a legacy desk name to its review field (CWCC ). */
function hwc_field_for_desk($desk) {
	$desk = strtolower(trim((string) $desk));
	if ($desk === 'aie') {
		return 'aie_review';
	}
	if ($desk === 'ps') {
		return 'ps_review';
	}
	if ($desk === 'cfo') {
		return 'cfo_review';
	}
	if ($desk === 'finance' || $desk === 'finance level 2' || $desk === 'hoa' || $desk === 'head of account') {
		return 'hoa_review';
	}
	return null;
}

function hwc_status_after_review($field, $decision) {
	if ($decision === 'Deferred') {
		return 'DEFERRED';
	}
	if ($decision === 'Returned') {
		return 'PENDING_CLAIM_ANALYST_REVIEW';
	}
	switch ($field) {
		case 'aie_review':
			return 'PENDING_PS_REVIEW';
		case 'ps_review':
			return 'PENDING_CFO_REVIEW';
		case 'cfo_review':
			return 'PENDING_HOA_REVIEW';
		case 'hoa_review':
			return 'APPROVED';
	}
	return null;
}

/**
 * Record a Hub review decision, update the legacy label and queue the callback.
 * Returns array('ok'=>bool,'message'=>string,'delivery_id'=>int,'claim_status'=>string).
 */
function hwc_workflow_apply($dbc, $claimId, $reviewField, $decision, $comment = '') {
	if (!in_array($reviewField, HWC_HUB_REVIEW_FIELDS, true)) {
		return hwc_result(false, 'Unknown review field');
	}
	if (!in_array($decision, HWC_REVIEW_VALUES, true)) {
		return hwc_result(false, 'Unknown review decision');
	}
	return hwc_workflow_commit($dbc, $claimId, array(
		'review_field' => $reviewField,
		'review_value' => $decision,
		'comment' => $comment,
	));
}

function hwc_workflow_payment($dbc, $claimId, $paymentStatus, $comment = '') {
	if (!in_array($paymentStatus, HWC_PAYMENT_VALUES, true)) {
		return hwc_result(false, 'Unknown payment status');
	}
	return hwc_workflow_commit($dbc, $claimId, array(
		'payment_status' => $paymentStatus,
		'comment' => $comment,
	));
}

function hwc_workflow_close($dbc, $claimId, $comment = '') {
	return hwc_workflow_commit($dbc, $claimId, array(
		'close' => true,
		'comment' => $comment,
	));
}

/**
 * Record a payment AND an explicitly requested closure in ONE state change and
 * ONE callback. The proposal requires CLOSED to be sent explicitly; it must
 * never be implied by FULLY_PAID, and a single user action must not produce two
 * conflicting snapshots.
 */
function hwc_workflow_payment_close($dbc, $claimId, $paymentStatus, $comment = '') {
	if (!in_array($paymentStatus, HWC_PAYMENT_VALUES, true)) {
		return hwc_result(false, 'Unknown payment status');
	}
	return hwc_workflow_commit($dbc, $claimId, array(
		'payment_status' => $paymentStatus,
		'close' => true,
		'comment' => $comment,
	));
}

/**
 * Explicitly reopen a DEFERRED or CLOSED claim. Review decisions and the
 * payment snapshot are preserved, as required by the proposal.
 */
function hwc_workflow_reopen($dbc, $claimId, $comment = '') {
	$state = hwc_state_reload($dbc, $claimId);
	if (!$state || !in_array($state['claim_status'], array('DEFERRED', 'CLOSED'), true)) {
		return hwc_result(false, 'Only a DEFERRED or CLOSED claim can be reopened');
	}
	if (trim((string) $comment) === '') {
		return hwc_result(false, 'A reason is required to reopen a claim');
	}
	return hwc_workflow_commit($dbc, $claimId, array(
		'reopen' => true,
		'comment' => $comment,
	));
}

/** Pre-flight check so legacy screens can refuse an action before writing it. */
function hwc_workflow_precheck($dbc, $claimId, $reviewField, $decision, $comment = '') {
	if ($reviewField === 'aie_review' && $decision === 'Approved' && HWC_REQUIRE_AIE_READINESS) {
		return hwc_aie_ready($dbc, $claimId);
	}
	if (in_array($decision, array('Returned', 'Deferred'), true) && trim((string) $comment) === '') {
		return hwc_result(false, 'A reason is required for Returned or Deferred');
	}
	return hwc_result(true, 'OK');
}

/**
 * "Claims Hub must have accepted both this approval status and the collected
 * data before AIE review begins" (proposal p.5). Legacy claims with no
 * integration state are not gated, so existing worklists keep working.
 */
function hwc_aie_ready($dbc, $claimId, $state = null) {
	$state = $state !== null ? $state : hwc_state_reload($dbc, $claimId);
	if (!$state || $state['claim_status'] === null) {
		return hwc_result(true, 'No integration status recorded; readiness gate skipped');
	}
	$missing = array();
	if ($state['claim_status'] !== 'PENDING_AIE_REVIEW') {
		$missing[] = 'claim_status is not PENDING_AIE_REVIEW';
	}
	if ($state['incident_status'] !== 'Valid') {
		$missing[] = 'incident_status is not Valid';
	}
	foreach (array('regional_review', 'kws_warden_review', 'claim_analyst_review') as $field) {
		if ($state[$field] !== 'Approved') {
			$missing[] = "$field is not Approved";
		}
	}
	if ($state['field_data_accepted_at'] === null) {
		$missing[] = 'collected data has not been accepted';
	}
	if ($missing) {
		return hwc_result(false, 'AIE review is not ready: ' . implode('; ', $missing), array('conflict' => 'aie_readiness'));
	}
	return hwc_result(true, 'Ready');
}

function hwc_workflow_commit($dbc, $claimId, $op) {
	$claimId = (int) $claimId;
	$claim = hwc_claim_by_id($dbc, $claimId);
	if (!$claim) {
		return hwc_result(false, 'Claim not found');
	}

	$comment = isset($op['comment']) ? trim((string) $op['comment']) : '';
	$pre = hwc_workflow_precheck($dbc, $claimId,
		isset($op['review_field']) ? $op['review_field'] : null,
		isset($op['review_value']) ? $op['review_value'] : null,
		$comment);
	if (!$pre['ok']) {
		return $pre;
	}
	$now = hwc_now_utc();

	mysqli_begin_transaction($dbc);
	try {
		$state = hwc_state_ensure($dbc, $claim, true);
		if (!$state) {
			mysqli_rollback($dbc);
			return hwc_result(false, 'Claim identity is already assigned to another Hub claim');
		}
		if ($state['claim_status'] === 'CLOSED' && empty($op['payment_status']) && empty($op['reopen'])) {
			mysqli_rollback($dbc);
			return hwc_result(false, 'Claim is closed');
		}

		$sets = array();
		$newStatus = $state['claim_status'];
		$newStatusTs = $state['claim_status_timestamp'];

		if (isset($op['review_field'])) {
			$field = $op['review_field'];
			$value = $op['review_value'];
			if (in_array($value, array('Returned', 'Deferred'), true) && $comment === '') {
				mysqli_rollback($dbc);
				hwc_log("workflow: $field $value requires a reason for claim $claimId");
				return hwc_result(false, 'A reason is required for Returned or Deferred');
			}

			$sets[] = "$field = " . hwc_sql_value($dbc, $value);
			$sets[] = "{$field}_timestamp = " . hwc_sql_value($dbc, $now);

			// A later decision supersedes the reviews that follow it.
			$downstream = array(
				'aie_review' => array('ps_review', 'cfo_review', 'hoa_review'),
				'ps_review' => array('cfo_review', 'hoa_review'),
				'cfo_review' => array('hoa_review'),
				'hoa_review' => array(),
			);
			if ($value !== 'Approved') {
				foreach ($downstream[$field] as $later) {
					$sets[] = "$later = NULL";
					$sets[] = "{$later}_timestamp = NULL";
				}
			}

			$newStatus = hwc_status_after_review($field, $value);
			$newStatusTs = $now;
		}

		if (isset($op['payment_status'])) {
			$paymentStatus = $op['payment_status'];
			if ($paymentStatus !== $state['payment_status']) {
				$sets[] = 'payment_status = ' . hwc_sql_value($dbc, $paymentStatus);
				$sets[] = 'payment_status_timestamp = ' . hwc_sql_value($dbc, $now);
			}
		}

		if (!empty($op['close'])) {
			// Use the payment status THIS request applies, not the stored one,
			// so a combined payment+close(FULLY_PAID) callback is valid.
			$effectivePayment = isset($op['payment_status']) ? $op['payment_status'] : $state['payment_status'];
			if ($effectivePayment !== 'FULLY_PAID' && $comment === '') {
				mysqli_rollback($dbc);
				return hwc_result(false, 'Closing without full payment requires a reason');
			}
			$newStatus = 'CLOSED';
			$newStatusTs = $now;
		}

		if (!empty($op['reopen'])) {
			$newStatus = 'PENDING_CLAIM_ANALYST_REVIEW';
			$newStatusTs = $now;
		}

		if ($newStatus !== null && $newStatus !== $state['claim_status']) {
			$sets[] = 'claim_status = ' . hwc_sql_value($dbc, $newStatus);
			$sets[] = 'claim_status_timestamp = ' . hwc_sql_value($dbc, $newStatusTs);
		}
		if ($comment !== '') {
			$sets[] = 'claim_comments = ' . hwc_sql_value($dbc, $comment);
		}
		$sets[] = 'last_callback_at = ' . hwc_sql_value($dbc, $now);

		if ($sets) {
			mysqli_query($dbc, "UPDATE hwc_claim_state SET " . implode(', ', $sets) . " WHERE claim_id = $claimId");
		}

		// Legacy label for a return to Mavuno; every other transition is already
		// written by the screen that performed the action.
		if ($newStatus === 'PENDING_CLAIM_ANALYST_REVIEW' && $state['claim_status'] !== $newStatus) {
			mysqli_query($dbc, "UPDATE claims SET status = 'Returned' WHERE idclaims = $claimId");
		}

		$fresh = hwc_state_reload($dbc, $claimId);
		$payload = hwc_payload_from_state($fresh);
		$deliveryId = hwc_enqueue_delivery($dbc, $fresh, $payload);

		$action = 'HWC workflow callback queued (' . ($newStatus ? $newStatus : $fresh['claim_status']) . ')';
		hwc_state_audit($dbc, $claimId, $action, $comment !== '' ? $comment : 'Workflow status changed');

		mysqli_commit($dbc);
		hwc_log("workflow queued claim=$claimId status=" . ($fresh['claim_status'] ?? 'null') . " delivery=$deliveryId");
		return hwc_result(true, 'Queued', array('delivery_id' => $deliveryId, 'claim_status' => $fresh['claim_status']));
	} catch (Throwable $e) {
		mysqli_rollback($dbc);
		hwc_log("workflow failed claim=$claimId: " . $e->getMessage());
		return hwc_result(false, 'Workflow update failed');
	}
}

function hwc_payload_from_state($state) {
	return array(
		'claim_identity' => $state['claim_identity'],
		'incident_status' => $state['incident_status'],
		'incident_status_timestamp' => hwc_db_to_iso($state['incident_status_timestamp']),
		'aie_review' => $state['aie_review'],
		'aie_review_timestamp' => hwc_db_to_iso($state['aie_review_timestamp']),
		'ps_review' => $state['ps_review'],
		'ps_review_timestamp' => hwc_db_to_iso($state['ps_review_timestamp']),
		'cfo_review' => $state['cfo_review'],
		'cfo_review_timestamp' => hwc_db_to_iso($state['cfo_review_timestamp']),
		'hoa_review' => $state['hoa_review'],
		'hoa_review_timestamp' => hwc_db_to_iso($state['hoa_review_timestamp']),
		'claim_status' => $state['claim_status'],
		'claim_status_timestamp' => hwc_db_to_iso($state['claim_status_timestamp']),
		'payment_status' => $state['payment_status'],
		'payment_status_timestamp' => hwc_db_to_iso($state['payment_status_timestamp']),
		'claim_comments' => $state['claim_comments'],
	);
}

/** Insert the callback into the outbox; an identical payload is not queued twice. */
function hwc_enqueue_delivery($dbc, $state, $payload) {
	$json = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
	$hash = hash('sha256', $json);
	$claimId = (int) $state['claim_id'];
	$identity = mysqli_real_escape_string($dbc, $state['claim_identity']);
	$jsonEsc = mysqli_real_escape_string($dbc, $json);
	$hashEsc = mysqli_real_escape_string($dbc, $hash);
	$max = HWC_WORKFLOW_MAX_ATTEMPTS;

	$sql = "INSERT INTO hwc_delivery (claim_id, claim_identity, endpoint, payload, payload_hash, status, max_attempts)
			VALUES ($claimId, '$identity', 'hwc-workflow-status', '$jsonEsc', '$hashEsc', 'Pending', $max)
			ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)";
	if (!mysqli_query($dbc, $sql)) {
		throw new RuntimeException('outbox insert failed: ' . mysqli_error($dbc));
	}
	return (int) mysqli_insert_id($dbc);
}

/* ------------------------------------------------------------------------- */
/* Delivery dispatcher                                                        */
/* ------------------------------------------------------------------------- */

function hwc_mavuno_token($forceRefresh = false) {
	static $cached = null;
	if ($cached !== null && !$forceRefresh) {
		return $cached;
	}

	$configured = hwc_env('HWC_MAVUNO_TOKEN', '');
	if ($configured !== '') {
		$cached = $configured;
		return $cached;
	}

	// Log in against the SAME Mavuno host as HWC_WORKFLOW_URL. Never include
	// pula_token_gen.php here: it is a legacy script with its own $data side
	// effect and used to hard-code a different (staging) host.
	require_once __DIR__ . '/hwc_mavuno_auth.php';
	$cached = hwc_mavuno_login();
	return $cached;
}

function hwc_http_post_json($url, $body, $token) {
	$retryAfter = null;
	$curl = curl_init();
	curl_setopt_array($curl, array(
		CURLOPT_URL => $url,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 0,
		CURLOPT_CONNECTTIMEOUT => HWC_WORKFLOW_CONNECT_TIMEOUT,
		CURLOPT_TIMEOUT => HWC_WORKFLOW_TIMEOUT,
		CURLOPT_FOLLOWLOCATION => false,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS => $body,
		CURLOPT_HTTPHEADER => array(
			'Content-Type: application/json',
			'Authorization: Token ' . $token,
		),
		CURLOPT_HEADERFUNCTION => function ($ch, $header) use (&$retryAfter) {
			if (stripos($header, 'Retry-After:') === 0) {
				// RFC 7231 allows either delta-seconds or an HTTP-date.
				$retryAfter = hwc_retry_after_seconds(substr($header, 12));
			}
			return strlen($header);
		},
	));

	$response = curl_exec($curl);
	$errno = curl_errno($curl);
	$error = curl_error($curl);
	$code = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);

	return array(
		'code' => $code,
		'body' => $response === false ? '' : (string) $response,
		'error' => $errno ? $error : '',
		'retry_after' => $retryAfter,
	);
}

function hwc_retry_delay_minutes($attempt) {
	$delays = array_map('intval', array_filter(explode(',', HWC_WORKFLOW_RETRY_MINUTES), 'strlen'));
	if (!$delays) {
		$delays = array(60);
	}
	$index = max(0, min(count($delays) - 1, $attempt - 1));
	return $delays[$index];
}

/**
 * Send pending callbacks. Only the oldest unsent row per claim is dispatched so
 * Mavuno never receives a newer snapshot before an older one.
 */
function hwc_dispatch_pending($dbc, $limit = null, $dryRun = false) {
	$limit = $limit ? (int) $limit : HWC_WORKFLOW_BATCH;
	$summary = array('enabled' => HWC_WORKFLOW_CALLBACK_ENABLED, 'selected' => 0, 'sent' => 0, 'retry' => 0, 'failed' => 0, 'rows' => array());

	if (!HWC_WORKFLOW_CALLBACK_ENABLED) {
		$summary['message'] = 'HWC_WORKFLOW_CALLBACK_ENABLED is false';
		return $summary;
	}

	$sql = "SELECT d.* FROM hwc_delivery d
			WHERE d.status = 'Pending'
			  AND d.endpoint = 'hwc-workflow-status'
			  AND d.method = 'POST'
			  AND (d.next_retry_at IS NULL OR d.next_retry_at <= UTC_TIMESTAMP(3))
			  AND NOT EXISTS (
				  SELECT 1 FROM hwc_delivery e
				  WHERE e.claim_identity = d.claim_identity
				    AND e.endpoint = d.endpoint
				    AND e.id < d.id
				    AND e.status = 'Pending'
			  )
			ORDER BY d.id ASC
			LIMIT $limit";
	$q = mysqli_query($dbc, $sql);
	if (!$q) {
		$summary['message'] = mysqli_error($dbc);
		return $summary;
	}

	$token = null;
	$authRefreshed = false;
	while ($row = mysqli_fetch_assoc($q)) {
		$summary['selected']++;
		if ($dryRun) {
			$summary['rows'][] = array('id' => (int) $row['id'], 'claim' => $row['claim_identity'], 'status' => 'dry-run');
			continue;
		}
		if ($token === null) {
			$token = hwc_mavuno_token();
			if (!$token) {
				$summary['message'] = 'Could not obtain a Mavuno token';
				break;
			}
		}

		// A 401/403 usually means the login token expired. Refresh it once per
		// run and repeat the SAME request; the auth failure is not an attempt.
		$response = hwc_http_post_json(HWC_WORKFLOW_URL, $row['payload'], $token);
		if (($response['code'] === 401 || $response['code'] === 403) && !$authRefreshed) {
			$authRefreshed = true;
			$freshToken = hwc_mavuno_token(true);
			if ($freshToken) {
				$token = $freshToken;
				$response = hwc_http_post_json(HWC_WORKFLOW_URL, $row['payload'], $token);
				hwc_log('workflow token refreshed after auth failure');
			}
		}
		$attempts = (int) $row['attempts'] + 1;
		$maxAttempts = (int) $row['max_attempts'];
		$now = hwc_now_utc();
		$id = (int) $row['id'];

		$code = $response['code'];
		$retryable = ($response['error'] !== '' || $code === 0 || $code === 429 || $code >= 500);
		$accepted = ($code === 200 || $code === 201);
		if ($code === 202) {
			$accepted = (stripos($response['body'], 'accepted') !== false || strpos($response['body'], '"status":1') !== false);
			$retryable = !$accepted;
		}

		if ($accepted) {
			$msg = substr($response['body'], 0, 500);
			mysqli_query($dbc, "UPDATE hwc_delivery SET status = 'Sent', attempts = $attempts,
				last_attempt_at = " . hwc_sql_value($dbc, $now) . ", next_retry_at = NULL,
				http_code = $code, response_message = " . hwc_sql_value($dbc, $msg) . "
				WHERE id = $id");
			mysqli_query($dbc, "UPDATE hwc_claim_state SET last_callback_at = " . hwc_sql_value($dbc, $now) . "
				WHERE claim_id = " . (int) $row['claim_id']);
			$summary['sent']++;
			$summary['rows'][] = array('id' => $id, 'claim' => $row['claim_identity'], 'status' => 'Sent', 'http' => $code);
			continue;
		}

		$message = $response['error'] !== '' ? $response['error'] : substr($response['body'], 0, 500);

		if ($retryable && $attempts < $maxAttempts) {
			$delay = ($response['retry_after'] !== null && $response['retry_after'] > 0)
				? (int) ceil($response['retry_after'] / 60) : hwc_retry_delay_minutes($attempts);
			$next = hwc_utc_to_db(new DateTimeImmutable('+' . max(1, $delay) . ' minutes', new DateTimeZone('UTC')));
			mysqli_query($dbc, "UPDATE hwc_delivery SET status = 'Pending', attempts = $attempts,
				last_attempt_at = " . hwc_sql_value($dbc, $now) . ", next_retry_at = " . hwc_sql_value($dbc, $next) . ",
				http_code = $code, response_message = " . hwc_sql_value($dbc, $message) . "
				WHERE id = $id");
			$summary['retry']++;
			$summary['rows'][] = array('id' => $id, 'claim' => $row['claim_identity'], 'status' => 'Retry', 'http' => $code);
		} else {
			mysqli_query($dbc, "UPDATE hwc_delivery SET status = 'Failed', attempts = $attempts,
				last_attempt_at = " . hwc_sql_value($dbc, $now) . ", next_retry_at = NULL,
				http_code = $code, response_message = " . hwc_sql_value($dbc, $message) . "
				WHERE id = $id");
			$summary['failed']++;
			$summary['rows'][] = array('id' => $id, 'claim' => $row['claim_identity'], 'status' => 'Failed', 'http' => $code);
			hwc_log("delivery $id failed permanently (http=$code): $message");
		}
	}

	return $summary;
}

/* ------------------------------------------------------------------------- */
/* Payment helpers for the closure screen                                     */
/* ------------------------------------------------------------------------- */

function hwc_payment_status_for_claim($dbc, $claimId) {
	$claim = hwc_claim_by_id($dbc, $claimId);
	if (!$claim) {
		return 'NOT_PAID';
	}

	$claimId = (int) $claimId;
	$q = mysqli_query($dbc, "SELECT COALESCE(SUM(amount_paid), 0) AS paid, COALESCE(MAX(amount), 0) AS invoiced
		FROM invoices WHERE claim_id = $claimId");
	$row = $q ? mysqli_fetch_assoc($q) : array('paid' => 0, 'invoiced' => 0);
	$paid = (float) $row['paid'];

	if ($paid <= 0) {
		return 'NOT_PAID';
	}

	$payable = 0;
	if (isset($claim['Approved_payment_Amount']) && (float) $claim['Approved_payment_Amount'] > 0) {
		$payable = (float) $claim['Approved_payment_Amount'];
	} elseif ((float) $row['invoiced'] > 0) {
		$payable = (float) $row['invoiced'];
	} elseif (isset($claim['estimated_amount'])) {
		$payable = (float) $claim['estimated_amount'];
	}

	if ($payable > 0 && $paid + 0.005 < $payable) {
		return 'PARTIALLY_PAID';
	}
	return 'FULLY_PAID';
}

/* ------------------------------------------------------------------------- */
/* Legacy status vocabulary                                                   */
/* ------------------------------------------------------------------------- */

/**
 * Canonical status -> an existing claims.status label. Returns null when
 * the status is Mavuno-owned and has no legacy equivalent, in which case the
 * legacy column must be left alone (never write PENDING_* into it).
 */
function hwc_legacy_status_label($status, $values = array()) {
	$map = array(
		'PENDING_PS_REVIEW'             => 'Approved By AIE',
		'PENDING_CFO_REVIEW'            => 'Approved By PS',
		'PENDING_HOA_REVIEW'            => 'Approved By CFO',
		'APPROVED'                      => 'Approved By Finance',
		'CLOSED'                        => 'Closed',
		'PENDING_CLAIM_ANALYST_REVIEW'  => 'Returned',
	);
	if (isset($map[$status])) {
		return $map[$status];
	}
	if ($status === 'DEFERRED') {
		$desks = array('aie_review' => 'AIE', 'ps_review' => 'PS', 'cfo_review' => 'CFO', 'hoa_review' => 'Finance');
		foreach ($desks as $field => $desk) {
			if (isset($values[$field]) && $values[$field] === 'Deferred') {
				return 'Deferred By ' . $desk;
			}
		}
		return 'Deferred By AIE';
	}
	return null;
}

/* ------------------------------------------------------------------------- */
/* Claim Details Check (GET) — consumers, state persistence and retries       */
/* ------------------------------------------------------------------------- */

function hwc_claim_details_url($identity) {
	$base = HWC_CLAIM_DETAILS_URL;
	$sep = (strpos($base, '?') === false) ? '?' : '&';
	return $base . $sep . 'identity=' . rawurlencode((string) $identity);
}

/** Parse an RFC 7231 Retry-After value into seconds (delta-seconds or date). */
function hwc_retry_after_seconds($value) {
	$value = trim((string) $value);
	if ($value === '') {
		return null;
	}
	if (is_numeric($value)) {
		return max(0, (int) $value);
	}
	$when = strtotime($value);
	return $when === false ? null : max(0, $when - time());
}

function hwc_http_get_json($url, $token) {
	$retryAfter = null;
	$curl = curl_init($url);
	curl_setopt_array($curl, array(
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_CONNECTTIMEOUT => HWC_WORKFLOW_CONNECT_TIMEOUT,
		CURLOPT_TIMEOUT => HWC_WORKFLOW_TIMEOUT,
		CURLOPT_FOLLOWLOCATION => false,
		CURLOPT_HTTPHEADER => array('Authorization: Token ' . $token, 'Accept: application/json'),
		CURLOPT_HEADERFUNCTION => function ($ch, $header) use (&$retryAfter) {
			if (stripos($header, 'Retry-After:') === 0) {
				$retryAfter = hwc_retry_after_seconds(substr($header, 12));
			}
			return strlen($header);
		},
	));
	$response = curl_exec($curl);
	$errno = curl_errno($curl);
	$error = curl_error($curl);
	$code = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);
	return array(
		'code' => $code,
		'body' => $response === false ? '' : (string) $response,
		'error' => $errno ? $error : '',
		'retry_after' => $retryAfter,
	);
}

/**
 * Persist the FULL updated claim-details response into hwc_claim_state.
 * Original source timestamps are stored verbatim; a stale/older value never
 * overwrites a newer one. Hub-owned review decisions already recorded locally
 * are never replaced (prevents echoing a Hub callback back to Mavuno).
 */
function hwc_apply_claim_details($dbc, $claimId, $row) {
	$claim = hwc_claim_by_id($dbc, $claimId);
	if (!$claim || !is_array($row)) {
		return false;
	}
	$state = hwc_state_ensure($dbc, $claim, false);
	if (!$state) {
		return false;
	}

	$pairs = array(
		'incident_status'  => HWC_INCIDENT_VALUES,
		'claim_status'     => HWC_CLAIM_STATUSES,
		'payment_status'   => HWC_PAYMENT_VALUES,
	);
	foreach (HWC_REVIEW_FIELDS as $field) {
		$pairs[$field] = HWC_REVIEW_VALUES;
	}

	$sets = array();
	foreach ($pairs as $field => $allowed) {
		if (!array_key_exists($field, $row)) {
			continue;
		}
		$tsKey = $field . '_timestamp';
		if (in_array($field, HWC_HUB_REVIEW_FIELDS, true) && $state[$field] !== null) {
			continue;
		}
		$incoming = $row[$field];
		$parsed = hwc_parse_ts(array_key_exists($tsKey, $row) ? $row[$tsKey] : null);
		if (!$parsed[0]) {
			continue;
		}
		$ts = $parsed[1];

		if ($incoming === null || $incoming === '') {
			// A review with no applicable decision is null/null. Status/screening
			// keys are never blanked by a lookup.
			if (in_array($field, HWC_REVIEW_FIELDS, true)
				&& ($state[$field] !== null || $state[$tsKey] !== null)) {
				$sets[] = "$field = NULL";
				$sets[] = "$tsKey = NULL";
			}
			continue;
		}
		if (!in_array($incoming, $allowed, true) || $ts === null) {
			continue;
		}
		if ($state[$tsKey] !== null && strcmp($ts, $state[$tsKey]) < 0) {
			continue;
		}
		$sets[] = "$field = " . hwc_sql_value($dbc, $incoming);
		$sets[] = "$tsKey = " . hwc_sql_value($dbc, $ts);
	}
	if (array_key_exists('claim_comments', $row)) {
		$sets[] = 'claim_comments = ' . hwc_sql_value($dbc, trim((string) $row['claim_comments']));
	}
	if (!$sets) {
		return true;
	}
	return (bool) mysqli_query($dbc, "UPDATE hwc_claim_state SET " . implode(', ', $sets)
		. " WHERE claim_id = " . (int) $claimId);
}

/**
 * Delivery Requirements (proposal p.19): keep a visible, retryable record for
 * every failed claim-details GET, with identity, endpoint, payload, attempt
 * count, last/next attempt times, HTTP code and error message.
 */
function hwc_track_details_failure($dbc, $identity, $message, $httpCode = 0) {
	$identity = trim((string) $identity);
	if ($identity === '') {
		return 0;
	}
	$claim = hwc_claim_by_identity($dbc, $identity);
	$claimId = $claim ? (int) $claim['idclaims'] : 0;
	$payload = json_encode(array('identity' => $identity), JSON_UNESCAPED_SLASHES);
	$hash = hash('sha256', $payload);
	$idc = mysqli_real_escape_string($dbc, substr($identity, 0, 45));
	$pe = mysqli_real_escape_string($dbc, $payload);
	$he = mysqli_real_escape_string($dbc, $hash);
	$me = mysqli_real_escape_string($dbc, substr((string) $message, 0, 500));
	$code = (int) $httpCode;
	$max = HWC_WORKFLOW_MAX_ATTEMPTS;
	$now = hwc_now_utc();
	$next = hwc_utc_to_db(new DateTimeImmutable('+' . hwc_retry_delay_minutes(1) . ' minutes', new DateTimeZone('UTC')));

	$sql = "INSERT INTO hwc_delivery
			(claim_id, claim_identity, endpoint, method, payload, payload_hash, status, attempts,
			 max_attempts, last_attempt_at, next_retry_at, http_code, response_message)
			VALUES ($claimId, '$idc', 'hwc-claim-details', 'GET', '$pe', '$he', 'Pending', 1,
			 $max, " . hwc_sql_value($dbc, $now) . ", " . hwc_sql_value($dbc, $next) . ", $code, '$me')
			ON DUPLICATE KEY UPDATE
				id = LAST_INSERT_ID(id),
				status = 'Pending',
				attempts = attempts + 1,
				last_attempt_at = VALUES(last_attempt_at),
				next_retry_at = VALUES(next_retry_at),
				http_code = VALUES(http_code),
				response_message = VALUES(response_message)";
	if (!mysqli_query($dbc, $sql)) {
		hwc_log('claim-details failure tracking failed: ' . mysqli_error($dbc));
		return 0;
	}
	return (int) mysqli_insert_id($dbc);
}

/**
 * One call for every legacy consumer: decode the response, persist ALL new
 * contract fields into canonical state, and record a retryable failure when
 * the lookup did not return usable JSON. Never writes claims.status.
 */
function hwc_consumer_response($dbc, $identity, $response, $httpCode = 0) {
	$decoded = is_string($response) ? json_decode($response, true) : null;
	if (!is_array($decoded)) {
		hwc_track_details_failure($dbc, $identity, 'Invalid or empty claim-details response', $httpCode);
		return array('count' => 0, 'results' => array());
	}
	if (isset($decoded['results'][0]) && is_array($decoded['results'][0])) {
		$claim = hwc_claim_by_identity($dbc, $identity);
		if ($claim) {
			hwc_apply_claim_details($dbc, $claim['idclaims'], $decoded['results'][0]);
		}
	}
	return $decoded;
}

/** Retry failed claim-details GETs and apply any recovered response. */
function hwc_dispatch_details_gets($dbc, $limit = null, $dryRun = false) {
	$limit = $limit ? (int) $limit : HWC_WORKFLOW_BATCH;
	$summary = array('selected' => 0, 'sent' => 0, 'retry' => 0, 'failed' => 0, 'rows' => array());
	if (!HWC_WORKFLOW_CALLBACK_ENABLED) {
		$summary['message'] = 'HWC_WORKFLOW_CALLBACK_ENABLED is false';
		return $summary;
	}
	$q = mysqli_query($dbc, "SELECT * FROM hwc_delivery
		WHERE status = 'Pending' AND endpoint = 'hwc-claim-details' AND method = 'GET'
		  AND (next_retry_at IS NULL OR next_retry_at <= UTC_TIMESTAMP(3))
		ORDER BY id ASC LIMIT $limit");
	if (!$q) {
		$summary['message'] = mysqli_error($dbc);
		return $summary;
	}

	$token = null;
	$authRefreshed = false;
	while ($row = mysqli_fetch_assoc($q)) {
		$summary['selected']++;
		if ($dryRun) {
			$summary['rows'][] = array('id' => (int) $row['id'], 'claim' => $row['claim_identity'], 'status' => 'dry-run');
			continue;
		}
		if ($token === null) {
			$token = hwc_mavuno_token();
			if (!$token) {
				$summary['message'] = 'Could not obtain a Mavuno token';
				break;
			}
		}
		$payload = json_decode($row['payload'], true);
		$identity = (is_array($payload) && isset($payload['identity'])) ? $payload['identity'] : $row['claim_identity'];
		$response = hwc_http_get_json(hwc_claim_details_url($identity), $token);
		if (($response['code'] === 401 || $response['code'] === 403) && !$authRefreshed) {
			$authRefreshed = true;
			$freshToken = hwc_mavuno_token(true);
			if ($freshToken) {
				$token = $freshToken;
				$response = hwc_http_get_json(hwc_claim_details_url($identity), $token);
			}
		}
		$attempts = (int) $row['attempts'] + 1;
		$id = (int) $row['id'];
		$now = hwc_now_utc();
		$decoded = json_decode($response['body'], true);
		$accepted = ($response['error'] === '' && $response['code'] === 200 && is_array($decoded));

		if ($accepted) {
			$results = isset($decoded['results']) ? $decoded['results'] : array();
			if (isset($results[0]) && is_array($results[0])) {
				$claim = hwc_claim_by_identity($dbc, $identity);
				if ($claim) {
					hwc_apply_claim_details($dbc, $claim['idclaims'], $results[0]);
				}
			}
			mysqli_query($dbc, "UPDATE hwc_delivery SET status = 'Sent', attempts = $attempts,
				last_attempt_at = " . hwc_sql_value($dbc, $now) . ", next_retry_at = NULL,
				http_code = 200, response_message = 'OK' WHERE id = $id");
			$summary['sent']++;
			$summary['rows'][] = array('id' => $id, 'claim' => $row['claim_identity'], 'status' => 'Sent', 'http' => 200);
			continue;
		}

		$message = $response['error'] !== '' ? $response['error'] : substr($response['body'], 0, 500);
		$code = (int) $response['code'];
		$retryable = ($response['error'] !== '' || $code === 0 || $code === 429 || $code >= 500);
		if ($retryable && $attempts < (int) $row['max_attempts']) {
			$delay = ($response['retry_after'] !== null && $response['retry_after'] > 0)
				? (int) ceil($response['retry_after'] / 60) : hwc_retry_delay_minutes($attempts);
			$next = hwc_utc_to_db(new DateTimeImmutable('+' . max(1, $delay) . ' minutes', new DateTimeZone('UTC')));
			mysqli_query($dbc, "UPDATE hwc_delivery SET status = 'Pending', attempts = $attempts,
				last_attempt_at = " . hwc_sql_value($dbc, $now) . ", next_retry_at = " . hwc_sql_value($dbc, $next) . ",
				http_code = $code, response_message = " . hwc_sql_value($dbc, $message) . " WHERE id = $id");
			$summary['retry']++;
			$summary['rows'][] = array('id' => $id, 'claim' => $row['claim_identity'], 'status' => 'Retry', 'http' => $code);
		} else {
			mysqli_query($dbc, "UPDATE hwc_delivery SET status = 'Failed', attempts = $attempts,
				last_attempt_at = " . hwc_sql_value($dbc, $now) . ", next_retry_at = NULL,
				http_code = $code, response_message = " . hwc_sql_value($dbc, $message) . " WHERE id = $id");
			$summary['failed']++;
			$summary['rows'][] = array('id' => $id, 'claim' => $row['claim_identity'], 'status' => 'Failed', 'http' => $code);
			hwc_log("claim-details GET $id failed permanently (http=$code): $message");
		}
	}
	return $summary;
}
