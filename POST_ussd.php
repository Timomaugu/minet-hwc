<?php
header("X-XSS-Protection: 1; mode=block");
ob_start();

// Turn off displaying errors to the client
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);

// Enable error logging
ini_set('log_errors', 1);

error_reporting(E_ALL);


header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once("ds/db_connect.php");

$ipAddress = $_SERVER['REMOTE_ADDR'];
date_default_timezone_set("Africa/Nairobi");
$TimeAffected = date('Y/m/d H:i:s');
$Date = date('Y/m/d');

$date = strtotime("-7 day");
$SevenDays=date('Y/m/d H:i:s',$date);

$TimeStr_to_time=strtotime($SevenDays);

@define("LOG_FILE", "logs/ussd_posts.log");

error_log("[INFO: " . date("Y-m-d H:i:s") . "] Receipt of Data \n", 3, LOG_FILE);
error_log("[INFO: " . date("Y-m-d H:i:s") . "] =========================================================================== \n", 3, LOG_FILE);

$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE);

error_log("[INFO: " . date("Y-m-d H:i:s") . "] =========================================================================== \n", 3, LOG_FILE);
error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Received ".var_export($inputJSON, true)."\n", 3, LOG_FILE);

$date_time_of_loss = @mysqli_real_escape_string($dbc,strip_tags(trim($input['date_time_of_loss'])));
$IdNo = @mysqli_real_escape_string($dbc,strip_tags(trim($input['id_no'])));
$FullName = @mysqli_real_escape_string($dbc,strip_tags(trim($input['full_name'])));
$PhoneNo = @mysqli_real_escape_string($dbc,strip_tags(trim($input['phone_no'])));
$types = @mysqli_real_escape_string($dbc,strip_tags(trim($input['claim_type'])));
$ModeofPayment = @mysqli_real_escape_string($dbc,strip_tags(trim($input['mode_of_payment'])));
$NoK = @mysqli_real_escape_string($dbc,strip_tags(trim($input['nok'])));
$ContactDetails = @mysqli_real_escape_string($dbc,strip_tags(trim($input['contact_details'])));
$county = @mysqli_real_escape_string($dbc,strip_tags(trim($input['county'])));
$subcounty = @mysqli_real_escape_string($dbc,strip_tags(trim($input['sub_county'])));
$ward = @mysqli_real_escape_string($dbc,strip_tags(trim($input['ward'])));
$village = @mysqli_real_escape_string($dbc,strip_tags(trim($input['village'])));
$task_id = @mysqli_real_escape_string($dbc,strip_tags(trim($input['task_id'])));
$source_of_data = "pula";

$bearer = trim($_SERVER["HTTP_AUTHORIZATION"]);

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
		
		if(strtolower($source_of_data) !='pula'){
			header("HTTP/1.1 401 Unauthorized");
			$response['status'] = 0;
			$response['message'] = "Not Authorised. Check source of data";	
		}elseif(empty($types)){
			header("HTTP/1.1 400 Bad Request");
			$response['status'] = 0;
			$response['message'] = "claim type is required";			
		}elseif(empty($FullName)){
			header("HTTP/1.1 400 Bad Request");
			$response['status'] = 0;
			$response['message'] = "full name is required";			
		}elseif(empty($PhoneNo)){
			header("HTTP/1.1 400 Bad Request");
			$response['status'] = 0;
			$response['message'] = "phone no is required";			
		}elseif(empty($IdNo)){
			header("HTTP/1.1 400 Bad Request");
			$response['status'] = 0;
			$response['message'] = "id no is required";			
		}elseif(empty($ModeofPayment)){
			header("HTTP/1.1 400 Bad Request");
			$response['status'] = 0;
			$response['message'] = "mode of payment is required";			
		}elseif(empty($NoK)){
			header("HTTP/1.1 400 Bad Request");
			$response['status'] = 0;
			$response['message'] = "nok is required";			
		}elseif(empty($ContactDetails)){
			header("HTTP/1.1 400 Bad Request");
			$response['status'] = 0;
			$response['message'] = "contact detail is required";			
		}elseif(empty($county)){
			header("HTTP/1.1 400 Bad Request");
			$response['status'] = 0;
			$response['message'] = "county is required";			
		}elseif(empty($subcounty)){
			header("HTTP/1.1 400 Bad Request");
			$response['status'] = 0;
			$response['message'] = "sub county is required";			
		}else{
			$CheckUserQry = "SELECT * FROM inter_tokens WHERE tokens = '$bearer'";
			$resultCheckUser = mysqli_query($dbc,$CheckUserQry);
			$rowsUserCheck=mysqli_num_rows($resultCheckUser);
					
			if($rowsUserCheck != 1){
				header("HTTP/1.1 401 Unauthorized");
				$response['status']=0;
				$response['message']="Unauthorized. Check token ";
			}else{
				$resultsQrd=mysqli_fetch_array($resultCheckUser,MYSQLI_ASSOC);						
				$dates=strtotime($resultsQrd['date_tok_created']);
				$source_username=$resultsQrd['username'];
				
				if($dates < $TimeStr_to_time){
					header("HTTP/1.1 401 Unauthorized");
					$response['status']=0;
					$response['message']="Unauthorized. Token Expired";
				}else{
					
					function validateDate($date, $format = 'Y-m-d') { 
						$d = DateTime::createFromFormat($format, $date); 
						return $d && $d->format($format) === $date; 
					} 

					// Driver code 
					if (validateDate($date_time_of_loss, 'Y-m-d')) { 
						
						$pass=md5($IdNo);												
						$IDNo=$IdNo;		

						$FullName = mysqli_real_escape_string($dbc, $FullName);
						$verified = 'Not Verified';
						

						$selects_Check="SELECT cellphone FROM claims WHERE cellphone = '$PhoneNo' AND id_no = '$IdNo' AND category = '$types' AND cvo IS NULL AND datereported < NOW() - INTERVAL 12 HOUR";
						$queryssCase_check=@mysqli_query($dbc,$selects_Check);
						$nums_check_claim=mysqli_num_rows($queryssCase_check);

						if($nums_check_claim < 1){
							
							$selects_claim = "SELECT cellphone FROM claims WHERE task_id = '$task_id'";
							$queryss_check = @mysqli_query($dbc,$selects_claim);
							$nums_claim = mysqli_num_rows($queryss_check);
							
							if($nums_claim > 0){
								header("HTTP/1.1 400 Bad Request");
								$response['status'] = 0;
								$response['message'] = "task id exist";	
							}else{														
								$sql_save="INSERT INTO claims (task_id, Preliminary_Reserve_Amount, dateof_loss, mode_payment,NOKName,NOKContacts,ward,county,Claimant,category,subcounty,exactlocation,cellphone,datereported,status,id_no)
									VALUES('$task_id', '6000', '$date_time_of_loss', '$ModeofPayment', '$NoK', '$ContactDetails', '$ward', '$county', '$FullName', '$types', '$subcounty', '$village', '$PhoneNo', '$TimeAffected', 'Reported', '$IdNo')";
								$result = @mysqli_query($dbc ,$sql_save);

								if($result){
									$selects_Case = "SELECT idclaims FROM claims WHERE datereported = '$TimeAffected' AND cellphone = '$PhoneNo' AND task_id = '$task_id' ORDER BY idclaims DESC";
									error_log("[INFO: " . date("Y-m-d H:i:s") . "] SQL : ".$selects_Case."\n", 3, LOG_FILE);
									$queryss_Case = @mysqli_query($dbc,$selects_Case);
									$claimant_1_ca = @mysqli_fetch_array($queryss_Case,MYSQLI_ASSOC);
									$Claimants = $claimant_1_ca['idclaims'];
									$Claimant_id = $claimant_1_ca['idclaims'];
									$externalId ='INC'.$claimant_1_ca['idclaims'];
									$taskIdentity = 'TAS'.$claimant_1_ca['idclaims'];
									$title = 'Claim Reporting No '.$claimant_1_ca['idclaims'];
										
									$sql="INSERT INTO audit (action,date_time, user, claim_id)
										VALUES('Reporting $types by $FullName Cell Phone $PhoneNo','$TimeAffected','$PhoneNo', '$Claimants')";
									$result = @mysqli_query($dbc ,$sql);
									
									$selectsCase="SELECT phonenumber FROM users WHERE id_no='$IdNo' AND username = '$PhoneNo'";
									$queryssCase=@mysqli_query($dbc,$selectsCase);
									$nums=mysqli_num_rows($queryssCase);
									
									if($nums<1){
										$sqlUser="INSERT INTO users (password, id_no, names, phonenumber, datecreated, status, access, username, sublocation, subcounty, verified)
											VALUES('$pass', '$IdNo', '$FullName', '$PhoneNo', '$TimeAffected', '1', 'Claimant', '$PhoneNo', '$location', '$subcounty', '$verified')";
										$resultUser = @mysqli_query($dbc ,$sqlUser);
									}
									
									$selectsCase_1 = "SELECT idusers FROM users WHERE id_no = '$IdNo' AND username = '$PhoneNo'";
									$queryssCase_1 = @mysqli_query($dbc,$selectsCase_1);
									$claimant_1 = @mysqli_fetch_array($queryssCase_1,MYSQLI_ASSOC);
									$claimant = @$claimant_1['idusers'];
									
									$upsClaims="INSERT INTO next_of_keen(Phone_number, name, relationship, id_no, dateadded, principal_member) 
										VALUES('$NoK', '$NoK', '', '', '$TimeAffected', '$claimant')";
									$result_rst = mysqli_query($dbc,$upsClaims);
									
									if(strtolower($types) =='injury' OR strtolower($types) =='death'){
										$type_sent = $types;
										
										$msg = "Dear Analyst, we have received a HWC claim.\nName:$FullName\nID No: $IdNo\nPhone Number: $ContactDetails\nClaim Type: $type_sent\nCounty: $county\nSub-County: $subcounty\nVillage: $village\nNOK: $NoK\nMode of Payment: $ModeofPayment\n\nKindly attend to claimant\n\nHWC-Admin";
										
										$CellNo = '0713017813';
										include('sms.php');
										
										$CellNo = '0113051071';
										include('sms.php');
										
										//include('send_email_to_minet.php');									
									}	
									
									header("HTTP/1.1 200 OK");
									$response['status'] = 1;
									$response['message'] = "claim posted";	
									$response['task_id'] = "TAS".$Claimants;	
								}else{
									header("HTTP/1.1 400 Bad Request");
									$response['status'] = 0;
									$response['message'] = "claim not posted, retry";	
								}
							}
						}else{
							header("HTTP/1.1 400 Bad Request");
							$response['status'] = 0;
							$response['message'] = "claim exist";	
						}
					}else{
						header("HTTP/1.1 400 Bad Request");
						$response['status'] = 0;
						$response['message'] = "date format is invalid. expected Y-m-d";	
					}
				}				
			}			
		}	
	}
}
echo json_encode($response);
?>