<?php
require_once('vendor/autoload.php');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Shared\Date;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

@session_start();	
$ipAddress = $_SERVER['REMOTE_ADDR'];

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d h:i:sa');
$TimeAffected=date('Y/m/d H:i:s');
$Date=date('Y/m/d');
$time_t=date('Y_m_dHis');

include_once("ds/db_connect.php");	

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

$array_1 = array(["Credit Identity String Type", "Credit Identity String", "Validation Identity String Type", "Validation Identity String", "Amount", "Comment"]);

while($rws_Users=mysqli_fetch_array($resultt,MYSQLI_ASSOC)){
	$ben=$rws_Users['claimant'];
	$claim_id=$rws_Users['claim_id'];

	$User="SELECT mode_payment, cellphone, Claimant,category, id_no FROM claims WHERE idclaims='$claim_id' AND status NOT IN ('closed')";
	$reuser =mysqli_query($dbc,$User);
	$rwNames=mysqli_fetch_array($reuser,MYSQLI_ASSOC);
	$user_Claimant=@$rwNames['Claimant'];
	$mode_payment=$rwNames['mode_payment'];
	$cellphone=$rwNames['cellphone'];	
	$category=$rwNames['category'];	
	$id_no=$rwNames['id_no'];	
	
	$amounts=@$rws_Users['amount'];
	$comments='TAS'.@$claim_id.' '.@$user_Claimant;
	
	if($rws_Users['amount'] > 0 AND $rws_Users['amount'] <= 100000){	
		$array = array("MSISDN", "$cellphone", "[National ID][ID Number]", "$id_no", "$amounts", "$comments");
		array_push($array_1, $array);	
	}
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
	
	$amounts=@$rws_Users_above['amount'];
	$comments='TAS'.@$claim_id.' '.@$user_Claimant;
	
	
	
	if($rws_Users_above['amount'] > 100000 AND $rws_Users_above['amount'] < 250000){
		if(empty($account_no)){	
			$array = array("MSISDN", "$cellphone", "[National ID][ID Number]", "$id_no", "$amounts", "$comments");
			array_push($array_1, $array);			
		}
	}
}

$count = count($array_1);

$mySpreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
$mySpreadsheet->getDefaultStyle()->getFont()->setSize(11);

// delete the default active sheet
$mySpreadsheet->removeSheetByIndex(0);

// Create "Sheet1" tab as the first worksheet.
$worksheet1 = new \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet($mySpreadsheet, "Sheet1");
$mySpreadsheet->addSheet($worksheet1, 0);

// Set the default font for the entire sheet
$mySpreadsheet->getDefaultStyle()->getFont()->setName('Calibri');

$sheet = $mySpreadsheet->getActiveSheet();

$worksheet1->fromArray($array_1);
$worksheets = [$worksheet1];

$sheet->getColumnDimension('A')->setWidth(25);
$sheet->getColumnDimension('B')->setWidth(20);
$sheet->getColumnDimension('C')->setWidth(30);
$sheet->getColumnDimension('D')->setWidth(25);
$sheet->getColumnDimension('E')->setWidth(10);
$sheet->getColumnDimension('F')->setWidth(40);

// Apply text format to all cells
$style_range='A1:F'.$count;
//$sheet->getStyle($style_range)->getNumberFormat()->setFormatCode('@');

$number_style_range='B2:B'.$count;
$sheet	->getStyle($number_style_range)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);

$risk = "Mpesa_Payment_File_";
$file_name = "payment_files/$risk$time_t.xlsx";

// Save to file.
$writer = new PhpOffice\PhpSpreadsheet\Writer\Xlsx($mySpreadsheet);
$writer->save($file_name);

if (file_exists($file_name)) {
	// Set headers to force download
	header('Content-Description: File Transfer');
	header('Content-Type: application/octet-stream');
	header('Content-Disposition: attachment; filename="' . basename($file_name) . '"');
	header('Content-Transfer-Encoding: binary');
	header('Expires: 0');
	header('Cache-Control: must-revalidate');
	header('Pragma: public');
	header('Content-Length: ' . filesize($file_name));
	flush(); // Flush system output buffer
	readfile($file_name); // Output file contents
	exit;
} else {
	echo 'File not found.';
}
?>