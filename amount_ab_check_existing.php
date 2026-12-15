<?php
//header("refresh: 120");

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

function extractUrls($array) {
	$urls = [];
	
	foreach ($array as $key => $value) {
		if (is_array($value)) {
			// Recursively search the array
			$urls = array_merge($urls, extractUrls($value));
		} else {
			// Check if the key contains 'url' and value is a URL
			if (strpos($key, 'animal_responsible') !== false && !empty($value)) {
				$urls[] = $value;
			}
		}
	}	
	return $urls;
}

function extract_GPS($array) {
	$gps_d_1 = [];
	
	foreach ($array as $key => $value) {
		if (is_array($value)) {
			// Recursively search the array
			$gps_d_1 = array_merge($gps_d_1, extract_GPS($value));
		} else {
			// Check if the key contains 'url' and value is a URL
			if (strpos($key, 'current_location') !== false && !empty($value)) {
				$gps_d_1[] = $value;
			}
		}
	}	
	return $gps_d_1;
}

include('ab_token_gen.php');

//$claim_check="SELECT status, mode_payment, datereported, subcounty, exactlocation, ward, NOKName, NOKContacts, idclaims, county, cellphone, Claimant, category, id_no FROM claims WHERE county IN ('taita taveta', 'laikipia', 'baringo') AND category NOT IN('Death', 'Injury') AND animal_resp IS NULL LIMIT 4000";
$claim_check="SELECT status, mode_payment, datereported, subcounty, exactlocation, ward, NOKName, NOKContacts, idclaims, county, cellphone, Claimant, category, id_no FROM claims WHERE county IN ('taita taveta', 'laikipia', 'baringo') AND category NOT IN('Death', 'Injury') AND paid is NULL LIMIT 3000";
$reuser =mysqli_query($dbc,$claim_check);
while($rwNames=mysqli_fetch_array($reuser,MYSQLI_ASSOC)){
	
	$Claimants=$rwNames['idclaims'];
	$Claimant_id=$rwNames['idclaims'];
	$claim_id=$rwNames['idclaims'];
	$externalId='INC'.$rwNames['idclaims'];
	$taskIdentity='TAS'.$rwNames['idclaims'];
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
	$Dat_es=date('Y-m-d', strtotime($rwNames['datereported']));
	$ti_mes=date('H:i:s', strtotime($rwNames['datereported']));	
	$dates_times=$Dat_es.'T'.$ti_mes.'.000000Z';

		
	$curl = curl_init();

	curl_setopt_array($curl, array(
	  CURLOPT_URL => 'https://resilientnature.ab-entheos.co.ke/api/main/v1/task/checker/',
	  CURLOPT_RETURNTRANSFER => true,
	  CURLOPT_ENCODING => '',
	  CURLOPT_MAXREDIRS => 10,
	  CURLOPT_TIMEOUT => 0,
	  CURLOPT_FOLLOWLOCATION => true,
	  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	  CURLOPT_CUSTOMREQUEST => 'POST',
	  CURLOPT_POSTFIELDS =>'{
		"task_name": "'.$taskIdentity.'"
	}',
	  CURLOPT_HTTPHEADER => array(
		'Content-Type: application/json',
		'Authorization: Bearer '.$data
	  ),
	));

	$response = curl_exec($curl);
	curl_close($curl);
	
	$data_response=json_decode($response,true);
	$status_check=@$data_response['message'];
	$array_data=@$data_response[0];
	
	$approved_amount=@(float)$array_data['approved_amount'];
		
	//if($approved_amount !=0){
		$insert_into="UPDATE claims SET paid='$approved_amount' WHERE idclaims='$claim_id'";
		$query_insert=mysqli_query($dbc,$insert_into);
	//}
	
}

?>