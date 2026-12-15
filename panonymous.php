<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Page title -->
    <title>::: Partially anonymous | Personal Information :::</title>

    <!-- Place favicon.ico and apple-touch-icon.png in the root directory -->
    <!--<link rel="shortcut icon" type="image/ico" href="favicon.ico" />-->

    <!-- Vendor styles -->
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.css" />
    <link rel="stylesheet" href="vendor/metisMenu/dist/metisMenu.css" />
    <link rel="stylesheet" href="vendor/animate.css/animate.css" />
    <link rel="stylesheet" href="vendor/bootstrap/dist/css/bootstrap.css" />
    <link rel="stylesheet" href="vendor/sweetalert/lib/sweet-alert.css" />
	<link rel="stylesheet" href="vendor/toastr/build/toastr.min.css" />
    <!-- App styles -->
    <link rel="stylesheet" href="fonts/pe-icon-7-stroke/css/pe-icon-7-stroke.css" />
    <link rel="stylesheet" href="fonts/pe-icon-7-stroke/css/helper.css" />
    <link rel="stylesheet" href="styles/style.css">

 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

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
					<?php
						@session_start();	
						$ipAddress = $_SERVER['REMOTE_ADDR'];

						if(!isset($_SESSION['uniqueID']))
						{
							$_SESSION['uniqueID'] = 'WBlower'.@uniqid(true);
						}
						
						$Blower=$_SESSION['uniqueID'];

						date_default_timezone_set("Africa/Nairobi");
						$time_out=date('Y/m/d h:i:sa');
						$TimeAffected=date('Y/m/d H:i:s');
						$Date=date('Y/m/d');
					
						include_once("ds/db_connect.php");	
						
						if(isset($_POST['submitted'])){	
						
							$full_name=mysqli_real_escape_string($dbc,$_POST['full_name']);
							$phone_number=mysqli_real_escape_string($dbc,$_POST['phone_number']);
							$email_address=mysqli_real_escape_string($dbc,$_POST['email_address']);
							$contact_more_info=mysqli_real_escape_string($dbc,$_POST['contact_more_info']);
							$is_there_a_threat=mysqli_real_escape_string($dbc,$_POST['is_there_a_threat']);
							
							$selectsCase="SELECT addedby FROM incident WHERE SessionIDs='$Blower' AND phoeno='$phone_number'";
							$queryssCase=@mysqli_query($dbc,$selectsCase);
							$nums=mysqli_num_rows($queryssCase);
							
							if($nums>0){
								header("LOCATION: pcase");
							}else{

								$sql="INSERT INTO incident (addedby,email, phoeno, contact_formore,is_there_a_threat,SessionIDs) 
									VALUES ('$full_name','$email_address','$phone_number','$contact_more_info','$is_there_a_threat','$Blower')";
								$result = mysqli_query($dbc ,$sql);

								if($result){
									$sqlAudit="INSERT INTO audit (action,date_time, user) 
										VALUES ('Patially Annonymous - Registration','$TimeAffected','$Blower')";
									$resultAudit = mysqli_query($dbc ,$sqlAudit);

									header("LOCATION: pcase");
								}else{
									?>
										<div class="alert alert-danger">
											<strong>Alert!</strong> There was an error with your request
										  </div>
									<?php
								}
							}							
						}
						if(isset($_SESSION['uniqueID']))
						{							
							$SessionID=$_SESSION['uniqueID'];

							$selects="SELECT addedby,email, phoeno, contact_formore,is_there_a_threat FROM incident WHERE SessionIDs='$SessionID'";
							$queryss=@mysqli_query($dbc,$selects);
							$resultsQrd=mysqli_fetch_array($queryss,MYSQLI_ASSOC);						
								
						}


					?>
                    <form name="" novalidate id="" action="panonymous" method="post">

                        <div class="text-center m-b-md" id="wizardControl">
							<a class="btn btn-primary" href="#">Step 1 - Personal data</a>
                            <a class="btn btn-default" href="pcase">Step 2 - Incidence data</a>
                            <a class="btn btn-default" href="#">Step 3 - Case</a>
							

                        </div>

                        <div class="tab-content">
                        <div id="step1" class="p-m tab-pane active">

                            <div class="row">
                                <div class="col-lg-3 text-center">
                                    <i class="pe-7s-user fa-5x text-muted"></i>
                                    <p class="small m-t-md">
                                       If you selected to be partially anonymous, then your personal details will be known to only Minet staff who manages this reporting facility. <br><br>
			At no time are these details divulged to the individual(s) whom you are reporting. If needed, the Minet Legal team will contact you to obtain further information.
                                    </p>
                                </div>
                                <div class="col-lg-9">
                                    <div class="row">
                                        <div class="form-group col-lg-12">
                                            <label>Full Name</label>
                                            <input type="text" value="<?php echo @$resultsQrd['addedby']; ?>" required id="" class="form-control" name="full_name" placeholder="Full Name">
                                        </div>
                                        <div class="form-group col-lg-6">
                                            <label>Phone Number</label>
                                            <input type="text" value="<?php echo @$resultsQrd['phoeno']; ?>" required class="form-control" placeholder="Phone Number" name="phone_number">
                                        </div>
                                        <div class="form-group col-lg-6">
                                            <label>Email Address</label>
                                            <input type="email" value="<?php echo @$resultsQrd['email']; ?>" required id="" class="form-control" placeholder="Email Address" name="email_address">
                                        </div>
                                      
                                        <div class="form-group col-lg-6">
                                            <label>Can we contact you for more information</label>
                                            <select class="form-control" required name="contact_more_info">
												<option><?php echo @$resultsQrd['contact_formore']; ?></option>
												<option>Yes</option>
												<option>No</option>
											</select>
                                        </div>
										 <div class="form-group col-lg-6">
                                            <label>Is there a threat to your personal safety as a result of making this report?</label>
                                            <select class="form-control" required name="is_there_a_threat">
												<option><?php echo @$resultsQrd['is_there_a_threat']; ?></option>
												<option>Yes</option>
												<option>No</option>
											</select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-right m-t-xs">
                                <a class="btn btn-default prev" href="index.html">Back Home</a>
								<button type="submit" class="btn btn-default next">Next</button>
								<input type="hidden" name="submitted" value="True">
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
<script src="vendor/toastr/build/toastr.min.js"></script>
<!-- App scripts -->
<script src="scripts/homer.js"></script>

<script>
 $(function () {
		toastr.options = {
            "debug": false,
            "newestOnTop": false,
            "positionClass": "toast-top-center",
            "closeButton": true,
            "toastClass": "animated fadeInDown",
        };

        $('.homerDemo1').click(function (){
            toastr.info('Info - This is a custom Homer info notification');
        });

        $('.homerDemo2').click(function (){
            toastr.success('Success - This is a Homer success notification');
        });

        $('.homerDemo3').click(function (){
            toastr.warning('Warning - This is a Homer warning notification');
        });

        $('.homerDemo4').click(function (){
            toastr.error('Error - There was an error with your request');
        });
});
</script>
<script>

    $(function(){

        $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
            $('a[data-toggle="tab"]').removeClass('btn-primary');
            $('a[data-toggle="tab"]').addClass('btn-default');
            $(this).removeClass('btn-default');
            $(this).addClass('btn-primary');
        })

        $('.next').click(function(){
            var nextId = $(this).parents('.tab-pane').next().attr("id");
            $('[href=#'+nextId+']').tab('show');
        })

        $('.prev').click(function(){
            var prevId = $(this).parents('.tab-pane').prev().attr("id");
            $('[href=#'+prevId+']').tab('show');
        })

        $('.submitWizard').click(function(){

            var approve = $(".approveCheck").is(':checked');
            if(approve) {
                // Got to step 1
                $('[href=#step1]').tab('show');

                // Serialize data to post method
                var datastring = $("#simpleForm").serialize();

                // Show notification
                swal({
                    title: "Thank you!",
                    text: "You approved our example form!",
                    type: "success"
                });
//            Example code for post form
//            $.ajax({
//                type: "POST",
//                url: "your_link.php",
//                data: datastring,
//                success: function(data) {
//                    // Notification
//                }
//            });
            } else {
                // Show notification
                swal({
                    title: "Error!",
                    text: "You have to approve form checkbox.",
                    type: "error"
                });
            }
        })
    });
</script>

</body>
</html>