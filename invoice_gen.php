<?php
// The invoice list can request a fresh copy with view=1. Keep PHP diagnostics
// out of the PDF stream; they still go to the Apache error log.
ini_set('display_errors', '0');
ob_start();

$hwcInvoiceView = isset($_REQUEST['view']) && filter_var($_REQUEST['view'], FILTER_VALIDATE_BOOLEAN);

@include_once("ds/db_connect.php");	

@define("LOG_FILE", "logs/Invoice.log");

@session_start();
$_SESSION['agent']=md5($_SERVER['HTTP_USER_AGENT']);
require('fpdf.php');

date_default_timezone_set("Africa/Nairobi");
$month=date('m');
$Year=date('Y');

$datetimetoday=date('Y/m/d h:i:sa');
$datetimetoday_disp=date('d/m/Y h:i:sa');
$datetoday=date('d/m/Y');

$Claimants=@mysqli_real_escape_string($dbc,base64_decode($_REQUEST['case'])); 
$full_name_file=@mysqli_real_escape_string($dbc,base64_decode($_REQUEST['case'])); 

//$Claimants='1042'; 
//$full_name_file='1042'; 

$selectCla="SELECT * FROM claims WHERE idclaims='$Claimants'";
$querysCla=@mysqli_query($dbc,$selectCla);
$rwCla=@mysqli_fetch_array($querysCla,MYSQLI_ASSOC);

$idclaims=@$rwCla['idclaims'];
$idusers=@$rwCla['cellphone'];
$county=@strtoupper($rwCla['county']);
$subcounty=@strtoupper($rwCla['subcounty']);
$exactlocation=@strtoupper($rwCla['exactlocation']);
$CustomerName=@$rwCla['Claimant'];
$cellphone=@$rwCla['cellphone'];
$payment_method=@$rwCla['mode_payment'];
$category=@strtoupper($rwCla['category']);
$Address1=$county.' '.$subcounty.', '.$exactlocation;

if($payment_method=='2'){
	$payment_methods='Bank Transfer';
}elseif($payment_method=='1'){
	$payment_methods='Mobile Transfer';
}else{
	$payment_methods=$payment_method;
}

$selectClainvNo="SELECT * FROM invoices WHERE claim_id='$Claimants' ORDER BY idinvoices DESC";
$querysClainvNo=@mysqli_query($dbc,$selectClainvNo);
$rwClainvNo=@mysqli_fetch_array($querysClainvNo,MYSQLI_ASSOC);
$invNo=$rwClainvNo['idinvoices'];
$inv_date=date('d/m/Y',strtotime($rwClainvNo['date_added']));


@$pdf = new FPDF();
$pdf->AddPage();
$pdf->AddFont('Calibri','','Calibri.php');
$pdf->SetFont('Calibri','u',12); 
$pdf->Image('kws.png',20,10,170);
$pdf->Ln(12);
$pdf->SetFont('','',14);

$pdf->Ln(-15);
$pdf->Cell(60);
$pdf->Cell(10,40,'MINET INSURANCE BROKERS LTD');
$pdf->Ln(5);
$pdf->Cell(80);
$pdf->Cell(10,40,'NAIROBI');
$pdf->Ln(8);
$pdf->Cell(70);
$pdf->Cell(10,40,'Tel No: 4974000');

$pdf->Line(20, 50, 215-20, 50);

$pdf->SetTextColor(255,255,255);
$pdf->SetFillColor(150,120,0); 
//to give alternate background fill color to rows// 
$fill=false;
$pdf->Ln(30);
$pdf->Cell(55);
$pdf->Cell(80,8,$category.' FEE INVOICE', 0, 0, 'L',true);
$pdf->SetFont('','',11);
$pdf->SetTextColor(0,0,0);
$pdf->Ln(7);
$pdf->Cell(10);
$pdf->Cell(10,20,'From:');

$pdf->Ln(10);
$pdf->Cell(20);
$pdf->Cell(10,00, strtoupper($CustomerName));
$pdf->Ln(8);
$pdf->Cell(20);
$pdf->Cell(10,00,$Address1);
$pdf->Ln(8);
$pdf->Cell(20);
$pdf->Cell(10,00,$cellphone);
$pdf->Ln(8);
$pdf->Cell(20);
$pdf->Cell(10,00,'Payment Method : '.$payment_methods);

$pdf->Ln(-8);
$pdf->Cell(140);
$pdf->Cell(10,00, 'Inoice No : INV_'.$invNo);
$pdf->Ln(8);
$pdf->Cell(140);
$pdf->Cell(10,00,'Claim No : TAS'.$idclaims);

$pdf->Ln(10);
$pdf->Cell(10);
$pdf->Cell(10,00,'Invoice Date : '.$inv_date);

$pdf->Line(20, 107, 215-20, 107);

$pdf->SetFont('','',9);
// Color and font restoration
$pdf->SetFillColor(224,235,255);
$pdf->SetTextColor(0);
$pdf->SetFont('');

$fill = false;
$pdf->Ln(7);
$pdf->Cell(10);
$pdf->Cell(36,6,'Claim Type',1,0,'C',true);
$pdf->Cell(40,6,'Claimant',1,0,'C',true);
$pdf->Cell(28,6,'Amount',1,0,'C',true);
$pdf->Cell(30,6,'Date Added',1,0,'C',true);
$pdf->Cell(41,6,'Added By',1,0,'C',true);

$selectClainvNo_disp="SELECT * FROM invoices WHERE claim_id='$Claimants' AND (status='Not Paid' OR status=0 OR status IS NULL)";
$querysClainvNo_disp=@mysqli_query($dbc,$selectClainvNo_disp);

$pdf->Ln(6);
$pdf->Cell(10);
$amounts_t=0;
while($rwClainvNo_disp=@mysqli_fetch_array($querysClainvNo_disp,MYSQLI_ASSOC)){	
	
	$claim_type=$rwClainvNo_disp['claim_type'];
	$claimant=$rwClainvNo_disp['claim_id'];
	$amount=@$rwClainvNo_disp['amount'];
	$added_by=@$rwClainvNo_disp['added_by'];
	$date_added=@date('d/m/Y',strtotime($rwClainvNo_disp['date_added']));
	
	$selectCla_ims="SELECT * FROM claims WHERE idclaims='$claimant'";
	$querysCla_ims=@mysqli_query($dbc,$selectCla_ims);
	$rwCla=@mysqli_fetch_array($querysCla_ims,MYSQLI_ASSOC);
	$Claimant_name=$rwCla['Claimant'];
	
	$select_added="SELECT names FROM users WHERE username='$added_by'";
	$querys_added=@mysqli_query($dbc,$select_added);
	$rwCla_aad=@mysqli_fetch_array($querys_added,MYSQLI_ASSOC);
	$names=$rwCla_aad['names'];

	$pdf->Cell(36,6,$claim_type,'LR',0,'L',$fill);
	$pdf->Cell(40,6,strtoupper($Claimant_name),'LR',0,'L',$fill);
	$pdf->Cell(28,6,number_format($amount,2),'LR',0,'R',$fill);
	$pdf->Cell(30,6,$date_added,'LR',0,'R',$fill);
	$pdf->Cell(41,6,strtoupper($names),'LR',0,'L',$fill);
	
	$pdf->Ln();
	$pdf->Cell(10);
	$fill = !$fill;
	
	$amounts_t=$amounts_t+$amount;
}

$pdf->Cell(175,0,'','T');

$pdf->SetTextColor(255,255,255);
$pdf->SetFillColor(150,120,0); 
//to give alternate background fill color to rows// 
$fill=false;
$pdf->Ln(12);
$pdf->Cell(10);
$pdf->Cell(175,8,'Total Fee : Ksh '.number_format($amounts_t,2), 0, 0, 'L',true);

$pdf->SetFont('','',11);
$pdf->SetTextColor(0,0,0);

$pdf->Ln(20);
$pdf->Cell(10);
$pdf->Cell(10,00,'Prepared By : State department for Wildlife');

$pdf->Ln(10);
$pdf->Cell(10);
$pdf->Cell(10,00,'Date Prepared : '.$datetimetoday_disp);

$pdf->Line(20, 270, 215-20, 270);

$pdf->Ln(8);
$pdf->Cell(70);
$pdf->Cell(0,5, "Print Date and Time : ". date("d-m-Y H:i:s"));


if ($hwcInvoiceView) {
	// No file is written for a view request; just stream the current invoice.
	while (ob_get_level() > 0) {
		ob_end_clean();
	}
	$pdf->Output('I', 'INV_' . $invNo . '.pdf');
	exit;
}

$file_names=@str_replace("'","",$full_name_file);

$filename_1=str_replace(" ","_",mysqli_real_escape_string($dbc,$file_names)).'_invoice.pdf';
$saveDirectoryConfirm='./Invoices/';
$dir=$saveDirectoryConfirm;

//$pdf->Output();
//$pdf ->Output($dir.$filename_1);
$pdf->Output('F', $dir.$filename_1);

header("Location:inv?inv_no=$invNo");
?>