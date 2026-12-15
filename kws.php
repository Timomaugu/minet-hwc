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
    <title>::: HWC KWS Outpost :::</title>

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
                            <span>KWS</span>
                        </li>
                    </ol>
                </div>
                <h2 class="font-light m-b-xs">
                    Claims reported
                </h2>
                <small>Cases reported</small>
            </div>
        </div>
    </div>


<div class="content animate-panel">
<?php
$Sublocation=$subsEC;
$county=$client_county;


if(empty($county)){
    ?>
    <script>
    alert("County Missing");
    </script>
    <?php
}else{

	if(isset($_POST['submitted'])){								
		$seach_for=mysqli_real_escape_string($dbc,$_POST['seach_for']);
		
		if(strtolower($user_naa)=='watsonkws@test.com'){
			$selectIncidents="SELECT * FROM claims WHERE status NOT IN ('kws rejected','declined','Rejected','Declined','closed','Approved By CFO','Approved By PS','Approved By AIE','KWS Verified') AND (claimant like '%$seach_for%' OR cellphone like '%$seach_for%' OR id_no like '%$seach_for%' OR county like '%$seach_for%' OR subcounty like '%$seach_for%' OR category like '%$seach_for%') ORDER BY idclaims ASC LIMIT 999";
		}else{
			$selectIncidents="SELECT * FROM claims WHERE status NOT IN ('kws rejected','declined','Rejected','Declined','closed','Approved By CFO','Approved By PS','Approved By AIE','KWS Verified') AND county IN ('$county') AND (Claimant like '%$seach_for%' OR cellphone like '%$seach_for%' OR id_no like '%$seach_for%' OR county like '%$seach_for%' OR subcounty like '%$seach_for%' OR category like '%$seach_for%') ORDER BY idclaims ASC LIMIT 999";
		}
		
		
		$querysIncidents=@mysqli_query($dbc,$selectIncidents);
		
		$sql ="SELECT DATE_FORMAT(datereported,'%Y-%m-01')as Dates,count(*)as items FROM claims WHERE status NOT IN ('kws rejected','declined','Rejected','Declined','closed','Approved By CFO','Approved By PS','Approved By AIE','KWS Verified') AND county IN ('$county') AND (Claimant like '%$seach_for%' OR cellphone like '%$seach_for%' OR id_no like '%$seach_for%' OR county like '%$seach_for%' OR subcounty like '%$seach_for%' OR category like '%$seach_for%') GROUP BY DATE_FORMAT(datereported,'%Y-%m-01') ORDER BY Dates DESC";
		$result = mysqli_query($dbc,$sql) ;

		while ($row = mysqli_fetch_array($result)) { 
			$productnames[]  = date("Y-m",strtotime($row['Dates']));
			$saless[] = $row['items'];
		} 
	}else{
		if(strtolower($user_naa)=='watsonkws@test.com'){
			$selectIncidents="SELECT * FROM claims WHERE status NOT IN ('kws rejected','declined','Rejected','closed','Approved By CFO','Approved By PS','Approved By AIE','KWS Verified') ORDER BY idclaims ASC LIMIT 10000";
		}else{
			$selectIncidents="SELECT * FROM claims WHERE status NOT IN ('kws rejected','declined','Rejected','Declined','closed','Approved By CFO','Approved By PS','Approved By AIE','KWS Verified') AND county IN ('$county') ORDER BY idclaims ASC LIMIT 10000";
		}
		$querysIncidents=@mysqli_query($dbc,$selectIncidents);

		$sql ="SELECT DATE_FORMAT(datereported,'%Y-%m-01')as Dates,count(*)as items FROM claims WHERE status NOT IN ('kws rejected','declined','Rejected','Declined','closed','Approved By CFO','Approved By PS','Approved By AIE','KWS Verified') AND county IN ('$county') GROUP BY DATE_FORMAT(datereported,'%Y-%m-01') ORDER BY Dates DESC";
		$result = mysqli_query($dbc,$sql) ;

		while ($row = mysqli_fetch_array($result)) { 
			$productnames[]  = date("Y-m",strtotime($row['Dates']));
			$saless[] = $row['items'];
		} 		
	}
	
	//echo $selectIncidents;
?>

    <div class="row">
		<?php
		if(isset($_POST['submitted'])){	}else{
		
		?>
		<div class="col-lg-12">
			<div class="hpanel">
				<div class="panel-heading">
					<div class="panel-tools">
						<a class="showhide"><i class="fa fa-chevron-up"></i></a>
						<a class="closebox"><i class="fa fa-times"></i></a>
					</div>
					Claims Reported in <?php echo $county; ?> county
				</div>
				<div class="panel-body">
					<div>
						<canvas id="lineOptions" height="60"></canvas>
					</div>
				</div>
			</div>
		</div>
		<?php
		}
		?>
		<div class="col-lg-12">
			<div class="hpanel">
				<div class="panel-heading">
					<div class="panel-tools">
						<a class="showhide"><i class="fa fa-chevron-up"></i></a>
						<a class="closebox"><i class="fa fa-times"></i></a>
					</div>
					Search Claim
				</div>
				<div class="row">		
					<div class="col-lg-12">
						 <div class="panel-body">	
							<div class="hpanel">
								<div class="col-lg-12">
									<form name="" id="" action="kws" method="post">
										<div class="row">
											<div class="row">
												<div id='conceal-note' class="form-group col-lg-12">
													<label>Search for Claimant Name, Phone Number, ID Number, County, Sub County or Category <span class="required">*</span></label>
													<input type="text" required id="" class="form-control" name="seach_for" />
												</div>
											</div>
										</div>
										<div class="text-center m-t-xs">
											<button type="submit" class="btn btn-success">Search Claim</button>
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
		
        <div class="col-lg-12">
            <div class="hpanel">
               
                <div class="panel-body">
					
                    <table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                        <thead>
                        <tr>
                            <th></th>
							<th>Category</th>
                            <th>Name</th>
							<th>Incidence Date</th>
                            <th>Phone No</th>
                            <th>County</th>
                            <th>Sub-County</th>
                            <th>Exact Location</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                        </thead>
							<?php
								while($rw=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC)){
									$status=str_replace('Finance','AIE 2nd Approver',$rw['status']);;
									$Claimant=$rw['idclaims'];
									$category=$rw['category'];
									
									$select_Claim_ver="SELECT claim_id FROM kws_form_report WHERE claim_id='$Claimant'";
									$querys_Claim_ver=@mysqli_query($dbc,$select_Claim_ver);
									$count_nums_ver=mysqli_num_rows($querys_Claim_ver);
									
									if($count_nums_ver > 0){
										$status='KWS Verified';
									}else{										
										if(strtolower($category)=='crop damage'){
											$link="kws_ver.php?Case=".base64_encode($rw['idclaims'])."&c=".base64_encode($rw['category']);
										}elseif(strtolower($category)=='death'){
											$link="kws_ver.php?Case=".base64_encode($rw['idclaims'])."&c=".base64_encode($rw['category']);
										}elseif(strtolower($category)=='injury'){
											$link="kws_ver.php?Case=".base64_encode($rw['idclaims'])."&c=".base64_encode($rw['category']);
										}elseif(strtolower($category)=='livestock'){
											$link="kws_ver.php?Case=".base64_encode($rw['idclaims'])."&c=".base64_encode($rw['category']);
										}elseif(strtolower($category)=='property damage'){
											$link="kws_ver.php?Case=".base64_encode($rw['idclaims'])."&c=".base64_encode($rw['category']);
										}					
								
										?>
										<tr>
											<?php
											if($acc=='KWS Outpost'){
											?>
											<th><a href="<?php echo $link;?>"><i class="fa fa-file-text-o" style="color:green"></i> Update Complete Report</a></th>	
											<?php
											}else{
											?>
											<th></th>
											<?php
											}
											?>
											<th><?php echo $rw['category'];?></th>
											<th><?php echo $rw['Claimant'];?></th> 
											<th><?php echo $rw['date_and_time_of_incident_occurrence'];?></th> 							
											<th><?php echo $rw['cellphone'];?></th>
											<th><?php echo $rw['county'];?></th>
											<th><?php echo $rw['subcounty'];?></th>
											<th><?php echo $rw['exactlocation'];?></th>
											<th><?php echo number_format((float)$rw['paid'],2);?></th>
											<th><?php echo $status;?>
											<th><a href="Claim_Details?case=<?php echo base64_encode($rw['idclaims']);?>"><i class="pe-7s-wallet" style="color:green"></i> View</a></th>
											
										</tr>
									<?php
									}
									flush();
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
<?php
}
?>
</body>
</html>