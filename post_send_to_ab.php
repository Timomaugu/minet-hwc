<?php
define("LOG_FILE", "logs/POST_HWC_ussd.log");
@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Start of Export to external AB \n", 3, LOG_FILE);

include_once("ds/db_connect.php");
include('ab_token_gen.php');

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

$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://resilientnature.ab-entheos.co.ke/api/main/v1/task/ussd_create/',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  //CURLOPT_HEADER => true,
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
    'Content-Type: application/json',
	'Authorization: Bearer '.$data
  ),
));

$response = curl_exec($curl);
curl_close($curl);

$access=json_decode($response,true);
$id=$access['id'];

@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Sent To AB ".$id."\n", 3, LOG_FILE);

if(!empty($id)){
	$insertauditUPDATEpass="UPDATE claims SET external_id='$id' WHERE idclaims='$Claimants'";
	$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
}else{
	//echo $response;
	//@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Sent To AB ".var_export($response,true)."\n", 3, LOG_FILE);
}
 
header("LOCATION:claims_sync");
?>