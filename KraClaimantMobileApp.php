<?php

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d h:i:sa');
$TimeAffected=date('Y/m/d H:i:s');
$Date=date('Y/m/d');

include_once("ds/db_connect.php");

		# code...
        @$data = $_POST['sender_information'];
        $json_data = json_decode($data , true);

if(isset($json_data['claimant'])){	

    $claimant=mysqli_real_escape_string($dbc,stripslashes($json_data['claimant']));
    $user_naa=mysqli_real_escape_string($dbc,stripslashes($json_data['cvoUsername']));
    					
    $allowed = array("mp4","mp3","jpg", "jpeg", "png","pdf","doc","docx","mp4","mpeg-4","mov","JPG","JPEG", "PNG","PDF","DOC","DOCX","MP4","MPEG-4","MOV","");
    
    $maxsize = 10097152; //2 MB maximum allowed.
    
    $uploads_dir = './Witness_Uploads/';

        
    $sub='Witnesses Uploads';
    $Kv=0;
    
    $errors='';
        
            $file1Size=@mysqli_real_escape_string($dbc,stripslashes($_FILES['file']['size']));
            $file1Name=@pathinfo($_FILES['file']['name'][$i], PATHINFO_EXTENSION);
            if($file1Size > $maxsize){
                $errors.='Error 1';

                $response['success'] = false;
                $response['message'] = "File size is larger than the allowed limit 10MB ";
									
            }elseif(!in_array($file1Name, $allowed)){
                $errors.='Error 2';

                $response['success'] = false;
                $response['message'] = "Error: Please select a valid file format, Either Image, Doc or PDF. Your File Format is not allowed";
             
            }
        
        
        if(empty($errors)){
           											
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
                                $response['message'] = "Successful upload";

                            }else{
                                //echo "Error";

                                $response['success'] = false;
                                $response['message'] = "Error";
                            }																	
                }else{
                    
                }
            
        }else{

            $response['success'] = false;
            $response['message'] = "There was an error. Kindly try again  ";
           
        }
    } else {

        //echo "No document attached. Kindly attach and try again";
    
        $response['success'] = false;
        $response['message'] = "No document attached. Kindly attach and try again";
    }	
    
    echo json_encode($response);

?>
			