<?php
$IDNo='26860354';
require('auth.php');

$url="https://residents.co.ke/verification/api/v1/iprs/";

$data = array(
	"id_number"  => $IDNo
);

$cur = curl_init(); 
curl_setopt($cur, CURLOPT_URL,$url);
curl_setopt($cur, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.$access_token)); //setting a custom header
curl_setopt($cur, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($cur, CURLOPT_POSTFIELDS, $data);

$results = curl_exec($cur);
$input = json_decode($results, TRUE);
$person = @$input['person'];
//$person = @$persons[0];

$fname = @strip_tags(trim($person['firstName']));
$sname = @strip_tags(trim($person['otherName']));
$lname = @strip_tags(trim($person['lastName']));
$fullname = @strip_tags(trim($person['name']));
$gender = @strip_tags(trim($person['sex']));

echo $gender;

?>

