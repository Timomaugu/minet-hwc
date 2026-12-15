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
								
								$Claimants_D=mysqli_real_escape_string($dbc,$_REQUEST['case']); 
								
								if(empty($Claimants_D)){
									$Claimant_ids=$_SESSION['Claimants_D'];
								}else{
									$Claimant_ids=$Claimants_D;
									
									$_SESSION['Claimants_D']=$Claimants_D;
								}
								$Ccl_check_ids=base64_decode($Claimant_ids);
								
								$selectCla="SELECT cellphone, category FROM claims WHERE idclaims='$Ccl_check_ids'";
								$querysCla=@mysqli_query($dbc,$selectCla);
								$rwCla=@mysqli_fetch_array($querysCla,MYSQLI_ASSOC);
								$idusers=@$rwCla['cellphone'];
								$category=@$rwCla['category'];
								
								if(isset($_POST["Import"])){
									$reason=mysqli_real_escape_string($dbc,$_POST['reason']);
									$status=mysqli_real_escape_string($dbc,$_POST['status']);
									$animal_not_covered=@mysqli_real_escape_string($dbc,$_POST['animal_not_covered']);
									$duplicated_claim=@mysqli_real_escape_string($dbc,$_POST['duplicated_claim']);
								
									$estimated_amount=mysqli_real_escape_string($dbc,$_POST['estimated_amount']);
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
										if($status=='Declined'){											
											//$selects_Case_copy="INSERT INTO claims_deleted SELECT * FROM claims WHERE idclaims='$claim_id'";
											//$queryss_Case_copy=@mysqli_query($dbc,$selects_Case_copy);	
											
											$update_claim="UPDATE claims SET animal_not_covered='$animal_not_covered', duplicated_claim='$duplicated_claim', status='$status', estimated_amount='$estimated_amount', Preliminary_Reserve_Amount='$estimated_amount'  WHERE idclaims='$claim_id'";
											$querys_update_claims=@mysqli_query($dbc,$update_claim);
										}else{
											$update_claim="UPDATE claims SET animal_not_covered='$animal_not_covered', duplicated_claim='$duplicated_claim', status='$status', estimated_amount='$estimated_amount', Preliminary_Reserve_Amount='$estimated_amount' WHERE idclaims='$claim_id'";
											$querys_update_claims=@mysqli_query($dbc,$update_claim);
										}
										/*
										if($queryss_Case_copy){																		
										
										if($querys_update_claims){
										*/
										$sql="INSERT INTO audit (action,date_time, user, msg, claim_id)
											VALUES('Verifing Claim - Claimant ID : $claim_id($status), Estimate Amount: $estimated_amount','$TimeAffected','$user_naa','$reason','$claim_id')";
										$result = mysqli_query($dbc ,$sql);	
									
										?>
										<div class="alert alert-success alert-dismissible">
											<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
											<h4><i class="icon fa fa-info"></i> Info !</h4> Claim Status updated	
											<br>
											<br>
											<?php
											if($status=='Approved'){
												?>
													<a href="UComplete?Case=<?php echo base64_encode($claim_id);?>" class="btn btn-danger">Proceed to CVO and KWS</a>
												<?php
											}												
											?>
										</div>
										<?php
									}
								}										
								
								echo '<br>';
								?>
								<form action='verify_claim.php' Method='POST' enctype="multipart/form-data">
									<div class="row">
										
										<div class="form-group col-lg-4">
                                            <label>Verification Status <span class="required">*</span></label>
											<select class="form-control" name="status" required id="County">
												<option></option>
												<option>Acknowledged</option>
												<!--<option>Duplicate</option>-->
												<option>Rejected</option>
												<option>Deferred</option>
											</select>
										</div>

										<div id='conceal-note' class="form-group col-lg-4">
											<label>Estimate Amount<span class="required">*</span></label>
											<input type="number" required class="form-control" name="estimated_amount" placeholder="Estimate Amount">
										</div>
										
										<div id='conceal-note' class="form-group col-lg-4">
											<label>Description / Reason<span class="required">*</span></label>
											<select id="mySelect" required class="form-control" onchange="myFunction()" name="reason">
												<option></option>

												<?php
												if($category=='Death' OR $category=='Injury'){
													?>
													<option>Cheetah attack</option>
													<option>Crocodile attack</option>
													<option>Hyena attack</option>
													<option>Leopard attack</option>
													<option>Lion attack</option>
													<option>Wild Dog attack</option>
													<option>Buffalo attack</option>
													<option>Elephant attack</option>
													<option>Hippo attack</option>
													<option>Rhino attack</option>
													<?php
												}elseif($category=='Livestock'){
													?>
													<option>Cheetah attack</option>
													<option>Crocodile attack</option>
													<option>Hyena attack</option>
													<option>Leopard attack</option>
													<option>Lion attack</option>
													<option>Wild Dog attack</option>
													<option>Jackal attack</option>
													<?php
												}elseif($category=='Crop Damage'){
													?>
													<option>Buffalo attack</option>
													<option>Elephant attack</option>
													<option>Hippo attack</option>
													<option>Zebra attack</option>
													<option>Rhino attack</option>
													<option>Eland attack</option>
													<option>Wildebeest attack</option>
													<?php
												}elseif($category=='Property Damage'){
													?>
													<option>Hyena attack</option>
													<option>Buffalo attack</option>
													<option>Elephant attack</option>
													<option>Hippo attack</option>													
													<option>Zebra attack</option>													
													<?php
												}
												?>
												
												<option>Animal responsible or involved not in the schedule</option>
												<option>Wrong claim type reported</option>
												<option>Tampered evidence</option>
												<option>Incident reported late by 48 hours or more</option> 
												<option>Claimant and next of kin not reachable</option> 
												<option>Negligible loss observed or below threshold amount</option> 
												<option>Insufficient or no evidence provided</option> 
												<option>Incident not within the pilot period.</option> 
												<option>Not a Pilot County</option>
												<option>Duplicate reporting</option>
												<option>Test</option>
												<option>Incident happened in a protected area</option>
												<option>No mitigation measures</option> 
											</select>
										</div>
										
										<div id='dup_claim' class="form-group col-lg-4" style="display: none;">
											<label>Indicate Duplicated Claim<span class="required">*</span></label>
											<input type="text" class="form-control" name="duplicated_claim" placeholder="Duplicated Claim">
										</div>
										
										<div id='animal_not_co' class="form-group col-lg-4" style="display: none;">
											<label>Indicate the Animal Stated (not Covered)<span class="required">*</span></label>
											<input type="text" class="form-control" name="animal_not_covered" placeholder="Indicate the Animal Stated (not Covered)">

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

	function myFunction(){
		var id = document.getElementById("mySelect").value;
		var x_dup = document.getElementById("dup_claim");
		var x_not = document.getElementById("animal_not_co");
       
		if( id=='Duplicate reporting'){
			//dup_claim			
			x_dup.style.display = "block";
			x_not.style.display = "none";	
		}else if( id=='Attack by animal not covered'){
			//animal_not_co
			alert("Show");
			x_not.style.display = "block";
			x_dup.style.display = "none";
		}else if(id=='Animal responsible or involved not in the schedule'){
			//animal_not_co
			x_not.style.display = "block";
			x_dup.style.display = "none";
		}else{
			x_not.style.display = "none";	
			x_dup.style.display = "none";
		}			
	}
</script>


</body>
</html>