<?php
//@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Start of Export to external AB \n", 3, LOG_FILE);
//@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data to AB : ".$sql_save."\n", 3, LOG_FILE);

$curl = curl_init();
curl_setopt_array($curl, array(
  ///CURLOPT_URL => 'https://658c-41-139-249-97.ngrok-free.app/api/main/v1/task/ussd_create/',
  //CURLOPT_URL => 'https://0176-41-139-249-97.ngrok-free.app/api/main/v1/task/ussd_create/',
  CURLOPT_URL => 'https://resilientnature.ab-entheos.co.ke/api/main/v1/task/ussd_create/',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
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
    'Content-Type: application/json'
  ),
));

$response = curl_exec($curl);
curl_close($curl);

echo $response;
//@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Sent To AB ".var_export($response,true)."\n", 3, LOG_FILE);
 
?>