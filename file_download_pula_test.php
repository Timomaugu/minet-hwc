<?php
$taskIdentity='TAS10013';
include_once("ds/db_connect.php");

date_default_timezone_set("Africa/Nairobi");
$TimeAffected=date('Y/m/d H:i:s');
$source_username='Pula';
include("pula_token_gen.php");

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

// Extract all URLs
$urls = extractUrls($data_convert);

// Output the URLs
foreach ($urls as $url) {
	$url_name =explode('q_',$url);
	$first_part=explode('/',$url_name[1]);
	$second_part=explode('?',$first_part[1]);
	$file_name_get=$second_part[0];
	$name=ucwords(str_replace("_"," ",$first_part[0]));
	$name_save=ucwords($first_part[0]);
		
	$types_ex=explode(".",$file_name_get);
	$types=@$types_ex[1];
	
	$file_type=$types;
	
	$file1Names=basename($url); 										
	@$randomNumber1=date("YmdHis").''.rand(10, 2000).'_'.$name_save.'.'.$types;										
	$file_name = 'Witness_Uploads/'.$randomNumber1; 
	
	$selectCla="SELECT * FROM file_upload WHERE Claim_id='$claim_ids' AND type_of_file_uploaded='$name'";
	$querysCla=@mysqli_query($dbc,$selectCla);
	$num_count=mysqli_num_rows($querysCla);
		
	if($num_count < 1){
		if (file_put_contents($file_name, file_get_contents($url))){
			chmod($file_name, 0755);
			
		}	
	}
}

?>
