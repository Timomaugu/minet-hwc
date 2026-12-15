<?php
date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d h:i:sa');
$TimeAffected=date('Y/m/d H:i:s');
$Date=date('Y/m/d');
						
define("LOG_FILE", "logs/stanbic_payments.log");

$json = file_get_contents("php://input");
$json = isset($json) ? $json : '';
$stkResults = json_decode($json);

error_log("[INFO: " . date("Y-m-d H:i:s") . "] Results: " . $json."\n", 3, LOG_FILE);					
?>