<?php
/**
 * Explicit Claims Hub workflow actions
 *
 * The proposal requires CLOSED to be sent explicitly ("FULLY_PAID does not
 * imply closure") and allows a DEFERRED/CLOSED claim to be reopened. Neither
 * transition exists in the legacy desk screens, so they live here.
 */
include_once("config/kws.php");
include_once("hwc_api.php");

if (empty($_SESSION['userlogs_d'])) {
	header("location: login");
	exit;
}
$allowed_roles = array('Admin', 'CFO', 'Finance Level 2', 'Head of Account', 'PS', 'AIE');
if (!in_array($_acc_, $allowed_roles, true)) {
	header("location: login");
	exit;
}

$notice = '';
$noticeClass = 'alert-info';
$identity = isset($_REQUEST['identity']) ? trim((string) $_REQUEST['identity']) : '';

if (isset($_POST['hwc_action'])) {
	$identity = trim((string) @$_POST['identity']);
	$reason = trim((string) @$_POST['reason']);
	$claim = hwc_claim_by_identity($dbc, $identity);
	if ($identity === '' || !$claim) {
		$notice = 'Claim not found for identity: ' . htmlspecialchars($identity);
		$noticeClass = 'alert-danger';
	} elseif ($_POST['hwc_action'] === 'close') {
		$res = hwc_workflow_close($dbc, $claim['idclaims'], $reason);
		$notice = $res['ok'] ? 'Claim closed; one CLOSED callback queued.' : htmlspecialchars($res['message']);
		$noticeClass = $res['ok'] ? 'alert-success' : 'alert-danger';
	} elseif ($_POST['hwc_action'] === 'reopen') {
		$res = hwc_workflow_reopen($dbc, $claim['idclaims'], $reason);
		$notice = $res['ok'] ? 'Claim reopened; one PENDING_CLAIM_ANALYST_REVIEW callback queued.' : htmlspecialchars($res['message']);
		$noticeClass = $res['ok'] ? 'alert-success' : 'alert-danger';
	}
}

$state = null;
if ($identity !== '') {
	$claim = hwc_claim_by_identity($dbc, $identity);
	if ($claim) {
		$state = hwc_state_reload($dbc, $claim['idclaims']);
	}
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>::: HWC Workflow Actions :::</title>
	<link rel="stylesheet" href="vendor/bootstrap/dist/css/bootstrap.css" />
	<link rel="stylesheet" href="styles/style.css">
</head>
<body class="fixed-navbar">
<div class="container" style="margin-top:30px;max-width:900px">
	<h2>HWC — explicit workflow actions</h2>
	<p class="text-muted">Payment does not close a claim. Use this page to close or reopen a claim explicitly; every action queues exactly one callback in <code>hwc_delivery</code>.</p>

	<?php if ($notice !== '') { ?>
		<div class="alert <?php echo $noticeClass; ?>"><?php echo $notice; ?></div>
	<?php } ?>

	<form method="post" action="hwc_workflow_actions.php" class="form-horizontal" style="margin-top:20px">
		<div class="form-group">
			<label class="col-sm-3 control-label">Claim identity</label>
			<div class="col-sm-9">
				<input type="text" name="identity" class="form-control" required
				       value="<?php echo htmlspecialchars($identity); ?>"
				       placeholder="TAS-EXAMPLE-001, CMD8C3VV or numeric idclaims">
			</div>
		</div>
		<div class="form-group">
			<label class="col-sm-3 control-label">Reason</label>
			<div class="col-sm-9">
				<input type="text" name="reason" class="form-control" required
				       placeholder="Required for reopening and for closure without full payment">
			</div>
		</div>
		<div class="form-group">
			<div class="col-sm-offset-3 col-sm-9">
				<button type="submit" name="hwc_action" value="close" class="btn btn-danger">Close claim</button>
				<button type="submit" name="hwc_action" value="reopen" class="btn btn-warning">Reopen claim</button>
			</div>
		</div>
	</form>

	<?php if ($state) { ?>
		<h4>Current canonical state</h4>
		<table class="table table-bordered table-condensed">
			<?php foreach (array('claim_identity','incident_status','claim_status','payment_status',
				'aie_review','ps_review','cfo_review','hoa_review','claim_comments',
				'field_data_accepted_at','claim_status_timestamp','payment_status_timestamp') as $key) { ?>
				<tr><th style="width:35%"><?php echo htmlspecialchars($key); ?></th>
				    <td><?php echo htmlspecialchars((string) $state[$key]); ?></td></tr>
			<?php } ?>
		</table>
	<?php } ?>
</div>
</body>
</html>
