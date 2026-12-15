<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

$url="https://residents.co.ke/verification/api/v1/auth/apps/authenticate/";

$data = array(
"username"  => "minet",
"password"  => 'p$r2muD=BU',
"client_id"  => "SsrjzzAwrYTCqCsRBi70mZyy3TBjESerA69h6Hch",
"client_secret" => "XnUgKvYqHDvHPGhQZlV4L7iYEYuqNrQ6SAkStj76zmzrjZH92wyzRqGAOdpARKt7M6VnuWxxQbjPH4MadyyFz4G3OgdcQYEe3kzeu9Jm5vEiq52zT5qD2wTzbLnhujdK"
);

$ch = curl_init(); 
curl_setopt($ch, CURLOPT_URL,$url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

$output = curl_exec($ch);
$input = json_decode($output, TRUE);

$auth_details = $input['auth_details'];

$access_token=$auth_details['access_token'];

?>

