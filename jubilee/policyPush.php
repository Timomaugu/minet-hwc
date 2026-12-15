<?php
ob_start();
include_once("db_connect.php");
define("LOG_FILE", "logs/Jubilee API.log");
date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d H:i:s');

require('auth.php');
error_log("[INFO: " . date("Y-m-d H:i:s") . "] Preparing Data to sent to Jubilee \n", 3, LOG_FILE);

$select_Incidents="SELECT * FROM claims WHERE claim_exported IS NULL AND cvo ='1' AND kws='1' AND policynumber IS NULL";
$querys_Incidents=mysqli_query($dbc,$select_Incidents);
$numsSub=mysqli_num_rows($querys_Incidents);
	
if($numsSub > 0){
	$rw_data=@mysqli_fetch_array($querys_Incidents,MYSQLI_ASSOC);
	$claim_no='MINET_CLAIM_'.$rw_data['idclaims'];
	$idclaims=$rw_data['idclaims'];
	
	$claimsUpdate="UPDATE claims SET policynumber='$claim_no', claim_exported='1' WHERE idclaims='$idclaims'";
	$queryUpdate=mysqli_query($dbc,$claimsUpdate);
	
else{
	error_log("[INFO: " . date("Y-m-d H:i:s") . "] No Claim Data Submitted \n", 3, LOG_FILE);
}

/*	
if($numsSub > 0){	
	error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Available. Records : ".$numsSub."\n", 3, LOG_FILE);
	while($rw_data=@mysqli_fetch_array($querys_Incidents,MYSQLI_ASSOC)){
			$cellphone=$rw_data['cellphone'];
			$idclaims=$rw_data['idclaims'];
			
			$claimsBeforeUpdate="UPDATE claims SET seen='3' WHERE idclaims='$idclaims'";
			//$queryBeforeUpdate=mysqli_query($dbc,$claimsBeforeUpdate);
			
			$select_user="SELECT id_no, kra_pin,county FROM users WHERE phonenumber ='$cellphone'";
			$querys_user=@mysqli_query($dbc,$select_user);
			$rw_data_user=@mysqli_fetch_array($querys_user,MYSQLI_ASSOC);
						
			$sub_array=array();
			
			$idclaims=$rw_data['idclaims'];
			$Claimant=$rw_data['Claimant'];
			$ID_NO=$rw_data_user['id_no'];
			$KRA_PIN=$rw_data_user['kra_pin'];
			$category=$rw_data['category'];
			$county=$rw_data_user['county'];
			$subcounty=$rw_data['subcounty'];
			$exactlocation=$rw_data['exactlocation'];
			$cellphone=$rw_data['cellphone'];
			$datereported=$rw_data['datereported'];
			
			if(strtolower($category)=='death'){
				$cat='3501';
			}elseif(strtolower($category)=='injury'){
				$cat='3502';
			}elseif(strtolower($category)=='property damage'){
				$cat='3503';
			}elseif(strtolower($category)=='crop damage'){
				$cat='3504';
			}elseif(strtolower($category)=='livestock'){
				$cat='3505';
			}
						
			$nums=strlen($idclaims);
			if($nums==1){
				$idclaims_nums='00000'.$idclaims;
			}elseif($nums==2){
				$idclaims_nums='0000'.$idclaims;
			}elseif($nums==3){
				$idclaims_nums='000'.$idclaims;
			}elseif($nums==4){
				$idclaims_nums='00'.$idclaims;
			}elseif($nums==5){
				$idclaims_nums='0'.$idclaims;
			}elseif($nums==6){
				$idclaims_nums=$idclaims;
			}else{
				$idclaims_nums=$idclaims;
			}
			
			$select_service_providers="SELECT type,comments,recommendations,amount,incapacity,date_added FROM service_providers WHERE Claim_ID ='$idclaims'";
			$querys_providers=@mysqli_query($dbc,$select_service_providers);	
			while($rw_data_providers=@mysqli_fetch_array($querys_providers,MYSQLI_ASSOC)){
				
				$files=array();
				
				if(strtolower($rw_data_providers['type'])=='cvos'){
					$types='CVO';
				}elseif(strtolower($rw_data_providers['type'])=='cvo'){
					$types='CVO';
				}else{
					$types=$rw_data_providers['type'];
				}
				
				$select_service_files="SELECT type_of_file_uploaded,file_name,Additional,AdditionalComments FROM file_upload WHERE Claim_id ='$idclaims' AND case_d='$types'";
				$querys_files=@mysqli_query($dbc,$select_service_files);	
				while($rw_data_files=@mysqli_fetch_array($querys_files,MYSQLI_ASSOC)){
					if(strtolower($rw_data_files['Additional'])=='claim edit'){
						$file_uploaded='Claim edits supporting documents';
					}elseif(strtolower($rw_data_files['Additional'])=='yes'){
						$file_uploaded='Additional claim supporting documents';
					}elseif(empty($rw_data_files['Additional'])){
						$file_uploaded='Original claim supporting documents';
					}else{
						$file_uploaded=$rw_data_files['type_of_file_uploaded'];
					}
					
					$temp_files=[		
						"file_link" => "https://collaborationkenya.minet.com/hwc/Witness_Uploads/".$rw_data_files['file_name'],
						"file_upload_reason" => $file_uploaded,
						"file_comments" => $rw_data_files['AdditionalComments'],						
						];						
					array_push($files, $temp_files);
				}
				
				$temp=[		
					"service_provider" => $types,
					"recommendations" => $rw_data_providers['recommendations'],
					"comments" => $rw_data_providers['comments'],
					"date_reported" => $rw_data_providers['date_added'],
					"incapacity" => $rw_data_providers['incapacity'],
					"amount" => $rw_data_providers['amount'],
					"files" => @$temp_files,
					];						
				array_push($sub_array, $temp);			
			}
				
			$response = array(			
				"claim_id" => $category.'_'.$idclaims_nums,
				"claimant" => $Claimant,
				"ID_No" => $ID_NO,
				"KRA_PIN" => $KRA_PIN,
				"claim_category" => $cat,
				"county" => $county,
				"sub_county" => $subcounty,
				"exact_location" => $exactlocation,
				"cellphone" => $cellphone,
				"date_reported" => $datereported,
				"service_providers" =>	$sub_array,			
			);
				
		$response=json_encode($response);
		
		error_log("[INFO: " . date("Y-m-d H:i:s") . "] Complete Data to be sent. : ".var_export($response,true)."\n", 3, LOG_FILE);
		$headers=array();
		$headers[]= 'Authorization: Bearer '.$access_token;
		$headers[]= 'Content-Type: application/json';
		$headers[]= 'Cookie: XSRF-TOKEN='.$refresh_token;		
				
		$headers2 = array();
		$curl = curl_init();
		curl_setopt_array($curl, array(
		  CURLOPT_URL => 'https://digitalappsuat.jubileekenya.com/api/v1/b2b/general/wildlife/policyPush',
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => '',
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 0,
		  CURLOPT_FOLLOWLOCATION => true,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_SSL_VERIFYPEER => FALSE,
		  CURLOPT_CUSTOMREQUEST => 'POST',
		  CURLOPT_POSTFIELDS =>$response,
		  CURLOPT_HTTPHEADER => (
		  $headers
			),
		));
		
		
		$results = curl_exec($curl);
		
		$input = json_decode($results, TRUE);
		$status=$input['status'];
		$message=$input['message'];
		$datas=$input['data'];
		$claim_no=@$datas['P_CLM_NO'];
		
		curl_close($curl);

		if($status=='success'){
			$claimsUpdate="UPDATE claims SET policynumber='$claim_no', claim_exported='1' WHERE idclaims='$idclaims'";
			$queryUpdate=mysqli_query($dbc,$claimsUpdate);
			
			$InserError="INSERT INTO audit (action,date_time,user,userActedon,msg) 
				VALUES('Claim Number Request','$time_out','Jubilee API','$idclaims','$message $claim_no')";
			$queryInsert=mysqli_query($dbc,$InserError);
			
			error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Sent Status (".$claim_no.") ".var_export($input,true) . "\n", 3, LOG_FILE);
		}else{		
			error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data not sent Status (".$idclaims.") ".var_export($input,true) . "\n", 3, LOG_FILE);
			
			$InserError="INSERT INTO audit (action,date_time,user,userActedon,msg) 
				VALUES('Claim Number Request Not sent','$time_out','Jubilee API','$idclaims','$access_token')";
			$queryInsert=mysqli_query($dbc,$InserError);
		}		
	}
}else{
	error_log("[INFO: " . date("Y-m-d H:i:s") . "] No Claim Data Submitted \n", 3, LOG_FILE);
}

*/
?>