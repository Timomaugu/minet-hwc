<?php
/**
 * Shared Mavuno API login.
 *
 * Both the workflow dispatcher and the legacy scripts that include
 * pula_token_gen.php must obtain their token from the SAME Mavuno host as the
 * endpoint they call. The URL and credentials come from HwcIntegration.php,
 * which derives them from HWC_MAVUNO_API_BASE.
 */

require_once __DIR__ . '/config/HwcIntegration.php';

if (!function_exists('hwc_mavuno_login')) {
	/**
	 * POST /api/login/ and return the token, or null on any failure.
	 */
	function hwc_mavuno_login() {
		if (!function_exists('curl_init')) {
			return null;
		}
		$body = json_encode(array(
			'username' => HWC_MAVUNO_USERNAME,
			'password' => HWC_MAVUNO_PASSWORD,
		));
		$curl = curl_init(HWC_MAVUNO_LOGIN_URL);
		curl_setopt_array($curl, array(
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_CONNECTTIMEOUT => HWC_WORKFLOW_CONNECT_TIMEOUT,
			CURLOPT_TIMEOUT => HWC_WORKFLOW_TIMEOUT,
			CURLOPT_FOLLOWLOCATION => false,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_POSTFIELDS => $body,
			CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
		));
		$response = curl_exec($curl);
		$errno = curl_errno($curl);
		$code = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
		curl_close($curl);

		if ($response === false || $errno !== 0 || $code < 200 || $code >= 300) {
			return null;
		}
		$decoded = json_decode($response, true);
		return (is_array($decoded) && !empty($decoded['token'])) ? (string) $decoded['token'] : null;
	}
}
