<?php
include_once("ds/db_connect.php");	

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d H:i:s');
$one_invoice_no=date('YmdHis');
$Date=date('Y/m/d');

$select_claim="SELECT category,paid, idclaims FROM hwc.claims WHERE status = 'Approved'";
$querys_claims=@mysqli_query($dbc,$select_claim);
$nums_rows=mysqli_num_rows($querys_claims);

while($rw_claims_data=@mysqli_fetch_array($querys_claims,MYSQLI_ASSOC)){
	$claim_type=$rw_claims_data['category'];
	$claim_amount=$rw_claims_data['paid'];
	$claim_id=$rw_claims_data['idclaims'];

	$selectClainvNo="SELECT * FROM audit WHERE claim_id='$claim_id' AND action like '%Approved By CFO%' ORDER BY claim_id DESC";
	$querysClainvNo=@mysqli_query($dbc,$selectClainvNo);
	$counts=mysqli_num_rows($querysClainvNo);
	
	if($counts > 0){
		$update_claim="UPDATE claims SET status='Approved By CFO' WHERE idclaims='$claim_id'";
		$querys_update_claims=@mysqli_query($dbc,$update_claim);
	}	
}