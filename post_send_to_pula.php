<?php
$username="minet";
$passauth="@hwc_#29vTw8";

define("LOG_FILE", "logs/POST_HWC_ussd.log");
@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Start of Export to external PULA \n", 3, LOG_FILE);

include_once("ds/db_connect.php");

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d h:i:sa');
$TimeAffected=date('Y/m/d H:i:s');
$Dat_es=date('Y-m-d');
$ti_mes=date('H:i:s');
$dates_times=$Dat_es.'T'.$ti_mes.'.000+0000';

$Claimants=mysqli_real_escape_string($dbc,base64_decode($_REQUEST['cl'])); 

$select_Incidents="SELECT * FROM claims WHERE idclaims='$Claimants'";
$querys_Incidents=@mysqli_query($dbc,$select_Incidents);
$rw_data=@mysqli_fetch_array($querys_Incidents,MYSQLI_ASSOC);
$types=$rw_data['category'];
$FullName=$rw_data['Claimant'];
$ContactDetails=$rw_data['NOKContacts'];
$PhoneNo=$rw_data['cellphone'];
$NoK=$rw_data['NOKName'];
$IdNo=$rw_data['id_no'];
$ModeofPayment=$rw_data['mode_payment'];
$ward=$rw_data['ward'];
$county=$rw_data['county'];
$village=$rw_data['exactlocation'];
$subcounty=$rw_data['subcounty'];

$externalId='INC'.$rw_data['idclaims'];
$taskIdentity='TAS'.$rw_data['idclaims'];
$title='Claim Reporting No '.$rw_data['idclaims'];

if($types =='Livestock' OR $types=='Livestock Predation'){
	$type_sent = 'Livestock Predation';
}elseif($types =='Property Damage'){
	$type_sent = 'Property Destruction';
}else{
	$type_sent = 'Crop Damage';
}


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
$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

if(!empty($httpCode)){
	$insertauditUPDATEpass="UPDATE claims SET external_id='$httpCode' WHERE idclaims='$Claimants'";
	$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
}

//@error_log("[INFO: " . date("Y-m-d H:i:s") . "] PULA Code ".$httpCode."\n", 3, LOG_FILE);
@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Sent To Pula ".var_export($data_sent,true)."\n", 3, LOG_FILE);

header("LOCATION:claims_sync");
?>
