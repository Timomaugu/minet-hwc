<?php
ob_start();
require("Phpmailer/class.PHPMailer.php");
include_once("ds/db_connect.php");	
define("LOG_FILE", "logs/Escalation Check.log");
date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d H:i:s');
$time_out=date('Y/m/d h:i:sa');
$TimeAffected=date('Y/m/d H:i:s');
$Date=date('Y/m/d');

error_log("[INFO: " . date("Y-m-d H:i:s") . "] Preparing Escallation \n", 3, LOG_FILE);

$select_escallation="SELECT * FROM escallation WHERE item='Escalation Intervals'";
$querys_escallation=@mysqli_query($dbc,$select_escallation);
$rw_dataEscallation=@mysqli_fetch_array($querys_escallation,MYSQLI_ASSOC);
$period=@$rw_dataEscallation['action'];
$exp=explode(" ",$period);
$periodNum=$exp[0];
$intervals=@strtolower($exp[1]);

if($intervals=='hours' OR $intervals=='hour'){
	$days=$periodNum/24;	
	$dateCompareS=Date('Y-m-d', strtotime('+'.$days.'days'));
}else{
	$dateCompareS=Date('Y-m-d', strtotime('+'.$periodNum.' '.$intervals));
}

$select_Incidents="SELECT * FROM claims WHERE claim_exported='1' AND policynumber IS NOT NULL AND datereported < '$dateCompareS' AND (escalation < 4 OR escalation IS NULL)";
$querys_Incidents=mysqli_query($dbc,$select_Incidents);
$numsSub=mysqli_num_rows($querys_Incidents);
echo $numsSub;			
if($numsSub > 0){
	while($rw_data=@mysqli_fetch_array($querys_Incidents,MYSQLI_ASSOC)){
		$cellphone=$rw_data['cellphone'];
		$idclaims=$rw_data['idclaims'];	
		$datereported=$rw_data['datereported'];
		$policynumber=$rw_data['policynumber'];
		$Claimant=$rw_data['Claimant'];
		$category=$rw_data['category'];
		$cellphone=$rw_data['cellphone'];	
		$escalation=$rw_data['escalation'];	
		
		if($escalation==1){
			if($intervals=='hours' OR $intervals=='hour'){
				$days=$periodNum/24;	
				$periodNum=$periodNum/24;	
				$dateCompare=Date('Y-m-d', strtotime('-'.$days.'days'));
			}else{
				$dateCompare=Date('Y-m-d', strtotime('-'.$periodNum.' '.$intervals));
			}
		}elseif($escalation==2){
			if($intervals=='hours' OR $intervals=='hour'){
				$days=(($periodNum/24)*2);	
				$periodNum=(($periodNum/24)*2);	
				$dateCompare=Date('Y-m-d', strtotime('-'.$days.'days'));
			}else{
				$periodNum=($periodNum*2);
				$dateCompare=Date('Y-m-d', strtotime('-'.$periodNum.' '.$intervals));
			}
		}else{
			if($intervals=='hours' OR $intervals=='hour'){
				$days=(($periodNum/24)*3);
				$periodNum=(($periodNum/24)*3);
				$dateCompare=Date('Y-m-d', strtotime('-'.$days.'days'));
			}else{
				$periodNum=($periodNum*3);
				$dateCompare=Date('Y-m-d', strtotime('-'.$periodNum.' '.$intervals));
			}
		}	
		
		
			$select_checkLevel="SELECT * FROM escallation_requests WHERE claim_id ='$idclaims' ORDER BY idescallation_requests DESC";
			$querys_Level=@mysqli_query($dbc,$select_checkLevel);
			$numsLevel=mysqli_num_rows($querys_Level);
			
			if($numsLevel>0){
				$rw_data_Level=@mysqli_fetch_array($querys_Level,MYSQLI_ASSOC);
				$lastEscallation=$rw_data_Level['type'];
				
				if($lastEscallation==1){
					$esc=2;
					$type='Second Escalation Level';
					$select_checkFirstEscallation="SELECT item,action FROM escallation WHERE item ='Second Escalation level'";
					$querys_LevelEscallation=@mysqli_query($dbc,$select_checkFirstEscallation);
					$rw_data_LevelEscallation=@mysqli_fetch_array($querys_LevelEscallation,MYSQLI_ASSOC);
					$EscallationLevelEmail=$rw_data_LevelEscallation['action'];			
					
					
					$InsertEscallations="INSERT INTO escallation_requests (sent_to,date_sent,claim_id,type) 
						VALUES('$EscallationLevelEmail','$time_out','$idclaims','$esc')";				
				}elseif($lastEscallation==2){
					$esc=3;
					$type='Third Escalation Level';
					$select_checkFirstEscallation="SELECT item ,action FROM escallation WHERE item ='Third Escalation level'";
					$querys_LevelEscallation=@mysqli_query($dbc,$select_checkFirstEscallation);
					
					$rw_data_LevelEscallation=@mysqli_fetch_array($querys_LevelEscallation,MYSQLI_ASSOC);
					$EscallationLevelEmail=$rw_data_LevelEscallation['action'];			
					
					$InsertEscallations="INSERT INTO escallation_requests (sent_to,date_sent,claim_id,type) 
							VALUES('$EscallationLevelEmail','$time_out','$idclaims','$esc')";	
				}else{
					$esc=$lastEscallation+2;
					$type='Subsequent Escalations Level ('.$esc.')';
					$select_checkFirstEscallation="SELECT item,action FROM escallation WHERE item ='Third Escalation level'";
					$querys_LevelEscallation=@mysqli_query($dbc,$select_checkFirstEscallation);
					$rw_data_LevelEscallation=@mysqli_fetch_array($querys_LevelEscallation,MYSQLI_ASSOC);
					$EscallationLevelEmail=$rw_data_LevelEscallation['action'];			
					
					$InsertEscallations="INSERT INTO escallation_requests (sent_to,date_sent,claim_id,type) 
						VALUES('$EscallationLevelEmail','$time_out','$idclaims','$esc')";	
				}			
			}else{
				$lastEscallation=0;
				$type='First Escalation Level';
				
				$select_checkFirstEscallation="SELECT item,action FROM escallation WHERE item ='First Escalation level'";
				$querys_LevelEscallation=@mysqli_query($dbc,$select_checkFirstEscallation);
				$rw_data_LevelEscallation=@mysqli_fetch_array($querys_LevelEscallation,MYSQLI_ASSOC);
				$EscallationLevelEmail=$rw_data_LevelEscallation['action'];			
				
				$InsertEscallations="INSERT INTO escallation_requests (sent_to,date_sent,claim_id,type) 
					VALUES('$EscallationLevelEmail','$time_out','$idclaims','1')";			
			}
			echo 'Date Reported '.strtotime($datereported)	;
			echo '<br>';
			echo 'Date check '.strtotime($dateCompare)	;
			
			if($lastEscallation==2 AND strtotime($datereported) < strtotime($dateCompare)){
				$queryInsert='false';
			}elseif($lastEscallation > 2 AND strtotime($datereported) < strtotime($dateCompare)){
				$queryInsert='false';
			}else{
				$queryInsert=mysqli_query($dbc,$InsertEscallations);
			}
			if($queryInsert){
				
				$claimsUpdate="UPDATE claims SET escalation=escalation+1 WHERE idclaims='$idclaims'";
				$queryUpdate=mysqli_query($dbc,$claimsUpdate);
				
				$msgtosend="I’d like to bring to your attention ($type) that a claim was previously submitted for processing. Upto now, the claim has not been finalised. <br> <br> 
				Kindly check into the issue and have it resolved to avoid further inconniecies to our client. <br>
				<br>
				Claim Details are as below.<br><br>
				Claim Number : $policynumber<br>
				Date First Reported : $datereported<br>
				Claimant : $Claimant <br>
				Claim Category : $category 		
				<br><br>			
				Thank you for your support,
				<br>
				HWC Tech Hub";

				$subject=$policynumber.'-'.$type;
				$to=$EscallationLevelEmail;
				$sendto='Team';
				$client='Minet Claims Hub';							
				require("sendemail.php");
				
				error_log("[INFO: " . date("Y-m-d H:i:s") . "] Escallation sent (".$idclaims.") \n", 3, LOG_FILE);			
			}else{
				error_log("[INFO: " . date("Y-m-d H:i:s") . "] Escallation not sent (".$idclaims.") ".var_export($input,true) . "\n", 3, LOG_FILE);
			}	
				
	}
}else{
	error_log("[INFO: " . date("Y-m-d H:i:s") . "] No Claim Data Submitted \n", 3, LOG_FILE);
}
?>