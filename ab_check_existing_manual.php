<?php
//header("refresh: 120");

header("X-XSS-Protection: 1; mode=block");
ob_start();
//error_reporting(0);

@define("LOG_FILE", "logs/Claims_Check_AB_Check.log");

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

include('ab_token_gen.php');

//2025-06-25 14:12:12

$claim_check="SELECT * FROM claims WHERE idclaims IN ('13311')";
//$claim_check="SELECT * FROM hwc.claims WHERE external_id IS NULL AND status ='Reported'";
//$claim_check="SELECT * FROM hwc.claims WHERE status =''";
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
	
	@error_log("[INFO: " . date("Y-m-d H:i:s") . "] CLAIM ID TAS".$idclaims. "\n", 3, LOG_FILE);
	
	if(strtolower($type_sent) =='livestock' OR strtolower($type_sent)=='livestock predation'){
		$types = 'Livestock Predation';
	}elseif(strtolower($type_sent) =='property damage' OR strtolower($type_sent) =='property destruction'){
		$types = 'Property Destruction';
	}elseif(strtolower($type_sent) =='crop damage'){
		$types = 'Crop Damage';
	}else{
		$types = '';
	}
	
	/*
	if($type_sent =='Livestock' OR $type_sent=='Livestock Predation'){
		$types = 'Livestock Predation';
	}elseif($type_sent =='Property Damage'){
		$types = 'Property Destruction';
	}else{
		$types = 'Crop Damage';
	}
	*/
	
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
	
	echo $status_check;
	
	@error_log("[INFO: " . date("Y-m-d H:i:s") . "] AB Data Response ".var_export($data_response,true). "\n", 3, LOG_FILE);
	
	$data_to_ab='{
				"title": "'.$title.'",
				"description": "'.$type_sent.'",
				"taskType": "Report an incidence",
				"taskAction": "NEW",
				"taskIdentity": "'.$taskIdentity.'",
				"customerName": "'.$FullName.'",
				"customerPhone": "'.$ContactDetails.'",
				"reporterPhone": "'.$PhoneNo.'",
				"kinsPhone": "'.$NoK.'",
				"Nok_contact":"'.$NoK.'",
				"id_no":"'.$IdNo.'",
				"modeofPayment":"'.$ModeofPayment.'",
				"taskAddress": {
					"street1": "'.$ward.'",
					"street2": "'.$village.'",
					"Subcounty": "'.$subcounty.'",
					"county": "'.$county.'"
				},
				"appointmentDate": "'.$dates_times.'"
			}';
	@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Sent ".$data_to_ab."\n", 3, LOG_FILE);
	if(!empty($status_check)){
		echo $types;
		if($types ==''){
					
		}else{
			$data_to_ab='{
				"title": "'.$title.'",
				"description": "'.$type_sent.'",
				"taskType": "Report an incidence",
				"taskAction": "NEW",
				"taskIdentity": "'.$taskIdentity.'",
				"customerName": "'.$FullName.'",
				"customerPhone": "'.$ContactDetails.'",
				"reporterPhone": "'.$PhoneNo.'",
				"kinsPhone": "'.$NoK.'",
				"Nok_contact":"'.$NoK.'",
				"id_no":"'.$IdNo.'",
				"modeofPayment":"'.$ModeofPayment.'",
				"taskAddress": {
					"street1": "'.$ward.'",
					"street2": "'.$village.'",
					"Subcounty": "'.$subcounty.'",
					"county": "'.$county.'"
				},
				"appointmentDate": "'.$dates_times.'"
			}';
			
			
			@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Name ".$FullName." NoK ".$NoK." Ward ".$ward." village ".$village."\n", 3, LOG_FILE);
			
			$curl = curl_init();
			curl_setopt_array($curl, array(
			  CURLOPT_URL => 'https://resilientnature.ab-entheos.co.ke/api/main/v1/task/ussd_create/',
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => '',
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 0,
			  CURLOPT_FOLLOWLOCATION => true,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => 'POST',
			  CURLOPT_POSTFIELDS =>'{
				"title": "'.$title.'",
				"description": "'.$type_sent.'",
				"taskType": "Report an incidence",
				"taskAction": "NEW",
				"taskIdentity": "'.$taskIdentity.'",
				"customerName": "'.$FullName.'",
				"customerPhone": "'.$ContactDetails.'",
				"reporterPhone": "'.$PhoneNo.'",
				"kinsPhone": "'.$NoK.'",
				"Nok_contact":"'.$NoK.'",
				"id_no":"'.$IdNo.'",
				"modeofPayment":"'.$ModeofPayment.'",
				"taskAddress": {
					"street1": "'.$ward.'",
					"street2": "'.$village.'",
					"Subcounty": "'.$subcounty.'",
					"county": "'.$county.'"
				},
				"appointmentDate": "'.$dates_times.'"
			}',
			  CURLOPT_HTTPHEADER => array(
				'Content-Type: application/json',
				'Authorization: Bearer '.$data
			  ),
			));

			$response = curl_exec($curl);
			curl_close($curl);
			
			print_r($response);
					
			@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Sent to AB ".var_export($response,true)."\n", 3, LOG_FILE);
		}
	}else{
		$data_true=$data_response[0];
		
		$giud=@$data_true['guid'];
		$reason=@$data_true['approver_comments'];
		$current_status=@$data_true['current_status'];
		$name=@$current_status['name'];
		
		if(strtolower($name)=='rejected'){
			$claims_hub_status='declined';
		}elseif(strtolower($name)=='approved'){
			$claims_hub_status='Approved';
		}else{
			$claims_hub_status="Reported";
		}
		
		if($current_claim_status =='reported'){
			$insertauditUPDATEpass="UPDATE claims SET status='$claims_hub_status', external_id='$giud' WHERE idclaims='$claim_id' AND status !='closed'";
		}else{
			$insertauditUPDATEpass="UPDATE claims SET external_id='$giud', status='$claims_hub_status' WHERE idclaims='$claim_id'";
		}	
		$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
		
		if($claims_hub_status =='declined'){
			$sql="INSERT INTO audit (action,date_time, user, msg, claim_id)
				VALUES('AB Enthios Claim Analyst Rejecting Claim - Claimant ID : $claim_id($claims_hub_status)','$TimeAffected','AB Enthios Claim Analyst','$reason', '$claim_id')";
			//$result = mysqli_query($dbc ,$sql);	
		}
	}
	
}

?>