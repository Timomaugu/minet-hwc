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

$claim_check="SELECT status, mode_payment, datereported, subcounty, exactlocation, ward, NOKName, NOKContacts, idclaims, county, cellphone, Claimant, category, id_no FROM claims WHERE claim_check IS NULL AND county IN ('narok', 'kajiado', 'meru') AND category NOT IN('Death', 'Injury') AND status NOT IN ('Approved','closed','Rejected','Declined','Approved By AIE', 'Declined By AIE','Approved By Finance', 'Approved By PS','Approved By CFO', 'Declined By Finance', 'Declined By PS','Declined By CFO', 'Deferred By AIE') ORDER BY idclaims ASC LIMIT 50";

//$claim_check="SELECT status, mode_payment, datereported, subcounty, exactlocation, ward, NOKName, NOKContacts, idclaims, county, cellphone, Claimant, category, id_no FROM claims WHERE claim_check IS NULL AND county IN ('narok', 'kajiado', 'meru') AND category NOT IN('Death', 'Injury') AND status NOT IN ('closed','Rejected','Declined','Approved By AIE', 'Declined By AIE','Approved By Finance', 'Approved By PS','Approved By CFO', 'Declined By Finance', 'Declined By PS','Declined By CFO') ORDER BY idclaims ASC LIMIT 50";

$reuser =mysqli_query($dbc,$claim_check);
$count_num=mysqli_num_rows($reuser);

if($count_num < 1){

	$insert_null="UPDATE claims SET claim_check = NULL WHERE county IN ('narok', 'kajiado', 'meru') AND category NOT IN('Death', 'Injury') AND status NOT IN('Approved','closed','Declined','Approved By AIE', 'Declined By AIE','Approved By Finance', 'Approved By PS','Approved By CFO','Declined By Finance', 'Declined By PS','Declined By CFO', 'Deferred By AIE')";

	//$insert_null="UPDATE claims SET claim_check = NULL WHERE county IN ('narok', 'kajiado', 'meru') AND category NOT IN('Death', 'Injury') AND status NOT IN('closed','Declined','Approved By AIE', 'Declined By AIE','Approved By Finance', 'Approved By PS','Approved By CFO','Declined By Finance', 'Declined By PS','Declined By CFO')";

	$query_null=mysqli_query($dbc,$insert_null);
}else{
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
		
		print($counts);
		
		//@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Response from Pula ".var_export($xdata,true)."\n", 3, LOG_FILE);
		if($counts < 1){			
			$insertaudit_Not="UPDATE claims SET claim_check='Updated' WHERE idclaims='$Claimants'";
			$queryaudit_NOT=mysqli_query($dbc,$insertaudit_Not);				
		}else{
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
				// Updated claim-details response uses claim_status/claim_comments;
				// fall back to the legacy keys until Pula's release is live.
				$progress_status = hwc_details_status($xdata);
				$progress_comment = hwc_details_comment($xdata);
				// Never write canonical PENDING_*/APPROVED values into the legacy
				// free-text claims.status; worklists enumerate legacy labels only.
				$legacyStatus = hwc_legacy_status_label($progress_status);
				if($legacyStatus === null && !in_array($progress_status, HWC_CLAIM_STATUSES, true)){
					$legacyStatus = $progress_status;
				}
				if($legacyStatus === null){
					$legacyStatus = $current_claim_status;
				}
				$legacyStatus = @mysqli_real_escape_string($dbc, (string) $legacyStatus);
				$invalid_reason=@str_replace("'","",$xdata['invalid_reason']);	
				
				$claim_id_1=@explode('TAS',$claim_identity);
				$claim_id=@$claim_id_1['1'];
						
				$action="Verifing Claim - Claimant ID : $claim_id($progress_status)";

				//if(!empty($invalid_reason)){
				$insert_decline="INSERT INTO audit(action,date_time,user,msg,claim_id) VALUES ('$action','$TimeAffected','API','$invalid_reason','$claim_id')";
				$querya_decline=mysqli_query($dbc,$insert_decline);
				//}		
				
				
				$insert_into="INSERT INTO claim_status(claim_status,claim_id, internal_status, data_ops_status, insurance_ops_status , project_manager_status ,  verification_status ,submission_to_minet ,type_of_claim , incident_status , incident_status_submission )
					VALUES('$progress_status','$claim_id','$internal_status','$data_ops_status','$insurance_ops_status','$project_manager_status','$verification_status','$submission_to_minet','$type_of_claim','$incident_status','$incident_status_submission')";
				$query_insert=mysqli_query($dbc,$insert_into);
				
				if($query_insert){				

					$people = array("Approved","Funds Release to Bank Account provide", "Approved By Finance", "Closed", "Approved By PS", 'Approved By AIE','Approved By CFO');

					//$people = array("Funds Release to Bank Account provide", "Approved By Finance", "Closed", "Approved By PS", 'Approved By AIE','Approved By CFO');
					
					if($claimant_national_id !="" ){
						$insertauditUPDATEpass="UPDATE claims SET id_no='$claimant_national_id' WHERE idclaims='$claim_id' AND status !='closed'";
						$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
					}
					
					if($claimant_phone_number !=""){
						$insertauditUPDATEpass="UPDATE claims SET cellphone='$claimant_phone_number' WHERE idclaims='$claim_id' AND status !='closed'";
						$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
					}
					
					if (in_array($current_claim_status, $people, TRUE)){
						$insertauditUPDATEpass="UPDATE claims SET claim_check='Updated' WHERE idclaims='$claim_id' AND status !='closed'";
						$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
					}else{

						if(strtolower($verification_status) == 'reverted to kws'){
							$insertaudit_UPD_ATEpass="UPDATE claims SET status='$verification_status', claim_check='Updated' WHERE idclaims='$claim_id' AND status !='closed'";
						}else{
							$insertaudit_UPD_ATEpass="UPDATE claims SET status='$legacyStatus', claim_check='Updated' WHERE idclaims='$claim_id' AND status !='closed'";
						}							
						$queryauditUpdates=mysqli_query($dbc,$insertaudit_UPD_ATEpass);					
					}
				}
				

			}
		}
		//@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Response from Pula ".var_export($results,true)."\n", 3, LOG_FILE);

	}
}
?>
