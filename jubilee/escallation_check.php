<?php
ob_start();
require("Phpmailer/class.PHPMailer.php");
include_once("db_connect.php");
define("LOG_FILE", "logs/Escalation Check.log");
date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d H:i:s');

require('auth.php');
error_log("[INFO: " . date("Y-m-d H:i:s") . "] Preparing Escallation \n", 3, LOG_FILE);

$select_escallation="SELECT * FROM escallation WHERE item='Escalation Intervals'";
$querys_escallation=mysqli_query($dbc,$select_escallation);
$rw_dataEscallation=@mysqli_fetch_array($querys_escallation,MYSQLI_ASSOC);
$period=$rw_dataEscallation['action'];
$exp=explode(" ",$period);
$periodNum=$exp[0];
$intervals=strtolower($exp[1]);

if($intervals=='hours' OR $intervals=='hour'){
	$days=$periodNum/24;	
	$dateCompare=Date('Y-m-d', strtotime('+'.$days.'days'));
}else{
	$dateCompare=Date('Y-m-d', strtotime("'+'.$periodNum.' '.$intervals.'"));
}

$select_Incidents="SELECT * FROM claims WHERE claim_exported='1' AND policynumber IS NOT NULL AND datereported < '$dateCompare'";
$querys_Incidents=mysqli_query($dbc,$select_Incidents);
$numsSub=mysqli_num_rows($querys_Incidents);
			
if($numsSub > 0){
	while($rw_data=@mysqli_fetch_array($querys_Incidents,MYSQLI_ASSOC)){
		$cellphone=$rw_data['cellphone'];
		$idclaims=$rw_data['idclaims'];
		$datereported=$rw_data['datereported'];
			
		$select_checkLevel="SELECT * FROM escallation_requests WHERE claim_id ='$idclaims' ORDER BY idescallation_requests DESC";
		$querys_Level=@mysqli_query($dbc,$select_checkLevel);
		$numsLevel=mysqli_num_rows($querys_Level);
		
		if($numsLevel>0){
			$rw_data_Level=@mysqli_fetch_array($querys_Level,MYSQLI_ASSOC);
			$lastEscallation=$rw_data_Level['type'];
			
			if($lastEscallation==1){
				$esc=2;
				$type='Second Escalation Level';
				$select_checkFirstEscallation="SELECT item FROM escallation WHERE item ='Second Escalation level'";
				$querys_LevelEscallation=@mysqli_query($dbc,$select_checkFirstEscallation);
				$rw_data_LevelEscallation=@mysqli_fetch_array($querys_LevelEscallation,MYSQLI_ASSOC);
				$EscallationLevelEmail=$rw_data_LevelEscallation['action'];			
				
				$InsertEscallations="INSERT INTO escallation_requests (sent_to,date_sent,claim_id,type) 
					VALUES('$EscallationLevelEmail','$time_out','$idclaims','$esc')";				
			}elseif($lastEscallation==2){
				$esc=3;
				$type='Third Escalation Level';
				$select_checkFirstEscallation="SELECT item FROM escallation WHERE item ='Third Escalation level'";
				$querys_LevelEscallation=@mysqli_query($dbc,$select_checkFirstEscallation);
				$rw_data_LevelEscallation=@mysqli_fetch_array($querys_LevelEscallation,MYSQLI_ASSOC);
				$EscallationLevelEmail=$rw_data_LevelEscallation['action'];			
				
				$InsertEscallations="INSERT INTO escallation_requests (sent_to,date_sent,claim_id,type) 
					VALUES('$EscallationLevelEmail','$time_out','$idclaims','$esc')";	
			}else{
				$esc+=$lastEscallation;
				$type='Subsequent Escalations Level ('.$esc.')';
				$select_checkFirstEscallation="SELECT item FROM escallation WHERE item ='Third Escalation level'";
				$querys_LevelEscallation=@mysqli_query($dbc,$select_checkFirstEscallation);
				$rw_data_LevelEscallation=@mysqli_fetch_array($querys_LevelEscallation,MYSQLI_ASSOC);
				$EscallationLevelEmail=$rw_data_LevelEscallation['action'];			
				
				$InsertEscallations="INSERT INTO escallation_requests (sent_to,date_sent,claim_id,type) 
					VALUES('$EscallationLevelEmail','$time_out','$idclaims','$esc')";	
			}			
		}else{
			$select_checkFirstEscallation="SELECT item FROM escallation WHERE item ='First Escalation level'";
			$querys_LevelEscallation=@mysqli_query($dbc,$select_checkFirstEscallation);
			$rw_data_LevelEscallation=@mysqli_fetch_array($querys_LevelEscallation,MYSQLI_ASSOC);
			$EscallationLevelEmail=$rw_data_LevelEscallation['action'];			
			
			$InsertEscallations="INSERT INTO escallation_requests (sent_to,date_sent,claim_id,type) 
				VALUES('$EscallationLevelEmail','$time_out','$idclaims','1')";			
		}
		
		$queryInsert=mysqli_query($dbc,$InsertEscallations);

		if($queryInsert){
			
		}else{
			error_log("[INFO: " . date("Y-m-d H:i:s") . "] Escallation not sent (".$idclaims.") ".var_export($input,true) . "\n", 3, LOG_FILE);
		}
		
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
			
			

		if($status=='success'){
			$claimsUpdate="UPDATE claims SET policynumber='$claim_no', claim_exported='1' WHERE idclaims='$idclaims'";
			$queryUpdate=mysqli_query($dbc,$claimsUpdate);
									
			error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data Sent Status (".$claim_no.") ".var_export($input,true) . "\n", 3, LOG_FILE);
		}else{		
			error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data not sent Status (".$idclaims.") ".var_export($input,true) . "\n", 3, LOG_FILE);
		
		}		
	}
}else{
	error_log("[INFO: " . date("Y-m-d H:i:s") . "] No Claim Data Submitted \n", 3, LOG_FILE);
}
?>