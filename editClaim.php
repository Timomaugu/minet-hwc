<?php
include_once("config/general.php");
?>
<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Page title -->
    <title>::: Edit Claim | HWC Incidence Reporting :::</title>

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
                    <h4>Claim edit</h4>
                </div>
				<?php
				$Claimants=mysqli_real_escape_string($dbc,base64_decode($_REQUEST['Case'])); 
				$type_s=mysqli_real_escape_string($dbc,base64_decode($_REQUEST['type'])); 
				$ClaimantBases=mysqli_real_escape_string($dbc,$_REQUEST['Case']); 
				
				if(empty($Claimants)){
					$Claimant=$_SESSION['Claimants'];
					$type=$_SESSION['type_s'];
					$ClaimantBase=$_SESSION['ClaimantBase'];
				}else{
					$Claimant=$Claimants;
					$ClaimantBase=$ClaimantBases;
					$type=$type_s;
					
					$_SESSION['type_s']=$type_s;
					$_SESSION['Claimants']=$Claimants;
					$_SESSION['ClaimantBase']=$ClaimantBases;
				}
				
				$selectCla="SELECT cellphone, category FROM claims WHERE idclaims='$Claimant' AND status IN('Funds Release to Bank Account provide','Closed','Approved By Finance','Approved By PS','Approved By AIE','Approved By CFO')";
				$querysCla=@mysqli_query($dbc,$selectCla);
				$num_count_data=mysqli_num_rows($querysCla);
				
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
				
				/*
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
				*/	
				if($num_count_data > 0){
					?>
						<div class="alert alert-danger alert-dismissible">
							<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
							<h4><i class="icon fa fa-alert"></i> Alert !</h4> Claim is past editing stage									
						</div>
					<?php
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
									<a class="btn btn-danger" href='Claim_Details?case=<?php echo base64_encode($ClaimantBases);?>'>Claim details</a>
                                </div>
                                <div class="col-lg-8">
								<?php
								require("Phpmailer/class.PHPMailer.php");
								@session_start();	
								$ipAddress = $_SERVER['REMOTE_ADDR'];

								date_default_timezone_set("Africa/Nairobi");
								$time_out=date('Y/m/d h:i:sa');
								$TimeAffected=date('Y/m/d H:i:s');
								$Date=date('Y/m/d');
							
								include_once("ds/db_connect.php");	
								
								if(isset($_POST['submitted'])){	
									//amount,Incapacity,Recomendations,comments
									
									$comments=mysqli_real_escape_string($dbc,$_POST['comments']);
									$Recomendations=mysqli_real_escape_string($dbc,$_POST['Recomendations']);
									$amount=@mysqli_real_escape_string($dbc,$_POST['amount']);
									$claimant=mysqli_real_escape_string($dbc,base64_decode($_POST['claimant']));
									$Incapacity=@mysqli_real_escape_string($dbc,$_POST['Incapacity']);
									$types=@mysqli_real_escape_string($dbc,$_POST['types']);
									
									$date_reported=mysqli_real_escape_string($dbc,$_POST['date_reported']);
									$Duration=mysqli_real_escape_string($dbc,$_POST['Duration']);
									$date_of_commencement=mysqli_real_escape_string($dbc,$_POST['date_of_commencement']);
									$Info_Consistent=mysqli_real_escape_string($dbc,$_POST['Info_Consistent']);
									$Couse_circumstances=mysqli_real_escape_string($dbc,$_POST['Couse_circumstances']);
									
									$file=mysqli_real_escape_string($dbc,stripslashes($_POST['file']));
									$file1Size=@mysqli_real_escape_string($dbc,stripslashes($_FILES['file']['size']));									
									$allowed = array("mp4","mp3","jpg", "jpeg", "png","pdf","doc","docx","mp4","mpeg-4","mov","JPG","JPEG", "PNG","PDF","DOC","DOCX","MP4","MPEG-4","MOV","");
									$file1Name=@pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
									$maxsize = 10097152; //2 MB maximum allowed.
									
									$total = count($_FILES['file']['name']);
									
									$uploads_dir = './Witness_Uploads/';
									$file1Names=@str_replace("'","",$_FILES['file']['name']);
									@$randomNumber1=rand(10, 2000).'.'.$file1Names;
									$Filenames1=$randomNumber1.''.$file1Names;
									$target_file1 = $uploads_dir . $randomNumber1;
										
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
									}elseif(($types=='Investigator' OR $types=='Crop Assessor' OR $types=='Loss Adjuster' OR $types=='Paravet') AND $amount==''){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> Amount is required  
											</div>
										<?php										
									}elseif($types=='Doctor' AND $Incapacity==''){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> Incapacity( Assessed Permanent incapacity - % of Permanent Total Disablement) 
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
											$selectSP="SELECT date_reported,Duration,date_of_commencement,Info_Consistent,Couse_circumstances,idservice_providers, Claim_ID,comments,recommendations,Incapacity,amount FROM service_providers WHERE Claim_ID='$claimant' AND type='$types'";
											$querys_SP=@mysqli_query($dbc,$selectSP);
											$Nums_SP=@mysqli_num_rows($querys_SP);
											
											if($Nums_SP>0){
																							
												$comments=mysqli_real_escape_string($dbc,$_POST['comments']);
												$Recomendations=mysqli_real_escape_string($dbc,$_POST['Recomendations']);
												$claimant=mysqli_real_escape_string($dbc,base64_decode($_POST['claimant']));
												$Incapacity=mysqli_real_escape_string($dbc,$_POST['Incapacity']);
												
												$date_reported=mysqli_real_escape_string($dbc,$_POST['date_reported']);
												$Duration=mysqli_real_escape_string($dbc,$_POST['Duration']);
												$date_of_commencement=mysqli_real_escape_string($dbc,$_POST['date_of_commencement']);
												$Info_Consistent=mysqli_real_escape_string($dbc,$_POST['Info_Consistent']);
												$Couse_circumstances=mysqli_real_escape_string($dbc,$_POST['Couse_circumstances']);
												
												if($types=='Doctor'){
													$sql_Incidence_Edits="INSERT INTO service_providers_edits (date_reported,Duration,date_of_commencement,Info_Consistent,Couse_circumstances,Claim_ID, amount, Incapacity, comments, recommendations, added_by, date_added, type, actualType, status)
													VALUES('$date_reported','$Duration','$date_of_commencement','$Info_Consistent','$Couse_circumstances','$claimant','$amount','$Incapacity','$comments','$Recomendations','$user_naa','$TimeAffected','$acc','$types','0')";
												}else{
													$sql_Incidence_Edits="INSERT INTO service_providers_edits (Claim_ID, amount, Incapacity, comments, recommendations, added_by, date_added, type, actualType, status)
													VALUES('$claimant','$amount','$Incapacity','$comments','$Recomendations','$user_naa','$TimeAffected','$acc','$types','0')";
												}												
												$result_Incidence_Edits = mysqli_query($dbc ,$sql_Incidence_Edits);
												
												if($result_Incidence_Edits){
													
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
																	mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d, Additional) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','$types','Claim Edit')");
																		if(mysqli_insert_id($dbc)){
																			$Kv++;
																			$Kv_items[] = mysqli_insert_id($dbc);
  
																		}else{
																			echo "Error";
																		}																	
																}else{
																	
																}
															}
															$sql="INSERT INTO audit (action,date_time, user)
																VALUES('Editing $types report - Claim ID : $claimant','$TimeAffected','$user_naa')";
															$result = mysqli_query($dbc ,$sql);
															
															?>
																<div class="alert alert-success">
																	<strong>Alert!</strong> Request Sent for approvals 
																</div>
															<?php
												}else{
												?>
													<div class="alert alert-danger">
														<strong>Alert!</strong> There was an error with your request <?php echo mysqli_error($dbc);?>
													</div>
												<?php
												}
											}else{
													?>
														<div class="alert alert-danger">
															<strong>Alert!</strong> Record does not exist  
														</div>
													<?php
												}
											}
										}
									}
								
								$selectData="SELECT * FROM service_providers WHERE Claim_ID='$Claimant' AND type='$type'";
								$querys_Data=@mysqli_query($dbc,$selectData);
								$rwrst=@mysqli_fetch_array($querys_Data,MYSQLI_ASSOC);
								?>
								<div class="text-center m-b-md" id="wizardControl">
									<?php																		
									if($acc=='CVO'){
										if($category=='Death'){
												?>
													<a class="btn <?php if($type=='CVO'){echo 'btn-primary' ;}else{echo 'btn-default';}?>" href="editClaim?Case=<?php echo  base64_encode($Claimant);?>&type=<?php echo base64_encode('CVO');?>">CVO</a>
													<a class="btn <?php if($type=='Investigator'){echo 'btn-primary' ;}else{echo 'btn-default';}?>" href="editClaim?Case=<?php echo base64_encode($Claimant);?>&type=<?php echo base64_encode('Investigator');?>">Investigator</a>
													<a class="btn <?php if($type=='Doctor'){echo 'btn-primary' ;}else{echo 'btn-default';}?>" href="editClaim?Case=<?php echo  base64_encode($Claimant);?>&type=<?php echo base64_encode('Doctor');?>">Doctor</a>
													<a class="btn <?php if($type=='Police'){echo 'btn-primary' ;}else{echo 'btn-default';}?>" href="editClaim?Case=<?php echo  base64_encode($Claimant);?>&type=<?php echo base64_encode('Police');?>">Police</a>
												<?php
											}elseif($category=='Injury'){
												?>
													<a class="btn <?php if($type=='CVO'){echo 'btn-primary' ;}else{echo 'btn-default';}?>" href="editClaim?Case=<?php echo  base64_encode($Claimant);?>&type=<?php echo base64_encode('CVO');?>">CVO</a>
													<a class="btn <?php if($type=='Investigator'){echo 'btn-primary' ;}else{echo 'btn-default';}?>" href="editClaim?Case=<?php echo  base64_encode($Claimant);?>&type=<?php echo base64_encode('Investigator');?>">Investigator</a>
													<a class="btn <?php if($type=='Doctor'){echo 'btn-primary' ;}else{echo 'btn-default';}?>" href="editClaim?Case=<?php echo  base64_encode($Claimant);?>&type=<?php echo base64_encode('Doctor');?>">Doctor</a>
												<?php
											}elseif($category=='Property Damage'){
												?>
													<a class="btn <?php if($type=='CVO'){echo 'btn-primary' ;}else{echo 'btn-default';}?>" href="editClaim?Case=<?php echo  base64_encode($Claimant);?>&type=<?php echo base64_encode('CVO');?>">CVO</a>
													<a class="btn <?php if($type=='Loss Adjuster'){echo 'btn-primary' ;}else{echo 'btn-default';}?>" href="editClaim?Case=<?php echo  base64_encode($Claimant);?>&type=<?php echo base64_encode('Loss Adjuster');?>">Loss Adjuster</a>
													<a class="btn <?php if($type=='Investigator'){echo 'btn-primary' ;}else{echo 'btn-default';}?>" href="editClaim?Case=<?php echo  base64_encode($Claimant);?>&type=<?php echo base64_encode('Investigator');?>">Investigator</a>
												<?php
											}elseif($category=='Crop Damage'){
												?>
													<a class="btn <?php if($type=='CVO'){echo 'btn-primary' ;}else{echo 'btn-default';}?>" href="editClaim?Case=<?php echo  base64_encode($Claimant);?>&type=<?php echo base64_encode('CVO');?>">CVO</a>
													<a class="btn <?php if($type=='Crop Assessor'){echo 'btn-primary' ;}else{echo 'btn-default';}?>" href="editClaim?Case=<?php echo  base64_encode($Claimant);?>&type=<?php echo base64_encode('Crop Assessor');?>">Crop Assessor</a>
													<a class="btn <?php if($type=='Loss Adjuster'){echo 'btn-primary' ;}else{echo 'btn-default';}?>" href="editClaim?Case=<?php echo  base64_encode($Claimant);?>&type=<?php echo base64_encode('Loss Adjuster');?>">Loss Adjuster</a>
													<a class="btn <?php if($type=='Investigator'){echo 'btn-primary' ;}else{echo 'btn-default';}?>" href="editClaim?Case=<?php echo  base64_encode($Claimant);?>&type=<?php echo base64_encode('Investigator');?>">Investigator</a>
												<?php
											}elseif($category=='Livestock'){
												?>
													<a class="btn <?php if($type=='CVO'){echo 'btn-primary' ;}else{echo 'btn-default';}?>" href="editClaim?Case=<?php echo  base64_encode($Claimant);?>&type=<?php echo base64_encode('CVO');?>">CVO</a>
													<a class="btn <?php if($type=='Loss Adjuster'){echo 'btn-primary' ;}else{echo 'btn-default';}?>" href="editClaim?Case=<?php echo  base64_encode($Claimant);?>&type=<?php echo base64_encode('Loss Adjuster');?>">Loss Adjuster</a>
													<a class="btn <?php if($type=='Investigator'){echo 'btn-primary' ;}else{echo 'btn-default';}?>" href="editClaim?Case=<?php echo  base64_encode($Claimant);?>&type=<?php echo base64_encode('Investigator');?>">Investigator</a>
													<a class="btn <?php if($type=='Paravet'){echo 'btn-primary' ;}else{echo 'btn-default';}?>" href="editClaim?Case=<?php echo  base64_encode($Claimant);?>&type=<?php echo base64_encode('Paravet');?>">Paravet</a>
												<?php
											}										
									}
									
									
									?>
								</div>							
							<form action="editClaim" method="post" enctype="multipart/form-data"> 
                                    <div class="row">
										<?php
											if($type=='Doctor'){
												?>
												<div class="form-group col-lg-12">
													<label>Describe fully the cause and circumstances of the injury as stated to you <span class="required">*</span></label>
													<textarea required id="" class="form-control" value="<?php echo @$rwrst['Couse_circumstances']; ?>" name="Couse_circumstances" placeholder="Describe fully the cause and circumstances of the injury as stated to you"></textarea>
												</div>
												<div class="form-group col-lg-12">
													<label>Are the appearances of the injuries consistent therewith and do you believe they were caused as stated  <span class="required">*</span></label>
													<textarea required id="" class="form-control" value="<?php echo @$rwrst['Info_Consistent']; ?>" name="Info_Consistent" placeholder="Are the appearances of the injuries consistent therewith and do you believe they were caused as stated"></textarea>
												</div>
												<div class="form-group col-lg-12">
													<label>Nature of injuries please give details <span class="required">*</span></label>
													<textarea required id="" class="form-control" value="<?php echo @$rwrst['comments']; ?>" name="comments" placeholder="Brief comments and findings"></textarea>
												</div>						
												<div class="form-group col-lg-12">
													<label>Is the patient on your advice? a) Confined to bed b)	Confined to house c) Able to go out doors (State the dates) <span class="required">*</span></label>
													<textarea required class="form-control" name="Recomendations" value="<?php echo @$$rwrst['recommendations']; ?>" placeholder="Is the patient on your advice? 
		a) Confined to bed  b) Confined to house c) Able to go out doors, State dates from and to"></textarea>
												</div>										
												<div class="form-group col-lg-6">
													<label>Date of Commencement of Total Disability  <span class="required">*</span></label>
													<input type='date' required class="form-control" name="date_of_commencement" value="<?php echo @$rwrst['date_of_commencement']; ?>">
												</div>										
												<div class="form-group col-lg-6">
													<label>Probable duration from the date of injury in terms of Days <span class="required">*</span></label>
													<input type='number' required class="form-control" name="Duration" value="<?php echo @$rwrst['Duration']; ?>">
												</div>	
												<div class="form-group col-lg-6">
													<label>On what date did the patient consult you in relation to this accident <span class="required">*</span></label>
													<input type='date' required class="form-control" name="date_reported" value="<?php echo @$rwrst['date_reported']; ?>">
												</div>
												<div class="form-group col-lg-6">
													<label>Incapacity( Assessed Permanent incapacity - % of Permanent Total Disablement) <span class="required">*</span></label>
													<input type='number' required class="form-control" name="Incapacity" value="<?php echo @$rwrst['Incapacity']; ?>" placeholder="Incapacity">
												</div>
												<?php
											}else{
										?>
										<div class="form-group col-lg-12">
                                            <label>Brief comments and findings<span class="required">*</span></label>
                                            <textarea required id="" class="form-control" name="comments" placeholder="Brief comments and findings"><?php echo @$rwrst['comments']; ?></textarea>
                                        </div>
										<div class="form-group col-lg-12">
                                            <label>Recommendations <span class="required">*</span></label>
                                            <textarea required class="form-control" name="Recomendations"placeholder="Recommendations"><?php echo @$rwrst['recommendations']; ?></textarea>
                                        </div>
										<?php
											}if($type=='Investigator' OR $type=='Crop Assessor' OR $type=='Loss Adjuster' OR $type=='Paravet'){
										?>
										<div class="form-group col-lg-12">
                                            <label>Amount <span class="required">*</span></label>
                                            <input type='number' class="form-control" name="amount" value="<?php echo @$rwrst['amount']; ?>" placeholder="Amount">
                                        </div>
										<?php										
											}
										?>
										<div class="form-group col-lg-12">
											<label>Select files to upload</label>
											<input type="file" name="file[]" id="file" accept="audio/*,video/*,image/*,pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
										</div>
                                    </div>
                                </div>
								<div class="text-right m-t-xs">
									<button type="submit" class="btn btn-success">Update</button>
									<input type="hidden" name="submitted" value="True">
									<input type="hidden" name="claimant" value="<?php echo $ClaimantBase;?>">
									<input type="hidden" name="types" value="<?php echo $type;?>">
								</div>
							</form>	
						</div>							
                    </div>	
							<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
								<thead>
								<tr>
									<th>Brief comments and findings</th>
									<th>Recommendations</th>
									<th>Incapacity (%)</th>
									<th>Amount</th>
									<th>Date Added</th>
								</tr>
								</thead>
									<?php
										$selectIncidents="SELECT * FROM service_providers WHERE Claim_ID='$Claimant' AND type like '%$type%'";
										$querysIncidents=@mysqli_query($dbc,$selectIncidents);
										
										while($rw=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC)){								
									?>
								<tr>
									<th><?php echo $rw['comments'];?></th>
									<th><?php echo $rw['recommendations'];?></th>  
									<th><?php echo $rw['Incapacity'];?></th>
									<th><?php echo number_format($rw['amount'],2);?></th>
									<th><?php echo $rw['date_added'];?></th>
								</tr>
									<?php
									}
									?>								  
							</table>
					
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


</body>
</html>