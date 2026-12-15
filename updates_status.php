<?php
include_once("ds/db_connect.php");	

$TimeAffected="2025-02-28 10:58:08";

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d H:i:s');
$one_invoice_no=date('YmdHis');
$Date=date('Y/m/d');

$user_naa="john.olima@tourism.go.ke";
$_acc_='CFO';
$login_user_to_db='CFO';
$approval_status="Approved By CFO";
$status="Approved By CFO";
$approval_note="Verified and confirmed that kws  attached photo evidences .";
$reason="Verified and confirmed that kws  attached photo evidences .";

$select_claim="SELECT category,paid, idclaims FROM hwc.claims WHERE status = 'Approved By Finance';";
$querys_claims=@mysqli_query($dbc,$select_claim);
$nums_rows=mysqli_num_rows($querys_claims);

while($rw_claims_data=@mysqli_fetch_array($querys_claims,MYSQLI_ASSOC)){
	$claim_type=$rw_claims_data['category'];
	$claim_amount=$rw_claims_data['paid'];
	$claim_id=$rw_claims_data['idclaims'];
	
	//$claims=$claims.
	//$claims=$claims.','.$claim_id;	
	
	$sql_invoice="INSERT INTO invoices (date_added, added_by, claim_id, status, amount, claim_type, one_invoice_no)
		VALUES('$TimeAffected','$user_naa','$claim_id','0','$claim_amount','$claim_type','$claim_id')";
	$result_inv = mysqli_query($dbc ,$sql_invoice);	

	$case=$claim_id;	

	$selectClainvNo="SELECT * FROM invoices WHERE claim_id='$claim_id' ORDER BY idinvoices DESC";
	$querysClainvNo=@mysqli_query($dbc,$selectClainvNo);
	$rwClainvNo=@mysqli_fetch_array($querysClainvNo,MYSQLI_ASSOC);
	$invNo=$rwClainvNo['idinvoices'];

	$st_post=$invNo;

	$selectsCase="SELECT approved_by FROM approvals WHERE claim_id='$claim_id' AND access_level ='$_acc_'";
	$queryssCase=@mysqli_query($dbc,$selectsCase);
	$nums=mysqli_num_rows($queryssCase);

	if($nums<1){										
		$sqlUser="INSERT INTO approvals (date_approved, approved_by, access_level, claim_id, status, approval_content, invoice_no)
			VALUES('$TimeAffected','$user_naa','$_acc_','$claim_id','$approval_status','$approval_note', '$invNo')"; 
		$resultUser = mysqli_query($dbc ,$sqlUser);
	}

	$update_claim="UPDATE claims SET status='$approval_status' WHERE idclaims='$claim_id'";
	$querys_update_claims=@mysqli_query($dbc,$update_claim);

	$sql="INSERT INTO audit (action,date_time, user, msg, claim_id)
		VALUES('$login_user_to_db Approving Claim - Claimant ID : $claim_id($status)','$TimeAffected','$user_naa','$reason', '$claim_id')";
	$result = mysqli_query($dbc ,$sql);		
}