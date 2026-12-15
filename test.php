<?php
include_once("ds/db_connect.php");

$count=0;

$selectusers="SELECT * FROM claims WHERE status='closed'";
$querysUsers=@mysqli_query($dbc,$selectusers);
while($resultsQrd_users=mysqli_fetch_array($querysUsers,MYSQLI_ASSOC)){
	$claimant_id=$resultsQrd_users['idclaims'];
	
	$count=$count+1;
	
	$select_users="SELECT * FROM temp_table_delete WHERE task_id='$claimant_id'";
	$querys_Users=@mysqli_query($dbc,$select_users);
	$resultsQrd=mysqli_fetch_array($querys_Users,MYSQLI_ASSOC);
	
	$amount_paid=$resultsQrd['amount_paid'];
	$date_of_transaction=$resultsQrd['date_paid'];
	$transaction_id=$resultsQrd['conf_id'];
	
	if(!empty($amount_paid)){
		
		$sqlExits="UPDATE invoices SET amount_paid='$amount_paid', date_paid='$date_of_transaction', status='Paid', transaction_id='$transaction_id' WHERE claim_id='$claimant_id'";
		$result = mysqli_query($dbc ,$sqlExits);
	}

}
echo $count;
?>
