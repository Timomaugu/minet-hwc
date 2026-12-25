<?php

@session_start();
@define("LOG_FILE", "HWC_downloads.log");

// One shared connection; credentials live only in ds/db_connect.php.
require_once __DIR__ . '/../ds/db_connect.php';

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d h:i:sa');
$Today_Date=date('Y-m-d');

/*
$DateFrom=@mysqli_real_escape_string($dbc,$_REQUEST['DateFrom']).' 00:00:00';
$DateTo=@mysqli_real_escape_string($dbc,$_REQUEST['DateTo']).' 23:59:59';
$reporttype=@mysqli_real_escape_string($dbc,$_REQUEST['reporttype']);
$claim_type=@mysqli_real_escape_string($dbc,$_REQUEST['claim_type']);
*/

if($reporttype=='All'){
	if($claim_type=='All'){
		$category_config="category IN ('','Death','Injury','Livestock','Crop Damage','Property Damage')";
		$status_config="";
	}elseif($claim_type=='AB'){
		$category_config="category IN ('','Livestock','Crop Damage','Property Damage') AND county IN('Baringo','Laikipia','Taita Taveta')";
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
}elseif($reporttype=='CVO'){
	if($claim_type=='All'){
		$category_config="category IN ('','Death','Injury','Livestock','Crop Damage','Property Damage')";
		$status_config="status IN('cvo pending','reported','Acknowledged', 'Assigned', 'Onsite', 'Travel') AND ";
	}elseif($claim_type=='AB'){
		$category_config="category IN ('','Livestock','Crop Damage','Property Damage') AND county IN('Baringo','Laikipia','Taita Taveta')";
		$status_config="status IN('cvo pending','reported','Acknowledged', 'Assigned', 'Onsite', 'Travel') AND ";
	}elseif($claim_type=='Death'){
		$category_config="category IN ('Death')";
		$status_config="status IN('cvo pending','reported','Acknowledged', 'Assigned', 'Onsite', 'Travel') AND ";
	}elseif($claim_type=='Injury'){
		$category_config="category IN ('Injury')";
		$status_config="status IN('cvo pending','reported','Acknowledged', 'Assigned', 'Onsite', 'Travel') AND ";
	}elseif($claim_type=='Crop Damage'){
		$category_config="category IN ('Crop Damage')";
		$status_config="status IN('cvo pending','reported','Acknowledged', 'Assigned', 'Onsite', 'Travel') AND ";
	}elseif($claim_type=='Property Damage'){
		$category_config="category IN ('Property Damage')";
		$status_config="status IN('cvo pending','reported','Acknowledged', 'Assigned', 'Onsite', 'Travel') AND ";
	}elseif($claim_type=='Livestock Predation'){
		$category_config="category IN ('Livestock')";
		$status_config="status IN('cvo pending','reported','Acknowledged', 'Assigned', 'Onsite', 'Travel') AND ";
	}elseif($claim_type=='PULA'){
		$category_config="category IN ('','Livestock','Crop Damage','Property Damage') AND county IN('Meru','Narok','Kajiado')";
		$status_config="status IN('cvo pending','reported','Acknowledged', 'Assigned', 'Onsite', 'Travel') AND ";
	}elseif($claim_type=='MINET'){
		$category_config="category IN ('','Death','Injury')";
		$status_config="status IN('cvo pending','reported','Acknowledged', 'Assigned', 'Onsite', 'Travel') AND ";
	}
}elseif($reporttype=='PAID'){
	if($claim_type=='All'){
		$category_config="category IN ('','Death','Injury','Livestock','Crop Damage','Property Damage')";
		$status_config="(status ='closed') AND ";
	}elseif($claim_type=='AB'){
		$category_config="category IN ('','Livestock','Crop Damage','Property Damage') AND county IN('Baringo','Laikipia','Taita Taveta')";
		$status_config="(status ='closed') AND ";
	}elseif($claim_type=='Death'){
		$category_config="category IN ('Death')";
		$status_config="(status ='closed') AND ";
	}elseif($claim_type=='Injury'){
		$category_config="category IN ('Injury')";
		$status_config="(status ='closed') AND ";
	}elseif($claim_type=='Crop Damage'){
		$category_config="category IN ('Crop Damage')";
		$status_config="(status ='closed') AND ";
	}elseif($claim_type=='Property Damage'){
		$category_config="category IN ('Property Damage')";
		$status_config="(status ='closed') AND ";
	}elseif($claim_type=='Livestock Predation'){
		$category_config="category IN ('Livestock')";
		$status_config="(status ='closed') AND ";
	}elseif($claim_type=='PULA'){
		$category_config="category IN ('','Livestock','Crop Damage','Property Damage') AND county IN('Meru','Narok','Kajiado')";
		$status_config="(status ='closed') AND ";
	}elseif($claim_type=='MINET'){
		$category_config="category IN ('','Death','Injury')";
		$status_config="(status ='closed') AND ";
	}
}elseif($reporttype=='CFO'){
	if($claim_type=='All'){
		$category_config="category IN ('','Death','Injury','Livestock','Crop Damage','Property Damage')";
		$status_config="status IN ('Approved By PS','Deferred By PS') AND ";
	}elseif($claim_type=='AB'){
		$category_config="category IN ('','Livestock','Crop Damage','Property Damage') AND county IN('Baringo','Laikipia','Taita Taveta')";
		$status_config="status IN ('Approved By PS') AND ";
	}elseif($claim_type=='Death'){
		$category_config="category IN ('Death')";
		$status_config="status IN ('Approved By PS') AND ";
	}elseif($claim_type=='Injury'){
		$category_config="category IN ('Injury')";
		$status_config="status IN ('Approved By PS') AND ";
	}elseif($claim_type=='Crop Damage'){
		$category_config="category IN ('Crop Damage')";
		$status_config="status IN ('Approved By PS') AND ";
	}elseif($claim_type=='Property Damage'){
		$category_config="category IN ('Property Damage')";
		$status_config="status IN ('Approved By PS') AND ";
	}elseif($claim_type=='Livestock Predation'){
		$category_config="category IN ('Livestock')";
		$status_config="status IN ('Approved By PS') AND ";
	}elseif($claim_type=='PULA'){
		$category_config="category IN ('','Livestock','Crop Damage','Property Damage') AND county IN('Meru','Narok','Kajiado')";
		$status_config="status IN ('Approved By PS') AND ";
	}elseif($claim_type=='MINET'){
		$category_config="category IN ('','Death','Injury')";
		$status_config="status IN ('Approved By PS') AND ";
	}
}elseif($reporttype=='PS'){
	if($claim_type=='All'){
		$category_config="category IN ('','Death','Injury','Livestock','Crop Damage','Property Damage')";
		$status_config="status IN ('Approved By AIE') AND ";
	}elseif($claim_type=='AB'){
		$category_config="category IN ('','Livestock','Crop Damage','Property Damage') AND county IN('Baringo','Laikipia','Taita Taveta')";
		$status_config="status IN ('Approved By AIE') AND ";
	}elseif($claim_type=='Death'){
		$category_config="category IN ('Death')";
		$status_config="status IN ('Approved By AIE') AND ";
	}elseif($claim_type=='Injury'){
		$category_config="category IN ('Injury')";
		$status_config="status IN ('Approved By AIE') AND ";
	}elseif($claim_type=='Crop Damage'){
		$category_config="category IN ('Crop Damage')";
		$status_config="status IN ('Approved By AIE') AND ";
	}elseif($claim_type=='Property Damage'){
		$category_config="category IN ('Property Damage')";
		$status_config="status IN ('Approved By AIE') AND ";
	}elseif($claim_type=='Livestock Predation'){
		$category_config="category IN ('Livestock')";
		$status_config="status IN ('Approved By AIE') AND ";
	}elseif($claim_type=='PULA'){
		$category_config="category IN ('','Livestock','Crop Damage','Property Damage') AND county IN('Meru','Narok','Kajiado')";
		$status_config="status IN ('Approved By AIE') AND ";
	}elseif($claim_type=='MINET'){
		$category_config="category IN ('','Death','Injury')";
		$status_config="status IN ('Approved By AIE') AND ";
	}
}elseif($reporttype=='HOA'){
	if($claim_type=='All'){
		$category_config="category IN ('','Death','Injury','Livestock','Crop Damage','Property Damage')";
		$status_config="status IN ('Approved By CFO','Approved By Finance') AND ";
	}elseif($claim_type=='AB'){
		$category_config="category IN ('','Livestock','Crop Damage','Property Damage') AND county IN('Baringo','Laikipia','Taita Taveta')";
		$status_config="status IN ('Approved By CFO','Approved By Finance') AND ";
	}elseif($claim_type=='Death'){
		$category_config="category IN ('Death')";
		$status_config="status IN ('Approved By CFO','Approved By Finance') AND ";
	}elseif($claim_type=='Injury'){
		$category_config="category IN ('Injury')";
		$status_config="status IN ('Approved By CFO','Approved By Finance') AND ";
	}elseif($claim_type=='Crop Damage'){
		$category_config="category IN ('Crop Damage')";
		$status_config="status IN ('Approved By CFO','Approved By Finance') AND ";
	}elseif($claim_type=='Property Damage'){
		$category_config="category IN ('Property Damage')";
		$status_config="status IN ('Approved By CFO','Approved By Finance') AND ";
	}elseif($claim_type=='Livestock Predation'){
		$category_config="category IN ('Livestock')";
		$status_config="status IN ('Approved By CFO','Approved By Finance') AND ";
	}elseif($claim_type=='PULA'){
		$category_config="category IN ('','Livestock','Crop Damage','Property Damage') AND county IN('Meru','Narok','Kajiado')";
		$status_config="status IN ('Approved By CFO','Approved By Finance') AND ";
	}elseif($claim_type=='MINET'){
		$category_config="category IN ('','Death','Injury')";
		$status_config="status IN ('Approved By CFO','Approved By Finance') AND ";
	}
}elseif($reporttype=='AIE APPROVER'){
	if($claim_type=='All'){
		$category_config="category IN ('','Death','Injury','Livestock','Crop Damage','Property Damage')";
		$status_config="status IN('CVO Completed','Approved','Documentation Process','Checklist Submitted') AND ";
	}elseif($claim_type=='AB'){
		$category_config="category IN ('','Livestock','Crop Damage','Property Damage') AND county IN('Baringo','Laikipia','Taita Taveta')";
		$status_config="status IN('CVO Completed','Approved','Documentation Process','Checklist Submitted') AND ";
	}elseif($claim_type=='Death'){
		$category_config="category IN ('Death')";
		$status_config="status IN('CVO Completed','Approved','Documentation Process','Checklist Submitted') AND ";
	}elseif($claim_type=='Injury'){
		$category_config="category IN ('Injury')";
		$status_config="status IN('CVO Completed','Approved','Documentation Process','Checklist Submitted') AND ";
	}elseif($claim_type=='Crop Damage'){
		$category_config="category IN ('Crop Damage')";
		$status_config="status IN('CVO Completed','Approved','Documentation Process','Checklist Submitted') AND ";
	}elseif($claim_type=='Property Damage'){
		$category_config="category IN ('Property Damage')";
		$status_config="status IN('CVO Completed','Approved','Documentation Process','Checklist Submitted') AND ";
	}elseif($claim_type=='Livestock Predation'){
		$category_config="category IN ('Livestock')";
		$status_config="status IN('CVO Completed','Approved','Documentation Process','Checklist Submitted') AND ";
	}elseif($claim_type=='PULA'){
		$category_config="category IN ('','Livestock','Crop Damage','Property Damage') AND county IN('Meru','Narok','Kajiado')";
		$status_config="status IN('CVO Completed','Approved','Documentation Process','Checklist Submitted') AND ";
	}elseif($claim_type=='MINET'){
		$category_config="category IN ('','Death','Injury')";
		$status_config="status IN('CVO Completed','Approved','Documentation Process','Checklist Submitted') AND ";
	}
}elseif($reporttype=='KWS'){
	if($claim_type=='All'){
		$category_config="category IN ('','Death','Injury','Livestock','Crop Damage','Property Damage')";
		$status_config="status IN('KWS Verified','KWS Rejected') AND ";
	}elseif($claim_type=='AB'){
		$category_config="category IN ('','Livestock','Crop Damage','Property Damage') AND county IN('Baringo','Laikipia','Taita Taveta')";
		$status_config="status IN('KWS Verified','KWS Rejected') AND ";
	}elseif($claim_type=='Death'){
		$category_config="category IN ('Death')";
		$status_config="status IN('KWS Verified','KWS Rejected') AND ";
	}elseif($claim_type=='Injury'){
		$category_config="category IN ('Injury')";
		$status_config="status IN('KWS Verified','KWS Rejected') AND ";
	}elseif($claim_type=='Crop Damage'){
		$category_config="category IN ('Crop Damage')";
		$status_config="status IN('KWS Verified','KWS Rejected') AND ";
	}elseif($claim_type=='Property Damage'){
		$category_config="category IN ('Property Damage')";
		$status_config="status IN('KWS Verified','KWS Rejected') AND ";
	}elseif($claim_type=='Livestock Predation'){
		$category_config="category IN ('Livestock')";
		$status_config="status IN('KWS Verified','KWS Rejected') AND ";
	}elseif($claim_type=='PULA'){
		$category_config="category IN ('','Livestock','Crop Damage','Property Damage') AND county IN('Meru','Narok','Kajiado')";
		$status_config="status IN('KWS Verified','KWS Rejected') AND ";
	}elseif($claim_type=='MINET'){
		$category_config="category IN ('','Death','Injury')";
		$status_config="status IN('KWS Verified','KWS Rejected') AND ";
	}
}


elseif($reporttype=='CONSORTIUM'){
	if($claim_type=='All'){
		$category_config="category IN ('','Death','Injury','Livestock','Crop Damage','Property Damage')";
		$status_config="status IN('CVO Completed','Approved','Documentation Process','Checklist Submitted', 'Rejected','Declined','Deferred','Analyst Pending','Approved','Documentation Process') AND ";
	}elseif($claim_type=='AB'){
		$category_config="category IN ('','Livestock','Crop Damage','Property Damage') AND county IN('Baringo','Laikipia','Taita Taveta')";
		$status_config="status IN('Declined By AIE','Rejected','Declined','Deferred','Analyst Pending','Approved','Documentation Process') AND ";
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
		$category_config="category IN ('','Livestock','Crop Damage','Property Damage') AND county IN('Meru','Narok','Kajiado')";
		$status_config="(status ='Approved' OR paid > 0) AND ";
	}elseif($claim_type=='MINET'){
		$category_config="category IN ('','Death','Injury')";
		$status_config="(status ='Approved') AND ";
	}
}

/*
if($reporttype=='AIE APPROVER'){
	$sqls="SELECT * FROM claims, kws_form_report WHERE claim_id=idclaims AND $category_config AND $status_config datereported between '$DateFrom' AND '$DateTo'";
	$sqls_analysis="SELECT claims.county, sum(paid)as paids, count(idclaims)as numbers FROM claims, kws_form_report WHERE claim_id=idclaims AND $category_config AND $status_config datereported between '$DateFrom' AND '$DateTo' GROUP BY county";
}elseif($reporttype=='KWS'){
	$sqls="SELECT * FROM claims, kws_form_report WHERE claim_id=idclaims AND $category_config AND $status_config datereported between '$DateFrom' AND '$DateTo'";
}else{
	$sqls="SELECT * FROM claims WHERE $category_config AND $status_config datereported between '$DateFrom' AND '$DateTo'";
	$sqls_analysis="SELECT county, sum(paid)as paids, count(idclaims)as numbers FROM claims WHERE $category_config AND $status_config datereported between '$DateFrom' AND '$DateTo' GROUP BY county";
}
*/

$sqls="SELECT * FROM claims WHERE $category_config AND $status_config datereported between '$DateFrom' AND '$DateTo'";
$sqls_analysis="SELECT county, SUM(Preliminary_Reserve_Amount) AS preliminary, SUM(CASE WHEN status NOT IN ('Rejected', 'Declined') THEN paid ELSE 0 END) AS paids, count(idclaims)as numbers FROM claims WHERE $category_config AND $status_config datereported between '$DateFrom' AND '$DateTo' GROUP BY county";

error_log("[INFO: " . date("Y-m-d H:i:s") . "] SQL 1 " . $sqls. "\n", 3, LOG_FILE);
error_log("[INFO: " . date("Y-m-d H:i:s") . "] SQL 2 " . $sqls_analysis. "\n", 3, LOG_FILE);

$results_analysis =mysqli_query($dbc,$sqls_analysis);
$results =mysqli_query($dbc,$sqls);

$num_counted=mysqli_num_rows($results);
$filename = $reporttype." Reports ".$time_out;  //your_file_name

if($num_counted > 0){
	header("Content-Type: application/xls");
	header("Content-Disposition: attachment; filename=$filename.xls");
	header("Pragma: no-cache");
	header("Expires: 0");

	echo '<table border="1">';

		if($reporttype !=='KWS'){
			echo'<tr>
				<th></th>
				<th colspan=2>Claims Analysis</th>
				<th></th>
			</tr>
			<tr>
				<th>County</th>
				<th>Preliminary Reserved Claim Estimate</th>
				<th>Amount Approved</th>
				<th>Claims Count</th>
			</tr>';
			$count_total=0;
			$total_amount=0;
			$total_preliminary=0;

			while($RowsData_analysis=mysqli_fetch_array($results_analysis)){
				$amount_this=$RowsData_analysis['paids'];
				$preliminary_this=$RowsData_analysis['preliminary'];
				$count_this=$RowsData_analysis['numbers'];

				$count_total=$count_total+$count_this;
				$total_amount=$total_amount+$amount_this;
				$total_preliminary=$total_preliminary+$preliminary_this;

				echo '<tr>
				<td>'. $RowsData_analysis['county'].'</td>
				<td>Ksh '. number_format($RowsData_analysis['preliminary'],2).'</td>
				<td>Ksh '. number_format($RowsData_analysis['paids'],2).'</td>
				<td>'. number_format($RowsData_analysis['numbers']).'</td>';
				echo '</tr>';
			}
			echo '<tr>
				<td>Total</td>
				<td>Ksh '. number_format($total_preliminary,2).'</td>
				<td>Ksh '. number_format($total_amount,2).'</td>
				<td>'. number_format($count_total).'</td>';
			echo '</tr>';

			echo '<tr></tr>';
		}

		echo '<tr>
				<th>Task ID</th>
				<th>Category</th>
				<th>Date Reported</th>
				<th>Date of Incident</th>
				<th>Animal Responsible</th>
				<th>County</th>
				<th>Sub-County</th>
				<th>Ward</th>
				<th>Exact Location</th>
				<th>GPS coordinates</th>
				<th>Name Of Claimant</th>
				<th>Claimant ID</th>

				<th>NOK Name</th>
				<th>Claimant Contacts</th>
				<th>NOK Contacts</th>
				<th>NOK ID</th>
				<th>NOK Address</th>

				<th>Payment Type</th>

				<th>Bank Name</th>
				<th>Account Name</th>
				<th>Account No</th>
				<th>Branch</th>
				<th>Swift Code</th>

				<th>Preliminary Reserved Claim Estimate Amount</th>
				<th>Approved and Recommended for payment Amount</th>
				<th>Paid Amount</th>
				<th>Outstanding Balance pending payment</th>
				<th>Status</th>
				<th>Reason</th>
				<th>Payment Ref</th>
			</tr>';
		echo $reporttype;


	while($RowsData=mysqli_fetch_array($results)){
		$reasons='';
		$paid=$RowsData['paid'];
		$claim_status=@$RowsData['status'];
		$claim_idclaims=@$RowsData['idclaims'];
		$idusers=@$RowsData['cellphone'];

		$selectClaimant="SELECT idusers,sublocation,subcounty,county,phonenumber,id_no,occupation,names FROM users WHERE phonenumber='$idusers'";
		$querysClaimant=@mysqli_query($dbc,$selectClaimant);
		$numrowsClaimant=mysqli_num_rows($querysClaimant);
		$rwClaimant=@mysqli_fetch_array($querysClaimant,MYSQLI_ASSOC);
		$PrincipalMember=@$rwClaimant['idusers'];

		$select_claim="SELECT msg FROM audit WHERE claim_id='$claim_idclaims' ORDER BY audit_id DESC";
		$querys_claims=@mysqli_query($dbc,$select_claim);
		$rwClaimant=@mysqli_fetch_array($querys_claims,MYSQLI_ASSOC);
		$reasons=@$rwClaimant['msg'];

		$select_kws="SELECT plac_of_occ_gps,plac_of_occ_loc,animal_responsible FROM kws_form_report WHERE claim_id='$claim_idclaims'";
		$querys_kws=@mysqli_query($dbc,$select_kws);
		$rwClaimant_kws=@mysqli_fetch_array($querys_kws,MYSQLI_ASSOC);
		$kws_animal_responsible=@$rwClaimant_kws['animal_responsible'];
		$plac_of_occ_loc=@$rwClaimant_kws['plac_of_occ_loc'];
		$plac_of_occ_gps=@$rwClaimant_kws['plac_of_occ_gps'];

		$selectCVO="SELECT Wildlife_Causing_others, GPS_Coordiantes FROM kws_report WHERE claimant='$claim_idclaims'";
		$querysCVo=@mysqli_query($dbc,$selectCVO);
		$rwClaimantcvo=@mysqli_fetch_array($querysCVo,MYSQLI_ASSOC);
		$kws_animal_caused=@$rwClaimantcvo['Wildlife_Causing_others'];
		$kws_gps=@$rwClaimantcvo['GPS_Coordiantes'];

		$nok_details="SELECT name,Phone_number, id_no, nok_address FROM next_of_keen WHERE principal_member='$PrincipalMember' ORDER BY idnext_of_keen DESC";
		$querys_nok=@mysqli_query($dbc,$nok_details);
		$rw_nok=@mysqli_fetch_array($querys_nok,MYSQLI_ASSOC);
		$nok_name=@$rw_nok['name'];

		if(is_numeric($nok_name)){
			$nok_name="";
		}

		$select_bank_details="SELECT bank_name, account_no, branch, account_name, swift_code FROM bank_details WHERE claimant='$claim_idclaims'";
		$querys_bank_details=@mysqli_query($dbc,$select_bank_details);
		$rwClaimant_bank_details=@mysqli_fetch_array($querys_bank_details,MYSQLI_ASSOC);

		$select_claim_animal="SELECT livestock_species_responsible, livestock_incident_gps_location FROM damages WHERE Claim_ID='$claim_idclaims'";
		$querys_claims_animal=@mysqli_query($dbc,$select_claim_animal);
		$rwClaimant_animal=@mysqli_fetch_array($querys_claims_animal,MYSQLI_ASSOC);
		$reasons_aimal=@$rwClaimant_animal['livestock_species_responsible'];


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
			$paid=0;
		}else{
			$paid=$RowsData['paid'];
		}

		$status=str_replace('Approved By Finance','Approved By AIE 2nd Approval',$status);

		if($status=="Approved"){
			//$reasons='';
			$status="Approved by Consortium";
		}elseif(strtolower($status) =='declined' OR strtolower($status) =='rejected'){
			$status="Declined by Consortium";
			//$reasons=$reasons;
		}

		if(empty($rwClaimant_animal['livestock_incident_gps_location'])){
			if(empty($kws_gps)){
				$disp=$plac_of_occ_loc.', '.$plac_of_occ_gps;
			}else{
				$disp=$kws_gps;
			}
		}else{
			$disp=$rwClaimant_animal['livestock_incident_gps_location'];
		}

		if(empty($reasons_aimal)){
			if(empty($kws_animal_caused)){
				$animal_disp=$kws_animal_responsible;
			}else{
				$animal_disp=$kws_animal_caused;
			}
		}else{
			$animal_disp=$reasons_aimal;
		}

		if($paid >= 100001){
			$payment_type="Bank Account";
		}else{
			$payment_type="Mobile Money";
		}

		echo '<tr>
			<td>TAS'. @$RowsData['idclaims'].'</td>
			<td>'. @$RowsData['category'].'</td>
			<td>'. @$RowsData['datereported'].'</td>
			<td>'. @$RowsData['datereported'].'</td>
			<td>'. @$animal_disp.'</td>
			<td>'. @$RowsData['county'].'</td>
			<td>'. @$RowsData['subcounty'].'</td>
			<td>'. @$RowsData['ward'].'</td>
			<td>'. @$RowsData['exactlocation'].'</td>
			<td>'. @$disp.'</td>
			<td>'. @$RowsData['Claimant'].'</td>
			<td>'. @$RowsData['id_no'].'</td>

			<td>'. @$nok_name.'</td>
			<td>'. @$RowsData['cellphone'].'</td>
			<td>'. @$rw_nok['Phone_number'].'</td>
			<td>'. @$rw_nok['id_no'].'</td>
			<td>'. @$rw_nok['nok_address'].'</td>

			<td>'. @$payment_type.'</td>

			<td>'. @$rwClaimant_bank_details['bank_name'].'</td>
			<td>'. @$rwClaimant_bank_details['account_name'].'</td>
			<td>'. @$rwClaimant_bank_details['account_no'].'</td>
			<td>'. @$rwClaimant_bank_details['branch'].'</td>
			<td>'. @$rwClaimant_bank_details['swift_code'].'</td>

			<td>Ksh '. $RowsData['Preliminary_Reserve_Amount'].'</td>
			<td>Ksh '. $paid.'</td>

			<td></td>
			<td></td>
			<td>'. $status.'</td>
			<td>'. $reasons.'</td>
			<td>'. htmlspecialchars($payment_ref,ENT_QUOTES,'UTF-8').'</td>
			';
		echo '</tr>';
	}

	echo '</table>';
}
?>
