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

@define("LOG_FILE", "logs/Claim_files.log");

error_log("[INFO: " . date("Y-m-d H:i:s") . "] Receipt of Data \n", 3, LOG_FILE);
error_log("[INFO: " . date("Y-m-d H:i:s") . "] =========================================================================== \n", 3, LOG_FILE);

$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE);

error_log("[INFO: " . date("Y-m-d H:i:s") . "] =========================================================================== \n", 3, LOG_FILE);
error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Received ".var_export($inputJSON, true)."\n", 3, LOG_FILE);

$unique_identifier=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['unique_identifier']))));
$claimant_name=@mysqli_real_escape_string($dbc,strip_tags(trim($input['claimant_name'])));
$claimant_ID=@mysqli_real_escape_string($dbc,strip_tags(trim($input['claimant_id'])));
$claimant_location=@mysqli_real_escape_string($dbc,strip_tags(trim($input['claimant_location'])));
$claimant_gps_location=@mysqli_real_escape_string($dbc,strip_tags(trim($input['claimant_gps_location'])));
$claimant_telephone=@mysqli_real_escape_string($dbc,strip_tags(trim($input['claimant_telephone'])));
$claimant_gender=@mysqli_real_escape_string($dbc,strip_tags(trim($input['claimant_gender'])));
$claimant_physical_address=@mysqli_real_escape_string($dbc,strip_tags(trim($input['claimant_physical_address'])));
$claimant_occupation=@mysqli_real_escape_string($dbc,strip_tags(trim($input['claimant_occupation'])));
$species_responsible=@mysqli_real_escape_string($dbc,strip_tags(trim($input['species_responsible'])));
$user_naa=@mysqli_real_escape_string($dbc,strip_tags(trim(strtoupper($input['source_of_data']))));
$source_of_data=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['source_of_data']))));
$claimant_date_of_birth=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['claimant_date_of_birth']))));
$claimant_postal_code=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['claimant_postal_code']))));

if(@empty($input['date_and_time_of_incident_occurrence'])){
	$date_and_time_of_incident_occurrence=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['date_and_time_of_incident_occurance']))));
}else{
	$date_and_time_of_incident_occurrence=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['date_and_time_of_incident_occurrence']))));
}

$type_of_claim_sta=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['type_of_claim']))));

//New Details
$claim_identity=@mysqli_real_escape_string($dbc,strip_tags(trim($input['claim_identity'])));
$verification_status=@mysqli_real_escape_string($dbc,strip_tags(trim($input['verification_status'])));
$verification_comment=@mysqli_real_escape_string($dbc,strip_tags(trim($input['verification_comment'])));
$claimant_constituency=@mysqli_real_escape_string($dbc,strip_tags(trim($input['claimant_constituency'])));
$claimant_location_landmark=@mysqli_real_escape_string($dbc,strip_tags(trim($input['claimant_location_landmark'])));
$claimant_copy_of_id_card_front_side=@$input['claimant_copy_of_id_card_front_side'];
$claimant_copy_of_id_card_back_side=@$input['claimant_copy_of_id_card_back_side'];

if($type_of_claim_sta =='livestock predation' OR $type_of_claim_sta =='livestock'){
	$type_of_claim = 'Livestock';
}elseif($type_of_claim_sta =='property destruction' OR $type_of_claim_sta =='property damage'){
	$type_of_claim = 'Property Damage';
}else{
	$type_of_claim = 'Crop Damage';
}
$type_of_claim_removed=strtolower(str_replace(' ', '', $type_of_claim));

//Next of Kin Details
$next_of_kin_details=@$input['next_of_kin_details'];
$name=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($next_of_kin_details['name']))));
$id_number=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($next_of_kin_details['id_number']))));
$gender=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($next_of_kin_details['gender']))));
$phone_number=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($next_of_kin_details['phone_number']))));
$address=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($next_of_kin_details['address']))));
$occupation=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($next_of_kin_details['occupation']))));

//New Details
$relationship_with_claimant=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($next_of_kin_details['relationship_with_claimant']))));
$copy_of_id_card_front_side=@$input['copy_of_id_card_front_side'];
$copy_of_id_card_back_side=@$input['copy_of_id_card_back_side'];


//KWS Officer Details
//Old Details
$kws_officer_details=@$input['kws_officer_details'];
$kws_name=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($kws_officer_details['name']))));
$kws_id_number=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($kws_officer_details['id_number']))));
$kws_gender=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($kws_officer_details['gender']))));
$kws_phone_number=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($kws_officer_details['phone_number']))));
$kws_address=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($kws_officer_details['address']))));
if(@empty($kws_officer_details['occupation'])){
	$kws_occupation=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($kws_officer_details['occupation']))));
}else{
	$kws_occupation=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($kws_officer_details['designation']))));
}
//New Details
$kws_station=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($kws_officer_details['station']))));
$kws_force_number=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($kws_officer_details['force_number']))));


//NPS Officer
$nps_officer_details=@$input['nps_officer_details'];
$nps_name=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($nps_officer_details['name']))));
$nps_id_number=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($nps_officer_details['id_number']))));
$nps_gender=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($nps_officer_details['gender']))));
$nps_phone_number=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($nps_officer_details['phone_number']))));
$nps_station=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($nps_officer_details['station']))));
$nps_force_number=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($nps_officer_details['force_number']))));
$nps_address=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($nps_officer_details['address']))));
if(@empty($nps_officer_details['occupation'])){
	$nps_occupation=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($nps_officer_details['occupation']))));
}else{
	$nps_occupation=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($nps_officer_details['designation']))));
}


//Medical Officer
$medical_officer_details=@$input['medical_officer_details'];
$medical_name=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($medical_officer_details['name']))));
$medical_id_number=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($medical_officer_details['id_number']))));
$medical_gender=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($medical_officer_details['gender']))));
$medical_phone_number=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($medical_officer_details['phone_number']))));
$medical_station=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($medical_officer_details['station']))));
$medical_address=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($medical_officer_details['address']))));
if(@empty($medical_officer_details['force_number'])){
	$medical_force_number=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($medical_officer_details['force_number']))));
}else{
	$medical_force_number=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($medical_officer_details['work_number']))));
}
if(@empty($medical_officer_details['occupation'])){
	$medical_occupation=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($medical_officer_details['occupation']))));
}else{
	$medical_occupation=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($medical_officer_details['designation']))));
}


//crop_damage_details
$crop_damage_details=@$input['crop_damage_details'];
$crop_location_of_incidence=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['location_of_incidence']))));
$crop_incident_area_gps_coordinates=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['incident_area_gps_coordinates']))));
$crop_date_time_of_occurrence=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['date_time_of_occurrence']))));
$crop_incident_chronology=@$crop_damage_details['incident_chronology'];
$crop_damaged_crops=@$crop_damage_details['damaged_crops'];
$crop_approximate_acreage_farmed=@$crop_damage_details['approximate_acreage_farmed'];
$crop_approximate_acreage_damaged=@$crop_damage_details['approximate_acreage_damaged'];
$crop_crop_growth_stage=@$crop_damage_details['crop_growth_stage'];
$crop_damaged_crop_estimate_value=@$crop_damage_details['damaged_crop_estimate_value'];
$crop_wild_animal_responsible=@$crop_damage_details['wild_animal_responsible'];
$crop_mitigation_measures_description=@$crop_damage_details['mitigation_measures_description'];
$crop_mitigation_measures_photos=@$crop_damage_details['mitigation_measures_photos'];
$crop_damage_caused=@$crop_damage_details['damage_caused'];


//property_destruction_details
$property_destruction_details=@$input['property_destruction_details'];
$property_location_of_incidence=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['location_of_incidence']))));
$property_incident_area_gps_coordinates=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['incident_area_gps_coordinates']))));
$property_date_time_of_occurrence=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['date_time_of_occurrence']))));
$property_incident_chronology=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['incident_chronology']))));
$property_list_of_damaged_property=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['list_of_damaged_property']))));
$property_demaged_property_descriptions=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['demaged_property_descriptions']))));
$property_wild_animal_responsible=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['wild_animal_responsible']))));
$property_estimated_damaged_value=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['estimated_damaged_value']))));
$property_mitigation_measures_description=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['mitigation_measures_description']))));
$property_property_valuer_report=@$property_destruction_details['property_valuer_report'];
$property_damage_caused=@$property_destruction_details['damage_caused'];

//crop_destruction_details
$livestock_predation_details=@$input['livestock_predation_details'];
$location_of_incidence=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['location_of_incidence']))));
$incident_area_gps_coordinates=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['incident_area_gps_coordinates']))));
$date_time_of_occurrence=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['date_time_of_occurrence']))));
$incident_chronology=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['incident_chronology']))));
$livestock_name=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['livestock_name']))));
$number_of_livestock_affected=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['number_of_livestock_affected']))));
$number_of_livestock_dead=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['number_of_livestock_dead']))));
$number_of_livestock_injured=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['number_of_livestock_injured']))));
$gender_of_the_predated_animals=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['gender_of_the_predated_animals']))));
$estimated_value_of_loss=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['estimated_value_of_loss']))));
$estimated_salvagable_value=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['estimated_salvagable_value']))));
$mitigation_measures_description=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['mitigation_measures_description']))));
$veterinary_officer_report=@$livestock_predation_details['veterinary_officer_report'];
$mitigation_measures_photos=@$livestock_predation_details['mitigation_measures_photos'];
$damage_caused=@$livestock_predation_details['damage_caused'];

//Payments Details
$payments_details=@$input['payments_details'];
$bank_name=@mysqli_real_escape_string($dbc,strip_tags(trim($payments_details['bank_name'])));
$branch_name=@mysqli_real_escape_string($dbc,strip_tags(trim($payments_details['branch_name'])));
$account_number=@mysqli_real_escape_string($dbc,strip_tags(trim($payments_details['account_number'])));
$account_name=@mysqli_real_escape_string($dbc,strip_tags(trim($payments_details['account_name'])));
$swift_code=@mysqli_real_escape_string($dbc,strip_tags(trim($payments_details['swift_code'])));

if(empty($bank_name)){
	
	$payments_details=@$input['payments_details'][0];
	
	$bank_name=@mysqli_real_escape_string($dbc,strip_tags(trim($payments_details['bank_name'])));
	$branch_name=@mysqli_real_escape_string($dbc,strip_tags(trim($payments_details['branch_name'])));
	$account_number=@mysqli_real_escape_string($dbc,strip_tags(trim($payments_details['account_number'])));
	$account_name=@mysqli_real_escape_string($dbc,strip_tags(trim($payments_details['account_name'])));
	$swift_code=@mysqli_real_escape_string($dbc,strip_tags(trim($payments_details['swift_code'])));
}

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
		}elseif(empty($claimant_ID)){
			header("HTTP/1.1 422 Missing parameters");
			$response['status']=0;
			$response['message']="Claimant ID No Missing";
		}elseif(empty($claimant_location)){
			header("HTTP/1.1 422 Missing parameters");
			$response['status']=0;
			$response['message']="Claimant Location Missing";
		}elseif(empty($claimant_telephone)){
			header("HTTP/1.1 422 Missing parameters");
			$response['status']=0;
			$response['message']="Claimant Telephone Missing";
		}elseif(empty($date_and_time_of_incident_occurrence)){
			header("HTTP/1.1 422 Missing parameters");
			$response['status']=0;
			$response['message']="Claim Date and time Missing";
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
					$selects_Case="SELECT idclaims FROM claims WHERE id_no='$claimant_ID' AND (cellphone='$claimant_telephone' OR NOKContacts='$claimant_telephone') AND category='$type_of_claim' ORDER BY idclaims DESC";
					$queryss_Case=@mysqli_query($dbc,$selects_Case);
					$nums_counts=mysqli_num_rows($queryss_Case);
					
					//Claimant					
					if($nums_counts > 0){
					
						$selects_Case_update="INSERT INTO claims_history (claim_identity,verification_status,verification_comment,claimant_constituency,claimant_location_landmark,old_claim_id,Claimant,category,county,subcounty,exactlocation,cellphone,datereported,status,cvo,kws,police,claimscol,cropassessor,lossadjuster,investigator,paravet,
						doctor,Incomplete_,claim_exported,date_exported,policynumber,ward,source,ObNumber,Reporter_phone,Reporter_name,rportingas,seen,paid,mode_payment,NOKName,NOKContacts,
						escalation,externalID,AB_updated,id_no,unique_identifier,claimant_gps_location,gender,claimant_physical_address,claimant_occupation,species_responsible,
						date_and_time_of_incident_occurrence,Nok_id_number,nok_gender,nok_address,nok_occupation)
						SELECT claim_identity,verification_status,verification_comment,claimant_constituency,claimant_location_landmark,idclaims,Claimant,category,county,subcounty,exactlocation,cellphone,datereported,status,cvo,kws,police,claimscol,cropassessor,lossadjuster,investigator,paravet,
						doctor,Incomplete_,claim_exported,date_exported,policynumber,ward,source,ObNumber,Reporter_phone,Reporter_name,rportingas,seen,paid,mode_payment,NOKName,NOKContacts,
						escalation,externalID,AB_updated,id_no,unique_identifier,claimant_gps_location,gender,claimant_physical_address,claimant_occupation,species_responsible,
						date_and_time_of_incident_occurrence,Nok_id_number,nok_gender,nok_address,nok_occupation
						FROM claims WHERE id_no='$claimant_ID' AND cellphone='$claimant_telephone' AND category='$type_of_claim' ORDER BY idclaims DESC";
						$queryss_Case_update=@mysqli_query($dbc,$selects_Case_update);	

						$resultsQrd_update=mysqli_fetch_array($queryss_Case,MYSQLI_ASSOC);	
						$claim_ids=$resultsQrd_update['idclaims'];
						
						$UPDATE_claims="UPDATE claims SET claim_identity='$claim_identity',verification_status='$verification_status',verification_comment='$verification_comment',claimant_constituency='$claimant_constituency',
							claimant_location_landmark='$claimant_location_landmark', unique_identifier='$unique_identifier', exactlocation='$claimant_location', claimant_gps_location='$claimant_gps_location', gender='$claimant_gender', claimant_physical_address='$claimant_physical_address', 
							claimant_occupation='$claimant_occupation', postal_code='$claimant_postal_code', date_of_birth='$claimant_date_of_birth', date_and_time_of_incident_occurrence='$date_and_time_of_incident_occurrence', cvo='1' WHERE idclaims='$claim_ids' AND status !='closed'";
						$queryss_update_Case=@mysqli_query($dbc,$UPDATE_claims);
						
						if($queryss_update_Case){
							$lats_long=explode(',', $claimant_gps_location);
							
							$lat=$lats_long[0];
							$long=$lats_long[1];
						
							//foreach($claimant_copy_of_id_card_front_side as $item) {
							$file_name_d = @$claimant_copy_of_id_card_front_side['file_name'];
							$file_type = @$claimant_copy_of_id_card_front_side['file_type'];
							$file_url = @$claimant_copy_of_id_card_front_side['file_url'];
							
							$types_ex=explode(".",$file_name_d);
							$types=@$types_ex[1];
							
							$file1Names=basename($file_url); 										
							@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'claimant_copy_of_id_card_front_side.'.$types;										
							$file_name = 'Witness_Uploads/'.$randomNumber1;
							
							if(!empty($file_name_d)){
								if (file_put_contents($file_name, file_get_contents($file_url))){
									chmod($file_name, 0755);
									$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
										VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Claimant','ID Front')");
									if($qry){}else{}
								}
							}
							
							$file_name_d = $claimant_copy_of_id_card_back_side['file_name'];
							$file_type = $claimant_copy_of_id_card_back_side['file_type'];
							$file_url = $claimant_copy_of_id_card_back_side['file_url'];
							
							$types_ex=explode(".",$file_name_d);
							$types=@$types_ex[1];
							
							$file1Names=basename($file_url); 										
							@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'claimant_copy_of_id_card_back_side.'.$types;										
							$file_name = 'Witness_Uploads/'.$randomNumber1;
							if(!empty($file_name_d)){
								if (file_put_contents($file_name, file_get_contents($file_url))){
									chmod($file_name, 0755);
									$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
										VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Claimant','ID Back')");
									if($qry){}else{}
								}
							}
							
							$upsLoc="INSERT INTO location(addedBy, latitude, longitude, dateadded, Claimant_phone, Reporter_phone) 
								VALUES('$claim_ids','$lat','$long','$TimeAffected','$claimant_telephone','$claimant_telephone')";
							$result_loc = mysqli_query($dbc,$upsLoc);
							
							$selectsCase="SELECT phonenumber,idusers FROM users WHERE phonenumber='$claimant_telephone' AND id_no='$claimant_ID'";
							$queryssCase=@mysqli_query($dbc,$selectsCase);
							$resultsQrd_users=mysqli_fetch_array($queryssCase,MYSQLI_ASSOC);	
							$claimant=$claim_ids;
							
							$UPDATE_users="UPDATE users SET occupation='$claimant_occupation', sublocation='$claimant_location' WHERE idusers='$claimant'";
							$queryss_update_users=@mysqli_query($dbc,$UPDATE_users);
							
							$upsClaims="INSERT INTO service_providers(Claim_ID, comments, added_by, date_added, type) 
								VALUES('$claim_ids','As reported','$source_username','$TimeAffected','CVO')";
							$result_rst = mysqli_query($dbc,$upsClaims);	
							
							if(!empty($name) AND !empty($id_number)){	
								$upsClaims="INSERT INTO next_of_keen(relationship_with_claimant,Phone_number, name, relationship, id_no, dateadded, added_by, principal_member,nok_occupation,nok_address,nok_gender) 
									VALUES('$relationship_with_claimant','$phone_number','$name','','$id_number','$TimeAffected','$source_username','$claimant','$occupation','$address','$gender')";
								$result_rst = mysqli_query($dbc,$upsClaims);								
							}
							
							$file_name_d = @$copy_of_id_card_front_side['file_name'];
							$file_type = @$copy_of_id_card_front_side['file_type'];
							$file_url = @$copy_of_id_card_front_side['file_url'];
							
							$types_ex=explode(".",$file_name_d);
							$types=@$types_ex[1];
							
							$file1Names=basename($file_url); 										
							@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'copy_of_id_card_front_side.'.$types;										
							$file_name = 'Witness_Uploads/'.$randomNumber1;
							
							if(!empty($file_name_d)){
								if (file_put_contents($file_name, file_get_contents($file_url))){
									chmod($file_name, 0755);
									$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
										VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Next of Kin','ID Back')");
									if($qry){}else{}
								}
							}
							
							$file_name_d = @$copy_of_id_card_back_side['file_name'];
							$file_type = @$copy_of_id_card_back_side['file_type'];
							$file_url = @$copy_of_id_card_back_side['file_url'];
							
							$types_ex=explode(".",$file_name_d);
							$types=@$types_ex[1];
							
							$file1Names=basename($file_url); 										
							@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'copy_of_id_card_back_side.'.$types;										
							$file_name = 'Witness_Uploads/'.$randomNumber1;
							
							if(!empty($file_name_d)){	
								if (file_put_contents($file_name, file_get_contents($file_url))){
									chmod($file_name, 0755);
									$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
										VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Next of Kin','ID Back')");
									if($qry){}else{}
								}					  
							}
							
							if(!empty($kws_name) AND !empty($kws_phone_number)){
								$upsClaims="INSERT INTO kws_report(kws_station, kws_force_number, Locations, causes, Wildlife_Causing_others, Date_of_loss, GPS_Coordiantes,policy_type, claimant, phone_no, name, id_no, gender, address, occupation, Date_reported, ReportedBy, source) 
									VALUES('$kws_station', '$kws_force_number','$claimant_location','$type_of_claim : $species_responsible','$species_responsible','$date_and_time_of_incident_occurrence','$claimant_gps_location','$type_of_claim','$claim_ids', '$kws_phone_number','$kws_name','$kws_id_number','$kws_gender','$kws_address','$kws_occupation','$TimeAffected','$source_username','$source_username')";
								$result_rst = mysqli_query($dbc,$upsClaims);
								
								if($result_rst){
									$UPDATE_claims="UPDATE claims SET kws='1', lossadjuster='1' WHERE idclaims='$claim_ids'";
									$queryss_update_Case=@mysqli_query($dbc,$UPDATE_claims);
								}
							}
							
							if(!empty($nps_name) AND !empty($nps_phone_number)){								
								$upsClaims="INSERT INTO service_providers(force_number,station,Claim_ID, phone_no, name, id_no, gender, address, occupation, date_added, added_by, source, type) 
									VALUES('$nps_force_number', '$nps_station','$claim_ids', '$nps_phone_number','$nps_name','$nps_id_number','$nps_gender','$nps_address','$nps_occupation','$TimeAffected','$source_username','$source_username','Police Post')";
								$result_rst = mysqli_query($dbc,$upsClaims);	
								
								if($result_rst){
									$UPDATE_claims="UPDATE claims SET police='1' WHERE idclaims='$claim_ids'";
									$queryss_update_Case=@mysqli_query($dbc,$UPDATE_claims);
								}
							}
							
							if(!empty($medical_name) AND !empty($medical_id_number)){								
								$upsClaims="INSERT INTO service_providers(force_number,station, Claim_ID, phone_no, name, id_no, gender, address, occupation, date_added, added_by, source, type) 
									VALUES('$medical_force_number','$medical_station','$claim_ids', '$medical_phone_number','$medical_name','$medical_id_number','$medical_gender','$medical_address','$medical_occupation','$TimeAffected','$source_username','$source_username','Doctor')";
								$result_rst = mysqli_query($dbc,$upsClaims);	
								
								if($result_rst){
									$UPDATE_claims="UPDATE claims SET doctor='1' WHERE idclaims='$claim_ids'";
									$queryss_update_Case=@mysqli_query($dbc,$UPDATE_claims);
								}else{
									echo mysqli_error($dbc);
								}
							}
							
							if(!empty($bank_name) AND !empty($account_number)){								
								$upsClaims="INSERT INTO bank_details(bank_name,account_no, claimant, date_added, branch,account_name,swift_code) 
									VALUES('$bank_name','$account_number','$claim_ids', '$TimeAffected','$branch_name','$account_name','$swift_code')";
								$result_rst = mysqli_query($dbc,$upsClaims);	
								
								if($result_rst){
									$UPDATE_claims="UPDATE claims SET bank_details='1' WHERE idclaims='$claim_ids'";
									$queryss_update_Case=@mysqli_query($dbc,$UPDATE_claims);
								}else{
									echo mysqli_error($dbc);
								}
							}
							
							if(!empty($crop_location_of_incidence)){								
								$lats_long=explode(',', $crop_incident_area_gps_coordinates);
							
								$lat=$lats_long[0];
								$long=$lats_long[1];
							
								$upsClaims="INSERT INTO damages(agronomist_report, owner_name,owner_id_number,owner_phone_number,added_by,date_added,Claim_ID,type,claim_type,
									livestock_area_description,livestock_incident_gps_location,gps_location_latitude, gps_location_longitude,livestock_date_time_of_occurrence,livestock_chronological_events,
									description_of_damage,caltivation_practices,estimated_quantity_per_acre,percentage_of_loss,estimated_value_per_acre,
									livestock_species_responsible,mitigation_efforts) 
									VALUES('$agronomist_report','$claimant_name','$claimant_ID','$claimant_telephone','$source_username','$TimeAffected','$claim_ids','Crop Assessor','$type_of_claim',
									'$crop_location_of_incidence','$crop_incident_area_gps_coordinates','$lat','$long','$crop_date_time_of_occurrence','$crop_incident_chronology',
									'$crop_damaged_crops','$crop_approximate_acreage_farmed','$crop_approximate_acreage_damaged','$crop_crop_growth_stage','$crop_damaged_crop_estimate_value',
									'$crop_wild_animal_responsible','$crop_mitigation_measures_description')";
								$result_rst = mysqli_query($dbc,$upsClaims);
																
								if($result_rst){
									$UPDATE_claims="UPDATE claims SET cropassessor='1' WHERE idclaims='$claim_ids'";
									$queryss_update_Case=@mysqli_query($dbc,$UPDATE_claims);
									
									$upsClaims="INSERT INTO service_providers(Claim_ID, date_added, added_by, source, type) 
										VALUES('$claim_ids','$TimeAffected','$source_username','$source_username','Crop Assessor')";
									$result_rst = mysqli_query($dbc,$upsClaims);
									
									foreach($crop_mitigation_measures_photos as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
																				
										$types_ex=explode(".",$file_name);
										$types=$types_ex[1];
										
										$file1Names=basename($file_url); 										
										@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'crop_mitigation_measures_photos.'.$types;										
										$file_name = 'Witness_Uploads/'.$randomNumber1; 
										
										if (file_put_contents($file_name, file_get_contents($file_url))){
											chmod($file_name, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Paravet', 'Crop mitigation measures')");
											if($qry){}else{}
										}					  
									}
									
									foreach($crop_damage_caused as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
																				
										$types_ex=explode(".",$file_name);
										$types=$types_ex[1];
										
										$file1Names=basename($file_url); 										
										@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'crop_damage_caused.'.$types;										
										$file_name = 'Witness_Uploads/'.$randomNumber1; 
										
										if (file_put_contents($file_name, file_get_contents($file_url))){
											chmod($file_name, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Paravet', 'Crop damage caused')");
											if($qry){}else{}
										}					  
									}
								}
							}

							if(!empty($location_of_incidence)){								
								$lats_long=explode(',', $incident_area_gps_coordinates);
							
								$lat=$lats_long[0];
								$long=$lats_long[1];
							
								$upsClaims="INSERT INTO damages(owner_name,owner_id_number,owner_phone_number,added_by,date_added,Claim_ID,type,claim_type,
									livestock_area_description,livestock_incident_gps_location,gps_location_latitude, gps_location_longitude,livestock_date_time_of_occurrence,livestock_chronological_events,
									description_of_damage,caltivation_practices,livestock_dead,livestock_injured,livestock_animal_age_sex_breed,estimated_value_per_acre,
									livestock_salvageable_items,mitigation_efforts) 
									VALUES('$claimant_name','$claimant_ID','$claimant_telephone','$source_username','$TimeAffected','$claim_ids','Paravet','$type_of_claim',
									'$location_of_incidence','$incident_area_gps_coordinates','$lat','$long','$date_time_of_occurrence','$incident_chronology',
									'$livestock_name','$number_of_livestock_affected','$number_of_livestock_dead','$number_of_livestock_injured','$gender_of_the_predated_animals','$estimated_value_of_loss',
									'$estimated_salvagable_value','$mitigation_measures_description')";
								$result_rst = mysqli_query($dbc,$upsClaims);
																
								if($result_rst){
									$UPDATE_claims="UPDATE claims SET paravet='1' WHERE idclaims='$claim_ids'";
									$queryss_update_Case=@mysqli_query($dbc,$UPDATE_claims);
									
									$upsClaims="INSERT INTO service_providers(Claim_ID, date_added, added_by, source, type) 
										VALUES('$claim_ids','$TimeAffected','$source_username','$source_username','Paravet')";
									$result_rst = mysqli_query($dbc,$upsClaims);
		
									foreach($veterinary_officer_report as $item) {
										$file_name = @$item['file_name'];
										$file_type = @$item['file_type'];
										$file_url = @$item['file_url'];
										
										if(!empty($file_url)){										
											$types_ex=explode(".",$file_name);
											$types=$types_ex[1];
											
											$file1Names=basename($file_url); 										
											@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'veterinary_officer_report.'.$types;										
											$file_name = 'Witness_Uploads/'.$randomNumber1; 
											
											if (file_put_contents($file_name, file_get_contents($file_url))){
												chmod($file_name, 0755);
												$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) 
													VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Paravet', 'Veterinary officer report')");
												if($qry){}else{}
											}
										}											
									}
									
									foreach($mitigation_measures_photos as $item) {
										$file_name = @$item['file_name'];
										$file_type = @$item['file_type'];
										$file_url = @$item['file_url'];
										
										if(!empty($file_url)){										
											$types_ex=explode(".",$file_name);
											$types=$types_ex[1];
											
											$file1Names=basename($file_url); 										
											@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'mitigation_measures_photos.'.$types;										
											$file_name = 'Witness_Uploads/'.$randomNumber1; 
											
											if (file_put_contents($file_name, file_get_contents($file_url))){
												chmod($file_name, 0755);
												$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) 
													VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Paravet', 'Mitigation measures photos')");
												if($qry){}else{}
											}	
										}											
									}
									
									foreach($livestock_damage_caused as $item) {
										$file_name = @$item['file_name'];
										$file_type = @$item['file_type'];
										$file_url = @$item['file_url'];
										
										if(!empty($file_url)){
										
											$types_ex=explode(".",$file_name);
											$types=$types_ex[1];
											
											$file1Names=basename($file_url); 										
											@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'damage_caused.'.$types;										
											$file_name = 'Witness_Uploads/'.$randomNumber1; 
											
											if (file_put_contents($file_name, file_get_contents($file_url))){
												chmod($file_name, 0755);
												$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) 
													VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Paravet', 'Crop damage caused')");
												if($qry){}else{}
											}	
										}											
									}
								}
							}
								
							if(!empty($property_location_of_incidence)){								
								$lats_long=explode(',', $property_incident_area_gps_coordinates);
							
								$lat=$lats_long[0];
								$long=$lats_long[1];
							
								$upsClaims="INSERT INTO damages(owner_name,owner_id_number,owner_phone_number,added_by,date_added,Claim_ID,type,claim_type,
									livestock_area_description,livestock_incident_gps_location,gps_location_latitude, gps_location_longitude,livestock_date_time_of_occurrence,livestock_chronological_events,
									description_of_damage,caltivation_practices,livestock_species_responsible,estimated_value_per_acre,
									mitigation_efforts) 
									VALUES('$claimant_name','$claimant_ID','$claimant_telephone','$source_username','$TimeAffected','$claim_ids','Investigator','$type_of_claim',
									'$property_location_of_incidence','$property_incident_area_gps_coordinates','$lat','$long','$property_date_time_of_occurrence','$property_incident_chronology',
									'$property_demaged_property_descriptions','$property_list_of_damaged_property','$property_wild_animal_responsible','$property_estimated_damaged_value',									
									'$property_mitigation_measures_description')";
								$result_rst = mysqli_query($dbc,$upsClaims);
																
								if($result_rst){
									$UPDATE_claims="UPDATE claims SET investigator='1' WHERE idclaims='$claim_ids'";
									$queryss_update_Case=@mysqli_query($dbc,$UPDATE_claims);
									
									$upsClaims="INSERT INTO service_providers(Claim_ID, date_added, added_by, source, type) 
										VALUES('$claim_ids','$TimeAffected','$source_username','$source_username','Investigator')";
									$result_rst = mysqli_query($dbc,$upsClaims);
		
									foreach($property_property_valuer_report as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
																				
										$types_ex=explode(".",$file_name);
										$types=$types_ex[1];
										
										$file1Names=basename($file_url); 										
										@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'property_property_valuer_report.'.$types;										
										$file_name = 'Witness_Uploads/'.$randomNumber1; 
										
										if (file_put_contents($file_name, file_get_contents($file_url))){
											chmod($file_name, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Paravet', 'Property valuer report')");
											if($qry){}else{}
										}					  
									}
									
									foreach($property_damage_caused as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
																				
										$types_ex=explode(".",$file_name);
										$types=$types_ex[1];
										
										$file1Names=basename($file_url); 										
										@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'property_damage_caused.'.$types;										
										$file_name = 'Witness_Uploads/'.$randomNumber1; 
										
										if (file_put_contents($file_name, file_get_contents($file_url))){
											chmod($file_name, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Paravet', 'Property damage caused')");
											if($qry){}else{}
										}					  
									}
								}
							}
							
							$sql="INSERT INTO audit (action,date_time, user, claim_id)
								VALUES('Submitting Field data for calim $claim_ids','$TimeAffected','$user_naa','$claim_ids')";
							$result = mysqli_query($dbc ,$sql);	
							
							header("HTTP/1.1 201 OK");
							$response['status']=1;
							$response['message']="Record Received";
							
						}else{
							header("HTTP/1.1 400 Bad Request");
							$response['status']=0;
							$response['message']="Claim Not Updated";	
						}
					}else{
						$selects_Case_cvo="SELECT idclaims FROM claims WHERE id_no='$claimant_ID' AND (cellphone='$claimant_telephone' OR NOKContacts='$claimant_telephone') AND category='$type_of_claim' AND cvo IS NOT NULL ORDER BY idclaims DESC";
						$queryss_Case_cvo=@mysqli_query($dbc,$selects_Case_cvo);
						$nums_counts_cvo=mysqli_num_rows($queryss_Case_cvo);
						
						//error_log("[INFO: " . date("Y-m-d H:i:s") . "] JSON DATA: " . $selects_Case. "\n", 3, LOG_FILE);
						
						if($nums_counts_cvo > 0){
							header("HTTP/1.1 400 Bad Request");
							$response['status']=0;
							$response['message']="Claim Already updated";
						}else{
							header("HTTP/1.1 400 Bad Request");
							$response['status']=0;
							$response['message']="Claim Does not exist in Claims Hub";
						}							
					}
				}
			}				
		}
	}
}

echo json_encode($response);
?>