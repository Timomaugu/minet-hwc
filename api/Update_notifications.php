<?php
error_reporting(E_ERROR);
error_reporting( 0 );

include_once("../ds/db_connect.php");
@define("LOG_FILE", "logs/AB Consulting.log");
error_log("[INFO: " . date("Y-m-d H:i:s") . "]Sending Notifications to AB \n", 3, LOG_FILE);

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d H:i:s');

$select_Incidents="SELECT policynumber,idclaims,externalID,paid FROM claims WHERE status ='CLOSED'";
$querys_Incidents=mysqli_query($dbc,$select_Incidents);
$numsSub=mysqli_num_rows($querys_Incidents);
		
if($numsSub > 0){
	error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Available. Records : ".$numsSub."\n", 3, LOG_FILE);
	while($rw_data=@mysqli_fetch_array($querys_Incidents,MYSQLI_ASSOC)){
		$claim_id=$rw_data['idclaims'];
		$externalID=$rw_data['externalID'];
		$paid=$rw_data['paid'];
		$policynumber=$rw_data['policynumber'];
			
			$response = array(			
				"status" => "PAID",
				"amount" => $paid,
				"externalID" => $externalID				
			);
				
		$response=json_encode($response);
		
		error_log("[INFO: " . date("Y-m-d H:i:s") . "] Complete Data to be sent to AB : ".var_export($response,true)."\n", 3, LOG_FILE);
		
		$headers=array();
		$headers[]= 'X-Api-Key: 06bd0d9f-a81b-407c-b8f6-a4d4b480f2ad';
		$headers[]= 'Content-Type: application/json';		
				
		$headers2 = array();
		$curl = curl_init();
		curl_setopt_array($curl, array(
		  CURLOPT_URL => 'https://demo3.teampilot.co/team-pilot-integration/api/task/update-status',
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => '',
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 0,
		  CURLOPT_FOLLOWLOCATION => true,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => 'POST',
		  CURLOPT_SSL_VERIFYPEER => FALSE,
		  CURLOPT_POSTFIELDS =>$response,
		  CURLOPT_HTTPHEADER => (
		  $headers
			),
		));	
		
		$results = curl_exec($curl);		
		$input = json_decode($results, TRUE);
		$code=$input['code'];
		$message=$input['message'];		
		curl_close($curl);

		if($code=='200'){
			$claimsUpdate="UPDATE claims SET AB_updated='YES' WHERE idclaims='$claim_id'";
			$queryUpdate=mysqli_query($dbc,$claimsUpdate);
			
			$InserError="INSERT INTO audit (action,date_time,user,userActedon,msg) 
				VALUES('Notifications sent to AB','$time_out','AB APIs','$claim_id','$message')";
			$queryInsert=mysqli_query($dbc,$InserError);
			
			error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Sent and Feedback received (".$code.") ".var_export($input,true) . "\n", 3, LOG_FILE);
		}else{		
			error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data sent. No feedback (".$claim_id.") ".var_export($input,true) . "\n", 3, LOG_FILE);
			
			$InserError="INSERT INTO audit (action,date_time,user,userActedon,msg) 
				VALUES('Notifications NOT set to AB','$time_out','AB APIs','$claim_id','$message')";
			$queryInsert=mysqli_query($dbc,$InserError);
		}	
	}
}else{
	error_log("[INFO: " . date("Y-m-d H:i:s") . "] No Notifications Data Submitted to AB \n", 3, LOG_FILE);
}
?>