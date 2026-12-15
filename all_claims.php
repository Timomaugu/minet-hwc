<?php
header("X-XSS-Protection: 1; mode=block");
ob_start();
error_reporting(0);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once("ds/db_connect.php");

$ipAddress = $_SERVER['REMOTE_ADDR'];
date_default_timezone_set("Africa/Nairobi");
$TimeAffected=date('Y/m/d H:i:s');

$selectIncidents="SELECT category, Claimant, cellphone, county, subcounty, exactlocation, paid, status, idclaims FROM claims ORDER BY idclaims ASC";
$querysIncidents=@mysqli_query($dbc,$selectIncidents);
$response=array();
while($NumbersRows=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC)){
	$temp=[
		"category" => $NumbersRows['category'],
		"Claimant" => $NumbersRows['Claimant'],
		"cellphone" => $NumbersRows['cellphone'],
		"county" => $NumbersRows['county'],
		"subcounty" => $NumbersRows['subcounty'],
		"exactlocation" => $NumbersRows['exactlocation'],
		"paid" => $NumbersRows['paid'],
		"status" => $NumbersRows['status'],
		"idclaims" => $NumbersRows['idclaims'],
	];				
	array_push($response, $temp);
}

echo json_encode($response);
?>