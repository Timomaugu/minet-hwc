<?php
include_once("config/SchemeAdmin.php");
?>
<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Page title -->
    <title>::: Injury Claim Estimate Per Incident :::</title>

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
                    Total Agregate Injury Claim Estimate, per Incident
                </div>
				<?php
				$Claimants=mysqli_real_escape_string($dbc,base64_decode($_REQUEST['case'])); 
				$ClaimantBases=mysqli_real_escape_string($dbc,$_REQUEST['case']); 
				
				if(empty($Claimants)){
					$Claimant=$_SESSION['Claimants'];
					$ClaimantBase=$_SESSION['ClaimantBase'];
				}else{
					$Claimant=$Claimants;
					$ClaimantBase=$ClaimantBases;
					
					$_SESSION['Claimants']=$Claimants;
					$_SESSION['ClaimantBase']=$ClaimantBases;
				}
				
				$selectCla="SELECT cellphone, category, county, subcounty, exactlocation FROM claims WHERE idclaims='$Claimant'";
				$querysCla=@mysqli_query($dbc,$selectCla);
				$rwCla=@mysqli_fetch_array($querysCla,MYSQLI_ASSOC);
				$idusers=@$rwCla['cellphone'];
				$category=@$rwCla['category'];
				
				$selectClaimant="SELECT sublocation,subcounty,county,phonenumber,id_no,occupation,names FROM users WHERE phonenumber='$idusers'";
				$querysClaimant=@mysqli_query($dbc,$selectClaimant);
				$numrowsClaimant=mysqli_num_rows($querysClaimant);
				$rwClaimant=@mysqli_fetch_array($querysClaimant,MYSQLI_ASSOC);
				$claimant_name=$rwClaimant['names'];
				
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
											<td><?php echo $rwCla['county'];?></td>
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

									$Funeral_amount=@mysqli_real_escape_string($dbc,$_POST['Funeral_amount']);
									$medical_amount=mysqli_real_escape_string($dbc,$_POST['medical_amount']);
									$ttd_amount=mysqli_real_escape_string($dbc,$_POST['ttd_amount']);
									$ptd_amount=mysqli_real_escape_string($dbc,$_POST['ptd_amount']);
									$name_of_Claimant=mysqli_real_escape_string($dbc,$_POST['name_of_Claimant']);
									$claimant=mysqli_real_escape_string($dbc,base64_decode($_POST['claimant']));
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
																		
									if(empty($name_of_Claimant)){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> Name of Claimant is required   
											</div>
										<?php
									}elseif(empty($medical_amount) or $medical_amount > 150000){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> Kindly add provide medical amount of less than Kshs 150,000  
											</div>
										<?php
									}elseif(empty($ttd_amount) or $ttd_amount > 162000){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> Kindly add provide TTD amount of less than Kshs 162,000  
											</div>
										<?php
									}elseif(empty($ptd_amount) or $ptd_amount > 3000000){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> Kindly add provide PTD amount of less than Kshs 3,000,000  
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
											$medical=$medical_amount;									
											$ttd=$ttd_amount;									
											$ptd=$ptd_amount;									
											$Funeral=(float)$Funeral_amount;
										
											$selectEstimates="SELECT Funeral_amount,medical_amount,ttd_amount,ptd_amount FROM incidentestimate WHERE Claim_ID='$claimant' AND status IS NULL";
											$querysEstimates=@mysqli_query($dbc,$selectEstimates);
											while($rwEstimates=@mysqli_fetch_array($querysEstimates,MYSQLI_ASSOC)){										
												$Funeral+=(float)$rwEstimates['Funeral_amount'];
												$ptd+=(float)$rwEstimates['ptd_amount'];
												$ttd+=(float)$rwEstimates['ttd_amount'];
												$medical+=(float)$rwEstimates['medical_amount'];
											}
											
											$claimed_amount=$ptd+$ttd+$medical;
											
											if($ptd > 3000000){
												?>
													<div class="alert alert-danger">
														<strong>Alert!</strong> PTD amount is over Kshs 3,000,000. Remaining <?php echo 'Kshs '.number_format((3000000-$ptd+$ptd_amount),2);?> 
													</div>
												<?php
											}elseif($ttd > 162000){
												?>
													<div class="alert alert-danger">
														<strong>Alert!</strong> TTD amount is over Kshs 162,000. Remaining <?php echo 'Kshs '.number_format((162000-$ttd+$ttd_amount),2);?> 
													</div>
												<?php
											}elseif($medical > 150000){
												?>
													<div class="alert alert-danger">
														<strong>Alert!</strong> Medical amount is over Kshs 150,000. Remaining <?php echo 'Kshs '.number_format((150000-$medical+$medical_amount),2);?>  
													</div>
												<?php
											}else{
												$sql_Incidence_Report="INSERT INTO incidentestimate (Funeral_amount,medical_amount,ttd_amount,ptd_amount,claimed_amount,name_of_Claimant,Claim_ID,added_by,date_added)
													VALUES('$Funeral_amount','$medical_amount','$ttd_amount','$ptd_amount','$claimed_amount','$name_of_Claimant','$claimant','$user_naa','$TimeAffected')";
												$result_Incidence_Report = mysqli_query($dbc ,$sql_Incidence_Report);
												
												if($result_Incidence_Report){
													$totals = count($_FILES['file']['name']);
													
													for( $is=0 ; $is < $totals ; $is++ ) {												
														$file1Names=basename($_FILES['file']['name'][$is]);
														//$mimetype=mime_content_type($file1Names);
														@$randomNumber1=rand(10, 2000).'.'.$file1Names;
														$Filenames1=$randomNumber1.''.$file1Names;
														$target_file1 = $uploads_dir . $randomNumber1;		
														$filetype=@strtolower(pathinfo($_FILES['file']['name'][$is], PATHINFO_EXTENSION));
														
														if(move_uploaded_file(str_replace("'","",$_FILES["file"]["tmp_name"][$is]), $target_file1)){ 
															chmod($target_file1, 0755);
															mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','Broker - Injury Estimate')");
																if(mysqli_insert_id($dbc)){
																	$Kv++;
																	$Kv_items[] = mysqli_insert_id($dbc);  
																}else{
																	echo "Error";
																}																	
														}else{
															
														}
													}
													
													$sql="INSERT INTO audit (action,date_time, user, msg)
														VALUES('Updating per Broker incident Estimates, Injury - Claim ID : $claimant','$TimeAffected','$user_naa','Claimant $name_of_Claimant')";
													$result = mysqli_query($dbc ,$sql);
														?>
															<div class="alert alert-success">
																<strong>infor!</strong> Claimant added
															</div>
														<?php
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
								
							<form action="EInjury" method="post" enctype="multipart/form-data"> 
                                    <div class="row">
										<div class="form-group col-lg-6">
                                            <label>Name of Claimant<span class="required">*</span></label>
											<input type='text' required class="form-control" name="name_of_Claimant" value="<?php echo @$claimant_name; ?>" placeholder="Name of Claimant">
										</div>
										<div class="form-group col-lg-6">
                                            <label>PTD<span class="required">*</span></label>
											<input type='number' min=0 max=3000000 required class="form-control" name="ptd_amount" value="<?php echo @$_POST['ptd_amount']; ?>" placeholder="PTD">
										</div>
										<div class="form-group col-lg-6">
                                            <label>TTD<span class="required">*</span></label>
											<input type='number' min=0 max=162000 required class="form-control" name="ttd_amount" value="<?php echo @$_POST['ttd_amount']; ?>" placeholder="TTD">
										</div>
										<div class="form-group col-lg-6">
                                            <label>Medical<span class="required">*</span></label>
											<input type='number' min=0 max=150000 required class="form-control" name="medical_amount" value="<?php echo @$_POST['medical_amount']; ?>" placeholder="Medical">
										</div>
										<!--
										<div class="form-group col-lg-6">
                                            <label>Funeral Expenses<span class="required">*</span></label>
											<input type='number' min=0 max=150000 required class="form-control" name="Funeral_amount" value="<?php //echo @$_POST['Funeral_amount']; ?>" placeholder="Funeral Expenses">
										</div>
										-->
										<div class="form-group col-lg-12">
											<label>Select files to upload</label>
											<input type="file" name="file[]" id="file" accept="audio/*,video/*,image/*,pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
										</div>
                                    </div>
                                </div>
								<div class="text-right m-t-xs">
									<a class="btn btn-danger" href='Claim_Details?case=<?php echo  base64_encode($ClaimantBase);?>'> Claim details</a>
									<button type="submit" class="btn btn-success">Update</button>
									<input type="hidden" name="submitted" value="True">
									<input type="hidden" name="claimant" value="<?php echo $ClaimantBase;?>">
								</div>
							</form>	
						</div>							
                    </div>
		<?php
		$ClaimantBase_=base64_decode($ClaimantBase);
		$selectIncidents="SELECT * FROM incidentestimate WHERE Claim_ID='$ClaimantBase_' AND status IS NULL";
		$querysIncidents=@mysqli_query($dbc,$selectIncidents);	 
		?>
            <div class="hpanel">
                 <div class="panel-body">					
                    <table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                        <thead>
                        <tr>
                            <th>Claimant</th>
                            <th>Claimed Amount</th>
                            <th>PTD</th>
                            <th>TTD</th>
							<th>Medical</th>                                                       
							<th>Funeral Expenses</th>
							<th></th>
                        </tr>
                        </thead>
							<?php
								while($rw=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC)){									
							?>
						<tr>
                            <th><?php echo $rw['name_of_Claimant'];?></th>
							<th><?php echo 'Kshs '.number_format($rw['claimed_amount'],2);?></th>					
							<th><?php echo 'Kshs '.number_format((float)$rw['ptd_amount'],2);?></th> 					
							<th><?php echo 'Kshs '.number_format((float)$rw['ttd_amount'],2);?></th> 					
							<th><?php echo 'Kshs '.number_format((float)$rw['medical_amount'],2);?></th> 					
							<th><?php echo 'Kshs '.number_format((float)$rw['Funeral_amount'],2);?></th> 					
                            <th><a href='DeleIncidence?cl=<?php echo base64_encode($rw['idIncidentEstimate']);?>&cls=<?php echo base64_encode($rw['Claim_ID']);?>' onclick="return confirm('Are you sure you want to REMOVE selected Record Claimant : <?php echo $rw['name_of_Claimant'];?>?');" ><i class="fa fa-trash" aria-hidden="true"></i> Remove Record</th> 
                        </tr>
							<?php
							}
							?>
                          
                    </table>
					<a class="btn btn-danger" href='gen_invoice?case=<?php echo  base64_encode($ClaimantBase);?>'> Generate Invoice</a>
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