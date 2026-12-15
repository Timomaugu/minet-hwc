<?php 
function EncryptData($source){ 
  $fp=fopen("ProductionCertificate.cer","r"); 
  $pub_key=fread($fp,8192); 
  fclose($fp); 
  $key_resource = openssl_get_publickey($pub_key); 

  openssl_public_encrypt($source,$crypttext, $key_resource ); 
  /*uses the already existing key resource*/ 
  return(base64_encode($crypttext)); 
  //echo base64_encode($crypttext);
}
$pass='3sc2Oi93nt3r2o2o!';
$sec_cod = EncryptData($pass); 
$sec_cod = "PqcJgYyH07HvQ/fy6Q5Ogya7NyX/W5CUgxwLAjqVD2UEDKhlOhNHgvd/hR8MvO49jLnDtOWAtjrvJslOHet/RMVEXNUBqTBzXaKi7/brpDjx343w0JDFnXvBi7fOOhcEWFkfoebgB11c3J1EhHJE7rrFEvPfeak3YqZ9iVD/4uVLPjD/d9iuOy07nQh1mIL4XbPJZL6su2e02q2jHdld/6KNa5GSlmslaPuPDOHoiwoRX/3LY/5KQEprmU36iP7Va++aIo8KnTVc3ldaNSsdGcbx3t7AIpVJyHS0N/4G8YvV51C/FB+uj/oONIXT+uwTGqlKcVPCjORwHxa93ylUyw=="; 
?>