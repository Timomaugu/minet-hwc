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
$time_t=date('Y_m_dHis');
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
                      
                        
$filename = "Payment_File_Letter_".$time_out;  //your_file_name
$file_ending = "xls";   //file_extention

$array_1 = array(["County", "Transaction Type Code", "Debit Account Number", "Debit Customer Name", "Name of Claimant", "NOK Name", "ID Number", "Payee", "Bank Name", "Bank Code", "Account Number", "Purpose Code", "Transaction Currency", "Payment Amount", "Payment Type"]);

while($rws_Users=mysqli_fetch_array($resultt,MYSQLI_ASSOC)){
	$ben=$rws_Users['claimant'];
	$claim_id=$rws_Users['claim_id'];
		
	$User="SELECT mode_payment,county, cellphone, Claimant,category, id_no, datereported FROM claims WHERE idclaims='$claim_id' AND status NOT IN ('closed')";
	$reuser =mysqli_query($dbc,$User);
	$rwNames=mysqli_fetch_array($reuser,MYSQLI_ASSOC);
	$user_Claimant=@$rwNames['Claimant'];
	$mode_payment=$rwNames['mode_payment'];
	$cellphone=$rwNames['cellphone'];	
	$category=$rwNames['category'];	
	$id_no=$rwNames['id_no'];	
	$county=$rwNames['county'];
	$date_reported = @$rwNames['datereported'];	
	$datereported = @strtotime($rwNames['datereported']);	
		
	
	$User_bank="SELECT * FROM bank_details WHERE claimant='$claim_id' ORDER BY idbank_details DESC";
	$reuser_bank=@mysqli_query($dbc,$User_bank);	
	$rwNames_bank=@mysqli_fetch_array($reuser_bank,MYSQLI_ASSOC);
	$bank_name=@$rwNames_bank['bank_name'];	
	$account_no=@$rwNames_bank['account_no'];
	$added_swift_code=@$rwNames_bank['swift_code'];
	$bank_account_name=@$rwNames_bank['account_name'];
	
	$User_nok="SELECT * FROM next_of_keen WHERE principal_member='$claim_id' ORDER BY idnext_of_keen DESC";
	$reuser_nok=@mysqli_query($dbc,$User_nok);	
	$rwNames_nok=@mysqli_fetch_array($reuser_nok,MYSQLI_ASSOC);
	$nok_name=@$rwNames_nok['name'];	
	$nok_id_no=@$rwNames_nok['id_no'];		
	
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
			$swift_code=$bank_name_swift;
		}
	}
	
	if($rws_Users['amount'] >= 1000001){
		if($type_code=='BT'){
			$type_code_ef='';
		}else{
			$type_code_ef='RTGS';
		}
	}else{
		$type_code_ef='EFT';
	}
	
	$account_no=@$rwNames_bank['account_no'];
	$amount=@$rws_Users['amount'];
	
	//if($datereported >= strtotime('2025-11-30')){
		
	//}else{		
		if(!empty($account_no)){
			$array = array("$county", "$type_code", "0150284162818", "HUMAN WILDLIFE CONFLICT COMPENSATION", "$user_Claimant", "$bank_account_name", "$id_no", "$bank_account_name", "$bank_name", "$swift_code", "$account_no", "$type_OTHR", "KES", "$amount", "$type_code_ef");
			array_push($array_1, $array);
		}
	//}
}

$mySpreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
$mySpreadsheet->getDefaultStyle()->getFont()->setSize(11);

// delete the default active sheet
$mySpreadsheet->removeSheetByIndex(0);

// Create "Sheet1" tab as the first worksheet.
$worksheet1 = new \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet($mySpreadsheet, "Sheet1");
$mySpreadsheet->addSheet($worksheet1, 0);

$sheet = $mySpreadsheet->getActiveSheet();
// Set the default font for the entire sheet
$mySpreadsheet->getDefaultStyle()->getFont()->setName('tahom');

// Apply text format to all cells
$sheet->getStyle('A1:Z1000')->getNumberFormat()->setFormatCode('@');

//print_r(json_encode($array_1,true));

$worksheet1->fromArray($array_1);
$worksheets = [$worksheet1];

$column_n = 'E';

foreach ($worksheets as $worksheet) {	
	// Iterate through each row in the worksheet
	foreach ($worksheet->getRowIterator() as $row) {
		// Get the row number
		$rowNumber = $row->getRowIndex();

		if ($rowNumber == 1) {
		} else {
			$rowNumber = $row->getRowIndex();			
			$col_edit_to = $column_n . '' . $rowNumber;
			
			$sheet	->getStyle($col_edit_to)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);
		}
	}
}

$sheet->getColumnDimension('A')->setWidth(15);
$sheet->getColumnDimension('B')->setWidth(20);
$sheet->getColumnDimension('C')->setWidth(20);
$sheet->getColumnDimension('D')->setWidth(45);
$sheet->getColumnDimension('E')->setWidth(35);
$sheet->getColumnDimension('F')->setWidth(35);
$sheet->getColumnDimension('G')->setWidth(10);
$sheet->getColumnDimension('H')->setWidth(35);
$sheet->getColumnDimension('I')->setWidth(20);
$sheet->getColumnDimension('J')->setWidth(15);
$sheet->getColumnDimension('K')->setWidth(15);
$sheet->getColumnDimension('L')->setWidth(15);
$sheet->getColumnDimension('M')->setWidth(15);
$sheet->getColumnDimension('N')->setWidth(15);
$sheet->getColumnDimension('O')->setWidth(15);

$risk = "Payment_File_Letter";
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