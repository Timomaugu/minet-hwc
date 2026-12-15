<?php
if (!function_exists('get_php_drive_letter')) {
	function get_php_drive_letter(): ?string {
		// 1) Try PHP executable location (works for CLI and many server setups)
		$path = PHP_BINARY ?? null;

		// 2) Fallback: running script filename (useful under web server)
		if (!$path && !empty($_SERVER['SCRIPT_FILENAME'])) {
			$path = $_SERVER['SCRIPT_FILENAME'];
		}

		// 3) Final fallback: __FILE__ of current file
		if (!$path) {
			$path = __FILE__;
		}

		$real = realpath($path);
		if (!$real) {
			$real = $path; // still try with original if realpath fails
		}

		// Normalize slashes
		$real = str_replace('/', DIRECTORY_SEPARATOR, $real);

		// Windows drive letter pattern: "C:" at start
		if (preg_match('#^([A-Za-z]:)#', $real, $m)) {
			return strtoupper($m[1]); // e.g. "C:"
		}
		// UNC paths (\\server\share) or non-Windows (Linux/macOS) => no drive letter
		return null;
	}
}

// Usage
$drive = get_php_drive_letter();
$root_directory=$drive."\\xampp\htdocs";
include("$root_directory/e_aml.php");

	//$mail->FromName = ;
	$mail->AddAddress($to);               // name is optional
	$mail->AddBCC('watson.muturi@minet.co.ke');  
	$mail->AddBCC('evan.wakae@minet.co.ke');  
	
	
	if(@!empty($cc1)){
		$mail->AddCC($cc1);  
	}
	
	if(@!empty($cc2)){
		$mail->AddCC($cc2);  
	}
	
	if(@!empty($cc3)){
		$mail->AddCC($cc3);  
	}
	
	if(@!empty($cc4)){
		$mail->AddCC($cc4);  
	}
	
	if(@!empty($cc5)){
		$mail->AddCC($cc5);  
	}
	
	$mail->AddReplyTo("winrose.ondego@minet.co.ke", "Minet Representative");

?>