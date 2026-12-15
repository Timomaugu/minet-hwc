<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once("ds/db_connect.php");

$ipAddress = $_SERVER['REMOTE_ADDR'];
date_default_timezone_set("Africa/Nairobi");
$TimeAffected=date('Y/m/d H:i:s');

@define("LOG_FILE", "logs/Tokens.log");

error_log("[INFO: " . date("Y-m-d H:i:s") . "] Token Generation \n", 3, LOG_FILE);
error_log("[INFO: " . date("Y-m-d H:i:s") . "] =========================================================================== \n", 3, LOG_FILE);

$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE);

error_log("[INFO: " . date("Y-m-d H:i:s") . "] Data : " . var_export($input,true). " from " . $ipAddress. "\n", 3, LOG_FILE);

$username=@mysqli_real_escape_string($dbc,strip_tags(trim(strtolower($input['username']))));
$password=@mysqli_real_escape_string($dbc,strip_tags(trim(md5($input['password']))));
$token="Bearer ".base64_encode($username).base64_encode($password).base64_encode($TimeAffected);

error_log("[INFO: " . date("Y-m-d H:i:s") . "] TOKEN : " . var_export($token,true). " from " . $ipAddress. "\n", 3, LOG_FILE);
error_log("[INFO: " . date("Y-m-d H:i:s") . "] username : " . $username. " from " . $ipAddress. "\n", 3, LOG_FILE);
error_log("[INFO: " . date("Y-m-d H:i:s") . "] password : " . $password. " from " . $ipAddress. "\n", 3, LOG_FILE);

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
	header("HTTP/1.1 501 Not Implemented, Check Method used");
	$response['status']=0;
	$response['message']="Wrong Request Method used. Kindly use GET";	
}else{
	if(empty($input)){
		header("HTTP/1.1 501 Not Implemented, Empty Data set");
		$response['status']=0;
		$response['message']="Empty data set shared";	
	}else{
		
		if(strtolower($username) !='pula' AND strtolower($username) !='ab'){
			header("HTTP/1.1 401 Unauthorized");
			$response['status']=0;
			$response['message']="Not Authorised. Check credentials";	
		}elseif(empty($password)){
			header("HTTP/1.1 401 Unauthorized");
			$response['status']=0;
			$response['message']="Not Authorised. Check credentials";	
		}else{	
			$CheckUserQry = "SELECT * FROM inter_tokens WHERE (username='$username' AND password ='$password')";
			$resultCheckUser = mysqli_query($dbc,$CheckUserQry);
			$rowsUserCheck=mysqli_num_rows($resultCheckUser);
					
			if($rowsUserCheck < 1){
				header("HTTP/1.1 401 Unauthorized");
				$response['status']=0;
				$response['message']="Not Authorised. Check credentials supplied";	
			}else{
				$PolicyUpdate="UPDATE inter_tokens SET tokens='$token', date_tok_created='$TimeAffected' WHERE (username='$username' AND password ='$password')";
				$ResultsTypeIn = mysqli_query($dbc, $PolicyUpdate);
				
				if($ResultsTypeIn){							
					header("HTTP/1.1 200 OK");
					$response['status']=1;
					$response['message']=$token;
				}else{
					header("HTTP/1.1 501 Not Implemented, Empty Data set");
					$response['status']=0;
					$response['message']="Token not generated. Try again";	
				}
			}
		}	
	}
}

echo json_encode($response);
?>