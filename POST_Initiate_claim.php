<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

@define("LOG_FILE", "logs/Claim_initiation.log");


date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d h:i:sa');
$TimeAffected=date('Y/m/d H:i:s');

$Dat_es=date('Y-m-d');
$ti_mes=date('H:i:s');
$dates_times=$Dat_es.'T'.$ti_mes.'.000+0000';

$Date=date('Y/m/d');	

$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE);	

error_log("[INFO: " . date("Y-m-d H:i:s") . "] =========================================================================== \n", 3, LOG_FILE);
error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Received ".var_export($inputJSON, true)."\n", 3, LOG_FILE);


header("HTTP/1.1 403 Forbidden");
$response['status']=1;
$response['message']="Link has been discontinued.";	

/*
include_once("ds/db_connect.php");

$type_of_claim=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['claim_type']))));
$types=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['claim_type']))));
$county=@mysqli_real_escape_string($dbc,strip_tags(trim($input['county'])));
$subcounty=@mysqli_real_escape_string($dbc,strip_tags(trim($input['sub_county'])));
$village=@mysqli_real_escape_string($dbc,strip_tags(trim($input['village'])));
$ward=@mysqli_real_escape_string($dbc,strip_tags(trim($input['ward'])));
$IdNo=@mysqli_real_escape_string($dbc,strip_tags(trim($input['national_id_number'])));
$FullName=@mysqli_real_escape_string($dbc,strip_tags(trim($input['full_name'])));
$PhoneNo=@mysqli_real_escape_string($dbc,strip_tags(trim($input['phone_number'])));
$ModeofPayment=@mysqli_real_escape_string($dbc,strip_tags(trim($input['mode_of_payment'])));
$NoK=@mysqli_real_escape_string($dbc,strip_tags(trim($input['nok_phone_number'])));
$ContactDetails=@mysqli_real_escape_string($dbc,strip_tags(trim($input['nok_phone_number'])));
$source_of_data=@mysqli_real_escape_string($dbc,strip_tags(trim($input['source_of_data'])));	
$staff_username=@mysqli_real_escape_string($dbc,strip_tags(trim($input['staff_username'])));	
$bearer = trim($_SERVER["HTTP_AUTHORIZATION"]);	

if($types =='Livestock' OR $types =='Property Damage' OR $types =='Crop Damage'){
	$county=$county;
	$subcounty=$subcounty;
	$location=$village; 
	$ward=$ward; 
}else{
	$county=@$county;
	$subcounty=@$subcounty;
	$location=@$village; 
	$ward=@$ward; 
}							

$pass=md5($IdNo);
						
$IDNo=$IdNo;		
require('iprscheck.php');	

if(empty($fullname)){
	$FullName=$FullName;
	$verified='Not Verified';
}else{
	$FullName=$fullname;
	$verified='Verified';
}

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
	header("HTTP/1.1 501 Not Implemented, Check Method used");
	$response['status']=0;
	$response['message']="Wrong Request Method used. Kindly use POST";	
}else{
	if(empty($input)){
		header("HTTP/1.1 501 Not Implemented, Empty Data set");
		$response['status']=0;
		$response['message']="Empty data set shared";	
	}else{		
		if(strtolower($source_of_data) !='pula' AND strtolower($source_of_data) !='ab' AND strtolower($source_of_data) !='minet'){
			header("HTTP/1.1 401 Unauthorized");
			$response['status']=0;
			$response['message']="Not Authorised. Check source of data ";	
		}elseif(empty($type_of_claim)){
			header("HTTP/1.1 400 Bad Request");
			$response['status']=0;
			$response['message']="Type of Claim Missing";	
		}elseif(empty($county)){
			header("HTTP/1.1 400 Bad Request");
			$response['status']=0;
			$response['message']="County is required";	
		}elseif(empty($PhoneNo)){
			header("HTTP/1.1 400 Bad Request");
			$response['status']=0;
			$response['message']="Phone Number is required";	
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
					$selects_Check="SELECT cellphone FROM claims WHERE cellphone='$PhoneNo' AND id_no='$IdNo' AND category='$types' AND cvo IS NULL";
					$queryssCase_check=@mysqli_query($dbc,$selects_Check);
					$nums_check_claim=mysqli_num_rows($queryssCase_check);

					if($nums_check_claim < 1){										
						$sql_save="INSERT INTO claims (source_of_data,staff_username,mode_payment,NOKName,NOKContacts,ward,county,Claimant,category,subcounty,exactlocation,cellphone,datereported,status,id_no)
							VALUES('$source_of_data','$staff_username','$ModeofPayment','$NoK','$ContactDetails','$ward','$county','$FullName','$types','$subcounty','$village','$PhoneNo','$TimeAffected','Reported','$IdNo')";
						$result = @mysqli_query($dbc ,$sql_save);

						if($result){
							$selects_Case="SELECT idclaims FROM claims WHERE datereported='$TimeAffected' AND cellphone='$PhoneNo' ORDER BY idclaims DESC";
							$queryss_Case=@mysqli_query($dbc,$selects_Case);
							$claimant_1_ca=@mysqli_fetch_array($queryss_Case,MYSQLI_ASSOC);
							$externalId='INC'.$claimant_1_ca['idclaims'];
							$taskIdentity='TAS'.$claimant_1_ca['idclaims'];
							$title='Claim Reporting No '.$claimant_1_ca['idclaims'];
								
							$sql="INSERT INTO audit (action,date_time, user)
								VALUES('Reporting $types by $FullName Cell Phone $PhoneNo','$TimeAffected','$PhoneNo')";
							$result = @mysqli_query($dbc ,$sql);
							
							$selectsCase="SELECT phonenumber FROM users WHERE id_no='$IdNo' AND username='$PhoneNo'";
							$queryssCase=@mysqli_query($dbc,$selectsCase);
							$nums=mysqli_num_rows($queryssCase);
							
							if($nums<1){
								$sqlUser="INSERT INTO users (password, id_no,names, phonenumber, datecreated, status, access, username,sublocation,subcounty,verified)
									VALUES('$pass','$IdNo','$FullName','$PhoneNo','$TimeAffected','1','Claimant', '$PhoneNo','$location','$subcounty','$verified')";
								$resultUser = @mysqli_query($dbc ,$sqlUser);
							}
							
							$selectsCase_1="SELECT idusers FROM users WHERE id_no='$IdNo' AND username='$PhoneNo'";
							$queryssCase_1=@mysqli_query($dbc,$selectsCase_1);
							$claimant_1=@mysqli_fetch_array($queryssCase_1,MYSQLI_ASSOC);
							$claimant=@$claimant_1['idusers'];
							
							$upsClaims="INSERT INTO next_of_keen(Phone_number, name, relationship, id_no, dateadded, principal_member) 
								VALUES('$NoK','$NoK','','','$TimeAffected','$claimant')";
							$result_rst = mysqli_query($dbc,$upsClaims);
							
							if($types =='Injury' OR $types =='Death'){
								$type_sent = $types;
							}else{
								if($types =='Livestock' OR $types=='Livestock Predation'){
									$type_sent = 'Livestock Predation';
								}elseif($types =='Property Damage'){
									$type_sent = 'Property Destruction';
								}else{
									$type_sent = 'Crop Damage';
								}
								
								if(strtolower($countys)=='taita taveta' OR strtolower($countys)=='laikipia' OR strtolower($countys)=='baringo'){				
									include('export_to_ab.php');
								}else{
									include('post_pula.php');
								}				
							}
							
							$CellNo=$PhoneNo;
							$msg="Dear $FullName, We have Received your request as follows:\nID No: $IdNo\nPhone Number: $ContactDetails\nClaim Type: $type_sent\nCounty: $county\nSub-County: $subcounty\nVillage: $village\nNOK: $NoK\nMode of Payment: $ModeofPayment\n\nA CVO Will contact you to verify this information\nNote the payment will take atleast 3 Months after successfull verification\n\nHWC-Admin";							
							include('sms.php');
							
							$CellNo=$ContactDetails;
							include('sms.php');
							
							header("HTTP/1.1 201 OK");
							$response['status']=1;
							$response['message']="Record Received";								
						}else{
							header("HTTP/1.1 400 Bad Request");
							$response['status']=0;
							$response['message']="Your request was not sent. Kindly try to submit again.";
						}
					}else{
						header("HTTP/1.1 400 Bad Request");
						$response['status']=1;
						$response['message']="Your request has already been received.";							
					}
				}
			}
		}
	}
}
*/
echo json_encode($response);

?>					