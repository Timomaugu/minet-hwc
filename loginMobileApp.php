<?php

    $inputJSON = file_get_contents('php://input');
    $input = json_decode($inputJSON, TRUE); //convert JSON into array

    @session_start();	
    $ipAddress = $_SERVER['REMOTE_ADDR'];

    date_default_timezone_set("Africa/Nairobi");
    $time_out=date('Y/m/d h:i:sa');
    $TimeAffected=date('Y/m/d H:i:s');
    $Date=date('Y/m/d');

    include_once("ds/db_connect.php");
                            
    if(isset($input['username']) && isset($input['password'])){
		$username=strip_tags(trim($input['username']));
		$password=md5(strip_tags(trim($input['password'])));
      
        $select="SELECT * FROM users WHERE username='$username' AND password='$password'";
        $querys=@mysqli_query($dbc,$select);
        $rw=@mysqli_fetch_array($querys,MYSQLI_ASSOC);
        $numrows=mysqli_num_rows($querys);
        
        $selectCheckNums="SELECT * FROM users WHERE username='$username'";
        $querysNums=@mysqli_query($dbc,$selectCheckNums);
        $rwCheckNums=@mysqli_fetch_array($querysNums,MYSQLI_ASSOC);
        @$numsitself=$rwCheckNums['nums'];
        
        if($numsitself==''){
            $nums=0;
        }else{
            $nums=$numsitself;
        }
        if($numsitself>10){

            $response["status"] = 1;
			$response["message"] = "Account has been locked out";

        }else{
        
        if ($numrows <1) {
            $insertauditUPDATEpass="UPDATE users SET nums=$nums+1 WHERE username='$username'";
            $queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);

            $response["status"] = 1;
			$response["message"] = " Kindly check username or Password";

        }elseif($numrows >0){
            $insertauditUPDATEpass="UPDATE users SET nums=0 WHERE username='$username'";
            $queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
            
            $_SESSION['userlogs_d']=$username;							
        
            $insertaudit="INSERT INTO audit(user,action,date_time) 
            VALUE('$username','User Successful Log in Mobile App','$TimeAffected')";
            $queryaudit=mysqli_query($dbc,$insertaudit);
            
            $access=$rw['access'];
            $_SESSION['_acc_']=$access;
                                        
            if($access=='CVO'){
               // header("Location:cvo");

						$response["status"] = 0;
						$response["message"] = "Login successful";
						$response["idusers"] = $rw['idusers'];
						$response["names"] = $rw['names'];
                        $response["phonenumber"] = $rw['phonenumber'];
                        $response["access"] = $rw['access'];
						$response["username"] = $rw['username'];
						$response["county"] = $rw['county'];
                        $response["subcounty"] = $rw['subcounty'];
                        $response["sublocation"] = $rw['sublocation'];

            } else {
                $response["status"] = 1;
                $response["message"] = " Kindly contact Minet.";
            }					
        }
    }
        
} else {

    $response["status"] = 1;
	$response["message"] = "Logins not Provided";
}	
echo json_encode($response);					
?>