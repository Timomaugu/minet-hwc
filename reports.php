<?php						
@session_start();
include_once("config/General.php");
$access=$_SESSION['_acc_'];
date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d h:i:sa');
$Today_Date=date('Y-m-d');
						
$DateFrom=@mysqli_real_escape_string($dbc,$_REQUEST['DateFrom']).' 00:00:00';
$DateTo=@mysqli_real_escape_string($dbc,$_REQUEST['DateTo']).' 23:59:59';
$reporttype=@mysqli_real_escape_string($dbc,$_REQUEST['reporttype']);					
$claim_type=@mysqli_real_escape_string($dbc,$_REQUEST['claim_type']);

if($reporttype=='Approved By AIE 2'){
	$reporttype="Approved By Finance";
}else{
	$reporttype=$reporttype;
}

if($reporttype=='All'){
	if($claim_type=='All'){
		$category_config="category IN ('Death','Injury','Livestock','Crop Damage','Property Damage')";
		$status_config="";
	}elseif($claim_type=='AB'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Baringo','Laikipia','Taita Taveta')";
		$status_config="";
	}elseif($claim_type=='Death'){
		$category_config="category IN ('Death')";
		$status_config="";
	}elseif($claim_type=='Injury'){
		$category_config="category IN ('Injury')";
		$status_config="";
	}elseif($claim_type=='Crop Damage'){
		$category_config="category IN ('Crop Damage')";
		$status_config="";
	}elseif($claim_type=='Property Damage'){
		$category_config="category IN ('Property Damage')";
		$status_config="";
	}elseif($claim_type=='Livestock Predation'){
		$category_config="category IN ('Livestock')";
		$status_config="";
	}elseif($claim_type=='PULA'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Meru','Narok','Kajiado')";
		$status_config="";
	}elseif($claim_type=='MINET'){
		$category_config="category IN ('Death','Injury')";
		$status_config="";
	}
}elseif($reporttype=='Approved'){
	if($claim_type=='All'){
		$category_config="category IN ('Death','Injury','Livestock','Crop Damage','Property Damage')";
		$status_config="(status ='Approved' OR paid > 0) AND ";
	}elseif($claim_type=='AB'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Baringo','Laikipia','Taita Taveta')";
		$status_config="(status ='Approved' OR paid > 0) AND ";
	}elseif($claim_type=='Death'){
		$category_config="category IN ('Death')";
		$status_config="(status ='Approved') AND ";
	}elseif($claim_type=='Injury'){
		$category_config="category IN ('Injury')";
		$status_config="(status ='Approved') AND ";
	}elseif($claim_type=='Crop Damage'){
		$category_config="category IN ('Crop Damage')";
		$status_config="(status ='Approved' OR paid > 0) AND ";
	}elseif($claim_type=='Property Damage'){
		$category_config="category IN ('Property Damage')";
		$status_config="(status ='Approved' OR paid > 0) AND ";
	}elseif($claim_type=='Livestock Predation'){
		$category_config="category IN ('Livestock')";
		$status_config="(status ='Approved' OR paid > 0) AND ";
	}elseif($claim_type=='PULA'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Meru','Narok','Kajiado')";
		$status_config="(status ='Approved' OR paid > 0) AND ";
	}elseif($claim_type=='MINET'){
		$category_config="category IN ('Death','Injury')";
		$status_config="(status ='Approved') AND ";
	}
}elseif($reporttype=='Rejected'){
	if($claim_type=='All'){
		$category_config="category IN ('Death','Injury','Livestock','Crop Damage','Property Damage')";
		$status_config="(status ='Rejected') AND ";
	}elseif($claim_type=='AB'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Baringo','Laikipia','Taita Taveta')";
		$status_config="(status ='Rejected') AND ";
	}elseif($claim_type=='Death'){
		$category_config="category IN ('Death')";
		$status_config="(status ='Rejected') AND ";
	}elseif($claim_type=='Injury'){
		$category_config="category IN ('Injury')";
		$status_config="(status ='Rejected') AND ";
	}elseif($claim_type=='Crop Damage'){
		$category_config="category IN ('Crop Damage')";
		$status_config="(status ='Rejected') AND ";
	}elseif($claim_type=='Property Damage'){
		$category_config="category IN ('Property Damage')";
		$status_config="(status ='Rejected') AND ";
	}elseif($claim_type=='Livestock Predation'){
		$category_config="category IN ('Livestock')";
		$status_config="(status ='Rejected') AND ";
	}elseif($claim_type=='PULA'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Meru','Narok','Kajiado')";
		$status_config="(status ='Rejected') AND ";
	}elseif($claim_type=='MINET'){
		$category_config="category IN ('Death','Injury')";
		$status_config="(status ='Rejected') AND ";
	}
}elseif($reporttype=='Paid'){
	if($claim_type=='All'){
		$category_config="category IN ('Death','Injury','Livestock','Crop Damage','Property Damage')";
		$status_config="(status ='Paid') AND ";
	}elseif($claim_type=='AB'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Baringo','Laikipia','Taita Taveta')";
		$status_config="(status ='Paid') AND ";
	}elseif($claim_type=='Death'){
		$category_config="category IN ('Death')";
		$status_config="(status ='Paid') AND ";
	}elseif($claim_type=='Injury'){
		$category_config="category IN ('Injury')";
		$status_config="(status ='Paid') AND ";
	}elseif($claim_type=='Crop Damage'){
		$category_config="category IN ('Crop Damage')";
		$status_config="(status ='Paid') AND ";
	}elseif($claim_type=='Property Damage'){
		$category_config="category IN ('Property Damage')";
		$status_config="(status ='Paid') AND ";
	}elseif($claim_type=='Livestock Predation'){
		$category_config="category IN ('Livestock')";
		$status_config="(status ='Paid') AND ";
	}elseif($claim_type=='PULA'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Meru','Narok','Kajiado')";
		$status_config="(status ='Paid') AND ";
	}elseif($claim_type=='MINET'){
		$category_config="category IN ('Death','Injury')";
		$status_config="(status ='Paid') AND ";
	}
}elseif($reporttype=='Reported'){
	if($claim_type=='All'){
		$category_config="category IN ('Death','Injury','Livestock','Crop Damage','Property Damage')";
		$status_config="(status ='Reported') AND ";
	}elseif($claim_type=='AB'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Baringo','Laikipia','Taita Taveta')";
		$status_config="(status ='Reported') AND ";
	}elseif($claim_type=='Death'){
		$category_config="category IN ('Death')";
		$status_config="(status ='Reported') AND ";
	}elseif($claim_type=='Injury'){
		$category_config="category IN ('Injury')";
		$status_config="(status ='Reported') AND ";
	}elseif($claim_type=='Crop Damage'){
		$category_config="category IN ('Crop Damage')";
		$status_config="(status ='Reported') AND ";
	}elseif($claim_type=='Property Damage'){
		$category_config="category IN ('Property Damage')";
		$status_config="(status ='Reported') AND ";
	}elseif($claim_type=='Livestock Predation'){
		$category_config="category IN ('Livestock')";
		$status_config="(status ='Reported') AND ";
	}elseif($claim_type=='PULA'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Meru','Narok','Kajiado')";
		$status_config="(status ='Reported') AND ";
	}elseif($claim_type=='MINET'){
		$category_config="category IN ('Death','Injury')";
		$status_config="(status ='Reported') AND ";
	}
}elseif($reporttype=='Verified'){
	if($claim_type=='All'){
		$category_config="category IN ('Death','Injury','Livestock','Crop Damage','Property Damage')";
		$status_config="status IN ('Verified','Approved') AND ";
	}elseif($claim_type=='AB'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Baringo','Laikipia','Taita Taveta')";
		$status_config="status IN ('Verified','Approved') AND ";
	}elseif($claim_type=='Death'){
		$category_config="category IN ('Death')";
		$status_config="(status ='Verified') AND ";
	}elseif($claim_type=='Injury'){
		$category_config="category IN ('Injury')";
		$status_config="(status ='Verified') AND ";
	}elseif($claim_type=='Crop Damage'){
		$category_config="category IN ('Crop Damage')";
		$status_config="status IN ('Verified','Approved') AND ";
	}elseif($claim_type=='Property Damage'){
		$category_config="category IN ('Property Damage')";
		$status_config="status IN ('Verified','Approved') AND ";
	}elseif($claim_type=='Livestock Predation'){
		$category_config="category IN ('Livestock')";
		$status_config="status IN ('Verified','Approved') AND ";
	}elseif($claim_type=='PULA'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Meru','Narok','Kajiado')";
		$status_config="status IN ('Verified','Approved') AND ";
	}elseif($claim_type=='MINET'){
		$category_config="category IN ('Death','Injury')";
		$status_config="(status ='Verified') AND ";
	}
}elseif($reporttype=='Declined By AIE'){
	if($claim_type=='All'){
		$category_config="category IN ('Death','Injury','Livestock','Crop Damage','Property Damage')";
		$status_config="(status ='Declined By AIE') AND ";
	}elseif($claim_type=='AB'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Baringo','Laikipia','Taita Taveta')";
		$status_config="(status ='Declined By AIE') AND ";
	}elseif($claim_type=='Death'){
		$category_config="category IN ('Death')";
		$status_config="(status ='Declined By AIE') AND ";
	}elseif($claim_type=='Injury'){
		$category_config="category IN ('Injury')";
		$status_config="(status ='Declined By AIE') AND ";
	}elseif($claim_type=='Crop Damage'){
		$category_config="category IN ('Crop Damage')";
		$status_config="(status ='Declined By AIE') AND ";
	}elseif($claim_type=='Property Damage'){
		$category_config="category IN ('Property Damage')";
		$status_config="(status ='Declined By AIE') AND ";
	}elseif($claim_type=='Livestock Predation'){
		$category_config="category IN ('Livestock')";
		$status_config="(status ='Declined By AIE') AND ";
	}elseif($claim_type=='PULA'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Meru','Narok','Kajiado')";
		$status_config="(status ='Declined By AIE') AND ";
	}elseif($claim_type=='MINET'){
		$category_config="category IN ('Death','Injury')";
		$status_config="(status ='Declined By AIE') AND ";
	}
}elseif($reporttype=='KWS Rejected'){
	if($claim_type=='All'){
		$category_config="category IN ('Death','Injury','Livestock','Crop Damage','Property Damage')";
		$status_config="(status ='KWS Rejected') AND ";
	}elseif($claim_type=='AB'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Baringo','Laikipia','Taita Taveta')";
		$status_config="(status ='KWS Rejected') AND ";
	}elseif($claim_type=='Death'){
		$category_config="category IN ('Death')";
		$status_config="(status ='KWS Rejected') AND ";
	}elseif($claim_type=='Injury'){
		$category_config="category IN ('Injury')";
		$status_config="(status ='KWS Rejected') AND ";
	}elseif($claim_type=='Crop Damage'){
		$category_config="category IN ('Crop Damage')";
		$status_config="(status ='KWS Rejected') AND ";
	}elseif($claim_type=='Property Damage'){
		$category_config="category IN ('Property Damage')";
		$status_config="(status ='KWS Rejected') AND ";
	}elseif($claim_type=='Livestock Predation'){
		$category_config="category IN ('Livestock')";
		$status_config="(status ='KWS Rejected') AND ";
	}elseif($claim_type=='PULA'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Meru','Narok','Kajiado')";
		$status_config="(status ='KWS Rejected') AND ";
	}elseif($claim_type=='MINET'){
		$category_config="category IN ('Death','Injury')";
		$status_config="(status ='KWS Rejected') AND ";
	}
}elseif($reporttype=='KWS Verified'){
	if($claim_type=='All'){
		$category_config="category IN ('Death','Injury','Livestock','Crop Damage','Property Damage')";
		$status_config="(status ='KWS Verified') AND ";
	}elseif($claim_type=='AB'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Baringo','Laikipia','Taita Taveta')";
		$status_config="(status ='KWS Verified') AND ";
	}elseif($claim_type=='Death'){
		$category_config="category IN ('Death')";
		$status_config="(status ='KWS Verified') AND ";
	}elseif($claim_type=='Injury'){
		$category_config="category IN ('Injury')";
		$status_config="(status ='KWS Verified') AND ";
	}elseif($claim_type=='Crop Damage'){
		$category_config="category IN ('Crop Damage')";
		$status_config="(status ='KWS Verified') AND ";
	}elseif($claim_type=='Property Damage'){
		$category_config="category IN ('Property Damage')";
		$status_config="(status ='KWS Verified') AND ";
	}elseif($claim_type=='Livestock Predation'){
		$category_config="category IN ('Livestock')";
		$status_config="(status ='KWS Verified') AND ";
	}elseif($claim_type=='PULA'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Meru','Narok','Kajiado')";
		$status_config="(status ='KWS Verified') AND ";
	}elseif($claim_type=='MINET'){
		$category_config="category IN ('Death','Injury')";
		$status_config="(status ='KWS Verified') AND ";
	}
}elseif($reporttype=='Approved By AIE'){
	if($claim_type=='All'){
		$category_config="category IN ('Death','Injury','Livestock','Crop Damage','Property Damage')";
		$status_config="(status ='Approved By AIE') AND ";
	}elseif($claim_type=='AB'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Baringo','Laikipia','Taita Taveta')";
		$status_config="(status ='Approved By AIE') AND ";
	}elseif($claim_type=='Death'){
		$category_config="category IN ('Death')";
		$status_config="(status ='Approved By AIE') AND ";
	}elseif($claim_type=='Injury'){
		$category_config="category IN ('Injury')";
		$status_config="(status ='Approved By AIE') AND ";
	}elseif($claim_type=='Crop Damage'){
		$category_config="category IN ('Crop Damage')";
		$status_config="(status ='Approved By AIE') AND ";
	}elseif($claim_type=='Property Damage'){
		$category_config="category IN ('Property Damage')";
		$status_config="(status ='Approved By AIE') AND ";
	}elseif($claim_type=='Livestock Predation'){
		$category_config="category IN ('Livestock')";
		$status_config="(status ='Approved By AIE') AND ";
	}elseif($claim_type=='PULA'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Meru','Narok','Kajiado')";
		$status_config="(status ='Approved By AIE') AND ";
	}elseif($claim_type=='MINET'){
		$category_config="category IN ('Death','Injury')";
		$status_config="(status ='Approved By AIE') AND ";
	}
}elseif($reporttype=='Approved By Finance'){
	if($claim_type=='All'){
		$category_config="category IN ('Death','Injury','Livestock','Crop Damage','Property Damage')";
		$status_config="(status ='Approved By Finance') AND ";
	}elseif($claim_type=='AB'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Baringo','Laikipia','Taita Taveta')";
		$status_config="(status ='Approved By Finance') AND ";
	}elseif($claim_type=='Death'){
		$category_config="category IN ('Death')";
		$status_config="(status ='Approved By Finance') AND ";
	}elseif($claim_type=='Injury'){
		$category_config="category IN ('Injury')";
		$status_config="(status ='Approved By Finance') AND ";
	}elseif($claim_type=='Crop Damage'){
		$category_config="category IN ('Crop Damage')";
		$status_config="(status ='Approved By Finance') AND ";
	}elseif($claim_type=='Property Damage'){
		$category_config="category IN ('Property Damage')";
		$status_config="(status ='Approved By Finance') AND ";
	}elseif($claim_type=='Livestock Predation'){
		$category_config="category IN ('Livestock')";
		$status_config="(status ='Approved By Finance') AND ";
	}elseif($claim_type=='PULA'){
		$category_config="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Meru','Narok','Kajiado')";
		$status_config="(status ='Approved By Finance') AND ";
	}elseif($claim_type=='MINET'){
		$category_config="category IN ('Death','Injury')";
		$status_config="(status ='Approved By Finance') AND ";
	}
}


/*
if($claim_type=='Death and Injury'){
	$types_claim="category IN ('Death','Injury')";
}elseif($claim_type=='All'){
	$types_claim="category IN ('Death','Injury','Livestock','Crop Damage','Property Damage')";
}elseif($claim_type=='AB'){
	$types_claim="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Baringo','Laikipia','Taita Taveta')";
}elseif($claim_type=='PULA'){
	$types_claim="category IN ('Livestock','Crop Damage','Property Damage') AND county IN('Meru','Narok','Kajiado')";
}elseif($claim_type=='MINET'){
	$types_claim="category IN ('Death','Injury')";
}else{
	$types_claim="category IN ('$claim_type')";
}

if($reporttype=='All'){
	$sqls="SELECT * FROM claims WHERE $category_config AND datereported between '$DateFrom' AND '$DateTo'"; 
	$sqls_analysis="SELECT county, sum(paid)as paids, count(idclaims)as numbers FROM claims WHERE $category_config AND datereported between '$DateFrom' AND '$DateTo' GROUP BY county"; 
}else{
	$sqls="SELECT * FROM claims WHERE $category_config AND status='$reporttype' AND datereported between '$DateFrom' AND '$DateTo'"; 
	$sqls_analysis="SELECT county, sum(paid)as paids, count(idclaims)as numbers FROM claims WHERE $category_config AND status='$reporttype' AND datereported between '$DateFrom' AND '$DateTo' GROUP BY county"; 
}
*/

$sqls="SELECT * FROM claims WHERE $category_config AND $status_config datereported between '$DateFrom' AND '$DateTo'"; 
$sqls_analysis="SELECT county, sum(paid)as paids, count(idclaims)as numbers FROM claims WHERE status NOT IN('rejected','declined') AND $category_config AND $status_config datereported between '$DateFrom' AND '$DateTo' GROUP BY county"; 

//echo $sqls;


//echo $sqls_analysis;
$results_analysis =mysqli_query($dbc,$sqls_analysis);	
$results =mysqli_query($dbc,$sqls);
$filename = $reporttype." ".$access." Reports ".$time_out;  //your_file_name			


header("Content-Type: application/xls");    
header("Content-Disposition: attachment; filename=$filename.xls");  
header("Pragma: no-cache"); 
header("Expires: 0");	



echo '<table border="1">';

	echo'<tr>
		<th></th>
		<th>Analysis</th>
		<th></th>
	</tr>
	<tr>
		<th>County</th>
		<th>Amount Approved</th>
		<th>Claims Count</th>
	</tr>';

	while($RowsData_analysis=mysqli_fetch_array($results_analysis)){
		echo '<tr>
		<td>'. $RowsData_analysis['county'].'</td>
		<td>'. number_format($RowsData_analysis['paids'],2).'</td>
		<td>'. number_format($RowsData_analysis['numbers']).'</td>';							
		echo '</tr>';
	}
	echo '<tr></tr>';
	
	
	echo '<tr>
			<th>Task ID</th>
			<th>Category</th>
			<th>Date Reported</th>
			<th>Date of Incident</th>
			<th>Animal Causation</th>
			<th>County</th>
			<th>Sub-County</th>
			<th>Exact Location</th>
			<th>GPS coordinates</th>			
			<th>Name Of Claimant</th>
			<th>Claimant ID</th>			
			<th>NOK Name</th>			
			<th>Contacts</th>		
			<th>NOK ID</th>
			<th>NOK Contact</th>
			
			<th>Bank Name</th>	
			<th>Account Name</th>	
			<th>Account No</th>	
			<th>Branch</th>	
			<th>Swift Code</th>	
			
			<th>Preliminary Reserved Claim Estimate Amount</th>
			<th>Approved and Recommended for payment Amount</th>
			<th>Paid Amount1</th>
			<th>Paid Amount 2</th>
			<th>Outstanding Balance pending payment</th>			
			<th>Status</th>
			<th>Reason</th>
			<th>Payment Ref</th>
		</tr>';
	echo $reporttype;
	
	
while($RowsData=mysqli_fetch_array($results)){	
	
	$paid=(float)$RowsData['paid'];
	$claim_status=$RowsData['status'];
	$claim_idclaims=$RowsData['idclaims'];
	
	$select_claim="SELECT * FROM audit WHERE claim_id='$claim_idclaims' ORDER BY audit_id DESC";
	$querys_claims=@mysqli_query($dbc,$select_claim);
	$rwClaimant=@mysqli_fetch_array($querys_claims,MYSQLI_ASSOC);
	$reasons=$rwClaimant['msg'];
	
	$select_bank_details="SELECT bank_name, account_no, branch, account_name, swift_code FROM bank_details WHERE claimant='$claim_idclaims'";
	$querys_bank_details=@mysqli_query($dbc,$select_bank_details);
	$rwClaimant_bank_details=@mysqli_fetch_array($querys_bank_details,MYSQLI_ASSOC);
	
	$select_claim_animal="SELECT livestock_species_responsible FROM damages WHERE Claim_ID='$claim_idclaims'";
	$querys_claims_animal=@mysqli_query($dbc,$select_claim_animal);
	$rwClaimant_animal=@mysqli_fetch_array($querys_claims_animal,MYSQLI_ASSOC);
	$reasons_aimal=$rwClaimant_animal['livestock_species_responsible'];

	/* Payment reference, written by the payment-file upload (payment_file_upload.php)
	   into invoices.transaction_id. One column serves both M-Pesa and EFT settlements.
	   A claim can hold more than one invoices row, so take the newest rather than
	   joining - a join would duplicate claim rows in the report. Blank for claims
	   that have not been paid, or paid without a reference being captured. */
	$select_payment_ref="SELECT transaction_id FROM invoices WHERE claim_id='$claim_idclaims' AND transaction_id IS NOT NULL AND transaction_id<>'' ORDER BY idinvoices DESC LIMIT 1";
	$querys_payment_ref=@mysqli_query($dbc,$select_payment_ref);
	$rwClaimant_payment_ref=$querys_payment_ref ? @mysqli_fetch_array($querys_payment_ref,MYSQLI_ASSOC) : null;
	$payment_ref=$rwClaimant_payment_ref ? trim((string)$rwClaimant_payment_ref['transaction_id']) : '';

	if($claim_status=='Reported'){
		if($paid > 100){
			$status="Approved";
		}else{
			$status=$RowsData['status'];
		}
	}else{
		$status=$RowsData['status'];
	}
	
	
	
	if(strtolower($status) =='declined' OR strtolower($status) =='rejected'){
		$reasons=$reasons;
		$paid=0;
	}else{
		$reasons='';
		$paid=(float)$RowsData['paid'];
	}
	
	$status=str_replace('Approved By Finance','Approved By AIE 2nd Approval',$status);
	
	
	
	echo '<tr>
		<td>TAS'. $RowsData['idclaims'].'</td>
		<td>'. $RowsData['category'].'</td>
		<td>'. $RowsData['datereported'].'</td>
		<td>'. $RowsData['datereported'].'</td>
		<td>'. $reasons_aimal.'</td>
		<td>'. $RowsData['county'].'</td>
		<td>'. $RowsData['subcounty'].'</td>
		<td>'. $RowsData['exactlocation'].'</td>
		<td>'. $RowsData['claimant_gps_location'].'</td>			
		<td>'. $RowsData['Claimant'].'</td>
		<td>'. $RowsData['id_no'].'</td>
		<td>'. $RowsData['NOKName'].'</td>
		<td>'. $RowsData['NOKContacts'].'</td>	
		<td></td>			
		<td>'. $RowsData['cellphone'].'</td>
		
		<td>'. $rwClaimant_bank_details['bank_name'].'</td>
		<td>'. $rwClaimant_bank_details['account_name'].'</td>
		<td>'. $rwClaimant_bank_details['account_no'].'</td>
		<td>'. $rwClaimant_bank_details['branch'].'</td>
		<td>'. $rwClaimant_bank_details['swift_code'].'</td>
		
		<td>'. number_format((float)$RowsData['Preliminary_Reserve_Amount'],2).'</td>		
		<td>'. number_format($paid,2).'</td>		
			
		<td></td>
		<td></td>
		<td></td>
		<td>'. $status.'</td>
		<td>'. $reasons.'</td>
		<td>'. htmlspecialchars($payment_ref,ENT_QUOTES,'UTF-8').'</td>
		';
	echo '</tr>';							
}

echo '</table>';	
					
?>					

