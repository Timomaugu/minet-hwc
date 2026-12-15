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
$source_of_data=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['source_of_data']))));

$claim_id_comp=explode("tas",$unique_identifier);
$claim_id_extracted=$claim_id_comp[1];

$bearer = trim($_SERVER["HTTP_AUTHORIZATION"]);
//error_log("[INFO: " . date("Y-m-d H:i:s") . "] JSON DATA: " . var_export($bearer,true). " from " . $ipAddress. "\n", 3, LOG_FILE);

if($_SERVER['REQUEST_METHOD'] !== 'GET'){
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
		}elseif(empty($unique_identifier)){
			header("HTTP/1.1 422 Missing parameters");
			$response['status']=0;
			$response['message']="Unique identifier is Missing";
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
					$selects_Case="SELECT idclaims,  Claimant,  category,  county,  subcounty,  exactlocation,  cellphone,  datereported,  status,  cvo,    ward,  paid,  mode_payment,  NOKName,  NOKContacts,  id_no,  gender,  dateof_loss FROM claims WHERE idclaims='$claim_id_extracted' ORDER BY idclaims DESC";
					$queryss_Case=@mysqli_query($dbc,$selects_Case);
					$nums_counts=mysqli_num_rows($queryss_Case);
					
					//Claimant					
					if($nums_counts > 0){
						$results_Qrd=mysqli_fetch_array($queryss_Case,MYSQLI_ASSOC);
						
						header("HTTP/1.1 200 OK");
						$response['status'] = 1;
						$response['unique_identifier'] = "TAS".$results_Qrd['idclaims'];													
						$response['claimant'] = $results_Qrd['Claimant'];														
						$response['claimant_county'] = $results_Qrd['county'];														
						$response['claimant_subcounty'] = $results_Qrd['subcounty'];														
						$response['claimant_ward'] = $results_Qrd['ward'];														
						$response['claimant_exactlocation'] = $results_Qrd['exactlocation'];														
						$response['claimant_cellphone'] = $results_Qrd['cellphone'];														
						$response['claimant_nok_name'] = $results_Qrd['NOKName'];														
						$response['claimant_nok_contacts'] = $results_Qrd['NOKContacts'];														
						$response['claimant_id_no'] = $results_Qrd['id_no'];
						$response['claimant_gender'] = $results_Qrd['gender'];
						$response['claim_category'] = $results_Qrd['category'];
						$response['claim_dateof_loss'] = $results_Qrd['dateof_loss'];
						$response['claim_date_reported'] = $results_Qrd['datereported'];
						$response['claim_status'] = $results_Qrd['status'];
						$response['claim_amount_paid'] = $results_Qrd['paid'];
						$response['claim_mode_payment'] = $results_Qrd['mode_payment'];
						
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