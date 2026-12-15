<?php
$url_1=str_replace("/hwc/","",$_SERVER['REQUEST_URI']);
?>

<div class="text-center m-b-md" id="wizardControl">
	<a <?php if($url_1=='exec_performances.php'){echo 'class="btn btn-success"';}else{echo 'class="btn btn-default"';}?> href="exec_performances.php"><i class="fa fa-list-ol" aria-hidden="true"></i> Overall National View </a>
	<a <?php if($url_1=='exec_claim_county.php'){echo 'class="btn btn-success"';}else{echo 'class="btn btn-default"';}?> href="exec_claim_county.php"><i class="fa fa-database" aria-hidden="true"></i> Overall County View </a>
	<a <?php if($url_1=='exec_performances_per_county.php'){echo 'class="btn btn-success"';}else{echo 'class="btn btn-default"';}?> href="exec_performances_per_county.php"><i class="fa fa-bars" aria-hidden="true"></i> Per County </a>				
	<a <?php if($url_1=='exec_claim_admin.php'){echo 'class="btn btn-success"';}else{echo 'class="btn btn-default"';}?> href="exec_claim_admin.php"><i class="fa fa-bar-chart" aria-hidden="true"></i> Claims Administrator </a>				
</div>	