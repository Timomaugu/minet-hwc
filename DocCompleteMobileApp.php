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
		$Incapacity=mysqli_real_escape_string($dbc,$json_data['Incapacity']);
		
		$date_reported=mysqli_real_escape_string($dbc,$json_data['date_reported']);
		$Duration=mysqli_real_escape_string($dbc,$json_data['Duration']);
		$date_of_commencement=mysqli_real_escape_string($dbc,$json_data['date_of_commencement']);
		$Info_Consistent=mysqli_real_escape_string($dbc,$json_data['Info_Consistent']);
		$Couse_circumstances=mysqli_real_escape_string($dbc,$json_data['Couse_circumstances']);

		$category=mysqli_real_escape_string($dbc,$json_data['category']);
		$user_naa=mysqli_real_escape_string($dbc,stripslashes($json_data['cvoUsername']));
		
		//$file=mysqli_real_escape_string($dbc,stripslashes($_POST['file']));
		//$file1Size=@mysqli_real_escape_string($dbc,stripslashes($_FILES['file']['size']));									
		$allowed = array("mp4","mp3","jpg", "jpeg", "png","pdf","doc","docx","mp4","mpeg-4","mov","JPG","JPEG", "PNG","PDF","DOC","DOCX","MP4","MPEG-4","MOV","");
		//$file1Name=@pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
		$maxsize = 10097152; //2 MB maximum allowed.
		
		/*
		$total = count($_FILES['file']['name']);									
		$file1Names=@str_replace("'","",$_FILES['file']['name']);
		@$randomNumber1=rand(10, 2000).'.'.$file1Names;
		$Filenames1=$randomNumber1.''.$file1Names;
		$target_file1 = $uploads_dir . $randomNumber1;
		*/
		
		$uploads_dir = './Witness_Uploads/';									
		$sub='Witnesses Uploads';
		$Kv=0;
											
		if(empty($comments)){

				
			$response['success'] = false;
			$response['message'] = " Comments are required  ";
		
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
					$response['message'] = "File size is larger than the allowed limit 10MB  ";
					
													
				}elseif(!in_array($file1Name, $allowed)){
					$errors.='Error 2';

					$response['success'] = false;
					$response['message'] = "Error: Please select a valid file format, Either Image, Doc or PDF. Your File Format is not allowed";
					
				}
			
			
			if(empty($errors)){
				$selectSP="SELECT idservice_providers FROM service_providers WHERE Claim_ID='$claimant' AND type='Doctor'";
				$querys_SP=@mysqli_query($dbc,$selectSP);
				$Nums_SP=@mysqli_num_rows($querys_SP);
				
				if($Nums_SP>0){

					$response['success'] = false;
					$response['message'] = "You have already updated this record  ";
					
				}else{												
					$sql_Incidence_Report="INSERT INTO service_providers (date_reported,Duration,date_of_commencement,Info_Consistent,Couse_circumstances,Claim_ID, comments, recommendations, added_by, date_added, type,Incapacity)
						VALUES('$date_reported','$Duration','$date_of_commencement','$Info_Consistent','$Couse_circumstances','$claimant','$comments','$Recomendations','$user_naa','$TimeAffected','Doctor','$Incapacity')";
					$result_Incidence_Report = mysqli_query($dbc ,$sql_Incidence_Report);
					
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
																			
						if(!empty($_FILES['Doctor_progress']['name'])){
																		
								$file1Names=basename($_FILES['Doctor_progress']['name']);
								$mimetype=mime_content_type($file1Names);
								@$randomNumber1=rand(10, 2000).'.'.$file1Names;
								$Filenames1=$randomNumber1.''.$file1Names;
								$target_file1 = $uploads_dir . $randomNumber1;		
								$filetype=@strtolower(pathinfo($_FILES['Doctor_progress']['name'], PATHINFO_EXTENSION));
								
								if(move_uploaded_file(str_replace("'","",$_FILES["Doctor_progress"]["tmp_name"]), $target_file1)){ 														
									chmod($target_file1, 0755);
									$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Doctor Progress')");
									if($qry){}else{}																																
								}else{}
							
						}
						
						if(!empty($_FILES['medical_discharge']['name'])){
																		
								$file1Names=basename($_FILES['medical_discharge']['name']);
								$mimetype=mime_content_type($file1Names);
								@$randomNumber1=rand(10, 2000).'.'.$file1Names;
								$Filenames1=$randomNumber1.''.$file1Names;
								$target_file1 = $uploads_dir . $randomNumber1;		
								$filetype=@strtolower(pathinfo($_FILES['medical_discharge']['name'], PATHINFO_EXTENSION));
								
								if(move_uploaded_file(str_replace("'","",$_FILES["medical_discharge"]["tmp_name"]), $target_file1)){ 														
									chmod($target_file1, 0755);
									$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Medical Discharge')");
									if($qry){}else{}																																
								}else{}
							
						}
						if(!empty($_FILES['medical_expenses']['name'])){
																			
								$file1Names=basename($_FILES['medical_expenses']['name']);
								@$mimetype=mime_content_type($file1Names);
								@$randomNumber1=rand(10, 2000).'.'.$file1Names;
								$Filenames1=$randomNumber1.''.$file1Names;
								$target_file1 = $uploads_dir . $randomNumber1;		
								$filetype=@strtolower(pathinfo($_FILES['medical_expenses']['name'], PATHINFO_EXTENSION));
								
								if(move_uploaded_file(str_replace("'","",$_FILES["medical_expenses"]["tmp_name"]), $target_file1)){ 														
									chmod($target_file1, 0755);
									$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Medical Expenses')");
									if($qry){}else{}																																
								}else{}
							
						}
						if(!empty($_FILES['prescribed_medical_report']['name'])){
																	
								$file1Names=basename($_FILES['prescribed_medical_report']['name']);
								$mimetype=mime_content_type($file1Names);
								@$randomNumber1=rand(10, 2000).'.'.$file1Names;
								$Filenames1=$randomNumber1.''.$file1Names;
								$target_file1 = $uploads_dir . $randomNumber1;		
								$filetype=@strtolower(pathinfo($_FILES['prescribed_medical_report']['name'], PATHINFO_EXTENSION));
								
								if(move_uploaded_file(str_replace("'","",$_FILES["prescribed_medical_report"]["tmp_name"]), $target_file1)){ 														
									chmod($target_file1, 0755);
									$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Prescribed Medical Report')");
									if($qry){}else{}																																
								}else{}
							
						}
						
						$upsClaims="UPDATE claims SET doctor ='1' WHERE idclaims='$claimant'";
						$result_rst = mysqli_query($dbc,$upsClaims);
						
						$sql="INSERT INTO audit (action,date_time, user, msg)
							VALUES('updating Doctor report - Claim ID : $claimant','$TimeAffected','$user_naa','$comments')";
						$result = mysqli_query($dbc ,$sql);
						
						$Checkcomplete="SELECT cropassessor,lossadjuster,investigator,paravet FROM claims WHERE idclaims='$claimant'";
						$queryssCaseSubComplete=@mysqli_query($dbc,$Checkcomplete);
						$rwClaimantComplete=@mysqli_fetch_array($queryssCaseSubComplete,MYSQLI_ASSOC);
						@$cropassessor=$rwClaimantComplete['cropassessor'];
						@$lossadjuster=$rwClaimantComplete['lossadjuster'];
						@$investigator=$rwClaimantComplete['investigator'];
						@$paravet=$rwClaimantComplete['paravet'];
						
						if($category=='Death'){

							$response['success'] = true;
							$response['message'] = "Claim updated. Finalising with Police";
					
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
								