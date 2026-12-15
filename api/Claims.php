<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Credentials: true");

$headers = apache_request_headers();
$token=@$headers['token'];

include_once("../ds/db_connect.php");

if($token !='SXfRpVPZCt17ZWTxiImZbrc3il7kbUBd'){
	header($_SERVER["SERVER_PROTOCOL"]." 403 Forbiden", true, 403);
	$response["status"] = 1;
	$response["message"] = "Wrong / missing token";
}else{
	
	$select_Incidents="SELECT * FROM claims WHERE claim_exported IS NULL AND status='Reports Complete' AND kws='1'";
	$querys_Incidents=@mysqli_query($dbc,$select_Incidents);
	$numsSub=mysqli_num_rows($querys_Incidents);
		
	if($numsSub > 0){
		while($rw_data=@mysqli_fetch_array($querys_Incidents,MYSQLI_ASSOC)){
			$cellphone=$rw_data['cellphone'];
			
			$select_user="SELECT id_no, kra_pin FROM users WHERE phonenumber ='$cellphone'";
			$querys_user=@mysqli_query($dbc,$select_user);
			$rw_data_user=@mysqli_fetch_array($querys_user,MYSQLI_ASSOC);
						
			$sub_array=array();
			
			$idclaims=$rw_data['idclaims'];
			$Claimant=$rw_data['Claimant'];
			$ID_NO=$rw_data_user['id_no'];
			$KRA_PIN=$rw_data_user['kra_pin'];
			$category=$rw_data['category'];
			$county=$rw_data['county'];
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
					"files" => $temp_files,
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
			
		}
	}else{
		$response["status"] = 1;
		$response["message"] = "No claim yet to be exported";
	}
}
echo $response;
?>