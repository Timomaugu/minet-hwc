<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Page title -->
    <title>::: Minet Insurance Brokers Ltd :::</title>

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
<body class="blank">

<!-- Simple splash screen-->
<div class="splash"> <div class="color-line"></div><div class="splash-title"><h1>Minet Insurance Brokers Ltd </p><div class="spinner"> <div class="rect1"></div> <div class="rect2"></div> <div class="rect3"></div> <div class="rect4"></div> <div class="rect5"></div> </div> </div> </div>
<!--[if lt IE 7]>
<p class="alert alert-danger">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
<![endif]-->

<div class="color-line"></div>

<div class="back-link">
    <a href="claim" class="btn btn-primary">Back to Reporting Page</a>
</div>

<div class="login-container">
    <div class="row">
        <div class="col-md-12">
            <div class="text-center m-b-md">
                <h3>PLEASE LOGIN TO APP</h3>
            </div>
            <div class="hpanel">
                <div class="panel-body">
				<?php
					@session_start();	
						$ipAddress = $_SERVER['REMOTE_ADDR'];

						date_default_timezone_set("Africa/Nairobi");
						$time_out=date('Y/m/d h:i:sa');
						$TimeAffected=date('Y/m/d H:i:s');
						$Date=date('Y/m/d');
					
						include_once("ds/db_connect.php");
											
					if(isset($_POST['submitted'])){
							
						$username=mysqli_real_escape_string($dbc,$_POST['username']);
						$password=md5(mysqli_real_escape_string($dbc,$_POST['password']));
					
						$select="SELECT * FROM users WHERE username='$username' AND password='$password'";
						$querys=@mysqli_query($dbc,$select);
						$rw=@mysqli_fetch_array($querys,MYSQLI_ASSOC);
						$numrows=mysqli_num_rows($querys);
						
						$selectCheckNums="SELECT * FROM users WHERE username='$username'";
						$querysNums=@mysqli_query($dbc,$selectCheckNums);
						$rwCheckNums=@mysqli_fetch_array($querysNums,MYSQLI_ASSOC);
						$numsitself=@$rwCheckNums['nums'];
						
						if($numsitself==''){
							$nums=0;
						}else{
							$nums=$numsitself;
						}
						if($numsitself>10){
							?>
								<div class="alert alert-warning alert-dismissible">
										<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
										<h4><i class="icon fa fa-warning"></i> Info!</h4>
												Account has been locked out.
									</div>
								<?php
						}else{
						
						if ($numrows <1) {
							$insertauditUPDATEpass="UPDATE users SET nums=$nums+1 WHERE username='$username'";
							$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
							?>
								<div class="alert alert-warning alert-dismissible">
									<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
									<h4><i class="icon fa fa-warning"></i> Info!</h4>
											Kindly check username / Password
								</div>
							<?php
						}elseif($numrows >0){
							$insertauditUPDATEpass="UPDATE users SET nums=0 WHERE username='$username'";
							$queryauditUpdates=mysqli_query($dbc,$insertauditUPDATEpass);
							
							$_SESSION['userlogs_d']=$username;							
						
							$insertaudit="INSERT INTO audit(user,action,date_time) 
							VALUE('$username','User Successful Log in','$TimeAffected')";
							$queryaudit=mysqli_query($dbc,$insertaudit);
							
							$access=$rw['access'];
							$_SESSION['_acc_']=$access;
														
							header("Location:Claimant");
														
						}
					}
						
				}						
	?>
                        <form action="Claimant_logs.php" method='post'>
                            <div class="form-group">
                                <label class="control-label" for="username">Mobile Phone Number</label>
                                <input type="text" placeholder="0700000000" title="Please enter your Mobile phone number" required="" name="username" id="username" class="form-control">
                                <span class="help-block small">Mobile Phone Number</span>
                            </div>
                            <div class="form-group">
                                <label class="control-label" for="password">ID Number</label>
                                <input type="password" title="Please enter your password" placeholder="******" required="" name="password" id="password" class="form-control">
                                <span class="help-block small">ID Number</span>
                            </div>
                            <input type="hidden" name="submitted" value="True">
                            <input type="submit" value="Submit" class="btn btn-success btn-block">
                        </form>
                </div>
            </div>
        </div>
    </div>
 

    <div class="row">
        <div class="col-md-12 text-center">
            <strong>Minet Insurance Brokers Ltd</strong> - Copyright <?php echo date('Y')?>
        </div>
    </div>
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