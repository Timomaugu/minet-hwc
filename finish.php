<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;



ob_start();

?>
<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Page title -->
    <title>::: HWC | Claims :::</title>

    <!-- Place favicon.ico and apple-touch-icon.png in the root directory -->
    <!--<link rel="shortcut icon" type="image/ico" href="favicon.ico" />-->

    <!-- Vendor styles -->
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.css" />
    <link rel="stylesheet" href="vendor/metisMenu/dist/metisMenu.css" />
    <link rel="stylesheet" href="vendor/animate.css/animate.css" />
    <link rel="stylesheet" href="vendor/bootstrap/dist/css/bootstrap.css" />
    <link rel="stylesheet" href="vendor/sweetalert/lib/sweet-alert.css" />

    <!-- App styles -->
    <link rel="stylesheet" href="fonts/pe-icon-7-stroke/css/pe-icon-7-stroke.css" />
    <link rel="stylesheet" href="fonts/pe-icon-7-stroke/css/helper.css" />
    <link rel="stylesheet" href="styles/style.css">

</head>
<body class="fixed-navbar fixed-sidebar">

<!-- Simple splash screen-->
<div class="splash"> <div class="color-line"></div><div class="splash-title"><h1>Minet Insurance Brokers Ltd</h1>
<div class="spinner"> 
<div class="rect1"></div> <div class="rect2"></div> <div class="rect3"></div> <div class="rect4"></div> <div class="rect5">
</div> </div> </div> </div>
<!--[if lt IE 7]>
<p class="alert alert-danger">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
<![endif]-->

<!-- Header -->
<div id="header">
    <div class="color-line">
    </div>
    <div id="logo" class="light-version">
        <span>
            Claims
        </span>
    </div>
    <nav role="navigation">
        <div class="header-link hide-menu"><i class="fa fa-bars"></i></div>
    </nav>
</div>

<!-- Navigation -->
<aside id="menu">
    <div id="navigation">
       
    </div>
</aside>

<!-- Main Wrapper -->
<div id="wrapper">

    <div class="small-header">
        <div class="hpanel">
            <div class="panel-body">
                <div id="hbreadcrumb" class="pull-right">
                    <ol class="hbreadcrumb breadcrumb">
                        <li><a href="index.html">Index</a></li>
                        <li>
                            <span>Reporting</span>
                        </li>
                        <li class="active">
                            <span> Claims </span>
                        </li>
                    </ol>
                </div>
                
            </div>
        </div>
    </div>

<div class="content">

    <div class="row">
        <div class="col-lg-12">
            <div class="hpanel">
                <div class="panel-heading">
                    <div class="panel-tools">
                        <a class="showhide"><i class="fa fa-chevron-up"></i></a>
                        <a class="closebox"><i class="fa fa-times"></i></a>
                    </div>
                   Claiming Category : <?php echo @$_SESSION['Claim_Category'] ;?>
                </div>
                <div class="panel-body">

                    <form name="simpleForm" novalidate id="simpleForm" action="pcasedetails" method="post" enctype="multipart/form-data">

                        <div class="text-center m-b-md" id="wizardControl">
							<a class="btn btn-default" href="#">Step 1 - Category</a>
                            <a class="btn btn-default" href="#">Step 2 - Location</a>
                            <a class="btn btn-default" href="#">Step 3 - Contact Details</a>
                            <a class="btn btn-primary" href="#">Step 4 - Finish</a>
                        </div>
						<?php
						

						@session_start();	
						$ipAddress = $_SERVER['REMOTE_ADDR'];

						date_default_timezone_set("Africa/Nairobi");
						$time_out=date('Y/m/d h:i:sa');
						$TimeAffected=date('Y/m/d H:i:s');
						$Date=date('Y/m/d');
					
						include_once("ds/db_connect.php");	
						
						$Phone_Number=@$_SESSION['Phone_Number'];
						$Your_Name=@$_SESSION['Your_Name'];
						$County=@$_SESSION['County'];
						$SubCounty=@$_SESSION['SubCounty'];
						$ward=@$_SESSION['ward'];
						$exact_Location=@$_SESSION['exact_Location'];
						$Claim_Category=@$_SESSION['Claim_Category'];
							
						$Pricipal_Phone_Number=@$_SESSION['Pricipal_Phone_Number'];	
						$_reporterYour_Name=@$_SESSION['_reporterYour_Name'];	
						$rportingas=@$_SESSION['rportingas'];

						$selectsCase="SELECT names,username FROM users WHERE subcounty='$SubCounty'";
						$queryssCase=@mysqli_query($dbc,$selectsCase);
						while($rwsDetails=@mysqli_fetch_array($queryssCase,MYSQLI_ASSOC)){
							$names=$rwsDetails['names'];
							$toEmail=$rwsDetails['username'];
						
							$msgtosend="A claim has been loged. <br><br>
							<b>Reported By information</b> <br><br>
							<hr>
							Full Name : $_reporterYour_Name <br>
							Phone Number : $Phone_Number <br>
							<br>
							<b>Claimant Personal information</b> <br><br>
							<hr>
							Full Name : $Your_Name <br>
							Phone Number : $Pricipal_Phone_Number <br>
							<br>
							<b>Claim Information</b> <br><br>
							<hr>
							Claim Category : $Claim_Category<br>
							County : $County<br>
							Sub County : $SubCounty<br>
							Ward : $ward<br>
							Exact Location : $exact_Location<br>
							<br>
							<b>Regards </b><br>
							HWC Tech Hub";
							
							$subject='Claim Reported';
							$to=$toEmail;
							$sendto=$names;
							$client=$Your_Name;
							
							//require("sendemail.php");
						}							
						

						date_default_timezone_set("Africa/Nairobi");
						$time_out=date('y/m/d H:i:s');

						unset($_SESSION['uniqueID']);

						// Unset all session values
						$_SESSION = array();
						// get session parameters 
						$params = session_get_cookie_params();

						// Delete the actual cookie.
						setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
						// Destroy session
						session_destroy();

					?>
                        <div class="tab-content">
                        <div id="step1" class="p-m tab-pane active">

                            <div id="step3" class="tab-pane">
								<div class="row text-center m-t-lg m-b-lg">
									<div class="col-lg-12">
										<i class="pe-7s-check fa-5x text-muted"></i>
										<p class="small m-t-md">
											<strong>Success</strong>. Your claim has been submitted. You will get a call from a representative.
										</p>
									</div>
									
								</div>
								<div class="text-right m-t-xs">
									<a class="btn btn-success " href="claim">Submit Another Case</a>
								</div>
							</div>
                        </div>                    
                    </form>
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
<script src="vendor/sweetalert/lib/sweet-alert.min.js"></script>

<!-- App scripts -->
<script src="scripts/homer.js"></script>

</body>
</html>