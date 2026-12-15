<?php
include_once("config/kws.php");
?>
<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Page title -->
    <title>::: KWS | HWC Incidence Reporting :::</title>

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

.hr-text {
  border: 0;
  line-height: 1em;
  position: relative;
  text-align: center;
  height: 1.5em;
  font-size: 14px;
  margin: 30px 15px;
}

.hr-text::before {
    content: "";
    background: linear-gradient(to right, transparent, black, transparent);
    position: absolute;
    left: 0;
    top: 50%;
    width: 100%;
    height: 1px;
}

.hr-text::after {
    content: attr(data-content);
    position: relative;
    padding: 0 7px;
    line-height: 1.5em;
    color: white;
    background-color: black;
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

<?php
 
require('header.php');
require('leftmenu.php');

$Claimants=@mysqli_real_escape_string($dbc,base64_decode($_REQUEST['Case'])); 
$Case_type=@mysqli_real_escape_string($dbc,base64_decode($_REQUEST['c'])); 
$msg=@mysqli_real_escape_string($dbc,base64_decode($_REQUEST['msg'])); 
$ClaimantBases=@mysqli_real_escape_string($dbc,$_REQUEST['Case']); 

if(empty($Claimants)){
	$Claimant=$_SESSION['Claimants_ids'];
	$claimant_Case_type=$_SESSION['claim_case_type'];
}else{
	$Claimant=$Claimants;
	$claimant_Case_type=$Case_type;
	
	$_SESSION['Claimants_ids']=$Claimants;
	$_SESSION['claim_case_type']=$Case_type;
}

if(strtolower($claimant_Case_type)=='livestock'){
	$claimant_Case_type='Livestock Predation';
	$names_to_show='Livestock Predation';
}elseif(strtolower($claimant_Case_type)=='death'){
	$claimant_Case_type='Human Death';
	$names_to_show='Deceased';
}elseif(strtolower($claimant_Case_type)=='injury'){
	$claimant_Case_type='Human Injury';
	$names_to_show='Injured';
}else{
	$claimant_Case_type=$claimant_Case_type;
	$names_to_show=$claimant_Case_type;
}




?>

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
                   <h4>KWS <?php echo $claimant_Case_type;?> Report update </h4>
				   <?php
				   if(!empty($msg)){
					   ?>					   
						<p><?php echo $msg;?></p>
						<?php
				   }
				   unset($msg);
				   ?>
                </div>
				<?php
			
				$selectCla="SELECT * FROM claims WHERE idclaims='$Claimant'";
				$querysCla=@mysqli_query($dbc,$selectCla);
				$rwCla=@mysqli_fetch_array($querysCla,MYSQLI_ASSOC);
				$idusers=@$rwCla['cellphone'];
				$category=@$rwCla['category'];
				
				$selectClaimant="SELECT idusers,sublocation,subcounty,county,phonenumber,id_no,occupation,names FROM users WHERE phonenumber='$idusers'";
				$querysClaimant=@mysqli_query($dbc,$selectClaimant);
				$numrowsClaimant=mysqli_num_rows($querysClaimant);
				$rwClaimant=@mysqli_fetch_array($querysClaimant,MYSQLI_ASSOC);
				$idusers_no=$rwClaimant['idusers'];
				
				$CheckSub="SELECT idclaims FROM claims WHERE idclaims='$Claimant' AND cvo IS NOT NULL";
				$queryssCaseSub=@mysqli_query($dbc,$CheckSub);
				$numsSub=mysqli_num_rows($queryssCaseSub);
				
				$CheckNextofkee="SELECT id_no FROM next_of_keen WHERE principal_member='$idusers_no'";
				$queryssKeen=@mysqli_query($dbc,$CheckNextofkee);
				$numsKeen=mysqli_num_rows($queryssKeen);
				
				$CheckClaimantKra="SELECT Claim_id FROM file_upload WHERE Claim_id='$idusers_no' AND case_d='Claimant KRA Pin'";
				$queryssKRa=@mysqli_query($dbc,$CheckClaimantKra);
				$numsKra=mysqli_num_rows($queryssKRa);
				
					
					/*
					if($numsSub > 0){
						header("LOCATION:CAComplete");
					}else{
					*/
				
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
											<td><?php echo $rwCla['Claimant'];?></td>
										</tr>
										<tr>
											<td>Phone Number</td>
											<td><?php echo $rwCla['cellphone'];?></td>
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
											<td><?php echo $rwCla['county'];?></td>
										</tr>
										<tr>
											<td>Sub-county</td>
											<td><?php echo $rwCla['subcounty'];?></td>
										</tr>
										<tr>
											<td>Exact Location</td>
											<td><?php echo $rwCla['ward'];?></td>
										</tr>
										<tr>
											<td>Policy type</td>
											<td><?php echo $category;?></td>
										</tr>								
										
									</table>
									<br>
									<br>
									<a class="btn btn-danger" href='Claim_Details?case=<?php echo base64_encode($rwCla['idclaims']);?>'>View Claim details</a>
									
									<br>
									<hr>
									
									
									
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
								
								/*
								if(isset($_POST['submitted_form'])){								
									$claimant=mysqli_real_escape_string($dbc,base64_decode($_POST['Case']));
									$claimant_type=mysqli_real_escape_string($dbc,base64_decode($_POST['c']));																		
																
									$allowed = array("jpg", "jpeg", "png","pdf","doc","docx","mp4","mpeg-4","mov","JPG","JPEG", "PNG","PDF","DOC","DOCX","MP4","MPEG-4","MOV","");
									//$file1Name=@pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
									$maxsize = 10097152; //2 MB maximum allowed.
																		
									$uploads_dir = './Witness_Uploads/';									
									$sub='Witnesses Uploads';
									$Kv=0;	
									
									$link="kws_rpt";
									
									if(!empty($_FILES['kws_prefilled_form']['name'])){													
										$file1Names=$_FILES['kws_prefilled_form']['name'];
																								
										@$randomNumber1=rand(10, 2000).'.'.$file1Names;
										$Filenames1=$randomNumber1.''.$file1Names;
										$target_file1 = $uploads_dir . $randomNumber1;		
										$filetype=@strtolower(pathinfo($_FILES['kws_prefilled_form']['name'], PATHINFO_EXTENSION));
											
										if(move_uploaded_file(str_replace("'","",$_FILES["kws_prefilled_form"]["tmp_name"]), $target_file1)){ 														
											chmod($target_file1, 0755);
											$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','KWS','KWS Prefilled Form')");
											if($qry){}else{}																																
										}else{}
										
										$ups_kws_Claims="UPDATE claims SET kws_verification ='1', status='KWS Verified' WHERE idclaims='$claimant'";
										$result_kws_rst = mysqli_query($dbc,$ups_kws_Claims);
										
										$sql="INSERT INTO audit (action,date_time, user, claim_id)
											VALUES('Updating KWS report (Claimant Details by uploading Form) - Claim ID : $claimant','$TimeAffected','$user_naa','$claimant')";
										$result = mysqli_query($dbc ,$sql);	
																									
										header("LOCATION:$link");											
									}																
								}
								*/
								
								if(isset($_POST['submitted'])){	
									//Identity_card,	land_ownership, constituency, village,ward,SubCounty,County, relationship_to,email,tel_phone,postal_code,address,
									//id_no,next_of_kin_data,age,gender,tel_claimant,claimant_postal_code,claimant_post_address,claimant_id_no,claimant_surname,
									//claimant_middle,claimant_f_name,ob_no,station_name	
																											
									$land_ownership=mysqli_real_escape_string($dbc,$_POST['land_ownership']);
									$constituency=mysqli_real_escape_string($dbc,$_POST['constituency']);									
									$village=mysqli_real_escape_string($dbc,$_POST['village']);
									$ward=mysqli_real_escape_string($dbc,$_POST['ward']);
									$SubCounty=mysqli_real_escape_string($dbc,$_POST['SubCounty']);
									$County=mysqli_real_escape_string($dbc,$_POST['County']);
									$relationship_to=mysqli_real_escape_string($dbc,$_POST['relationship_to']);
									$email=mysqli_real_escape_string($dbc,$_POST['email']);
									$tel_phone=mysqli_real_escape_string($dbc,$_POST['tel_phone']);
									$postal_code=mysqli_real_escape_string($dbc,$_POST['postal_code']);
									$address=mysqli_real_escape_string($dbc,$_POST['address']);
									$id_no=mysqli_real_escape_string($dbc,$_POST['id_no']);
									$next_of_kin_data=mysqli_real_escape_string($dbc,$_POST['next_of_kin_data']);
									$age=mysqli_real_escape_string($dbc,$_POST['age']);
									$gender=mysqli_real_escape_string($dbc,$_POST['gender']);
									$tel_claimant=mysqli_real_escape_string($dbc,$_POST['tel_claimant']);
									$claimant_postal_code=mysqli_real_escape_string($dbc,$_POST['claimant_postal_code']);
									$claimant_post_address=mysqli_real_escape_string($dbc,$_POST['claimant_post_address']);
									$claimant_id_no=mysqli_real_escape_string($dbc,$_POST['claimant_id_no']);
									$claimant_surname=mysqli_real_escape_string($dbc,$_POST['claimant_surname']);
									$claimant_middle=mysqli_real_escape_string($dbc,$_POST['claimant_middle']);
									$claimant_f_name=mysqli_real_escape_string($dbc,$_POST['claimant_f_name']);
									$ob_no=mysqli_real_escape_string($dbc,$_POST['ob_no']);
									$station_name=mysqli_real_escape_string($dbc,$_POST['station_name']);
																
									$claimant=mysqli_real_escape_string($dbc,base64_decode($_POST['Case']));
									$claimant_type=mysqli_real_escape_string($dbc,base64_decode($_POST['c']));																		
																
									$allowed = array("jpg", "jpeg", "png","pdf","doc","docx","mp4","mpeg-4","mov","JPG","JPEG", "PNG","PDF","DOC","DOCX","MP4","MPEG-4","MOV","");
									//$file1Name=@pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
									$maxsize = 10097152; //2 MB maximum allowed.
																		
									$uploads_dir = './Witness_Uploads/';									
									$sub='Witnesses Uploads';
									$Kv=0;		

									if(strtolower($claimant_type)=='crop damage'){
										$link="kws_crop?Case=".base64_encode($claimant)."&c=".base64_encode($claimant_type);
									}elseif(strtolower($claimant_type)=='livestock predation'){
										$link="kws_livestock?Case=".base64_encode($claimant)."&c=".base64_encode($claimant_type);
									}elseif(strtolower($claimant_type)=='property damage'){
										$link="kws_property?Case=".base64_encode($claimant)."&c=".base64_encode($claimant_type);
									}else{
										$link="";
									}									
									
									
									if(empty($ob_no)){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> OB Number is required   
											</div>
										<?php
									}elseif(empty($station_name)){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> Station Name is required   
											</div>
										<?php
									}else{
									
										/*elseif(empty($station_name)){
											?>
												<div class="alert alert-danger">
													<strong>Alert!</strong> Station is required   
												</div>
											<?php
										}elseif(empty($claimant_id_no)){
											?>
												<div class="alert alert-danger">
													<strong>Alert!</strong> Claimant ID is required   
												</div>
											<?php
										}else{
										*/
										$select_cl_type="SELECT category FROM claims WHERE idclaims='$claimant'";
										$querys_cl_type=@mysqli_query($dbc,$select_cl_type);
										$rwClai_rst=@mysqli_fetch_array($querys_cl_type,MYSQLI_ASSOC);
										$claim_category=$rwClai_rst['category'];
										
										$select_claims_ob="SELECT claim_id FROM kws_form_report WHERE ob_no='$ob_no' AND station_name='$station_name' AND claim_type='$claim_category'";
										$querys_claimsob_no=@mysqli_query($dbc,$select_claims_ob);
										$Nums_claimsob_no=@mysqli_num_rows($querys_claimsob_no);
										
										if($Nums_claimsob_no > 0){
											?>
												<div class="alert alert-danger">
													<strong>Alert!</strong> OB Number has already been used. Kindly check
												</div>
											<?php
										}else{
									
											$errors='';
											
											$select_claims="SELECT idclaims FROM claims WHERE idclaims='$claimant'";
											$querys_claims=@mysqli_query($dbc,$select_claims);
											$Nums_claims=@mysqli_num_rows($querys_claims);
											
											if($Nums_claims < 1){
												?>
													<div class="alert alert-danger">
														<strong>Alert!</strong> Claim Does not exist
													</div>
												<?php
											}else{										
												$selectSP="SELECT claim_id FROM kws_form_report WHERE claim_id='$claimant'";
												$querys_SP=@mysqli_query($dbc,$selectSP);
												$Nums_SP=@mysqli_num_rows($querys_SP);
												
												if($Nums_SP>0){
													?>
													<script>
														alert('You have already updated this record. Click OK to proceed to the next Level');														
													</script>
													<?php	
													header("location:$link");
												}else{
																									
													$sql_Incidence_Report="INSERT INTO kws_form_report (claim_type, claim_id,date_added,added_by,land_ownership, constituency, village,ward,SubCounty,County, relationship_to,email,tel_phone,postal_code,address,
														id_no,next_of_kin_data,age,gender,tel_claimant,claimant_postal_code,claimant_post_address,claimant_id_no,claimant_surname, claimant_middle,claimant_f_name,ob_no,station_name)
														VALUES('$claim_category','$claimant','$TimeAffected','$user_naa','$land_ownership','$constituency','$village','$ward','$SubCounty','$County','$relationship_to','$email','$tel_phone','$postal_code','$address',
														'$id_no','$next_of_kin_data','$age','$gender','$tel_claimant','$claimant_postal_code','$claimant_post_address','$claimant_id_no','$claimant_surname','$claimant_middle','$claimant_f_name','$ob_no','$station_name')";
													$result_Incidence_Report = mysqli_query($dbc ,$sql_Incidence_Report);												
																									
													if($result_Incidence_Report){	
														/*
														if(!empty($_FILES['Identity_card']['name'])){													
															$file1Names=$_FILES['Identity_card']['name'];
																													
															@$randomNumber1=rand(10, 2000).'.'.$file1Names;
															$Filenames1=$randomNumber1.''.$file1Names;
															$target_file1 = $uploads_dir . $randomNumber1;		
															$filetype=@strtolower(pathinfo($_FILES['Identity_card']['name'], PATHINFO_EXTENSION));
																
															if(move_uploaded_file(str_replace("'","",$_FILES["Identity_card"]["tmp_name"]), $target_file1)){ 														
																chmod($target_file1, 0755);
																$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','KWS','Claimant ID')");
																if($qry){}else{}																																
															}else{}
														}*/
														
														if(!empty($_FILES['Identity_card']['name'])){													
															$file1Names=$_FILES['Identity_card']['name'];
																													
															@$randomNumber1=rand(10, 2000).'.'.$file1Names;
															$Filenames1=$randomNumber1.''.$file1Names;
															$target_file1 = $uploads_dir . $randomNumber1;		
															$filetype=@strtolower(pathinfo($_FILES['Identity_card']['name'], PATHINFO_EXTENSION));
																
															if(move_uploaded_file(str_replace("'","",$_FILES["Identity_card"]["tmp_name"]), $target_file1)){ 														
																chmod($target_file1, 0755);
																$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','KWS','Next of Kin to Claimant ID')");
																if($qry){}else{}																																
															}else{}
														}
														
														if(!empty($_FILES['claimant_Identity_card']['name'])){													
															$file1Names=$_FILES['claimant_Identity_card']['name'];
																													
															@$randomNumber1=rand(10, 2000).'.'.$file1Names;
															$Filenames1=$randomNumber1.''.$file1Names;
															$target_file1 = $uploads_dir . $randomNumber1;		
															$filetype=@strtolower(pathinfo($_FILES['claimant_Identity_card']['name'], PATHINFO_EXTENSION));
																
															if(move_uploaded_file(str_replace("'","",$_FILES["claimant_Identity_card"]["tmp_name"]), $target_file1)){ 														
																chmod($target_file1, 0755);
																$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','KWS','Claimant ID')");
																if($qry){}else{}																																
															}else{}
														}
																																							
														$sql="INSERT INTO audit (action,date_time, user, claim_id)
															VALUES('Updating KWS report (Claimant Details) - Claim ID : $claimant','$TimeAffected','$user_naa','$claimant')";
														$result = mysqli_query($dbc ,$sql);	
																													
														header("LOCATION:$link");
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
								}
								
								$result="SELECT * from county order by county ASC";
								$queryscounty=mysqli_query($dbc,$result);
								?>
								<div class="text-center m-b-md" id="wizardControl">
									<a class="btn btn-danger" href="#"> KWS REPORTING FOR <?php echo strtoupper($claimant_Case_type);?> </a>									
								</div>
								
								<!--
								<form action="kws_comp" method="post" enctype="multipart/form-data"> 
									<div class="row">											
										<div class="form-group col-lg-12">
											<label>Upload KWS prefilled Form </label>
											<input type="file" name="kws_prefilled_form"  id="kws_prefilled_form" accept="image/*,.pdf" class="form-control" >
										</div>																				
									</div>
									
									<div class="text-left m-t-xs">
										<button type="submit" class="btn btn-success">Upload KWS Form</button>
										<input type="hidden" name="submitted_form" value="True">
										<input type="hidden" name="Case" value="<?php //echo base64_encode($Claimant);?>">
										<input type="hidden" name="c" value="<?php //echo base64_encode($claimant_Case_type);?>">
									</div>
								</form>									
								<hr class="hr-text gradient" data-content="OR">	
								-->
								
								<form action="kws_comp" method="post" enctype="multipart/form-data"> 
                                    <div class="row">
										<div class="form-group col-lg-6">
											<label>Station </label>
											<input type="text" name="station_name" id="station_name" required class="form-control">
										</div>
										
										<div class="form-group col-lg-6">
											<label>OB Number </label>
											<input type="text" name="ob_no" required id="ob_no" class="form-control">
										</div>
										<div class="form-group col-lg-12">
											<div class="text-left m-b-md" id="wizardControl">
												<a class="btn btn-success" href="#">CLAIMANT DETAILS <?php echo strtoupper($names_to_show);?></a>								
											</div>
										</div>
									
									
									<div class="form-group col-lg-4">
											<label>Name of the affected (First Name) </label>
											<input type="text" name="claimant_f_name" id="claimant_f_name" class="form-control">
										</div>
										<div class="form-group col-lg-4">
											<label>Name of the affected (Middle Name) </label>
											<input type="text" name="claimant_middle" id="claimant_middle" class="form-control">
										</div>
										<div class="form-group col-lg-4">
											<label>Name of the affected (Surname) </label>
											<input type="text" name="claimant_surname" id="claimant_surname" class="form-control">
										</div>
										
										<div class="form-group col-lg-4">
											<label>ID Number </label>
											<input type="number" name="claimant_id_no" id="claimant_id_no" class="form-control">
										</div>
										<div class="form-group col-lg-4">
											<label>Address</label>
											<input type="text" name="claimant_post_address" id="claimant_post_address" class="form-control">
										</div>
										<div class="form-group col-lg-4">
											<label>Postal Code </label>
											<input type="text" name="claimant_postal_code" id="claimant_postal_code" class="form-control">
										</div>										
										<div class="form-group col-lg-4">
											<label>Telephone Phone </label>
											<input type="number" name="tel_claimant" id="tel_claimant" class="form-control">
										</div>						
										<div class="form-group col-lg-4">
                                            <label>Sex </label>
											<select class="form-control" name="gender" id="gender">
												<option></option>
												<option>Male</option>
												<option>Female</option>
											</select>
										</div>										
										<div class="form-group col-lg-4">
											<label>Age </label>
											<input type="number" name="age"  id="age" class="form-control">
										</div>
									
										<div class="form-group col-lg-12">
											<label>Next of Kin </label>
											<input type="text" name="next_of_kin_data"  id="next_of_kin_data" class="form-control">
										</div>
										<div class="form-group col-lg-4">
											<label>ID Number </label>
											<input type="number" name="id_no"  id="id_no" class="form-control">
										</div>
										<div class="form-group col-lg-4">
											<label>Address </label>
											<input type="text" name="address" id="address" class="form-control">
										</div>
										<div class="form-group col-lg-4">
											<label>Postal Code </label>
											<input type="text" name="postal_code" id="postal_code" class="form-control">
										</div>
										<div class="form-group col-lg-4">
											<label>Telephone Number </label>
											<input type="number" name="tel_phone"  id="tel_phone" class="form-control">
										</div>
										<div class="form-group col-lg-4">
											<label>Email</label>
											<input type="email" name="email" id="email" class="form-control">
										</div>
										<div class="form-group col-lg-4">
											<label>Relationship to Affected</label>
											<input type="text" name="relationship_to"  id="relationship_to" class="form-control">
										</div>	
										
										<div class="form-group col-lg-4">
											<label>County </label>
											<select class="form-control" name="County"  id="County">
												<option></option>
												<?php												
												while($county=mysqli_fetch_array($queryscounty,MYSQLI_ASSOC)){
												?>
													<option><?php echo $county['county']?></option>
												<?php
												}
												?>
											</select>
										</div>								
										<div class="form-group col-lg-4">
                                            <label for="SubCounty">Sub County </label>
											   <select class="form-control select2" name='SubCounty'  id="SubCounty" >
													<option><?php echo @$_SESSION['SubCounty']; ?></option>
												</select>
                                        </div>									
										<div class="form-group col-lg-4">
											<label>Ward</label>
											<input type="text" name="ward"  id="ward" class="form-control">
										</div>
										<div class="form-group col-lg-4">
											<label>Village</label>
											<input type="text" name="village"  id="village" class="form-control">
										</div>	
										
										<div class="form-group col-lg-4">
											<label>Constituency</label>
											<input type="text" name="constituency"  id="constituency" class="form-control">
										</div>	
										
										<div class="form-group col-lg-4">
											<label>Ownership Status Of The Land</label>
											<input type="text" name="land_ownership"  id="land_ownership" class="form-control">
										</div>	

										<div class="form-group col-lg-12">
											<label>Claimant Attach copy of Identity Card/ / evidence of relation for minors</label>
											<input type="file" name="claimant_Identity_card"  id="claimant_Identity_card" accept="image/*,.pdf" class="form-control" >
										</div>
										
										<div class="form-group col-lg-12">
											<label>Next of Kin Attach copy of Identity Card/ / evidence of relation for minors</label>
											<input type="file" name="Identity_card"  id="Identity_card" accept="image/*,.pdf" class="form-control" >
										</div>										
                                    </div>
                                </div>
								
								<div class="text-right m-t-xs">
									<button type="submit" class="btn btn-success">Next</button>
									<input type="hidden" name="submitted" value="True">
									<input type="hidden" name="Case" value="<?php echo base64_encode($Claimant);?>">
									<input type="hidden" name="c" value="<?php echo base64_encode($claimant_Case_type);?>">
								</div>
							</form>	
						</div>							
                    </div>			
                </div>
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