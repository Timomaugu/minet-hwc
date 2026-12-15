<?php
/**
 * HWC <-> Mavuno integration configuration.
 *
 * Every value can be overridden with an environment variable so the same code
 * runs on staging and production without edits. 
 */

if (!defined('HWC_INTEGRATION_LOADED')) {
	define('HWC_INTEGRATION_LOADED', true);

	if (!function_exists('hwc_env')) {
		function hwc_env($key, $default = null) {
			$value = getenv($key);
			if ($value === false || $value === '') {
				return $default;
			}
			return $value;
		}
	}

	define('HWC_MAVUNO_API_BASE', rtrim(hwc_env('HWC_MAVUNO_API_BASE', 'https://mavuno-api-staging.pula.cloud'), '/'));

	define('HWC_WORKFLOW_URL', hwc_env('HWC_WORKFLOW_URL', HWC_MAVUNO_API_BASE . '/api/hwc-workflow-status/'));
	define('HWC_CLAIM_DETAILS_URL', hwc_env('HWC_CLAIM_DETAILS_URL', HWC_MAVUNO_API_BASE . '/api/hwc-claim-details/'));
	define('HWC_MAVUNO_LOGIN_URL', hwc_env('HWC_MAVUNO_LOGIN_URL', HWC_MAVUNO_API_BASE . '/api/login/'));

	// Mavuno login credentials. 
	define('HWC_MAVUNO_USERNAME', hwc_env('HWC_MAVUNO_USERNAME', 'minet'));
	define('HWC_MAVUNO_PASSWORD', hwc_env('HWC_MAVUNO_PASSWORD', '@hwc_#29vTw8'));

	// Master switch for the dispatcher. While false, decisions keep queueing in
	// hwc_delivery as Pending and nothing is sent to Mavuno.
	$hwc_callback_enabled = hwc_env('HWC_WORKFLOW_CALLBACK_ENABLED', 'true');
	define('HWC_WORKFLOW_CALLBACK_ENABLED', filter_var($hwc_callback_enabled, FILTER_VALIDATE_BOOLEAN));

	// The retired /api/hwc-kws-report/ callback. Kept false after cutover.
	$hwc_kws_enabled = hwc_env('HWC_KWS_REPORT_ENABLED', 'false');
	define('HWC_KWS_REPORT_ENABLED', filter_var($hwc_kws_enabled, FILTER_VALIDATE_BOOLEAN));

	// Delivery policy: initial attempt + 3 retries, at least an hour apart.
	define('HWC_WORKFLOW_MAX_ATTEMPTS', (int) hwc_env('HWC_WORKFLOW_MAX_ATTEMPTS', 4));
	define('HWC_WORKFLOW_RETRY_MINUTES', hwc_env('HWC_WORKFLOW_RETRY_MINUTES', '60,120,240'));
	define('HWC_WORKFLOW_CONNECT_TIMEOUT', (int) hwc_env('HWC_WORKFLOW_CONNECT_TIMEOUT', 10));
	define('HWC_WORKFLOW_TIMEOUT', (int) hwc_env('HWC_WORKFLOW_TIMEOUT', 30));
	define('HWC_WORKFLOW_BATCH', (int) hwc_env('HWC_WORKFLOW_BATCH', 50));

	// Inbound bearer tokens expire after this many days (existing policy).
	define('HWC_TOKEN_TTL_DAYS', (int) hwc_env('HWC_TOKEN_TTL_DAYS', 7));

	
	define('HWC_REQUIRE_FULL_STATUS_ENVELOPE', filter_var(hwc_env('HWC_REQUIRE_FULL_STATUS_ENVELOPE', 'false'), FILTER_VALIDATE_BOOLEAN));
	define('HWC_REQUIRE_AIE_READINESS', filter_var(hwc_env('HWC_REQUIRE_AIE_READINESS', 'true'), FILTER_VALIDATE_BOOLEAN));
	define('HWC_SYNC_LEGACY_STATUS', filter_var(hwc_env('HWC_SYNC_LEGACY_STATUS', 'true'), FILTER_VALIDATE_BOOLEAN));

	define('HWC_LOG_FILE', hwc_env('HWC_LOG_FILE', 'logs/HWC_Workflow.log'));
}
