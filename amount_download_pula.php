<?php
function refresh( $time ){
	$current_url = $_SERVER[ 'REQUEST_URI' ];
	return header( "Refresh: " . $time . "; URL=$current_url" );
}

// call the function in the appropriate place
$data_rrefresh=refresh( 130 );  
	
include_once("ds/db_connect.php");
include_once("hwc_api.php");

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
			if (strpos($key, 'animal_responsible') !== false && !empty($value)) {
				$urls[] = $value;
			}
		}
	}	
	return $urls;
}

function extractGPS($array) {
	$gps_d = [];
	
	foreach ($array as $key => $value) {
		if (is_array($value)) {
			// Recursively search the array
			$gps_d = array_merge($gps_d, extractGPS($value));
		} else {
			// Check if the key contains 'url' and value is a URL
			if (strpos($key, 'latitude') !== false && !empty($value)) {
				$gps_d[] = $value;
			}
		}
	}	
	return $gps_d;
}

function extract_GPS($array) {
	$gps_d_1 = [];
	
	foreach ($array as $key => $value) {
		if (is_array($value)) {
			// Recursively search the array
			$gps_d_1 = array_merge($gps_d_1, extract_GPS($value));
		} else {
			// Check if the key contains 'url' and value is a URL
			if (strpos($key, 'longitude') !== false && !empty($value)) {
				$gps_d_1[] = $value;
			}
		}
	}	
	return $gps_d_1;
}

//$analyst_claim_check="SELECT status, idclaims FROM claims WHERE status NOT IN ('Declined','reported') AND county IN ('narok', 'kajiado', 'meru') AND category NOT IN('Death', 'Injury') AND animal_resp IS NULL LIMIT 8000";
$analyst_claim_check="SELECT status, idclaims FROM claims WHERE county IN ('narok', 'kajiado', 'meru') AND category NOT IN('Death', 'Injury') AND paid is NULL";
$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
$analyst_num_counts=mysqli_num_rows($querys_claims);
while($rw_claims_analyst=@mysqli_fetch_array($querys_claims,MYSQLI_ASSOC)){
	$taskIdentity="TAS".$rw_claims_analyst['idclaims'];
	$claim_idclaims=$rw_claims_analyst['idclaims'];
					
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
	$results=@$data_convert['results'][0];
	$claim_ids=@str_replace("TAS","",$results['claim_identity']);
	$id=@$results['id'];
	$amount=@$results['amount'];

	
	echo $claim_idclaims.' '.$amount.'<br>';
	
	if((int)$counts < 1 || !is_array($results)){
		// Proposal p.10: count 0 / results [] = no accessible match.
		// Never blank or overwrite claims.paid in that case.
		continue;
	}
	$insert_into="UPDATE claims SET paid='$amount' WHERE idclaims='$claim_idclaims'";
	$query_insert=mysqli_query($dbc,$insert_into);

	//print_r($results);
		
	// Output the URLs
	
	/*
	foreach ($urls as $url) {
		if(empty($url)){
			
		}else{
			$select_claim_check="SELECT livestock_species_responsible FROM damages WHERE Claim_ID='$claim_idclaims'";
			$querys_claims_check=@mysqli_query($dbc,$select_claim_check);
			$num_rows_check=mysqli_num_rows($querys_claims_check);
			
			$url=str_replace("'","",$url);
			
			if($num_rows_check > 0){
				$insert_into="UPDATE damages SET livestock_species_responsible='$url' WHERE Claim_ID='$claim_idclaims'";
				$query_insert=mysqli_query($dbc,$insert_into);
			}else{				
				$insert_into="INSERT INTO damages(added_by, livestock_species_responsible, Claim_ID, date_added)
					VALUES('Pula','$url','$claim_idclaims','$TimeAffected')";
				$query_insert=mysqli_query($dbc,$insert_into);
			}
		}

		//echo $url.'<br>';
	}
	
	foreach ($gps_d as $gps) {	
		
		$gps=str_replace("'","",$gps);
		
		$insert_update_1="UPDATE damages SET gps_location_latitude='$gps' WHERE Claim_ID='$claim_idclaims'";
		$query_update_lon=mysqli_query($dbc,$insert_update_1);
		
		$longitude=$gps;
	}
	
	foreach ($gps_lat as $gps_lats) {	
		
		$gps_lats=str_replace("'","",$gps_lats);
		
		$livestock_incident_gps_location=$longitude.', '.$gps_lats;		
		
		$insert_update="UPDATE damages SET gps_location_longitude='$gps_lats', livestock_incident_gps_location='$livestock_incident_gps_location' WHERE Claim_ID='$claim_idclaims'";
		$query_update_lat=mysqli_query($dbc,$insert_update);
	
		//echo 'lat : '.$gps_lats.'-';
	}	
	*/
	
	$insert_update_1_animal="UPDATE claims SET animal_resp=3 WHERE idclaims='$claim_idclaims'";
	//$query_update_lon=mysqli_query($dbc,$insert_update_1_animal);
}
?>
