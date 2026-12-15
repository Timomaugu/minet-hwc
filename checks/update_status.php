<?php
include_once("../ds/db_connect.php");	

$count_s=0;

$selectCla="SELECT * FROM claims WHERE cvo='1' AND status='Approved'";
$querysCla=@mysqli_query($dbc,$selectCla);
while($rwCla=@mysqli_fetch_array($querysCla,MYSQLI_ASSOC)){
	
	$claim_id=$rwCla['idclaims'];
	
	$select_Claim="SELECT * FROM kws_form_report WHERE claim_id='$claim_id'";
	$querys_Claim=@mysqli_query($dbc,$select_Claim);
	$count_nums=mysqli_num_rows($querys_Claim);
	
	if($count_nums > 0){
		$count_s=$count_s+1;
		
		$update_claim="UPDATE claims SET status='KWS Verified' WHERE idclaims='$claim_id'";
		$querys_update_claims=@mysqli_query($dbc,$update_claim);		
	}
}

echo $count_s;
?>