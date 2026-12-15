<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Page title -->
    <title>::: Detailed Case :::</title>

    <!-- Place favicon.ico and apple-touch-icon.png in the root directory -->
    <!--<link rel="shortcut icon" type="image/ico" href="favicon.ico" />-->

    <!-- Vendor styles -->
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.css"/>
    <link rel="stylesheet" href="vendor/metisMenu/dist/metisMenu.css"/>
    <link rel="stylesheet" href="vendor/animate.css/animate.css"/>
    <link rel="stylesheet" href="vendor/bootstrap/dist/css/bootstrap.css"/>

    <!-- App styles -->
    <link rel="stylesheet" href="fonts/pe-icon-7-stroke/css/pe-icon-7-stroke.css"/>
    <link rel="stylesheet" href="fonts/pe-icon-7-stroke/css/helper.css"/>
    <link rel="stylesheet" href="styles/static_custom.css">
    <link rel="stylesheet" href="styles/style.css">

</head>
<body class="fixed-navbar fixed-sidebar">

<!-- Simple splash screen-->
<div class="splash">
    <div class="color-line"></div>
    <div class="splash-title"><h1>Minet Insurance Brokers Ltd</h1>

        <p> Securing your Future </p><img src="images/loading-bars.svg" width="64" height="64"/></div>
</div>
<!--[if lt IE 7]>
<p class="alert alert-danger">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
<![endif]-->

<!-- Header -->
<?php require('header.php');?>
<?php require('leftmenu.php');?>

<?php
$userid_Request=base64_decode(mysqli_real_escape_string($dbc,$_REQUEST['usr']));

if(empty($userid_Request)){
	$userid=$_SESSION['userid_Request'];
}else{
	$userid=$userid_Request;
	$_SESSION['userid_Request']=$userid_Request;
}

$selectIncidentList="SELECT * FROM users WHERE idusers='$userid'";
$querysIncidentList=@mysqli_query($dbc,$selectIncidentList);
$rwList=@mysqli_fetch_array($querysIncidentList,MYSQLI_ASSOC);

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
                        <li><a href="Dashboards">Dashboard</a></li>
                        <li>
                            <span>User view</span>
                        </li>
                        <li class="active">
                            <span>User</span>
                        </li>
                    </ol>
                </div>
                <h2 class="font-light m-b-xs">
                    <?php echo $rwList['names'].' ('.$rwList['access'].') ';?> : Settings
                </h2>
            </div>
        </div>
    </div>
    <div class="content animate-panel">

        <div class="row">
            <div class="col-md-4">
                <div class="hpanel">
                    <div class="panel-body">

                        <a href="" class="btn btn-success btn-block m-b-md">Personal Infomation</a>

                        <ul class="mailbox-list">
                            <li>
                                <a href="#">                                    
                                    <i class="fa fa-phone text-info"> </i> Phone Number :
									<span class="pull-right"><?php echo $rwList['phonenumber'];?></span>
                                </a>
                            </li>
							<li>
                                <a href="#">                                   
                                    <i class="fa fa-envelope text-info"> </i> Email Address :
									 <span class="pull-right"><?php echo $rwList['username'];?></span>
                                </a>
                            </li>
							<li>
                                <a href="#">                                    
                                    <i class="fa fa-tag text-success"> </i> Access Level :
									<span class="pull-right"><?php echo $rwList['access'];?></span>
                                </a>
                            </li>
                        </ul>
						<?php
						$selectsCase="SELECT rights,status FROM access_rights WHERE user ='$userid'";
						$queryssCase=@mysqli_query($dbc,$selectsCase);
								
						?>
                        <ul class="mailbox-list">
						<?php
							while($rwCheck=@mysqli_fetch_array($queryssCase,MYSQLI_ASSOC)){
							?>
                            <li>
                                <a href="#">                                   
                                    <i class="fa fa-map-marker text-success"> </i> <?php echo $rwCheck['rights'];?> :
									 <span class="pull-right"><?php echo $rwCheck['status'];?></span>
                                </a>
                            </li>
							<?php
							}
							?>
                        </ul>
                        <hr>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="hpanel email-compose">  
                    <div class="border-top border-left border-right bg-light">					
                        <div class="panel-body">
							<a href="" class="btn btn-danger btn-block m-b-md">Edit Rights</a>
							<?php
							date_default_timezone_set("Africa/Nairobi");
							$time_out=date('Y/m/d h:i:sa');
							$TimeAffected=date('Y/m/d H:i:s');
							$Date=date('Y/m/d');
							$username=$_SESSION['userlogs_d'];
								
							if(isset($_POST['submitted'])){							
								$canapprove=mysqli_real_escape_string($dbc,$_POST['canapprove']);
								$audittrail=mysqli_real_escape_string($dbc,$_POST['audittrail']);
								$user=mysqli_real_escape_string($dbc,$_POST['user']);
								
								$selectsCase="SELECT rights FROM access_rights WHERE user ='$user' AND (rights='Can approve Edit' OR rights='Can view audit trail')";
								$queryssCase=@mysqli_query($dbc,$selectsCase);
								$nums=mysqli_num_rows($queryssCase);
									
								if($nums>0){
									$sqlUser="UPDATE access_rights SET status='$canapprove' WHERE user ='$user' AND rights='Can approve Edit'";
									$resultUser = mysqli_query($dbc ,$sqlUser);
									$sqlUser="UPDATE access_rights SET status='$audittrail' WHERE user ='$user' AND rights='Can view audit trail'";
								}else{
									$sqlUser="INSERT INTO access_rights (status, user, rights)VALUES('$canapprove','$user','Can approve Edit')";
									$resultUser = mysqli_query($dbc ,$sqlUser);
									$sqlUser="INSERT INTO access_rights (status, user, rights)VALUES('$audittrail','$user','Can view audit trail')";
								}
								$resultUser = mysqli_query($dbc ,$sqlUser);
								
								if($resultUser){
									$sql="INSERT INTO audit (action,date_time, user)
										VALUES('giving rights Approve Edits : $canapprove, View audit trail : $audittrail to $user','$TimeAffected','$username')";
									$result = mysqli_query($dbc ,$sql);
									?>
										<div class="alert alert-success alert-dismissible">
											<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
											<h4><i class="icon fa fa-success"></i> Info!</h4>
													Request approved
										</div>
									<?php
								}else{
									?>
										<div class="alert alert-warning alert-dismissible">
											<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
											<h4><i class="icon fa fa-warning"></i> Info!</h4>
													Request not approved
										</div>
									<?php
								}
							}	
							?>
							
							<form name="" id="" action="Detailed" method="post">
                                    <div class="row">																			
										<div class="form-group col-lg-12">
                                            <label for="canapprove">Can approve edit <span class="required">*</span></label>
											   <select class="form-control select2" name='canapprove' required id="canapprove" >
													<option></option>
													<option>Yes</option>
													<option>No</option>
												</select>
                                        </div>
										
										<div class="form-group col-lg-12">
                                            <label for="audittrail">Can view audit trail <span class="required">*</span></label>
											   <select class="form-control select2" name='audittrail' required id="audittrail" >
													<option></option>
													<option>Yes</option>
													<option>No</option>
												</select>
                                        </div>
                                    </div>
                                
								<div class="text-right m-t-xs">
									<button type="submit" class="btn btn-success">Update Rights</button>
									<input type="hidden" name="submitted" value="True">
									<input type="hidden" name="user" value="<?php echo $userid;?>">
								</div>
							</form>	
							
							
                        </div>
                    </div>
                    
                </div>
            </div>
			
			<div class="col-md-4">
                <div class="hpanel email-compose">  
                    <div class="border-top border-left border-right bg-light">					
                        <div class="panel-body">
							<a href="" class="btn btn-warning btn-block m-b-md">Edit Account Details</a>
							<?php
							date_default_timezone_set("Africa/Nairobi");
							$time_out=date('Y/m/d h:i:sa');
							$TimeAffected=date('Y/m/d H:i:s');
							$Date=date('Y/m/d');
							$username=$_SESSION['userlogs_d'];
								
							if(isset($_POST['submitted_account'])){							
								$user_email=mysqli_real_escape_string($dbc,$_POST['username']);
								$Access_Rights=mysqli_real_escape_string($dbc,$_POST['Access_Rights']);
								$phone_number=mysqli_real_escape_string($dbc,$_POST['phone_number']);
								$new_password=mysqli_real_escape_string($dbc,md5($_POST['new_password']));
								$user=mysqli_real_escape_string($dbc,$_POST['user']);
								
								$selectIncidentList="SELECT * FROM users WHERE idusers='$user'";
								$querysIncidentList=@mysqli_query($dbc,$selectIncidentList);
								$nums=mysqli_num_rows($querysIncidentList);
									
								if($nums < 1){
									?>
										<div class="alert alert-success alert-dismissible">
											<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
											<h4><i class="icon fa fa-success"></i> Info!</h4>
													User Does Not Exist
										</div>
									<?php
								}else{
									if(empty($new_password)){
										$sqlUser="UPDATE users SET username='$user_email', access='$Access_Rights', phonenumber='$phone_number' WHERE idusers='$user'";
										$edits="Phone Number, Access Rights, Username";
									}else{
										$sqlUser="UPDATE users SET username='$user_email', access='$Access_Rights', phonenumber='$phone_number', password='$new_password' WHERE idusers='$user'";
										$edits="Phone Number, Access Rights, Username, Password";
									}
									$resultUser = mysqli_query($dbc ,$sqlUser);
																		
									if($resultUser){
										$sql="INSERT INTO audit (action,date_time, user, userActedon)
											VALUES('Editing Personal Information : $edits to $user','$TimeAffected','$username', '$user')";
										$result = mysqli_query($dbc ,$sql);
										?>
											<div class="alert alert-success alert-dismissible">
												<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
												<h4><i class="icon fa fa-success"></i> Info!</h4>
														Request approved
											</div>
										<?php
									}else{
										?>
											<div class="alert alert-warning alert-dismissible">
												<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
												<h4><i class="icon fa fa-warning"></i> Info!</h4>
														Request not approved
											</div>
										<?php
									}									
								}
							}	
							
							
							?>
							
							<form name="" id="" action="Detailed" method="post">
                                    <div class="row">																			
										<div class="form-group col-lg-6">
											<label for="canapprove">Email Address<span class="required">*</span></label>
											<input type="email" placeholder="example@gmail.com" title="Please enter username" value="<?php echo $rwList['username'];?>" required name="username" id="username" class="form-control">   
                                        </div>
										
										<div class="form-group col-lg-6">
											<label for="canapprove">Phone Number<span class="required">*</span></label>
											<input type="text" title="Please enter Phone Number" required="" name="phone_number" value="<?php echo $rwList['phonenumber'];?>" id="phone_number" class="form-control">   
                                        </div>
										<div class="form-group col-lg-6">
											<label for="canapprove">New Password<span class="required">*</span></label>
											<input type="password" title="Please enter Phone Number" required="" name="new_password" value="" id="new_password" class="form-control">   
                                        </div>
										<div class="form-group col-lg-6">
                                            <label>Access Rights <span class="required">*</span></label>
                                            <select required class="form-control" name="Access_Rights">
												<option><?php echo $rwList['access'];?></option>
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
												<option>KWS Outpost</option>												
											</select>
                                        </div>
										
                                    </div>
                                
								<div class="text-right m-t-xs">
									<button type="submit" class="btn btn-success">Update Account</button>
									<input type="hidden" name="submitted_account" value="True">
									<input type="hidden" name="user" value="<?php echo $userid;?>">
								</div>
							</form>	
							
							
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
<script src="vendor/slimScroll/jquery.slimscroll.min.js"></script>
<script src="vendor/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="vendor/metisMenu/dist/metisMenu.min.js"></script>
<script src="vendor/iCheck/icheck.min.js"></script>
<script src="vendor/peity/jquery.peity.min.js"></script>
<script src="vendor/sparkline/index.js"></script>

<!-- App scripts -->
<script src="scripts/homer.js"></script>

</body>
</html>