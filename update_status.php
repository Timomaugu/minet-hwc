<?php
include_once("ds/db_connect.php");

$selectIncidents="SELECT * FROM claims WHERE status='Approved By PS'";
$querysIncidents=@mysqli_query($dbc,$selectIncidents);

while($rw=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC)){
	$task=$rw['idclaims'];
	
	$select_claims="SELECT * FROM audit WHERE claim_id='$task' AND action LIKE '%CFO Approving Claim - Claimant ID%' ORDER BY audit_id DESC";
	$querys_claims=@mysqli_query($dbc,$select_claims);
	$num_count=mysqli_num_rows($querys_claims);

	if($num_count > 0){		
		$claimsUpdate="UPDATE claims SET status='Approved By CFO' WHERE idclaims='$task'";
		$queryUpdate=mysqli_query($dbc,$claimsUpdate);
	}		
}
	