<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Page title -->
    <title>::: HWC | Reporting Claim :::</title>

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
	
	<script>
        (function(w,d,u){
                var s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/60000|0);
                var h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h);
        })(window,document,'https://contactcentre.minet.co.ke/upload/crm/site_button/loader_2_vlvlbp.js');
</script>

</head>





<!--<script> (function (d, w, c) { if(!d.getElementById("spd-busns-spt")) { var n = d.getElementsByTagName('script')[0], s = d.createElement('script'); var loaded = false; s.id = "spd-busns-spt"; s.async = "async"; s.setAttribute("data-self-init", "false"); s.setAttribute("data-init-type", "opt"); s.src = 'https://cdn.freshbots.ai/assets/share/js/freshbots.min.js'; s.setAttribute("data-client", "24520d717f907529ec6fc3b967de642a47ff1bf6"); s.setAttribute("data-bot-hash", "0a333fd3a6e5ac04c3a6f0732312fb7bb3c932e4"); s.setAttribute("data-env", "prod"); s.setAttribute("data-region", "us"); if (c) { s.onreadystatechange = s.onload = function () { if (!loaded) { c(); } loaded = true; }; } n.parentNode.insertBefore(s, n); } }) (document, window, function () { Freshbots.initiateWidget({ autoInitChat: false, getClientParams: function () { return ; } }, function(successResponse) { }, function(errorResponse) { }); }); </script>-->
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
            Claim Reporting
        </span>
    </div>
    <nav role="navigation">
        <div class="header-link hide-menu"><i class="fa fa-bars"></i></div>
    </nav>
</div>
<?php
@session_start();	
$ipAddress = $_SERVER['REMOTE_ADDR'];

date_default_timezone_set("Africa/Nairobi");
$time_out=date('Y/m/d h:i:sa');
$TimeAffected=date('Y/m/d H:i:s');
$Date=date('Y/m/d');

include_once("ds/db_connect.php");	

if(!isset($_SESSION['uniqueID'])){
   $_SESSION['uniqueID'] = @uniqid('Cart', true);
}	
$items_logged=@$_SESSION['uniqueID'];
$url=$_SERVER['REQUEST_URI'];

if(!isset($_COOKIE['user_access'])) {
	$cookie_name = "user_access";
	$cookie_value = $_SESSION['uniqueID'];
	setcookie($cookie_name, $cookie_value, time() + (1 * 365 * 24 * 60 * 60), "/"); 
	
	header("LOCATION:consents?page=$url");
	
} else {
	$cookie=$_COOKIE["user_access"];
	
	$Check_consent = "SELECT * FROM consent WHERE session='$cookie'";
	$resultConsent= mysqli_query($dbc,$Check_consent) or die(mysqli_error($dbc));					
	$rowsUser_consent=mysqli_num_rows($resultConsent);
	
	if($rowsUser_consent < 1){	
		header("LOCATION:consents?page=$url");
	}
}
?>
<!-- Navigation -->
<aside id="menu">
    <div id="navigation">
		<div class="profile-picture">
            <a href="Dashboards">
                <img src="images/profile.jpg" class="img-circle m-b" alt="logo">
            </a>
            <div class="stats-label text-color">
                <span class="font-extra-bold font-uppercase">Claimant</span>                            
            </div>
        </div>
        <ul class="nav" id="side-menu"> 			
			<li>
				<a href="Claimant_logs"> <span class="nav-label"><i class="pe-7s-unlock" style="color:green"></i> Log in</span></a>                
			</li>
		</ul>
    </div>
</aside>

<!-- Main Wrapper -->
<div id="wrapper">

    <div class="small-header">
        <div class="hpanel">
            <div class="panel-body">
                <div id="hbreadcrumb" class="pull-right">
                    <ol class="hbreadcrumb breadcrumb">
                        <li><a href="index">Index</a></li>
                        <li>
                            <span>Reporting</span>
                        </li>
                        <li class="active">
                            <span>Claim </span>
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
                   Claiming
                </div>
                <div class="panel-body">
					<?php
						
						
						if(isset($_POST['sub'])){							
							$Claim_Category=mysqli_real_escape_string($dbc,$_POST['Claim_Category']);
							$_SESSION['Claim_Category']=$Claim_Category;
														
							header('Location:loc');
						}
					?>
                    <form name="" id="" action="claim" method="post">
                        <div class="text-center m-b-md" id="wizardControl">
                            <a class="btn btn-primary" href="#">Step 1 - Category</a>
                            <a class="btn btn-default" href="#">Step 2 - Location</a>
                            <a class="btn btn-default" href="#">Step 3 - Contact Details</a>
                        </div>
						
                        <div class="tab-content">
                        <div id="step1" class="p-m tab-pane active">

                            <div class="row">
                                <div class="col-lg-3 text-center">
                                    <i class="pe-7s-umbrella fa-5x text-muted"></i>
                                </div>
                                <div class="col-lg-9">
                                    <div class="row">
										<div class="form-group col-lg-12">
                                            <label>Claiming category</label>
                                            <select required class="form-control"  onchange="this.form.submit()" name="Claim_Category">
												<option><?php echo @$_SESSION['Claim_Category']; ?></option>
												<option>Injury</option>
												<option>Death</option>
												<option>Livestock</option>
												<option>Crop Damage</option>
												<option>Property Damage</option>
											</select>
                                        </div>                                       
                                    </div>
                                </div>
                            </div>

                            <div class="text-right m-t-xs">
                                <a class="btn btn-default prev" href="panonymous">Previous</a>
                                <button type="submit" class="btn btn-success next">Next</button>
								<input type="hidden" name="sub" value="True">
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
<script>
function myFunction() {
  var x = document.getElementById("mySelect").value;
  if(x=='Yes'){
	$('#conceal-note').show();
  }else{
	 $('#conceal-note').hide();
  }
 
}
</script>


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