<?php
header("X-XSS-Protection: 1; mode=block");
ob_start();
//error_reporting(0);

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d h:i:sa');
  
@session_start();
include_once("ds/db_connect.php");

$user_naa=@mysqli_real_escape_string($dbc,$_SESSION['userlogs_d']);  
$_acc_=@mysqli_real_escape_string($dbc,$_SESSION['_acc_']);  

$select="SELECT subcounty,access,names FROM users WHERE username='$user_naa'";
$querys=@mysqli_query($dbc,$select);
$numrows=mysqli_num_rows($querys);
$rw=@mysqli_fetch_array($querys,MYSQLI_ASSOC);
$subsEC=@$rw['subcounty'];
$acc=@$rw['access'];

$explode_data=explode('@', $user_naa);

$net_user=@$explode_data['1'];


if(str_contains($net_user, 'ab')){
	$filters=" AND county IN ('taita taveta', 'laikipia', 'baringo')";
}elseif(str_contains($net_user, 'pula')){
	$filters=" AND county IN ('narok', 'kajiado', 'meru')";
}elseif(str_contains($net_user, 'minet')){
	$filters="AND category IN ('Death','Injury')";
}else{
	$filters="";
}

//Check whether the session variable SESS_MEMBER_ID is present or not
if(isset($_SESSION['userlogs_d']) == '') {
	header("location: login");
}elseif($numrows<1){
	header("location: login");
}elseif($acc==''){
	header("location: login");
}
?>