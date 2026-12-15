<?php
$filenames='';
//$client=$Your_Name;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'D:\xampp\htdocs\Collaboration\vendor\phpmailer\phpmailer\src\Exception.php';
require 'D:\xampp\htdocs\Collaboration\vendor\phpmailer\phpmailer\src\PHPMailer.php';
require 'D:\xampp\htdocs\Collaboration\vendor\phpmailer\phpmailer\src\SMTP.php';

$mail = new PHPMailer(true);
						
if(empty($to)){
	$error="No Email Address";
			
	$insertaudit="INSERT INTO Sent(Client,FileName,Reason,Time_affected,sent) 
	VALUE('$client','$filenames','$error','$TimeAffected','NO')";
	$queryaudit=mysqli_query($dbc,$insertaudit);
	
}elseif(filter_var($to, FILTER_VALIDATE_EMAIL)) {
			
	$split = explode('@', $to);
	$domain=$split['1'];			
	//if (checkdnsrr($domain , "MX")) {		
		
	require("smtp.php");
	$mail->WordWrap = 50;  	

	//$mail->AddAttachment($Path.$file);    // optional name
	$mail->IsHTML(true);                                  // set email format to HTML

	$mail->Subject = $subject;
	$mail->Body    = "Dear Team ,<br><br>$msgtosend";
	$mail->AltBody = $msgtosend;
	
	if(!$mail->Send()){
		$error="Message could not be sent.".$mail->ErrorInfo;
		   
		$insertaudit="INSERT INTO Sent(Client,FileName,Reason,Time_affected,sent) 
		VALUE('$client','$filenames','$error','$TimeAffected','NO')";
		$queryaudit=mysqli_query($dbc,$insertaudit);
		
	}else{
		$error="Message sent.";
		$insertaudit="INSERT INTO Sent(Client,FileName,Reason,Time_affected,sent,emailto) 
		VALUE('$client','$filenames','$error','$TimeAffected','YES','$to')";
		$queryaudit=mysqli_query($dbc,$insertaudit);
		
	
	}
		
	/*
	} else {
		$error=" $to - No Email Relay Server exists;  Invalid email.";
		
		$insertaudit="INSERT INTO Sent(Client,FileName,Reason,Time_affected,sent) 
		VALUE('$client','$filenames','$error','$TimeAffected','NO')";
		$queryaudit=mysqli_query($dbc,$insertaudit);	
		
	}*/
} else {
	$error="$to Format is not a valid email address";
	  
	$insertaudit="INSERT INTO Sent(Client,FileName,Reason,Time_affected,sent) 
	VALUE('$client','$filenames','$error','$TimeAffected','NO')";
	$queryaudit=mysqli_query($dbc,$insertaudit);	
	
}			
?>