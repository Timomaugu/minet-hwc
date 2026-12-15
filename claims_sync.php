<?php
include_once("config/adm.php");
?>
<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Page title -->
    <title>::: HWC Admin :::</title>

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
                            <span>Claims</span>
                        </li>
                    </ol>
                </div>
                <h2 class="font-light m-b-xs">
                    Claims
                </h2>
                <small>Cases reported</small>
            </div>
        </div>
    </div>


<div class="content animate-panel">
<?php
$array_sync="'Reported'";
 
$selectIncidents="SELECT * FROM claims WHERE category NOT IN ('death','injury') AND status IN ($array_sync) AND paid IS NULL AND external_id IS NULL";
$querysIncidents=@mysqli_query($dbc,$selectIncidents);

?>

    <div class="row">
		<div class="col-lg-12">
			<div class="hpanel">
				<div class="panel-heading">
					<div class="panel-tools">
						<a class="showhide"><i class="fa fa-chevron-up"></i></a>
						<a class="closebox"><i class="fa fa-times"></i></a>
					</div>
					Claims Reported
				</div>
				<div class="panel-body">
					<div>
						<canvas id="lineOptions" height="60"></canvas>
					</div>
				</div>
			</div>
		</div>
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
                            <th>Category</th>
                            <th>Name</th>
                            <th>Date Added</th>
                            <th>County</th>
                            <th>Sub-County</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                        </thead>
							<?php
								while($rw=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC)){
                                    $paid=(float)$rw['paid'];
	                                $claim_status=$rw['status'];
	                                $idincident=base64_encode($rw['idclaims']);
	                                $county=strtolower($rw['county']);
	
									$pula_counties = ['narok', 'kajiado', 'meru'];
									$ab_counties = ['taita taveta', 'laikipia', 'baringo'];
									
									if(in_array($county, $pula_counties)){
										$link="post_send_to_pula.php?cl=$idincident";										
										$text="Send to PULA";
									}elseif(in_array($county, $ab_counties)){
										$link="post_send_to_ab.php?cl=$idincident";
										$text="Send to AB-Entheos";
									}else{
										$link="";
										$text="";
									}
							?>
						<tr>
                            <th><?php echo $rw['category'];?></th>
							<th><?php echo $rw['Claimant'];?></th>                            
                            <th><?php echo $rw['datereported'];?></th>
                            <th><?php echo $rw['county'];?></th>
                            <th><?php echo $rw['subcounty'];?></th>
							<th><?php echo $claim_status;?></th>
                            <th><a href="<?php echo $link; ?>"><?php echo $text;?></a></th>                            
                            <!--<th><a href="Detailed?Case=<?php //echo base64_encode(@$rw['idclaims']);?>&Cases=<?php //echo base64_encode(@$rw['type']) ;?>">More Info</a></th>-->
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


</body>
</html>