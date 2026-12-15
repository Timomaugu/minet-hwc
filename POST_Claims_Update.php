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

$date = strtotime("-7 day");
$SevenDays=date('Y/m/d H:i:s',$date);

$TimeStr_to_time=strtotime($SevenDays);

@define("LOG_FILE", "logs/Claim_files.log");

error_log("[INFO: " . date("Y-m-d H:i:s") . "] Receipt of Data \n", 3, LOG_FILE);
error_log("[INFO: " . date("Y-m-d H:i:s") . "] =========================================================================== \n", 3, LOG_FILE);

$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE);

error_log("[INFO: " . date("Y-m-d H:i:s") . "] =========================================================================== \n", 3, LOG_FILE);
error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Received ".var_export($inputJSON, true)."\n", 3, LOG_FILE);

$unique_identifier=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['unique_identifier']))));
$claim_identity=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['claim_identity']))));
$claimant_name=@mysqli_real_escape_string($dbc,strip_tags(trim($input['claimant_name'])));
$claimant_tel=strlen(mysqli_real_escape_string($dbc,strip_tags(trim($input['claimant_telephone']))));
$claimant_tel_no=mysqli_real_escape_string($dbc,strip_tags(trim($input['claimant_telephone'])));
$user_naa=@mysqli_real_escape_string($dbc,strip_tags(trim(strtoupper($input['source_of_data']))));
$source_of_data=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['source_of_data']))));
$verification_status=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['verification_status']))));
$verification_text=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['verification_comment']))));
$type_of_claim_sta=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['type_of_claim']))));

$claim_id_comp=explode("tas",$claim_identity);
$claim_id_extracted=$claim_id_comp[1];

if($claimant_tel =='13'){
	$claimant_telephone=trim($claimant_tel_no,"+");
}elseif($claimant_tel =='12'){
	$claimant_telephone=$claimant_tel_no;
}elseif($claimant_tel =='10'){
	$claimant_telephone='254'.ltrim($claimant_tel_no,"0");
}elseif($claimant_tel =='9'){
	$claimant_telephone='254'.$claimant_tel_no;
}else{
	$claimant_telephone=$claimant_tel_no;
}

if($type_of_claim_sta =='livestock predation' OR $type_of_claim_sta =='livestock'){
	$type_of_claim = 'Livestock';
}elseif($type_of_claim_sta =='property destruction' OR $type_of_claim_sta =='property damage'){
	$type_of_claim = 'Property Damage';
}else{
	$type_of_claim = 'Crop Damage';
}
$type_of_claim_removed=strtolower(str_replace(' ', '', $type_of_claim));

$bearer = trim($_SERVER["HTTP_AUTHORIZATION"]);
//error_log("[INFO: " . date("Y-m-d H:i:s") . "] JSON DATA: " . var_export($bearer,true). " from " . $ipAddress. "\n", 3, LOG_FILE);

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
	header("HTTP/1.1 501 Not Implemented, Check Method used");
	$response['status']=0;
	$response['message']="Wrong Request Method used. Kindly use GET";	
}else{
	if(empty($input)){
		header("HTTP/1.1 501 Not Implemented, Empty Data set");
		$response['status']=0;
		$response['message']="Empty data set shared";	
	}else{
		
		if(strtolower($source_of_data) !='pula' AND strtolower($source_of_data) !='ab'){
			header("HTTP/1.1 401 Unauthorized");
			$response['status']=0;
			$response['message']="Not Authorised. Check source of data";	
		}elseif(empty($type_of_claim)){
			header("HTTP/1.1 400 Bad Request");
			$response['status']=0;
			$response['message']="Type of Claim Missing";	
		}elseif(empty($bearer)){
			header("HTTP/1.1 400 Token Bearer Missing");
			$response['status']=0;
			$response['message']="Token Bearer Missing";	
		}elseif(empty($claimant_name)){
			header("HTTP/1.1 422 Missing parameters");
			$response['status']=0;
			$response['message']="Claimant Name Missing";
		}elseif(empty($unique_identifier)){
			header("HTTP/1.1 422 Missing parameters");
			$response['status']=0;
			$response['message']="Unique identifier is Missing";
		}elseif(empty($claimant_telephone)){
			header("HTTP/1.1 422 Missing parameters");
			$response['status']=0;
			$response['message']="Claimant Telephone Missing";
		}elseif(empty($verification_status)){
			header("HTTP/1.1 422 Missing parameters");
			$response['status']=0;
			$response['message']="Claim Verification Status Missing";
		}elseif(empty($verification_text)){
			header("HTTP/1.1 422 Missing parameters");
			$response['status']=0;
			$response['message']="Claim Verification Comment Missing";
		}else{
			$CheckUserQry = "SELECT * FROM inter_tokens WHERE tokens='$bearer'";
			$resultCheckUser = mysqli_query($dbc,$CheckUserQry);
			$rowsUserCheck=mysqli_num_rows($resultCheckUser);
					
			if($rowsUserCheck != 1){
				header("HTTP/1.1 401 Unauthorized");
				$response['status']=0;
				$response['message']="Unauthorized. Check token";
			}else{
				$resultsQrd=mysqli_fetch_array($resultCheckUser,MYSQLI_ASSOC);						
				$dates=strtotime($resultsQrd['date_tok_created']);
				$source_username=$resultsQrd['username'];
				
				if($dates < $TimeStr_to_time){
					header("HTTP/1.1 401 Unauthorized");
					$response['status']=0;
					$response['message']="Unauthorized. Token Expired";
				}else{
					$selects_Case="SELECT idclaims,Claimant,category,county,subcounty,exactlocation FROM claims WHERE idclaims='$claim_id_extracted' ORDER BY idclaims DESC";
					$queryss_Case=@mysqli_query($dbc,$selects_Case);
					$nums_counts=mysqli_num_rows($queryss_Case);
					
					//Claimant					
					if($nums_counts > 0){
						
						@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Claim Exist\n", 3, LOG_FILE);
						
						$UPDATE_claims="UPDATE claims SET status='$verification_status', verification_comment='$verification_text' WHERE idclaims='$claim_id_extracted' AND status !='closed'";
						$queryss_update_Case=@mysqli_query($dbc,$UPDATE_claims);
					
						if($queryss_update_Case){
							$sql="INSERT INTO audit (action,date_time, user, claim_id)
								VALUES('Status Update for calim $claim_id_extracted','$TimeAffected','$user_naa','$claim_id_extracted')";
							$result = mysqli_query($dbc ,$sql);	
														
							//header("HTTP/1.1 201 OK");
							@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Record Updated ".$claim_id_extracted Status." Status ".$verification_status."\n", 3, LOG_FILE);
							header("HTTP/1.1 200 OK");
							$response['status'] = 1;
							$response['message'] = "Record Updated";													
						}else{
							@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Record NOT Updated ".$claim_id_extracted Status." Status ".$verification_status."\n", 3, LOG_FILE);
							header("HTTP/1.1 400 Bad Request");
							$response['status']=0;
							$response['message']="Claim Not Updated";	
						}
					}else{					
						header("HTTP/1.1 400 Bad Request");
						$response['status']=0;
						$response['message']="Claim Does not exist";						
					}
				}				
			}			
		}	
	}
}
echo json_encode($response);
?>