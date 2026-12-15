<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'D:\xampp\htdocs\Collaboration\vendor\phpmailer\phpmailer\src\Exception.php';
require 'D:\xampp\htdocs\Collaboration\vendor\phpmailer\phpmailer\src\PHPMailer.php';
require 'D:\xampp\htdocs\Collaboration\vendor\phpmailer\phpmailer\src\SMTP.php';

$sendto="Winrose.Ondego@minet.co.ke";
$add_cc1="Francis.Maina@Minet.co.ke";
$add_cc2="mwenda.kimathi@Minet.co.ke";
$add_cc3="Patrick.Omoro@minet.co.ke";

$to=$sendto;
$client=$type_sent;
$filenames='';
//$client=$Your_Name;
$subject=$type_sent;
$msgtosend="A claim has been reported and submitted on claims hub. Kindly check to verify.<br><br><b>Claim Details</b><br>
<table width=100% border=1>
	<tr>
		<td>Client Name</td>
		<td>".$FullName."</td>
	</tr>
	<tr>
		<td>Cell Phone</td>
		<td>".$ContactDetails."</td>
	</tr>
	<tr>
		<td>County</td>
		<td>".$county."</td>
	</tr>
	<tr>
		<td>Sub County / Locality</td>
		<td>".$subcounty." ".$ward." ".$village."</td>
	</tr>
	<tr>
		<td>Date of Incident</td>
		<td>".$date_time_of_loss."</td>
	</tr>
	<tr>
		<td>Incident Type</td>
		<td>".$type_sent."</td>
	</tr>
</table>";

if(empty($to)){
	$error="No Email Address";
			
	$insertaudit="INSERT INTO Sent(Client,FileName,Reason,Time_affected,sent) 
	VALUE('$client','$filenames','$error','$TimeAffected','NO')";
	$queryaudit=mysqli_query($dbc,$insertaudit);	
}elseif(filter_var($to, FILTER_VALIDATE_EMAIL)) {
			
	$split = explode('@', $to);
	$domain=$split['1'];			
	
	$mail = new PHPMailer(true);
	require("smtp.php");
	$mail->WordWrap = 50;  

	$mail->IsHTML(true);                                  // set email format to HTML

	$mail->Subject = $subject;
	$mail->Body    = "Dear $sendto ,<br><br>$msgtosend";
	$mail->AltBody = $msgtosend;
	
	if(!$mail->Send()){
		$error="Message could not be sent.".$mail->ErrorInfo;
		   
		$insertaudit="INSERT INTO Sent(Client,FileName,Reason,Time_affected,sent) 
		VALUE('$client','$filenames','$error','$TimeAffected','NO')";
		$queryaudit=@mysqli_query($dbc,$insertaudit);
		
	}else{
		$error="Message sent.";
		$insertaudit="INSERT INTO Sent(Client,FileName,Reason,Time_affected,sent,emailto) 
		VALUE('$client','$filenames','$error','$TimeAffected','YES','$to')";
		$queryaudit=@mysqli_query($dbc,$insertaudit);
	}
}else {
	$error="$to Format is not a valid email address";
	  
	$insertaudit="INSERT INTO Sent(Client,FileName,Reason,Time_affected,sent) 
	VALUE('$client','$filenames','$error','$TimeAffected','NO')";
	$queryaudit=@mysqli_query($dbc,$insertaudit);		
}	

$selectsCase_1emails="SELECT username,names FROM users WHERE county='$county' AND access='KWS Outpost'";
$queryssCase_1_emails=@mysqli_query($dbc,$selectsCase_1emails);
$claimant_1_claims=@mysqli_fetch_array($queryssCase_1_emails,MYSQLI_ASSOC);
$kws_claim=@$claimant_1_claims['username'];
$KWS_name=@$claimant_1_claims['names'];

$to_kws_email=$kws_claim;
$cc_kws="";
$cc_kws1="mmaloba@kws.go.ke";
$cc_kws2="gnzale@kws.go.ke";

$to_kws=$to_kws_email;
$client=$type_sent;
$filenames='';
//$client=$Your_Name;
$subject=$type_sent;
$msgtosend="Dear $KWS_name, <br><br>A claim has been reported and submitted through Consultium claims hub. Kindly check to verify.<br><br><b>Claim Details</b><br>
<table width=100% border=1>
	<tr>
		<td>Client Name</td>
		<td>".$FullName."</td>
	</tr>
	<tr>
		<td>Cell Phone</td>
		<td>".$ContactDetails."</td>
	</tr>
	<tr>
		<td>County</td>
		<td>".$county."</td>
	</tr>
	<tr>
		<td>Sub County / Locality</td>
		<td>".$subcounty." ".$ward." ".$village."</td>
	</tr>
	<tr>
		<td>Date of Incident</td>
		<td>".$date_time_of_loss."</td>
	</tr>
	<tr>
		<td>Incident Type</td>
		<td>".$type_sent."</td>
	</tr>
</table><br><br>Regards<br>Human Wildlife Conflict Consultium<br><br>
<b>Disclaimer</b>
<br>
This email message, including any attachment(s), is intended only for the named recipient(s) and may contain confidential, proprietary or legally privileged information. Unauthorized individuals or entities are not permitted access to this information. Any dissemination, distribution, disclosure, or copying of this information is unauthorized and strictly prohibited. If you have received this message in error, please advise the sender by reply email, and delete this message and any attachments.
Here at Consultium we care for your privacy. That is why we have taken appropriate measures to ensure that the data you have provided to us is always secure. If you have any questions related to GDPR compliance or data protection, please contact our Data Protection Officer.
On all services provided, Consultium standard Terms & Conditions of Business, as amended from time to time, are applicable. These can be found through our website or will be sent to you upon request.
";

if(empty($to)){
	$error="No Email Address";
			
	$insertaudit="INSERT INTO Sent(Client,FileName,Reason,Time_affected,sent) 
	VALUE('$client','$filenames','$error','$TimeAffected','NO')";
	$queryaudit=mysqli_query($dbc,$insertaudit);	
}elseif(filter_var($to, FILTER_VALIDATE_EMAIL)) {
			
	$split = explode('@', $to);
	$domain=$split['1'];			
	
	$mail = new PHPMailer(true);
	require("smtp_kws.php");
	$mail->WordWrap = 50;  

	$mail->IsHTML(true);                                  // set email format to HTML

	$mail->Subject = $subject;
	$mail->Body    = $msgtosend;
	$mail->AltBody = $msgtosend;
	
	if(!$mail->Send()){
		$error="Message could not be sent.".$mail->ErrorInfo;
		   
		$insertaudit="INSERT INTO Sent(Client,FileName,Reason,Time_affected,sent) 
		VALUE('$client','$filenames','$error','$TimeAffected','NO')";
		$queryaudit=@mysqli_query($dbc,$insertaudit);
		
	}else{
		$error="Message sent.";
		$insertaudit="INSERT INTO Sent(Client,FileName,Reason,Time_affected,sent,emailto) 
		VALUE('$client','$filenames','$error','$TimeAffected','YES','$to')";
		$queryaudit=@mysqli_query($dbc,$insertaudit);
	}
}else {
	$error="$to Format is not a valid email address";
	  
	$insertaudit="INSERT INTO Sent(Client,FileName,Reason,Time_affected,sent) 
	VALUE('$client','$filenames','$error','$TimeAffected','NO')";
	$queryaudit=@mysqli_query($dbc,$insertaudit);		
}			
?>
