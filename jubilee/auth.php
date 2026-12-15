<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

$url="https://digitalappsuat.jubileekenya.com/oauth/token";

$data = array(
"grant_type" => "password",
"username"  => "homeinsurance-report@jubileekenya.com",
"password"  => 'GX=N2`B9[Vm&f27*',
"client_id"  => "2",
"client_secret" => "QBZTwdE3y7Pvqwf5wPp5FQeCp9MZmiMWhG6QXlJO"
);

$ch = curl_init(); 
curl_setopt($ch, CURLOPT_URL,$url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

$output = curl_exec($ch);
$input = json_decode($output, TRUE);

$access_token = $input['access_token'];
$refresh_token = $input['refresh_token'];

?>