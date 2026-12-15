<?php
include_once("config/SchemeAdmin.php");

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d h:i:sa');
$TimeAffected=date('Y/m/d H:i:s');
$Date=date('Y/m/d');

include_once("ds/db_connect.php");	

$Claimants=@mysqli_real_escape_string($dbc,base64_decode(base64_decode($_REQUEST['case']))); 

if(empty($Claimants)){
	$Claimant=$_SESSION['Claimants'];
}else{
	$Claimant=$Claimants;
	
	$_SESSION['Claimants']=$Claimants;
}
$selectCla="SELECT cellphone, category , idclaims FROM claims WHERE idclaims='$Claimant'";
$querysCla=@mysqli_query($dbc,$selectCla);
$rwCla=@mysqli_fetch_array($querysCla,MYSQLI_ASSOC);
$idusers=@$rwCla['idclaims'];
$category=@$rwCla['category'];
$claim_type=@$rwCla['category'];
	
$selectCla_check_claim="SELECT claim_id FROM invoices WHERE claim_id='$Claimant' AND claim_type='$claim_type' AND status='Not Paid'";
$querysCla_chaeck=@mysqli_query($dbc,$selectCla_check_claim);
$nums=mysqli_num_rows($querysCla_chaeck);

if($nums > 0){	
	$msgs="Invoice Exist";

	header("Location:IEstimates?msg=$msgs");
}else{
	$selectCla="SELECT cellphone, category, Claimant, NOKContacts FROM claims WHERE idclaims='$Claimant'";
	$querysCla=@mysqli_query($dbc,$selectCla);
	$rwCla=@mysqli_fetch_array($querysCla,MYSQLI_ASSOC);
	$idusers=@$rwCla['idclaims'];
	$category=@$rwCla['category'];
	$claim_type=@$rwCla['category'];
	$cellphone=@$rwCla['cellphone'];
	$NOKContacts=@$rwCla['NOKContacts'];
	$Claimant_name=@$rwCla['Claimant'];

	$selectClaimant="SELECT claimed_amount FROM incidentestimate WHERE Claim_ID='$Claimant'";
	$querysClaimant=@mysqli_query($dbc,$selectClaimant);

	while($rwClaimant=@mysqli_fetch_array($querysClaimant,MYSQLI_ASSOC)){
		$claimed_amount=$rwClaimant['claimed_amount'];

		$sql_dats="INSERT INTO invoices (added_by,date_added, claim_id, status, amount,claimant, claim_type)
			VALUES('$user_naa','$TimeAffected','$Claimant','Not Paid','$claimed_amount','$idusers','$claim_type')";
		$result_ss = mysqli_query($dbc ,$sql_dats);	

	}	
			
	$msg="Dear $Claimant_name, This is to advice that your $claim_type claim has been approved for the amount Ksh ".number_format($claimed_amount,2).". Kindly be patient as we process the payments";
	
	$CellNo=$cellphone;	
	include('sms.php');
	
	$CellNo=$NOKContacts;
	include('sms.php');
	
	$links="invoice_gen?case=".base64_encode($Claimant);

	header("Location:$links");
}
?>