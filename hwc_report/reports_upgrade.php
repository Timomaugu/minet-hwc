<?php	
set_time_limit(1200);						
@session_start();
define("LOG_FILE", "HWC_downloads.log");

// One shared connection; credentials live only in ds/db_connect.php.
require_once __DIR__ . '/../ds/db_connect.php';

date_default_timezone_set("Africa/Nairobi");
$time_outs=date('Y_m_d_h_i_s');
$time_out=date('Y/m/d h:i:s');
$Today_Date=date('Y-m-d');

/*						
$DateFrom=@mysqli_real_escape_string($dbc,$_REQUEST['DateFrom']);
$DateTo=@mysqli_real_escape_string($dbc,$_REQUEST['DateTo']);
$reporttype=@mysqli_real_escape_string($dbc,$_REQUEST['reporttype']);					
$claim_type=@mysqli_real_escape_string($dbc,$_REQUEST['claim_type']);
*/

$reporttype = urlencode($reporttype);

// Run the PHP script directly (no HTTP request needed)
ob_start();
include "download_hwcs.php";
$HQ_my_excel_content = ob_get_clean();

// Build file paths
$HQ_my_excel_filename = __DIR__ . "/downloads/" . $reporttype . "Reports" . $time_outs . ".xls";
$HQ_my_excel_filenames = $reporttype . "Reports" . $time_outs . ".xls";

// Save file locally
if (file_put_contents($HQ_my_excel_filename, $HQ_my_excel_content) === false) {
    die("Failed to save file.");
}

$file = $HQ_my_excel_filename;

// Force download
if (file_exists($file)) {
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . basename($file) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($file));
    readfile($file);
    exit;
} else {
    echo "File not found.";
}

?>
