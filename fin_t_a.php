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
    <title>::: HWC Finance Team Approval :::</title>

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

<?php require('header.php');?>
<?php 
require('leftmenu.php');

$Claimants=@mysqli_real_escape_string($dbc,base64_decode($_REQUEST['case'])); 						

if(empty($Claimants)){	
	$st=@$_SESSION['st'];
	$t=@$_SESSION['t'];
	$case=@$_SESSION['case'];	
	
	$_SESSION['st']=$st;
	$_SESSION['t']=$t;
	$_SESSION['case']=$case;
	
	$Claimant=$_SESSION['Claimants'];
}else{
	$Claimant=$Claimants;
	
	$st=mysqli_real_escape_string($dbc,$_REQUEST['st']); 
	$t=mysqli_real_escape_string($dbc,$_REQUEST['t']);
	$case=mysqli_real_escape_string($dbc,$_REQUEST['case']);
	
	$_SESSION['Claimants']=@$Claimants;
}


$selectCla="SELECT Claimant, paid, county, subcounty, exactlocation, policynumber, cellphone, category, datereported, claim_identity, verification_status,verification_comment,claimant_constituency,claimant_location_landmark FROM claims WHERE idclaims='$Claimant'";
$querysCla=@mysqli_query($dbc,$selectCla);
$rwCla=@mysqli_fetch_array($querysCla,MYSQLI_ASSOC);
$idusers=@$rwCla['cellphone'];
$category=@$rwCla['category'];
$policynumber=@$rwCla['policynumber'];
$paid=@$rwCla['paid'];
$Claimant_name=@$rwCla['Claimant'];

$dates=@date("Y", strtotime($rwCla['datereported']));

$selectClaimant="SELECT idusers,sublocation,subcounty,county,phonenumber,id_no,occupation,names FROM users WHERE phonenumber='$idusers'";
$querysClaimant=@mysqli_query($dbc,$selectClaimant);
$numrowsClaimant=mysqli_num_rows($querysClaimant);
$rwClaimant=@mysqli_fetch_array($querysClaimant,MYSQLI_ASSOC);
$PrincipalMember=$rwClaimant['idusers'];

?>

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
                    Claim Approval
                </div>
                <div class="panel-body">					
                    <div id="step1" class="p-m tab-pane active">
                        <div class="row">
                                <div class="col-lg-3 text-center">
                                    <i class="pe-7s-users fa-5x text-muted"></i>
                                    <p class="small m-t-md">
                                       Claim Details
									   
										<table id="example1" class="table table-striped table-bordered table-hover"  width=100% border=1>
											<tr>
												<td>Claimant</td>
												<td><?php echo $Claimant_name;?></td>
											</tr>
											
											<tr>
												<td>Claim Type</td>
												<td><?php echo $rwCla['category'];?></td>
											</tr>
											
											<tr>
												<td>Claim Amount</td>
												<td><?php echo $rwCla['paid'];?></td>
											</tr>
											
											<tr>
												<td>County</td>
												<td><?php echo $rwCla['county'];?></td>
											</tr>
											
											<tr>
												<td>Sub County</td>
												<td><?php echo $rwCla['subcounty'].' '.$rwCla['exactlocation'];?></td>
											</tr>
											
											<tr>
												<td>Date Reported</td>
												<td><?php echo $rwCla['datereported'];?></td>
											</tr>
										</table>
                                    </p>
                                </div>
                                <div class="col-lg-9">
								<br>
								<br>
								<br>
								<br>
								<br>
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
									$approval_note=mysqli_real_escape_string($dbc,$_POST['approval_note']);
									$approval_status=mysqli_real_escape_string($dbc,$_POST['approval_status']);
									
									$case_post=mysqli_real_escape_string($dbc,base64_decode($_POST['case']));
									$t_post=mysqli_real_escape_string($dbc,base64_decode($_POST['t']));
									$st_post=mysqli_real_escape_string($dbc,base64_decode($_POST['st']));
									
									//approval_note, approval_status
									
									$selectsCase="SELECT approved_by FROM approvals WHERE claim_id='$case_post' AND invoice_no='$st_post'";
									$queryssCase=@mysqli_query($dbc,$selectsCase);
									$nums=mysqli_num_rows($queryssCase);
									
									if($nums<1){
										
										$sqlUser="INSERT INTO approvals (date_approved, approved_by, access_level, claim_id, status, approval_content, invoice_no)
											VALUES('$TimeAffected','$user_naa','$_acc_','$case_post','$approval_status','$approval_note', '$st_post')";
										$resultUser = mysqli_query($dbc ,$sqlUser);
										
										if($resultUser){											
											$sql="INSERT INTO audit (action,date_time, user)
												VALUES('$approval_status , $approval_note Claim Type $t_post Invoice No : $st_post Claim No : $case_post','$TimeAffected','$case_post')";
											$result = mysqli_query($dbc ,$sql);
																						
											unset($_POST);
											?>
												<div class="alert alert-success">
													<strong>info!</strong> Invoice status has been set to <?php echo $approval_status;?>
												</div>
											<?php
										}else{
											?>
												<div class="alert alert-danger">
													<strong>Alert!</strong> There was an error with your request. Kindly try again
												</div>
											<?php
										}
									}else{
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> Invoice Already updated
											</div>
										<?php
									}
								}
								
								?>
								
								<form name="" id="" action="fin_t_a" method="post">
                                    <div class="row">
										<div class="form-group col-lg-12">
                                            <label>Approval Status <span class="required">*</span></label>
                                            <select required class="form-control" name="approval_status">
												<option><?php echo @$_POST['approval_status']; ?></option>
												<option>Approved</option>
												<option>Declined</option>											
											</select>
                                        </div>
										
										<div id='conceal-note' class="form-group col-lg-12">
                                            <label>Approval Note <span class="required">*</span></label>
                                            <textarea required value="<?php echo @$_POST['approval_note']; ?>" class="form-control" name="approval_note" placeholder="Approval Note"></textarea>
                                        </div>
										
                                    </div>                                
									<div class="text-right m-t-xs">
										<button type="submit" class="btn btn-success">Submit</button>
										<input type="hidden" name="submitted" value="True">
										<input type="hidden" name="st" value="<?php echo $st;?>">
										<input type="hidden" name="t" value="<?php echo $t;?>">
										<input type="hidden" name="case" value="<?php echo $case;?>">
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