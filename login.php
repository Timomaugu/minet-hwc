<?php
error_reporting(0);
// This legacy page prints HTML before it handles the POST. Buffer it so the
// header("Location: ...") redirects after a successful login still work.
ob_start();
?>
<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Page title -->
    <title>::: Minet Insurance Brokers Ltd :::</title>

    <!-- Safety net: never leave the loading splash stuck. It must be inline and
         high in <head>, because a PHP fatal further down can truncate the page
         before the vendor scripts at the bottom are ever loaded. -->
    <script>
    (function () {
        function hideSplash() {
            var s = document.querySelector('.splash');
            if (s) { s.style.display = 'none'; }
        }
        document.addEventListener('DOMContentLoaded', hideSplash);
        window.addEventListener('load', hideSplash);
        setTimeout(hideSplash, 2000);
    })();
    </script>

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
            
            <div class="hpanel">
                <div class="panel-body">
					<div class="text-center m-b-md">
						<img src="images/logo.png">
						<h3>STATE DEPARTMENT FOR WILDLIFE</h3>
					</div>
				<?php
					@session_start();	
						$ipAddress = $_SERVER['REMOTE_ADDR'];

						date_default_timezone_set("Africa/Nairobi");
						$time_out=date('Y/m/d h:i:sa');
						$TimeAffected=date('Y/m/d H:i:s');
						$Date=date('Y/m/d');
					
						include_once("ds/db_connect.php");
						// PHP 8.1+ makes mysqli throw on SQL errors. This page uses the old
						// @mysqli_query() style, so keep a failed query from aborting the
						// page mid-HTML (which leaves the loading splash on screen).
						mysqli_report(MYSQLI_REPORT_OFF);
											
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
						$numsitself=$rwCheckNums['nums'];
						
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
						
							// audit.userActedon is NOT NULL with no default; supply it so this
							// log entry can never abort a successful login.
							$insertaudit="INSERT INTO audit(user,userActedon,action,date_time) 
							VALUE('$username','$username','User Successful Log in','$TimeAffected')";
							$queryaudit=mysqli_query($dbc,$insertaudit);
							
							$access=$rw['access'];
							$_SESSION['_acc_']=$access;
														
							if($access=='Admin'){
								header("Location:users");
							}elseif($access=='CVO'){
								header("Location:cvo");
							}elseif($access=='Underwriter' OR $access=='Consultant'){
								header("Location:Underwriter");
							}elseif($access=='KWS Outpost' OR $access=='GOK'){								
								header("Location:kws");
							}elseif($access=='Crop Assessor'){
								header("Location:cropassessor");
							}elseif($access=='Loss Adjuster'){								
								header("Location:lossadjuster");
							}elseif($access=='Investigator'){
								header("Location:investigator");
							}elseif($access=='Paravet'){								
								header("Location:paravet");
							}elseif($access=='Doctor'){
								header("Location:doctor");
							}elseif($access=='Broker'){
								header("Location:SchemeAdmin");
							}elseif($access=='CWCC'){
								header("Location:cwcc");
							}elseif($access=='Police Post'){
								header("Location:police");
							}elseif($access=='Call Centre'){
								header("Location:call_centre");
							}elseif($access=='Finance Team' OR $access=='CFO' OR $access=='AIE' OR $access=='PS' OR $access=='Finance Level 2' OR $access=='Head of Account' ){
								header("Location:fin_team");
							}else{
								header("Location:Claimant");
							}							
						}
					}
						
				}						
	?>
                        <form action="login.php" method='post'>
						
                            <div class="form-group">
                                <label class="control-label" for="username">Username</label>
                                <input type="text" placeholder="example@gmail.com" title="Please enter you username" required="" name="username" id="username" class="form-control">
                                <span class="help-block small">Your username to app</span>
                            </div>
                            <div class="form-group">
                                <label class="control-label" for="password">Password</label>
                                <input type="password" title="Please enter your password" placeholder="******" required="" name="password" id="password" class="form-control">
                                <span class="help-block small">Your password</span>
                            </div>
                            <input type="hidden" name="submitted" value="True">
                            <input type="submit" value="Submit" class="btn btn-success btn-block">
							<br>
							<a href='PasswordReset'>Request Password Reset</a>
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