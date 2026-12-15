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
                    Incidence Reporting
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
				
				
				$selectCla="SELECT * FROM claims WHERE idclaims='$Claimant'";
				$querysCla=@mysqli_query($dbc,$selectCla);
				$rwCla=@mysqli_fetch_array($querysCla,MYSQLI_ASSOC);
				$idusers=@$rwCla['cellphone'];
				$category=@$rwCla['category'];
				
				$selectClaimant="SELECT idusers,sublocation,subcounty,county,phonenumber,id_no,occupation,names,kra_pin FROM users WHERE phonenumber='$idusers'";
				$querysClaimant=@mysqli_query($dbc,$selectClaimant);
				$numrowsClaimant=mysqli_num_rows($querysClaimant);
				$rwClaimant=@mysqli_fetch_array($querysClaimant,MYSQLI_ASSOC);
				$idusers_no=$rwClaimant['idusers'];
				
				$CheckSub="SELECT idclaims FROM claims WHERE idclaims='$Claimant' AND kws IS NULL";
				$queryssCaseSub=@mysqli_query($dbc,$CheckSub);
				$numsSub=mysqli_num_rows($queryssCaseSub);
				
				$CheckNextofkee="SELECT id_no FROM next_of_keen WHERE principal_member='$idusers_no'";
				$queryssKeen=@mysqli_query($dbc,$CheckNextofkee);
				$numsKeen=mysqli_num_rows($queryssKeen);
										
					if($numsSub<1){
						header("LOCATION:kws");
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
											<td><?php echo $rwClaimant['county'];?></td>
										</tr>
										<tr>
											<td>Sub-county</td>
											<td><?php echo $rwCla['subcounty'];?></td>
										</tr>
										<tr>
											<td>Exact Location</td>
											<td><?php echo $rwCla['exactlocation'];?></td>
										</tr>
										<tr>
											<td>Policy type</td>
											<td><?php echo $category;?></td>
										</tr>
										<tr>
											<td colspan='2'><?php if(empty($rwClaimant['id_no']) OR empty($rwClaimant['kra_pin'])){ ?><a class="btn btn-success" href='UpdateClaimantDetails?case=<?php echo base64_encode($rwClaimant['idusers']);?>'>Update Claimant Details</a><?php } ?></td>
										</tr>										
										<tr>
											<td colspan='2'><?php if($numsKeen<1){ ?><a class="btn btn-warning" href='UpdateNextofKin?case=<?php echo base64_encode($rwClaimant['idusers']);?>'>Update Claimant Next of Kin Details</a><?php } ?></td>
										</tr>
									</table>
									<br>
									<br>
									<a class="btn btn-danger" href='Claim_Details?case=<?php echo $ClaimantBase;?>'>Claim details</a>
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
									$scene_loss=mysqli_real_escape_string($dbc,$_POST['scene_loss']);
									$detailsofIncident=mysqli_real_escape_string($dbc,$_POST['detailsofIncident']);
									$Wildlife_Causing=mysqli_real_escape_string($dbc,$_POST['Wildlife_Causing']);
									$Wildlife_Causing_others=mysqli_real_escape_string($dbc,$_POST['Wildlife_Causing_others']);
									$GPS_Coordiantes=mysqli_real_escape_string($dbc,$_POST['GPS_Coordiantes']);									
									$Date_of_loss=mysqli_real_escape_string($dbc,$_POST['Date_of_loss']);
									$Location_sel=mysqli_real_escape_string($dbc,$_POST['Location_sel']);
									$Locations=mysqli_real_escape_string($dbc,$_POST['Locations']);
									$causes_sel=mysqli_real_escape_string($dbc,$_POST['causes_sel']);
									$causes=mysqli_real_escape_string($dbc,$_POST['causes']);
									$claimant=mysqli_real_escape_string($dbc,base64_decode($_POST['claimant']));
									$policy_type=mysqli_real_escape_string($dbc,$_POST['policy_type']);
									$Policy_types2=mysqli_real_escape_string($dbc,$_POST['Policy_types2']);
									$Policy_types1=mysqli_real_escape_string($dbc,$_POST['Policy_types1']);
																		
									if($causes_sel =='Other' AND empty($causes)){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> You had select Identified Cause as <b>OTHER</b>. Kindly Enter Identified Cause   
											</div>
										<?php
									}elseif($Location_sel=='Other' AND empty($Locations)){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> You had select Location as <b>OTHER</b>. Kindly Enter actual location   
											</div>
										<?php
									}elseif($Wildlife_Causing=='Other' AND empty($Wildlife_Causing_others)){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> You had select Location as <b>OTHER</b>. Kindly Enter actual location   
											</div>
										<?php
									}elseif(empty($policy_type) AND empty($Policy_types2) AND empty($Policy_types1)){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> Kindly select Policy type  
											</div>
										<?php
									}else{
										if($Wildlife_Causing=='Other'){
											$cause=$Wildlife_Causing_others;
										}else{
											$cause=$Wildlife_Causing;
										}
										if($Location_sel=='Other'){
											$location=$Locations;
										}else{
											$location=$Location_sel;
										}
										if($causes_sel=='Other'){
											$cause_=$causes;
										}else{
											$cause_=$causes_sel;
										}										
										
											$sqlKwsReport="INSERT INTO kws_report (Policy_types1, Policy_types2, policy_type, claimant, causes, Locations, Date_of_loss, GPS_Coordiantes, Wildlife_Causing_others, detailsofIncident, scene_loss, Date_reported, ReportedBy)
												VALUES('$Policy_types1','$Policy_types2','$policy_type','$claimant','$cause_','$location', '$Date_of_loss','$GPS_Coordiantes','$cause','$detailsofIncident','$scene_loss','$TimeAffected','$user_naa')";
											$resultKwsReport = mysqli_query($dbc ,$sqlKwsReport);
											
											if($resultKwsReport){						
												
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
												
												$upsClaims="UPDATE claims SET kws ='1', status='Approved' WHERE idclaims='$claimant'";
												$result_rst = mysqli_query($dbc,$upsClaims);
												
												$sql="INSERT INTO audit (action,date_time, user, msg)
													VALUES('updating report - Claim ID : $claimant - Approved','$TimeAffected','$user_naa','$causes_sel')";
												$result = mysqli_query($dbc ,$sql);
												
												if(empty($kra_pin) OR empty($id_no)){
														?>
														<script>
															var caseID='<?php echo $idusers_no; ?>';
																														
															alert('Kindly update Claimant Details');
															window.location = "UpdateClaimantDetails?case="+caseID;
														</script>
														<?php
												}else{													
													if($causes_sel !='Other'){
														$upsClaims="UPDATE claims SET kws ='1', status='Declined' WHERE idclaims='$claimant'";
														$result_rst = mysqli_query($dbc,$upsClaims);
														
														$sql="INSERT INTO audit (action,date_time, user, msg)
															VALUES('updating report - Claim ID : $claimant - Declined','$TimeAffected','$user_naa','$causes_sel')";
														$result = mysqli_query($dbc ,$sql);
														?>
														<script>
															alert('Claim declined');
															window.location = 'kws';
														</script>
														<?php					
													}else{												
														$upsClaims="UPDATE claims SET kws ='1' WHERE idclaims='$claimant'";
														$result_rst = mysqli_query($dbc,$upsClaims);
														
														$sql="INSERT INTO audit (action,date_time, user)
															VALUES('updating report - Claim ID : $claimant','$TimeAffected','$user_naa')";
														$result = mysqli_query($dbc ,$sql);
														
														header("LOCATION:kws");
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
								?>
								
							<form action="kws_incidence" method="post">
                                    <div class="row">
										<div class="form-group col-lg-6">
                                            <label>Details of Incident<span class="required">*</span></label>
                                            <textarea required id="" class="form-control" value="<?php echo @$_POST['detailsofIncident']; ?>" name="detailsofIncident" placeholder="Details of Incident"></textarea>
                                        </div>
										<div class="form-group col-lg-6">
                                            <label>Scene of Loss <span class="required">*</span></label>
                                            <textarea required class="form-control" name="scene_loss" value="<?php echo @$_POST['scene_loss']; ?>" placeholder="Scene of Loss"></textarea>
                                        </div>
										<?php
											if($category=='Livestock'){
												?>
												<div class="form-group col-lg-6">
													<label>Policy Type Description <span class="required">*</span></label><br>
													<input type="checkbox" name="Policy_types1" value="Enclosed Livestock - Boma was properly fenced at time of loss">
													Enclosed Livestock - Boma was properly fenced at time of loss</label><br>
													<input type="checkbox" name="Policy_types2" value="Grazing Livestock - The herder is above the age of 18 years at the time of loss">
													Grazing Livestock - The herder is above the age of 18 years at the time of loss</label>
												</div>
												<?php
											}else{												
										?>
										<div class="form-group col-lg-6">
                                            <label>Policy Type Description <span class="required">*</span></label>
                                            <select class="form-control" name="policy_type">
												<option><?php echo @$_POST['policy_type']; ?></option>
												<option>Human Life</option>
												<option>Property</option>
												<option>Crop</option>												
											</select>
                                        </div>
										<?php										
											}
										?>										
										<div class="form-group col-lg-6">
                                            <label>Wildlife causing Incident<span class="required">*</span></label>
                                            <select id="mySelect" onchange="myFunction()" required class="form-control" name="Wildlife_Causing">
												<option><?php echo @$_POST['Wildlife_Causing']; ?></option>
												<?php
												if($category=='Death' OR $category=='Injury'){
													?>
													<option>Cheetah</option>
													<option>Crocodile</option>
													<option>Hyena</option>
													<option>Leopard</option>
													<option>Lion</option>
													<option>Wild Dog</option>
													<option>Buffalo</option>
													<option>Elephant</option>
													<option>Hippo</option>
													<option>Rhino</option>
													<?php
												}elseif($category=='Livestock'){
													?>
													<option>Cheetah</option>
													<option>Crocodile</option>
													<option>Hyena</option>
													<option>Leopard</option>
													<option>Lion</option>
													<option>Wild Dog</option>
													<option>Jackal</option>
													<?php
												}elseif($category=='Crop Damage'){
													?>
													<option>Buffalo</option>
													<option>Elephant</option>
													<option>Hippo</option>
													<option>Zebra</option>
													<option>Rhino</option>
													<option>Eland</option>
													<option>Wildebeest</option>
													<?php
												}elseif($category=='Property Damage'){
													?>
													<option>Hyena</option>
													<option>Buffalo</option>
													<option>Elephant</option>
													<option>Hippo</option>													
													<option>Zebra</option>													
													<?php
												}
												?>
											</select>
                                        </div>
										<div id='conceal-note' style="display: none;" class="form-group col-lg-6">
                                            <label>Wildlife causing incidence. Type here <span class="required">*</span></label>
                                            <input type="text" value="<?php echo @$_POST['Wildlife_Causing_others']; ?>" id="" class="form-control" name="Wildlife_Causing_others" placeholder="Wildlife causing incidence. Type here">
                                        </div>
										<div class="form-group col-lg-6">
                                            <label>Scene GPS Coordinates <span class="required">*</span></label>
                                            <input type="text" required value="<?php echo @$_POST['GPS_Coordiantes']; ?>" id="" class="form-control" name="GPS_Coordiantes" placeholder="Scene GPS Coordinates">
                                        </div>
										<div  class="form-group col-lg-6">
                                            <label>Date and Time of Loss <span class="required">*</span></label>
                                            <input type="datetime-local" value="<?php echo date('Y-m-d');?>T19:30"  min="2020-06-07T00:00" max="<?php echo date('Y-m-d');?>T00:00" required class="form-control" name="Date_of_loss">
                                        </div>
										
										<div class="form-group col-lg-6">
                                            <label>Location<span class="required">*</span></label>
                                            <select id="mySelect_Location" onchange="myFunction_Location()" required class="form-control" name="Location_sel">
												<option><?php echo @$_POST['Location_sel']; ?></option>
												<option>Inside National park</option>
												<option>National Reserves</option>
												<option>National Reserves</option>
												<option>Sanctuaries</option>
												<option>Forest Reserves</option>
												<option>Closed Conservancy</option>
												<option>Established Wildlife Conservancy</option>
												<option>Other</option>
											</select>
                                        </div>
										
										<div id='conceal-note_sel' style="display: none;" class="form-group col-lg-6">
                                            <label>Enter Location <span class="required">*</span></label>
                                            <input type="text" value="<?php echo @$_POST['Locations']; ?>" id="" class="form-control" name="Locations" placeholder="Enter Location">
                                        </div>
										<?php
										if($category=='Injury'){
											?>
											<div class="form-group col-lg-6">
												<label>Identified Cause Injury <span class="required">*</span></label>
												<select id="mySelect_causes" onchange="myFunction_causes()" required class="form-control" name="causes_sel">
													<option><?php echo @$_POST['causes_sel']; ?></option>
													<option>Injury or death as a result of an incident other than Human Wildlife Conflict</option>
													<option>Intentional self-inflicted injury</option>
													<option>Suicide or any attempt threat</option>
													<option>Own criminal act, duelling, or fighting</option>
													<option>Bacterial, viral, fungal infection other than infection occurring as a consequence of an animal wildlife attack</option>
													<option>Any pre-existing and/or recurring illness, condition, physical defect or mental infirmity</option>
													<option>Claims and/or medical costs relating to the Person wilful exposure to the Wildlife peril</option>
													<option>Suffering from any sickness, disease or infirmity not directly resulting from accidental bodily injury from animal attack</option>
													<option>Other</option>
												</select>
											</div>
											<?php
										}elseif($category=='Death'){
											?>
											<div class="form-group col-lg-6">
												<label>Identified Cause Death<span class="required">*</span></label>
												<select id="mySelect_causes" onchange="myFunction_causes()" required class="form-control" name="causes_sel">
													<option><?php echo @$_POST['causes_sel']; ?></option>
													<option>Injury or death as a result of an incident other than Human Wildlife Conflict</option>
													<option>Intentional self-inflicted injury</option>
													<option>Suicide or any attempt threat</option>
													<option>Own criminal act, duelling, or fighting</option>
													<option>Bacterial, viral, fungal infection other than infection occurring as a consequence of an animal wildlife attack</option>
													<option>Any pre-existing and/or recurring illness, condition, physical defect or mental infirmity</option>
													<option>Claims and/or medical costs relating to the Person wilful exposure to the Wildlife peril</option>
													<option>Suffering from any sickness, disease or infirmity not directly resulting from accidental bodily injury from animal attack</option>
													<option>Other</option>
												</select>
											</div>
											<?php
										}elseif($category=='Livestock'){
											?>
											<div class="form-group col-lg-6">
												<label>Identified Cause of loss<span class="required">*</span></label>
												<select id="mySelect_causes" onchange="myFunction_causes()" required class="form-control" name="causes_sel">
													<option><?php echo @$_POST['causes_sel']; ?></option>
													<option>Livestock injury</option>
													<option>Slaughter of animal (s) unless where immediate slaughter is necessary upon recommendation of a qualified Veterinary Surgeon</option>
													<option>Destruction in compliance with any legal requirement of Government or local or public authority</option>
													<option>A Livestock becoming unfit or incapable of fulfilling the duties for which it is kept</option>
													<option>Any disease arising out of external parasites</option>
													<option>Theft</option>
													<option>All losses caused by mismanagement</option>
													<option>All Illness , disease or epidemics contracted</option>
													<option>Veterinary expenses</option>
													<option>Other</option>
												</select>
											</div>
											<?php
										}elseif($category=='Crop Damage'){
											?>
											<div class="form-group col-lg-6">
												<label>Identified Cause of loss<span class="required">*</span></label>
												<select id="mySelect_causes" onchange="myFunction_causes()" required class="form-control" name="causes_sel">
													<option><?php echo @$_POST['causes_sel']; ?></option>
													<option>Impact with any building containing the crop by any road vehicle, horse or cattle</option>
													<option>Accident due to Wildlife other than those indicated in the list of Wildlife; Uncontrollable Pests and Diseases, including uncontrollable birds</option>
													<option>Any Crop which has been harvested prior to inspection by the Assessor/ Community Verification Officer</option>
													<option>Hay and Straw</option>
													<option>Infestation, vermin, pests, livestock, birds, insects and other natural enemies or disease of every description</option>
													<option>Own fermentation, natural heating or spontaneous combustion</option>
													<option>The burning of the crop by order of any public authority, or by subterranean fire</option>
													<option>Other</option>
												</select>
											</div>
											<?php
										}elseif($category=='Property Damage'){
											?>
											<div class="form-group col-lg-6">
												<label>Identified Cause of Loss<span class="required">*</span></label>
												<select id="mySelect_causes" onchange="myFunction_causes()" required class="form-control" name="causes_sel">
													<option><?php echo @$_POST['causes_sel']; ?></option>
													<option>Injury or death as a result of an incident other than Human Wildlife Conflict</option>
													<option>Fermentation, natural The burning of property by order of any public authorityheating or spontaneous combustion of property;</option>
													<option>Suicide or any attempt threat</option>
													<option>The burning of property by order of any public authority</option>
													<option>Money</option>
													<option>Documents of any kind</option>
													<option>Computer system Records or software</option>
													<option>Explosives</option>
													<option>Other</option>
												</select>
											</div>
											<?php
										}
										?> 
										<div id='conceal-note_cause' style="display: none;" class="form-group col-lg-6">
                                            <label>Enter Identified Cause <span class="required">*</span></label>
                                            <input type="text" value="<?php echo @$_POST['causes']; ?>" id="" class="form-control" name="causes" placeholder="Enter Identified Cause ">
                                        </div>
										
                                    </div>
                                </div>
								<div class="text-right m-t-xs">
									<button type="submit" class="btn btn-success">Save</button>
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
            labels: <?php echo json_encode(@$productnames); ?>,
            datasets: [
               
                {
                    label: "Example dataset",
                    fillColor: "rgba(98,203,49,0.5)",
                    strokeColor: "rgba(98,203,49,0.7)",
                    pointColor: "rgba(98,203,49,1)",
                    pointStrokeColor: "#fff",
                    pointHighlightFill: "#fff",
                    pointHighlightStroke: "rgba(26,179,148,1)",
                    data: <?php echo json_encode(@$saless); ?>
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
            labels: <?php echo json_encode(@$productnames); ?>,
            datasets: [
                {
                    label: "My Second dataset",
                    fillColor: "rgba(98,203,49,0.5)",
                    strokeColor: "rgba(98,203,49,0.8)",
                    highlightFill: "rgba(98,203,49,0.75)",
                    highlightStroke: "rgba(98,203,49,1)",
                    data: <?php echo json_encode(@$saless); ?>,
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