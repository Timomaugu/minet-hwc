<?php
@include_once("ds/db_connect.php");	

@define("LOG_FILE", "logs/aie_ps_approved.log");

@session_start();
require('fpdf.php');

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

//$claims=json_encode($_SESSION['all_selected_data'],true);

$selected_options=$_SESSION['all_selected_data'];	
//print_r($selected_options);								
$claims="0";
$array_data=array();
//$claims=array();

foreach($selected_options as $key){
	$claim_id=mysqli_real_escape_string($dbc,base64_decode($key));
	
	$claims=$claims.','.$claim_id;
}

$selectClaims_mult="SELECT * FROM claims WHERE idclaims IN ($claims)";
$querysClaims_mult=@mysqli_query($dbc,$selectClaims_mult);
$my_count=mysqli_num_rows($querysClaims_mult);

if($my_count > 0){

	@$pdf = new FPDF();
	$pdf->AddPage();
	$pdf->AddFont('Calibri','','Calibri.php');
	$pdf->SetFont('Calibri','u',12); 
	$pdf->Image('kws.png',20,10,170);
	
	$pdf->Image('pula.png',40,32,40);
	$pdf->Image('minet.png',82,34,40);
	$pdf->Image('ab.png',130,35,40);
	
	$pdf->Ln(12);
	$pdf->SetFont('','',14);
	
	/*
	$pdf->Ln(-15);
	$pdf->Cell(60);
	$pdf->Cell(10,40,'MINET INSURANCE BROKERS LTD');
	$pdf->Ln(5);
	$pdf->Cell(80);
	$pdf->Cell(10,40,'NAIROBI');
	$pdf->Ln(8);
	$pdf->Cell(70);
	$pdf->Cell(10,40,'Tel No: 4974000');
	*/

	//$pdf->Line(20, 50, 215-20, 50);

	$pdf->SetTextColor(255,255,255);
	$pdf->SetFillColor(150,120,0); 
	//to give alternate background fill color to rows// 

	$fill=false;
	$pdf->Ln(30);
	$pdf->Cell(55);
	$pdf->Cell(80,8,'CLAIMS APPROVED BY PS', 0, 0, 'L',true);
	$pdf->SetFont('','',11);
	$pdf->SetTextColor(0,0,0);

	$pdf->Ln(20);
	$pdf->Cell(10);
	$pdf->Cell(10,00,'Approval Date : '.$inv_date);

	$pdf->Ln(6);
	$pdf->Cell(10);
	$pdf->Cell(10,00, 'Multiple Invoices');

	//$pdf->Line(20, 107, 215-20, 107);

	$pdf->SetFont('','',9);
	// Color and font restoration
	$pdf->SetFillColor(224,235,255);
	$pdf->SetTextColor(0);
	$pdf->SetFont('');

	$fill = false;
	$pdf->Ln(7);
	$pdf->Cell(1);
	$pdf->Cell(17,6,'Claim ID',1,0,'C',true);
	$pdf->Cell(26,6,'Claim Type',1,0,'C',true);
	$pdf->Cell(50,6,'Claimant',1,0,'C',true);
	$pdf->Cell(22,6,'Amount',1,0,'C',true);
	$pdf->Cell(25,6,'County',1,0,'C',true);
	$pdf->Cell(25,6,'Phone No',1,0,'C',true);
	$pdf->Cell(30,6,'Date Added',1,0,'C',true);
	

	$amounts_t=0;
	while($rw_inv=@mysqli_fetch_array($querysClaims_mult,MYSQLI_ASSOC)){	
		$Claimants=$rw_inv['idclaims'];
		$claim_type=$rw_inv['category'];		
		$county=$rw_inv['county'];		
		$cellphone=$rw_inv['cellphone'];		
		$claimant=$rw_inv['idclaims'];
		$amount=@$rw_inv['paid'];
		$added_by=@$rw_inv['Claimant'];
		$date_added=@date('d/m/Y',strtotime($rw_inv['datereported']));
		$Claimant_name=$rw_inv['Claimant'];

		$pdf->Ln(6);
		$pdf->Cell(1);
				
		$pdf->Cell(17,5,'TAS'.$Claimants,'LR',0,'L',$fill);
		$pdf->Cell(26,5,$claim_type,'LR',0,'L',$fill);
		$pdf->Cell(50,5,strtoupper($Claimant_name),'LR',0,'L',$fill);
		$pdf->Cell(22,5,number_format($amount,2),'LR',0,'R',$fill);
		$pdf->Cell(25,5,$county,'LR',0,'L',$fill);
		$pdf->Cell(25,5,$cellphone,'LR',0,'L',$fill);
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
	
	$pdf->SetFont('times','B',12); 
	$pdf->Ln(20);
	$pdf->Cell(10);
	$pdf->Cell(10,00,'Signatories:');
	
	$pdf->Ln(10);
	$pdf->Cell(10);
	$pdf->Cell(10,00,'Consortium: .............................................');
	$pdf->Ln(10);
	$pdf->Cell(10);
	$pdf->Cell(10,00,'AIE: ...........................................................');
	$pdf->Ln(10);
	$pdf->Cell(10);
	$pdf->Cell(10,00,'Principal Secretary: ..................................');
	

	//$pdf->Line(20, 270, 215-20, 270);

	$pdf->Ln(8);
	$pdf->Cell(70);
	$pdf->Cell(0,5, "Print Date and Time : ". date("d-m-Y H:i:s"));


	$file_names=@str_replace("'","",$one_invoice_no);

	$filename_1=str_replace(" ","_",mysqli_real_escape_string($dbc,$file_names)).'_invoice.pdf';
	$saveDirectoryConfirm='./Invoices/';
	$dir=$saveDirectoryConfirm;

	$pdf->Output();
	//$pdf ->Output($dir.$filename_1);
	//$pdf->Output('F', $dir.$filename_1);

	//header("Location:inv?inv_no=$invNo");
}

?>