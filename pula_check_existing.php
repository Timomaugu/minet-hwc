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

//$ipAddress = $_SERVER['REMOTE_ADDR'];
date_default_timezone_set("Africa/Nairobi");
$TimeAffected=date('Y/m/d H:i:s');

//PULA Check Existing
include("pula_token_gen.php");

//$claim_check="SELECT mode_payment, datereported, subcounty, exactlocation, ward, NOKName, NOKContacts, idclaims, county, cellphone, Claimant, category, id_no FROM claims WHERE county IN ('narok', 'kajiado', 'meru') AND category NOT IN('Death', 'Injury') AND (external_id IS NULL OR external_id='') ORDER BY idclaims ASC LIMIT 1000";
$claim_check="SELECT mode_payment, datereported, subcounty, exactlocation, ward, NOKName, NOKContacts, idclaims, county, cellphone, Claimant, category, id_no FROM claims WHERE county IN ('narok', 'kajiado', 'meru') AND category NOT IN('Death', 'Injury') AND (external_id IS NULL OR external_id='' OR external_id='400') ORDER BY idclaims ASC LIMIT 1000";
$reuser =mysqli_query($dbc,$claim_check);
while($rwNames=mysqli_fetch_array($reuser,MYSQLI_ASSOC)){
	
	$Claimants=$rwNames['idclaims'];
	$Claimant_id=$rwNames['idclaims'];
	$externalId='INC'.$rwNames['idclaims'];
	$taskIdentity='TAS'.$rwNames['idclaims'];
	$title='Claim Reporting No '.$rwNames['idclaims'];	
	$idclaims=$rwNames['idclaims'];
	$type_sent=$rwNames['category'];
	
	if(strtolower($type_sent) =='livestock' OR strtolower($type_sent)=='livestock predation'){
		$types = 'Livestock Predation';
	}elseif(strtolower($type_sent) =='property damage' OR strtolower($type_sent) =='property destruction'){
		$types = 'Property Destruction';
	}elseif(strtolower($type_sent) =='crop damage'){
		$types = 'Crop Damage';
	}else{
		$types = '';
	}
		
	$FullName=mysqli_real_escape_string($dbc,str_replace("'","",trim($rwNames['Claimant'])));
	$ContactDetails=mysqli_real_escape_string($dbc,str_replace("'","",trim($rwNames['NOKContacts'])));
	$PhoneNo=mysqli_real_escape_string($dbc,str_replace("'","",trim($rwNames['cellphone'])));
	$NoK=mysqli_real_escape_string($dbc,str_replace("'","",trim($rwNames['NOKName'])));
	if($rwNames['id_no']==""){
		$IdNo=mysqli_real_escape_string($dbc,str_replace("'","",trim($rwNames['cellphone'])));
	}else{
		$IdNo=mysqli_real_escape_string($dbc,str_replace("'","",trim($rwNames['id_no'])));
	}
	
	$ModeofPayment=$rwNames['mode_payment'];
	$ward=mysqli_real_escape_string($dbc,str_replace("'","",trim($rwNames['ward'])));
	$village=mysqli_real_escape_string($dbc,str_replace("'","",trim($rwNames['exactlocation'])));
	$subcounty=mysqli_real_escape_string($dbc,str_replace("'","",trim($rwNames['subcounty'])));
	$county=mysqli_real_escape_string($dbc,str_replace("'","",trim($rwNames['county'])));
	$Dat_es=date('Y/m/d', strtotime($rwNames['datereported']));
	$ti_mes=date('H:i:s', strtotime($rwNames['datereported']));	
	$dates_times=$Dat_es.'T'.$ti_mes.'.000+0000';
					
	$url="https://mavuno-api-staging.pula.cloud/api/hwc-claim-details/?identity=$taskIdentity";
	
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
	curl_close($curl);
		
	$data_convert=json_decode($response, true);
	$counts=@$data_convert['count'];
	$results=@$data_convert['results'];
	
	//@error_log("[INFO: " . date("Y-m-d H:i:s") . "] Response from Pula ".var_export($results,true)."\n", 3, LOG_FILE);
	
	if($counts > 1){				
		foreach ($results as $xdata) {
			$update_id=$xdata['id'];
			$claim_identity=$xdata['claim_identity'];			
			$claimant_name=$xdata['claimant_name'];
			$claimant_national_id=$xdata['claimant_national_id'];
			$claimant_phone_number=$xdata['claimant_phone_number'];
			$type_of_claim=$xdata['type_of_claim'];
			$county=$xdata['county'];
			$village=$xdata['village'];
			$sub_county=$xdata['sub_county'];
			$ward=$xdata['ward'];
			$created=$xdata['created'];		
			
			$claim_id_1=@explode('TAS',$claim_identity);
			$claim_id=@$claim_id_1['1'];
			
			$claim_check_confirm="SELECT idclaims FROM claims WHERE idclaims='$claim_id' ";
			$reuser_check_confirm =mysqli_query($dbc,$claim_check_confirm);
			$count_claims=mysqli_num_rows($reuser_check_confirm);
			
			if($count_claims > 0){				
				$insertauditUPDATEpass="UPDATE claims SET external_id='$update_id' WHERE idclaims='$claim_id'";
				$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
			}else{
				$insert_into="INSERT INTO claims_missing(claim_id, id, claimant_name, claimant_national_id, claimant_phone_number, type_of_claim, county, village, sub_county, ward, created)VALUES('$claim_id','$update_id','$claimant_name','$claimant_national_id','$claimant_phone_number','$type_of_claim','$county','$village','$sub_county','$ward','$created'	)";
				$query_insert=mysqli_query($dbc,$insert_into);
			}
		}
	}elseif($counts == 1){
		foreach ($results as $xdata) {
			$update_id=$xdata['id'];
			$claim_identity=$xdata['claim_identity'];			
			$claimant_name=$xdata['claimant_name'];
			$claimant_national_id=$xdata['claimant_national_id'];
			$claimant_phone_number=$xdata['claimant_phone_number'];
			$type_of_claim=$xdata['type_of_claim'];
			
			$adm_levels=$xdata['adm_levels'];
			$county=$adm_levels['county'];
			$village=$adm_levels['village'];
			$sub_county=$adm_levels['sub_county'];
			$ward=$adm_levels['ward'];
			$created=$xdata['created'];	
			
			$claim_id_1=@explode('TAS',$claim_identity);
			$claim_id=@$claim_id_1['1'];
			
			$claim_check_confirm="SELECT idclaims FROM claims WHERE idclaims='$claim_id' ";			
			$reuser_check_confirm =mysqli_query($dbc,$claim_check_confirm);
			$count_claims=mysqli_num_rows($reuser_check_confirm);
			
			if($count_claims > 0){				
				$insertauditUPDATEpass="UPDATE claims SET external_id='$update_id' WHERE idclaims='$claim_id'";
				$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
			}else{
				$insert_into="INSERT INTO claims_missing(claim_id, id, claimant_name, claimant_national_id, claimant_phone_number, type_of_claim, county, village, sub_county, ward, created)VALUES('$claim_id','$update_id','$claimant_name','$claimant_national_id','$claimant_phone_number','$type_of_claim','$county','$village','$sub_county','$ward','$created'	)";
				$query_insert=mysqli_query($dbc,$insert_into);
			}
		}
	}else{
		if($types ==''){
					
		}else{				
			$data_sent='{
				"title": "'.$title.'",
				"description": "'.$types.'",
				"taskType": "Report an incidence",
				"taskAction": "NEW",
				"taskIdentity": "'.$taskIdentity.'",
				"customerName": "'.$FullName.'",
				"customerPhone": "'.$ContactDetails.'",
				"reporterPhone": "'.$PhoneNo.'",
				"kinsPhone": "'.$NoK.'",
				"nokContact":"'.$NoK.'",
				"idNumber":"'.$IdNo.'",
				"modeofPayment":"'.$ModeofPayment.'",
				"taskAddress": {
					"street1": "'.$ward.'",
					"county" : "'.$county.'",
					"street2": "'.$village.'",
					"subCounty": "'.$subcounty.'"
				},
				"appointmentDate": "'.$dates_times.'"
			}';
					
			//Sending to pula
		
			$curl = curl_init();
			curl_setopt_array($curl, array(
			  CURLOPT_URL => 'https://mavuno-api-staging.pula.cloud/api/hwc-claimant/',
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => '',
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 0,
			  CURLOPT_HEADER => true, 
			  //CURLOPT_TIMEOUT_MS => 600,
			  CURLOPT_FOLLOWLOCATION => true,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => 'POST',
			  CURLOPT_POSTFIELDS =>'{
				"title": "'.$title.'",
				"description": "'.$types.'",
				"taskType": "Report an incidence",
				"taskAction": "NEW",
				"taskIdentity": "'.$taskIdentity.'",
				"customerName": "'.$FullName.'",
				"customerPhone": "'.$ContactDetails.'",
				"reporterPhone": "'.$PhoneNo.'",
				"kinsPhone": "'.$NoK.'",
				"nokContact":"'.$NoK.'",
				"idNumber":"'.$IdNo.'",
				"modeofPayment":"'.$ModeofPayment.'",
				"taskAddress": {
					"street1": "'.$ward.'",
					"street2": "'.$village.'",
					"Subcounty": "'.$subcounty.'",
					"county": "'.$county.'"
				},
				"appointmentDate": "'.$dates_times.'"
			}		
			',
			  CURLOPT_HTTPHEADER => array(  
				'Content-Type: application/json',
				'Authorization: Basic bWluZXQ6QGh3Y18jMjl2VHc4'
			  ),
			));

			$response = curl_exec($curl);
			$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
			$http_Code = curl_getinfo($curl, CURLINFO_HTTP_CODE).'_sent';
			curl_close($curl);
			
			//echo $response;

			if($httpCode =='201' OR $httpCode =='200'){
				$insertauditUPDATEpass="UPDATE claims SET external_id='$http_Code' WHERE idclaims='$Claimants'";
				$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
			}		
		}
	}
}

?>
