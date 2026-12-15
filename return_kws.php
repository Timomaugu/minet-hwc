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
    <title>::: Return Claim to KWS | HWC :::</title>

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
                    <h4>Return Claim</h4>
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
				
				
				if($num_count_data > 0){
					?>
						<div class="alert alert-danger alert-dismissible">
							<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
							<h4><i class="icon fa fa-alert"></i> Alert !</h4> Claim is past Reversal stage									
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
																		
									$comments=mysqli_real_escape_string($dbc,$_POST['comments']);
									$types=@mysqli_real_escape_string($dbc,$_POST['types']);
									$claimant=mysqli_real_escape_string($dbc,base64_decode($_POST['claimant']));									
																			
									$sub='Witnesses Uploads';
									$Kv=0;
																		
									if(empty($comments)){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> Comments are required   
											</div>
										<?php
									}else{	
										
										$selectSP="SELECT idclaims, status, category, county FROM claims WHERE idclaims='$claimant' AND category='$types'";
										$querys_SP=@mysqli_query($dbc,$selectSP);
										$Nums_SP=@mysqli_num_rows($querys_SP);
											
										if($Nums_SP>0){	
											$rwCla=@mysqli_fetch_array($querys_SP,MYSQLI_ASSOC);
											$status=@$rwCla['status'];
											$county=@strtolower($rwCla['county']);
											$category=@strtolower($rwCla['category']);
											
											if($category=='death' OR $category=='injury'){
												$upd_claim_status='Approved';
											}else{
												if($county=='narok' OR $county=='kajiado' OR $county=='meru'){
													$upd_claim_status='CVO Completed';
												}else{
													$upd_claim_status='Checklist Submitted';
												}
											}
				
											$selectSP_Kws="SELECT idkws_form_report FROM kws_form_report WHERE claim_id='$claimant'";
											$querys_SP_kws=@mysqli_query($dbc,$selectSP_Kws);
											$Nums_SP_kws =@mysqli_num_rows($querys_SP_kws);
											
											if($Nums_SP_kws > 0){
												$sql_Incidence_copy="INSERT INTO kws_form_report_return SELECT * FROM kws_form_report WHERE claim_id='$claimant'";
												$result_Incidence_copy = mysqli_query($dbc ,$sql_Incidence_copy);
												
												if($result_Incidence_copy){
													$select_del="DELETE FROM kws_form_report WHERE claim_id='$claimant'";
													$querys_del=@mysqli_query($dbc,$select_del);
											
													$sql_Incidence_update="UPDATE claims SET status='$upd_claim_status' WHERE idclaims='$claimant' AND category='$types'";
													$result_Incidence_Edits = mysqli_query($dbc ,$sql_Incidence_update);
													
													if($result_Incidence_Edits){
														$sql="INSERT INTO audit (action,date_time, user, claim_id)
															VALUES('Reverting Claim $types, Claim ID : $claimant back to KWS','$TimeAffected','$user_naa', '$claimant')";
														$result = mysqli_query($dbc ,$sql);
																	
														?>
															<div class="alert alert-success">
																<strong>Alert!</strong> Request Sent back to KWS for approvals 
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
															<strong>Alert!</strong> Backup Failed
														</div>
													<?php
												}
											}else{
												?>
													<div class="alert alert-danger">
														<strong>Alert!</strong> KWS are yet to finalise with the Claim 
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
							?>						
							<form action="return_kws.php" method="POST" enctype="multipart/form-data"> 
                                    <div class="row">										
										<div class="form-group col-lg-12">
                                            <label>Reason(s) for your action<span class="required">*</span></label>
                                            <textarea required id="" class="form-control" name="comments" placeholder="Reason(s) for your action"><?php echo @$rwrst['comments']; ?></textarea>
                                        </div>										
                                    </div>
                                </div>
								<div class="text-right m-t-xs">
									<button type="submit" class="btn btn-success">Return to KWS</button>
									<input type="hidden" name="submitted" value="True">
									<input type="hidden" name="claimant" value="<?php echo $ClaimantBase;?>">
									<input type="hidden" name="types" value="<?php echo $type;?>">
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