<?php

//require("Phpmailer/class.PHPMailer.php");
@session_start();	
$ipAddress = $_SERVER['REMOTE_ADDR'];

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d h:i:sa');
$TimeAffected=date('Y/m/d H:i:s');
$Date=date('Y/m/d');

include_once("ds/db_connect.php");

   # code...
   @$data = $_POST['sender_information'];
   $json_data = json_decode($data , true);


if(isset($_POST['sender_information'])){	

    $user_naa=mysqli_real_escape_string($dbc,stripslashes($json_data['cvoUsername']));

    $SubCounty=mysqli_real_escape_string($dbc,$json_data['SubCounty']);
    $County=mysqli_real_escape_string($dbc,$json_data['County']);
    $claimant=mysqli_real_escape_string($dbc,$json_data['claimant']);
    $claimantDecode=mysqli_real_escape_string($dbc,$json_data['claimant']);
    $occupation=mysqli_real_escape_string($dbc,stripslashes($json_data['occupation']));
    $id_no=mysqli_real_escape_string($dbc,stripslashes($json_data['id_no']));
    $kra_no=mysqli_real_escape_string($dbc,stripslashes($json_data['kra_no']));
    
    $pass=md5($id_no);
    
    if(empty($claimant)){

        $response['success'] = false;
        $response['message'] = "Failed! Kindly try again later";
    
    }elseif(empty($id_no)){

        $response['success'] = false;
        $response['message'] = "Kindly enter ID Number ";
     
    }elseif(empty($kra_no)){

        $response['success'] = false;
        $response['message'] = " Kindly provide KRA PIN Number ";
  
    }else{
        $Checkcomplete="SELECT username,kra_pin,county,subcounty,id_no,occupation,names FROM users WHERE idusers='$claimant'";
        $queryssCaseSubComplete=@mysqli_query($dbc,$Checkcomplete);
        $rwClaimantComplete=@mysqli_fetch_array($queryssCaseSubComplete,MYSQLI_ASSOC);
        @$cou=$rwClaimantComplete['county'];
        @$subco=$rwClaimantComplete['subcounty'];
        @$idno=$rwClaimantComplete['id_no'];
        @$occu=$rwClaimantComplete['occupation'];
        @$names=$rwClaimantComplete['names'];
        @$kra_pin=$rwClaimantComplete['kra_no'];
        @$username=$rwClaimantComplete['username'];
        
        $IDNo=$idno;

        //include('iprs/iprscheck.php');
        $fullname='';
        if(empty($fullname)){
            $Your_Name=$names;
        }else{
            $Your_Name=$fullname;
        }
                    
        $file=@$_POST['file'];
        $file1Size=@$_FILES['file']['size'];									
        $allowed = array("mp4","mp3","jpg", "jpeg", "png","pdf","doc","docx","mp4","mpeg-4","mov","JPG","JPEG", "PNG","PDF","DOC","DOCX","MP4","MPEG-4","MOV","");
        $file1Name=@pathinfo($file, PATHINFO_EXTENSION);
        $maxsize = 10097152; //2 MB maximum allowed.
        
        
        $uploads_dir = './Witness_Uploads/';
        $file1Names=@str_replace("'","",$_FILES['file']['name']);
        @$randomNumber1=rand(10, 2000).'.'.$file1Names;
        $Filenames1=$randomNumber1.''.$file1Names;
        $target_file1 = $uploads_dir . $randomNumber1;
            
        $sub='Witnesses Uploads';
        $Kv=0;
        
        $previousDetails="County : $cou, Subcounty : $subco, ID Number : $idno, KRA PIN : $kra_pin, Occupation : $occu";
        
        $errors='';
        
            $file1Size=@mysqli_real_escape_string($dbc,stripslashes($_FILES['file']['size']));
            $file1Name=@pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
            if($file1Size > $maxsize){
                $errors.='Error 1';

                
                $response['success'] = false;
                $response['message'] = "File size is larger than the allowed limit 10MB  ";
									
            }elseif(!in_array($file1Name, $allowed)){
                $errors.='Error 2';

                $response['success'] = false;
                $response['message'] = "Error: Please select a valid file format, Either Image, Doc or PDF. Your File Format is not allowed";
             
            }
        
        
        if(empty($errors)){
            $upsClaims="UPDATE users SET names='$Your_Name', password ='$pass', county='$County', subcounty='$SubCounty', id_no='$id_no', kra_pin='$kra_no', occupation='$occupation' WHERE idusers='$claimant'";
            $result_rst = mysqli_query($dbc,$upsClaims);
            
            $upsClaimsCounty="UPDATE claims SET county='$County' WHERE cellphone='$username'";
            $result_rstCounty = mysqli_query($dbc,$upsClaimsCounty);
            
            $claimantsDetails="County : $County, Subcounty : $SubCounty, ID Number : $id_no, KRA PIN No : $kra_no, Occupation : $occupation";
            
            $sql="INSERT INTO audit (action,date_time, user, msg)
                VALUES('updating Claimant Mising Details - Claimant ID : $claimant($previousDetails)','$TimeAffected','$user_naa','$claimantsDetails')";
            $result = mysqli_query($dbc ,$sql);	
                        
            if($result_rst){
               
                    
                                                                
                        $file1Names=basename($_FILES['file']['name']);
                        @$mimetype=mime_content_type($file1Names);
                        @$randomNumber1=rand(10, 2000).'.'.$file1Names;
                        $Filenames1=$randomNumber1.''.$file1Names;
                        $target_file1 = $uploads_dir . $randomNumber1;		
                        $filetype=@strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
                        
                        if(move_uploaded_file(str_replace("'","",$_FILES["file"]["tmp_name"]), $target_file1)){ 
                            chmod($target_file1, 0755);
                            mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,Additional) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','Claimant KRA Pin','Claimant KRA Pin')");
                                if(mysqli_insert_id($dbc)){
                                    $Kv++;
                                    $Kv_items[] = mysqli_insert_id($dbc);  

                                    $response['success'] = true;
                                    $response['message'] = "Claim updated";
                                }else{
                                    //echo "Error";

                                    $response['success'] = false;
                                    $response['message'] = "Error";
                                }																	
                        }else{

                            $response['success'] = false;
                            $response['message'] = "Image upload error";
                            
                        }
    
                                                                
            }else{

                
            $response['success'] = false;
            $response['message'] = "There was an error. Kindly try again";
             
            }
        }
    }
} else {

        
    // echo 'No data added';

     $response['success'] = false;
     $response['message'] = "No data added";
}

echo json_encode($response);					


?>
