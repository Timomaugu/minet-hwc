<?php
header("X-XSS-Protection: 1; mode=block");
ob_start();

include_once("ds/db_connect.php");

//$ipAddress = $_SERVER['REMOTE_ADDR'];
date_default_timezone_set("Africa/Nairobi");
$TimeAffected=date('Y/m/d H:i:s');

$claims_hub_status='KWS Rejected';

$claim_check="SELECT * FROM hwc.audit WHERE claim_id IS NOT NULL AND action LIKE '%$claims_hub_status%'";
$reuser =mysqli_query($dbc,$claim_check);
while($rwNames=mysqli_fetch_array($reuser,MYSQLI_ASSOC)){
		
	$claim_id=$rwNames['claim_id'];
	
	$insertauditUPDATEpass="UPDATE claims SET status='$claims_hub_status', claim_check='Updated' WHERE idclaims='$claim_id'";
	$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
	
	echo "Claim ID Done : ".$claim_id.'<br>';
	
}

?>