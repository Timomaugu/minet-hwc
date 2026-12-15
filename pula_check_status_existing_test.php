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

$task_id='11977';

/*
TAS11637
TAS11934
TAS11970
TAS11971
TAS12055
*/

//11637,11934,11970,11971,12055

//PULA Check Existing
include("pula_token_gen.php");

$claim_check="SELECT status, mode_payment, datereported, subcounty, exactlocation, ward, NOKName, NOKContacts, idclaims, county, cellphone, Claimant, category, id_no FROM claims WHERE idclaims IN ($task_id)";
$reuser =mysqli_query($dbc,$claim_check);
$count_num=mysqli_num_rows($reuser);

if($count_num < 1){
	
}else{
	while($rwNames=mysqli_fetch_array($reuser,MYSQLI_ASSOC)){
		
		$Claimants=$rwNames['idclaims'];
		$Claimant_id=$rwNames['idclaims'];
		$externalId='INC'.$rwNames['idclaims'];
		$taskIdentity='TAS'.$rwNames['idclaims'];
		$title='Claim Reporting No '.$rwNames['idclaims'];	
		$idclaims=$rwNames['idclaims'];
		$type_sent=$rwNames['category'];
		$internal_status=$rwNames['status'];	
		
		if($type_sent =='Livestock' OR $type_sent=='Livestock Predation'){
			$types = 'Livestock Predation';
		}elseif($type_sent =='Property Damage'){
			$types = 'Property Destruction';
		}else{
			$types = 'Crop Damage';
		}
		
						
		$url="https://mavuno-api-staging.pula.cloud/api/hwc-claim-details/?identity=$taskIdentity";
		
		$curl = curl_init();
		curl_setopt_array($curl, array(
		  CURLOPT_URL => $url,
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => '',
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 0,
		  CURLOPT_FOLLOWLOCATION => true,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => 'GET',
		  CURLOPT_HTTPHEADER => array(
			"Authorization: Token $data"
		  ),
		));
		
		$response = curl_exec($curl);
		curl_close($curl);
			
		$data_convert=json_decode($response, true);
		$counts=@$data_convert['count'];
		$results=@$data_convert['results'];
		
		print_r($response);
			
		//@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Response from Pula ".var_export($results,true)."\n", 3, LOG_FILE);

	}
}
?>
