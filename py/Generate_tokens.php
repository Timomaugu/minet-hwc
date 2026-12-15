<?php
@define("LOG_FILE", "logs/stanbic_payments.log");

$ch = curl_init();

curl_setopt_array($ch, array(
  CURLOPT_URL => "https://api.connect.stanbicbank.co.ke/api/sandbox/auth/oauth2/token",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_SSL_VERIFYHOST =>false,
  CURLOPT_SSL_VERIFYPEER => false,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "POST",
  CURLOPT_POSTFIELDS => "grant_type=client_credentials&client_id=2f6197d155817b38aee5f27fd06ac8ab&client_secret=bb9398558b8826df13dbe1dc34d844a4&scope=payments",
  CURLOPT_HTTPHEADER => array(
    "content-type: application/x-www-form-urlencoded"
  ),
));


$data = curl_exec($ch);
$auth_string = json_decode($data, true);

curl_close($ch);

$token_type=$auth_string['token_type'];
$access_token=$auth_string['access_token'];

?>