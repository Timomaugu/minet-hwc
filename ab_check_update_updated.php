<?php
header("X-XSS-Protection: 1; mode=block");
ob_start();
//error_reporting(0);

@define("LOG_FILE", "logs/Claims_Check_AB.log");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once("ds/db_connect.php");

//$ipAddress = $_SERVER['REMOTE_ADDR'];
date_default_timezone_set("Africa/Nairobi");
$TimeAffected=date('Y/m/d H:i:s');

//AB Check Existing

@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data \n", 3, LOG_FILE);

$claim_check="SELECT status, mode_payment, datereported, subcounty, exactlocation, ward, NOKName, NOKContacts, idclaims, county, cellphone, Claimant, category, id_no FROM claims WHERE status NOT IN ('declined','Rejected','Approved','closed','Approved By AIE','Approved By Finance', 'Approved By PS','Approved By CFO', 'Declined By Finance', 'Declined By PS','Declined By CFO') ORDER BY idclaims DESC";
$reuser =mysqli_query($dbc,$claim_check);
$count_num=mysqli_num_rows($reuser);

while($rwNames=mysqli_fetch_array($reuser,MYSQLI_ASSOC)){		
	$Claimants=$rwNames['idclaims'];
	$Claimant_id=$rwNames['idclaims'];
	$claim_id=$rwNames['idclaims'];
	$externalId='INC'.$rwNames['idclaims'];
	$taskIdentity='TAS'.$rwNames['idclaims'];
	$title='Claim Reporting No '.$rwNames['idclaims'];	
	$idclaims=$rwNames['idclaims'];
	$type_sent=$rwNames['category'];
	$id_no=$rwNames['id_no'];	
	$cellphone=$rwNames['cellphone'];
	$current_claim_status=strtolower($rwNames['status']);
	
	if($type_sent =='Livestock' OR $type_sent=='Livestock Predation'){
		$types = 'Livestock Predation';
	}elseif($type_sent =='Property Damage'){
		$types = 'Property Destruction';
	}else{
		$types = 'Crop Damage';
	}
	
	@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data ".$types."\n", 3, LOG_FILE);
	
	$FullName=mysqli_real_escape_string($dbc,str_replace("'","",trim($rwNames['Claimant'])));
	$ContactDetails=mysqli_real_escape_string($dbc,str_replace("'","",trim($rwNames['NOKContacts'])));
	$PhoneNo=mysqli_real_escape_string($dbc,str_replace("'","",trim($rwNames['cellphone'])));
	$NoK=mysqli_real_escape_string($dbc,str_replace("'","",trim($rwNames['NOKName'])));
	if($rwNames['id_no']==""){
		$IdNo=mysqli_real_escape_string($dbc,str_replace("'","",trim($rwNames['cellphone'])));
	}else{
		$IdNo=mysqli_real_escape_string($dbc,str_replace("'","",trim($rwNames['id_no'])));
	}
	
	$ModeofPayment=$rwNames['mode_payment'];
	$ward=mysqli_real_escape_string($dbc,str_replace("'","",trim($rwNames['ward'])));
	$village=mysqli_real_escape_string($dbc,str_replace("'","",trim($rwNames['exactlocation'])));
	$subcounty=mysqli_real_escape_string($dbc,str_replace("'","",trim($rwNames['subcounty'])));
	$county=mysqli_real_escape_string($dbc,str_replace("'","",trim($rwNames['county'])));
	$Dat_es=date('Y/m/d', strtotime($rwNames['datereported']));
	$ti_mes=date('H:i:s', strtotime($rwNames['datereported']));	
	$dates_times=$Dat_es.'T'.$ti_mes.'.000+0000';
			
	$claim_audit = "SELECT audit_id, action FROM audit WHERE claim_id = '$Claimant_id' AND user !='AB Enthios Claim Analyst' AND action like '%KWS rejected%' ORDER BY audit_id DESC";
	$reuser_audit = mysqli_query($dbc,$claim_audit);	
	$num_rows_count = mysqli_num_rows($reuser_audit);
	
	if($num_rows_count > 0){
		$insertauditUPDATEpass="UPDATE claims SET status='KWS rejected' WHERE idclaims='$claim_id' AND status !='closed'";
		$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
	}
	
	
	/*
	$insertauditUPDATEpass="UPDATE claims SET status='$claims_hub_status' WHERE idclaims='$claim_id' AND status !='closed'";
	$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
		
	//echo "TASK ID : ".$claim_id." National ID : ".$claimant_national_id." Phone Number : ".$claimant_phone_no." Date Time ".$date_time_of_occurrence." Date Reported ".$date_time_of_reported."<br>";

	if($claimant_national_id !=""){
		$insertauditUPDATEpass="UPDATE claims SET id_no='$claimant_national_id', claim_check='ID Phone' WHERE idclaims='$claim_id' AND status !='closed'";
		$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
	}
	
	if($claimant_phone_no !=""){
		$insertauditUPDATEpass="UPDATE claims SET cellphone='$claimant_phone_no', claim_check='Phone' WHERE idclaims='$claim_id' AND status !='closed'";
		$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
	}
	*/	
}

?>