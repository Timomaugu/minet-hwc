<?php
@Session_start();

$ipAddress = $_SERVER['REMOTE_ADDR'];

date_default_timezone_set("Africa/Nairobi");
$TimeAffected=date('Y/m/d H:i:s');

require('pass_pay.php');

$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://sandbox.safaricom.co.ke/mpesa/b2c/v3/paymentrequest',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{
	"Initiator": "testapi",
	"SecurityCredential": "'.$sec_cod.'",
	"CommandID": "BusinessPayment",
    "Amount": 10,
    "PartyA": 600995,
    "PartyB": 254713017813,
    "Remarks": "Test remarks",
    "QueueTimeOutURL": "https://mydomain.com/b2c/queue",
    "ResultURL": "https://mydomain.com/b2c/result",
    "occasion": "test" 
}',
  CURLOPT_HTTPHEADER => array(
	'Authorization: Bearer '.$token,
	'Content-Type: application/json'
  ),
));

$response = curl_exec($curl);
curl_close($curl);

print_r($response);

?>