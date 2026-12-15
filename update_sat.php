<?php
@session_start();	
$ipAddress = $_SERVER['REMOTE_ADDR'];

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d h:i:sa');
$TimeAffected=date('Y/m/d H:i:s');
$Date=date('Y/m/d');

include_once("ds/db_connect.php");	

$select_claim="SELECT * FROM claims_updates_test";
$querys_claims=@mysqli_query($dbc,$select_claim);
while($rwClaimant=@mysqli_fetch_array($querys_claims,MYSQLI_ASSOC)){
	$estimated_amount=0;
	$status=$rwClaimant['claim_status'];
	$claim_id=$rwClaimant['claim_id'];
	$reason=mysqli_real_escape_string($dbc,$rwClaimant['claim_reason']);
	$user_naa='API';
	
	$update_claim="UPDATE claims SET status='$status', estimated_amount='$estimated_amount' WHERE idclaims='$claim_id'";
	$querys_update_claims=@mysqli_query($dbc,$update_claim);
		
	$sql="INSERT INTO audit (action,date_time, user, msg, claim_id)
		VALUES('Verifing Claim - Claimant ID : $claim_id($status), Estimate Amount: $estimated_amount','$TimeAffected','$user_naa','$reason','$claim_id')";
	$result = mysqli_query($dbc ,$sql);	
}

?>