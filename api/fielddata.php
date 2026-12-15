<?php
error_reporting(E_ERROR);
error_reporting( 0 );

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Credentials: true");

$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE); //convert JSON into array

$incidentZero = @$input['incident'];
$incident = @$incidentZero['0'];
$checklistData = @$incident['checklistData'];
$cropDamageForm = @$checklistData['cropDamageForm'];

$externalID=@strip_tags(trim($incident['externalID']));

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d H:i:s');
$TimeAffected=date('Y/m/d H:i:s');
$DateToday=date('Y/m/d');
$Year=date('Y');

define("LOG_FILE", "logs/AB Consulting.log");

$headers = apache_request_headers();
$token=@$headers['token'];

include_once("../ds/db_connect.php");

if($token !='SXxiImZbrc3il7kbUBdfRpVPZCt17ZWT' OR empty($token)){
	error_log("[INFO: " . date("Y-m-d H:i:s") . "] Wrong / Missing token (".$token.") \n", 3, LOG_FILE);
	header($_SERVER["SERVER_PROTOCOL"]." 403 Forbiden", true, 403);
	$responses["status"] = 1;
	$responses["message"] = "Wrong / missing token";
}else{
	if(isset($incident['externalID'])){
		
		$externalID=@strip_tags(trim($incident['externalID']));
		$title=@strip_tags(trim($incident['title']));
		$incidentType=@strip_tags(trim($incident['incidentType']));
		$eventId=@strip_tags(trim($incident['eventId']));
		$eventDateTime=@strip_tags(trim($incident['eventDateTime']));
		$incidentLatitude=@strip_tags(trim($incident['incidentLatitude']));
		$incidentLongitude=@strip_tags(trim($incident['incidentLongitude']));
		$assignedToIDs=@strip_tags(trim($incident['assignedToIDs']));
		$primaryAssignment=@strip_tags(trim($incident['primaryAssignment']));
		$description=@strip_tags(trim($incident['description']));
		$deviceIdentity=@strip_tags(trim($incident['deviceIdentity']));
		$travelledDistance=@strip_tags(trim($incident['travelledDistance']));
		
		$name=@strip_tags(trim($cropDamageForm['name']));
		$id=@strip_tags(trim($cropDamageForm['id']));
		$location=@strip_tags(trim($cropDamageForm['location']));
		$telephone=@strip_tags(trim($cropDamageForm['telephone']));
		$statement_from_the_claimant=@strip_tags(trim($cropDamageForm['statement-from-the-claimant']));
		$statement_from_the_witness=@strip_tags(trim($cropDamageForm['statement-from-the-witness']));
		$type_of_claim=@strip_tags(trim($cropDamageForm['type-of-claim']));
		$incident_report_from_kws=@strip_tags(trim($cropDamageForm['incident-report-from-kws']));
		$extent_of_damage=@strip_tags(trim($cropDamageForm['extent-of-damage']));
		$estimates_for_repair=@strip_tags(trim($cropDamageForm['estimates-for-repair']));
		$chiefs_statement=@strip_tags(trim($cropDamageForm['chiefs_statement']));
		
		$docs_Cvo=$cropDamageForm['cvo-report'];
		$docs_id_document=$cropDamageForm['id-document'];
		$docs_photographs=$cropDamageForm['photographs'];
		$PhoneNumbers=$cropDamageForm['telephone'];
		$IdNumbers=$cropDamageForm['id'];
			
		$uploads_dir = './Witness_Uploads/';
		
		error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data received (".$externalID.") \n", 3, LOG_FILE);
		error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data received (".var_export($docs_Cvo, true).") \n", 3, LOG_FILE);
		error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data received (".var_export($docs_id_document, true).") \n", 3, LOG_FILE);
		
		error_log("[INFO: " . date("Y-m-d H:i:s") . "] Phone ".$PhoneNumbers." ID Number ".$IdNumbers." \n", 3, LOG_FILE);
		
		/*
		externalID,title,incidentType,eventId,eventDateTime,incidentLatitude,incidentLongitude,assignedToIDs,primaryAssignment,description,
		deviceIdentity,travelledDistance,name,id,location,telephone,statement_from_the_claimant,statement_from_the_witness,type_of_claim,incident_report_from_kws,
		extent_of_damage,estimates_for_repair,chiefs_statement,id_document,cvo_report,photographs
		
		*/
		include('iprs/iprscheck.php');				
		header('Content-Type: text/html; charset=UTF-8');						
		if(empty($fullname)){
			$Your_Name=$name;
		}else{
			$Your_Name=$fullname;
		}
						
			if(isset($cropDamageForm['id']) && isset($cropDamageForm['telephone'])){			
				$SelectsData="SELECT idusers FROM users WHERE phonenumber='$telephone' OR id_no='$id'";
				$querysselectsData=@mysqli_query($dbc,$SelectsData);
				$numRows=mysqli_num_rows($querysselectsData);

					if($numRows>0){
						error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data updated (".$cropDamageForm['id'].") \n", 3, LOG_FILE);
						
						require_once('addClaim.php');
					}else{
						error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data created (".$cropDamageForm['id'].") \n", 3, LOG_FILE);						
						$pass=md5($id);
						
						$sqlUser="INSERT INTO users (password,names, phonenumber, datecreated, status, access, username,id_no,occupation,sublocation,subcounty,county)
							VALUES('$pass','$Your_Name','$telephone','$TimeAffected','1','Claimant', '$telephone','$id','','$location','','')";
						$query = mysqli_query($dbc ,$sqlUser);
						
							if($query){	
								error_log("[INFO: " . date("Y-m-d H:i:s") . "] Claimant created \n", 3, LOG_FILE);
								
								require_once('addClaim.php');							
							}else{
								error_log("[INFO: " . date("Y-m-d H:i:s") . "] Claimant not created \n", 3, LOG_FILE);
								
								$responses["status"] = 0;
								$responses["claim_id"] = 'Null';
								$responses["message"] = "Claimant not created";						
							}
						}		
			}else{
				error_log("[INFO: " . date("Y-m-d H:i:s") . "] ID OR Phone Number Missing \n", 3, LOG_FILE);
				
				$responses["status"] = 0;
				$responses["claim_id"] = 'Null';
				$responses["message"] = "ID Number and / OR Phone Number Missing";
			}
		}else{
			error_log("[INFO: " . date("Y-m-d H:i:s") . "] External ID Missing \n", 3, LOG_FILE);
			
			$responses["status"] = 0;
			$responses["claim_id"] = 'Null';
			$responses["message"] = "External ID Missing";
		}
}	
echo json_encode($responses);

?>