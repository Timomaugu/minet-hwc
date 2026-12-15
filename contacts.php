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
    <title>::: HWC | Reporting Claim - Contacts :::</title>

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
                            <span>Contacts Details </span>
                        </li>
                    </ol>
                </div>
                
            </div>
        </div>
    </div>

<div class="content">
<?php							
	$ipAddress = $_SERVER['REMOTE_ADDR'];

	date_default_timezone_set("Africa/Nairobi");
	$time_out=date('Y/m/d h:i:sa');
	$TimeAffected=date('Y/m/d H:i:s');
	$Date=date('Y/m/d');

	include_once("ds/db_connect.php");	
    define("LOG_FILE", "logs/HWC_Export.log");							
?>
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

                    <form name="" id="" action="contacts" method="post">

                        <div class="text-center m-b-md" id="wizardControl">
							<a class="btn btn-default" href="claim">Step 1 - Category</a>
                            <a class="btn btn-default" href="loc">Step 2 - Location</a>
                            <a class="btn btn-primary" href="#">Step 3 - Contact Details</a>

                        </div>
						<?php
						@session_start();	
						$ipAddress = $_SERVER['REMOTE_ADDR'];
						
						date_default_timezone_set("Africa/Nairobi");
						$time_out=date('Y/m/d h:i:sa');
						$TimeAffected=date('Y/m/d H:i:s');
						$Date=date('Y/m/d');
                        $Dat_es=date('Y-m-d');
                        $ti_mes=date('H:i:s');
                        $dates_times=$Dat_es.'T'.$ti_mes.'.000+0000';
					
						include_once("ds/db_connect.php");	
						
						if(isset($_POST['submitted'])){	
							
							$ID_Number=@mysqli_real_escape_string($dbc,$_POST['ID_Number']);
							$IDNo=$ID_Number;
							
							include('iprs/iprscheck.php');				
							header('Content-Type: text/html; charset=UTF-8');						
							if(empty($fullname)){
								$Your_Name=mysqli_real_escape_string($dbc,$_POST['Pricipal_Name']);
							}else{
								$Your_Name=$fullname;
							}
							
													
							$mode_payment=mysqli_real_escape_string($dbc,$_POST['mode_payment']);
							$NOKName=mysqli_real_escape_string($dbc,$_POST['NOKName']);
							$NOKContacts=mysqli_real_escape_string($dbc,$_POST['NOKContacts']);
							$Phone_Number=mysqli_real_escape_string($dbc,$_POST['Phone_Number']);
							$PersonalAccept=@mysqli_real_escape_string($dbc,$_POST['PersonalAccept']);							
							$Occupation=@mysqli_real_escape_string($dbc,$_POST['Occupation']);
							$Pricipal_Phone_Number=@mysqli_real_escape_string($dbc,$_POST['Pricipal_Phone_Number']);
							$_reporterYour_Name=@mysqli_real_escape_string($dbc,$_POST['Your_Name']);
							$rportingas=@mysqli_real_escape_string($dbc,$_POST['rportingas']);
							
							$_SESSION['Your_Name']=$Your_Name;
							$_SESSION['Phone_Number']=$Phone_Number;	
							$_SESSION['Pricipal_Phone_Number']=$Pricipal_Phone_Number;	
							$_SESSION['_reporterYour_Name']=$_reporterYour_Name;	
							$_SESSION['rportingas']=$rportingas;	
							$pass=md5($ID_Number);

                            $County=$_SESSION['County'];
							$ward=$_SESSION['ward'];
							$SubCounty=$_SESSION['SubCounty'];
							$exact_Location=$_SESSION['exact_Location'];
							$Claim_Category=$_SESSION['Claim_Category'];
							$date_time_of_loss=$_SESSION['date_time'];

                            $selects_existing="SELECT Reporter_phone FROM claims WHERE Reporter_phone='$Phone_Number' AND ward='$ward' AND category='$Claim_Category' AND status='Reported'";
							$queryss_existing=@mysqli_query($dbc,$selects_existing);
							$nums_existing=@mysqli_num_rows($queryss_existing);

                            if($nums_existing > 0){
                                ?>
									<div class="alert alert-danger">
										<strong>Alert!</strong> Claim with the same details already exist and we are working on it.
									</div>
								<?php
                            }else{							
							    $sql="INSERT INTO claims (dateof_loss,mode_payment,NOKName,NOKContacts,Reporter_phone,Reporter_name,rportingas,ward,Claimant,category, county,subcounty,exactlocation,cellphone,datereported,status,source)
								    VALUES('$date_time_of_loss','$mode_payment','$NOKName','$NOKContacts','$Phone_Number','$_reporterYour_Name','$rportingas','$ward','$Your_Name','$Claim_Category','$County','$SubCounty','$exact_Location','$Pricipal_Phone_Number','$TimeAffected','Reported','Web Portal')";
							    $result = mysqli_query($dbc ,$sql);
							
							    if($result){
                                    $selects_Case="SELECT idclaims FROM claims WHERE datereported='$TimeAffected' AND cellphone='$Phone_Number' ORDER BY idclaims DESC";
		                            $queryss_Case=@mysqli_query($dbc,$selects_Case);
		                            $claimant_1_ca=@mysqli_fetch_array($queryss_Case,MYSQLI_ASSOC);
		                            $externalId='INC'.$claimant_1_ca['idclaims'];
		                            $taskIdentity='TAS'.$claimant_1_ca['idclaims'];
		                            $title='Claim Reporting No '.$claimant_1_ca['idclaims'];

								    $sql="INSERT INTO audit (action,date_time, user)
									    VALUES('Reporting $Claim_Category by $_reporterYour_Name Cell Phone $Phone_Number on behalf of Name :$Your_Name Cell phone : $Pricipal_Phone_Number','$TimeAffected','$Phone_Number')";
								    $result = mysqli_query($dbc ,$sql);
								
								    $selectsCase="SELECT phonenumber,idusers FROM users WHERE phonenumber='$Phone_Number' AND id_no='$IDNo'";
								    $queryssCase=@mysqli_query($dbc,$selectsCase);
								    $nums=@mysqli_num_rows($queryssCase);
								
								    if($nums<1){
									    $sqlUser="INSERT INTO users (password,names, phonenumber, datecreated, status, access, username,id_no,occupation,sublocation,subcounty,county)
										    VALUES('$pass','$Your_Name','$Pricipal_Phone_Number','$TimeAffected','1','Claimant', '$Pricipal_Phone_Number','$ID_Number','$Occupation','$exact_Location','$SubCounty','$County')";
									    $resultUser = mysqli_query($dbc ,$sqlUser);
								    }
								
								    $claimant_1=@mysqli_fetch_array($queryssCase,MYSQLI_ASSOC);
								    $claimant=$claimant_1['idusers'];
								
								    $upsClaims="INSERT INTO next_of_keen(Phone_number, name, relationship, id_no, dateadded, principal_member) 
									    VALUES('$NOKContacts','$NOKName','','','$TimeAffected','$claimant')";
								    $result_rst = mysqli_query($dbc,$upsClaims);
								    
                                    if($Claim_Category =='Injury' OR $Claim_Category =='Death'){
			                            $type_sent = $types;
		                            }else{
                                        if($Claim_Category =='Livestock' OR $Claim_Category=='Livestock Predation'){
				                            $type_sent = 'Livestock Predation';
			                            }elseif($Claim_Category =='Property Damage'){
				                            $type_sent = 'Property Destruction';
			                            }else{
				                            $type_sent = 'Crop Damage';
			                            }

                                        $title=$title;
                                        $type_sent=$type_sent;
                                        $taskIdentity=$taskIdentity;
                                        $FullName=$Your_Name;
                                        $ContactDetails=$NOKContacts;
                                        $PhoneNo=$Phone_Number;
                                        $NoK=$NOKName;
                                        $IdNo=$IDNo;
                                        $ModeofPayment=$mode_payment;
                                        $ward=$ward;
                                        $county=$County;
                                        $village=$exact_Location;
                                        $subcounty=$SubCounty;
                                        $dates_times=$dates_times;

                                        if(strtolower($County)=='taita taveta' OR strtolower($County)=='laikipia' OR strtolower($County)=='baringo'){				
				                            include('export_to_ab.php');
			                            }else{
				                            include('post_pula.php');
			                            }
                                    }

								    header('Location:finish');	
							    }else{
								    ?>
									    <div class="alert alert-danger">
										    <strong>Alert!</strong> There was an error with your request. Kindly try again
									    </div>
								    <?php
							    }	
                            }													
						}

					?>
                        <div class="tab-content">
                        <div id="step1" class="p-m tab-pane active">

                            <div class="row">
                                <div class="col-lg-3 text-center">
                                    <i class="pe-7s-user fa-5x text-muted"></i>
                                    <p class="small m-t-md">
                                       Contacts Details
                                    </p>
                                </div>
                                <div class="col-lg-9">
                                    <div class="row">
										
										<div class="form-group col-lg-6">
                                            <label>Your Name <span class="required">*</span></label>
                                            <input required type="text" id="" class="form-control" name="Your_Name" placeholder="Your Name">
                                        </div>
										<div class="form-group col-lg-6">
                                            <label>Phone Number <span class="required">*</span></label>
                                            <input required type="number" id="" class="form-control" name="Phone_Number" placeholder="Phone Number">
                                        </div>
										<div class="form-group col-lg-6">
                                            <label>Reporting <span class="required">*</span></label>
                                            <select class="form-control" name="rportingas" required id="rportingas">
												<option value="Principal" >Self / Principal Claimant</option>													
												<option value="Behalfof" >On Behalf of Principal Claimant</option>													
											</select>
                                        </div>
										<div class="form-group col-lg-6">
                                            <label>Principal claimant Name <span class="required">*</span></label>
                                            <input required type="text" id="" class="form-control" name="Pricipal_Name" placeholder="Principal claimant Name">
                                        </div>
										<div class="form-group col-lg-6">
                                            <label>Principal claimant Phone Number <span class="required">*</span></label>
                                            <input required type="number" id="" class="form-control" name="Pricipal_Phone_Number" placeholder="Phone Number">
                                        </div>
										
										<div class="form-group col-lg-6">
                                            <label>Principal Claimant ID Number <span class="required">*</span></label>
                                            <input required type="number" id="" class="form-control" name="ID_Number" placeholder="ID Number">
                                        </div>
										
										<div class="form-group col-lg-6">
                                            <label>Principal claimant Occupation <span class="required">*</span></label>
                                            <input required type="text" id="" class="form-control" name="Occupation" placeholder="Occupation">
                                        </div>
										<div class="form-group col-lg-6">
                                            <label>Preffered Mode of payment <span class="required">*</span></label>
                                            <select class="form-control" name="mode_payment" required id="mode_payment">
												<option> </option>													
												<option> Mobile Money </option>													
												<option> Bank Transfer </option>													
											</select>
                                        </div>
										<div class="form-group col-lg-6">
                                            <label>Next of Kin Name <span class="required">*</span></label>
                                            <input required type="text" id="NOKName" class="form-control" name="NOKName" placeholder="Next of Kin Name">
                                        </div>
										
										<div class="form-group col-lg-6">
                                            <label>Next of Kin Contacts <span class="required">*</span></label>
                                            <input required type="text" id="NOKContacts" class="form-control" name="NOKContacts" placeholder="Next of Kin Contacts ">
                                        </div>
										<div class="form-group col-lg-12">
                                            <label>I acknowledge that any Personal Information supplied to Minet is provided voluntarily
                                            <input required type="checkbox" value="Yes" id="PersonalAccept" class="form-control" name="PersonalAccept"></label>
                                        </div>
                                       
                                    </div>
                                </div>
                            </div>

                            <div class="text-right m-t-xs">
                                <a class="btn btn-default prev" href="loc">Previous</a>
                                <button type="submit" class="btn btn-success next">Finish</button>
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