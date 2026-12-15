<?php
include_once("config/General.php");
?>
<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Page title -->
    <title>::: Password Reset :::</title>

    <!-- Place favicon.ico and apple-touch-icon.png in the root directory -->
    <!--<link rel="shortcut icon" type="image/ico" href="favicon.ico" />-->

    <!-- Vendor styles -->
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.css" />
    <link rel="stylesheet" href="vendor/metisMenu/dist/metisMenu.css" />
    <link rel="stylesheet" href="vendor/animate.css/animate.css" />
    <link rel="stylesheet" href="vendor/bootstrap/dist/css/bootstrap.css" />

    <!-- App styles -->
    <link rel="stylesheet" href="fonts/pe-icon-7-stroke/css/pe-icon-7-stroke.css" />
    <link rel="stylesheet" href="fonts/pe-icon-7-stroke/css/helper.css" />
    <link rel="stylesheet" href="styles/style.css">

</head>
<body class="fixed-navbar fixed-sidebar">

<div class="splash"> <div class="color-line"></div><div class="splash-title"><h1>State Department for Wildlife</h1><div class="spinner"> <div class="rect1"></div> <div class="rect2"></div> <div class="rect3"></div> <div class="rect4"></div> <div class="rect5"></div> </div> </div> </div>
<!--[if lt IE 7]>
<p class="alert alert-danger">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
<![endif]-->

<?php
require('header.php');
require('leftmenu.php');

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
                        <span>Profile</span>
                    </li>
                    <li class="active">
                        <span>Password</span>
                    </li>
                </ol>
            </div>
            <h2 class="font-light m-b-xs">
                Password Reset
            </h2>
            <small>Password Management</small>
        </div>
    </div>
</div>
<?php
require("Phpmailer/class.PHPMailer.php");
@session_start();	
$ipAddress = $_SERVER['REMOTE_ADDR'];

$user_request = mysqli_real_escape_string($dbc,base64_decode($_REQUEST['user'])); 

if(empty($user_request)){
	if(empty($_SESSION['curr_usr_d'])){
		$added_by_username = $_SESSION['userlogs_d'];
		$_SESSION['curr_usr_d'] = $_SESSION['userlogs_d'];
	}else{
		$added_by_username = $_SESSION['curr_usr_d'];
	}
}else{
	$added_by_username = $user_request;
	$_SESSION['curr_usr_d'] = $user_request;
}

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d h:i:sa');
$TimeAffected=date('Y/m/d H:i:s');
$Date=date('Y/m/d');

include_once("ds/db_connect.php");	

$claim_check_="SELECT username,idusers,names,phonenumber,datecreated,access FROM users WHERE username ='$added_by_username'";
$checkque_user=@mysqli_query($dbc,$claim_check_);	
$rw_logged=@mysqli_fetch_array($checkque_user,MYSQLI_ASSOC);
$added_by=$rw_logged['idusers'];

?>
<div class="content animate-panel">
    <div class="row">
        <div class="col-md-3">
            <div class="hpanel">
                <div class="panel-body">
                    <ul class="h-list m-t">
                        <li><a href="acc_details?usr=<?php echo base64_encode($added_by_username);?>"><i class="fa fa-user"></i> Profile</a></li>
                        <li class="active"><a href="password_areset"><i class="fa fa-key text-info"></i> Password Management</a></li>
                    </ul>
                </div>
            </div>
        </div>
		
        <div class="col-md-9">
            <div class="row">			
				<div class="col-lg-12">
					<div class="hpanel">					
						<ul class="nav nav-tabs">
							<li class="active"><a data-toggle="tab" href="#tab-1">Password Reset</a></li>
						</ul>
						<?php
						if(isset($_POST['submitted'])){	
							$o_password=md5(mysqli_real_escape_string($dbc,$_POST['o_password']));
							$n_password=md5(mysqli_real_escape_string($dbc,$_POST['n_password']));
							$n_c_password=mysqli_real_escape_string($dbc,$_POST['n_password']);
							$c_password=md5(mysqli_real_escape_string($dbc,$_POST['c_password']));
							$added_by_username = $_SESSION['curr_usr_d'];
							
							$uppercase = preg_match('@[A-Z]@', $n_c_password);
							$lowercase = preg_match('@[a-z]@', $n_c_password);
							$number    = preg_match('@[0-9]@', $n_c_password);
							$specialChars = preg_match('@[^\w]@', $n_c_password);
							
							if($n_password !=$c_password){
								?>
									<div class="alert alert-danger">
										<strong>Alert!</strong> Kindly make sure that the New Password is same as confirmed Password
									</div>
								<?php
							}elseif(!$uppercase || !$lowercase || !$number || !$specialChars || strlen($n_c_password) < 8) {
								?>
									<div class="alert alert-danger">
										<strong>Alert!</strong> Password should be at least 8 characters in length and should include at least one upper case letter, one number, and one special character.
									</div>
								<?php
							}else{
								$pass_check_="SELECT password FROM users WHERE username ='$added_by_username'";
								$check_user=@mysqli_query($dbc,$pass_check_);	
								$rw_logged_pass=@mysqli_fetch_array($check_user,MYSQLI_ASSOC);
								$password=$rw_logged_pass['password'];
								
								if($password==$o_password){
									$update_pass="UPDATE users SET password='$n_password' WHERE username ='$added_by_username'";
									$check_pass_user=@mysqli_query($dbc,$update_pass);
									
									if($check_pass_user){
										$insertaudit="INSERT INTO audit(user,action,date_time) 
											VALUE('$added_by_username','Changing My password','$time_out')";
										$queryaudit=mysqli_query($dbc,$insertaudit);
										?>
											<div class="alert alert-success">
												<strong>success !</strong> Password updated												
											</div>
										<?php
									}else{
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> Sorry But we could not update your password. Kindly try again
											</div>
										<?php
									}
								}else{
									?>
										<div class="alert alert-danger">
											<strong>Alert!</strong> Current Password does not match your Password 
										</div>
									<?php
								}
							}
						}
						?>						
						<div class="tab-content">
							<div id="tab-1" class="tab-pane active">
								<div class="panel-body">
									<form name="" id="" action="password_areset" method="post" enctype="multipart/form-data">
										<div class="row">	
											<div id='conceal-note' class="form-group col-lg-12">
												<label>Current Password</label><span class="required">*</span></label>
												<input type="password" id="" class="form-control" name="o_password" required placeholder="Current Password">
											</div>	
											<div id='conceal-note' class="form-group col-lg-12">
												<label>New Password</label><span class="required">*</span></label>
												<input type="password" id="" class="form-control" name="n_password" required placeholder="New Password">
											</div>
											<div id='conceal-note' class="form-group col-lg-12">
												<label>Confirm New Password</label><span class="required">*</span></label>
												<input type="password" id="" class="form-control" name="c_password" required placeholder="Confirm New Password">
											</div>											
										</div>
										<div class="text-right m-t-xs">
											<button type="submit" class="btn btn-success">Update Password</button>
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
		
    </div>
</div>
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
<!-- App scripts -->
<script src="scripts/homer.js"></script>
</body>
</html>