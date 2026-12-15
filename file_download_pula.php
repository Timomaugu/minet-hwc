<?php
include_once("ds/db_connect.php");
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);

@define("LOG_FILE", "logs/PULA_Images_Download.log");

date_default_timezone_set("Africa/Nairobi");
$TimeAffected=date('Y/m/d H:i:s');
$source_username='Pula';
include("pula_token_gen.php");

function extractUrls($array) {
	$urls = [];
	
	foreach ($array as $key => $value) {
		if (is_array($value)) {
			// Recursively search the array
			$urls = array_merge($urls, extractUrls($value));
		} else {
			// Check if the key contains 'url' and value is a URL
			if (strpos($key, 'url') !== false && filter_var($value, FILTER_VALIDATE_URL)) {
				$urls[] = $value;
			}
		}
	}
	
	return $urls;
}

$analyst_claim_check="SELECT status, idclaims FROM claims WHERE status IN('Analyst Pending','Approved','Approved By AIE', 'Declined By AIE','Approved By Finance', 'Approved By PS','Approved By CFO','Declined By Finance', 'Declined By PS','Declined By CFO') AND county IN ('narok', 'kajiado', 'meru') AND category NOT IN('Death', 'Injury') AND document_download IS NULL LIMIT 100";
$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
$analyst_num_counts=mysqli_num_rows($querys_claims);
if($analyst_num_counts < 1){
	$analyst_update="UPDATE claims SET document_download=NULL WHERE status IN('Analyst Pending','Approved','Approved By AIE', 'Declined By AIE','Approved By Finance', 'Approved By PS','Approved By CFO','Declined By Finance', 'Declined By PS','Declined By CFO') AND county IN ('narok', 'kajiado', 'meru') AND category NOT IN('Death', 'Injury') AND document_download IS NOT NULL";
	$querys_claims_update=@mysqli_query($dbc,$analyst_update);
	
}else{
	while($rw_claims_analyst=@mysqli_fetch_array($querys_claims,MYSQLI_ASSOC)){
		$taskIdentity="TAS".$rw_claims_analyst['idclaims'];
		
		@error_log("[INFO: " . date("Y-m-d H:i:s") . "] ++++++++++++++++++++++++++++++++++++++ ".$taskIdentity."+++++++++++++++++++++++++\n", 3, LOG_FILE);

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
		$results=@$data_convert['results'][0];
		$claim_ids=@str_replace("TAS","",$results['claim_identity']);
		$id=@$results['id'];

		// Extract all URLs
		$urls = extractUrls($data_convert);
		
		// Output the URLs
		foreach ($urls as $url) {
			$url_name =explode('q_',$url);
			$first_part=@explode('/',$url_name[1]);
			$second_part=@explode('?',$first_part[1]);
			$file_name_get=$second_part[0];
			$name=ucwords(str_replace("_"," ",$first_part[0]));
			$name_save=ucwords($first_part[0]);
				
			$types_ex=explode(".",$file_name_get);
			$types=@$types_ex[1];
			
			$file_type=$types;
			
			$file1Names=basename($url); 										
			@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.$name_save.'.'.$types;										
			$file_name = 'Witness_Uploads/'.$randomNumber1; 
			
			if(!empty($name_save)){				
				$selectCla="SELECT * FROM file_upload WHERE Claim_id='$claim_ids' AND file_name LIKE '%$name_save%'";
				$querysCla=@mysqli_query($dbc,$selectCla);
				$num_count=mysqli_num_rows($querysCla);
				
				@error_log("[INFO: " . date("Y-m-d H:i:s") . "] File Query ".$selectCla."\n", 3, LOG_FILE);
				
				if($num_count < 1){
					if (file_put_contents($file_name, file_get_contents($url))){
						
						chmod($file_name, 0755);
						$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, type_of_file_uploaded) 
							VALUE('$TimeAffected','$source_username','$claim_ids','$file_type','$randomNumber1','Claims','$name')");
						if($qry){}else{}
					}	
				}
			}
		}
		
		$analyst_claim="UPDATE claims SET document_download='Uploaded' WHERE idclaims='$claim_ids'";
		$querys_claim=@mysqli_query($dbc,$analyst_claim);
	}
}
?>
