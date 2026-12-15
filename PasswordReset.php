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
                <h3>PASSWORD REST</h3>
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
						
						$CheckUserQry = "SELECT * FROM users WHERE username='$username'";
						$resultCheckUser = mysqli_query($dbc,$CheckUserQry);
						$rowsUserCheck=mysqli_num_rows($resultCheckUser);	
						
						if($rowsUserCheck>0){							
							$id='Minet';
							$rand=mt_rand(10,999);
							$pass=$id.$rand;							
							$password=md5($pass);

							$resultsQrd=mysqli_fetch_array($resultCheckUser,MYSQLI_ASSOC);						
							$name=$resultsQrd['names'];
							$phonenumber=$resultsQrd['phonenumber'];
						
							$PolicyUpdate="UPDATE users SET password='$password' WHERE username='$username'";
							$ResultsTypeIn = mysqli_query($dbc, $PolicyUpdate) ;
							$rows_affected = mysqli_affected_rows($dbc);
							if( $rows_affected <1){  
								?>
								<div class="alert alert-danger alert-dismissible">
									<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
									<h4><i class="icon fa fa-warning"></i> Alert!</h4>
											An Error Occured. Try again
								</div>
								<?php	
							}else{
								$msgs="Hi $name, Your Password has been reset to $pass";
								$msgtosend="Hi $name, Your Password has been reset to $pass";
								$cellPhone=$username;
								
								$CellNo=$phonenumber;			
								$msg=$msgs;	
								$client=$name;
								$sendto=$name;
								$to=$username;
								$subject="Password Reset";
								
								include('sendemail.php');
								
								?>
								<div class="alert alert-success alert-dismissible">
									<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
									<h4><i class="icon fa fa-warning"></i> Info!</h4>
											We have Reset your Password and sent an email with the new Password <br><a class="btn btn-success btn-block" href='Login'>Login Here</a> 
								</div>
								<?php
							}
						}else{
							?>
							<div class="alert alert-warning alert-dismissible">
								<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
								<h4><i class="icon fa fa-warning"></i> Info!</h4>
										Account not Found 
							</div>
							<?php
						}
					}
					?>
                        <form action="PasswordReset" method='post'>
                            <div class="form-group">
                                <label class="control-label" for="username">Username (Email registered with us)</label>
                                <input type="email" placeholder="example@gmail.com" title="Please enter you username" required="" name="username" id="username" class="form-control">
                                <span class="help-block small">Your username to app</span>
                            </div>                            
                            <input type="hidden" name="submitted" value="True">
                            <input type="submit" value="Submit" class="btn btn-success btn-block">
							<br>
							<a href='login'>Login</a>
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