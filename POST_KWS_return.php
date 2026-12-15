<?php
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

@define("LOG_FILE", "logs/KWS_Return_data.log");

error_log("[INFO: " . date("Y-m-d H:i:s") . "] Receipt of Data \n", 3, LOG_FILE);
error_log("[INFO: " . date("Y-m-d H:i:s") . "] =========================================================================== \n", 3, LOG_FILE);

$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE);

error_log("[INFO: " . date("Y-m-d H:i:s") . "] =========================================================================== \n", 3, LOG_FILE);
error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Received ".var_export($inputJSON, true)."\n", 3, LOG_FILE);

$unique_identifier=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['claim_identity']))));
$type_of_claim_sta=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['type_of_claim']))));
$source_of_data=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['source_of_data']))));

$claim_id_comp=explode("tas",$unique_identifier);
$claimant=$claim_id_comp[1];

if($type_of_claim_sta =='livestock predation' OR $type_of_claim_sta =='livestock'){
	$type_of_claim = 'Livestock';
}elseif($type_of_claim_sta =='property destruction' OR $type_of_claim_sta =='property damage'){
	$type_of_claim = 'Property Damage';
}else{
	$type_of_claim = 'Crop Damage';
}

$types=$type_of_claim;
$user_naa =$source_of_data;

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
		}elseif(empty($unique_identifier)){
			header("HTTP/1.1 400 Bad Request");
			$response['status']=0;
			$response['message']="Claim Identifier is Missing";	
		}elseif(empty($bearer)){
			header("HTTP/1.1 400 Token Bearer Missing");
			$response['status']=0;
			$response['message']="Token Bearer Missing";	
		}else{
			$CheckUserQry = "SELECT * FROM inter_tokens WHERE tokens='$bearer'";
			$resultCheckUser = mysqli_query($dbc,$CheckUserQry);
			$rowsUserCheck=mysqli_num_rows($resultCheckUser);
					
			if($rowsUserCheck != 1){
				header("HTTP/1.1 401 Unauthorized");
				$response['status']=0;
				$response['message']="Unauthorized. Check token $bearer";
			}else{
				$resultsQrd=mysqli_fetch_array($resultCheckUser,MYSQLI_ASSOC);						
				$dates=strtotime($resultsQrd['date_tok_created']);
				$source_username=$resultsQrd['username'];
				
				if($dates < $TimeStr_to_time){
					header("HTTP/1.1 401 Unauthorized");
					$response['status']=0;
					$response['message']="Unauthorized. Token Expired";
				}else{
					
					$selectSP="SELECT idclaims, status, category, county FROM claims WHERE idclaims='$claimant' AND category='$types'";
					$querys_SP=@mysqli_query($dbc,$selectSP);
					$Nums_SP=@mysqli_num_rows($querys_SP);
						
					if($Nums_SP>0){	
						$rwCla=@mysqli_fetch_array($querys_SP,MYSQLI_ASSOC);
						$status=@$rwCla['status'];
						$county=@strtolower($rwCla['county']);
						$category=@strtolower($rwCla['category']);
						
						if($category=='death' OR $category=='injury'){
							$upd_claim_status='Approved';
						}else{
							$upd_claim_status='Reverted To KWS';
							
							/*

							if($county=='narok' OR $county=='kajiado' OR $county=='meru'){
								$upd_claim_status='CVO Completed';
							}else{
								$upd_claim_status='Checklist Submitted';
							}

							*/

						}

						$selectSP_Kws="SELECT idkws_form_report FROM kws_form_report WHERE claim_id='$claimant'";
						$querys_SP_kws=@mysqli_query($dbc,$selectSP_Kws);
						$Nums_SP_kws =@mysqli_num_rows($querys_SP_kws);
						
						if($Nums_SP_kws > 0){
							$sql_Incidence_copy="INSERT INTO kws_form_report_return SELECT * FROM kws_form_report WHERE claim_id='$claimant'";
							$result_Incidence_copy = mysqli_query($dbc ,$sql_Incidence_copy);
							
							if($result_Incidence_copy){
								$select_del="DELETE FROM kws_form_report WHERE claim_id='$claimant'";
								$querys_del=@mysqli_query($dbc,$select_del);

								//$querys_del=@mysqli_query($dbc,$select_del);
						
								$sql_Incidence_update="UPDATE claims SET status='$upd_claim_status' WHERE idclaims='$claimant' AND category='$types' AND status !='closed'";
								$result_Incidence_Edits = mysqli_query($dbc ,$sql_Incidence_update);
								//$result_Incidence_Edits =true;
								
								if($result_Incidence_Edits){
									$sql="INSERT INTO audit (action,date_time, user, claim_id)
										VALUES('Reverting Claim $types, Claim ID : $claimant back to KWS','$TimeAffected','$user_naa', '$claimant')";
									$result = mysqli_query($dbc ,$sql);
									
									header("HTTP/1.1 201 OK");
									$response['status']=1;
									$response['message']="Claim status updated ".$claimant;	
								}else{
									header("HTTP/1.1 400 Bad Request");
									$response['status']=0;
									$response['message']="There was an error with your request";	
								}
							}else{
								header("HTTP/1.1 400 Bad Request");
								$response['status']=0;
								$response['message']="Backup Failed";	
							}
						}else{
							header("HTTP/1.1 400 Bad Request");
							$response['status']=0;
							$response['message']="KWS are yet to finalise with the Claim ";	
						}
					}else{
						header("HTTP/1.1 400 Bad Request");
						$response['status']=0;
						$response['message']="Record does not exist";							
					}
				}
			}				
		}
	}
}

echo json_encode($response);
?>