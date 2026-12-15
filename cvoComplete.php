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
    <title>::: CVO | HWC Incidence Reporting :::</title>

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
                   <h4>CVO</h4> Incidence Reporting
                </div>
				<?php
				$Claimants=@mysqli_real_escape_string($dbc,base64_decode($_REQUEST['Case'])); 
				$ClaimantBases=@mysqli_real_escape_string($dbc,$_REQUEST['Case']); 
				
				if(empty($Claimants)){
					$Claimant=$_SESSION['Claimants'];
					$ClaimantBase=$_SESSION['ClaimantBase'];
				}else{
					$Claimant=$Claimants;
					$ClaimantBase=$ClaimantBases;
					
					$_SESSION['Claimants']=$Claimants;
					$_SESSION['ClaimantBase']=$ClaimantBases;
				}
				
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
				
					if($numsSub > 0 AND $category =='Livestock'){
						header("LOCATION:kws_incidence_cvo");
					}elseif($numsSub > 0 AND $category =='Property Damage'){
						header("LOCATION:kws_incidence_cvo");
					}elseif($numsSub > 0 AND $category =='Injury'){
						header("LOCATION:kws_incidence_cvo");
					}elseif($numsSub > 0 AND $category =='Crop Damage'){
						header("LOCATION:kws_incidence_cvo");
					}elseif($numsSub > 0 AND $category =='Death'){
						header("LOCATION:kws_incidence_cvo");
					}else{
					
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
										<tr>
											<td><a class="btn btn-success" href='UpdateClaimantDetails?case=<?php echo base64_encode($rwCla['idclaims']);?>'>Update Claimant Details</a></td>
											<td colspan='2'><?php if(!empty($rwClaimant['id_no']) AND $numsKra<1){ ?><a class="btn btn-warning" href='KraClaimant?case=<?php echo base64_encode($rwCla['idclaims']);?>'>Upload KRA PIN</a><?php } ?></td>
										</tr>
										<tr>
											<td colspan='2'><?php if($numsKeen<1){ ?><a class="btn btn-warning" href='UpdateNextofKin?case=<?php echo base64_encode($rwCla['idclaims']);?>'>Update Claimant Next of Kin Details</a><?php } ?></td>
										</tr>
									</table>
									<br>
									<br>
									<a class="btn btn-danger" href='Claim_Details?case=<?php echo base64_encode($rwCla['idclaims']);?>'>Additional Claim details</a>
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
									$approved_amount=mysqli_real_escape_string($dbc,$_POST['approved_amount']);
									$claimant=mysqli_real_escape_string($dbc,base64_decode($_POST['claimant']));
									$claim_status=mysqli_real_escape_string($dbc,$_POST['claim_status']);

									$account_no=mysqli_real_escape_string($dbc,$_POST['account_no']);
									$account_name=mysqli_real_escape_string($dbc,$_POST['account_name']);
									$bank_name=mysqli_real_escape_string($dbc,$_POST['bank_name']);
									$bank_branch=mysqli_real_escape_string($dbc,$_POST['bank_branch']);
									$swift_ccode=mysqli_real_escape_string($dbc,$_POST['swift_ccode']);
									
									$select_Claim_ver="SELECT * FROM kws_form_report WHERE claim_id='$claimant'";
									$querys_Claim_ver=@mysqli_query($dbc,$select_Claim_ver);
									$count_nums_ver=mysqli_num_rows($querys_Claim_ver);
									
									if($count_nums_ver > 0){											
										$claim_status='KWS Verified';
									}
																		
									//$file=mysqli_real_escape_string($dbc,stripslashes($_POST['file']));
									//$file1Size=@mysqli_real_escape_string($dbc,stripslashes($_FILES['file']['size']));									
									$allowed = array("jpg", "jpeg", "png","pdf","doc","docx","mp4","mpeg-4","mov","JPG","JPEG", "PNG","PDF","DOC","DOCX","MP4","MPEG-4","MOV","");
									//$file1Name=@pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
									$maxsize = 10097152; //2 MB maximum allowed.
									
									$total = count($_FILES['file']['name']);
									
									$uploads_dir = './Witness_Uploads/';
									
									/*
									$file1Names=@str_replace("'","",$_FILES['file']['name']);
									@$randomNumber1=rand(10, 2000).'.'.$file1Names;
									$Filenames1=$randomNumber1.''.$file1Names;
									$target_file1 = $uploads_dir . $randomNumber1;
									*/
									$sub='Witnesses Uploads';
									$Kv=0;
									
									$total = @(int)count(@$_FILES['file']['name']);	
									
									if(!empty(@$_FILES['Post_mortem']['name'][0])){
										$total_Post_mortem =(int)count($_FILES['Post_mortem']['name']);
									}else{
										$total_Post_mortem =0;
									}
									
									if(!empty(@$_FILES['claim_form']['name'][0])){
										$total_claim_form =(int)count($_FILES['claim_form']['name']);
									}else{
										$total_claim_form =0;
									}
									
									if(!empty(@$_FILES['Cert_Dependency']['name'][0])){
										$total_Cert_Dependency =(int)count($_FILES['Cert_Dependency']['name']);
									}else{
										$total_Cert_Dependency =0;
									}
									if(!empty(@$_FILES['claimant_id']['name'][0])){
										$total_claimant_id =(int)count($_FILES['claimant_id']['name']);
									}else{
										$total_claimant_id =0;
									}									
									if(!empty(@$_FILES['police_abstract']['name'][0])){
										$total_police_abstract =(int)count($_FILES['police_abstract']['name']);
									}else{
										$total_police_abstract =0;
									}
									if(!empty(@$_FILES['Next_kin']['name'][0])){
										$total_Next_kin =(int)count($_FILES['Next_kin']['name']);
									}else{
										$total_Next_kin =0;
									}
									
									if(!empty(@$_FILES['p_3_form']['name'][0])){
										$total_p_3_form =(int)count($_FILES['p_3_form']['name']);
									}else{
										$total_police_abstract =0;
									}
									if(!empty(@$_FILES['medical_report']['name'][0])){
										$total_medical_report =(int)count($_FILES['medical_report']['name']);
									}else{
										$total_medical_report =0;
									}
									if(!empty(@$_FILES['disability_form']['name'][0])){
										$total_disability_form=(int)count($_FILES['disability_form']['name']);
									}else{
										$total_disability_form =0;
									}
									
									if(!empty(@$_FILES['Chief_Statement']['name'][0])){
										$total_Chief_Statement =count($_FILES['Chief_Statement']['name']);
									}else{
										$total_Chief_Statement =0;
									}	
									
									if(!empty(@$_FILES['Burial_Permit']['name'][0])){
										$total_Burial_Permit =(int)count($_FILES['Burial_Permit']['name']);
									}else{
										$total_Burial_Permit =0;
									}
									if(!empty(@$_FILES['Death_Certificate']['name'][0])){
										$total_Death_Certificate =(int)count($_FILES['Death_Certificate']['name']);
									}else{
										$total_Death_Certificate =0;
									}
									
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
									}elseif(empty($approved_amount)){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> Claim Amount is required   
											</div>
										<?php
									}else{
										$errors='';
										
										/*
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
										}*/
										
										if(empty($errors)){
											$selectSP="SELECT idservice_providers FROM service_providers WHERE Claim_ID='$claimant' AND type='CVO'";
											$querys_SP=@mysqli_query($dbc,$selectSP);
											$Nums_SP=@mysqli_num_rows($querys_SP);
											
											if($Nums_SP>0){
												?>
													<div class="alert alert-danger">
														<strong>Alert!</strong> You have already updated this record   
													</div>
												<?php
											}else{
												if(empty($Recomendations) OR empty($comments)){
													$result_Incidence_Report=true;
												}else{
													$sql_Incidence_Report="INSERT INTO service_providers (Claim_ID, comments, recommendations, added_by, date_added, type)
														VALUES('$claimant','$comments','$Recomendations','$user_naa','$TimeAffected','CVOS')";
													$result_Incidence_Report = mysqli_query($dbc ,$sql_Incidence_Report);
												}
																								
												if($result_Incidence_Report){
																										
													if(empty($bank_name) OR empty($account_no) OR empty($account_name)){
														$result_rst=true;
													}else{																										
														$upsClaims="INSERT INTO bank_details(bank_name,account_no, claimant, date_added, branch,account_name,swift_code) 
															VALUES('$bank_name','$account_no','$claimant', '$TimeAffected','$bank_branch','$account_name','$swift_ccode')";
														$result_rst = mysqli_query($dbc,$upsClaims);	
													}
														
													if($result_rst){
														if(empty($bank_name) OR empty($account_no) OR empty($account_name)){}else{
															$UPDATE_claims="UPDATE claims SET bank_details='1' WHERE idclaims='$claimant'";
															$queryss_update_Case=@mysqli_query($dbc,$UPDATE_claims);
														}
													}else{
														echo mysqli_error($dbc);
													}
								
													if($total > 0){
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
													}
													
												if($total_disability_form > 0){													
													if(!empty($_FILES['disability_form']['name'])){
														$totals = count($_FILES['disability_form']['name']);													
														for( $is=0 ; $is < $totals ; $is++ ) {												
															$file1Names=basename($_FILES['disability_form']['name'][$is]);
															$mimetype=mime_content_type($file1Names);
															@$randomNumber1=rand(10, 2000).'.'.$file1Names;
															$Filenames1=$randomNumber1.''.$file1Names;
															$target_file1 = $uploads_dir . $randomNumber1;		
															$filetype=@strtolower(pathinfo($_FILES['disability_form']['name'][$is], PATHINFO_EXTENSION));
																
															if(move_uploaded_file(str_replace("'","",$_FILES["disability_form"]["tmp_name"][$is]), $target_file1)){ 														
																chmod($target_file1, 0755);
																$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Disability Form')");
																if($qry){}else{}																																
															}else{}
														}
													}
												}
												
												if($total_medical_report > 0){													
													if(!empty($_FILES['medical_report']['name'])){
														$totals = count($_FILES['medical_report']['name']);													
														for( $is=0 ; $is < $totals ; $is++ ) {												
															$file1Names=basename($_FILES['medical_report']['name'][$is]);
															$mimetype=mime_content_type($file1Names);
															@$randomNumber1=rand(10, 2000).'.'.$file1Names;
															$Filenames1=$randomNumber1.''.$file1Names;
															$target_file1 = $uploads_dir . $randomNumber1;		
															$filetype=@strtolower(pathinfo($_FILES['medical_report']['name'][$is], PATHINFO_EXTENSION));
																
															if(move_uploaded_file(str_replace("'","",$_FILES["medical_report"]["tmp_name"][$is]), $target_file1)){ 														
																chmod($target_file1, 0755);
																$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Medical Report')");
																if($qry){}else{}																																
															}else{}
														}
													}
												}
												
												if($total_p_3_form > 0){													
													if(!empty($_FILES['p_3_form']['name'])){
														$totals = count($_FILES['p_3_form']['name']);													
														for( $is=0 ; $is < $totals ; $is++ ) {												
															$file1Names=basename($_FILES['p_3_form']['name'][$is]);
															$mimetype=mime_content_type($file1Names);
															@$randomNumber1=rand(10, 2000).'.'.$file1Names;
															$Filenames1=$randomNumber1.''.$file1Names;
															$target_file1 = $uploads_dir . $randomNumber1;		
															$filetype=@strtolower(pathinfo($_FILES['p_3_form']['name'][$is], PATHINFO_EXTENSION));
																
															if(move_uploaded_file(str_replace("'","",$_FILES["p_3_form"]["tmp_name"][$is]), $target_file1)){ 														
																chmod($target_file1, 0755);
																$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','P3 Form')");
																if($qry){}else{}																																
															}else{}
														}
													}
												}
													
													if($total_Post_mortem > 0){													
														if(!empty($_FILES['Post_mortem']['name'])){
															$totals = count($_FILES['Post_mortem']['name']);													
															for( $is=0 ; $is < $totals ; $is++ ) {												
																$file1Names=basename($_FILES['Post_mortem']['name'][$is]);
																$mimetype=mime_content_type($file1Names);
																@$randomNumber1=rand(10, 2000).'.'.$file1Names;
																$Filenames1=$randomNumber1.''.$file1Names;
																$target_file1 = $uploads_dir . $randomNumber1;		
																$filetype=@strtolower(pathinfo($_FILES['Post_mortem']['name'][$is], PATHINFO_EXTENSION));
																	
																if(move_uploaded_file(str_replace("'","",$_FILES["Post_mortem"]["tmp_name"][$is]), $target_file1)){ 														
																	chmod($target_file1, 0755);
																	$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Post Mortem')");
																	if($qry){}else{}																																
																}else{}
															}
														}
													}
													
													if($total_Cert_Dependency > 0){													
														if(!empty($_FILES['Cert_Dependency']['name'])){
															$totals = count($_FILES['Cert_Dependency']['name']);													
															for( $is=0 ; $is < $totals ; $is++ ) {												
																$file1Names=basename($_FILES['Cert_Dependency']['name'][$is]);
																$mimetype=mime_content_type($file1Names);
																@$randomNumber1=rand(10, 2000).'.'.$file1Names;
																$Filenames1=$randomNumber1.''.$file1Names;
																$target_file1 = $uploads_dir . $randomNumber1;		
																$filetype=@strtolower(pathinfo($_FILES['Cert_Dependency']['name'][$is], PATHINFO_EXTENSION));
																	
																if(move_uploaded_file(str_replace("'","",$_FILES["Cert_Dependency"]["tmp_name"][$is]), $target_file1)){ 														
																	chmod($target_file1, 0755);
																	$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Certificate of Dependency')");
																	if($qry){}else{}																																
																}else{}
															}
														}
													}
													
													if($total_Death_Certificate > 0){
														if(!empty($_FILES['Death_Certificate']['name'])){
															$totals = count($_FILES['Death_Certificate']['name']);													
															for( $is=0 ; $is < $totals ; $is++ ) {												
																$file1Names=basename($_FILES['Death_Certificate']['name'][$is]);
																$mimetype=mime_content_type($file1Names);
																@$randomNumber1=rand(10, 2000).'.'.$file1Names;
																$Filenames1=$randomNumber1.''.$file1Names;
																$target_file1 = $uploads_dir . $randomNumber1;		
																$filetype=@strtolower(pathinfo($_FILES['Death_Certificate']['name'][$is], PATHINFO_EXTENSION));
																	
																if(move_uploaded_file(str_replace("'","",$_FILES["Death_Certificate"]["tmp_name"][$is]), $target_file1)){ 														
																	chmod($target_file1, 0755);
																	$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Death Certificate')");
																	if($qry){}else{}																																
																}else{}
															}
														}
													}
													
													if($total_claim_form > 0){													
														if(!empty($_FILES['claim_form']['name'])){
															$totals = count($_FILES['claim_form']['name']);													
															for( $is=0 ; $is < $totals ; $is++ ) {												
																$file1Names=basename($_FILES['claim_form']['name'][$is]);
																$mimetype=mime_content_type($file1Names);
																@$randomNumber1=rand(10, 2000).'.'.$file1Names;
																$Filenames1=$randomNumber1.''.$file1Names;
																$target_file1 = $uploads_dir . $randomNumber1;		
																$filetype=@strtolower(pathinfo($_FILES['claim_form']['name'][$is], PATHINFO_EXTENSION));
																	
																if(move_uploaded_file(str_replace("'","",$_FILES["claim_form"]["tmp_name"][$is]), $target_file1)){ 														
																	chmod($target_file1, 0755);
																	$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Claim Form')");
																	if($qry){}else{}																																
																}else{}
															}
														}
													}
													
													if($total_Burial_Permit > 0){
														if(!empty($_FILES['Burial_Permit']['name'])){
															$totals = count($_FILES['Burial_Permit']['name']);													
															for( $is=0 ; $is < $totals ; $is++ ) {												
																$file1Names=basename($_FILES['Burial_Permit']['name'][$is]);
																$mimetype=mime_content_type($file1Names);
																@$randomNumber1=rand(10, 2000).'.'.$file1Names;
																$Filenames1=$randomNumber1.''.$file1Names;
																$target_file1 = $uploads_dir . $randomNumber1;		
																$filetype=@strtolower(pathinfo($_FILES['Burial_Permit']['name'][$is], PATHINFO_EXTENSION));
																	
																if(move_uploaded_file(str_replace("'","",$_FILES["Burial_Permit"]["tmp_name"][$is]), $target_file1)){ 														
																	chmod($target_file1, 0755);
																	$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Burial Permit')");
																	if($qry){}else{}																																
																}else{}
															}
														}
													}
													
													if($total_Chief_Statement > 0){													
														if(!empty($_FILES['Chief_Statement']['name'])){
															$totals = count($_FILES['Chief_Statement']['name']);	
															
															if($totals==1){
																$file1Names=basename($_FILES['Chief_Statement']['name'][0]);
																
																$mimetype=mime_content_type($file1Names);
																@$randomNumber1=rand(10, 2000).'.'.$file1Names;
																$Filenames1=$randomNumber1.''.$file1Names;
																$target_file1 = $uploads_dir . $randomNumber1;	
																
																$filetype=@strtolower(pathinfo($_FILES['Chief_Statement']['name'], PATHINFO_EXTENSION));
																	
																if(move_uploaded_file(str_replace("'","",$_FILES["Chief_Statement"]["tmp_name"]), $target_file1)){ 														
																	chmod($target_file1, 0755);
																	$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Chief Statement')");
																	if($qry){}else{}																																
																}else{}
															}else{															
																for($is=0 ; $is < $totals ; $is++ ) {														
																	$file1Names=basename($_FILES['Chief_Statement']['name'][$is]);
																	
																	$mimetype=mime_content_type($file1Names);
																	@$randomNumber1=rand(10, 2000).'.'.$file1Names;
																	$Filenames1=$randomNumber1.''.$file1Names;
																	$target_file1 = $uploads_dir . $randomNumber1;	

																	$filetype=@strtolower(pathinfo($_FILES['Chief_Statement']['name'][$is], PATHINFO_EXTENSION));
																		
																	if(move_uploaded_file(str_replace("'","",$_FILES["Chief_Statement"]["tmp_name"][$is]), $target_file1)){ 														
																		chmod($target_file1, 0755);
																		$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Chief Statement')");
																		if($qry){}else{}																																
																	}else{}
																}
															}
														}
													}
													
													if($total_Next_kin > 0){
														if(!empty($_FILES['Next_kin']['name'])){
															$totals = count($_FILES['Next_kin']['name']);													
															for($is=0 ; $is < $totals ; $is++ ) {												
																$file1Names=basename($_FILES['Next_kin']['name'][$is]);
																$mimetype=mime_content_type($file1Names);
																@$randomNumber1=rand(10, 2000).'.'.$file1Names;
																$Filenames1=$randomNumber1.''.$file1Names;
																$target_file1 = $uploads_dir . $randomNumber1;		
																$filetype=@strtolower(pathinfo($_FILES['Next_kin']['name'][$is], PATHINFO_EXTENSION));
																	
																if(move_uploaded_file(str_replace("'","",$_FILES["Next_kin"]["tmp_name"][$is]), $target_file1)){ 														
																	chmod($target_file1, 0755);
																	$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Next of Kin ID')");
																	if($qry){}else{}																																
																}else{}
															}
														}
													}
													
													if($total_claimant_id > 0){
														if(!empty($_FILES['claimant_id']['name'])){
															$totals = count($_FILES['claimant_id']['name']);													
															for( $is=0 ; $is < $totals ; $is++ ) {												
																$file1Names=basename($_FILES['claimant_id']['name'][$is]);
																$mimetype=mime_content_type($file1Names);
																@$randomNumber1=rand(10, 2000).'.'.$file1Names;
																$Filenames1=$randomNumber1.''.$file1Names;
																$target_file1 = $uploads_dir . $randomNumber1;		
																$filetype=@strtolower(pathinfo($_FILES['claimant_id']['name'][$is], PATHINFO_EXTENSION));
																	
																if(move_uploaded_file(str_replace("'","",$_FILES["claimant_id"]["tmp_name"][$is]), $target_file1)){ 														
																	chmod($target_file1, 0755);
																	$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Claimant ID')");
																	if($qry){}else{}																																
																}else{}
															}
														}
													}	
													
													if($total_police_abstract > 0){
														if(!empty($_FILES['police_abstract']['name'])){
															$totals = count($_FILES['police_abstract']['name']);													
															for( $is=0 ; $is < $totals ; $is++ ) {												
																$file1Names=basename($_FILES['police_abstract']['name'][$is]);
																$mimetype=mime_content_type($file1Names);
																@$randomNumber1=rand(10, 2000).'.'.$file1Names;
																$Filenames1=$randomNumber1.''.$file1Names;
																$target_file1 = $uploads_dir . $randomNumber1;		
																$filetype=@strtolower(pathinfo($_FILES['police_abstract']['name'][$is], PATHINFO_EXTENSION));
																	
																if(move_uploaded_file(str_replace("'","",$_FILES["police_abstract"]["tmp_name"][$is]), $target_file1)){ 														
																	chmod($target_file1, 0755);
																	$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','CVO','Police Abstract')");
																	if($qry){}else{}																																
																}else{}
															}
														}
													}
													
													$upsClaims="UPDATE claims SET cvo ='1', Incomplete_='1', paid='$approved_amount', status='$claim_status' WHERE idclaims='$claimant'";
													$result_rst = mysqli_query($dbc,$upsClaims);
													
													if($result_rst){
														
														$selectClm="SELECT category FROM claims WHERE idclaims='$claimant'";
														$querysCc=@mysqli_query($dbc,$selectClm);
														$rwClaimantCC=@mysqli_fetch_array($querysCc,MYSQLI_ASSOC);
														$claim_type=$rwClaimantCC['category'];
												
														$sql="INSERT INTO claims_amount (Claim_ID, amount, added_by, date_added, type)
															VALUES('$claimant','$approved_amount','$user_naa','$TimeAffected','$claim_type')";
														$result = mysqli_query($dbc ,$sql);	
														
														$sql="INSERT INTO audit (action,date_time, user, msg)
															VALUES('updating CVO report - Claim ID : $claimant','$TimeAffected','$user_naa','$comments')";
														$result = mysqli_query($dbc ,$sql);	
													}
																										
													
													if($category=='Death'){
														?>
														<script>
															alert('Claim updated. Moving to KWS');
															window.location = 'kws_incidence_cvo';
														</script>
														<?php
													}elseif($category=='Injury'){
														?>
														<script>
															alert('Claim updated. Moving to KWS');
															window.location = 'kws_incidence_cvo';
														</script>
														<?php
													}elseif($category=='Property Damage'){
														?>
														<script>
															alert('Claim updated. Moving to KWS');
															window.location = 'kws_incidence_cvo';
														</script>
														<?php
													}elseif($category=='Crop Damage'){
														?>
														<script>
															alert('Claim updated. Moving to KWS');
															window.location = 'kws_incidence_cvo';
														</script>
														<?php
													}elseif($category=='Livestock'){
														?>
														<script>
															alert('Claim updated. Moving to KWS');
															window.location = 'kws_incidence_cvo';
														</script>
														<?php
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
									<a class="btn btn-primary" href="#">CVO Complete Report</a>								
								</div>
							<form action="cvoComplete" method="post" enctype="multipart/form-data"> 
                                    <div class="row">
										<div class="form-group col-lg-6">
                                            <label>Brief comments and findings<span class="required">*</span></label>
                                            <textarea required id="" class="form-control" value="<?php echo @$_POST['comments']; ?>" name="comments" placeholder="Brief comments and findings"></textarea>
                                        </div>
										<div class="form-group col-lg-6">
                                            <label>Recommendations <span class="required">*</span></label>
                                            <textarea required class="form-control" name="Recomendations" value="<?php echo @$_POST['Recomendations']; ?>" placeholder="Recommendations"></textarea>
                                        </div>
										
										<div class="form-group col-lg-6">
											<label>Account No <span class="required">*</span></label>
											<input type="number" name="account_no" required id="account_no" class="form-control">
										</div>
										<div class="form-group col-lg-6">
											<label>Account Name <span class="required">*</span></label>
											<input type="text" name="account_name" required id="account_name" class="form-control">
										</div>
										<div class="form-group col-lg-6">
											<label>Bank Name <span class="required">*</span></label>
											<input type="text" name="bank_name" required id="bank_name" class="form-control">
										</div>
										<div class="form-group col-lg-6">
											<label>Bank Branch <span class="required">*</span></label>
											<input type="text" name="bank_branch" required id="bank_branch" class="form-control">
										</div>
										<div class="form-group col-lg-6">
											<label>Bank Swift Code <span class="required">*</span></label>
											<input type="text" name="swift_ccode" required id="swift_ccode" class="form-control">
										</div>
										
										<div class="form-group col-lg-6">
											<label>Approved Amount <span class="required">*</span></label>
											<input type="number" name="approved_amount" required id="approved_amount" class="form-control">
										</div>
										
										<div class="form-group col-lg-12">
                                            <label>Claim Status <span class="required">*</span></label>
											<select class="form-control" name="claim_status" required id="County">
												<option></option>
												<option>Declined</option>
												<option>Documentation Process</option>
												<option>Fully Documented</option>
												<option>Pending Approval</option>
												<option>Approved</option>
												<option>Duplicate</option>
												<option>Submitted for Payment Processing</option>
												<option>Pending Payment Approval</option>
												<option>Payment is Approved</option>
												<option>In Queue for Funds Disbursement</option>
												<option>Funds Release to MPESA number provided</option>
												<option>Funds Release to Bank Account provide</option>
												<option>Closed</option>
											</select>
										</div>

										<div class="form-group col-lg-6">
												<label>Police Abstract <span class="required">*</span></label>
												<input type="file" name="police_abstract[]" required id="police_abstract" accept="audio/*,video/*,image/*,pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
											</div>
											<div class="form-group col-lg-6">
												<label>Claimant ID <span class="required">*</span></label>
												<input type="file" name="claimant_id[]" required id="claimant_id" accept="audio/*,video/*,image/*,pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
											</div>
											<div class="form-group col-lg-6">
												<label>Next of Kin ID <span class="required">*</span></label>
												<input type="file" name="Next_kin[]" required id="Next_kin" accept="audio/*,video/*,image/*,pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
											</div>
											<div class="form-group col-lg-6">
												<label>Chief's Statement <span class="required">*</span></label>
												<input type="file" name="Chief_Statement[]" required id="Chief_Statement" accept="audio/*,video/*,image/*,pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
											</div>
										<?php
										if($category=='Death'){
											?>											
											<div class="form-group col-lg-6">
												<label>Burial Permint <span class="required">*</span></label>
												<input type="file" name="Burial_Permit[]" required id="Burial_Permit" accept="image/*,pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
											</div>
											<div class="form-group col-lg-6">
												<label>Death Certificate</label>
												<input type="file" name="Death_Certificate[]" id="Death_Certificate" accept="image/*,pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
											</div>
											<div class="form-group col-lg-6">
												<label>Certificate of Dependency <span class="required">*</span></label>
												<input type="file" name="Cert_Dependency[]" id="Cert_Dependency" required accept="image/*,pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
											</div>
											<div class="form-group col-lg-6">
												<label>Post-mortem Report</label>
												<input type="file" name="Post_mortem[]" required id="Post_mortem" accept="image/*,pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
											</div>
											
											<?php
										}else{
											?>											
											<div class="form-group col-lg-6">
												<label>P3 form </label>
												<input type="file" name="p_3_form[]" id="p_3_form" accept="image/*,.pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
											</div>
											<div class="form-group col-lg-6">
												<label>Medical report</label>
												<input type="file" name="medical_report[]" id="medical_report" accept="image/*,.pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
											</div>
											<div class="form-group col-lg-6">
												<label>Disability form (Certificate awarding PTD).</label>
												<input type="file" name="disability_form[]" id="disability_form"   accept="image/*,.pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
											</div>																					
											<?php
										}
										?>
										<div class="form-group col-lg-6">
											<label>Claim Form</label>
											<input type="file" name="claim_form[]" required id="claim_form" accept="image/*,pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
										</div>
										<div class="form-group col-lg-6">
											<label>Photographs</label>
											<input type="file" name="file[]" id="file" required accept="audio/*,video/*,image/*,pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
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


</body>
</html>