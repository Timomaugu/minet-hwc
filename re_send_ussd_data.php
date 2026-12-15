<?php
//require("PHPMailer/class.phpmailer.php");
date_default_timezone_set("Africa/Nairobi");
include_once("ds/db_connect.php");
$time_out=date('Y/m/d H:i:s');
$TimeAffected=date('Y/m/d H:i:s');

$from_time="2024/09/02 13:30:00";
$to_time="2024/09/02 15:30:00";

$Dat_es=date('Y-m-d');
$ti_mes=date('H:i:s');
$dates_times=$Dat_es.'T'.$ti_mes.'.000+0000';

$Date=date('Y/m/d');	

$selects_Check="SELECT * FROM claims WHERE datereported BETWEEN '$from_time' AND '$to_time' AND category IN('Property Damage','Livestock','Crop Damage') AND county IN('taita taveta','laikipia','baringo')";
$queryssCase_check=@mysqli_query($dbc,$selects_Check);
$nums_check_claim=mysqli_num_rows($queryssCase_check);	

if($nums_check_claim > 0){
	while($claimant_1=@mysqli_fetch_array($queryssCase_check,MYSQLI_ASSOC)){		
		$title=@'Claim Reporting No '.$claimant_1['idclaims'];
		$types_1=@$claimant_1['category'];
		$taskIdentity=@'TAS'.$claimant_1['idclaims'];
		$FullName=@$claimant_1['Claimant'];
		$ContactDetails=@$claimant_1['NOKName'];
		$PhoneNo=@$claimant_1['cellphone'];
		$NoK=@$claimant_1['NOKContacts'];
		$IdNo=@$claimant_1['id_no'];
		$ModeofPayment=@$claimant_1['mode_payment'];
		$ward=@$claimant_1['ward'];
		$village=@$claimant_1['exactlocation'];
		$subcounty=@$claimant_1['subcounty'];
		$county=@$claimant_1['county'];		
		$externalId='INC'.$claimant_1['idclaims'];
		
		if($types_1 =='Livestock' OR $types_1=='Livestock Predation'){
			$types = 'Livestock Predation';
		}elseif($types_1 =='Property Damage'){
			$types = 'Property Destruction';
		}else{
			$types = 'Crop Damage';
		}
		
	
		include('export_to_ab.php');
	}
}	

?>
							