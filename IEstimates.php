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
    <title>::: HWC Scheme Admin :::</title>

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
	<style>
			ul {
				padding: 0;
				list-style: none;				
			}
			ul li {
				display: inline-block;
				position: relative;
				line-height: 21px;
				text-align: left;
			}
			ul li a {
				display: block;
				padding: 8px 10px;
				color: #333;
				text-decoration: none;
			}
			ul li a:hover {
				color: #fff;
				background: #939393;
			}
			ul li ul.dropdown {
				min-width: 210px; /* Set width of the dropdown */
				background: #f2f2f2;
				display: none;
				position: absolute;
				z-index: 999;
				right: 0;
			}
			ul li:hover ul.dropdown {
				display: block; /* Display the dropdown */
			}
			ul li ul.dropdown li {
				display: block;
			}
		.link1{

		}		
			
		.button {
		  background-color: red; /* RED */
		  border: none;
		  color: white;
		  padding: 1px 20px;
		  text-align: center;
		  text-decoration: none;
		  display: inline-block;
		  font-size: 12px;
		}
		.buttonNotapproved{
		  background-color: red; /* RED */
		  border: none;
		  color: white;
		  padding: 1px 10px;
		  text-align: center;
		  text-decoration: none;
		  display: inline-block;
		  font-size: 12px;
		}
		.buttonComplete {
		  background-color: #339900; 
		  border: none;
		  color: white;
		  padding: 1px 20px;
		  text-align: center;
		  text-decoration: none;
		  display: inline-block;
		  font-size: 12px;
		}
		.buttonApproved{
		  background-color: #339900; 
		  border: none;
		  color: white;
		  padding: 1px 20px;
		  text-align: center;
		  text-decoration: none;
		  display: inline-block;
		  font-size: 12px;
		}
		.buttoninprogress {
		  background-color: #ff9966; /* Green */
		  border: none;
		  color: white;
		  padding: 1px 20px;
		  text-align: center;
		  text-decoration: none;
		  display: inline-block;
		  font-size: 12px;
		}
		.buttonreported {
		  background-color: #FCFBFB; /* Green */
		  border: none;
		  color: black;
		  padding: 1px 20px;
		  text-align: center;
		  text-decoration: none;
		  display: inline-block;
		  font-size: 12px;
		}
		
		[data-href] { cursor: pointer; }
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
<?php require('leftmenu.php');

$msg=@mysqli_real_escape_string($dbc,$_REQUEST['msg']); 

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

                <div id="hbreadcrumb" class="pull-right m-t-lg">
                    <ol class="hbreadcrumb breadcrumb">
                        <li><a href="">Dashboard</a></li>
                        <li>
                            <span>Incidence</span>
                        </li>
                        <li class="active">
                            <span>Incident Estimates</span>
                        </li>
                    </ol>
                </div>
                <h2 class="font-light m-b-xs">
                   Per Broker Incident Estimates
                </h2>
                <small>Estimates</small>
            </div>
        </div>
    </div>


<div class="content animate-panel">
<?php
$selectIncidents="SELECT * FROM claims WHERE assigned_to IS NULL AND paid IS NULL";
$querysIncidents=@mysqli_query($dbc,$selectIncidents);

if(!empty($msg)){	
	?>
	<div class="alert alert-warning alert-dismissible">
			<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
			<h4><i class="icon fa fa-warning"></i> Error!</h4>
				<?php
				echo $msg;
				?>
		</div>
	<?php
}

?>

    <div class="row">		
        <div class="col-lg-12">
            <div class="hpanel">
                <div class="panel-heading">
                    <div class="panel-tools">
                        <a class="showhide"><i class="fa fa-chevron-up"></i></a>
                        <a class="closebox"><i class="fa fa-times"></i></a>
                    </div>
                    All Cases
                </div>
                <div class="panel-body">
					
                    <table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                        <thead>
                        <tr>
                            <th>Claim No</th>
                            <th>Category</th>
							<th>Date Reported</th>
                            <th>Name</th>
                            <th>Sub-County</th>
                            <th>Exact Location</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                        </thead>
							<?php
							
								while($rw=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC)){
								$category=$rw['category'];								
								$status=$rw['status'];
								$Claimant=$rw['idclaims'];
								
								//Update received
								$select_Incidents="SELECT * FROM claims WHERE claim_exported IS NULL AND cvo ='1' AND kws='1' AND policynumber IS NULL AND idclaims='$Claimant'";
								$querys_Incidents=mysqli_query($dbc,$select_Incidents);
								$numsSub=mysqli_num_rows($querys_Incidents);
									
								if($numsSub > 0){
									$rw_data=@mysqli_fetch_array($querys_Incidents,MYSQLI_ASSOC);
									$claim_no='MINET_CLAIM_'.$rw_data['idclaims'];
									$idclaims=$rw_data['idclaims'];
									
									$claimsUpdate="UPDATE claims SET policynumber='$claim_no', claim_exported='1' WHERE idclaims='$idclaims'";
									$queryUpdate=mysqli_query($dbc,$claimsUpdate);									
								}														
								
								if($status=='Declined'){
									$class='button';
									$name='Declined';
								}else{
									$Checkcomplete="SELECT kws,police,category,cvo,doctor,cropassessor,lossadjuster,investigator,paravet FROM claims WHERE idclaims='$Claimant'";
									$queryssCaseSubComplete=@mysqli_query($dbc,$Checkcomplete);
									$rwClaimantComplete=@mysqli_fetch_array($queryssCaseSubComplete,MYSQLI_ASSOC);
									$cropassessor=$rwClaimantComplete['cropassessor'];
									$lossadjuster=$rwClaimantComplete['lossadjuster'];
									$investigator=$rwClaimantComplete['investigator'];
									$paravet=$rwClaimantComplete['paravet'];
									$doctor=$rwClaimantComplete['doctor'];
									$cvo=$rwClaimantComplete['cvo'];
									$police=$rwClaimantComplete['police'];
									$category=$rwClaimantComplete['category'];
									$kws=$rwClaimantComplete['kws'];
									
									$select_Incidents_claims="SELECT * FROM claims_paid WHERE Claim_ID='$Claimant'";
									$querys_Incidents_claims=mysqli_query($dbc,$select_Incidents_claims);
									$numsSub_claims=mysqli_num_rows($querys_Incidents_claims);
									
									if($numsSub_claims > 0){
										$paid_status="Paid";
									}else{
										$paid_status="Not Paid";
									}
									
									if($status !='Reported'){
										$class='buttonComplete';
										$name=$status;	
										$inState='Verified';	
									}else{
										if($kws==1){
											$inState='Verified';
											$classapp='buttonApproved';										
											if($category=='Death'){
												if($cvo =='1' AND $investigator =='1' AND $doctor =='1' AND $police=='1'){
													$class='buttonComplete';
													$name='Reports Complete';
												}elseif($cvo =='1' OR $investigator =='1' OR $doctor =='1' OR $police=='1'){
													$class='buttoninprogress';
													$name='In Progress';
												}else{
													$class='buttonreported';
													$name='Claim Reported';
												}
											}										
											if($category=='Crop Damage'){
												if($cvo =='1' AND $investigator =='1' AND $lossadjuster =='1' AND $cropassessor=='1'){
													$class='buttonComplete';
													$name='Reports Complete';
												}elseif($cvo =='1' OR $investigator =='1' OR $lossadjuster =='1' OR $cropassessor=='1'){
													$class='buttoninprogress';
													$name='In Progress';
												}else{
													$class='buttonreported';
													$name='Claim Reported';
												}
											}										
											if($category=='Property Damage'){
												if($cvo =='1' AND $lossadjuster =='1' AND $investigator =='1'){
													$class='buttonComplete';
													$name='Reports Complete';
												}elseif($cvo =='1' OR $lossadjuster =='1' OR $investigator =='1'){
													$class='buttoninprogress';
													$name='In Progress';
												}else{
													$class='buttonreported';
													$name='Claim Reported';
												}
											}
											if($category=='Livestock'){
												if($cvo =='1' AND $investigator =='1' AND $paravet =='1' AND $lossadjuster=='1'){
													$class='buttonComplete';
													$name='Reports Complete';
												}elseif($cvo =='1' OR $investigator =='1' OR $paravet =='1' OR $lossadjuster=='1'){
													$class='buttoninprogress';
													$name='In Progress';
												}else{
													$class='buttonreported';
													$name='Claim Reported';
												}
											}
											if($category=='Injury'){
												if($cvo =='1' AND $investigator =='1' AND $doctor =='1'){
													$class='buttonComplete';
													$name='Reports Complete';
												}elseif($cvo =='1' OR $investigator =='1' OR $doctor =='1'){
													$class='buttoninprogress';
													$name='In Progress';
												}else{
													$class='buttonreported';
													$name='Claim Reported';
												}
											}										
										}else{
											$inState='NOT Verified';
											$classappnot='buttonNotapproved';
											if($category=='Death'){
												if($cvo =='1' AND $investigator =='1' AND $doctor =='1' AND $police=='1'){
													$class='buttonComplete';
													$name='Reports Complete';
												}elseif($cvo =='1' OR $investigator =='1' OR $doctor =='1' OR $police=='1'){
													$class='buttoninprogress';
													$name='In Progress';
												}else{
													$class='buttonreported';
													$name='Claim Reported';
												}
											}										
											if($category=='Crop Damage'){
												if($cvo =='1' AND $investigator =='1' AND $lossadjuster =='1' AND $cropassessor=='1'){
													$class='buttonComplete';
													$name='Reports Complete';
												}elseif($cvo =='1' OR $investigator =='1' OR $lossadjuster =='1' OR $cropassessor=='1'){
													$class='buttoninprogress';
													$name='In Progress';
												}else{
													$class='buttonreported';
													$name='Claim Reported';
												}
											}										
											if($category=='Property Damage'){
												if($cvo =='1' AND $lossadjuster =='1' AND $investigator =='1'){
													$class='buttonComplete';
													$name='Reports Complete';
												}elseif($cvo =='1' OR $lossadjuster =='1' OR $investigator =='1'){
													$class='buttoninprogress';
													$name='In Progress';
												}else{
													$class='buttonreported';
													$name='Claim Reported';
												}
											}
											if($category=='Livestock'){
												if($cvo =='1' AND $investigator =='1' AND $paravet =='1' AND $lossadjuster=='1'){
													$class='buttonComplete';
													$name='Reports Complete';
												}elseif($cvo =='1' OR $investigator =='1' OR $paravet =='1' OR $lossadjuster=='1'){
													$class='buttoninprogress';
													$name='In Progress';
												}else{
													$class='buttonreported';
													$name='Claim Reported';
												}
											}
											if($category=='Injury'){
												if($cvo =='1' AND $investigator =='1' AND $doctor =='1'){
													$class='buttonComplete';
													$name='Reports Complete';
												}elseif($cvo =='1' OR $investigator =='1' OR $doctor =='1'){
													$class='buttoninprogress';
													$name='In Progress';
												}else{
													$class='buttonreported';
													$name='Claim Reported';
												}
											}
										}										
									}
								}
								
								if($category=='Injury'){
									$link='EInjury';
								}elseif($category=='Death'){
									$link='EDeath';
								}elseif($category=='Livestock'){
									$link='ELivestock';
								}elseif($category=='Crop Damage'){
									$link='ECDamage';
								}elseif($category=='Property Damage'){
									$link='EPDamage';
								}							
								
								if($category=='Injury'){
									$Plink='PClaimInjury';
								}elseif($category=='Death'){
									$Plink='PClaimDeath';
								}elseif($category=='Livestock'){
									$Plink='PClaimLivestock';
								}elseif($category=='Crop Damage'){
									$Plink='PClaimCDamage';
								}elseif($category=='Property Damage'){
									$Plink='PClaimPDamage';
								}
								
								/*
								if($category=='Injury'){
									$Ilink='PCaseInjury';
								}elseif($category=='Death'){
									$Ilink='PCaseDeath';
								}elseif($category=='Livestock'){
									$Ilink='PCaseLivestock';
								}elseif($category=='Crop Damage'){
									$Ilink='PCaseCDamage';
								}elseif($category=='Property Damage'){
									$Ilink='PCasePDamage';
								}
								
								if($category=='Injury'){
									$ICElink='CEInjury';
								}elseif($category=='Death'){
									$ICElink='CEDeath';
								}elseif($category=='Livestock'){
									$ICElink='CELivestock';
								}elseif($category=='Crop Damage'){
									$ICElink='CECDamage';
								}elseif($category=='Property Damage'){
									$ICElink='CEPDamage';
								}
								*/
							?>
						<tr onclick="window.location='Claim_Details?case=<?php echo base64_encode($rw['idclaims']);?>';"> 
                            <th><?php echo @$rw['policynumber'];?></th>
                            <th><?php echo @$rw['category'];?></th>
							<th><?php echo $rw['datereported'];?></th> 
							<th><?php echo @$rw['Claimant'];?></th> 
                            <th><?php echo @$rw['subcounty'];?></th>
                            <th><?php echo @$rw['exactlocation'];?></th>
                            <th><?php echo $rw['paid'];?></th>
                            <th><div class="<?php if(@$inState=='Verified'){ echo @$classapp;}else{echo @$classappnot;}?>"> <?php echo 'KWS '.@$inState;?></div><div class="<?php echo @$class;?>"><?php echo @$name.', '.@$paid_status;?></div></th>
							<td>
							<?php
							if($numsEdit>0){
							?>
								<ul>      
									<li>
										<a href="#" class="buttonaction"><i class="fa fa-cogs" aria-hidden="true" style="color:white" ></i> Action </a>
										<?php
										if($inState=='Verified'){
											if($rw['category']=='Death' AND $police !='1'){
												?>
												<ul class="dropdown">
													<li><a href="UpdatePolice?Case=<?php echo base64_encode($rw['idclaims']);?>"><i class="fa fa-check-circle" style="color:red"></i> No Police Report. Kindly update </a></li>
												</ul>
												<?php
											}else{
											?>
											<ul class="dropdown">
												<li><a href="<?php echo $link;?>?case=<?php echo base64_encode($rw['idclaims']);?>"><i class="fa fa-check-circle" style="color:red"></i> Broker Incident Estimate</a></li>												
												<li><a href="<?php echo $Plink;?>?case=<?php echo base64_encode($rw['idclaims']);?>"><i class="pe-7s-cash" style="color:red"></i> Actual Claims Paid</a></li>
												<!--<li><a href="<?php //echo $Ilink;?>?case=<?php //echo base64_encode($rw['idclaims']);?>"><i class="fa fa-user" style="color:red"></i> Individual Claimant Per Case</a></li>-->
												<!--<li><a href="<?php //echo $ICElink;?>?case=<?php //echo base64_encode($rw['idclaims']);?>"><i class="fa fa-university" style="color:red"></i> Insurer Claim Estimates</a></li>-->
											</ul>
											<?php
											}
										}else{
											?>
											<ul class="dropdown">
												<li><a href=""><i class="fa fa-check-circle" style="color:red"></i> KWS need to verify the Calim</a></li>
											</ul>
											<?php											
										}
										?>
									</li>
								</ul>
							<?php
							}
							?>
							</td>
							<td>
							<?php
								if($status !='Verified'){
									if($category=='Injury' OR $category=='Death'){
										?>
											<a href="verify_claim?case=<?php echo base64_encode($rw['idclaims']);?>"><i class="fa fa-check" style="color:red"></i> Verify </a>
										<?php
									}									
								}
							?>								
							</td>
							<td>
								<a href="assign_to_agent?case=<?php echo base64_encode($rw['idclaims']);?>"><i class="fa fa-sign-in" style="color:green"></i> Assign </a>
							</td>
                        </tr>
							<?php
							}
							?>
                          
                    </table>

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