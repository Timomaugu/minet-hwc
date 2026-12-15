<?php

    date_default_timezone_set("Africa/Nairobi");
    $time_out=date('Y/m/d h:i:sa');
    $TimeAffected=date('Y/m/d H:i:s');
    $Date=date('Y/m/d');

    # code...
    @$data = $_POST['sender_information'];
    $json_data = json_decode($data , true);

    include_once("ds/db_connect.php");	


    if (isset($json_data['claimant'])) {

        $comments=$json_data["comments"];
        $Recomendations=$json_data["Recomendations"];
        $claimant=$json_data["claimant"];
        $paymentMode=$json_data["paymentMode"];
        $bankAccountName=$json_data["bankAccountName"];
        $bankAccountNumber=$json_data["bankAccountNumber"];
        $bankName=$json_data["bankName"];
        $bankBranch=$json_data["bankBranch"];
				
        //$file=mysqli_real_escape_string($dbc,stripslashes($_FILES['file']));
        $user_naa=mysqli_real_escape_string($dbc,stripslashes($json_data['cvoUsername']));
                                        
        $allowed = array("jpg", "jpeg", "png","pdf","doc","docx","mp4","mpeg-4","mov","JPG","JPEG", "PNG","PDF","DOC","DOCX","MP4","MPEG-4","MOV","");
        //$file1Name=@pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
        $maxsize = 10097152; //2 MB maximum allowed.
        
       // $total = count($_FILES['file']['name']);
       $total = 1;
        
        $uploads_dir = './Witness_Uploads/';
        $file1Names=@str_replace("'","",$_FILES['file']['name']);
        @$randomNumber1=rand(10, 2000).'.'.$file1Names;
        $Filenames1=$randomNumber1.''.$file1Names;
        $target_file1 = $uploads_dir . $randomNumber1;
            
        $sub='Witnesses Uploads';
        $Kv=0;

        
        if(empty($comments)){

            $response['success'] = false;
            $response['message'] = ' Comments are required   ';

        }elseif(empty($Recomendations)){

           // echo ' Add Recommendations  ';

            $response['success'] = false;
            $response['message'] = "Add Recommendations";
        
        }else{
            $errors='';
            for( $i=0 ; $i < $total ; $i++ ) {
                $file1Size=@mysqli_real_escape_string($dbc,stripslashes($_FILES['file']['size'][$i]));
                $file1Name=@pathinfo($_FILES['file']['name'][$i], PATHINFO_EXTENSION);
                if($file1Size > $maxsize){
                    $errors.='Error 1';

                   // echo ' File size is larger than the allowed limit 10MB ';

                    $response['success'] = false;
                    $response['message'] = "File size is larger than the allowed limit 10MB";
                                                    
                }elseif(!in_array($file1Name, $allowed)){
                    $errors.='Error 2';

                    //echo 'Error: Please select a valid file format, Either Image, Doc or PDF. Your File Format is not allowed '.$file1Name;
                    
                    $response['success'] = false;
                    $response['message'] = "Error: Please select a valid file format, Either Image, Doc or PDF. Your File Format is not allowed ";
                
                }
            }
            
            if(empty($errors)){
                $selectSP="SELECT idservice_providers FROM service_providers WHERE Claim_ID='$claimant' AND type='CVO'";
                $querys_SP=@mysqli_query($dbc,$selectSP);
                $Nums_SP=@mysqli_num_rows($querys_SP);
                //$Nums_SP=0;
                
                if($Nums_SP>0){

                   // echo 'You have already updated this record ';

                    $response['success'] = false;
                    $response['message'] = "You have already updated this record";
                
                }else{
                    $sql_Incidence_Report="INSERT INTO service_providers (Claim_ID, comments, recommendations, added_by, date_added, type)
                        VALUES('$claimant','$comments','$Recomendations','$user_naa','$TimeAffected','CVO')";
                    $result_Incidence_Report = mysqli_query($dbc ,$sql_Incidence_Report);
										
					$upsClaims="INSERT INTO bank_details(bank_name,account_no, claimant, date_added, branch,account_name) 
						VALUES('$bankName','$bankAccountNumber','$claimant', '$TimeAffected','$bankBranch','$bankAccountName')";
					$result_rst = mysqli_query($dbc,$upsClaims);
                    
                    if($result_Incidence_Report){
                        
                        if(!empty($_FILES['file']['name'])){
                           											
                                $file1Names=basename($_FILES['file']['name']);
                                @$mimetype=mime_content_type($file1Names);
                                @$randomNumber1=rand(10, 2000).'.'.$file1Names;
                                $Filenames1=$randomNumber1.''.$file1Names;
                                $target_file1 = $uploads_dir . $randomNumber1;		
                                $filetype=@strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
                                
                                if(move_uploaded_file(str_replace("'","",$_FILES["file"]["tmp_name"]), $target_file1)){ 														
                                    chmod($target_file1, 0755);
                                    $qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Photographs')");
                                    if($qry){}else{}																																
                                }else{}
                            
                        }
                        if(!empty($_FILES['Post_mortem']['name'])){
                           												
                                $file1Names=basename($_FILES['Post_mortem']['name']);
                                @$mimetype=mime_content_type($file1Names);
                                @$randomNumber1=rand(10, 2000).'.'.$file1Names;
                                $Filenames1=$randomNumber1.''.$file1Names;
                                $target_file1 = $uploads_dir . $randomNumber1;		
                                $filetype=@strtolower(pathinfo($_FILES['Post_mortem']['name'], PATHINFO_EXTENSION));
                                
                                if(move_uploaded_file(str_replace("'","",$_FILES["Post_mortem"]["tmp_name"]), $target_file1)){ 														
                                    chmod($target_file1, 0755);
                                    $qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Post Mortem')");
                                    if($qry){}else{}																																
                                }else{}
                            
                        }
                        if(!empty($_FILES['Cert_Dependency']['name'])){
                          											
                                $file1Names=basename($_FILES['Cert_Dependency']['name']);
                                @$mimetype=mime_content_type($file1Names);
                                @$randomNumber1=rand(10, 2000).'.'.$file1Names;
                                $Filenames1=$randomNumber1.''.$file1Names;
                                $target_file1 = $uploads_dir . $randomNumber1;		
                                $filetype=@strtolower(pathinfo($_FILES['Cert_Dependency']['name'], PATHINFO_EXTENSION));
                                
                                if(move_uploaded_file(str_replace("'","",$_FILES["Cert_Dependency"]["tmp_name"]), $target_file1)){ 														
                                    chmod($target_file1, 0755);
                                    $qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Certificate of Dependency')");
                                    if($qry){}else{}																																
                                }else{}
                            
                        }
                        if(!empty($_FILES['Death_Certificate']['name'])){
                           											
                                $file1Names=basename($_FILES['Death_Certificate']['name']);
                                @$mimetype=mime_content_type($file1Names);
                                @$randomNumber1=rand(10, 2000).'.'.$file1Names;
                                $Filenames1=$randomNumber1.''.$file1Names;
                                $target_file1 = $uploads_dir . $randomNumber1;		
                                $filetype=@strtolower(pathinfo($_FILES['Death_Certificate']['name'], PATHINFO_EXTENSION));
                                
                                if(move_uploaded_file(str_replace("'","",$_FILES["Death_Certificate"]["tmp_name"]), $target_file1)){ 														
                                    chmod($target_file1, 0755);
                                    $qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Death Certificate')");
                                    if($qry){}else{}																																
                                }else{}
                            
                        }
                        if(!empty($_FILES['Burial_Permit']['name'])){
                           											
                                $file1Names=basename($_FILES['Burial_Permit']['name']);
                                @$mimetype=mime_content_type($file1Names);
                                @$randomNumber1=rand(10, 2000).'.'.$file1Names;
                                $Filenames1=$randomNumber1.''.$file1Names;
                                $target_file1 = $uploads_dir . $randomNumber1;		
                                $filetype=@strtolower(pathinfo($_FILES['Burial_Permit']['name'], PATHINFO_EXTENSION));
                                
                                if(move_uploaded_file(str_replace("'","",$_FILES["Burial_Permit"]["tmp_name"]), $target_file1)){ 														
                                    chmod($target_file1, 0755);
                                    $qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Burial Permit')");
                                    if($qry){}else{}																																
                                }else{}
                            
                        }
                        if(!empty($_FILES['Chief_Statement']['name'])){
                           											
                                $file1Names=basename($_FILES['Chief_Statement']['name']);
                                @$mimetype=mime_content_type($file1Names);
                                @$randomNumber1=rand(10, 2000).'.'.$file1Names;
                                $Filenames1=$randomNumber1.''.$file1Names;
                                $target_file1 = $uploads_dir . $randomNumber1;		
                                $filetype=@strtolower(pathinfo($_FILES['Chief_Statement']['name'], PATHINFO_EXTENSION));
                                
                                if(move_uploaded_file(str_replace("'","",$_FILES["Chief_Statement"]["tmp_name"]), $target_file1)){ 														
                                    chmod($target_file1, 0755);
                                    $qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Chief Statement')");
                                    if($qry){}else{}																																
                                }else{}
                            
                        }
                        if(!empty($_FILES['Next_kin']['name'])){
                           											
                                $file1Names=basename($_FILES['Next_kin']['name']);
                                @$mimetype=mime_content_type($file1Names);
                                @$randomNumber1=rand(10, 2000).'.'.$file1Names;
                                $Filenames1=$randomNumber1.''.$file1Names;
                                $target_file1 = $uploads_dir . $randomNumber1;		
                                $filetype=@strtolower(pathinfo($_FILES['Next_kin']['name'], PATHINFO_EXTENSION));
                                
                                if(move_uploaded_file(str_replace("'","",$_FILES["Next_kin"]["tmp_name"]), $target_file1)){ 														
                                    chmod($target_file1, 0755);
                                    $qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Next of Kin ID')");
                                    if($qry){}else{}																																
                                }else{}
                            
                        }
                        if(!empty($_FILES['claimant_id']['name'])){
                           										
                                $file1Names=basename($_FILES['claimant_id']['name']);
                                @$mimetype=mime_content_type($file1Names);
                                @$randomNumber1=rand(10, 2000).'.'.$file1Names;
                                $Filenames1=$randomNumber1.''.$file1Names;
                                $target_file1 = $uploads_dir . $randomNumber1;		
                                $filetype=@strtolower(pathinfo($_FILES['claimant_id']['name'], PATHINFO_EXTENSION));
                                
                                if(move_uploaded_file(str_replace("'","",$_FILES["claimant_id"]["tmp_name"]), $target_file1)){ 														
                                    chmod($target_file1, 0755);
                                    $qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Claimant ID')");
                                    if($qry){}else{}																																
                                }else{}
                            
                        }
                        if(!empty($_FILES['police_abstract']['name'])){
                           												
                                $file1Names=basename($_FILES['police_abstract']['name']);
                                @$mimetype=mime_content_type($file1Names);
                                @$randomNumber1=rand(10, 2000).'.'.$file1Names;
                                $Filenames1=$randomNumber1.''.$file1Names;
                                $target_file1 = $uploads_dir . $randomNumber1;		
                                $filetype=@strtolower(pathinfo($_FILES['police_abstract']['name'], PATHINFO_EXTENSION));
                                
                                if(move_uploaded_file(str_replace("'","",$_FILES["police_abstract"]["tmp_name"]), $target_file1)){ 														
                                    chmod($target_file1, 0755);
                                    $qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Police Abstract')");
                                    if($qry){}else{}																																
                                }else{}
                            
                        }
                        
                        $selectClm="SELECT cellphone FROM claims WHERE idclaims='$claimant'";
                        $querysCc=@mysqli_query($dbc,$selectClm);
                        $rwClaimantCC=@mysqli_fetch_array($querysCc,MYSQLI_ASSOC);
                        $cellphoneClaimant=$rwClaimantCC['cellphone'];
                        
                        $selectClaimantSt="SELECT idusers,kra_pin,id_no FROM users WHERE phonenumber='$cellphoneClaimant'";
                        $querysClaimantSta=@mysqli_query($dbc,$selectClaimantSt);
                        $rwClaimantStat=@mysqli_fetch_array($querysClaimantSta,MYSQLI_ASSOC);
                        $idusers_no=base64_encode($rwClaimantStat['idusers']);
                        $kra_pin=$rwClaimantStat['kra_pin'];
                        $id_no=$rwClaimantStat['id_no'];													
                        
                        $upsClaims="UPDATE claims SET cvo ='1' WHERE idclaims='$claimant'";
                        $result_rst = mysqli_query($dbc,$upsClaims);
                        
                        $sql="INSERT INTO audit (action,date_time, user, msg)
                            VALUES('updating CVO report - Claim ID : $claimant','$TimeAffected','$user_naa','$comments')";
                        $result = mysqli_query($dbc ,$sql);												
                        
                        //if(empty($kra_pin) OR empty($id_no)){
                            if(empty($id_no)){

                           // echo 'Kindly update Claimant Details';

                            $response['success'] = false;
                            $response['message'] = "Kindly update Claimant Details";
                            
                        }else{

                           // echo 'Claim updated';

                            $response['success'] = true;
                            $response['message'] = "Claim updated";
                        
                        }	
                    }else{

                        //echo 'There was an error. Kindly try again';

                        $response['success'] = false;
                        $response['message'] = "There was an error. Kindly try again";
                        
        
                    }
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