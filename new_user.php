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
    <title>::: HWC User Registration :::</title>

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

                <div id="hbreadcrumb" class="pull-left m-t-lg">
                    <div class="text-center m-b-md" id="wizardControl">
						<a class="btn btn-primary" href="users">All Users</a>
						<a class="btn btn-primary" href="underwriters">New Underwriter</a>
						<a class="btn btn-success" href="#">New User</a>						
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
                    New user Registration
                </div>
                <div class="panel-body">					
                    <div id="step1" class="p-m tab-pane active">
                        <div class="row">
                                <div class="col-lg-3 text-center">
                                    <i class="pe-7s-users fa-5x text-muted"></i>
                                    <p class="small m-t-md">
                                       Users Registration
                                    </p>
                                </div>
                                <div class="col-lg-9">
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
									$names=mysqli_real_escape_string($dbc,$_POST['names']);
									$Phone_no=mysqli_real_escape_string($dbc,$_POST['Phone_no']);
									$County=mysqli_real_escape_string($dbc,$_POST['County']);
									$email=mysqli_real_escape_string($dbc,$_POST['email']);
									$sub_Location=mysqli_real_escape_string($dbc,$_POST['sub_Location']);									
									$SubCounty=mysqli_real_escape_string($dbc,$_POST['SubCounty']);
									$Access_Rights=mysqli_real_escape_string($dbc,$_POST['Access_Rights']);
									$ID_no=mysqli_real_escape_string($dbc,$_POST['ID_No']);
									$Staff_no=mysqli_real_escape_string($dbc,$_POST['Staff_no']);
									
									$password=uniqid(rand(5, 6), true);									
									$Pass=md5($password);
									
									$selectsCase="SELECT phonenumber FROM users WHERE phonenumber='$Phone_no' OR username='$email'";
									$queryssCase=@mysqli_query($dbc,$selectsCase);
									$nums=mysqli_num_rows($queryssCase);
									
									if($nums<1){
										$sqlUser="INSERT INTO users (names, phonenumber, datecreated, status, access, username, county, subcounty, sublocation, password, Staff_no, id_no)
											VALUES('$names','$Phone_no','$TimeAffected','1','$Access_Rights','$email', '$County','$SubCounty','$sub_Location','$Pass','$Staff_no','$ID_no')";
										$resultUser = mysqli_query($dbc ,$sqlUser);
										
										if($resultUser){
											
											$sql="INSERT INTO audit (action,date_time, user)
												VALUES('Creating User $names Email $email Cell Phone $Phone_no','$TimeAffected','$email')";
											$result = mysqli_query($dbc ,$sql);
													
											$msgtosend="Hi $names, <br><br>						
											Your account has been created as follows: <br><br>	
											Username : $email <br>
											Password : $password
											<br><br>
											
											Link : https://collaborationkenya.minet.com/hwc/login";
											
											$to=$email;
									
											$filenames='Account Created';
											$TimeAffected=$TimeAffected;
											$subject='Account Created';
											$client=$names;
											$sendto=$names;
											
											include('sendemail.php');
											
											unset($_POST);
											?>
												<div class="alert alert-success">
													<strong>info!</strong> Account has been created. Username and password sent on email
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
												<strong>Alert!</strong> User exist. Check Phone number or Email
											</div>
										<?php
									}
								}
								
								$result="SELECT * from county order by county ASC";
								$queryscounty=mysqli_query($dbc,$result);
								?>
								
							<form name="" id="" action="new_user" method="post">
                                    <div class="row">
										<div id='conceal-note' class="form-group col-lg-6">
                                            <label>Name <span class="required">*</span></label>
                                            <input type="text" required value="<?php echo @$_POST['names']; ?>" id="" class="form-control" name="names" placeholder="Name">
                                        </div>
										<div id='conceal-note' class="form-group col-lg-6">
                                            <label>Phone Number <span class="required">*</span></label>
                                            <input type="number" required value="<?php echo @$_POST['Phone_no']; ?>" id="" class="form-control" name="Phone_no" placeholder="Phone Number">
                                        </div>
										<div id='conceal-note' class="form-group col-lg-6">
                                            <label>ID Number <span class="required">*</span></label>
                                            <input type="number" required value="<?php echo @$_POST['ID_No']; ?>" id="" class="form-control" name="ID_No" placeholder="ID Number">
                                        </div>
										<div id='conceal-note' class="form-group col-lg-6">
                                            <label>Staff Number</label>
                                            <input type="text" value="<?php echo @$_POST['Staff_no']; ?>" id="" class="form-control" name="Staff_no" placeholder="Staff Number">
                                        </div>
										
										<div id='conceal-note' class="form-group col-lg-6">
                                            <label>Email <span class="required">*</span></label>
                                            <input type="email" required value="<?php echo @$_POST['email']; ?>" id="" class="form-control" name="email" placeholder="Email Address">
                                        </div>
                                        <div class="form-group col-lg-6">
                                            <label>County <span class="required">*</span></label>
											<select class="form-control" name="County" required id="County">
													<option><?php echo @$_POST['County']; ?></option>
													<?php
													while($county=mysqli_fetch_array($queryscounty,MYSQLI_ASSOC)){
														?>
													<option><?php echo $county['county']?></option>
													
													<?php
											 
													} ?>
											</select>
										</div>
										
										<div class="form-group col-lg-6">
                                            <label for="SubCounty">Sub County <span class="required">*</span></label>
											   <select class="form-control select2" name='SubCounty' required id="SubCounty" >
													<option><?php echo @$_POST['SubCounty']; ?></option>
												</select>
                                        </div> 
										
										<div id='conceal-note' class="form-group col-lg-6">
                                            <label>Sub Location <span class="required">*</span></label>
                                            <input type="text" required value="<?php echo @$_POST['sub_Location']; ?>" id="" class="form-control" name="sub_Location" placeholder="Sub Location">
                                        </div>
										
										<div class="form-group col-lg-6">
                                            <label>Access Rights <span class="required">*</span></label>
                                            <select required class="form-control" name="Access_Rights">
												<option><?php echo @$_POST['Access_Rights']; ?></option>
												<option>Admin</option>
												<option>AIE</option>
												<option>Broker</option>
												<option>Claimant</option>
												<option>Call Centre</option>	
												<option>CFO</option>	
												<option>Consultant</option>	
												<option>CVO</option>
												<option>CWCC</option>
												<option>Finance Level 2</option>
												<option>Finance Team</option>
												<option>Head of Account</option>
												<option>GOK</option>
												<option>PS</option>
												<!--<option>Investigator</option>
												<option>Crop Assessor</option>
												<option>Doctor</option>
												<option>Loss Adjuster</option>
												<option>Paravet</option>
												<option>Police Post</option>-->
												<option>KWS Outpost</option>												
											</select>
                                        </div>
                                    </div>
                                </div>
								<div class="text-right m-t-xs">
									<button type="submit" class="btn btn-success">Save</button>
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