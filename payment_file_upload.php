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
    <title>::: Update Payments :::</title>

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
                            <span>Invoices Paid</span>
                        </li>
                        <li class="active">
                            <span>Invoices Paid</span>
                        </li>
                    </ol>
                </div>
                <h2 class="font-light m-b-xs">
                   Invoices Paid
                </h2>
                <small>Receipts</small>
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
                   Payments Update
                </div>
                <div class="panel-body">					
                    <div id="step1" class="p-m tab-pane active">
                        <div class="row">
							<a href='csv/Completed_Payments.csv'><div class="col-lg-3 text-center">
								<i class="pe-7s-download fa-5x text-muted"></i>
								<p class="small m-t-md">
								   <a href='csv/Completed_Payments.csv'>Download Template Here</a>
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
														
							if(isset($_POST["Import"])){
								// Payment and closure are separate. CLOSED is sent
								// only when the operator explicitly ticks the box below.
								$close_explicit = !empty($_POST['close_claims']);
								$close_reason = isset($_POST['close_reason'])
									? mysqli_real_escape_string($dbc, trim((string) $_POST['close_reason'])) : '';
								echo $filename=$_FILES["file"]["tmp_name"]; 
									if($_FILES["file"]["size"] > 0){ 
										$file = fopen($filename, "r");

										$x=0;
										$num=0;
										$nums=0;
										$nums_not_found=0;
										$not_updated="";
										$not_found_updated="";
										$not_updated_taks="Below claims have not been closed <br>";
										
										while (($emapData = fgetcsv($file, 10000, ",")) !== FALSE){
											if($x>0){
												$task_id_save=@mysqli_real_escape_string($dbc,$emapData[0]);
												$task_id=@mysqli_real_escape_string($dbc,str_replace("TAS","",$emapData[0]));
												$Claimant=@mysqli_real_escape_string($dbc,$emapData[1]);
												$account_no=@mysqli_real_escape_string($dbc,$emapData[2]);
												$account_name=@mysqli_real_escape_string($dbc,$emapData[3]);
												$bank_name=@mysqli_real_escape_string($dbc,$emapData[4]);
												$branch_name=@mysqli_real_escape_string($dbc,$emapData[5]);
												$amount_paid=@mysqli_real_escape_string($dbc,$emapData[6]);
												$transaction_id=@mysqli_real_escape_string($dbc,$emapData[7]);
												$date_of_transaction=@mysqli_real_escape_string($dbc,$emapData[8]);
												$phone_number=@mysqli_real_escape_string($dbc,$emapData[9]);
												
												$selectusers="SELECT * FROM claims WHERE idclaims='$task_id'";
												$querysUsers=@mysqli_query($dbc,$selectusers);
												$rwUser=@mysqli_num_rows($querysUsers);
																										
												if(!empty($rwUser)){
													$resultsQrd_users=mysqli_fetch_array($querysUsers,MYSQLI_ASSOC);	
													$claimant_id=$resultsQrd_users['idclaims'];							
													$nums+=1;
													$sqlExits="UPDATE invoices SET amount_paid='$amount_paid', date_paid='$date_of_transaction', status='Paid', transaction_id='$transaction_id' WHERE claim_id='$claimant_id'";
													$result = mysqli_query($dbc ,$sqlExits);
													

												$payment_state = hwc_payment_status_for_claim($dbc, $claimant_id);
												$result_claims = true;

												if($close_explicit){
													// Closing without FULLY_PAID needs a real explanation
													// (proposal p.15); a canned string is not enough.
													if($payment_state !== 'FULLY_PAID' && $close_reason === ''){
														$not_updated=$not_updated.", ".$task_id_save." (closure reason required)";
													}else{
														$reason = $close_reason !== '' ? $close_reason
															: 'Claim closed after full payment (payment file upload)';
														$sqlExits_claims="UPDATE claims SET status='Closed' WHERE idclaims='$claimant_id'";
														$result_claims = mysqli_query($dbc ,$sqlExits_claims);
														if($result_claims){
															// ONE callback for one user action.
															hwc_workflow_payment_close($dbc, $claimant_id, $payment_state, $reason);
														}
													}
												}elseif($payment_state !== 'NOT_PAID'){
													// Payment-only: never set CLOSED, never imply closure.
													hwc_workflow_payment($dbc, $claimant_id, $payment_state, 'Payment recorded from payment file');
												}

												if($result_claims){
														$sql="INSERT INTO audit (action,date_time, user, msg, claim_id)

															VALUES('Updating Payments to Paid from payment file done for $account_name (TASK ID : $task_id_save), Paid amount : $amount_paid','$TimeAffected','$username','Payment File upload', '$task_id')";

														$result = mysqli_query($dbc ,$sql);	
																										
														$select_banks="SELECT * FROM bank_details WHERE claimant='$claimant_id'";
														$querys_banks=@mysqli_query($dbc,$select_banks);
														$rwUser=@mysqli_num_rows($querys_banks);
														
														if($rwUser > 0){
															$resultsQrd_banks=mysqli_fetch_array($querys_banks,MYSQLI_ASSOC);	
															$db_bank_name=$resultsQrd_banks['bank_name'];	
															$db_account_no=$resultsQrd_banks['account_no'];	
															$db_date_added=$resultsQrd_banks['date_added'];	
															$db_branch=$resultsQrd_banks['branch'];	
															$db_account_name=$resultsQrd_banks['account_name'];	
															$db_swift_code=$resultsQrd_banks['swift_code'];	
															
															if(!empty($account_no)){
																$sqlExits_bank_details="UPDATE bank_details SET bank_name='$bank_name', account_no='$account_no', date_added='$TimeAffected', branch='$branch_name', account_name='$account_name', swift_code='' WHERE claimant='$claimant_id'";
																$result_claims = mysqli_query($dbc ,$sqlExits_bank_details);
																															
																if($result_claims){
																	//insert into old Bank accounts for audit Purposes
																	
																	$sql="INSERT INTO bank_details_old (bank_name,account_no, date_added, branch, account_name, swift_code, claimant)
																		VALUES('$db_bank_name','$db_account_no', '$TimeAffected','$db_branch','$db_account_name', '$db_swift_code','$claimant_id')";
																	$result = mysqli_query($dbc ,$sql);	
																	
																	$sql="INSERT INTO audit (action,date_time, user, msg, claim_id)
																		VALUES('Updating Bank details from payment done for $account_name','$TimeAffected','$username','Payment File upload', '$claimant_id')";
																	$result = mysqli_query($dbc ,$sql);	
																}
															}else{
																$sql="INSERT INTO bank_details (bank_name,account_no, date_added, branch, account_name, swift_code, claimant)
																	VALUES('$bank_name','$account_no', '$TimeAffected','$branch_name','$account_name', '','$claimant_id')";
																$result = mysqli_query($dbc ,$sql);	
																
																$sql="INSERT INTO audit (action,date_time, user, msg, claim_id)
																	VALUES('Creating Bank details from payment done for $account_name','$TimeAffected','$username','Payment File upload', '$claimant_id')";
																$result = mysqli_query($dbc ,$sql);	
															}														
														}
													}else{
														$not_updated=$not_updated.", ".$task_id_save;														
													}
												}else{	
													$not_found_updated=$not_found_updated.", ".$task_id_save;													
													$nums_not_found+=1;													
												}
											}
											$x++;
										}
										?>
										<div class="alert alert-success alert-dismissible">
											<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
											<h4><i class="icon fa fa-info"></i> Info !</h4>
											<?php											
											echo 'Total Records Uploaded : '.$x-1;
											echo '<br>';
											echo 'Updated Records '.$nums;
											echo '<br>';
											echo 'Missing Records, Not Updated : '.$nums_not_found;
											echo '<br>';
											echo $not_found_updated;
											echo "____________________________________________________________________________________";
											echo $not_updated_taks." ".$not_updated;
											echo "____________________________________________________________________________________";
											
											?>
										</div>
											<?php
											   /*
											   if(! $result )
														 {
														   echo "<script type=\"text/javascript\">
															alert(\"Invalid File:Please Upload CSV File.\");
															window.location = \"settings.php\"
														  </script>";                           
														 }else{
															 echo "<script type=\"text/javascript\">
															alert(\"CSV File has been successfully Imported.\");
															window.location = \"settings.php\"
														  </script>";
														 }
														 */
									fclose($file);  
									mysqli_close($dbc);  
									}
								} 
								echo '<br>';
								?>
							<form action='payment_file_upload.php' Method='POST' enctype="multipart/form-data">
								<div class="card-body">
								  <div class="form-group">
									<label for="exampleInputEmail1">Select CSV File to Import</label>
									<input type="file" name="file" id="file" class="form-control" required>
								  </div>
								  <div class="checkbox">
									<label>
									  <input type="checkbox" name="close_claims" value="1">
									  <strong>Explicitly close these claims</strong> — payment alone does not close a claim.
									  A <code>CLOSED</code> workflow callback is sent only when this is ticked.
									</label>
								  </div>
								  <div class="form-group">
									<label>Closure reason (mandatory if payment is not FULLY_PAID)</label>
									<input type="text" name="close_reason" class="form-control"
									       placeholder="e.g. Closed after part payment — balance waived by HOA">
								  </div>
								</div>
									<div class="card-footer">
									  <button type="submit" name="Import" class="btn btn-primary" data-loading-text="Loading...">Upload Completed Payments</button>
									  <input type="hidden" name="submitteds" value="True">                              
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