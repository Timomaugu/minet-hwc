<?php
header("X-XSS-Protection: 1; mode=block");
ob_start();

include_once("ds/db_connect.php");

//$ipAddress = $_SERVER['REMOTE_ADDR'];
date_default_timezone_set("Africa/Nairobi");
$TimeAffected=date('Y/m/d H:i:s');

$claim_check="SELECT * FROM hwc.audit WHERE claim_id IN (2794,
3131,3874,4620,4732,5026,5076,5280,5383,6310,6560,7014,9442,562,828,952,972,1046,1310,1543,1686,1942,2229,2241,2403,2461,2857,3072,3160,3192,3208,3263,3361,3487,
3495,3694,3983,4028,4414,5050,5055,5078,5080,5139,5182,5260,5615,5743,5744,5822,5978,5992,6589,6671,6827,6974,7625,7657,7659,7822,8082,8262,8263,8571,9091,9299,9338,9512,9546,9589,9596,9653,9657,9671,9674,9675,
10024)";
$reuser =mysqli_query($dbc,$claim_check);
while($rwNames=mysqli_fetch_array($reuser,MYSQLI_ASSOC)){
		
	$claim_id=$rwNames['claim_id'];
	$stat_1=explode('(',$rwNames['action']);
	$stat_3=explode('), Estimate Amount: ',$stat_1[1]);
	$stat_2=explode(')',$stat_1[1]);	
	$estimate_amount=$stat_3[1];	
	$claim_status=$stat_2[0];
	
	if($claim_status =='Approved' OR $claim_status=='Rejected'){
		$insertauditUPDATEpass="UPDATE claims SET status='$claim_status',paid ='$estimate_amount' WHERE idclaims='$claim_id'";
		$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
	}else{
		echo $stat_3[1]." ".$stat_2[0].'<br>';
	}
	
}

?>