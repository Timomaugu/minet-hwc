<?php
/**
 * Claims Hub -> Mavuno workflow status dispatcher.
 *
 * Run from cron every five minutes, for example:
 *   * /5 * * * * php /path/to/hwc/hwc_workflow_dispatch.php >> /path/to/hwc/logs/HWC_Workflow_cron.log 2>&1
 *
 * Nothing is sent while HWC_WORKFLOW_CALLBACK_ENABLED is false; decisions keep
 * accumulating in hwc_delivery as Pending.
 */

if (PHP_SAPI !== 'cli') {
	http_response_code(403);
	echo "This script runs from the command line only.\n";
	exit(1);
}

include_once(__DIR__ . '/ds/db_connect.php');
include_once(__DIR__ . '/hwc_api.php');

date_default_timezone_set('Africa/Nairobi');

$limit = null;
$dryRun = false;
foreach (array_slice($argv, 1) as $arg) {
	if (strpos($arg, '--limit=') === 0) {
		$limit = (int) substr($arg, 8);
	} elseif ($arg === '--dry-run') {
		$dryRun = true;
	}
}

if (!HWC_WORKFLOW_CALLBACK_ENABLED) {
	echo "HWC_WORKFLOW_CALLBACK_ENABLED is false; callbacks will not be sent.\n";
	exit(0);
}

$summary = hwc_dispatch_pending($dbc, $limit, $dryRun);
$getSummary = hwc_dispatch_details_gets($dbc, $limit, $dryRun);

foreach (array('POST workflow-status' => $summary, 'GET claim-details' => $getSummary) as $label => $result) {
	echo "$label: selected={$result['selected']} sent={$result['sent']} retry={$result['retry']} failed={$result['failed']}\n";
	foreach ($result['rows'] as $row) {
		echo "  #{$row['id']} {$row['claim']} {$row['status']}" . (isset($row['http']) ? " http={$row['http']}" : '') . "\n";
	}
	if (isset($result['message'])) {
		echo "  note: {$result['message']}\n";
	}
}

hwc_log("dispatch run: post selected={$summary['selected']} sent={$summary['sent']} retry={$summary['retry']} failed={$summary['failed']}"
	. " | get selected={$getSummary['selected']} sent={$getSummary['sent']} retry={$getSummary['retry']} failed={$getSummary['failed']}");
exit(0);