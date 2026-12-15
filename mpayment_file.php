<?php
// This endpoint streams a binary XLSX. PHP notices/deprecations must go to the
// error log, never into the download, or Excel sees a corrupted ZIP archive.
ini_set('display_errors', '0');
ob_start();

require_once('vendor/autoload.php');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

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

$array_1 = array(["Credit Identity String Type", "Credit Identity String", "Validation Identity String Type", "Validation Identity String", "Amount", "Comment", "Mpesa Number"]);

while($rws_Users=mysqli_fetch_array($resultt,MYSQLI_ASSOC)){
	$ben=$rws_Users['claimant'];
	$claim_id=$rws_Users['claim_id'];

	$User="SELECT mode_payment, cellphone, Claimant,category, id_no, datereported FROM claims WHERE idclaims='$claim_id' AND status NOT IN ('closed')";
	$reuser =mysqli_query($dbc,$User);
	$rwNames=mysqli_fetch_array($reuser,MYSQLI_ASSOC);
	$user_Claimant=@$rwNames['Claimant'];
	$mode_payment=@$rwNames['mode_payment'];
	$cellphone=@$rwNames['cellphone'];	
	$category=@$rwNames['category'];	
	$id_no=@$rwNames['id_no'];	
	$date_reported = @$rwNames['datereported'];	
	$datereported = @strtotime($rwNames['datereported']);	
	
	$amounts=@$rws_Users['amount'];
	$comments='TAS'.@$claim_id.' '.@$user_Claimant;
	
	/*
	if($datereported >= strtotime('2025-11-30')){
		
	}else{
	*/
		if($rws_Users['amount'] > 0 AND $rws_Users['amount'] <= 100000){	
			if(empty($user_Claimant)){
				
			}else{
				$array = array("MSISDN", "$cellphone", "[National ID][ID Number]", "$id_no", "$amounts", "$comments", hwc_download_mpesa_number($dbc, $claim_id));
				array_push($array_1, $array);	
			}
		}
	//}
}

while($rws_Users_above=mysqli_fetch_array($resultt_above,MYSQLI_ASSOC)){
	$ben=$rws_Users_above['claimant'];
	$claim_id=$rws_Users_above['claim_id'];

	$User="SELECT mode_payment, cellphone, Claimant,category, id_no, datereported FROM claims WHERE idclaims='$claim_id' AND status NOT IN ('closed')";
	$reuser =mysqli_query($dbc,$User);
	$rwNames=mysqli_fetch_array($reuser,MYSQLI_ASSOC);
	$user_Claimant=@$rwNames['Claimant'];
	$mode_payment=@$rwNames['mode_payment'];
	$cellphone=@$rwNames['cellphone'];	
	$category=@$rwNames['category'];	
	$id_no=@$rwNames['id_no'];	
	$date_reported = @$rwNames['datereported'];	
	$datereported = @strtotime($rwNames['datereported']);
	
	$User_bank="SELECT * FROM bank_details WHERE claimant='$claim_id' ORDER BY idbank_details DESC";
	$reuser_bank=@mysqli_query($dbc,$User_bank);	
	$rwNames_bank=@mysqli_fetch_array($reuser_bank,MYSQLI_ASSOC);
	$bank_name=@$rwNames_bank['bank_name'];	
	$account_no=@$rwNames_bank['account_no'];
	$added_swift_code=@$rwNames_bank['swift_code'];
	
	$amounts=@$rws_Users_above['amount'];
	$comments='TAS'.@$claim_id.' '.@$user_Claimant;	
	
	if($datereported >= strtotime('2025-11-30')){
		
	}else{
		if($rws_Users_above['amount'] > 100000 AND $rws_Users_above['amount'] < 250000){
			if(empty($user_Claimant)){
				
			}else{
				if(empty($account_no)){	
					$array = array("MSISDN", "$cellphone", "[National ID][ID Number]", "$id_no", "$amounts", "$comments", hwc_download_mpesa_number($dbc, $claim_id));
					array_push($array_1, $array);			
				}
			}
		}
	}
}

$header = array_shift($array_1); // remove header row

$groups = [];
foreach ($array_1 as $row) {
    $key = trim($row[1]);
    $groups[$key][] = $row;
}

// --------------------------------------
// Split into unique + duplicates
// --------------------------------------
$uniqueRows = [];
$duplicateRows = [];

foreach ($groups as $key => $rows) {
    if (count($rows) > 1) {
        // Take the first record to "Unique"
        $uniqueRows[] = $rows[0];
        // Remaining records go to "Duplicates"
        foreach (array_slice($rows, 1) as $r) {
            $r[] = "Duplicate of: " . $key;
            $duplicateRows[] = $r;
        }
    } else {
        // Single occurrence → Unique
        $uniqueRows[] = $rows[0];
    }
}

// Sort duplicates by column B so each group stays together
usort($duplicateRows, fn($a, $b) => strcmp($a[1], $b[1]));

// --------------------------------------
// Create spreadsheet
// --------------------------------------
$spreadsheet = new Spreadsheet();
$spreadsheet->removeSheetByIndex(0);
$spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(11);

// --- Unique sheet ---
$uniqueSheet = new Worksheet($spreadsheet, "Single Claim Per Claimant");
$spreadsheet->addSheet($uniqueSheet);
$uniqueSheet->fromArray([$header], null, 'A1');
$uniqueSheet->fromArray($uniqueRows, null, 'A2');
$uniqueSheet->getStyle('B')->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);
//$uniqueSheet->getStyle('B')->getNumberFormat()->setFormatCode('@');

// --- Duplicates sheet ---
$duplicatesSheet = new Worksheet($spreadsheet, "Multiple Claims Per Claimant");
$spreadsheet->addSheet($duplicatesSheet);
$dupHeader = array_merge($header, ['Duplicate Info']);
$duplicatesSheet->fromArray([$dupHeader], null, 'A1');
$duplicatesSheet->fromArray($duplicateRows, null, 'A2');

$duplicatesSheet->getStyle('B')->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);
//$duplicatesSheet->getStyle('B')->getNumberFormat()->setFormatCode('@');

// Auto-size columns
foreach (['Single Claim Per Claimant', 'Multiple Claims Per Claimant'] as $sheetName) {
    $ws = $spreadsheet->getSheetByName($sheetName);
    foreach (range('A', 'H') as $col) {
        $ws->getColumnDimension($col)->setAutoSize(true);
    }
}

// --------------------------------------
// Save and download
// --------------------------------------

$writer = new Xlsx($spreadsheet);
$file_name = 'payment_files/Mpesa_Payment_File_' . date('Y_m_d_His') . '.xlsx';
$writer->save($file_name);

if (file_exists($file_name)) {
	// Discard anything buffered so far (e.g. vendor deprecation notices) before
	// writing the ZIP bytes. Any diagnostics remain in the PHP error log.
	while (ob_get_level() > 0) {
		ob_end_clean();
	}
	clearstatcache(true, $file_name);
	header('Content-Description: File Transfer');
	header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
	header('Content-Disposition: attachment; filename="' . basename($file_name) . '"');
	header('Content-Transfer-Encoding: binary');
	header('Expires: 0');
	header('Cache-Control: must-revalidate');
	header('Pragma: public');
	header('Content-Length: ' . filesize($file_name));
	readfile($file_name);
	exit;
} else {
	echo 'File not found.';
}
?>