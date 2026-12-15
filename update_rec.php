<?php
include_once("config/General.php");

$selectIncidents="SELECT * FROM table_test";
$querysIncidents=@mysqli_query($dbc,$selectIncidents);

while($rw=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC)){
	$claim_identity=$rw['claim_identity'];
	$amount=$rw['amount'];
			
	$claimsUpdate="UPDATE claims SET paid=$amount WHERE idclaims='$claim_identity'";
	$queryUpdate=mysqli_query($dbc,$claimsUpdate);									
}
	