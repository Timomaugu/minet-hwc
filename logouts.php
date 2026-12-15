<?php
ob_start();
error_reporting(E_ALL^E_NOTICE);
/* Logout only destroys the session; no database connection is needed. */
session_start();
//login status

date_default_timezone_set("Africa/Nairobi");
$time_out=date('y/m/d H:i:s');

unset($_SESSION['ClientLoggedIn']);
unset($_SESSION['Register_Msg']);
unset($_SESSION['Country_client_logged_in']);
unset($_SESSION['userlogs']);
unset($_SESSION['userloggedinsss']);
unset($_SESSION['DistributionID']);
//$qryss1="UPDATE ip_address SET time_out='$time_out' WHERE user_logged='$user' and time_out='0000-00-00 00:00:00' 
//ORDER BY date_logged DESC LIMIT 1";
//$rstss1=@mysqli_query($dbc,$qryss1);
// Unset all session values
$_SESSION = array();
// get session parameters 
$params = session_get_cookie_params();

// Delete the actual cookie.
setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
// Destroy session
session_destroy();
header("Location:Claimant_logs.php");
?>