<?php
include_once("ds/db_connect.php");	

$TimeAffected="2025-02-28 10:58:08";

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d H:i:s');
$one_invoice_no=date('YmdHis');
$Date=date('Y/m/d');

$select_claim="SELECT * FROM hwc.temp_table_delete WHERE date_paid IS NULL";
$querys_claims=@mysqli_query($dbc,$select_claim);
$nums_rows=mysqli_num_rows($querys_claims);

while($rw_claims_data=@mysqli_fetch_array($querys_claims,MYSQLI_ASSOC)){
	$task_id=$rw_claims_data['task_id'];
	$conf_id=$rw_claims_data['conf_id'];
	$idtemp_table_delete=$rw_claims_data['idtemp_table_delete'];
	
	$update_claim="UPDATE claims SET id_no='$conf_id' WHERE idclaims='$task_id'";
	$querys_update_claims=@mysqli_query($dbc,$update_claim);	
	
	$update_dele="UPDATE temp_table_delete SET date_paid='1' WHERE idtemp_table_delete='$idtemp_table_delete'";
	$querys_del=@mysqli_query($dbc,$update_dele);	
}