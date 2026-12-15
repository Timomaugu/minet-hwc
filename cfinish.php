<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Page title -->
    <title>::: Partially anonymous | Case Details :::</title>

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
            Partially anonymous Reporting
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
                            <span>Partially anonymous </span>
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
                   Partially anonymous
                </div>
                <div class="panel-body">

                    <form name="simpleForm" novalidate id="simpleForm" action="pcasedetails" method="post" enctype="multipart/form-data">

                        <div class="text-center m-b-md" id="wizardControl">
							<a class="btn btn-default" href="">Step 1 - Personal data</a>
                            <a class="btn btn-default" href="">Step 2 - Incidence data</a>
                            <a class="btn btn-default" href="#">Step 3 - Case</a>
                            <a class="btn btn-primary" href="#">Step 4 - Finish</a>
                        </div>
						<?php
						require("Phpmailer/class.PHPMailer.php");
						@session_start();
						
						$ipAddress = $_SERVER['REMOTE_ADDR'];

						date_default_timezone_set("Africa/Nairobi");
						$time_out=date('Y/m/d h:i:sa');
						$TimeAffected=date('Y/m/d H:i:s');
						$Date=date('Y/m/d');

						include_once("ds/db_connect.php");	
						
						if(!isset($_SESSION['uniqueID']))
						{
							header("LOCATION: index.html");
						}
						
						$Blower=$_SESSION['uniqueID'];

						$selectsCase="SELECT * FROM incident WHERE SessionIDs='$Blower'";
						$queryssCase=@mysqli_query($dbc,$selectsCase);
						$rwsDetails=@mysqli_fetch_array($queryssCase,MYSQLI_ASSOC);

						$addedby=$rwsDetails['addedby'];
						$dateofincidence=$rwsDetails['dateofincidence'];
						$email=$rwsDetails['email'];
						$phoeno=$rwsDetails['phoeno'];
						$contact_formore=$rwsDetails['contact_formore'];
						$department=$rwsDetails['department'];
						$city=$rwsDetails['city'];
						$discussedyourmatter=$rwsDetails['discussedyourmatter'];
						$managementaware=$rwsDetails['managementaware'];
						$wereyoupresent=$rwsDetails['wereyoupresent'];
						$threattoyourpersonalsafety=$rwsDetails['threattoyourpersonalsafety'];
						$perpetratordetails=$rwsDetails['perpetratordetails'];
						$istheincidentongoing=$rwsDetails['istheincidentongoing'];
						$type=$rwsDetails['type'];
						$is_there_a_threat=$rwsDetails['is_there_a_threat'];
						$concealed=$rwsDetails['concealed'];
						$incident=$rwsDetails['incident'];

						$msgtosend="A case has been sent. <br><br>
						<b>Personal data</b> <br><br>
						Full Name : $addedby <br>
						Phone Number : $phoeno <br>
						Email Address : $email <br>
						Can we contact you for more information : $contact_formore <br>
						Is there a threat to your personal safety as a result of making this report? : $is_there_a_threat <br>
						<br>
						<b>Incidence data</b> <br><br>
						County in which it happened : $city <br>
						Did you discuss your matter with somebody else : $discussedyourmatter <br>
						Is Minet Management aware of this : $managementaware <br>
						Did anyone attempt to conceal this incidence : $concealed <br>
						Were you present when the incidence happened? : $wereyoupresent <br>
						Is the incidence on going? : $istheincidentongoing <br>
						Perpetrator Details : $perpetratordetails <br>
						<br>
						<b>Case</b> <br><br>
						Incidence Description : $incident <br>
						Date & time of occurence : $dateofincidence <br><br>
						Regards";
						
						$subject='Case Reported';
						$to='Stacy.Gachanja@minet.co.ke';
						$cc='Rachel.Mwenda@minet.co.ke';
						$sendto='Team';
						require("sendemail.php");
						
						
						$msgtosend="Thank you for taking the time to report your concern(s).  We assure you that your concern(s) will be treated with confidentiality and high importance. 
							<br><br>
							Feel free to contact us in case you have further information/evidence on your raised concern. 
							<br><br>
						Regards<br>
						Minet Kenya Insurance Brokers Limited";
						
						$subject='Case Reported';			
						$to=$email;
						$sendto='Whistleblower';
						require("sendemail.php");				
						
						
						ob_start();
						error_reporting(E_ALL^E_NOTICE);
						//login status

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
											<strong>Success</strong>. Your case has been submitted. Thanks for your continued support
										</p>
									</div>
									
								</div>
								<div class="text-right m-t-xs">
									<a class="btn btn-success " href="index.html">Submit Another Case</a>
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