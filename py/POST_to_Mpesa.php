<?php
include_once("../config/kws.php");

include('Generate_tokens.php');

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d h:i:sa');
$TimeAffected=date('Y/m/d H:i:s');
$claim_date_time=date('YmdHis');
$Date_today=date('Y-m-d');

$requestedExecutionDate=$Date_today;
$mobileMoneyMno='MPESA';
$country='Kenya';
$endToEndIdentification=$claim_id.''.$claim_date_time;

$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://api.connect.stanbicbank.co.ke/api/sandbox/mobile-payments/',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{
  "originatorAccount": {
    "identification": {
      "mobileNumber": "'.$disburse_to.'"
    }
  },
  "requestedExecutionDate": "'.$Date_today.'",
  "dbsReferenceId": "'.$dbsReferenceId.'",
  "txnNarrative": "'.$txnNarrative.'",
  "callBackUrl": "https://collaborationkenya.minet.com/hwc/payments.php",
  "transferTransactionInformation": {
    "instructedAmount": {
      "amount": "'.$amount.'",
      "currencyCode": "KES"
    },
    "mobileMoneyMno": {
      "name": "'.$mobileMoneyMno.'"
    },
    "counterparty": {
      "name": "'.$name.'",
      "mobileNumber": "'.$disburse_to.'",
      "postalAddress": {
        "addressLine1": "'.$addressLine1.'",
        "addressLine2": "'.$addressLine2.'",
        "postCode": "'.$postCode.'",
        "town": "'.$town.'",
        "country": "'.$country.'"
      }
    },
    "remittanceInformation": {
      "type": "UNSTRUCTURED",
      "content": "CLAIMS"
    },
    "endToEndIdentification": "'.$endToEndIdentification.'"
  }
}',
  CURLOPT_HTTPHEADER => array(
    "Authorization: Bearer $access_token",
    "accept: application/json"
  ),
));

$response = curl_exec($curl);

curl_close($curl);

error_log("[INFO: " . date("Y-m-d H:i:s") . "] MPESA : Results POST To MPESA: " . $response."\n", 3, LOG_FILE);	

$input = @json_decode($response, TRUE);

$bankStatus=@$input['bankStatus'];
$reasonText=@$input['reasonText'];
$bankReferenceId=@$input['bankReferenceId'];

$_SESSION['case_res']=base64_encode($reasonText);
$_SESSION['case_res_s']=base64_encode($bankStatus);

if(strtoupper($bankStatus) =='PROCESSED'){
	
	$sql="INSERT INTO audit (action,date_time, user, userActedon)
		VALUES('MPesa- Payment Approved and paid  $txn_Narrative ($bankReferenceId)','$TimeAffected','$user_naa','$claim_id_number')";
	$result = mysqli_query($dbc ,$sql);	
	
	$select_Incidents="UPDATE claims SET paid='1', date_paid='$TimeAffected', confirmation_code='$bankReferenceId' WHERE idclaims='$claim_id_number'";
	$querys_Incidents=@mysqli_query($dbc,$select_Incidents);

	$selects_Updates="UPDATE invoices SET status='1', date_paid='$TimeAffected', transaction_id='$bankReferenceId' WHERE claim_id='$claim_id_number'";
	$queryss_updates=@mysqli_query($dbc,$selects_Updates);
}

header("LOCATION:inv");
