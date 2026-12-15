<?php
@session_start();	
$ipAddress = $_SERVER['REMOTE_ADDR'];

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d h:i:sa');
$TimeAffected=date('Y/m/d H:i:s');
$Date=date('Y/m/d');

include_once("ds/db_connect.php");	

$Claimants=@mysqli_real_escape_string($dbc,base64_decode($_REQUEST['case'])); 

if(empty($Claimants)){
	$Claimant=@$_SESSION['Claimants'];
	
	//$sql="SELECT i.* FROM invoices i INNER JOIN (SELECT MIN(idinvoices) AS keep_id FROM invoices, approvals WHERE approvals.claim_id= invoices.claim_id AND approvals.status ='Approved' AND approvals.access_level ='CFO' AND invoices.status ='Not Paid' GROUP BY invoices.claim_id) g ON i.idinvoices=g.keep_id ORDER BY i.claim_id ASC";  

	$sql="SELECT MIN(invoices.claimant) as claimant, invoices.claim_id as claim_id, MIN(invoices.amount) as amount FROM invoices, approvals WHERE approvals.claim_id= invoices.claim_id AND approvals.status ='Approved By CFO' AND invoices.status NOT IN ('Paid','closed') AND amount > 100000 GROUP BY invoices.claim_id ORDER BY invoices.claim_id ASC";  
}else{
	$Claimant=@$Claimants;
	
	//$sql="SELECT * FROM invoices, approvals WHERE approvals.claim_id= invoices.claim_id AND approvals.status ='Approved' AND approvals.access_level ='CFO' AND invoices.status ='Not Paid' ORDER BY invoices.claim_id ASC";  

	$sql="SELECT claimant, concat(approvals.claim_id)as claim_id, amount FROM invoices, approvals WHERE approvals.claim_id= invoices.claim_id AND approvals.status ='Approved By CFO' AND invoices.status NOT IN ('Paid','closed') AND amount > 100000 ORDER BY invoices.claim_id ASC";  

}

$resultt =mysqli_query($dbc,$sql) or die(mysqli_error($dbc));
                      
                        
$filename = "Payment_File_".$time_out;  //your_file_name
$file_ending = "xls";   //file_extention


header("Content-Type: application/xls");    
header("Content-Disposition: attachment; filename=$filename.xls");  
header("Pragma: no-cache"); 
header("Expires: 0");

/*
<td>Beneficiary Mobile No</td>
<td>Task ID</td>
*/

echo '<table border="1">';  
echo '<tr>
		<td>County</td>
		<td>Transaction Type Code</td>
		<td>Debit Account Number</td>
		<td>Debit Customer Name</td>
		<td>Beneficiary Account Number</td>
		<td>Beneficiary Name</td>
		<td>Beneficiary Bank Swift CodeLocal Bank Code</td>
		<td>Purpose Code</td>
		<td>Transaction Currency</td>
		<td>Payment Amount</td>
		<td>Payment Type</td>
		<td>Service Provider</td>		
	</tr>';
while($rws_Users=mysqli_fetch_array($resultt,MYSQLI_ASSOC)){
	$ben=$rws_Users['claimant'];
	$claim_id=$rws_Users['claim_id'];
		
	$User="SELECT mode_payment,county, cellphone, Claimant,category, id_no FROM claims WHERE idclaims='$claim_id' AND status NOT IN ('closed')";

	$reuser =mysqli_query($dbc,$User);
	$rwNames=mysqli_fetch_array($reuser,MYSQLI_ASSOC);
	$user_Claimant=@$rwNames['Claimant'];
	$mode_payment=$rwNames['mode_payment'];
	$cellphone=$rwNames['cellphone'];	
	$category=$rwNames['category'];	
	$id_no=$rwNames['id_no'];	
	$county=$rwNames['county'];	
	
	$User_bank="SELECT * FROM bank_details WHERE claimant='$claim_id' ORDER BY idbank_details DESC";
	$reuser_bank=@mysqli_query($dbc,$User_bank);	
	$rwNames_bank=@mysqli_fetch_array($reuser_bank,MYSQLI_ASSOC);
	$bank_name=@$rwNames_bank['bank_name'];	
	$account_no=$rwNames_bank['account_no'];
	$added_swift_code=$rwNames_bank['swift_code'];
	
	$User_bank_swift="SELECT * FROM banks_swif_codes WHERE bank LIKE '%$bank_name%'";
	$reuser_bank_swift=@mysqli_query($dbc,$User_bank_swift);	
	$rwNames_bank_swift=@mysqli_fetch_array($reuser_bank_swift,MYSQLI_ASSOC);
	$bank_name_swift=@$rwNames_bank_swift['bank_code'];	
	
	if(str_contains(strtolower($bank_name), 'equity')){
		$type_code='BT';
		$type_OTHR='';
		$swift_code='';
	}else{
		$type_code='LBT';
		$type_OTHR='OTHR';
		
		if(empty($account_no)){			
			$swift_code='';
		}else{
			/*
			if(empty($added_swift_code)){
				$swift_code=$bank_name_swift;
			}else{
				$swift_code=$added_swift_code;
			}
			*/
			
			$swift_code=$bank_name_swift;
		}
	}
	
	if($rws_Users['amount'] >= 1000001){
		if($type_code=='BT'){
			$type_code_ef='EFT';
		}else{
			$type_code_ef='RTGS';
		}
	}else{
		$type_code_ef='EFT';
	}
	
	echo '<tr>
			<td>'.@$county.'</td>
			<td>'.$type_code.'</td>
			<td>0150284162818</td>
			<td>HUMAN WILDLIFE CONFLICT COMPENSATION</td>
			<td>'.@$rwNames_bank['account_no'].'</td>
			<td>'.@$user_Claimant.'</td>
			<td>'.@$swift_code.'</td>
			<td>'.$type_OTHR.'</td>
			<td>KES</td>
			<td>'.@number_format($rws_Users['amount'],2).'</td>	
			<td>'.$type_code_ef.'</td>
			<td></td>			
		</tr>';	

	/*	
	<td>'.@$cellphone.'</td>
	<td>TAS'.@$claim_id.'</td>
	
	if($mode_payment=='Bank Transfer' OR $category =='Death' ){
		$User_bank="SELECT * FROM bank_details WHERE claimant='$claim_id' ORDER BY idbank_details DESC";
		$reuser_bank =mysqli_query($dbc,$User_bank);
		$rwNames_bank=mysqli_fetch_array($reuser_bank,MYSQLI_ASSOC);
		
		echo '<tr>
			<td>'.@$user_Claimant.'</td>
			<td>'.@$id_no.'</td>
			<td>'.@$mode_payment.'</td>
			<td>'.@$rwNames_bank['account_no'].'</td>
			<td>'.@$rwNames_bank['account_name'].'</td>
			<td>'.@$rwNames_bank['bank_name'].'</td>
			<td>'.@$rwNames_bank['branch'].'</td>
			<td>'.@$rwNames_bank['swift_code'].'</td>
			<td>'.@number_format($rws_Users['amount'],2).'</td>	
			<td>'.@$rwNames['category'].' Claim Payment</td>
			</tr>';		
	}else{
		echo '<tr>
			<td>'.@$user_Claimant.'</td>
			<td>'.@$id_no.'</td>
			<td>'.@$mode_payment.'</td>
			<td>'.@$cellphone.'</td>
			<td>N/A</td>
			<td>N/A</td>
			<td>N/A</td>
			<td>N/A</td>
			<td>'.@number_format($rws_Users['amount'],2).'</td>	
			<td>'.@$rwNames['category'].' Claim Payment</td>
			</tr>';	
	}
	*/

}
?>