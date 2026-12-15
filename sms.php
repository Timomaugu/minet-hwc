<?php
@define("LOG_FILE", "logs/USSD SMS.log");

@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Sending SMS. Cell Phone : " . $CellNo . "\n", 3, LOG_FILE);
if(strlen(@$CellNo)==9){
	$CellNos='0'.$CellNo;	
}else{
	$CellNos=@$CellNo;
}

$url = 'http://167.172.14.50:4002/v1/send-sms';

//$url = 'https://app.bongasms.co.ke/api/send-sms-v1';
//$url = 'http://167.172.14.50:4001/v1/send-sms';

$apiClientID = 99; //MINET Client ID
$key = 'iemiBbUSA5ysxux'; //MINET API Key
$secret = 'q06rMFWw6b05t0UHdpBBmqoZ0XR04V'; //MINET Secret
$txtMessage = @$msg;
$MSISDN = $CellNos; //Phone Number
$serviceID = 49;


$post_data="apiClientID=".$apiClientID."&key=".$key."&secret=".$secret."&txtMessage=".$txtMessage."&MSISDN=".$MSISDN."&serviceID=".$serviceID;

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/x-www-form-urlencoded'));
curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_exec($ch);



@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Sent SMS. Cell Phone : " . $CellNo . "\n", 3, LOG_FILE);

?>