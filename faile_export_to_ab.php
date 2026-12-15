<?php
include('ab_token_gen.php');
		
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

@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Check Data Sent to AB ".var_export($data_response,true)."\n", 3, LOG_FILE);		
if(!empty($status_check)){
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
				
		@error_log("[INFO: " . date("Y-m-d H:i:s") . "] CREATE Data Sent to AB ".var_export($response,true)."\n", 3, LOG_FILE);
	}
}
?>