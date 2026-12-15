<?php
include_once("config/kws.php");

define("LOG_FILE", "logs/Mobile_moneyPayments.log");
date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d h:i:sa');
$TimeAffected=date('Y/m/d H:i:s');
$claim_date_time=date('YmdHis');

include_once("config/kws_pays.php");

require_once('ds/db_connect.php');
@session_start();

$usr=@trim(mysqli_real_escape_string($dbc,base64_decode($_REQUEST['case'])));

if(!empty($usr)){
	$selectsCase="SELECT * FROM invoices WHERE claim_id='$usr'";
	$queryssCase=@mysqli_query($dbc,$selectsCase);
	$countes_number=@mysqli_num_rows($queryssCase);

	if($countes_number > 0){
		$rw_user_emps_data=@mysqli_fetch_array($queryssCase,MYSQLI_ASSOC);
		
		$claim_id='Claim'.$rw_user_emps_data['claim_id'];
		$claim_id_number=$rw_user_emps_data['claim_id'];
		$claim_type=$rw_user_emps_data['claim_type'];
		$amount=$rw_user_emps_data['amount'];	
		$claim_status=$rw_user_emps_data['status'];
		
		if($claim_status==1){
			$_SESSION['case_res']=base64_encode('Payment Already done');
			$_SESSION['case_res_s']=base64_encode('REJECTED');
			
			header("LOCATION:inv");
		}else{		
			$txnNarrative='Claims Payment for Claim ID : '.$claim_id.' Claim Type :'.$claim_type;
			$txn_Narrative='Claims Payment for Claim ID : '.$claim_id.' Claim Type :'.$claim_type .' Amount : '.$amount;
			
			$selectsClaim_data="SELECT Claimant,NOKContacts,cellphone FROM claims WHERE idclaims='$claim_id_number'";
			$querysClaims=@mysqli_query($dbc,$selectsClaim_data);
			$rw_user_claims=@mysqli_fetch_array($querysClaims,MYSQLI_ASSOC);
			$name=$rw_user_claims['Claimant'];
			$dbsReferenceId=$claim_id_number.''.$rw_user_claims['cellphone'];
			$disburse_to=$rw_user_claims['NOKContacts'];									
			$addressLine1=$rw_user_claims['exactlocation'];
			$addressLine2=$rw_user_claims['subcounty'];
			$town=$rw_user_claims['county'];
			$postCode='00000';
			
			$sql="INSERT INTO audit (action,date_time, user, userActedon)
				VALUES('MPesa- Approving and initiating $txn_Narrative','$TimeAffected','$user_naa','$claim_id_number')";
			$result = mysqli_query($dbc ,$sql);
						
			include("py/POST_to_Mpesa.php");
		}		
	}else{
		@error_log("[INFO: " . date("Y-m-d H:i:s") . "] MPESA : Claim is missing from the list \n", 3, LOG_FILE);
		$_SESSION['case_res']=base64_encode('Claim is missing from the list');
		$_SESSION['case_res_s']=base64_encode('REJECTED');
		
		header("LOCATION:inv");
	}	
}else{
	@error_log("[INFO: " . date("Y-m-d H:i:s") . "] MPESA : Claim is missing \n", 3, LOG_FILE);
	$_SESSION['case_res']=base64_encode('Claim is missing ');
	$_SESSION['case_res_s']=base64_encode('REJECTED');
	header("LOCATION:inv");
}
?>