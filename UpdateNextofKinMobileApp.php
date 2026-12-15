<?php

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d h:i:sa');
$TimeAffected=date('Y/m/d H:i:s');
$Date=date('Y/m/d');

include_once("ds/db_connect.php");

		# code...
	@$data = $_POST['sender_information'];
    $json_data = json_decode($data , true);
	

// if (isset($_FILES["file"]["name"])) {
    
    if (isset($json_data['Relationship'])) {
        
    $Relationship=mysqli_real_escape_string($dbc,$json_data['Relationship']);
    $phone_no=mysqli_real_escape_string($dbc,$json_data['phone_no']);
    $claimant=mysqli_real_escape_string($dbc,$json_data['claimant']);
    //$claimantDecode=mysqli_real_escape_string($dbc,$json_data['claimant']);
    $full_name=mysqli_real_escape_string($dbc,stripslashes($json_data['full_name']));
    $id_no=mysqli_real_escape_string($dbc,stripslashes($json_data['id_no']));
    $user_naa=mysqli_real_escape_string($dbc,stripslashes($json_data['cvoUsername']));
    
    //$file=@$_POST['file'];
    //$file1Size=@$_FILES['file']['size'];									
    $allowed = array("mp4","mp3","jpg", "jpeg", "png","pdf","doc","docx","mp4","mpeg-4","mov","JPG","JPEG", "PNG","PDF","DOC","DOCX","MP4","MPEG-4","MOV","");
    //$file1Name=@pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
    $maxsize = 10097152; //2 MB maximum allowed.
    
    $uploads_dir = './Witness_Uploads/';
    /*
    $file1Names=@str_replace("'","",$_FILES['file']['name']);
    @$randomNumber1=rand(10, 2000).'.'.$file1Names;
    $Filenames1=$randomNumber1.''.$file1Names;
    $target_file1 = $uploads_dir . $randomNumber1;
    */	
    $sub='Witnesses Uploads';
    $Kv=0;
                                                                        
    if(empty($claimant)){

       // echo "Empty data";

        $response['success'] = false;
		$response['message'] = "Empty data";
    
    }else{
            
        $errors='';
        
            $file1Size=@mysqli_real_escape_string($dbc,stripslashes($_FILES['file']['size'][$i]));
            $file1Name=@pathinfo($_FILES['file']['name'][$i], PATHINFO_EXTENSION);
            if($file1Size > $maxsize){
                $errors.='Error 1';

               // echo "File size is larger than the allowed limit 10MB  ";

                $response['success'] = false;
		        $response['message'] = "File size is larger than the allowed limit 10MB ";

             									
            }elseif(!in_array($file1Name, $allowed)){
                $errors.='Error 2';

                //echo "Error: Please select a valid file format, Either Image, Doc or PDF. Your File Format is not allowed";

                $response['success'] = false;
                $response['message'] = "Error: Please select a valid file format, Either Image, Doc or PDF. Your File Format is not allowed";
            }
        
        
        if(empty($errors)){
            $upsClaims="INSERT INTO next_of_keen(Phone_number, name, relationship, id_no, dateadded, added_by, principal_member) 
                VALUES('$phone_no','$full_name','$Relationship','$id_no','$TimeAffected','$user_naa','$claimant')";
            $result_rst = mysqli_query($dbc,$upsClaims);
            
            $claimantsDetails="Name : $full_name, Phone number : $phone_no, ID Number : $id_no, Relationship : $Relationship";
            
            $sql="INSERT INTO audit (action,date_time, user, msg)
                VALUES('updating Claimant Next of kin Details - Claimant ID : $claimant','$TimeAffected','$user_naa','$claimantsDetails')";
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
                            mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,Additional) 
                            VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','Next of Kin KRA Pin','Next of Kin KRA Pin')");
                                if(mysqli_insert_id($dbc)){
                                    $Kv++;
                                    $Kv_items[] = mysqli_insert_id($dbc);  

                                    //echo "Successful upload";

                                    $response['success'] = true;
                                    $response['message'] = "Successful upload";
                                }else{
                                    
                                    //echo "Error";

                                    $response['success'] = false;
                                    $response['message'] = "Error";
                                }																	
                        }else{
                            
                        }
                    
                
            }else{

               // echo "There was an error. Kindly try again ";

                $response['success'] = false;
                $response['message'] = "There was an error. Kindly try again";

            }
        }
    }
}	else {

    //echo "No document attached. Kindly attach and try again";

    $response['success'] = false;
    $response['message'] = "No document attached. Kindly attach and try again";
}	

echo json_encode($response);

?>
