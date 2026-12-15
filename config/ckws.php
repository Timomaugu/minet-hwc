<?php
header("X-XSS-Protection: 1; mode=block");
ob_start();
error_reporting(0);

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d h:i:sa');
  
@session_start();
include_once("ds/db_connect.php");

$user_naa=@mysqli_real_escape_string($dbc,$_SESSION['userlogs_d']);  
$_acc_=@mysqli_real_escape_string($dbc,$_SESSION['_acc_']);  

$accounts_to_check=array('Head of Account', 'Admin','KWS Outpost','GOK','Broker','Finance Team','CFO','Finance Level 2','PS','AIE','CWCC');

$selectsEC="SELECT access,subcounty FROM users WHERE username='$user_naa' AND access='$_acc_'";
$queryssEC=@mysqli_query($dbc,$selectsEC);
$numrowssEC=mysqli_num_rows($queryssEC);
$rwsEC=@mysqli_fetch_array($queryssEC,MYSQLI_ASSOC);
$subsEC=$rwsEC['subcounty'];

//Check whether the session variable SESS_MEMBER_ID is present or not
if(isset($_SESSION['userlogs_d']) == '') {
	header("location: login");
}elseif($numrowssEC<1){
	header("location: login");
}elseif(!in_array($_acc_,$accounts_to_check)){
	header("location: login");
	//echo 'checker : In AARYA'.$_acc_;
}
?>