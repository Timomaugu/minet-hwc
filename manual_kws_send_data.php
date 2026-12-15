<?php
include_once("ds/db_connect.php");
include_once("config/HwcIntegration.php");
@define("LOG_FILE", "logs/Manual_KWS_FORM_ussd.log");

error_reporting(0);

$ipAddress = $_SERVER['REMOTE_ADDR'];
date_default_timezone_set("Africa/Nairobi");
$TimeAffected=date('Y/m/d H:i:s');
$date = strtotime("-7 day");
$SevenDays=date('Y/m/d H:i:s',$date);
$TimeStr_to_time=strtotime($SevenDays);

//$Claimant="4210";

//$select_checks="SELECT * FROM claims, kws_form_report WHERE idclaims=claim_id AND sent_status ='Sent' AND  claims.county IN ('taita taveta', 'laikipia', 'baringo') AND category NOT IN('Death', 'Injury') AND datereported >='2025-05-20 00:00:00'";
$select_checks="SELECT * FROM claims, kws_form_report WHERE idclaims=claim_id  AND  claims.county IN ('taita taveta', 'laikipia', 'baringo') AND category NOT IN('Death', 'Injury') AND datereported >='2025-03-01 00:00:00'";
$querys_checks=@mysqli_query($dbc,$select_checks);
$nums_checs=@mysqli_num_rows($querys_checks);

while($rwClaiman_checks=@mysqli_fetch_array($querys_checks,MYSQLI_ASSOC)){
	$category=@$rwClaiman_checks['category'];
	$Claimant=@$rwClaiman_checks['idclaims'];
	$county=@strtolower($rwClaiman_checks['county']);
	
	$select_kws="SELECT * FROM kws_form_report WHERE claim_id='$Claimant' ";
	$querys_kws=@mysqli_query($dbc,$select_kws);
	$nums_kws=@mysqli_num_rows($querys_kws);

	if($nums_kws > 0){	
	
		$rwClaimantcvo=@mysqli_fetch_array($querys_kws,MYSQLI_ASSOC);
		$added_by=@$rwClaimantcvo['added_by'];

		$selectCVOname="SELECT * FROM users WHERE username='$added_by'";
		$querysCVoname=@mysqli_query($dbc,$selectCVOname);
		$rwClaimantcvonam=@mysqli_fetch_array($querysCVoname,MYSQLI_ASSOC);
		
		$select_file_claimant="SELECT * FROM file_upload WHERE Claim_id='$Claimant' AND case_d='KWS' AND type_of_file_uploaded='Claimant ID'";
		$querys_file_claimant=@mysqli_query($dbc,$select_file_claimant);
		$rwClaimant_id=@mysqli_fetch_array($querys_file_claimant,MYSQLI_ASSOC);
		
		$select_file="SELECT * FROM file_upload WHERE Claim_id='$Claimant' AND case_d='KWS' AND type_of_file_uploaded='Next of Kin to Claimant ID'";
		$querys_file=@mysqli_query($dbc,$select_file);
		$rwClaimant_next_of_kin=@mysqli_fetch_array($querys_file,MYSQLI_ASSOC);
				
		if(strtolower($category)=='death' OR strtolower($category)=='injury'){
			$response_token["taskIdentity"]= 'TAS'.$Claimant;
			$response_token["description"]= $category;
							
			$station=array(
				"station_name" => $rwClaimantcvo['station_name'],
				"ob_no" => $rwClaimantcvo['ob_no']		
			);	
			$response_token['station_details'] = $station;
			
			$claimant_details=array(				
				"deceased_name" => @mysqli_real_escape_string($dbc,$rwClaimantcvo['claimant_f_name']).' '.$rwClaimantcvo['claimant_middle'].' '.$rwClaimantcvo['claimant_surname'],
				"claimant_post_address" => @mysqli_real_escape_string($dbc,$rwClaimantcvo['claimant_post_address']),		
				"claimant_postal_code" => @mysqli_real_escape_string($dbc,$rwClaimantcvo['claimant_postal_code']),		
				"claimant_tel" => $rwClaimantcvo['tel_claimant'],		
				"claimant_gender" => $rwClaimantcvo['gender'],		
				"claimant_age" => $rwClaimantcvo['age'],		
				"claimant_next_of_kin" => $rwClaimantcvo['next_of_kin_data'],		
				"kin_id_no" => $rwClaimantcvo['id_no'],		
				"kin_address" => $rwClaimantcvo['address'],		
				"kin_tel" => $rwClaimantcvo['tel_phone'],		
				"kin_relationship" => $rwClaimantcvo['relationship_to'],
				"county" => "",	
				"subcounty" => "",	
				"ward" => "",	
				"village" => "",	
				"constituency" => "",	
				"land_ownership" => ""
			);	
			$response_token['claimant_details'] = $claimant_details;
			
			if(@$rwClaimant_id['file_name'] !=''){
				$link_file="https://collaborationkenya.minet.com/hwc/Witness_Uploads/";
			}else{
				$link_file="";
			}	
			$claimant_id_file=array(
				"file_name" => @$rwClaimant_id['file_name'],
				"file_type" => @$rwClaimant_id['file_type'],		
				"file_url" => $link_file.''.@$rwClaimant_id['file_name']	
			);	
			$response_token['claimant_id_file'] = $claimant_id_file;
			
			if(@$rwClaimant_next_of_kin['file_name'] !=''){
				$link_file="https://collaborationkenya.minet.com/hwc/Witness_Uploads/";
			}else{
				$link_file="";
			}				
			$next_of_kin_id_file=array(
				"file_name" => @$rwClaimant_next_of_kin['file_name'],
				"file_type" => @$rwClaimant_next_of_kin['file_type'],		
				"file_url" => $link_file.''.@$rwClaimant_next_of_kin['file_name']		
			);	
			$response_token['next_of_kin_id_file'] = $next_of_kin_id_file;
			
			$place_of_residence=array(
				"residence_address" => $rwClaimantcvo['residence_Address'],
				"residence_postal_code" => $rwClaimantcvo['residence_postal_code'],		
				"residence_ass_chief" => $rwClaimantcvo['ass_chief'],
				"residence_location" => $rwClaimantcvo['Location'],
				"residence_chief" => $rwClaimantcvo['Chief'],
				"residence_division" => $rwClaimantcvo['Division'],
				"residence_county" => $rwClaimantcvo['County'],
				"residence_constituency" => $rwClaimantcvo['Constituency']
			);	
			$response_token['place_of_residence'] = $place_of_residence;
			
			$particulars=array(
				"incidence_location" => $rwClaimantcvo['plac_of_occ_loc'],
				"incidence_gps" => $rwClaimantcvo['plac_of_occ_gps'],		
				"incidence_date" => $rwClaimantcvo['o_date'],
				"incidence_time" => $rwClaimantcvo['o_time'],
				"incidence_circumstances" => $rwClaimantcvo['circumstances'],
				"incidence_animal_responsible" => $rwClaimantcvo['animal_responsible']
			);	
			$response_token['particulars'] = $particulars;
			
			$crop_damage=array(
				"crop_name" => "",
				"animal_responsible" => "",
				"aproximate_acre" => "",
				"crop_status" => "",
				"meassures_taken" => "",
				"advice_to_farmer" => ""
			);	
			$response_token['crop_damage'] = $crop_damage;
			
			$livestock_predation=array(
				"livestock_type" => "",
				"animal_responsible" => "",
				"number_livestock" => "",
				"number_dead" => "",
				"number_injured" => "",
				"meassures_taken" => "",
				"advice_to_farmer" => ""
			);	
			$response_token['livestock_predation'] = $livestock_predation;
			
			$property_damage=array(
				"description_of_property_destroyed" => "",
				"animal_responsible" => "",
				"estimated_value" => "",
				"meassures_taken" => ""
			);	
			$response_token['property_damage'] = $property_damage;
			
			$kws_warden=array(
				"warden_comments" => $rwClaimantcvo['comments'],
				"warden_name" => $rwClaimantcvo['warden_name'],		
				"warden_designtation" => $rwClaimantcvo['Designtation'],
				"warden_date_time" => $rwClaimantcvo['date_added']
			);	
			$response_token['kws_warden'] = $kws_warden;
			
		}elseif(strtolower($category)=='crop damage' OR strtolower($category)=='livestock' OR strtolower($category)=='property damage'){
			$response_token["taskIdentity"]= 'TAS'.$Claimant;
			$response_token["description"]= $category;
				
			$station=array(
				"station_name" => @mysqli_real_escape_string($dbc,$rwClaimantcvo['station_name']),
				"ob_no" => @mysqli_real_escape_string($dbc,$rwClaimantcvo['ob_no'])
			);	
			$response_token['station_details'] = $station;
			
			$claimant_details=array(
				
				"deceased_name" => $rwClaimantcvo['claimant_f_name'].' '.$rwClaimantcvo['claimant_middle'].' '.$rwClaimantcvo['claimant_surname'],
				"claimant_post_address" => $rwClaimantcvo['claimant_post_address'],		
				"claimant_postal_code" => $rwClaimantcvo['claimant_postal_code'],		
				"claimant_tel" => $rwClaimantcvo['tel_claimant'],		
				"claimant_gender" => $rwClaimantcvo['gender'],		
				"claimant_age" => $rwClaimantcvo['age'],		
				"claimant_next_of_kin" => $rwClaimantcvo['next_of_kin_data'],		
				"kin_id_no" => $rwClaimantcvo['id_no'],		
				"kin_address" => $rwClaimantcvo['address'],		
				"kin_tel" => $rwClaimantcvo['tel_phone'],		
				"county" => $rwClaimantcvo['County'],	
				"subcounty" => $rwClaimantcvo['SubCounty'],	
				"ward" => $rwClaimantcvo['ward'],	
				"village" => $rwClaimantcvo['village'],	
				"constituency" => $rwClaimantcvo['Constituency'],	
				"land_ownership" => $rwClaimantcvo['land_ownership']	
			);	
			$response_token['claimant_details'] = $claimant_details;
			
			if($rwClaimant_id['file_name'] !=''){
				$link_file="https://collaborationkenya.minet.com/hwc/Witness_Uploads/";
			}else{
				$link_file="";
			}	
			$claimant_id_file=array(
				"file_name" => @$rwClaimant_id['file_name'],
				"file_type" => @$rwClaimant_id['file_type'],		
				"file_url" => $link_file.''.@$rwClaimant_id['file_name']	
			);	
			$response_token['claimant_id_file'] = $claimant_id_file;
			
			if(@$rwClaimant_next_of_kin['file_name'] !=''){
				$link_file="https://collaborationkenya.minet.com/hwc/Witness_Uploads/";
			}else{
				$link_file="";
			}				
			$next_of_kin_id_file=array(
				"file_name" => @$rwClaimant_next_of_kin['file_name'],
				"file_type" => @$rwClaimant_next_of_kin['file_type'],		
				"file_url" => $link_file.''.@$rwClaimant_next_of_kin['file_name']		
			);	
			$response_token['next_of_kin_id_file'] = $next_of_kin_id_file;
			
			$place_of_residence=array(
				"residence_address" => "",
				"residence_postal_code" => "",	
				"residence_ass_chief" => "",
				"residence_location" => "",
				"residence_chief" => "",
				"residence_division" => "",
				"residence_county" => "",
				"residence_constituency" => ""
			);	
			$response_token['place_of_residence'] = $place_of_residence;
			
			$particulars=array(
				"incidence_location" => "",
				"incidence_gps" => "",	
				"incidence_date" => "",
				"incidence_time" => "",
				"incidence_circumstances" => "",
				"incidence_animal_responsible" => ""
			);	
			$response_token['particulars'] = $particulars;
			
			if(strtolower($category)=='crop damage'){
				$crop_damage=array(
					"crop_name" => $rwClaimantcvo['crop_name'],
					"animal_responsible" => $rwClaimantcvo['animal_responsible'],
					"aproximate_acre" => $rwClaimantcvo['aproximate_acre'],
					"crop_status" => $rwClaimantcvo['crop_status'],
					"meassures_taken" => $rwClaimantcvo['meassures'],
					"advice_to_farmer" => $rwClaimantcvo['advice_to_farmer']
				);	
				$response_token['crop_damage'] = $crop_damage;
				
				$livestock_predation=array(
					"livestock_type" => "",
					"animal_responsible" => "",
					"number_livestock" => "",
					"number_dead" => "",
					"number_injured" => "",
					"meassures_taken" => "",
					"advice_to_farmer" => ""
				);	
				$response_token['livestock_predation'] = $livestock_predation;
				
				$property_damage=array(
					"description_of_property_destroyed" => "",
					"animal_responsible" => "",
					"estimated_value" => "",
					"meassures_taken" => ""
				);	
				$response_token['property_damage'] = $property_damage;
				
			}elseif(strtolower($category)=='livestock'){
				$crop_damage=array(
					"crop_name" => "",
					"animal_responsible" => "",
					"aproximate_acre" => "",
					"crop_status" => "",
					"meassures_taken" => "",
					"advice_to_farmer" => ""
				);	
				$response_token['crop_damage'] = $crop_damage;
			
				$livestock_predation=array(
					"livestock_type" => $rwClaimantcvo['livestock_type'],
					"animal_responsible" => $rwClaimantcvo['animal_responsible'],
					"number_livestock" => $rwClaimantcvo['number_livestock'],
					"number_dead" => $rwClaimantcvo['number_dead'],
					"number_injured" => $rwClaimantcvo['number_injured'],
					"meassures_taken" => $rwClaimantcvo['meassures'],
					"advice_to_farmer" => $rwClaimantcvo['advice_to_farmer']
				);	
				$response_token['livestock_predation'] = $livestock_predation;
				
				$property_damage=array(
					"description_of_property_destroyed" => "",
					"animal_responsible" => "",
					"estimated_value" => "",
					"meassures_taken" => ""
				);	
				$response_token['property_damage'] = $property_damage;
				
			}elseif(strtolower($category)=='property damage'){
				$crop_damage=array(
					"crop_name" => "",
					"animal_responsible" => "",
					"aproximate_acre" => "",
					"crop_status" => "",
					"meassures_taken" => "",
					"advice_to_farmer" => ""
				);	
				$response_token['crop_damage'] = $crop_damage;
				
				$livestock_predation=array(
					"livestock_type" => "",
					"animal_responsible" => "",
					"number_livestock" => "",
					"number_dead" => "",
					"number_injured" => "",
					"meassures_taken" => "",
					"advice_to_farmer" => ""
				);	
				$response_token['livestock_predation'] = $livestock_predation;
				
				$property_damage=array(
					"description_of_property_destroyed" => mysqli_real_escape_string($dbc, $rwClaimantcvo['description_of_property_destroyed']),
					"animal_responsible" => $rwClaimantcvo['animal_responsible'],
					"estimated_value" => mysqli_real_escape_string($dbc, $rwClaimantcvo['estimated_value']),
					"meassures_taken" => mysqli_real_escape_string($dbc, $rwClaimantcvo['meassures'])
				);	
				$response_token['property_damage'] = $property_damage;
			}
			
			$kws_warden=array(
				"warden_comments" => @mysqli_real_escape_string($dbc, $rwClaimantcvo['comments']),
				"warden_name" => $rwClaimantcvo['warden_name'],		
				"warden_designtation" => $rwClaimantcvo['Designtation'],
				"warden_date_time" => $rwClaimantcvo['date_added']
			);	
			$response_token['kws_warden'] = $kws_warden;
		}
	}else{
		$response_token=array();
	}
	
	if(strtolower($category)=='injury' OR strtolower($category)=='death'){
		
	}else{
		if(!empty($county)){
					
			$DataJson_token=json_encode($response_token);
			
			@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Sent ".var_export($DataJson_token,true)."\n", 3, LOG_FILE);

			$pula_counties = ['narok', 'kajiado', 'meru'];
			$ab_counties = ['taita taveta', 'laikipia', 'baringo'];				if(HWC_KWS_REPORT_ENABLED && in_array($county, $pula_counties)){
				include('pula_token_gen.php');		
					
				$curl = curl_init();
				curl_setopt_array($curl, array(
					CURLOPT_URL => 'https://mavuno-api-staging.pula.cloud/api/hwc-kws-report/',
					CURLOPT_RETURNTRANSFER => true,
					CURLOPT_ENCODING => '',
					CURLOPT_MAXREDIRS => 10,
					CURLOPT_TIMEOUT => 0,
					CURLOPT_HEADER => false,
					//CURLOPT_TIMEOUT_MS => 600,
					CURLOPT_FOLLOWLOCATION => true,
					CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
					CURLOPT_CUSTOMREQUEST => 'POST',
					CURLOPT_POSTFIELDS =>$DataJson_token,
					CURLOPT_HTTPHEADER => array(  
						'Content-Type: application/json',
						'Authorization: Token '.$data
					),
				));
				
				$response = curl_exec($curl);
				curl_close($curl);
				
				$data_response=json_decode($response,true);
				$status_check=$data_response['message'];
				
				@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Response from PULA 1 ".var_export($response,true)."\n", 3, LOG_FILE);
				
				if(strtolower($status_check)=='report saved successfully.'){				
					$select_kws_update="UPDATE kws_form_report SET sent_status ='Sent' WHERE claim_id='$Claimant' ";
					$querys_kws=@mysqli_query($dbc,$select_kws_update);
				}else{
					$select_kws_update="UPDATE kws_form_report SET sent_status ='Not Sent' WHERE claim_id='$Claimant' ";
					$querys_kws=@mysqli_query($dbc,$select_kws_update);
					
					@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Error Response from PULA ".var_export($response,true)."\n", 3, LOG_FILE);
				}
				
				//echo $response;
				//@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Response from PULA ".var_export($response,true)."\n", 3, LOG_FILE);
			}elseif(in_array($county, $ab_counties)){
				include('ab_token_gen.php');
				$curl = curl_init();
				curl_setopt_array($curl, array(
				  CURLOPT_URL => 'https://resilientnature.ab-entheos.co.ke/api/main/v1/minet/kws_task/update/',
				  CURLOPT_RETURNTRANSFER => true,
				  CURLOPT_ENCODING => '',
				  CURLOPT_MAXREDIRS => 10,
				  CURLOPT_TIMEOUT => 0,
				  //CURLOPT_TIMEOUT_MS => 600,
				  CURLOPT_FOLLOWLOCATION => true,
				  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				  CURLOPT_CUSTOMREQUEST => 'PATCH',
				  CURLOPT_POSTFIELDS =>$DataJson_token,
				  CURLOPT_HTTPHEADER => array(
					'Content-Type: application/json',
					'Authorization: Bearer '.$data
					),
				));

				$response = curl_exec($curl);
				curl_close($curl);
								
				$data_response=json_decode($response,true);
				$status_check=$data_response['status'];
								
				@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Response From AB ". var_export($data_response,true)."\n", 3, LOG_FILE);	
				
				if($status_check=='ok'){				
					$select_kws_update="UPDATE kws_form_report SET sent_status ='Updated' WHERE claim_id='$Claimant' ";
					$querys_kws=@mysqli_query($dbc,$select_kws_update);
				}else{
					$select_kws_update="UPDATE kws_form_report SET sent_status ='Not Sent' WHERE claim_id='$Claimant' ";
					$querys_kws=@mysqli_query($dbc,$select_kws_update);
					
					@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Response from AB 2 ".var_export($response,true)."\n", 3, LOG_FILE);
				}
				
				//@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Response from AB ". $status_check."\n", 3, LOG_FILE);			
				//echo $response;
				//@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Response from AB ".var_export($response,true)."\n", 3, LOG_FILE);
			}
		}
	}
}

header('Content-Type: text/html; charset=UTF-8');
?>