<?php
	include_once("config/General.php");
	$ids=@mysqli_real_escape_string($dbc,base64_decode($_REQUEST['cl'])); 
	$cls=@mysqli_real_escape_string($dbc,base64_decode($_REQUEST['cls'])); 
	$url=$_SERVER['HTTP_REFERER'];
	
	date_default_timezone_set("Africa/Nairobi");
	$time_out=date('Y/m/d h:i:sa');
	$TimeAffected=date('Y/m/d H:i:s');
	
	$CheckMembers = "SELECT * FROM incidentestimate WHERE Claim_ID='$cls' AND idIncidentEstimate='$ids'";
	$resultUserMembers = mysqli_query($dbc,$CheckMembers);
	$rwsClient=@mysqli_fetch_array($resultUserMembers,MYSQLI_ASSOC);
	$name_of_Claimant=@$rwsClient['name_of_Claimant'];
	$rwUserDe=@mysqli_num_rows($resultUserMembers);
		
		if($rwUserDe>0){								
			$CheckMembeDel = "UPDATE incidentestimate SET status ='1' WHERE Claim_ID='$cls' AND idIncidentEstimate='$ids'";
			$resultUseDELE = mysqli_query($dbc,$CheckMembeDel);
						
			$CheckMembeDeln = "UPDATE property_destroyed SET status ='1' WHERE claim_ID='$cls' AND service_provider_ID='$ids'";
			$resultUseDELEn = mysqli_query($dbc,$CheckMembeDeln);	
			
			$insertaudit="INSERT INTO audit (action,date_time, user, msg)
				VALUE('Removing Broker Claim update Claim ID : $cls Item ID = $ids','$TimeAffected','$user_naa','Claimant $name_of_Claimant')";
			$queryaudit=mysqli_query($dbc,$insertaudit);
		}else{
			echo 'RR'; 
		}
		//echo $url;
		header("LOCATION:$url");								
?>