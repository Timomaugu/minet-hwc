<?php
header("X-XSS-Protection: 1; mode=block");
ob_start();
//error_reporting(0);

@define("LOG_FILE", "logs/Claims_Check_PULA.log");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once("ds/db_connect.php");

//$ipAddress = $_SERVER['REMOTE_ADDR'];
date_default_timezone_set("Africa/Nairobi");
$TimeAffected=date('Y/m/d H:i:s');

//PULA Check Existing
include("pula_token_gen.php");

$claim_check="SELECT mode_payment, datereported, subcounty, exactlocation, ward, NOKName, NOKContacts, idclaims, county, cellphone, Claimant, category, id_no FROM claims WHERE county IN ('narok', 'kajiado', 'meru') AND external_id IS NULL AND status ='Reported'";
$reuser =mysqli_query($dbc,$claim_check);
while($rwNames=mysqli_fetch_array($reuser,MYSQLI_ASSOC)){
	
	$Claimants=$rwNames['idclaims'];
	$Claimant_id=$rwNames['idclaims'];
	$externalId='INC'.$rwNames['idclaims'];
	$taskIdentity='TAS'.$rwNames['idclaims'];
	$title='Claim Reporting No '.$rwNames['idclaims'];	
	$idclaims=$rwNames['idclaims'];
	$type_sent=$rwNames['category'];
	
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
	$Dat_es=date('Y/m/d', strtotime($rwNames['datereported']));
	$ti_mes=date('H:i:s', strtotime($rwNames['datereported']));	
	$dates_times=$Dat_es.'T'.$ti_mes.'.000+0000';
	
	//@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Response from Pula ".var_export($results,true)."\n", 3, LOG_FILE);
	
	$data_sent='{
		"title": "'.$title.'",
		"description": "'.$types.'",
		"taskType": "Report an incidence",
		"taskAction": "NEW",
		"taskIdentity": "'.$taskIdentity.'",
		"customerName": "'.$FullName.'",
		"customerPhone": "'.$ContactDetails.'",
		"reporterPhone": "'.$PhoneNo.'",
		"kinsPhone": "'.$NoK.'",
		"nokContact":"'.$NoK.'",
		"idNumber":"'.$IdNo.'",
		"modeofPayment":"'.$ModeofPayment.'",
		"taskAddress": {
			"street1": "'.$ward.'",
			"county" : "'.$county.'",
			"street2": "'.$village.'",
			"subCounty": "'.$subcounty.'"
		},
		"appointmentDate": "'.$dates_times.'"
	}';
			
	//Sending to pula

	$curl = curl_init();
	curl_setopt_array($curl, array(
	  CURLOPT_URL => 'https://mavuno-api-staging.pula.cloud/api/hwc-claimant/',
	  CURLOPT_RETURNTRANSFER => true,
	  CURLOPT_ENCODING => '',
	  CURLOPT_MAXREDIRS => 10,
	  CURLOPT_TIMEOUT => 0,
	  CURLOPT_HEADER => true, 
	  //CURLOPT_TIMEOUT_MS => 600,
	  CURLOPT_FOLLOWLOCATION => true,
	  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	  CURLOPT_CUSTOMREQUEST => 'POST',
	  CURLOPT_POSTFIELDS =>'{
		"title": "'.$title.'",
		"description": "'.$types.'",
		"taskType": "Report an incidence",
		"taskAction": "NEW",
		"taskIdentity": "'.$taskIdentity.'",
		"customerName": "'.$FullName.'",
		"customerPhone": "'.$ContactDetails.'",
		"reporterPhone": "'.$PhoneNo.'",
		"kinsPhone": "'.$NoK.'",
		"nokContact":"'.$NoK.'",
		"idNumber":"'.$IdNo.'",
		"modeofPayment":"'.$ModeofPayment.'",
		"taskAddress": {
			"street1": "'.$ward.'",
			"street2": "'.$village.'",
			"Subcounty": "'.$subcounty.'",
			"county": "'.$county.'"
		},
		"appointmentDate": "'.$dates_times.'"
	}		
	',
	  CURLOPT_HTTPHEADER => array(  
		'Content-Type: application/json',
		'Authorization: Basic bWluZXQ6QGh3Y18jMjl2VHc4'
	  ),
	));

	$response = curl_exec($curl);
	$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	$http_Code = curl_getinfo($curl, CURLINFO_HTTP_CODE).'_sent';
	curl_close($curl);
	
	echo $response;

	if($httpCode =='201' OR $httpCode =='200'){
		$insertauditUPDATEpass="UPDATE claims SET external_id='$http_Code' WHERE idclaims='$Claimants'";
		$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
	}	
}

?>
