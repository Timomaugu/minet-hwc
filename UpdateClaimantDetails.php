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
<?php 

require('leftmenu.php');

if($acc=='CVO'){
	$incidenceLink='cvo_incidence';
	$name_item='CVO';
}elseif($acc=='KWS Outpost'){
	$incidenceLink='kws_incidence';
}elseif($acc=='Police Post'){
	$incidenceLink='police_incidence';
}elseif($acc=='Crop Assessor'){
	$incidenceLink='cropassessor_incidence';
}elseif($acc=='Doctor'){
	$incidenceLink='doctor_incidence';
}elseif($acc=='Investigator'){
	$incidenceLink='investigator_incidence';
}elseif($acc=='Loss Adjuster'){
	$incidenceLink='lossadjuster_incidence';
}elseif($acc=='Paravet'){
	$incidenceLink='paravet_incidence';
}else{
	$incidenceLink='';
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
                   <h4>CVO</h4> Updating Claimant Details
                </div>
				<?php
				$Claimants=@mysqli_real_escape_string($dbc,base64_decode($_REQUEST['case'])); 
				$ClaimantBases=@mysqli_real_escape_string($dbc,$_REQUEST['case']); 
				
				if(empty($Claimants)){
					$Claimant=$_SESSION['Claimants'];
					$ClaimantBase=$_SESSION['ClaimantBase'];
				}else{
					$Claimant=$Claimants;
					$ClaimantBase=$ClaimantBases;
					
					$_SESSION['Claimants']=$Claimants;
					$_SESSION['ClaimantBase']=$ClaimantBases;
				}
								
				$selectClaimant="SELECT * FROM claims WHERE idclaims='$Claimants'";
				$querysClaimant=@mysqli_query($dbc,$selectClaimant);
				$numrowsClaimant=mysqli_num_rows($querysClaimant);
				$rwCla=@mysqli_fetch_array($querysClaimant,MYSQLI_ASSOC);
				
				$idusers=@$rwCla['cellphone'];
				$category=@$rwCla['category'];
								
				$selectClaimant="SELECT idusers,sublocation,subcounty,county,phonenumber,id_no,occupation,names FROM users WHERE phonenumber='$idusers'";
				$querysClaimant=@mysqli_query($dbc,$selectClaimant);
				$numrowsClaimant=mysqli_num_rows($querysClaimant);
				$rwClaimant=@mysqli_fetch_array($querysClaimant,MYSQLI_ASSOC);
				$idusers_no=$rwClaimant['idusers'];
				
				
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
											<td><?php echo @$rwCla['Claimant'];?></td>
										</tr>
										<tr>
											<td>Phone Number</td>
											<td><?php echo @$rwCla['cellphone'];?></td>
										</tr>
										<tr>
											<td>ID Number</td>
											<td><?php echo @$rwClaimant['id_no'];?></td>
										</tr>
										<tr>
											<td>Occupation</td>
											<td><?php echo @$rwClaimant['occupation'];?></td>
										</tr>
										<tr>
											<td>County</td>
											<td><?php echo @$rwCla['county'];?></td>
										</tr>
										<tr>
											<td>Sub-county</td>
											<td><?php echo @$rwCla['subcounty'];?></td>
										</tr>
										<tr>
											<td>Exact Location</td>
											<td><?php echo @$rwCla['ward'];?></td>
										</tr>
										<tr>
											<td>Policy type</td>
											<td><?php echo $category;?></td>
										</tr>	
										
									</table>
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

									$SubCounty=mysqli_real_escape_string($dbc,$_POST['SubCounty']);
									$County=mysqli_real_escape_string($dbc,$_POST['County']);
									$claimant=mysqli_real_escape_string($dbc,base64_decode($_POST['claimant']));
									$claimantDecode=mysqli_real_escape_string($dbc,$_POST['claimant']);
									$occupation=mysqli_real_escape_string($dbc,stripslashes($_POST['occupation']));
									$c_name=mysqli_real_escape_string($dbc,stripslashes($_POST['c_name']));
									$id_no=mysqli_real_escape_string($dbc,stripslashes($_POST['id_no']));
									$kra_no=mysqli_real_escape_string($dbc,stripslashes($_POST['kra_no']));
									
									$pass=md5($id_no);
									
									if(empty($County)){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> Select County  
											</div>
										<?php
									}elseif(empty($SubCounty)){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> Select sub county  
											</div>
										<?php
									}elseif(empty($id_no)){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> Kindly enter ID Number 
											</div>
										<?php
									}else{
										$Checkcomplete="SELECT username,kra_pin,county,subcounty,id_no,occupation,names FROM users WHERE idusers='$claimant'";
										$queryssCaseSubComplete=@mysqli_query($dbc,$Checkcomplete);
										$rwClaimantComplete=@mysqli_fetch_array($queryssCaseSubComplete,MYSQLI_ASSOC);
										$cou=$rwClaimantComplete['county'];
										$subco=@$rwClaimantComplete['subcounty'];
										$idno=@$rwClaimantComplete['id_no'];
										$occu=@$rwClaimantComplete['occupation'];
										$prev_names=@$rwClaimantComplete['names'];
										$kra_pin=@$rwClaimantComplete['kra_no'];
										$username=@$rwClaimantComplete['username'];
										
										$IDNo=$idno;
							
										//include('iprs/iprscheck.php');
										$fullname='';
										if(empty($fullname)){
											$Your_Name=$c_name;
										}else{
											$Your_Name=$fullname;
										}
													
										$file=@$_POST['file'];
										$file1Size=@$_FILES['file']['size'];									
										$allowed = array("mp4","mp3","jpg", "jpeg", "png","pdf","doc","docx","mp4","mpeg-4","mov","JPG","JPEG", "PNG","PDF","DOC","DOCX","MP4","MPEG-4","MOV","");
										$file1Name=@pathinfo($file, PATHINFO_EXTENSION);
										$maxsize = 10097152; //2 MB maximum allowed.
										
										$total = count($_FILES['file']['name']);
										$uploads_dir = './Witness_Uploads/';
										$file1Names=@str_replace("'","",$_FILES['file']['name']);
										@$randomNumber1=rand(10, 2000).'.'.$file1Names;
										$Filenames1=@$randomNumber1.''.$file1Names;
										$target_file1 = $uploads_dir . $randomNumber1;
											
										$sub='Witnesses Uploads';
										$Kv=0;
										
										$previousDetails="Name: $prev_names, County : $cou, Subcounty : $subco, ID Number : $idno, KRA PIN : $kra_pin, Occupation : $occu";
										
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
											$upsClaims="UPDATE users SET names='$Your_Name', password ='$pass', county='$County', subcounty='$SubCounty', id_no='$id_no', kra_pin='$kra_no', occupation='$occupation' WHERE idusers='$claimant'";
											$result_rst = mysqli_query($dbc,$upsClaims);
											
											$upsClaimsCounty="UPDATE claims SET county='$County', Claimant='$c_name' WHERE idclaims='$claimant'";
											$result_rstCounty = mysqli_query($dbc,$upsClaimsCounty);
											
											$claimantsDetails="County : $County, Subcounty : $SubCounty, ID Number : $id_no, KRA PIN No : $kra_no, Occupation : $occupation";
											
											$sql="INSERT INTO audit (action,date_time, user, msg)
												VALUES('updating Claimant Mising Details - Claimant ID : $claimant($previousDetails)','$TimeAffected','$user_naa','$claimantsDetails')";
											$result = mysqli_query($dbc ,$sql);	
														
											if($result_rst){
												$totals = count($_FILES['file']['name']);
													if($totals > 0){
														echo $totals;
														for( $is=0 ; $is < $totals ; $is++ ) {												
															$file1Names=basename($_FILES['file']['name'][$is]);
															//$mimetype=@mime_content_type($file1Names);
															@$randomNumber1=rand(10, 2000).'.'.$file1Names;
															$Filenames1=$randomNumber1.''.$file1Names;
															$target_file1 = $uploads_dir . $randomNumber1;		
															$filetype=@strtolower(pathinfo($_FILES['file']['name'][$is], PATHINFO_EXTENSION));
															
															if(move_uploaded_file(str_replace("'","",$_FILES["file"]["tmp_name"][$is]), $target_file1)){ 
																chmod($target_file1, 0755);
																mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,Additional) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','Claimant KRA Pin','Claimant KRA Pin')");
																	if(mysqli_insert_id($dbc)){
																		$Kv++;
																		$Kv_items[] = mysqli_insert_id($dbc);  
																	}else{
																		echo "Error";
																	}																	
															}else{}
														}
													}
													
												if($acc=='CVO'){
													header("LOCATION:incidence_notices");
												}elseif($acc=='KWS Outpost'){
													header("LOCATION:incidence_notices");
												}elseif($acc=='Police Post'){
													$incidenceLink='police_incidence';
												}elseif($acc=='Crop Assessor'){
													$incidenceLink='cropassessor_incidence';
												}elseif($acc=='Doctor'){
													$incidenceLink='doctor_incidence';
												}elseif($acc=='Investigator'){
													$incidenceLink='investigator_incidence';
												}elseif($acc=='Loss Adjuster'){
													$incidenceLink='lossadjuster_incidence';
												}elseif($acc=='Paravet'){
													$incidenceLink='paravet_incidence';
												}else{
													$incidenceLink='MinsEstimates';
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
								
								$result="SELECT * from county order by county ASC";
								$queryscounty=mysqli_query($dbc,$result);
								?>
								<div class="text-center m-b-md" id="wizardControl">
									
								</div>
							<form action="UpdateClaimantDetails" method="post" enctype="multipart/form-data"> 
                                    <div class="row">
										<div class="form-group col-lg-6">
                                            <label>ID Number <span class="required">*</span></label>
                                            <input type='number' required class="form-control" name="id_no" value="<?php echo @$rwClaimant['id_no']; ?>" placeholder="ID Number">
                                        </div>
										<div class="form-group col-lg-6">
                                            <label>Claimant Name <span class="required">*</span></label>
                                            <input type='text' required class="form-control" name="c_name" value="<?php echo @$rwCla['Claimant']; ?>" placeholder="Claimant Name">
                                        </div>
										<div class="form-group col-lg-6">
                                            <label>Occupation </label>
                                            <input type='text' class="form-control" name="occupation" value="<?php echo @$rwClaimant['occupation']; ?>" placeholder="Occupation">
                                        </div>
										<div class="form-group col-lg-6">
                                            <label>KRA PIN Number </label>
                                            <input type="text" id="" class="form-control" name="kra_no" placeholder="KRA PIN Number">
                                        </div>
										<div class="form-group col-lg-6">
                                            <label>Claimant County <span class="required">*</span></label>
                                            <select class="form-control" name="County" required id="County">
												<option><?php echo @$rwClaimant['county']; ?></option>
												<?php
												while($county=mysqli_fetch_array($queryscounty,MYSQLI_ASSOC)){
												?>
													<option><?php echo $county['county']?></option>
												<?php
												} 
												?>
											</select>
                                        </div>
										<div class="form-group col-lg-6">
                                            <label>Claimant Sub County <span class="required">*</span></label>
                                             <select class="form-control select2" name='SubCounty' required id="SubCounty" >
													<option><?php echo @$rwClaimant['subcounty']; ?></option>
												</select>
                                        </div>
										
										<div class="form-group col-lg-12">
											<label>Upload KRA PIN for Next of Kin</label>
											<input type="file" name="file[]" id="file" accept="audio/*,video/*,image/*,pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
										</div>
                                    </div>
                                </div>
								<div class="text-right m-t-xs">
									<button type="submit" class="btn btn-success">Update</button>
									<input type="hidden" name="submitted" value="True">
									<input type="hidden" name="claimant" value="<?php echo $ClaimantBase;?>">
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