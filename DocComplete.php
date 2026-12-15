<?php
include_once("config/cvo.php");
?>
<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Page title -->
    <title>::: Doctor | HWC Incidence Reporting :::</title>

    <!-- Place favicon.ico and apple-touch-icon.png in the root directory -->
    <!--<link rel="shortcut icon" type="image/ico" href="favicon.ico" />-->

    <!-- Vendor styles -->
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.css" />
    <link rel="stylesheet" href="vendor/metisMenu/dist/metisMenu.css" />
    <link rel="stylesheet" href="vendor/animate.css/animate.css" />
    <link rel="stylesheet" href="vendor/bootstrap/dist/css/bootstrap.css" />
    <link rel="stylesheet" href="vendor/datatables.net-bs/css/dataTables.bootstrap.min.css" />

    <!-- App styles -->
    <link rel="stylesheet" href="fonts/pe-icon-7-stroke/css/pe-icon-7-stroke.css" />
    <link rel="stylesheet" href="fonts/pe-icon-7-stroke/css/helper.css" />
    <link rel="stylesheet" href="styles/style.css">
	
	<script type="text/javascript" src="js/jquery-1.7.1.min.js"></script>
    <script type="text/javascript" src="js/jquery-ui-1.8.17.custom.min.js"></script>
	
	<script type="text/javascript">
           $(document).ready(function(){
 
               
               $("#County").change(function(){
                     var County=$("#County").val();
                     $.ajax({
                        type:"post",
                        url:"GetSubcounty",
                        data:"County="+County,
                        success:function(data){
                              $("#SubCounty").html(data);
                        }
                     });
               });
           });	   
		   
		    $(document).ready(function(){               
               $("#SubCounty").change(function(){
                     var SubCounty=$("#SubCounty").val();
                     $.ajax({
                        type:"post",
                        url:"GetTown",
                        data:"SubCounty="+SubCounty,
                        success:function(data){
                              $("#town").html(data);
                        }
                     });
               });
           });
		   
      </script>
<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #dddddd;
}
</style>
</head>
<body class="fixed-navbar fixed-sidebar">

<!-- Simple splash screen-->
<div class="splash"> <div class="color-line"></div><div class="splash-title"><h1>State Department for Wildlife</h1><div class="spinner"> <div class="rect1"></div> <div class="rect2"></div> <div class="rect3"></div> <div class="rect4"></div> <div class="rect5"></div> </div> </div> </div>
<!--[if lt IE 7]>
<p class="alert alert-danger">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
<![endif]-->

<!-- Header -->

<?php require('header.php');?>
<?php require('leftmenu.php');?>

<!-- Main Wrapper -->
<div id="wrapper">
<div class="content animate-panel">

    <div class="row">		
        <div class="col-lg-12">
            <div class="hpanel">
                <div class="panel-heading">					 
                    <div class="panel-tools">
                        <a class="showhide"><i class="fa fa-chevron-up"></i></a>
                        <a class="closebox"><i class="fa fa-times"></i></a>
                    </div>
                    <h4>CVO</h4> Incidence Reporting on behalf of Doctor
                </div>
				<?php
				$Claimants=mysqli_real_escape_string($dbc,base64_decode($_REQUEST['Case'])); 
				$ClaimantBases=mysqli_real_escape_string($dbc,$_REQUEST['Case']); 
				
				if(empty($Claimants)){
					$Claimant=$_SESSION['Claimants'];
					$ClaimantBase=$_SESSION['ClaimantBase'];
				}else{
					$Claimant=$Claimants;
					$ClaimantBase=$ClaimantBases;
					
					$_SESSION['Claimants']=$Claimants;
					$_SESSION['ClaimantBase']=$ClaimantBases;
				}
				
				$selectCla="SELECT cellphone, category FROM claims WHERE idclaims='$Claimant'";
				$querysCla=@mysqli_query($dbc,$selectCla);
				$rwCla=@mysqli_fetch_array($querysCla,MYSQLI_ASSOC);
				$idusers=@$rwCla['cellphone'];
				$category=@$rwCla['category'];
				
				$selectClaimant="SELECT sublocation,subcounty,county,phonenumber,id_no,occupation,names FROM users WHERE phonenumber='$idusers'";
				$querysClaimant=@mysqli_query($dbc,$selectClaimant);
				$numrowsClaimant=mysqli_num_rows($querysClaimant);
				$rwClaimant=@mysqli_fetch_array($querysClaimant,MYSQLI_ASSOC);
				
				$CheckSub="SELECT idclaims FROM claims WHERE idclaims='$Claimant' AND doctor IS NOT NULL";
				$queryssCaseSub=@mysqli_query($dbc,$CheckSub);
				$numsSub=mysqli_num_rows($queryssCaseSub);
				
				if($numsSub >0){
					
					$Checkcomplete="SELECT police,category,doctor,cropassessor,lossadjuster,investigator,paravet FROM claims WHERE idclaims='$Claimant'";
					$queryssCaseSubComplete=@mysqli_query($dbc,$Checkcomplete);
					$rwClaimantComplete=@mysqli_fetch_array($queryssCaseSubComplete,MYSQLI_ASSOC);
					$cropassessor=$rwClaimantComplete['cropassessor'];
					$lossadjuster=$rwClaimantComplete['lossadjuster'];
					$investigator=$rwClaimantComplete['investigator'];
					$paravet=$rwClaimantComplete['paravet'];
					$doctor=$rwClaimantComplete['doctor'];
					$category=$rwClaimantComplete['category'];
					$police=$rwClaimantComplete['police'];
					
					if($category=='Death' OR $category=='Injury'){
						$cropassessor='1';
						$lossadjuster='1';
						$paravet='1';						
					}
					
					if($cropassessor !='1'){
						header("LOCATION:CAComplete");
					}elseif($lossadjuster !='1'){
						header("LOCATION:LAComplete");
					}elseif($investigator !='1'){
						header("LOCATION:InvComplete");
					}elseif($paravet !='1'){
						header("LOCATION:PaComplete");
					}elseif($police !='1'){
						header("LOCATION:PoliceComplete");
					}else{
						$upsClaimsComplete="UPDATE claims SET status = 'Reports Complete' WHERE idclaims='$claimant'";
						$result_rstComplete = mysqli_query($dbc,$upsClaimsComplete);
						
						header("LOCATION:Incomcvo");
					}
					
				}else{
									
				?>
                <div class="panel-body">					
                    <div id="step1" class="p-m tab-pane active">
                        <div class="row">
                                <div class="col-lg-4">
                                    <p >
                                       <B>Claimant</B>
                                    </p>
									<table width=100%>
										<tr>
											<td>Name</td>
											<td><?php echo $rwClaimant['names'];?></td>
										</tr>
										<tr>
											<td>Phone Number</td>
											<td><?php echo $rwClaimant['phonenumber'];?></td>
										</tr>
										<tr>
											<td>ID Number</td>
											<td><?php echo $rwClaimant['id_no'];?></td>
										</tr>
										<tr>
											<td>Occupation</td>
											<td><?php echo $rwClaimant['occupation'];?></td>
										</tr>
										<tr>
											<td>County</td>
											<td><?php echo $rwClaimant['county'];?></td>
										</tr>
										<tr>
											<td>Sub-county</td>
											<td><?php echo $rwClaimant['subcounty'];?></td>
										</tr>
										<tr>
											<td>Exact Location</td>
											<td><?php echo $rwClaimant['sublocation'];?></td>
										</tr>
										<tr>
											<td>Policy type</td>
											<td><?php echo $category;?></td>
										</tr>									
										
									</table>
									<br>
									<br>
									<a class="btn btn-danger" href='Claim_Details?case=<?php echo base64_encode($ClaimantBases);?>'>Additional Claim details</a>
                                </div>
                                <div class="col-lg-8">
								<?php
								//require("Phpmailer/class.PHPMailer.php");
								@session_start();	
								$ipAddress = $_SERVER['REMOTE_ADDR'];

								date_default_timezone_set("Africa/Nairobi");
								$time_out=date('Y/m/d h:i:sa');
								$TimeAffected=date('Y/m/d H:i:s');
								$Date=date('Y/m/d');
							
								include_once("ds/db_connect.php");	
								
								if(isset($_POST['submitted'])){	

									$comments=mysqli_real_escape_string($dbc,$_POST['comments']);
									$Recomendations=mysqli_real_escape_string($dbc,$_POST['Recomendations']);
									$claimant=mysqli_real_escape_string($dbc,base64_decode($_POST['claimant']));
									$Incapacity=mysqli_real_escape_string($dbc,$_POST['Incapacity']);
									
									$date_reported=mysqli_real_escape_string($dbc,$_POST['date_reported']);
									$Duration=mysqli_real_escape_string($dbc,$_POST['Duration']);
									$date_of_commencement=mysqli_real_escape_string($dbc,$_POST['date_of_commencement']);
									$Info_Consistent=mysqli_real_escape_string($dbc,$_POST['Info_Consistent']);
									$Couse_circumstances=mysqli_real_escape_string($dbc,$_POST['Couse_circumstances']);
									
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
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> Comments are required   
											</div>
										<?php
									}elseif(empty($Recomendations)){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> Add Recommendations   
											</div>
										<?php
									}else{
										$errors='';
										for( $i=0 ; $i < $total ; $i++ ) {
											$file1Size=@mysqli_real_escape_string($dbc,stripslashes($_FILES['file']['size'][$i]));
											$file1Name=@pathinfo($_FILES['file']['name'][$i], PATHINFO_EXTENSION);
											if($file1Size > $maxsize){
												$errors.='Error 1';
												?>
													<div class="alert alert-danger">
														<strong>Alert!</strong> File size is larger than the allowed limit 10MB  
													</div>
												<?php										
											}elseif(!in_array($file1Name, $allowed)){
												$errors.='Error 2';
												?>
													<div class="alert alert-danger">
														<strong>Alert!</strong> Error: Please select a valid file format, Either Image, Doc or PDF. Your File Format is not allowed<?php echo $file1Name;?>
													</div>
												<?php
											}
										}
										
										if(empty($errors)){
											$selectSP="SELECT idservice_providers FROM service_providers WHERE Claim_ID='$claimant' AND type='Doctor'";
											$querys_SP=@mysqli_query($dbc,$selectSP);
											$Nums_SP=@mysqli_num_rows($querys_SP);
											
											if($Nums_SP>0){
												?>
													<div class="alert alert-danger">
														<strong>Alert!</strong> You have already updated this record   
													</div>
												<?php
											}else{												
												$sql_Incidence_Report="INSERT INTO service_providers (date_reported,Duration,date_of_commencement,Info_Consistent,Couse_circumstances,Claim_ID, comments, recommendations, added_by, date_added, type,Incapacity)
													VALUES('$date_reported','$Duration','$date_of_commencement','$Info_Consistent','$Couse_circumstances','$claimant','$comments','$Recomendations','$user_naa','$TimeAffected','Doctor','$Incapacity')";
												$result_Incidence_Report = mysqli_query($dbc ,$sql_Incidence_Report);
												
												if($result_Incidence_Report){
													if(!empty($_FILES['file']['name'])){
														$totals = count($_FILES['file']['name']);													
														for( $is=0 ; $is < $totals ; $is++ ) {												
															$file1Names=basename($_FILES['file']['name'][$is]);
															$mimetype=mime_content_type($file1Names);
															@$randomNumber1=rand(10, 2000).'.'.$file1Names;
															$Filenames1=$randomNumber1.''.$file1Names;
															$target_file1 = $uploads_dir . $randomNumber1;		
															$filetype=@strtolower(pathinfo($_FILES['file']['name'][$is], PATHINFO_EXTENSION));
															
															if(move_uploaded_file(str_replace("'","",$_FILES["file"]["tmp_name"][$is]), $target_file1)){ 														
																chmod($target_file1, 0755);
																$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Photographs')");
																if($qry){}else{}																																
															}else{}
														}
													}
																										
													if(!empty($_FILES['Doctor_progress']['name'])){
														$totals = count($_FILES['Doctor_progress']['name']);													
														for( $is=0 ; $is < $totals ; $is++ ) {												
															$file1Names=basename($_FILES['Doctor_progress']['name'][$is]);
															$mimetype=mime_content_type($file1Names);
															@$randomNumber1=rand(10, 2000).'.'.$file1Names;
															$Filenames1=$randomNumber1.''.$file1Names;
															$target_file1 = $uploads_dir . $randomNumber1;		
															$filetype=@strtolower(pathinfo($_FILES['Doctor_progress']['name'][$is], PATHINFO_EXTENSION));
															
															if(move_uploaded_file(str_replace("'","",$_FILES["Doctor_progress"]["tmp_name"][$is]), $target_file1)){ 														
																chmod($target_file1, 0755);
																$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Doctor Progress')");
																if($qry){}else{}																																
															}else{}
														}
													}
													
													if(!empty($_FILES['medical_discharge']['name'])){
														$totals = count($_FILES['medical_discharge']['name']);													
														for( $is=0 ; $is < $totals ; $is++ ) {												
															$file1Names=basename($_FILES['medical_discharge']['name'][$is]);
															$mimetype=mime_content_type($file1Names);
															@$randomNumber1=rand(10, 2000).'.'.$file1Names;
															$Filenames1=$randomNumber1.''.$file1Names;
															$target_file1 = $uploads_dir . $randomNumber1;		
															$filetype=@strtolower(pathinfo($_FILES['medical_discharge']['name'][$is], PATHINFO_EXTENSION));
															
															if(move_uploaded_file(str_replace("'","",$_FILES["medical_discharge"]["tmp_name"][$is]), $target_file1)){ 														
																chmod($target_file1, 0755);
																$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Medical Discharge')");
																if($qry){}else{}																																
															}else{}
														}
													}
													if(!empty($_FILES['medical_expenses']['name'])){
														$totals = count($_FILES['medical_expenses']['name']);													
														for( $is=0 ; $is < $totals ; $is++ ) {												
															$file1Names=basename($_FILES['medical_expenses']['name'][$is]);
															$mimetype=mime_content_type($file1Names);
															@$randomNumber1=rand(10, 2000).'.'.$file1Names;
															$Filenames1=$randomNumber1.''.$file1Names;
															$target_file1 = $uploads_dir . $randomNumber1;		
															$filetype=@strtolower(pathinfo($_FILES['medical_expenses']['name'][$is], PATHINFO_EXTENSION));
															
															if(move_uploaded_file(str_replace("'","",$_FILES["medical_expenses"]["tmp_name"][$is]), $target_file1)){ 														
																chmod($target_file1, 0755);
																$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Medical Expenses')");
																if($qry){}else{}																																
															}else{}
														}
													}
													if(!empty($_FILES['prescribed_medical_report']['name'])){
														$totals = count($_FILES['prescribed_medical_report']['name']);													
														for( $is=0 ; $is < $totals ; $is++ ) {												
															$file1Names=basename($_FILES['prescribed_medical_report']['name'][$is]);
															$mimetype=mime_content_type($file1Names);
															@$randomNumber1=rand(10, 2000).'.'.$file1Names;
															$Filenames1=$randomNumber1.''.$file1Names;
															$target_file1 = $uploads_dir . $randomNumber1;		
															$filetype=@strtolower(pathinfo($_FILES['prescribed_medical_report']['name'][$is], PATHINFO_EXTENSION));
															
															if(move_uploaded_file(str_replace("'","",$_FILES["prescribed_medical_report"]["tmp_name"][$is]), $target_file1)){ 														
																chmod($target_file1, 0755);
																$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Prescribed Medical Report')");
																if($qry){}else{}																																
															}else{}
														}
													}
													
													$upsClaims="UPDATE claims SET doctor ='1' WHERE idclaims='$claimant'";
													$result_rst = mysqli_query($dbc,$upsClaims);
													
													$sql="INSERT INTO audit (action,date_time, user, msg)
														VALUES('updating Doctor report - Claim ID : $claimant','$TimeAffected','$user_naa','$comments')";
													$result = mysqli_query($dbc ,$sql);
													
													$Checkcomplete="SELECT cropassessor,lossadjuster,investigator,paravet FROM claims WHERE idclaims='$Claimant'";
													$queryssCaseSubComplete=@mysqli_query($dbc,$Checkcomplete);
													$rwClaimantComplete=@mysqli_fetch_array($queryssCaseSubComplete,MYSQLI_ASSOC);
													$cropassessor=$rwClaimantComplete['cropassessor'];
													$lossadjuster=$rwClaimantComplete['lossadjuster'];
													$investigator=$rwClaimantComplete['investigator'];
													$paravet=$rwClaimantComplete['paravet'];
													
													if($category=='Death'){
														?>
														<script>
															alert('Claim updated. Finalising with Police');
															window.location = 'PoliceComplete';
														</script>
														<?php
													}elseif($category=='Injury'){
														if($investigator !='1'){
															header("LOCATION:InvComplete");
														}else{	
															$upsClaimsCompletes="UPDATE claims SET status = 'Reports Complete' WHERE idclaims='$claimant'";
															$result_rstCompletes = mysqli_query($dbc,$upsClaimsCompletes);													
															?>
															<script>
																alert('Claim updated.');
																window.location = 'Incomcvo';
															</script>
															<?php
														}
													}elseif($category=='Property Damage'){
														if($lossadjuster !='1'){
															header("LOCATION:LAComplete");
														}elseif($investigator !='1'){
															header("LOCATION:InvComplete");
														}else{	
															$upsClaimsCompletes="UPDATE claims SET status = 'Reports Complete' WHERE idclaims='$claimant'";
															$result_rstCompletes = mysqli_query($dbc,$upsClaimsCompletes);													
															?>
															<script>
																alert('Claim updated.');
																window.location = 'Incomcvo';
															</script>
															<?php
														}
													}elseif($category=='Crop Damage'){
														if($cropassessor !='1'){
															header("LOCATION:CAComplete");
														}elseif($lossadjuster !='1'){
															header("LOCATION:LAComplete");
														}elseif($investigator !='1'){
															header("LOCATION:InvComplete");
														}else{	
															$upsClaimsCompletes="UPDATE claims SET status = 'Reports Complete' WHERE idclaims='$claimant'";
															$result_rstCompletes = mysqli_query($dbc,$upsClaimsCompletes);													
															?>
															<script>
																alert('Claim updated.');
																window.location = 'Incomcvo';
															</script>
															<?php
														}
													}elseif($category=='Livestock'){
														if($cropassessor !='1'){
															header("LOCATION:CAComplete");
														}elseif($lossadjuster !='1'){
															header("LOCATION:LAComplete");
														}elseif($investigator !='1'){
															header("LOCATION:InvComplete");
														}elseif($paravet !='1'){
															header("LOCATION:PaComplete");
														}else{	
															$upsClaimsCompletes="UPDATE claims SET status = 'Reports Complete' WHERE idclaims='$claimant'";
															$result_rstCompletes = mysqli_query($dbc,$upsClaimsCompletes);													
															?>
															<script>
																alert('Claim updated.');
																window.location = 'Incomcvo';
															</script>
															<?php
														}
													}
												}else{
													?>
														<div class="alert alert-danger">
															<strong>Alert!</strong> There was an error. Kindly try again  
														</div>
													<?php
												}
											}
										}
									}
								}
								?>
								<div class="text-center m-b-md" id="wizardControl">
									<?php
									if($category=='Death'){
										?>
											<a class="btn btn-default" href="#">CVO</a>
											<a class="btn btn-default" href="InvComplete">Investigator</a>
											<a class="btn btn-primary" href="#">Doctor</a>
											<a class="btn btn-default" href="#">Police</a>
										<?php
									}elseif($category=='Injury'){
										?>
											<a class="btn btn-default" href="#">CVO</a>
											<a class="btn btn-default" href="InvComplete">Investigator</a>
											<a class="btn btn-primary" href="#">Doctor</a>
										<?php
									}elseif($category=='Property Damage'){
										?>
											<a class="btn btn-default" href="#">CVO</a>
											<a class="btn btn-default" href="LAComplete">Loss Adjuster</a>
											<a class="btn btn-default" href="InvComplete">Investigator</a>
										<?php
									}elseif($category=='Crop Damage'){
										?>
											<a class="btn btn-default" href="#">CVO</a>
											<a class="btn btn-default" href="CAComplete">Crop Assessor</a>
											<a class="btn btn-default" href="LAComplete">Loss Adjuster</a>
											<a class="btn btn-default" href="InvComplete">Investigator</a>
										<?php
									}elseif($category=='Livestock'){
										?>
											<a class="btn btn-default" href="#">CVO</a>
											<a class="btn btn-default" href="LAComplete">Loss Adjuster</a>
											<a class="btn btn-default" href="InvComplete">Investigator</a>
											<a class="btn btn-default" href="PaComplete">Paravet</a>
										<?php
									}
									?>
								</div>
								
							<form action="DocComplete" method="post" enctype="multipart/form-data"> 
                                    <div class="row">
										<div class="form-group col-lg-12">
                                            <label>Describe fully the cause and circumstances of the injury as stated to you <span class="required">*</span></label>
                                            <textarea required id="" class="form-control" value="<?php echo @$_POST['Couse_circumstances']; ?>" name="Couse_circumstances" placeholder="Describe fully the cause and circumstances of the injury as stated to you"></textarea>
                                        </div>
										<div class="form-group col-lg-12">
                                            <label>Are the appearances of the injuries consistent therewith and do you believe they were caused as stated  <span class="required">*</span></label>
                                            <textarea required id="" class="form-control" value="<?php echo @$_POST['Info_Consistent']; ?>" name="Info_Consistent" placeholder="Are the appearances of the injuries consistent therewith and do you believe they were caused as stated"></textarea>
                                        </div>
										<div class="form-group col-lg-12">
                                            <label>Nature of injuries please give details <span class="required">*</span></label>
                                            <textarea required id="" class="form-control" value="<?php echo @$_POST['comments']; ?>" name="comments" placeholder="Brief comments and findings"></textarea>
                                        </div>						
										<div class="form-group col-lg-12">
                                            <label>Is the patient on your advice? a) Confined to bed b)	Confined to house c) Able to go out doors (State the dates) <span class="required">*</span></label>
                                            <textarea required class="form-control" name="Recomendations" value="<?php echo @$_POST['Recomendations']; ?>" placeholder="Is the patient on your advice? 
a) Confined to bed  b) Confined to house c) Able to go out doors, State dates from and to"></textarea>
                                        </div>										
										<div class="form-group col-lg-6">
                                            <label>Date of Commencement of Total Disability  <span class="required">*</span></label>
                                            <input type='date' required class="form-control" name="date_of_commencement" value="<?php echo @$_POST['date_of_commencement']; ?>">
                                        </div>										
										<div class="form-group col-lg-6">
                                            <label>Probable duration from the date of injury in terms of Days <span class="required">*</span></label>
                                            <input type='number' required class="form-control" name="Duration" value="<?php echo @$_POST['Duration']; ?>">
                                        </div>	
										<div class="form-group col-lg-6">
                                            <label>On what date did the patient consult you in relation to this accident <span class="required">*</span></label>
                                            <input type='date' required class="form-control" name="date_reported" value="<?php echo @$_POST['date_reported']; ?>">
                                        </div>
										<div class="form-group col-lg-6">
                                            <label>Incapacity( Assessed Permanent incapacity - % of Permanent Total Disablement) <span class="required">*</span></label>
                                            <input type='number' required class="form-control" name="Incapacity" value="<?php echo @$_POST['Incapacity']; ?>" placeholder="Incapacity">
                                        </div>
										
											<div class="form-group col-lg-6">
												<label>Prescribed Medical Report <span class="required">*</span></label>
												<input type="file" name="prescribed_medical_report[]" required id="prescribed_medical_report" accept="audio/*,video/*,image/*,pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
											</div>
											<div class="form-group col-lg-6">
												<label>Medical Expenses <span class="required">*</span></label>
												<input type="file" name="medical_expenses[]" required id="medical_expenses" accept="audio/*,video/*,image/*,pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
											</div>
											<div class="form-group col-lg-6">
												<label>Medical Discharge Summary <span class="required">*</span></label>
												<input type="file" name="medical_discharge[]" required id="medical_discharge" accept="audio/*,video/*,image/*,pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
											</div>
											<div class="form-group col-lg-6">
												<label>Doctor's Progress report <span class="required">*</span></label>
												<input type="file" name="Doctor_progress[]" required id="Doctor_progress" accept="audio/*,video/*,image/*,pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
											</div>										
											<div class="form-group col-lg-6">
												<label>Doctors Review</label>
												<input type="file" name="file[]" id="file" accept="audio/*,video/*,image/*,pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
											</div>
                                    </div>
                                </div>
								<div class="text-right m-t-xs">
									<button type="submit" class="btn btn-success">Next</button>
									<input type="hidden" name="submitted" value="True">
									<input type="hidden" name="claimant" value="<?php echo $ClaimantBase;?>">
								</div>
							</form>	
						</div>							
                    </div>			
                </div>
				<?php
				}
				
				?>
            </div>
        </div>
    </div>
    </div>

    <!-- Right sidebar -->
   

    <!-- Footer-->
   <footer class="footer">
        <span class="pull-right">
            Minet Insurance Brokers Ltd
        </span>
        Copyright <?php echo date('Y')?>
    </footer>

</div>
<script>
function myFunction() {
  var x = document.getElementById("mySelect").value;
  if(x=='Other'){
	$('#conceal-note').show();
  }else{
	 $('#conceal-note').hide();
  }
 
}

function myFunction_causes() {
  var x = document.getElementById("mySelect_causes").value;
  if(x=='Other'){
	$('#conceal-note_cause').show();
  }else{
	 $('#conceal-note_cause').hide();
  }
 
}

function myFunction_Location() {
  var x = document.getElementById("mySelect_Location").value;
  if(x=='Other'){
	$('#conceal-note_sel').show();
  }else{
	 $('#conceal-note_sel').hide();
  }
 
}
</script>
<!-- Vendor scripts -->
<script src="vendor/jquery/dist/jquery.min.js"></script>
<script src="vendor/jquery-ui/jquery-ui.min.js"></script>
<script src="vendor/slimScroll/jquery.slimscroll.min.js"></script>
<script src="vendor/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="vendor/metisMenu/dist/metisMenu.min.js"></script>
<script src="vendor/iCheck/icheck.min.js"></script>
<script src="vendor/sparkline/index.js"></script>
<!-- DataTables -->
<script src="vendor/datatables/media/js/jquery.dataTables.min.js"></script>
<script src="vendor/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<!-- DataTables buttons scripts -->
<script src="vendor/pdfmake/build/pdfmake.min.js"></script>
<script src="vendor/pdfmake/build/vfs_fonts.js"></script>
<script src="vendor/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="vendor/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="vendor/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="vendor/datatables.net-buttons-bs/js/buttons.bootstrap.min.js"></script>
<!-- App scripts -->
<script src="scripts/homer.js"></script>
<script src="vendor/chartjs/Chart.min.js"></script>


<script>

    $(function () {

        // Initialize Example 1
        $('#example1').dataTable( {
            
            dom: "<'row'<'col-sm-4'l><'col-sm-4 text-center'B><'col-sm-4'f>>tp",
            "lengthMenu": [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
            buttons: [
                {extend: 'copy',className: 'btn-sm'},
                { extend: 'csv', title: 'Cases Reported', className: 'btn-sm' },
                {extend: 'print',className: 'btn-sm'}
            ]
        });

        // Initialize Example 2
        $('#example2').dataTable();

    });


</script>
<script>
$(function () {


        /**
         * Options for Line chart
         */
        var lineData = {
            labels: <?php echo json_encode($productnames); ?>,
            datasets: [
               
                {
                    label: "Example dataset",
                    fillColor: "rgba(98,203,49,0.5)",
                    strokeColor: "rgba(98,203,49,0.7)",
                    pointColor: "rgba(98,203,49,1)",
                    pointStrokeColor: "#fff",
                    pointHighlightFill: "#fff",
                    pointHighlightStroke: "rgba(26,179,148,1)",
                    data: <?php echo json_encode($saless); ?>
                }
            ]
        };

        var lineOptions = {
            scaleShowGridLines : true,
            scaleGridLineColor : "rgba(0,0,0,.05)",
            scaleGridLineWidth : 1,
            bezierCurve : true,
            bezierCurveTension : 0.4,
            pointDot : true,
            pointDotRadius : 4,
            pointDotStrokeWidth : 1,
            pointHitDetectionRadius : 20,
            datasetStroke : true,
            datasetStrokeWidth : 1,
            datasetFill : true,
            responsive: true
        };


        var ctx = document.getElementById("lineOptions").getContext("2d");
        var myNewChart = new Chart(ctx).Line(lineData, lineOptions);

        /**
         * Options for Sharp Line chart
         */
        var sharpLineData = {
            labels: ["January", "February", "March", "April", "May", "June", "July"],
            datasets: [
                {
                    label: "Example dataset",
                    fillColor: "rgba(98,203,49,0.5)",
                    strokeColor: "rgba(98,203,49,0.7)",
                    pointColor: "rgba(98,203,49,1)",
                    pointStrokeColor: "#fff",
                    pointHighlightFill: "#fff",
                    pointHighlightStroke: "rgba(98,203,49,1)",
                    data: [33, 48, 40, 19, 54, 27, 54]
                }
            ]
        };

        var sharpLineOptions = {
            scaleShowGridLines : true,
            scaleGridLineColor : "rgba(0,0,0,.05)",
            scaleGridLineWidth : 1,
            bezierCurve : false,
            pointDot : true,
            pointDotRadius : 4,
            pointDotStrokeWidth : 1,
            pointHitDetectionRadius : 20,
            datasetStroke : true,
            datasetStrokeWidth : 1,
            datasetFill : true,
            responsive: true
        };

        var ctx = document.getElementById("sharpLineOptions").getContext("2d");
        var myNewChart = new Chart(ctx).Line(sharpLineData, sharpLineOptions);


        /**
         * Options for Bar chart
         */
        var barOptions = {
            scaleBeginAtZero : true,
            scaleShowGridLines : true,
            scaleGridLineColor : "rgba(0,0,0,.05)",
            scaleGridLineWidth : 1,
            barShowStroke : true,
            barStrokeWidth : 1,
            barValueSpacing : 5,
            barDatasetSpacing : 1,
            responsive:true
        };

        /**
         * Data for Bar chart
         */
        var barData = {
            labels: ["January", "February", "March", "April", "May", "June", "July"],
            datasets: [
                {
                    label: "My First dataset",
                    fillColor: "rgba(220,220,220,0.5)",
                    strokeColor: "rgba(220,220,220,0.8)",
                    highlightFill: "rgba(220,220,220,0.75)",
                    highlightStroke: "rgba(220,220,220,1)",
                    data: [65, 59, 80, 81, 56, 55, 40]
                },
                {
                    label: "My Second dataset",
                    fillColor: "rgba(98,203,49,0.5)",
                    strokeColor: "rgba(98,203,49,0.8)",
                    highlightFill: "rgba(98,203,49,0.75)",
                    highlightStroke: "rgba(98,203,49,1)",
                    data: [28, 48, 40, 19, 86, 27, 90]
                }
            ]
        };

        var ctx = document.getElementById("barOptions").getContext("2d");
        var myNewChart = new Chart(ctx).Bar(barData, barOptions);

        /**
         * Options for Bar chart
         */
        var singleBarOptions = {
            scaleBeginAtZero : true,
            scaleShowGridLines : true,
            scaleGridLineColor : "rgba(0,0,0,.05)",
            scaleGridLineWidth : 1,
            barShowStroke : true,
            barStrokeWidth : 1,
            barValueSpacing : 5,
            barDatasetSpacing : 1,
            responsive:true
        };

        /**
         * Data for Bar chart
         */
        var singleBarData = {
            labels: <?php echo json_encode($productnames); ?>,
            datasets: [
                {
                    label: "My Second dataset",
                    fillColor: "rgba(98,203,49,0.5)",
                    strokeColor: "rgba(98,203,49,0.8)",
                    highlightFill: "rgba(98,203,49,0.75)",
                    highlightStroke: "rgba(98,203,49,1)",
                    data: <?php echo json_encode($saless); ?>,
                }
            ]
        };

        var ctx = document.getElementById("singleBarOptions").getContext("2d");
        var myNewChart = new Chart(ctx).Bar(singleBarData, singleBarOptions);


        var polarData = [
            {
                value: 120,
                color:"#62cb31",
                highlight: "#57b32c",
                label: "Homer"
            },
            {
                value: 140,
                color: "#80dd55",
                highlight: "#57b32c",
                label: "Inspinia"
            },
            {
                value: 100,
                color: "#a3e186",
                highlight: "#57b32c",
                label: "Luna"
            }
        ];

        var polarOptions = {
            scaleShowLabelBackdrop: true,
            scaleBackdropColor: "rgba(255,255,255,0.75)",
            scaleBeginAtZero: true,
            scaleBackdropPaddingY: 1,
            scaleBackdropPaddingX: 1,
            scaleShowLine: true,
            segmentShowStroke: true,
            segmentStrokeColor: "#fff",
            segmentStrokeWidth: 2,
            animationSteps: 100,
            animationEasing: "easeOutBounce",
            animateRotate: true,
            animateScale: false,
            responsive: true,

        };

        var ctx = document.getElementById("polarOptions").getContext("2d");
        var myNewChart = new Chart(ctx).PolarArea(polarData, polarOptions);


        var doughnutData = [
            {
                value: 20,
                color:"#62cb31",
                highlight: "#57b32c",
                label: "App"
            },
            {
                value: 120,
                color: "#91dc6e",
                highlight: "#57b32c",
                label: "Software"
            },
            {
                value: 100,
                color: "#a3e186",
                highlight: "#57b32c",
                label: "Laptop"
            }
        ];

        var doughnutOptions = {
            segmentShowStroke: true,
            segmentStrokeColor: "#fff",
            segmentStrokeWidth: 2,
            percentageInnerCutout: 45, // This is 0 for Pie charts
            animationSteps: 100,
            animationEasing: "easeOutBounce",
            animateRotate: true,
            animateScale: false,
            responsive: true,
        };


        var ctx = document.getElementById("doughnutChart").getContext("2d");
        var myNewChart = new Chart(ctx).Doughnut(doughnutData, doughnutOptions);

        var radarData = {
            labels: ["Eating", "Drinking", "Sleeping", "Designing", "Coding", "Cycling", "Running"],
            datasets: [
                {
                    label: "My First dataset",
                    fillColor: "rgba(98,203,49,0.2)",
                    strokeColor: "rgba(98,203,49,1)",
                    pointColor: "rgba(98,203,49,1)",
                    pointStrokeColor: "#fff",
                    pointHighlightFill: "#fff",
                    pointHighlightStroke: "#62cb31",
                    data: [65, 59, 66, 45, 56, 55, 40]
                },
                {
                    label: "My Second dataset",
                    fillColor: "rgba(98,203,49,0.4)",
                    strokeColor: "rgba(98,203,49,1)",
                    pointColor: "rgba(98,203,49,1)",
                    pointStrokeColor: "#fff",
                    pointHighlightFill: "#fff",
                    pointHighlightStroke: "#62cb31",
                    data: [28, 12, 40, 19, 63, 27, 87]
                }
            ]
        };

        var radarOptions = {
            scaleShowLine : true,
            angleShowLineOut : true,
            scaleShowLabels : false,
            scaleBeginAtZero : true,
            angleLineColor : "rgba(0,0,0,.1)",
            angleLineWidth : 1,
            pointLabelFontFamily : "'Arial'",
            pointLabelFontStyle : "normal",
            pointLabelFontSize : 10,
            pointLabelFontColor : "#666",
            pointDot : true,
            pointDotRadius : 2,
            pointDotStrokeWidth : 1,
            pointHitDetectionRadius : 20,
            datasetStroke : true,
            datasetStrokeWidth : 1,
            datasetFill : true,
        };

        var ctx = document.getElementById("radarChart").getContext("2d");
        var myNewChart = new Chart(ctx).Radar(radarData, radarOptions);
    });

</script>

</body>
</html>