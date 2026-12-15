<?php
ob_start();
include_once("config/kws.php");
?>
<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Page title -->
    <title>::: Verify Claim :::</title>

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
                            <span>Claims Verification</span>
                        </li>
                        <li class="active">
                            <span>Claims</span>
                        </li>
                    </ol>
                </div>
                <h2 class="font-light m-b-xs">
                   Claims Verification
                </h2>
                <small>Claims Verification</small>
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
                  Claims Verification
                </div>
                <div class="panel-body">					
                    <div id="step1" class="p-m tab-pane active">
                        <div class="row">
							<a href='csv/Completed_Payments.csv'><div class="col-lg-3 text-center">
								<i class="pe-7s-check fa-5x text-muted"></i>
								<p class="small m-t-md">
								   <a href=''>Claims Verification</a>
								</p>
							</div></a>
							<div class="col-lg-9">
								<?php
								@session_start();	
								$ipAddress = $_SERVER['REMOTE_ADDR'];

								date_default_timezone_set("Africa/Nairobi");
								$time_out=date('Y/m/d h:i:sa');
								$TimeAffected=date('Y/m/d H:i:s');
								$Date=date('Y/m/d');
							
								include_once("ds/db_connect.php");	
								
								$Claimants_D=mysqli_real_escape_string($dbc,$_REQUEST['Case']); 
								$Claimant=mysqli_real_escape_string($dbc,base64_decode($_REQUEST['Case'])); 
								
								if(empty($Claimants_D)){
									$Claimant_ids=$_SESSION['Claimants_D'];
								}else{
									$Claimant_ids=$Claimants_D;
									
									$_SESSION['Claimants_D']=$Claimants_D;
								}
								
								$selectCla="SELECT cellphone, category FROM claims WHERE idclaims='$Claimant' AND status IN('Funds Release to Bank Account provide','Closed','Approved By Finance','Approved By PS','Approved By AIE')";
								$querysCla=@mysqli_query($dbc,$selectCla);
								$num_count_data=mysqli_num_rows($querysCla);
																						
								if(isset($_POST["Import"])){
									$status=mysqli_real_escape_string($dbc,$_POST['status']);
									$claim_id=mysqli_real_escape_string($dbc,base64_decode($_POST['cid']));
									
									$select_claim="SELECT * FROM claims WHERE idclaims='$claim_id'";
									$querys_claims=@mysqli_query($dbc,$select_claim);
									$nums_rows=mysqli_num_rows($querys_claims);
									
									if($nums_rows < 1){
										?>
										<div class="alert alert-danger alert-dismissible">
											<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
											<h4><i class="icon fa fa-alert"></i> Alert !</h4> Claim does not exist										
										</div>
										<?php
									}else{	
										if($status=='CVO Complete Report'){
											$link="cvoComplete?Case=".base64_encode($claim_id);
											header("location:$link");
										}elseif($status=='KWS Complete Report'){
											$link="kws_incidence_cvo?Case=".base64_encode($claim_id);
											header("location:$link");
										}elseif($status=='CVO Part Report'){
											$link="icvocomplete?Case=".base64_encode($claim_id);
											header("location:$link");
										}elseif($status=='KWS Part Report'){
											$link="inco_kws_incidence_cvo?Case=".base64_encode($claim_id);
											header("location:$link");
										}else{
											?>
											<div class="alert alert-danger alert-dismissible">
												<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
												<h4><i class="icon fa fa-alert"></i> Alert !</h4> No Action Selected									
											</div>
											<?php
										}
									}
								}								
								echo '<br>';
								
								if($num_count_data > 0){
									?>
										<div class="alert alert-danger alert-dismissible">
											<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
											<h4><i class="icon fa fa-alert"></i> Alert !</h4> Claim is past editing stage									
										</div>
									<?php
								}else{
								?>
								<form action='sel_ups.php' Method='POST' enctype="multipart/form-data">
									<div class="row">
										
										<div class="form-group col-lg-12">
                                            <label>Verification Status <span class="required">*</span></label>
											<select class="form-control" name="status" required id="County">
												<option value=""></option>
												<option value="CVO Complete Report">CVO Complete Report</option>
												<option value="KWS Complete Report">Analyst Complete Report</option>
												<option value="CVO Part Report">CVO Part Report</option>
												<option value="KWS Part Report">Analyst Part Report</option>
											</select>
										</div>

									</div>
									
									<div class="card-footer">
									  <button type="submit" name="Import" class="btn btn-primary" data-loading-text="Loading...">Select</button>
									  <input type="hidden" name="submitteds" value="True">                              
									  <input type="hidden" name="cid" value="<?php echo $Claimant_ids;?>">                              
									</div>
								</form>
								</div>
								<?php
								}
								?>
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