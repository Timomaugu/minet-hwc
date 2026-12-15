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
    <title>::: HWC | Assign :::</title>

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

$claim_id = @mysqli_real_escape_string($dbc,base64_decode($_REQUEST['case'])); 


$select_claims="SELECT * FROM claims WHERE idclaims='$claim_id'";
$checkquerys_claims=@mysqli_query($dbc,$select_claims);
$rw_Round_claims=@mysqli_fetch_array($checkquerys_claims,MYSQLI_ASSOC);
$category=@$rw_Round_claims['category'];
$exactlocation=@$rw_Round_claims['exactlocation'];
$policynumber=@$rw_Round_claims['policynumber'];
$Reporter_name=@$rw_Round_claims['Reporter_name'];
$datereported=@$rw_Round_claims['datereported'];
?>

<!-- Main Wrapper -->
<div id="wrapper">

    <div class="normalheader transition animated fadeIn">
        <div class="hpanel">
            <div class="panel-body">
                <a class="small-header-action" href="">
                    <div class="clip-header">
                        <i class="fa fa-arrow-up"></i>
                    </div>
                </a>

                <div id="hbreadcrumb" class="pull-left m-t-lg">
                    <div class="text-center m-b-md" id="wizardControl">
						<a class="btn btn-primary" href="MinsEstimates">All Claims</a>
						<a class="btn btn-success" href="">Assign Claim to CVO</a>						
					</div>
                </div>
            </div>
        </div>
    </div>


<div class="content animate-panel">

    <div class="row">		
        <div class="col-lg-12">
            <div class="hpanel">
                <div class="panel-heading">					 
                    <div class="panel-tools">
                        <a class="showhide"><i class="fa fa-chevron-up"></i></a>
                        <a class="closebox"><i class="fa fa-times"></i></a>
                    </div>
                    Assign Claim
                </div>
                <div class="panel-body">					
                    <div id="step1" class="p-m tab-pane active">
                        <div class="row">
                                <div class="col-lg-4 ">
                                    <i class="pe-7s-users fa-5x text-muted"></i>
                                    <p class="small m-t-md">
										Claim Details <br><br>	
									
										<b>Risk : </b><?php echo $rw_Round_claims['category']; ?><br>
										<b>County : </b><?php echo $rw_Round_claims['county']; ?><br>
										<b>Sub County : </b><?php echo $rw_Round_claims['subcounty']; ?><br>
										<b>Reported By : </b><?php echo strtoupper($rw_Round_claims['Claimant']); ?><br>
										<b>Date Reported : </b><?php echo $datereported; ?><br>
                                    </p>
                                </div>
                                <div class="col-lg-8">
								<?php
								use PHPMailer\PHPMailer\PHPMailer;
								use PHPMailer\PHPMailer\Exception;

								require 'D:\xampp\htdocs\Collaboration\vendor\phpmailer\phpmailer\src\Exception.php';
								require 'D:\xampp\htdocs\Collaboration\vendor\phpmailer\phpmailer\src\PHPMailer.php';
								require 'D:\xampp\htdocs\Collaboration\vendor\phpmailer\phpmailer\src\SMTP.php';

								@session_start();	
								$ipAddress = $_SERVER['REMOTE_ADDR'];

								date_default_timezone_set("Africa/Nairobi");
								$time_out=date('Y/m/d H:i:s');
								$TimeAffected=date('Y/m/d H:i:s');
								$Date=date('Y/m/d');
							
								include_once("ds/db_connect.php");	
								
								if(isset($_POST['submitted'])){							
									$cl=mysqli_real_escape_string($dbc,base64_decode($_POST['cl']));
									$claim_id_created=mysqli_real_escape_string($dbc,base64_decode($_POST['cl']));
									$staff=mysqli_real_escape_string($dbc,$_POST['staff']);
									$user_id_to_be_assigned=mysqli_real_escape_string($dbc,$_POST['staff']);
									$assigned_by=$user;
									
									$result_users_names="SELECT names,idusers,username from users WHERE idusers='$staff'";
									$querys_users_names=mysqli_query($dbc,$result_users_names);
									$rw_user_name=@mysqli_fetch_array($querys_users_names,MYSQLI_ASSOC);
									$claims_analyst_name=$rw_user_name['names'];
									$email_to=$rw_user_name['username'];
									
									$selectsCase="SELECT claim_id,claim_no FROM round_rob WHERE claim_id='$cl'";
									$queryssCase=@mysqli_query($dbc,$selectsCase);
									$nums=mysqli_num_rows($queryssCase);
									
									if($nums<1){
										$claim_no='Not Available';
										
										$insert="INSERT INTO round_rob(claim_id, status, user_assigned, date_assigned,assigned_by,claim_no)
											VALUE('$claim_id_created','ON','$user_id_to_be_assigned','$time_out','$assigned_by','$claim_no')";
										$query=@mysqli_query($dbc,$insert);	

										$insert_claims="UPDATE claims SET assigned_to='$staff', date_assigned='$time_out' WHERE idclaims='$cl'";
										$query_claims=@mysqli_query($dbc,$insert_claims);	
										
									}else{
										$rw_Round=@mysqli_fetch_array($queryssCase,MYSQLI_ASSOC);
										$claim_no=$rw_Round['claim_no'];
										
										$insert="UPDATE round_rob SET user_assigned='$staff' WHERE claim_id='$cl'";
										$query=@mysqli_query($dbc,$insert);

										$insert_claims="UPDATE claims SET assigned_to='$staff', date_assigned='$time_out' WHERE idclaims='$cl'";
										$query_claims=@mysqli_query($dbc,$insert_claims);											
									}
									
									if($query){										
										$selects_Case="SELECT Claimant,policynumber,category,county,subcounty FROM claims WHERE idclaims='$cl'";
										$queryss_Case=@mysqli_query($dbc,$selects_Case);
										$rw_R_ound=@mysqli_fetch_array($queryss_Case,MYSQLI_ASSOC);
										$Reporter_name=$rw_R_ound['Claimant'];
										$policynumber=$rw_R_ound['policynumber'];
										$category=$rw_R_ound['category'];
										$county=$rw_R_ound['county'];
										$subcounty=$rw_R_ound['subcounty'];
										
										
										$insert_prev_jobs="INSERT INTO assigned_history(assigned_to, job_assigned, date_assigned, assignment_by,prev_status,date_added)
											VALUE('$user_id_to_be_assigned','$claim_id_created','$time_out','$assigned_by','ON','$time_out')";
										$query_prev_jobs=@mysqli_query($dbc,$insert_prev_jobs);	
										
										if($query_prev_jobs){
											
											$sql="INSERT INTO audit (action,date_time, user)
												VALUES('Assigning staff ($claims_analyst_name) a claim (Claim Number : $claim_no ($cl))','$TimeAffected','$assigned_by')";
											$result = mysqli_query($dbc ,$sql);
											
											$mail = new PHPMailer(true);
											$to=$email_to;						
											require("smtp.php");
											$message2 = "Hi $claims_analyst_name, <br><br> You have been assigned a claim request as follows :<br><br> Claim Number : $cl <br>Risk : $category<br>Reported By : $Reporter_name<br>County : $county <br>Sub County : $subcounty<br><br>Kindly check Claims hub for more details.<br><br>Regards<br>Minet Claims Hub<br><br><br>Disclaimer
This email message, including any attachment(s), is intended only for the named recipient(s) and may contain confidential, proprietary or legally privileged information. Unauthorized individuals or entities are not permitted access to this information. Any dissemination, distribution, disclosure, or copying of this information is unauthorized and strictly prohibited. If you have received this message in error, please advise the sender by reply email, and delete this message and any attachments.
Here at Minet Kenya we care for your privacy. That is why we have taken appropriate measures to ensure that the data you have provided to us is always secure. If you have any questions related to GDPR compliance or data protection, please contact our Data Protection Officer. (Fred.Mburu@minet.co.ke)
On all services provided, Minet’s standard Terms & Conditions of Business, as amended from time to time, are applicable. These can be found at http://www.minet.com/kenya or will be sent to you upon request.
";
											$mail->WordWrap = 50;  
											$mail->IsHTML(true);                                  // set email format to HTML
											$mail->Subject = $category;
											$mail->Body    = $message2;
											$mail->AltBody = $message2;
											$mail->Send();	
											
											?>
												<div class="alert alert-success">
													<strong>info!</strong> Claim assigned to <?php echo $claims_analyst_name;?>
												</div>												
											<?php
											header('Refresh: 2; URL=MinsEstimates');	
										}
									}else{
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> We could not complete your request
											</div>
										<?php
									}
								}
								
								$result_users="SELECT names,idusers from users WHERE access IN ('Claim Analyst','CVO') ORDER by names ASC";
								$querys_users=mysqli_query($dbc,$result_users);
								?>
								
							<form name="" id="" action="assign_to_agent" method="post">
                                    <div class="row">										
                                        <div class="form-group col-lg-12">
                                            <label>Staff to be assigned a claim <span class="required">*</span></label>
											<select class="form-control" name="staff" required id="staff">
												<option></option>
												<?php
												while($county_users=mysqli_fetch_array($querys_users,MYSQLI_ASSOC)){
													?>
													<option value="<?php echo $county_users['idusers']?>"><?php echo $county_users['names']?></option>												
													<?php										 
												} 
												?>
											</select>
										</div>
                                    </div>
                                </div>
								<div class="text-right m-t-xs">
									<button type="submit" class="btn btn-success">Assign</button>
									<input type="hidden" name="cl" value="<?php echo base64_encode($claim_id);?>">
									<input type="hidden" name="submitted" value="True">
								</div>
							</form>	
						</div>							
                    </div>			
                </div>
            </div>
        </div>
    </div>
    </div>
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