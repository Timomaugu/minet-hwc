<?php
define("LOG_FILE", "logs/Access_tokens.log");

$url = 'https://api.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';

$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $url);
$credentials = base64_encode('RIW75ubroQUxoGicR0wKe4FhF0yKSkhB:kyt1bODXDGDNTcXS');
curl_setopt($curl, CURLOPT_HTTPHEADER, array('Authorization: Basic '.$credentials)); //setting a custom header
curl_setopt($curl, CURLOPT_HEADER, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

$curl_response = curl_exec($curl);
$temp=json_decode($curl_response); 
$token=$temp->access_token;

date_default_timezone_set("Africa/Nairobi");

$TimeNow=date('Ymdhis');

$Time=$TimeNow;
$machantID='3035607';
?>