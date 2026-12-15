<?php
@include_once("ds/db_connect.php");	

@define("LOG_FILE", "logs/Invoice.log");

//require('fpdf.php');

@session_start();
$_SESSION['agent']=md5($_SERVER['HTTP_USER_AGENT']);

date_default_timezone_set("Africa/Nairobi");
$month=date('m');
$Year=date('Y');

$datetimetoday=date('Y/m/d h:i:sa');
$datetimetoday_disp=date('d/m/Y h:i:sa');
$datetoday=date('d/m/Y');
$inv_date=date('d/m/Y');

//$one_invoice_no='20240911093247';

$selectClaims_mult="SELECT * FROM invoices WHERE one_invoice_no='$one_invoice_no'";
$querysClaims_mult=@mysqli_query($dbc,$selectClaims_mult);
$my_count=mysqli_num_rows($querysClaims_mult);

if($my_count > 0){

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

	//$pdf->Line(20, 50, 215-20, 50);

	$pdf->SetTextColor(255,255,255);
	$pdf->SetFillColor(150,120,0); 
	//to give alternate background fill color to rows// 

	$fill=false;
	$pdf->Ln(30);
	$pdf->Cell(55);
	$pdf->Cell(80,8,'BULK FEE INVOICE', 0, 0, 'L',true);
	$pdf->SetFont('','',11);
	$pdf->SetTextColor(0,0,0);

	$pdf->Ln(20);
	$pdf->Cell(10);
	$pdf->Cell(10,00,'Invoice Date : '.$inv_date);

	$pdf->Ln(6);
	$pdf->Cell(10);
	$pdf->Cell(10,00, 'Inoice No : INV_'.$one_invoice_no);

	//$pdf->Line(20, 107, 215-20, 107);

	$pdf->SetFont('','',9);
	// Color and font restoration
	$pdf->SetFillColor(224,235,255);
	$pdf->SetTextColor(0);
	$pdf->SetFont('');

	$fill = false;
	$pdf->Ln(7);
	$pdf->Cell(10);
	$pdf->Cell(20,6,'Claim ID',1,0,'C',true);
	$pdf->Cell(36,6,'Claim Type',1,0,'C',true);
	$pdf->Cell(60,6,'Claimant',1,0,'C',true);
	$pdf->Cell(28,6,'Amount',1,0,'C',true);
	$pdf->Cell(30,6,'Date Added',1,0,'C',true);
	

	$amounts_t=0;
	while($rw_inv=@mysqli_fetch_array($querysClaims_mult,MYSQLI_ASSOC)){	
		$Claimants=$rw_inv['claim_id'];

		$selectClainvNo_disp="SELECT * FROM invoices WHERE claim_id='$Claimants' AND status='Not Paid'";
		$querysClainvNo_disp=@mysqli_query($dbc,$selectClainvNo_disp);

		$pdf->Ln(6);
		$pdf->Cell(10);
		
		$rwClainvNo_disp=@mysqli_fetch_array($querysClainvNo_disp,MYSQLI_ASSOC);	
	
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

		$pdf->Cell(20,5,'TAS'.$claimant,'LR',0,'L',$fill);
		$pdf->Cell(36,5,$claim_type,'LR',0,'L',$fill);
		$pdf->Cell(60,5,strtoupper($Claimant_name),'LR',0,'L',$fill);
		$pdf->Cell(28,5,number_format($amount,2),'LR',0,'R',$fill);
		$pdf->Cell(30,5,$date_added,'LR',0,'R',$fill);		
	
		//$pdf->Ln();
		//$pdf->Cell(10);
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

	//$pdf->Line(20, 270, 215-20, 270);

	$pdf->Ln(8);
	$pdf->Cell(70);
	$pdf->Cell(0,5, "Print Date and Time : ". date("d-m-Y H:i:s"));


	$file_names=@str_replace("'","",$one_invoice_no);

	$filename_1=str_replace(" ","_",mysqli_real_escape_string($dbc,$file_names)).'_invoice.pdf';
	$saveDirectoryConfirm='./Invoices/';
	$dir=$saveDirectoryConfirm;

	//$pdf->Output();
	//$pdf ->Output($dir.$filename_1);
	$pdf->Output('F', $dir.$filename_1);

	//header("Location:inv?inv_no=$invNo");
}
?>