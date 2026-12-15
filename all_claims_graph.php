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

$response=array();

$sql ="SELECT date(datereported)as Dates,count(*)as items FROM claims Group by date(datereported)";
$result = mysqli_query($dbc,$sql) ;

while ($row = mysqli_fetch_array($result)) { 
	$productnames[]  = $row['Dates']  ;
	$saless[] = $row['items'];
} 
$response['productnames']=$productnames;
$response['saless']=$saless;	

echo json_encode($response);
?>