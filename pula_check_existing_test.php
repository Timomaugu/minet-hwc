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
include_once("hwc_api.php");

//$ipAddress = $_SERVER['REMOTE_ADDR'];
date_default_timezone_set("Africa/Nairobi");
$TimeAffected=date('Y/m/d H:i:s');

//PULA Check Existing
include("pula_token_gen.php");

$claim_check_t="4281";

$claim_check="SELECT status, mode_payment, datereported, subcounty, exactlocation, ward, NOKName, NOKContacts, idclaims, county, cellphone, Claimant, category, id_no FROM claims WHERE idclaims IN ($claim_check_t) AND county IN ('narok', 'kajiado', 'meru') AND category NOT IN('Death', 'Injury') ORDER BY idclaims ASC";
$reuser =mysqli_query($dbc,$claim_check);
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
						
	$url = hwc_claim_details_url($taskIdentity);
	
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
	$hwc_http_code=(int)curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);
		
	$data_convert = hwc_consumer_response($dbc, $taskIdentity, $response, $hwc_http_code);
	$counts=@$data_convert['count'];
	$results=@$data_convert['results'][0];
	$progress_status = is_array($results) ? hwc_details_status($results) : null;
	
	//$insertauditUPDATEpass="UPDATE claims SET status='$progress_status' WHERE idclaims='$Claimant_id'";
	//$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
	
	print_r($response);
}

?>
