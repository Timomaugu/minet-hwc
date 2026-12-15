<?php
$username="minet";
$passauth="@hwc_#29vTw8";

//Sending to pula
@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Start of Export to external PULA \n", 3, LOG_FILE);
$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://mavuno-api-staging.pula.cloud/api/hwc-claimant/',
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
    "description": "'.$type_sent.'",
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
}
',
  CURLOPT_HTTPHEADER => array(  
    'Content-Type: application/json',
    'Authorization: Basic bWluZXQ6QGh3Y18jMjl2VHc4'
  ),
));

$response = curl_exec($curl);
curl_close($curl);
//echo $response;

@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Sent To Pula ".var_export($response,true)."\n", 3, LOG_FILE);
?>
