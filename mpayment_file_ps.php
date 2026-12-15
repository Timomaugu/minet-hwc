<?php
@session_start();	
$ipAddress = $_SERVER['REMOTE_ADDR'];

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d h:i:sa');
$TimeAffected=date('Y/m/d H:i:s');
$Date=date('Y/m/d');

include_once("ds/db_connect.php");	
/** M-Pesa number accepted with the collected-data payload, or ''. */
function hwc_download_mpesa_number($dbc, $claimId) {
	static $cache = array();
	$key = (string) $claimId;
	if (array_key_exists($key, $cache)) {
		return $cache[$key];
	}
	$cid = mysqli_real_escape_string($dbc, $key);
	$q = @mysqli_query($dbc, "SELECT mpesa_number FROM hwc_claim_state WHERE claim_id='$cid' LIMIT 1");
	$row = $q ? mysqli_fetch_assoc($q) : null;
	$cache[$key] = $row ? (string) $row['mpesa_number'] : '';
	return $cache[$key];
}

$Claimants=@mysqli_real_escape_string($dbc,base64_decode($_REQUEST['case'])); 

if(empty($Claimants)){
	$Claimant=@$_SESSION['Claimants'];
	
	//$sql="SELECT i.* FROM invoices i INNER JOIN (SELECT MIN(idinvoices) AS keep_id FROM invoices, approvals WHERE approvals.claim_id= invoices.claim_id AND approvals.status ='Approved' AND approvals.access_level ='CFO' AND invoices.status ='Not Paid' GROUP BY invoices.claim_id) g ON i.idinvoices=g.keep_id ORDER BY i.claim_id ASC";  
	$sql="SELECT MIN(invoices.claimant) as claimant, invoices.claim_id as claim_id, MIN(invoices.amount) as amount FROM invoices, approvals WHERE approvals.claim_id= invoices.claim_id AND approvals.status ='Approved By CFO' AND invoices.status !='Paid' AND (amount > 0 AND amount <= 100000) GROUP BY invoices.claim_id ORDER BY invoices.claim_id ASC";  
	$sql_above100k="SELECT MIN(invoices.claimant) as claimant, invoices.claim_id as claim_id, MIN(invoices.amount) as amount FROM invoices, approvals WHERE approvals.claim_id= invoices.claim_id AND approvals.status ='Approved By CFO' AND invoices.status !='Paid' AND amount > 100000 GROUP BY invoices.claim_id ORDER BY invoices.claim_id ASC";  
}else{
	$Claimant=@$Claimants;
	
	//$sql="SELECT * FROM invoices, approvals WHERE approvals.claim_id= invoices.claim_id AND approvals.status ='Approved' AND approvals.access_level ='CFO' AND invoices.status ='Not Paid' ORDER BY invoices.claim_id ASC";  
	$sql="SELECT claimant, concat(approvals.claim_id)as claim_id, amount FROM invoices, approvals WHERE approvals.claim_id= invoices.claim_id AND approvals.status ='Approved By CFO' AND invoices.status !='Paid' AND (amount > 0 AND amount <= 100000) ORDER BY invoices.claim_id ASC";  
	$sql_above100k="SELECT claimant, concat(approvals.claim_id)as claim_id, amount FROM invoices, approvals WHERE approvals.claim_id= invoices.claim_id AND approvals.status ='Approved By CFO' AND invoices.status !='Paid' AND amount > 100000 ORDER BY invoices.claim_id ASC";  
}

$resultt =mysqli_query($dbc,$sql) or die(mysqli_error($dbc));
$resultt_above =mysqli_query($dbc,$sql_above100k) or die(mysqli_error($dbc));                      
                        
$filename = "Mpesa_Payment_File_".$time_out;  //your_file_name
$file_ending = "xls";   //file_extention


header("Content-Type: application/xls");    
header("Content-Disposition: attachment; filename=$filename.xls");  
header("Pragma: no-cache"); 
header("Expires: 0");


echo '<table border="1">';  
echo '<tr>
<td>DEBIT ACCOUNT</td><td>
	BENEFICIARY NAME</td><td>
	BENEFICIARY ID No</td><td>
	CURRENCY</td><td>
	AMOUNT</td><td>
	PROVIDER</td><td>
	BENEFICIARY NUMBER</td>
	<td>TASK ID</td>
<td>MPESA NUMBER</td>
</tr>';
while($rws_Users=mysqli_fetch_array($resultt,MYSQLI_ASSOC)){
	$ben=$rws_Users['claimant'];
	$claim_id=$rws_Users['claim_id'];

	$User="SELECT mode_payment, cellphone, Claimant,category, id_no, datereported FROM claims WHERE idclaims='$claim_id' AND status NOT IN ('closed')";
	$reuser =mysqli_query($dbc,$User);
	$rwNames=mysqli_fetch_array($reuser,MYSQLI_ASSOC);
	$user_Claimant = @$rwNames['Claimant'];
	$mode_payment = @$rwNames['mode_payment'];
	$cellphone = @$rwNames['cellphone'];	
	$category = @$rwNames['category'];	
	$id_no = @$rwNames['id_no'];	
	$date_reported = @$rwNames['datereported'];	
	$datereported = @strtotime($rwNames['datereported']);	
	
	/*
	if($datereported >= strtotime('2025-11-30')){
		
	}else{
	*/		
		if($rws_Users['amount'] > 0 AND $rws_Users['amount'] <= 100000){	
			if(empty($user_Claimant)){
				
			}else{
				echo "<tr>
					<td style='mso-number-format:\"\\@\";'>0150284162818</td>
					<td>".@$user_Claimant."</td>
					<td style='mso-number-format:\"\\@\";'>".@$id_no."</td>
					<td>KES</td>
					<td>".$rws_Users['amount']."</td>
					<td>MPESA</td>
					<td style='mso-number-format:\"\\@\";'>".@$cellphone."</td>
					<td>TAS".@$claim_id."</td>
				<td>". htmlspecialchars(hwc_download_mpesa_number($dbc, $claim_id)) . "</td>
				</tr>";	
			}
		}
	//}
}

while($rws_Users_above=mysqli_fetch_array($resultt_above,MYSQLI_ASSOC)){
	$ben=$rws_Users_above['claimant'];
	$claim_id=$rws_Users_above['claim_id'];

	$User="SELECT mode_payment, cellphone, Claimant,category, id_no FROM claims WHERE idclaims='$claim_id' AND status NOT IN ('closed')";
	$reuser =mysqli_query($dbc,$User);
	$rwNames=mysqli_fetch_array($reuser,MYSQLI_ASSOC);
	$user_Claimant=@$rwNames['Claimant'];
	$mode_payment=$rwNames['mode_payment'];
	$cellphone=$rwNames['cellphone'];	
	$category=$rwNames['category'];	
	$id_no=$rwNames['id_no'];	
	
	$User_bank="SELECT * FROM bank_details WHERE claimant='$claim_id' ORDER BY idbank_details DESC";
	$reuser_bank=@mysqli_query($dbc,$User_bank);	
	$rwNames_bank=@mysqli_fetch_array($reuser_bank,MYSQLI_ASSOC);
	$bank_name=@$rwNames_bank['bank_name'];	
	$account_no=@$rwNames_bank['account_no'];
	$added_swift_code=@$rwNames_bank['swift_code'];
	
	if($rws_Users_above['amount'] > 100000 AND $rws_Users_above['amount'] < 250000){
		if(empty($account_no)){			
			echo "<tr>
				<td style='mso-number-format:\"\\@\";'>0150284162818</td>
				<td>".@$user_Claimant."</td>
				<td style='mso-number-format:\"\\@\";'>".@$id_no."</td>
				<td>KES</td>
				<td>".$rws_Users_above['amount']."</td>
				<td>MPESA</td>
				<td style='mso-number-format:\"\\@\";'>".@$cellphone."</td>
				<td>TAS".@$claim_id."</td>
			<td>". htmlspecialchars(hwc_download_mpesa_number($dbc, $claim_id)) . "</td>
			</tr>";	
		}
	}
}
?>