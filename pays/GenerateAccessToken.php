<?php

$url = 'https://api.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';

$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $url);
$credentials = base64_encode('HA4ZqPvjAVWWD9M0OYjsB2depfRqFuWA:BsxnOlDGwrrDMPlE');
curl_setopt($curl, CURLOPT_HTTPHEADER, array('Authorization: Basic '.$credentials)); //setting a custom header
curl_setopt($curl, CURLOPT_HEADER, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

$curl_response = curl_exec($curl);

$temp=json_decode($curl_response); 

@$token=$temp->access_token;

date_default_timezone_set("Africa/Nairobi");

$TimeNow=date('Ymdhis');

$Time=$TimeNow;
$machantID='100333';
$passkey='ef1045cd2bde0fb85df40a3d871d220bb9e947ba2caf898974267cca01b5b8c4';

$str = $machantID.$passkey.$Time;

$pass=base64_encode($str);
?>