<?php
ob_start();
@session_start();
?>
<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Page title -->
    <title>::: HWC | Reporting Claim - Location :::</title>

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
                            <span>Location </span>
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
					<?php
							
						$ipAddress = $_SERVER['REMOTE_ADDR'];

						date_default_timezone_set("Africa/Nairobi");
						$time_out=date('Y/m/d h:i:sa');
						$TimeAffected=date('Y/m/d H:i:s');
						$Date=date('Y/m/d');

						include_once("ds/db_connect.php");						
							
					?>
                <div class="panel-heading">
                    <div class="panel-tools">
                        <a class="showhide"><i class="fa fa-chevron-up"></i></a>
                        <a class="closebox"><i class="fa fa-times"></i></a>
                    </div>
                   Claiming Category : <?php echo @$_SESSION['Claim_Category'] ;?>
                </div>
                <div class="panel-body">

                    <form name="" id="" action="loc" method="post">
                        <div class="text-center m-b-md" id="wizardControl">
							<a class="btn btn-default" href="claim">Step 1 - Category</a>
                            <a class="btn btn-primary" href="#">Step 2 - Location</a>
                            <a class="btn btn-default" href="#">Step 3 - Contact Details</a>
                        </div>
						<?php
							@session_start();	
							$ipAddress = $_SERVER['REMOTE_ADDR'];

							date_default_timezone_set("Africa/Nairobi");
							$time_out=date('Y/m/d h:i:sa');
							$TimeAffected=date('Y/m/d H:i:s');
							$Date=date('Y/m/d');
						
							include_once("ds/db_connect.php");	
							
							if(isset($_POST['submitted'])){							
								$County=mysqli_real_escape_string($dbc,$_POST['County']);
								$SubCounty=mysqli_real_escape_string($dbc,$_POST['SubCounty']);
								$ward=mysqli_real_escape_string($dbc,$_POST['ward']);
								$date_time=mysqli_real_escape_string($dbc,$_POST['date_time']);
								$exact_Location=mysqli_real_escape_string($dbc,$_POST['exact_Location']);
								$_SESSION['County']=$County;
								$_SESSION['SubCounty']=$SubCounty;
								$_SESSION['exact_Location']=$exact_Location;
								$_SESSION['date_time']=$date_time;
								$_SESSION['ward']=$ward;
								
								header('Location:contacts');
							}
						
							$result="SELECT * from county order by county ASC";
							$queryscounty=mysqli_query($dbc,$result);
						?>
                        <div class="tab-content">
                        <div id="step1" class="p-m tab-pane active">

                            <div class="row">
                                <div class="col-lg-3 text-center">
                                    <i class="pe-7s-map-marker fa-5x text-muted"></i>
                                    <p class="small m-t-md">
                                       Location
                                    </p>
                                </div>
                                <div class="col-lg-9">
                                    <div class="row">
																				
                                        <div class="form-group col-lg-3">
                                            <label>County in which it happened <span class="required">*</span></label>
											<select class="form-control" name="County" required id="County">
													<option><?php echo @$_SESSION['County']; ?></option>
                                                    <option>Taita Taveta</option>
                                                    <option>Laikipia</option>
                                                    <option>Baringo</option>
                                                    <option>Kajiado</option>
                                                    <option>Narok</option>
                                                    <option>Meru</option>

													<?php
													/*
                                                    while($county=mysqli_fetch_array($queryscounty,MYSQLI_ASSOC)){
														?>
													<option><?php echo $county['county']?></option>
													
													} */
                                                    ?>
											</select>
										</div>
										
										<div class="form-group col-lg-5">
                                            <label for="SubCounty">Sub County Where the incidence took place <span class="required">*</span></label>
											<select class="form-control select2" name='SubCounty' required id="SubCounty" >
												<option><?php echo @$_SESSION['SubCounty']; ?></option>
											</select>
                                        </div>
										
										<div id='conceal-note' class="form-group col-lg-4">
                                            <label>Date of Loss<span class="required">*</span></label>
                                            <input id="datefield" min='<?php echo '2023-12-10 12:00:00';?>' max='<?php echo date('Y-m-d H:i:s');?>' type="datetime-local" required value="<?php echo @$_SESSION['date_time']; ?>" class="form-control" name="date_time" placeholder="Date and Time of Loss">
                                        </div>
										<div id='conceal-note' class="form-group col-lg-6">
                                            <label>Ward Where the incidence took place<span class="required">*</span></label>
                                            <input type="text" required value="<?php echo @$_SESSION['ward']; ?>" id="" class="form-control" name="ward" placeholder="Ward">
                                        </div>
										<div id='conceal-note' class="form-group col-lg-6">
                                            <label>Exact Location Where the incidence took place<span class="required">*</span></label>
                                            <input type="text" required value="<?php echo @$_SESSION['exact_Location']; ?>" id="" class="form-control" name="exact_Location" placeholder="Exact Location">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-right m-t-xs">
                                <a class="btn btn-default prev" href="claim">Previous</a>
                                <button type="submit" class="btn btn-success next">Next</button>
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
<script>
function myFunction() {
  var x = document.getElementById("mySelect").value;
  if(x=='Yes'){
	$('#conceal-note').show();
  }else{
	 $('#conceal-note').hide();
  }
 
}

today = '2024-12-01;
document.getElementById("datefield").setAttribute("max", today);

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