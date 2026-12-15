<?php
include_once("db_connect.php");
@define("LOG_FILE", "logs/Jubilee API.log");
error_log("[INFO: " . date("Y-m-d H:i:s") . "] Requesting Claim Status from Jubilee \n", 3, LOG_FILE);

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d H:i:s');

require('auth.php');
$url="https://digitalappsuat.jubileekenya.com/api/v1/b2b/general/wildlife/policyPush";

$select_Incidents="SELECT policynumber,idclaims FROM claims WHERE claim_exported IS NOT NULL AND policynumber IS NOT NULL AND paid IS NULL";
$querys_Incidents=mysqli_query($dbc,$select_Incidents);
$numsSub=mysqli_num_rows($querys_Incidents);
		
if($numsSub > 0){
	error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Available. Records : ".$numsSub."\n", 3, LOG_FILE);
	while($rw_data=@mysqli_fetch_array($querys_Incidents,MYSQLI_ASSOC)){
			$claim_id=$rw_data['idclaims'];
			$policynumber=$rw_data['policynumber'];
			
			$response = array(			
				"policyNumber"=>$policynumber		
			);
				
		$response=json_encode($response);
		
		error_log("[INFO: " . date("Y-m-d H:i:s") . "] Complete Data to be sent Claim Status. : ".var_export($response,true)."\n", 3, LOG_FILE);
		$headers=array();
		$headers[]= 'Authorization: Bearer '.$access_token;
		$headers[]= 'Content-Type: application/json';
		$headers[]= 'Cookie: XSRF-TOKEN='.$refresh_token;		
				
		$headers2 = array();
		$curl = curl_init();
		curl_setopt_array($curl, array(
		  CURLOPT_URL => 'https://digitalappsuat.jubileekenya.com/api/v1/b2b/general/wildlife/fetchPolicyStatus',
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
		$status=@$input['status'];
		$message=@$input['message'];
		$datas=@$input['data'];
		$P_STATUS=@$datas['P_STATUS'];
		$P_AMOUNT_PAID=@$datas['P_AMOUNT_PAID'];
		
		curl_close($curl);

		if($status=='success'){
			if($P_STATUS=='CLOSED'){
				$claimsUpdate="UPDATE claims SET status='$P_STATUS', paid='$P_AMOUNT_PAID' WHERE idclaims='$claim_id'";
				$queryUpdate=@mysqli_query($dbc,$claimsUpdate);

				$InserClaimPaid="INSERT INTO claims_paid (added_by,date_added,claim_id,amount_paid,policy_no) 
					VALUES('Jubilee API','$time_out','$claim_id','$P_AMOUNT_PAID','$policynumber')";
				$queryClaim=@mysqli_query($dbc,$InserClaimPaid);				
			}else{
				$claimsUpdate="UPDATE claims SET status='$P_STATUS' WHERE idclaims='$claim_id'";
				$queryUpdate=@mysqli_query($dbc,$claimsUpdate);	
			}
			
			$InserError="INSERT INTO audit (action,date_time,user,userActedon,msg) 
				VALUES('Claim Number Request','$time_out','Jubilee API','$claim_id','$message $policynumber')";
			$queryInsert=@mysqli_query($dbc,$InserError);
			
			error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Sent and Feedback received (".$policynumber.") ".var_export($input,true) . "\n", 3, LOG_FILE);
		}else{		
			error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data sent. No feedback (".$claim_id.") ".var_export($input,true) . "\n", 3, LOG_FILE);
			
			$InserError="INSERT INTO audit (action,date_time,user,userActedon,msg) 
				VALUES('Claim Number Request','$time_out','Jubilee API','$claim_id','$message $policynumber')";
			$queryInsert=@mysqli_query($dbc,$InserError);
		}	
	}
}else{
	error_log("[INFO: " . date("Y-m-d H:i:s") . "] No Claim Data Submitted \n", 3, LOG_FILE);
}
?>