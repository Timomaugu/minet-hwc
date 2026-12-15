<?php
	include_once("config/adm.php");
	$ids=@mysqli_real_escape_string($dbc,base64_decode($_REQUEST['usr'])); 
	
	$url=$_SERVER['HTTP_REFERER'];
	
	date_default_timezone_set("Africa/Nairobi");
	$time_out=date('Y/m/d h:i:sa');
	$TimeAffected=date('Y/m/d H:i:s');
	
	$CheckMembers = "SELECT * FROM users WHERE idusers='$ids'";
	$resultUserMembers = mysqli_query($dbc,$CheckMembers);
	$rwUserDe=@mysqli_num_rows($resultUserMembers);
		
	if($rwUserDe>0){								
		$CheckMembeDel = "UPDATE users SET status ='0' WHERE idusers='$ids'";
		$resultUseDELE = mysqli_query($dbc,$CheckMembeDel);
							
		$insertaudit="INSERT INTO audit (action,date_time, user)
			VALUE('Deactivating user access : $ids','$TimeAffected','$user_naa')";
		$queryaudit=mysqli_query($dbc,$insertaudit);
	}else{
		echo 'RR'; 
	}
	//echo $url;
	header("LOCATION:users");								
?>