<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

date_default_timezone_set("Africa/Nairobi");

$PostalCode="00200";

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://ippacsandbox.islportal.co.ke:2448/api/address',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_HTTPHEADER => array(
    'Authorization: Bearer v5kUMS66KLOU7uVQarf77RU50nLGz9uwO2zhVPPJB3lNWJooNZW67e98bfin'
  ),
));

$response = curl_exec($curl);
curl_close($curl);



print_r($response);
