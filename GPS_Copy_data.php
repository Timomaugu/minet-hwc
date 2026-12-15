<?php
header("X-XSS-Protection: 1; mode=block");
ob_start();
//error_reporting(0);

include_once("ds/db_connect.php");

$ipAddress = @$_SERVER['REMOTE_ADDR'];
date_default_timezone_set("Africa/Nairobi");
$TimeAffected=date('Y/m/d H:i:s');

$selects_Case="SELECT idclaims,Claimant,category,county,subcounty,exactlocation,status FROM claims WHERE gps IS NULL";
$queryss_Case=@mysqli_query($dbc,$selects_Case);
$nums_counts=mysqli_num_rows($queryss_Case);

if($nums_counts > 0){
	while($resultsQrd_update=mysqli_fetch_array($queryss_Case,MYSQLI_ASSOC)){	
		$claim_idclaims=$resultsQrd_update['idclaims'];
		
		$select_Claim_ver="SELECT livestock_species_responsible, livestock_incident_gps_location FROM damages WHERE Claim_ID='$claim_idclaims' AND (livestock_incident_gps_location IS NOT NULL OR livestock_incident_gps_location !='') ORDER BY livestock_incident_gps_location DESC";
		$querys_Claim_ver=@mysqli_query($dbc,$select_Claim_ver);
		$count_nums_ver=mysqli_num_rows($querys_Claim_ver);
		
		if($count_nums_ver > 0){
			$resultsQrd_damages=mysqli_fetch_array($querys_Claim_ver,MYSQLI_ASSOC);	
			$livestock_incident_gps_location=$resultsQrd_damages['livestock_incident_gps_location'];
			$gps_disp=$livestock_incident_gps_location;
			
		}else{
			$select_kws="SELECT plac_of_occ_gps,plac_of_occ_loc,animal_responsible FROM kws_form_report WHERE claim_id='$claim_idclaims' AND (plac_of_occ_gps IS NOT NULL OR plac_of_occ_gps !='')";
			$querys_kws=@mysqli_query($dbc,$select_kws);
			$count_nums_kws=mysqli_num_rows($querys_kws);
			
			if($count_nums_kws > 0){
				$rwClaimant_kws=@mysqli_fetch_array($querys_kws,MYSQLI_ASSOC);
				$kws_animal_responsible=@$rwClaimant_kws['animal_responsible'];
				$plac_of_occ_loc=@$rwClaimant_kws['plac_of_occ_loc'];
				$plac_of_occ_gps=@$rwClaimant_kws['plac_of_occ_gps'];
				
				$gps_disp=$plac_of_occ_loc.', '.$plac_of_occ_gps;
			}else{
				$selectCVO="SELECT Wildlife_Causing_others, GPS_Coordiantes FROM kws_report WHERE claimant='$claim_idclaims' AND (GPS_Coordiantes IS NOT NULL OR GPS_Coordiantes !='')";
				$querysCVo=@mysqli_query($dbc,$selectCVO);
				$rwClaimantcvo=@mysqli_fetch_array($querysCVo,MYSQLI_ASSOC);
				$kws_animal_caused=@$rwClaimantcvo['Wildlife_Causing_others'];
				$gps_disp=@$rwClaimantcvo['GPS_Coordiantes'];	
			}
		}
		
		if(!empty($gps_disp)){
			$UPDATE_Claim_GPS="UPDATE claims SET gps='$gps_disp' WHERE idclaims='$claim_idclaims'";
			$querys_Claim_GPS=@mysqli_query($dbc,$UPDATE_Claim_GPS);
			
			//echo 'Claim Number : '.$claim_idclaims.' GPS : '.$gps_disp;
		}else{
			//echo 'Claim Number : '.$claim_idclaims;
		}
	}
}
?>