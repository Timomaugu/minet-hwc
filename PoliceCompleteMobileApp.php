<?php

        date_default_timezone_set("Africa/Nairobi");
        $time_out=date('Y/m/d h:i:sa');
        $TimeAffected=date('Y/m/d H:i:s');
        $Date=date('Y/m/d');

        # code...
        @$data = $_POST['sender_information'];
        $json_data = json_decode($data , true);
    
        include_once("ds/db_connect.php");	
        
        if(isset($json_data['claimant'])){	

            $comments=mysqli_real_escape_string($dbc,$json_data['comments']);
            $Recomendations=mysqli_real_escape_string($dbc,$json_data['Recomendations']);
            $claimant=mysqli_real_escape_string($dbc,$json_data['claimant']);
            //$Incapacity=mysqli_real_escape_string($dbc,$_POST['Incapacity']);
            $ObNumber=mysqli_real_escape_string($dbc,$json_data['amount']);
            //$file=mysqli_real_escape_string($dbc,stripslashes($json_data['file']));

            $category=mysqli_real_escape_string($dbc,$json_data['category']);
            $user_naa=mysqli_real_escape_string($dbc,stripslashes($json_data['cvoUsername']));
            //$file1Size=@mysqli_real_escape_string($dbc,stripslashes($_FILES['file']['size']));									
            $allowed = array("mp4","mp3","jpg", "jpeg", "png","pdf","doc","docx","mp4","mpeg-4","mov","JPG","JPEG", "PNG","PDF","DOC","DOCX","MP4","MPEG-4","MOV","");
            //$file1Name=@pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
            $maxsize = 10097152; //2 MB maximum allowed.
            
        
            
            $uploads_dir = './Witness_Uploads/';
            $file1Names=@str_replace("'","",$_FILES['file']['name']);
            @$randomNumber1=rand(10, 2000).'.'.$file1Names;
            $Filenames1=$randomNumber1.''.$file1Names;
            $target_file1 = $uploads_dir . $randomNumber1;
                
            $sub='Witnesses Uploads';
            $Kv=0;
                                                
            if(empty($comments)){

                $response['success'] = false;
                $response['message'] = "Comments are required ";
               
            }elseif(empty($Recomendations)){

                $response['success'] = false;
                $response['message'] = "Add Recommendations ";
               
            }else{
                $errors='';
                
                    $file1Size=@mysqli_real_escape_string($dbc,stripslashes($_FILES['file']['size']));
                    $file1Name=@pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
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
                    $selectSP="SELECT idservice_providers FROM service_providers WHERE Claim_ID='$claimant' AND type='Police'";
                    $querys_SP=@mysqli_query($dbc,$selectSP);
                    $Nums_SP=@mysqli_num_rows($querys_SP);
                    
                    if($Nums_SP>0){

                        $response['success'] = false;
                        $response['message'] = "You have already updated this record ";
                       
                    }else{
                        $sql_Incidence_Report="INSERT INTO service_providers (ObNumber, Claim_ID, comments, recommendations, added_by, date_added, type)
                            VALUES('$ObNumber','$claimant','$comments','$Recomendations','$user_naa','$TimeAffected','Police')";
                        $result_Incidence_Report = mysqli_query($dbc ,$sql_Incidence_Report);
                        
                        if($result_Incidence_Report){
                                                     
                                $file1Names=basename($_FILES['file']['name']);
                                @$mimetype=mime_content_type($file1Names);
                                @$randomNumber1=rand(10, 2000).'.'.$file1Names;
                                $Filenames1=$randomNumber1.''.$file1Names;
                                $target_file1 = $uploads_dir . $randomNumber1;		
                                $filetype=@strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
                                
                                if(move_uploaded_file(str_replace("'","",$_FILES["file"]["tmp_name"]), $target_file1)){ 
                                    chmod($target_file1, 0755);
                                    mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','Doctor')");
                                        if(mysqli_insert_id($dbc)){
                                            $Kv++;
                                            $Kv_items[] = mysqli_insert_id($dbc);  

                                            $response['success'] = true;
                                            $response['message'] = "Claim updated for Death file";
                                        }else{
                                            //echo "Error";

                                            $response['success'] = false;
                                            $response['message'] = "Error";
                                        }																	
                                }else{
                                    
                                }
                            
                            $upsClaims="UPDATE claims SET police ='1' WHERE idclaims='$claimant'";
                            $result_rst = mysqli_query($dbc,$upsClaims);
                            
                            $sql="INSERT INTO audit (action,date_time, user, msg)
                                VALUES('updating Police report - Claim ID : $claimant','$TimeAffected','$user_naa','$comments')";
                            $result = mysqli_query($dbc ,$sql);
                            
                            $Checkcomplete="SELECT doctor,cropassessor,lossadjuster,investigator,paravet FROM claims WHERE idclaims='$claimant'";
                            $queryssCaseSubComplete=@mysqli_query($dbc,$Checkcomplete);
                            $rwClaimantComplete=@mysqli_fetch_array($queryssCaseSubComplete,MYSQLI_ASSOC);
                            @$cropassessor=$rwClaimantComplete['cropassessor'];
                            @$lossadjuster=$rwClaimantComplete['lossadjuster'];
                            @$investigator=$rwClaimantComplete['investigator'];
                            @$paravet=$rwClaimantComplete['paravet'];
                            @$doctor=$rwClaimantComplete['doctor'];
                            
                            if($category=='Death'){
                                if($investigator !='1'){
                                    //header("LOCATION:InvComplete");
                                    $response['success'] = true;
                                    $response['message'] = "Claim updated for Death. Update Investigator";
                                }elseif($doctor !='1'){
                                    //header("LOCATION:DocComplete");
                                    $response['success'] = true;
                                    $response['message'] = "Claim updated for Death. Update Doctor";
                                }else{	
                                    $upsClaimsCompletes="UPDATE claims SET status = 'Reports Complete' WHERE idclaims='$claimant'";
                                    $result_rstCompletes = mysqli_query($dbc,$upsClaimsCompletes);		
                                    
                                    $response['success'] = true;
                                    $response['message'] = "Claim updated for Death";
                                   
                                }
                            }elseif($category=='Injury'){
                                if($investigator !='1'){
                                    //header("LOCATION:InvComplete");
                                }else{	
                                    $upsClaimsCompletes="UPDATE claims SET status = 'Reports Complete' WHERE idclaims='$claimant'";
                                    $result_rstCompletes = mysqli_query($dbc,$upsClaimsCompletes);	
                                    
                                    $response['success'] = true;
                                    $response['message'] = "Claim updated for Injury";
                                   
                                }
                            }elseif($category=='Property Damage'){
                                if($lossadjuster !='1'){
                                    //header("LOCATION:LAComplete");
                                }elseif($investigator !='1'){
                                    //header("LOCATION:InvComplete");
                                }else{	
                                    $upsClaimsCompletes="UPDATE claims SET status = 'Reports Complete' WHERE idclaims='$claimant'";
                                    $result_rstCompletes = mysqli_query($dbc,$upsClaimsCompletes);		
                                    
                                    $response['success'] = true;
                                    $response['message'] = "Claim updated for Property Damage";
                                  
                                }
                            }elseif($category=='Crop Damage'){
                                if($cropassessor !='1'){
                                    //header("LOCATION:CAComplete");
                                }elseif($lossadjuster !='1'){
                                    //header("LOCATION:LAComplete");
                                }elseif($investigator !='1'){
                                    //header("LOCATION:InvComplete");
                                }else{	
                                    $upsClaimsCompletes="UPDATE claims SET status = 'Reports Complete' WHERE idclaims='$claimant'";
                                    $result_rstCompletes = mysqli_query($dbc,$upsClaimsCompletes);		
                                    
                                    $response['success'] = true;
                                    $response['message'] = "Claim updated for Crop Damage";
                                 
                                }
                            }elseif($category=='Livestock'){
                                if($cropassessor !='1'){
                                    //header("LOCATION:CAComplete");
                                }elseif($lossadjuster !='1'){
                                    //header("LOCATION:LAComplete");
                                }elseif($investigator !='1'){
                                    //header("LOCATION:InvComplete");
                                }elseif($paravet !='1'){
                                    //header("LOCATION:PaComplete");
                                }else{	
                                    $upsClaimsCompletes="UPDATE claims SET status = 'Reports Complete' WHERE idclaims='$claimant'";
                                    $result_rstCompletes = mysqli_query($dbc,$upsClaimsCompletes);		
                                    
                                    $response['success'] = true;
                                    $response['message'] = "Claim updated for Livestock";
                         
                                }
                            }
                        }else{

                            $response['success'] = false;
                            $response['message'] = "There was an error. Kindly try again ";
                           
                        }
                    }
                }
            }
        } else {

            $response['success'] = false;
            $response['message'] = "No data added";
        }
    
        echo json_encode($response);
        
        
?>
  