<?php
header("X-XSS-Protection: 1; mode=block");
ob_start();

include_once("ds/db_connect.php");

//$ipAddress = $_SERVER['REMOTE_ADDR'];
date_default_timezone_set("Africa/Nairobi");
$TimeAffected=date('Y/m/d H:i:s');

$claim_check="SELECT * FROM claims WHERE idclaims IN(70,
71,
73,
74,
75,
76,
77,
79,
80,
81,
82,
84,
85,
93,
95,
96,
98,
99,
100,
101,
103,
104,
105,
106,
110,
112,
113,
115,
116,
121,
122,
123,
126,
128,
131,
133,
135,
140,
146,
148,
152,
159,
170,
173,
178,
193,
267,
277,
1390,
4152,
6057)";
$reuser =mysqli_query($dbc,$claim_check);
while($rwNames=mysqli_fetch_array($reuser,MYSQLI_ASSOC)){
		
	$claim_id=$rwNames['idclaims'];
	
	$insertauditUPDATEpass="UPDATE claims SET status='CVO Pending' WHERE idclaims='$claim_id'";
	//$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
	
	$insertDel="DELETE FROM audit WHERE claim_id='$claim_id' AND action NOT LIKE '%KWS%'";
	$query_del=mysqli_query($dbc,$insertDel);	
	
	$insertaudit_audit="INSERT INTO audit (action, date_time, user, msg, claim_id)
		VALUES('Updating Claim Status - Claimant ID : $claim_id(cvo pending), Estimate Amount: 0','$TimeAffected','AB Entheos','System Testing','$claim_id')";
	$queryauditUpdates=mysqli_query($dbc,$insertaudit_audit);
	
	
}

?>