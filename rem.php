<?php
@session_start();
include_once("ds/db_connect.php");

include_once("config/General.php");
            
date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d H:i:s');
$DateToday=date('Y/m/d');

$file_name=mysqli_real_escape_string($dbc,base64_decode($_REQUEST['is'])); 
$claim_id=mysqli_real_escape_string($dbc,base64_decode($_REQUEST['ii']));
$claim_id_hashed=mysqli_real_escape_string($dbc,$_REQUEST['ii']);

$Select="SELECT * FROM claims WHERE idclaims='$claim_id'";
$querysselect=@mysqli_query($dbc,$Select);
$num_count_rows=mysqli_num_rows($querysselect);

if($num_count_rows > 0){
	$Select_file="SELECT * FROM file_upload WHERE Claim_id='$claim_id' AND file_name='$file_name'";
	$querys_file=@mysqli_query($dbc,$Select_file);
	$num_count_file_name=mysqli_num_rows($querys_file);
	
	$file_to="deleted_files/".$file_name;
	$file_from="Witness_Uploads/".$file_name;
	
	if($num_count_file_name > 0){
		if(rename($file_from, $file_to)){
			$Del_file="DELETE FROM file_upload WHERE Claim_id='$claim_id' AND file_name='$file_name'";
			$querys_del_file=@mysqli_query($dbc,$Del_file);
			
			if($querys_del_file){
				$sql="INSERT INTO audit (action,date_time, user, claim_id)
					VALUES('Removing File $file_name','$time_out','$user_naa','$claim_id')";
				$result = mysqli_query($dbc ,$sql);
			}
		}
	}
}

header("location:Claim_Details.php?case=$claim_id_hashed");
?>