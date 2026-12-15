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
    <title>::: Verify and Approve Claim :::</title>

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
                   Claims Verification and Approval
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
							<a href='Completed_Payments.csv'><div class="col-lg-3 text-center">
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
								include_once("hwc_api.php");
								
								$Claimants_D=mysqli_real_escape_string($dbc,$_REQUEST['case']); 
								
								if(empty($Claimants_D)){
									$Claimant_ids=$_SESSION['Claimants_D'];
								}else{
									$Claimant_ids=$Claimants_D;
									
									$_SESSION['Claimants_D']=$Claimants_D;
								}
														
								if(isset($_POST["Import"])){
									$reason=mysqli_real_escape_string($dbc,$_POST['reason']);
									$status=mysqli_real_escape_string($dbc,$_POST['status']);
									$claim_id=mysqli_real_escape_string($dbc,base64_decode($_POST['cid']));
									
									$select_claim="SELECT category,paid FROM claims WHERE idclaims='$claim_id'";
									$querys_claims=@mysqli_query($dbc,$select_claim);
									$nums_rows=mysqli_num_rows($querys_claims);
									
									if($acc !='AIE'){
										?>
											<div class="alert alert-danger alert-dismissible">
												<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
												<h4><i class="icon fa fa-alert"></i> Alert !</h4> Not authorised to Approve Claims									
											</div>
											<?php
									}else{							
										if($nums_rows < 1){
											?>
											<div class="alert alert-danger alert-dismissible">
												<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
												<h4><i class="icon fa fa-alert"></i> Alert !</h4> Claim does not exist										
											</div>
											<?php
										}else{
											$select_claim_ver="SELECT * FROM invoices WHERE claim_id='$claim_id'";
											$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
											$nums_rows_ver=mysqli_num_rows($querys_claims_ver);
											
											if($nums_rows_ver > 0){
												?>
												<div class="alert alert-danger alert-dismissible">
													<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
													<h4><i class="icon fa fa-alert"></i> Alert !</h4> Claim Verification had been done.										
												</div>
												<?php
											}else{									
											
												$legacy_review = hwc_review_from_legacy_status($status);
												$wf_pre = ($legacy_review !== null)
													? hwc_workflow_precheck($dbc, $claim_id, $legacy_review[0], $legacy_review[1], $reason)
													: array('ok' => true, 'message' => '');
												if(!$wf_pre['ok']){
													$querys_update_claims = false;
													echo '<div class="alert alert-danger"><strong>Workflow update refused:</strong> ' . htmlspecialchars($wf_pre['message']) . '</div>';
												}else{
													$update_claim="UPDATE claims SET status='$status' WHERE idclaims='$claim_id'";
													$querys_update_claims=@mysqli_query($dbc,$update_claim);
												}
												
												if($querys_update_claims){
													$legacy_review = hwc_review_from_legacy_status($status);
													if($legacy_review !== null){
														hwc_workflow_apply($dbc, $claim_id, $legacy_review[0], $legacy_review[1], $reason);
													}

													$rw_claims_data=@mysqli_fetch_array($querys_claims,MYSQLI_ASSOC);
													$claim_type=$rw_claims_data['category'];
													$claim_amount=$rw_claims_data['paid'];
													
													if($status=='Approved By AIE'){
														$sql="INSERT INTO audit (action,date_time, user, msg, claim_id)
															VALUES('AIE Approving Claim - Claimant ID : $claim_id($status)','$TimeAffected','$user_naa','$reason', '$claim_id')";
														$result = mysqli_query($dbc ,$sql);	
													
														$Claimant=$claim_id;
													
														$selectCla="SELECT cellphone, category , idclaims FROM claims WHERE idclaims='$Claimant'";
														$querysCla=@mysqli_query($dbc,$selectCla);
														$rwCla=@mysqli_fetch_array($querysCla,MYSQLI_ASSOC);
														$idusers=@$rwCla['idclaims'];
														$category=@$rwCla['category'];
														$claim_type=@$rwCla['category'];
													
														$selectCla="SELECT cellphone, category, Claimant, NOKContacts FROM claims WHERE idclaims='$Claimant'";
														$querysCla=@mysqli_query($dbc,$selectCla);
														$rwCla=@mysqli_fetch_array($querysCla,MYSQLI_ASSOC);
														$idusers=@$rwCla['idclaims'];
														$category=@$rwCla['category'];
														$claim_type=@$rwCla['category'];
														$cellphone=@$rwCla['cellphone'];
														$NOKContacts=@$rwCla['NOKContacts'];
														$Claimant_name=@$rwCla['Claimant'];
															
														$msg="Dear $Claimant_name, This is to advice that your $claim_type claim has been approved to 2nd level Verification. Kindly be patient as we process your claim";
													
														$CellNo=$cellphone;	
														//include('sms.php');
													
														$CellNo=$NOKContacts;
														//include('sms.php');

														$links="fin_team";
													}else{
														
														$sql="INSERT INTO audit (action,date_time, user, msg, claim_id)
															VALUES('Declined by AIE - Claimant ID : $claim_id($status)','$TimeAffected','$user_naa','$reason', '$claim_id')";
														$result = mysqli_query($dbc ,$sql);	
														
														$msg="Dear $Claimant_name, This is to advice that your $claim_type claim has been declined. $reason";
													
														$CellNo=$cellphone;	
														//include('sms.php');
													
														$CellNo=$NOKContacts;
														//include('sms.php');

														$links="fin_team";
													}

													header("Location:$links");
																										
													?>
													<div class="alert alert-success alert-dismissible">
														<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
														<h4><i class="icon fa fa-info"></i> Info !</h4> Claim Status updated	
														<br>
														<br>
														<?php
														//header( "refresh:3;url=fin_team.php" );												
														?>
													</div>
													<?php											
												}else{
													?>
													<div class="alert alert-danger alert-dismissible">
														<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
														<h4><i class="icon fa fa-alert"></i> Alert !</h4> Claim status could not be updated.										
													</div>
													<?php
												}
											}
										}
									}
								}										
								
								echo '<br>';
								?>
								<form action='change_c_status.php' Method='POST' enctype="multipart/form-data">
									<div class="row">
										
										<div class="form-group col-lg-6">
                                            <label>Approval Status <span class="required">*</span></label>
											<select class="form-control" name="status" required id="County">
												<option></option>
												<option value="Approved By AIE">Approved</option>
												<option value="Declined By AIE">Declined</option>
												<option value="Deferred By AIE">Deferred</option>
												<option value="Returned By AIE">Returned for corrections</option>
											</select>
										</div>
										
										<div id='conceal-note' class="form-group col-lg-6">
											<label>Description / Reason<span class="required">*</span></label>
											<input type="text" required class="form-control" name="reason" placeholder="Description / Reason">
										</div>
									</div>
									
									<div class="card-footer">
									  <button type="submit" name="Import" class="btn btn-primary" data-loading-text="Loading...">Update</button>
									  <input type="hidden" name="submitteds" value="True">                              
									  <input type="hidden" name="cid" value="<?php echo $Claimant_ids;?>">                              
									</div>
								</form>
								</div>
								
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