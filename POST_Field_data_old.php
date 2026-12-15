<?php
header("X-XSS-Protection: 1; mode=block");
ob_start();
//error_reporting(0);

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
$claimant_tel=strlen(mysqli_real_escape_string($dbc,strip_tags(trim($input['claimant_telephone']))));
$claimant_tel_no=mysqli_real_escape_string($dbc,strip_tags(trim($input['claimant_telephone'])));
$claimant_gender=@mysqli_real_escape_string($dbc,strip_tags(trim($input['claimant_gender'])));
$claimant_physical_address=@mysqli_real_escape_string($dbc,strip_tags(trim($input['claimant_physical_address'])));
$claimant_occupation=@mysqli_real_escape_string($dbc,strip_tags(trim($input['claimant_occupation'])));
$species_responsible=@mysqli_real_escape_string($dbc,strip_tags(trim($input['species_responsible'])));
$source_of_data=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['source_of_data']))));
$claimant_date_of_birth=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['claimant_date_of_birth']))));
$claimant_postal_code=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['claimant_postal_code']))));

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

//echo $claimant_tel;
//echo $claimant_telephone;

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
$claimant_constituency=@mysqli_real_escape_string($dbc,strip_tags(trim($input['constituency'])));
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
$kws_ob_number=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($kws_officer_details['ob_number']))));
$kws_force_number=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($kws_officer_details['force_number']))));
$kws_reports=@$kws_officer_details['report'];

//$nps_name=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($nps_officer_details['name']))));

//NPS Officer
$nps_name=@@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['nps_officer_details']))));
//$nps_name=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($nps_officer_details['name']))));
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
$medical_name=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['medical_officer_details']))));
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

//Livestock Details
$livestock_predation_details=@$input['livestock_predation_details'];
$owner_name=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['livestock_predation_details']))));
$owner_id_number=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['owner_id_number']))));
$owner_phone_number=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['owner_phone_number']))));
$veterinary_report=@$livestock_predation_details['veterinary_report'];
$photos_of_dead_animal=@$livestock_predation_details['photos_of_dead_animal'];

//New Livestock Details
$livestock_incident_gps_location=@$livestock_predation_details['incident_gps_location'];

$livestock_incident_gps_location_accuracy=@$livestock_incident_gps_location['accuracy']; 
$livestock_incident_gps_location_altitude=@$livestock_incident_gps_location['altitude']; 
$livestock_incident_gps_location_latitude=@$livestock_incident_gps_location['latitude']; 
$livestock_incident_gps_location_longitude=@$livestock_incident_gps_location['longitude']; 

$livestock_species_responsible=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['species_responsible']))));
$livestock_date_time_of_occurrence=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['date_time_of_occurrence']))));
$livestock_area_description=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['area_description']))));
$livestock_livestock_species=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['livestock_species']))));
$livestock_number_of_livestock_involved=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['number_of_livestock_involved']))));
$livestock_animal_identification_details=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['animal_identification_details']))));
$livestock_animal_age_sex_breed=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['animal_age_sex_breed']))));
$livestock_occurance_description=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['occurance_description']))));
$livestock_predator_description=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['predator_description']))));
$livestock_estimated_monetary_value=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['estimated_monetary_value']))));
$livestock_injured_or_surviving_animal_description=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['injured_or_surviving_animal_description']))));
$livestock_salvageable_items=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['salvageable_items']))));
$livestock_weather_conditions=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['weather_conditions']))));
$livestock_animal_health_conditions=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['animal_health_conditions']))));
$livestock_security_measures_description=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['security_measures_description']))));
$livestock_security_measures_files=@$livestock_predation_details['security_measures_files'];
$livestock_chronological_events=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($livestock_predation_details['chronological_events']))));
$photos_signs_of_cause_of_loss=@$livestock_predation_details['signs_of_cause_of_loss'];
$photos_evidence_of_predator_presence=@$livestock_predation_details['evidence_of_predator_presence'];
$photos_animal_health_records=@$livestock_predation_details['animal_health_records'];
$photos_veterinary_reports=@$livestock_predation_details['veterinary_reports'];
$photos_police_or_kws_reports=@$livestock_predation_details['police_or_kws_reports'];
$photos_expert_or_specialist_reports=@$livestock_predation_details['expert_or_specialist_reports'];
$photos_dead_animal_photos=@$livestock_predation_details['dead_animal_photos'];
$photos_witness_statement=@$livestock_predation_details['witness_statement'];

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
$livestock_damage_caused=@$livestock_predation_details['damage_caused'];

//Crop Details
$crop_damage_details=@$input['crop_damage_details'];
$crop_damage_owner_name=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['owner_name']))));
$crop_damage_owner_id_number=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['owner_id_number']))));
$crop_damage_owner_phone_number=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['owner_phone_number']))));
$assessment_report=@$crop_damage_details['assessment_report'];
$ownership_evidence=@$crop_damage_details['ownership_evidence'];
$damage_caused=@$crop_damage_details['damage_caused'];
		
//crop_damage_details
$crop_damage_details=@$input['crop_damage_details'];
$crop_location_of_incidence=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['location_of_incidence']))));
$crop_incident_area_gps_coordinates=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['incident_area_gps_coordinates']))));
$crop_date_time_of_occurrence=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['date_time_of_occurrence']))));
$crop_incident_chronology=@$crop_damage_details['incident_chronology'];
$crop_damaged_crops=@$crop_damage_details['damaged_crops'];
$crop_approximate_acreage_farmed=@$crop_damage_details['approximate_acreage_farmed'];
$crop_approximate_acreage_damaged=@$crop_damage_details['approximate_acreage_damaged'];
$crop_crop_growth_stage=@$crop_damage_details['crop_growth_stage'][0];
//error_log("[INFO: " . date("Y-m-d H:i:s") . "] crop_crop_growth_stage".var_export($crop_crop_growth_stage, true)."\n", 3, LOG_FILE);

$crop_damaged_crop_estimate_value=@$crop_damage_details['damaged_crop_estimate_value'];
$crop_wild_animal_responsible=@$crop_damage_details['wild_animal_responsible'];
$crop_mitigation_measures_description=@$crop_damage_details['mitigation_measures_description'];
$crop_mitigation_measures_photos=@$crop_damage_details['mitigation_measures_photos'];
$crop_damage_caused=@$crop_damage_details['damage_caused'];
$agronomist_report=@$crop_damage_details['agronomist_report'];

//New Crop Details
$crop_damage_cvo_comments=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['cvo_comments']))));
$crop_damage_disease_or_pests=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['disease_or_pests']))));
$crop_damage_salvageable_items=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['salvageable_items']))));
$crop_damage_mitigation_efforts=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['mitigation_efforts']))));
$crop_damage_weather_conditions=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['weather_conditions']))));
$crop_damage_species_responsible=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['wild_animal_responsible']))));
$crop_damage_predator_description=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['predator_description']))));
$crop_damage_total_monitary_value=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['total_monitary_value']))));
$crop_damage_caltivation_practices=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['caltivation_practices']))));
$crop_farm_boundary=@$crop_damage_details['farm_boundary'];   
$crop_damage_witness_statement=@$crop_damage_details['witness_statement']; 
$crop_damage_assessment_reports=@$crop_damage_details['assessment_reports']; 
$crop_damage_evidence_of_wildlife=@$crop_damage_details['evidence_of_wildlife']; 
$crop_damage_incident_gps_location=@$crop_damage_details['incident_gps_location']; 
$crop_damage_incident_gps_location_accuracy=@$crop_damage_incident_gps_location['accuracy']; 
$crop_damage_incident_gps_location_altitude=@$crop_damage_incident_gps_location['altitude']; 
$crop_damage_incident_gps_location_latitude=@$crop_damage_incident_gps_location['latitude']; 
$crop_damage_incident_gps_location_longitude=@$crop_damage_incident_gps_location['longitude']; 
$crop_damage_police_or_kws_reports=@$crop_damage_details['police_or_kws_reports']; 
$crop_damage_agricultural_experts_reports=@$crop_damage_details['agricultural_experts_reports']; 
$crop_damage_agronomist_crop_expert_reports=@$crop_damage_details['agronomist_crop_expert_reports']; 
$crop_damage_date_time_of_occurrence=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['date_time_of_occurrence']))));
$crop_damage_percentage_of_crop_loss=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['percentage_of_crop_loss']))));
$crop_damage_estimated_value_per_acre=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['estimated_value_per_acre']))));
$crop_damage_estimated_quantity_per_acre=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['estimated_quantity_per_acre']))));
$crop_damage_was_caused_by_disease_or_pests=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($crop_damage_details['was_caused_by_disease_or_pests']))));


//Property Destruction Data
$property_destruction_details=@$input['property_destruction_details'];
$property_damage_owner_name=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['owner_name']))));
if(@empty($property_destruction_details['owner_id_number'])){
	$property_damage_owner_id_number=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['owner_id']))));
}else{
	$property_damage_owner_id_number=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['owner_id_number']))));
}
$property_damage_owner_phone_number=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['owner_phone_number']))));
$property_assessment_report=@$property_destruction_details['assessment_report'];
$property_ownership_evidence=@$property_destruction_details['ownership_evidence'];
$property_damage_caused=@$property_destruction_details['damage_caused'];


//New Property Destruction Data
$property_incident_gps_location=@$property_destruction_details['incident_gps_location'];

$property_incident_gps_location_accuracy=@$property_incident_gps_location['accuracy']; 
$property_incident_gps_location_altitude=@$property_incident_gps_location['altitude']; 
$property_incident_gps_location_latitude=@$property_incident_gps_location['latitude']; 
$property_incident_gps_location_longitude=@$property_incident_gps_location['longitude']; 

$property_species_responsible=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['species_responsible']))));
$property_date_time_of_occurrence=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['date_time_of_occurrence']))));
$property_description_of_property=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['description_of_property']))));
$property_description_of_damage=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['description_of_damage']))));
$property_estimated_value_age_condition=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['estimated_value_age_condition']))));
$property_estimated_cost_of_repair=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['estimated_cost_of_repair']))));
$property_predator_description=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['predator_description']))));
$property_weather_condition=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['weather_condition']))));
$property_security_measures_description=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['security_measures_description']))));
$property_chronological_events=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['chronological_events']))));
$property_mitigation_efforts=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($property_destruction_details['mitigation_efforts']))));
$property_items_damaged=@$property_destruction_details['items_damaged'];
$property_repaire_quotes=@$property_destruction_details['repaire_quotes'];
$property_evidence_of_wildlife_presence=@$property_destruction_details['evidence_of_wildlife_presence'];
$property_security_measures_files=@$property_destruction_details['security_measures_files'];
$property_maintainance_records=@$property_destruction_details['maintainance_records'];
$property_engineer_contractor_reports=@$property_destruction_details['engineer_contractor_reports'];
$property_ownership_evidence=@$property_destruction_details['ownership_evidence'];
$property_assessment_report=@$property_destruction_details['assessment_report'];
$property_police_or_kws_reports=@$property_destruction_details['police_or_kws_reports'];
$property_witness_statement=@$property_destruction_details['witness_statement'];


//Payments Details
$payments_details=@$input['payments_details'];
$bank_name=@mysqli_real_escape_string($dbc,strip_tags(trim($payments_details['bank_name'])));
$branch_name=@mysqli_real_escape_string($dbc,strip_tags(trim($payments_details['branch_name'])));
$account_number=@mysqli_real_escape_string($dbc,strip_tags(trim($payments_details['account_number'])));
$account_name=@mysqli_real_escape_string($dbc,strip_tags(trim($payments_details['account_name'])));
$swift_code=@mysqli_real_escape_string($dbc,strip_tags(trim($payments_details['swift_code'])));

//Claims Updates
$amount=@mysqli_real_escape_string($dbc,strip_tags(trim($input['amount'])));
$amount_currency=@mysqli_real_escape_string($dbc,strip_tags(trim($input['amount_currency'])));
$reason=@mysqli_real_escape_string($dbc,strip_tags(trim($input['reason']))); // Field addedd
$verification_reports=@$input['verification_reports'];


if(empty($bank_name)){
	
	$payments_details=@$input['payments_details'][0];
	
	$bank_name=@mysqli_real_escape_string($dbc,strip_tags(trim($payments_details['bank_name'])));
	$branch_name=@mysqli_real_escape_string($dbc,strip_tags(trim($payments_details['branch_name'])));
	$account_number=@mysqli_real_escape_string($dbc,strip_tags(trim($payments_details['account_number'])));
	$account_name=@mysqli_real_escape_string($dbc,strip_tags(trim($payments_details['account_name'])));
	$swift_code=@mysqli_real_escape_string($dbc,strip_tags(trim($payments_details['swift_code'])));
}

//error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Received witness_statement ".var_export($witness_statement, true)."\n", 3, LOG_FILE);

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
					$selects_Case="SELECT idclaims,Claimant,category,county,subcounty,exactlocation FROM claims WHERE id_no='$claimant_ID' AND (cellphone='$claimant_telephone' OR NOKContacts='$claimant_telephone' OR NOKContacts='$claimant_tel_no') AND category='$type_of_claim' ORDER BY idclaims DESC";
					$queryss_Case=@mysqli_query($dbc,$selects_Case);
					$nums_counts=mysqli_num_rows($queryss_Case);
					
					//echo $selects_Case;
					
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
									
					
					/*
					$selects_Case="SELECT idclaims FROM claims WHERE id_no='$claimant_ID' AND cellphone='$claimant_telephone' AND category='$type_of_claim' AND cvo IS NULL ORDER BY idclaims DESC";
					$queryss_Case=@mysqli_query($dbc,$selects_Case);
					$nums_counts=mysqli_num_rows($queryss_Case);
					
					if($nums_counts > 0){
					*/

						$resultsQrd_update=mysqli_fetch_array($queryss_Case,MYSQLI_ASSOC);	
						$claim_ids=$resultsQrd_update['idclaims'];
						$name=$resultsQrd_update['Claimant'];
						$category=$resultsQrd_update['category'];
						$county=$resultsQrd_update['county'];
						$subcounty=$resultsQrd_update['subcounty'];
						$exactlocation=$resultsQrd_update['exactlocation'];
										
						if(!empty($amount)){
							$upsClaims_amount="INSERT INTO claims_amount(Claim_ID, amount, added_by, date_added, type) 
								VALUES('$claim_ids','$amount','$source_username','$TimeAffected','$type_of_claim')";
							$result_rst_amount = mysqli_query($dbc,$upsClaims_amount);
														
							$UPDATE_Claim_Paid="UPDATE claims SET kws='1', police='1', cropassessor='1', lossadjuster='1', investigator='1', paravet='1', doctor='1' WHERE idclaims='$claim_ids'";
							$querys_Claim_Paid=@mysqli_query($dbc,$UPDATE_Claim_Paid);
						}
						
						$UPDATE_claims="UPDATE claims SET paid='$amount', claim_identity='$claim_identity',status='$verification_status',verification_comment='$verification_comment',claimant_constituency='$claimant_constituency',
							claimant_location_landmark='$claimant_location_landmark', unique_identifier='$unique_identifier', exactlocation='$claimant_location', claimant_gps_location='$claimant_gps_location', gender='$claimant_gender', claimant_physical_address='$claimant_physical_address', 
							claimant_occupation='$claimant_occupation', species_responsible='$species_responsible', date_and_time_of_incident_occurrence='$date_and_time_of_incident_occurrence', cvo='1' WHERE idclaims='$claim_ids'";
						$queryss_update_Case=@mysqli_query($dbc,$UPDATE_claims);
					
						if($queryss_update_Case){
							
							$lats_long=explode(',', $claimant_gps_location);
							
							$lat=@$lats_long[0];
							$long=@$lats_long[1];
						
							//foreach($claimant_copy_of_id_card_front_side as $item) {
							$file_name_d = @$claimant_copy_of_id_card_front_side['file_name'];
							$file_type = @$claimant_copy_of_id_card_front_side['file_type'];
							$file_url = @$claimant_copy_of_id_card_front_side['file_url'];
							
							$types_ex=explode(".",$file_name_d);
							$types=@$types_ex[1];
							
							if(empty($types)){
								@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'claimant_copy_of_id_card_front_side';	
							}else{
								@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'claimant_copy_of_id_card_front_side.'.$types;	
							}
							
							$file1Names=basename($file_url); 										
							//@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'claimant_copy_of_id_card_front_side.'.$types;										
							$file_name = 'Witness_Uploads/'.$randomNumber1;
							
							if(!empty($file_name_d)){
								if (file_put_contents($file_name, file_get_contents($file_url))){
									chmod($file_name, 0755);
									$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
										VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Claimant','ID Front')");
									if($qry){}else{}
								}
							}							
							//}
													
							
							foreach($verification_reports as $item) {
								$file_name = $item['file_name'];
								$file_type = $item['file_type'];
								$file_url = $item['file_url'];

								if(!empty($file_url)){
								
									$types_ex=explode(".",$file_name);
									$types=@$types_ex[1];
									
									$file1Names=basename($file_url); 										
									@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'verification_reports.'.$types;										
									$file_name = 'Witness_Uploads/'.$randomNumber1; 
									
									if (file_put_contents($file_name, file_get_contents($file_url))){
										chmod($file_name, 0755);
										$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) 
											VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Claims', 'verification_reports')");
										if($qry){}else{}
									}
								}								
							}
							
							//foreach($claimant_copy_of_id_card_back_side as $item) {
							$file_name_d = $claimant_copy_of_id_card_back_side['file_name'];
							$file_type = $claimant_copy_of_id_card_back_side['file_type'];
							$file_url = $claimant_copy_of_id_card_back_side['file_url'];
							
							$types_ex=explode(".",$file_name_d);
							$types=@$types_ex[1];
							
							if(empty($types)){
								@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'claimant_copy_of_id_card_back_side';	
							}else{
								@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'claimant_copy_of_id_card_back_side.'.$types;	
							}
							
							$file1Names=basename($file_url); 										
							//@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'claimant_copy_of_id_card_back_side.'.$types;										
							$file_name = 'Witness_Uploads/'.$randomNumber1;
							if(!empty($file_name_d)){
								if (file_put_contents($file_name, file_get_contents($file_url))){
									chmod($file_name, 0755);
									$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
										VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Claimant','ID Back')");
									if($qry){}else{}
								}
							}							
							//}
							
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
							
							//Next of kin ID
							//foreach($copy_of_id_card_front_side as $item) {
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
							//}
							//foreach($copy_of_id_card_back_side as $item) {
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
							//}
							
							
							if(!empty($kws_name) AND !empty($kws_phone_number)){
								$upsClaims="INSERT INTO kws_report(kws_ob_number, kws_station, kws_force_number, Locations, causes, Wildlife_Causing_others, Date_of_loss, GPS_Coordiantes,policy_type, claimant, phone_no, name, id_no, gender, address, occupation, Date_reported, ReportedBy, source) 
									VALUES('$kws_ob_number','$kws_station', '$kws_force_number','$claimant_location','$type_of_claim : $species_responsible','$species_responsible','$date_and_time_of_incident_occurrence','$claimant_gps_location','$type_of_claim','$claim_ids', '$kws_phone_number','$kws_name','$kws_id_number','$kws_gender','$kws_address','$kws_occupation','$TimeAffected','$source_username','$source_username')";
								$result_rst = mysqli_query($dbc,$upsClaims);
								
								if($result_rst){
									$UPDATE_claims="UPDATE claims SET kws='1', lossadjuster='1' WHERE idclaims='$claim_ids'";
									$queryss_update_Case=@mysqli_query($dbc,$UPDATE_claims);
								}
								
								foreach($kws_reports as $item) {
									$file_name = $item['file_name'];
									$file_type = $item['file_type'];
									$file_url = $item['file_url'];
																			
									$types_ex=explode(".",$file_name);
									$types=$types_ex[1];
									
									$file1Names=basename($file_url); 										
									@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'kws_reports.'.$types;										
									$file_name = 'Witness_Uploads/'.$randomNumber1; 
									
									if (file_put_contents($file_name, file_get_contents($file_url))){
										chmod($file_name, 0755);
										$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) 
											VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','KWS', 'KWS Reports')");
										if($qry){}else{}
									}					  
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
									
									$file_name_d = @$veterinary_report['file_name'];
									$file_type = @$veterinary_report['file_type'];
									$file_url = @$veterinary_report['file_url'];
									
									$types_ex=explode(".",$file_name_d);
									$types=@$types_ex[1];
									
									$file1Names=basename($file_url); 										
									@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'veterinary_report.'.$types;										
									$file_name = 'Witness_Uploads/'.$randomNumber1;
									
									if(!empty($file_name_d)){	
										if (file_put_contents($file_name, file_get_contents($file_url))){
											chmod($file_name, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Paravet', 'Veterinary Report')");
											if($qry){}else{}
										}					  
									}
																		
									foreach($livestock_security_measures_files as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
																				
										$types_ex=explode(".",$file_name);
										$types=$types_ex[1];
										
										$file1Names=basename($file_url); 										
										@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'livestock_security_measures_files.'.$types;										
										$file_name = 'Witness_Uploads/'.$randomNumber1; 
										
										if (file_put_contents($file_name, file_get_contents($file_url))){
											chmod($file_name, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Paravet', 'Security Measures Files')");
											if($qry){}else{}
										}					  
									}
									
									foreach($photos_signs_of_cause_of_loss as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
																				
										$types_ex=explode(".",$file_name);
										$types=$types_ex[1];
										
										$file1Names=basename($file_url); 										
										@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'photos_signs_of_cause_of_loss.'.$types;										
										$file_name = 'Witness_Uploads/'.$randomNumber1; 
										
										if (file_put_contents($file_name, file_get_contents($file_url))){
											chmod($file_name, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Paravet', 'Signs of cause of loss Photos ')");
											if($qry){}else{}
										}					  
									}
									
									foreach($photos_evidence_of_predator_presence as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
																				
										$types_ex=explode(".",$file_name);
										$types=$types_ex[1];
										
										$file1Names=basename($file_url); 										
										@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'photos_evidence_of_predator_presence.'.$types;										
										$file_name = 'Witness_Uploads/'.$randomNumber1; 
										
										if (file_put_contents($file_name, file_get_contents($file_url))){
											chmod($file_name, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Paravet', 'Evidence of predator presence Photos ')");
											if($qry){}else{}
										}					  
									}
									
									foreach($photos_animal_health_records as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
																				
										$types_ex=explode(".",$file_name);
										$types=$types_ex[1];
										
										$file1Names=basename($file_url); 										
										@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'photos_animal_health_records.'.$types;										
										$file_name = 'Witness_Uploads/'.$randomNumber1; 
										
										if (file_put_contents($file_name, file_get_contents($file_url))){
											chmod($file_name, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Paravet', 'Animal health records Photos ')");
											if($qry){}else{}
										}					  
									}
									
									foreach($photos_veterinary_reports as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
																				
										$types_ex=explode(".",$file_name);
										$types=$types_ex[1];
										
										$file1Names=basename($file_url); 										
										@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'photos_veterinary_reports.'.$types;										
										$file_name = 'Witness_Uploads/'.$randomNumber1; 
										
										if (file_put_contents($file_name, file_get_contents($file_url))){
											chmod($file_name, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Paravet', 'Veterinary reports Photos ')");
											if($qry){}else{}
										}					  
									}
									
									foreach($photos_police_or_kws_reports as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
																				
										$types_ex=explode(".",$file_name);
										$types=$types_ex[1];
										
										$file1Names=basename($file_url); 										
										@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'photos_police_or_kws_reports.'.$types;										
										$file_name = 'Witness_Uploads/'.$randomNumber1; 
										
										if (file_put_contents($file_name, file_get_contents($file_url))){
											chmod($file_name, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Paravet', 'Police or kws reports Photos ')");
											if($qry){}else{}
										}					  
									}
									
									foreach($photos_expert_or_specialist_reports as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
																				
										$types_ex=explode(".",$file_name);
										$types=$types_ex[1];
										
										$file1Names=basename($file_url); 										
										@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'photos_expert_or_specialist_reports.'.$types;										
										$file_name = 'Witness_Uploads/'.$randomNumber1; 
										
										if (file_put_contents($file_name, file_get_contents($file_url))){
											chmod($file_name, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Paravet', 'Expert or specialist reports Photos ')");
											if($qry){}else{}
										}					  
									}
									
									foreach($photos_dead_animal_photos as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
																				
										$types_ex=explode(".",$file_name);
										$types=$types_ex[1];
										
										$file1Names=basename($file_url); 										
										@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'photos_dead_animal_photos.'.$types;										
										$file_name = 'Witness_Uploads/'.$randomNumber1; 
										
										if (file_put_contents($file_name, file_get_contents($file_url))){
											chmod($file_name, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Paravet', 'Dead animal Photos ')");
											if($qry){}else{}
										}					  
									}
									
									foreach($photos_witness_statement as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
																				
										$types_ex=explode(".",$file_name);
										$types=$types_ex[1];
										
										$file1Names=basename($file_url); 										
										@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'photos_witness_statement.'.$types;										
										$file_name = 'Witness_Uploads/'.$randomNumber1; 
										
										if (file_put_contents($file_name, file_get_contents($file_url))){
											chmod($file_name, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Paravet', 'Witness statement Photos ')");
											if($qry){}else{}
										}					  
									}
																	
									
									//foreach($photos_of_dead_animal as $item) {
									$file_name_d = @$photos_of_dead_animal['file_name'];
									$file_type = @$photos_of_dead_animal['file_type'];
									$file_url = @$photos_of_dead_animal['file_url'];
									
									$types_ex=explode(".",$file_name_d);
									$types=@$types_ex[1];
									
									$file1Names=basename($file_url); 										
									@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'photos_of_dead_animal.'.$types;										
									$file_name = 'Witness_Uploads/'.$randomNumber1;
									
									if(!empty($file_name_d)){									
										if (file_put_contents($file_name, file_get_contents($file_url))){
											chmod($file_name, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Paravet','Dead Animals')");
											if($qry){}else{}
										}					  
									}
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
									
									/*
									foreach($crop_farm_boundary as $item) {
										$latitude = $item['latitude'];
										$longitude = $item['longitude'];
										
										$qry_boundaries="INSERT INTO farmboundaries(date_added,added_by,claim_id,latitude,longitude) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$latitude','$longitude')";
										$result_rst_boundaries=mysqli_query($dbc, $qry_boundaries);															  
									}
									
									foreach($assessment_report as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
										
										$types_ex=explode(".",$file_name);
										$types=$types_ex[1];
										
										$file1Names=basename($file_url); 										
										@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'photos_of_dead_animal.'.$types;										
										$file_name = 'Witness_Uploads/'.$randomNumber1;
										
										if (file_put_contents($file_name, file_get_contents($file_url))){
											chmod($file_name, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Crop Assessor','Assessment Report')");
											if($qry){}else{}
										}					  
									}
									
									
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
									*/
									foreach($crop_damage_caused as $item) {
										$file_name = @$item['file_name'];
										$file_type = @$item['file_type'];
										$file_url = @$item['file_url'];
										
										if(!empty($file_url)){
											$types_ex=explode(".",$file_name);
											$types=@$types_ex[1];
											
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
									
									/*
									foreach($crop_damage_witness_statement as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
										
										if(!empty($file_url)){
											$types_ex=explode(".",$file_name);
											$types=$types_ex[1];
											
											$file1Names=basename($file_url); 										
											@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'crop_damage_witness_statement.'.$types;										
											$file_name = 'Witness_Uploads/'.$randomNumber1;
											
											if (file_put_contents($file_name, file_get_contents($file_url))){
												chmod($file_name, 0755);
												$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
													VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Crop Assessor','Witness statement')");
												if($qry){}else{}
											}
										}											
									}
									
									
									foreach($crop_damage_agronomist_crop_expert_reports as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
										
										if(!empty($file_url)){
											$types_ex=explode(".",$file_name);
											$types=$types_ex[1];
											
											$file1Names=basename($file_url); 										
											@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'crop_damage_agronomist_crop_expert_reports.'.$types;										
											$file_name = 'Witness_Uploads/'.$randomNumber1;
											
											if (file_put_contents($file_name, file_get_contents($file_url))){
												chmod($file_name, 0755);
												$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
													VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Crop Assessor','Agronomist crop expert reports')");
												if($qry){}else{}
											}
										}										
									}
									
									foreach($crop_damage_agricultural_experts_reports as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
										
										if(!empty($file_url)){
										
											$types_ex=explode(".",$file_name);
											$types=$types_ex[1];
											
											$file1Names=basename($file_url); 										
											@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'crop_damage_agricultural_experts_reports.'.$types;										
											$file_name = 'Witness_Uploads/'.$randomNumber1;
											
											if (file_put_contents($file_name, file_get_contents($file_url))){
												chmod($file_name, 0755);
												$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
													VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Crop Assessor','Agricultural experts reports')");
												if($qry){}else{}
											}
										}										
									}
									
									foreach($crop_damage_police_or_kws_reports as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
										
										$types_ex=explode(".",$file_name);
										$types=$types_ex[1];
										
										$file1Names=basename($file_url); 										
										@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'crop_damage_police_or_kws_reports.'.$types;										
										$file_name = 'Witness_Uploads/'.$randomNumber1;
										
										if (file_put_contents($file_name, file_get_contents($file_url))){
											chmod($file_name, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Crop Assessor','Police or KWS reports')");
											if($qry){}else{}
										}					  
									}
									
									foreach($crop_damage_assessment_reports as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
										
										$types_ex=explode(".",$file_name);
										$types=$types_ex[1];
										
										$file1Names=basename($file_url); 										
										@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'crop_damage_assessment_reports.'.$types;										
										$file_name = 'Witness_Uploads/'.$randomNumber1;
										
										if (file_put_contents($file_name, file_get_contents($file_url))){
											chmod($file_name, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Crop Assessor','Crop Damage assesment Report')");
											if($qry){}else{}
										}					  
									}
									
									foreach($crop_damage_evidence_of_wildlife as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
										
										$types_ex=explode(".",$file_name);
										$types=$types_ex[1];
										
										$file1Names=basename($file_url); 										
										@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'crop_damage_evidence_of_wildlife.'.$types;										
										$file_name = 'Witness_Uploads/'.$randomNumber1;
										
										if (file_put_contents($file_name, file_get_contents($file_url))){
											chmod($file_name, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Crop Assessor','Crop damage evidence of wildlife')");
											if($qry){}else{}
										}					  
									}
									
									foreach($ownership_evidence as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
																		
										$types_ex=explode(".",$file_name);
										$types=$types_ex[1];
										
										$file1Names=basename($file_url); 										
										@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'ownership_evidence.'.$types;										
										$file_name = 'Witness_Uploads/'.$randomNumber1; 
										
										if (file_put_contents($file_name, file_get_contents($file_url))){
											chmod($file_name, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Crop Assessor','Ownership Evidence')");
											if($qry){}else{}
										}					  
									}
									*/
									if(!$damage_caused){
										foreach($damage_caused as $item) {
											$file_name = $item['file_name'];
											$file_type = $item['file_type'];
											$file_url = $item['file_url'];
											
											$types_ex=explode(".",$file_name);
											$types=$types_ex[1];
											
											$file1Names=basename($file_url); 										
											@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'damage_caused.'.$types;										
											$file_name = 'Witness_Uploads/'.$randomNumber1; 
											
											if (file_put_contents($file_name, file_get_contents($file_url))){
												chmod($file_name, 0755);
												$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
													VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Crop Assessor','Damage Caused')");
												if($qry){}else{}
											}					  
										}
									}
								}
							}
							
							if(!empty($property_damage_owner_name) AND !empty($property_damage_owner_id_number)){								
								$upsClaims="INSERT INTO damages(livestock_incident_gps_location, livestock_species_responsible,livestock_date_time_of_occurrence, description_of_property, description_of_damage, livestock_estimated_monetary_value,
										estimated_cost_of_repair, livestock_predator_description, livestock_weather_conditions, livestock_security_measures_files, livestock_chronological_events, mitigation_efforts, Claim_ID, owner_name, 
										owner_id_number, owner_phone_number, added_by, date_added, type, claim_type, gps_location_accuracy, gps_location_altitude,gps_location_latitude, gps_location_longitude) 
									VALUES('$property_incident_gps_location', '$property_species_responsible', '$property_date_time_of_occurrence', '$property_description_of_property', '$property_description_of_damage', '$property_estimated_value_age_condition',
										'$property_estimated_cost_of_repair', '$property_predator_description', '$property_weather_condition', '$property_security_measures_description', '$property_chronological_events', '$property_mitigation_efforts','$claim_ids', '$property_damage_owner_name',
										'$property_damage_owner_id_number','$property_damage_owner_phone_number','$source_username','$TimeAffected','Investigator', '$type_of_claim','$property_incident_gps_location_accuracy','$property_incident_gps_location_altitude','$property_incident_gps_location_latitude','$property_incident_gps_location_longitude')";
								$result_rst = mysqli_query($dbc,$upsClaims);	
								
								if($result_rst){
									$UPDATE_claims="UPDATE claims SET investigator='1' WHERE idclaims='$claim_ids'";
									$queryss_update_Case=@mysqli_query($dbc,$UPDATE_claims);
									
									$upsClaims="INSERT INTO service_providers(Claim_ID, date_added, added_by, source, type) 
										VALUES('$claim_ids','$TimeAffected','$source_username','$source_username','Investigator')";
									$result_rst = mysqli_query($dbc,$upsClaims);
									
									foreach($property_assessment_report as $item) {
										$file_name = $item['file_name'];
										$file_type = $item['file_type'];
										$file_url = $item['file_url'];
										
										$types_ex=explode(".",$file_name);
										$types=$types_ex[1];
										
										$file1Names=basename($file_url); 										
										@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'property_assessment_report.'.$types;										
										$file_name = 'Witness_Uploads/'.$randomNumber1; 
										
										if (file_put_contents($file_name, file_get_contents($file_url))){
											chmod($file_name, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
												VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Investigator','Property Assessment Report')");
											if($qry){}else{}
										}					  
									}
									
									if(!empty($property_items_damaged)){
										foreach($property_items_damaged as $item) {
											$file_name = $item['file_name'];
											$file_type = $item['file_type'];
											$file_url = $item['file_url'];
											
											$types_ex=explode(".",$file_name);
											$types=$types_ex[1];
											
											$file1Names=basename($file_url); 										
											@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'property_items_damaged.'.$types;										
											$file_name = 'Witness_Uploads/'.$randomNumber1; 
											
											if (file_put_contents($file_name, file_get_contents($file_url))){
												chmod($file_name, 0755);
												$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
													VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Investigator','Items Damaged')");
												if($qry){}else{}
											}					  
										}
									}
									if(!empty($property_repaire_quotes)){
										foreach($property_repaire_quotes as $item) {
											$file_name = $item['file_name'];
											$file_type = $item['file_type'];
											$file_url = $item['file_url'];
											
											$types_ex=explode(".",$file_name);
											$types=$types_ex[1];
											
											$file1Names=basename($file_url); 										
											@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'property_repaire_quotes.'.$types;										
											$file_name = 'Witness_Uploads/'.$randomNumber1; 
											
											if (file_put_contents($file_name, file_get_contents($file_url))){
												chmod($file_name, 0755);
												$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
													VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Investigator','Property repaire quotes')");
												if($qry){}else{}
											}					  
										}
									}
									if(!empty($property_evidence_of_wildlife_presence)){
										foreach($property_evidence_of_wildlife_presence as $item) {
											$file_name = $item['file_name'];
											$file_type = $item['file_type'];
											$file_url = $item['file_url'];
											
											$types_ex=explode(".",$file_name);
											$types=$types_ex[1];
											
											$file1Names=basename($file_url); 										
											@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'property_evidence_of_wildlife_presence.'.$types;										
											$file_name = 'Witness_Uploads/'.$randomNumber1; 
											
											if (file_put_contents($file_name, file_get_contents($file_url))){
												chmod($file_name, 0755);
												$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
													VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Investigator','Evidence of wildlife presence')");
												if($qry){}else{}
											}					  
										}
									}
									
									if(!empty($property_security_measures_files)){
										foreach($property_security_measures_files as $item) {
											$file_name = $item['file_name'];
											$file_type = $item['file_type'];
											$file_url = $item['file_url'];
											
											$types_ex=explode(".",$file_name);
											$types=$types_ex[1];
											
											$file1Names=basename($file_url); 										
											@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'property_security_measures_files.'.$types;										
											$file_name = 'Witness_Uploads/'.$randomNumber1; 
											
											if (file_put_contents($file_name, file_get_contents($file_url))){
												chmod($file_name, 0755);
												$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
													VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Investigator','Property security measures files')");
												if($qry){}else{}
											}					  
										}
									
									}
									
									if(!empty($property_ownership_evidence)){
										foreach($property_ownership_evidence as $item) {
											$file_name = @$item['file_name'];
											$file_type = @$item['file_type'];
											$file_url = @$item['file_url'];
											
											$types_ex=explode(".",$file_name);
											$types=@$types_ex[1];
											if(!empty($file_url)){
												$file1Names=basename($file_url); 										
												@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'property_ownership_evidence.'.$types;										
												$file_name = 'Witness_Uploads/'.$randomNumber1; 
												
												if (file_put_contents($file_name, file_get_contents($file_url))){
													chmod($file_name, 0755);
													$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
														VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Investigator','Ownership evidence')");
													if($qry){}else{}
												}
											}												
										}
									}
									
									if(!empty($property_assessment_report)){
										foreach($property_assessment_report as $item) {
											$file_name = @$item['file_name'];
											$file_type = @$item['file_type'];
											$file_url = @$item['file_url'];
											
											if(!empty($file_url)){
												$types_ex=explode(".",$file_name);
												$types=@$types_ex[1];
												
												$file1Names=basename($file_url); 										
												@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'property_assessment_report.'.$types;										
												$file_name = 'Witness_Uploads/'.$randomNumber1; 
												
												if (file_put_contents($file_name, file_get_contents($file_url))){
													chmod($file_name, 0755);
													$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
														VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Property assessment report')");
													if($qry){}else{}
												}	
											}												
										}
									}
									
									if(!empty($property_police_or_kws_reports)){
										foreach($property_police_or_kws_reports as $item) {
											$file_name = @$item['file_name'];
											$file_type = @$item['file_type'];
											$file_url = @$item['file_url'];
											
											if(!empty($file_url)){
												$types_ex=explode(".",$file_name);
												$types=@$types_ex[1];
												
												$file1Names=basename($file_url); 										
												@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'property_police_or_kws_reports.'.$types;										
												$file_name = 'Witness_Uploads/'.$randomNumber1; 
												
												if (file_put_contents($file_name, file_get_contents($file_url))){
													chmod($file_name, 0755);
													$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
														VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Police or KWS reports')");
													if($qry){}else{}
												}
											}												
										}
									}
									
									if(!empty($property_witness_statement)){
										foreach($property_witness_statement as $item) {
											$file_name = @$item['file_name'];
											$file_type = @$item['file_type'];
											$file_url = @$item['file_url'];
											
											if(!empty($file_url)){
												$types_ex=explode(".",$file_name);
												$types=@$types_ex[1];
												
												$file1Names=basename($file_url); 										
												@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'property_witness_statement.'.$types;										
												$file_name = 'Witness_Uploads/'.$randomNumber1; 
												
												if (file_put_contents($file_name, file_get_contents($file_url))){
													chmod($file_name, 0755);
													$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
														VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Witness Statement')");
													if($qry){}else{}
												}	
											}												
										}
									}
									
									if(!empty($property_engineer_contractor_reports)){
										foreach($property_engineer_contractor_reports as $item) {
											$file_name = @$item['file_name'];
											$file_type = @$item['file_type'];
											$file_url = @$item['file_url'];
											
											$types_ex=explode(".",$file_name);
											$types=@$types_ex[1];
											
											$file1Names=basename($file_url); 										
											@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'property_engineer_contractor_reports.'.$types;										
											$file_name = 'Witness_Uploads/'.$randomNumber1; 
											
											if (file_put_contents($file_name, file_get_contents($file_url))){
												chmod($file_name, 0755);
												$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
													VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Investigator','Engineer contractor reports')");
												if($qry){}else{}
											}					  
										}
									}
									
									if(!empty($property_maintainance_records)){
										foreach($property_maintainance_records as $item) {
											$file_name = @$item['file_name'];
											$file_type = @$item['file_type'];
											$file_url = @$item['file_url'];
											
											$types_ex=explode(".",$file_name);
											$types=@$types_ex[1];
											
											$file1Names=basename($file_url); 										
											@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'property_maintainance_records.'.$types;										
											$file_name = 'Witness_Uploads/'.$randomNumber1; 
											
											if (file_put_contents($file_name, file_get_contents($file_url))){
												chmod($file_name, 0755);
												$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
													VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Investigator','Property maintainance records')");
												if($qry){}else{}
											}					  
										}
									}
									
									if(!empty($property_ownership_evidence)){
										foreach($property_ownership_evidence as $item) {
											$file_name = @$item['file_name'];
											$file_type = @$item['file_type'];
											$file_url = @$item['file_url'];
											
											/*
											$file1Names=basename($file_url); 										
											@$randomNumber1=rand(10, 2000).'.'.$file1Names;										
											$file_name = 'Witness_Uploads/'.$randomNumber1; 
											*/
											
											if(!empty($file_url)){
											
												$types_ex=explode(".",$file_name);
												$types=@$types_ex[1];
												
												$file1Names=basename($file_url); 										
												@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'property_ownership_evidence.'.$types;										
												$file_name = 'Witness_Uploads/'.$randomNumber1; 
												
												if (file_put_contents($file_name, file_get_contents($file_url))){
													chmod($file_name, 0755);
													$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
														VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Investigator','Ownership Evidence')");
													if($qry){}else{}
												}
											}											
										}
									}
									
									if(!empty($property_damage_caused)){
										foreach($property_damage_caused as $item) {
											$file_name = @$item['file_name'];
											$file_type = @$item['file_type'];
											$file_url = @$item['file_url'];
											
											/*
											$file1Names=basename($file_url); 										
											@$randomNumber1=rand(10, 2000).'.'.$file1Names;										
											$file_name = 'Witness_Uploads/'.$randomNumber1; 
											*/
											if(!empty($file_url)){
												$types_ex=explode(".",$file_name);
												$types=@$types_ex[1];
												
												$file1Names=basename($file_url); 										
												@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'property_damage_caused.'.$types;										
												$file_name = 'Witness_Uploads/'.$randomNumber1; 
												
												if (file_put_contents($file_name, file_get_contents($file_url))){
													chmod($file_name, 0755);
													$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
														VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Investigator','Damage Caused')");
													if($qry){}else{}
												}	
											}												
										}
									}
								}
							}
							
							/*
							foreach($witness_statement as $item) {
								$file_name = @$item['file_name'];
								$file_type = @$item['file_type'];
								$file_url = @$item['file_url'];		
 								
								$types_ex=explode(".",$file_name);
								$types=$types_ex[1];
								
								$file1Names=basename($file_url); 										
								@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.'witness_statement.'.$types;										
								$file_name = 'Witness_Uploads/'.$randomNumber1; 
																
								if (file_put_contents($file_name, file_get_contents($file_url))){
									
									chmod($file_name, 0755);
									$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
										VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Witness Statement','Witness Reports')");
									if($qry){}else{}
								}					
							}*/		
					
							$msgtosend="A claim has been verified and submitted on claims hub. Kindly check to verify.<br><br><b>Claim Details</b><br>
							<table width=100% border=1>
								<tr>
									<td>Client Name</td>
									<td>".$name."</td>
								</tr>
								<tr>
									<td>Cell Phone</td>
									<td>".$claimant_telephone."</td>
								</tr>
								<tr>
									<td>County</td>
									<td>".$county."</td>
								</tr>
								<tr>
									<td>Sub County / Locality</td>
									<td>".$claimant_constituency." ".$subcounty." ".$exactlocation."</td>
								</tr>								
								<tr>
									<td>Claim Amount</td>
									<td>".$amount."</td>
								</tr>
								<tr>
									<td>Date of Incident</td>
									<td>".$date_and_time_of_incident_occurrence."</td>
								</tr>
								<tr>
									<td>Incident Type</td>
									<td>".$category."</td>
								</tr>
							</table>";
														
							$client=$name;
							$sendto=$name;
							
							$to="evan.wakae@minet.co.ke";
							$cc="nickson.lukalaga@minet.co.ke";
							$cc="";
							//$cc1="watson.muturi@minet.co.ke";
							$cc1="";
							
							$subject="CLAIM_".$claim_ids;
							
							include('sendemail.php');
						
							//header("HTTP/1.1 201 OK");
							header("HTTP/1.1 200 OK");
							$response['status'] = 1;
							$response['message'] = "Record Received";
							
							//echo json_encode($response);							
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
						error_log("[INFO: " . date("Y-m-d H:i:s") . "] Does not Exist ".var_export($selects_Case, true)."\n", 3, LOG_FILE);
						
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