<?php
include("pula_token_gen.php");

$url="https://mavuno-api.pula.cloud/api/hwc-claim-details/?identity=$taskIdentity";		
$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => $url,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_HTTPHEADER => array(
	"Authorization: Token $data"
  ),
));

$response = curl_exec($curl);
curl_close($curl);
	
$data_convert=json_decode($response, true);
$counts=@$data_convert['count'];
$results=@$data_convert['results'];



?>