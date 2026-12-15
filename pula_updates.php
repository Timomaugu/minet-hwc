<?php
header("X-XSS-Protection: 1; mode=block");
ob_start();
//error_reporting(0);

@define("LOG_FILE", "logs/Claims_Check_PULA.log");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once("ds/db_connect.php");
include_once("hwc_api.php");

//$ipAddress = $_SERVER['REMOTE_ADDR'];
date_default_timezone_set("Africa/Nairobi");
$TimeAffected=date('Y/m/d H:i:s');

//PULA Check Existing
include("pula_token_gen.php");

$claim_check="SELECT status, mode_payment, datereported, subcounty, exactlocation, ward, NOKName, NOKContacts, idclaims, county, cellphone, Claimant, category, id_no FROM claims WHERE idclaims='1091'";
//$claim_check="SELECT status, mode_payment, datereported, subcounty, exactlocation, ward, NOKName, NOKContacts, idclaims, county, cellphone, Claimant, category, id_no FROM claims WHERE (date_and_time_of_incident_occurrence is null OR date_and_time_of_incident_occurrence ='') AND status NOT IN ('Rejected','cvo pending','Reported','closed','declined') AND county IN ('narok', 'kajiado', 'meru') AND category NOT IN('Death', 'Injury')";
//$claim_check="SELECT status, mode_payment, datereported, subcounty, exactlocation, ward, NOKName, NOKContacts, idclaims, county, cellphone, Claimant, category, id_no FROM claims WHERE cellphone ='' AND county IN ('narok', 'kajiado', 'meru') AND category NOT IN('Death', 'Injury')";
$reuser =mysqli_query($dbc,$claim_check);
$count_num=mysqli_num_rows($reuser);

while($rwNames=mysqli_fetch_array($reuser,MYSQLI_ASSOC)){
		
	$Claimants=$rwNames['idclaims'];
	$Claimant_id=$rwNames['idclaims'];
	$externalId='INC'.$rwNames['idclaims'];
	$taskIdentity='TAS'.$rwNames['idclaims'];
	$title='Claim Reporting No '.$rwNames['idclaims'];	
	$idclaims=$rwNames['idclaims'];
	$type_sent=$rwNames['category'];
	$internal_status=$rwNames['status'];	
	$current_claim_status=$rwNames['status'];	
	$id_no=$rwNames['id_no'];	
	$cellphone=$rwNames['cellphone'];	
	
	if($type_sent =='Livestock' OR $type_sent=='Livestock Predation'){
		$types = 'Livestock Predation';
	}elseif($type_sent =='Property Damage'){
		$types = 'Property Destruction';
	}else{
		$types = 'Crop Damage';
	}
	
					
	$url = hwc_claim_details_url($taskIdentity);
	
	$curl = curl_init();
	curl_setopt_array($curl, array(
	  CURLOPT_URL => $url,
	  CURLOPT_RETURNTRANSFER => true,
	  CURLOPT_ENCODING => '',
	  CURLOPT_MAXREDIRS => 10,
	  CURLOPT_TIMEOUT => 0,
	  CURLOPT_FOLLOWLOCATION => true,
	  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	  CURLOPT_CUSTOMREQUEST => 'GET',
	  CURLOPT_HTTPHEADER => array(
		"Authorization: Token $data"
	  ),
	));
	
	$response = curl_exec($curl);
	$hwc_http_code=(int)curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);
		
	$data_convert = hwc_consumer_response($dbc, $taskIdentity, $response, $hwc_http_code);
	$counts=@$data_convert['count'];
	$results=@$data_convert['results'];
	
	print_r($data_convert);
	
	/*	
	foreach ($results as $xdata) {
		$update_id=@$xdata['id'];
		$claim_identity=@$xdata['claim_identity'];			
		$claimant_name=@$xdata['claimant_name'];
		$claimant_national_id=@$xdata['claimant_national_id'];
		$claimant_phone_number=@$xdata['claimant_phone_number'];	
		$created=@str_replace("T"," ",$xdata['created']);	
		$date_time_of_reported=@date("Y-m-d H:i:s",strtotime("$created, -30 seconds"));
		
		if($type_sent =='Livestock' OR $type_sent=='Livestock Predation'){
			$claim_details=@$xdata['claim_details'];	
			$livestock_predation_details=@$claim_details['livestock_predation_details'];		
			$date_time_of_occurrence=@date("Y-m-d H:i:s", strtotime($livestock_predation_details['date_time_of_occurrence']));
			
		}elseif($type_sent =='Property Damage'){
			$claim_details=@$xdata['claim_details'];		
			$property_destruction_details=@$claim_details['property_destruction_details'];		
			$date_time_of_occurrence=@date("Y-m-d H:i:s", strtotime($property_destruction_details['date_time_of_occurrence']));
			
		}else{
			$claim_details=@$xdata['claim_details'];	
			$crop_damage_details=@$claim_details['crop_damage_details'];		
			$date_time_of_occurrence=@date("Y-m-d H:i:s", strtotime($crop_damage_details['date_time_of_occurrence']));
		}
					
			
		$type_of_claim=$xdata['type_of_claim'];	
		$incident_status=$xdata['incident_status'];	
		$incident_status_submission=$xdata['incident_status_submission'];
		$submission_to_minet=$xdata['submission_to_minet'];		
		$data_ops_status=$xdata['data_ops_status'];		
		$insurance_ops_status=$xdata['insurance_ops_status'];		
		$project_manager_status=$xdata['project_manager_status'];		
		$claim_details=@$xdata['claim_details'];		
		$verification_status=@$claim_details['verification_status'];
		$progress_status = hwc_details_status($xdata);
		$progress_comment = hwc_details_comment($xdata); 	
		$invalid_reason=@str_replace("'","",$xdata['invalid_reason']);	
		
		$claim_id_1=@explode('TAS',$claim_identity);
		$claim_id=@$claim_id_1['1'];
				
		$action="Verifing Claim - Claimant ID : $claim_id($progress_status)";
		
		echo "TASK ID : ".$claim_id." National ID : ".$claimant_national_id." Phone Number : ".$claimant_phone_number." Date Time ".$date_time_of_occurrence." Date Reported ".$date_time_of_reported."<br>";
		
		/*
		if($claimant_national_id !=""){
			$insertauditUPDATEpass="UPDATE claims SET id_no='$claimant_national_id' WHERE idclaims='$claim_id' AND status !='closed'";
			$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
		}
		
		if($claimant_phone_number !=""){
			$insertauditUPDATEpass="UPDATE claims SET cellphone='$claimant_phone_number' WHERE idclaims='$claim_id' AND status !='closed'";
			$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
		}		
		
		if(!empty($date_time_of_occurrence)){			
			$insertauditUPDATEpass="UPDATE claims SET date_and_time_of_incident_occurrence='$date_time_of_occurrence', datereported='$date_time_of_reported' WHERE idclaims='$claim_id' AND status !='closed'";
			$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
		}		
	}
	*/
}
?>
