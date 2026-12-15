<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

@define("LOG_FILE", "logs/USSD_CLAIMS_RESEND.log");

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d h:i:sa');
$TimeAffected=date('Y/m/d H:i:s');

$Dat_es=date('Y-m-d');
$ti_mes=date('H:i:s');
$dates_times=$Dat_es.'T'.$ti_mes.'.000+0000';

$Date=date('Y/m/d');	

include_once("ds/db_connect.php");

$claim_check="SELECT * FROM claims WHERE idclaims ='13105'";
//$claim_check="SELECT * FROM claims WHERE claim_check IS NULL";
$reuser =mysqli_query($dbc,$claim_check);
while($rwNames=mysqli_fetch_array($reuser,MYSQLI_ASSOC)){
	$Claimants=$rwNames['idclaims'];
	$Claimant_id=$rwNames['idclaims'];
	$claim_id=$rwNames['idclaims'];
	$externalId='INC'.$rwNames['idclaims'];
	$taskIdentity='TAS'.$rwNames['idclaims'];
	//$taskIdentity='TAS1490';
	$title='Claim Reporting No '.$rwNames['idclaims'];	
	$idclaims=$rwNames['idclaims'];
	$type_sent=ucwords($rwNames['category']);
	$current_claim_status=strtolower($rwNames['status']);
		
	if(strtolower($type_sent) =='livestock' OR strtolower($type_sent)=='livestock predation'){
		$types = 'Livestock Predation';
	}elseif(strtolower($type_sent) =='property damage' OR strtolower($type_sent) =='property destruction'){
		$types = 'Property Destruction';
	}elseif(strtolower($type_sent) =='crop damage'){
		$types = 'Crop Damage';
	}else{
		$types = '';
	}
	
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
	$countys=mysqli_real_escape_string($dbc,str_replace("'","",trim($rwNames['county'])));
	$Dat_es=date('Y-m-d', strtotime($rwNames['datereported']));
	$ti_mes=date('H:i:s', strtotime($rwNames['datereported']));	
	$dates_times=$Dat_es.'T'.$ti_mes.'.000000Z';
	
	if(strtolower($countys)=='taita taveta' OR strtolower($countys)=='laikipia' OR strtolower($countys)=='baringo'){	
		include('faile_export_to_ab.php');
	}else{		
		//include('faile_post_pula.php');
	}
}

echo json_encode($response);

?>					