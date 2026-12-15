<?php
include_once("config/general.php");
?>
<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Page title -->
    <title>::: Edit Claim | HWC Incidence Reporting :::</title>

    <!-- Place favicon.ico and apple-touch-icon.png in the root directory -->
    <!--<link rel="shortcut icon" type="image/ico" href="favicon.ico" />-->

    <!-- Vendor styles -->
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.css" />
    <link rel="stylesheet" href="vendor/metisMenu/dist/metisMenu.css" />
    <link rel="stylesheet" href="vendor/animate.css/animate.css" />
    <link rel="stylesheet" href="vendor/bootstrap/dist/css/bootstrap.css" />
    <link rel="stylesheet" href="vendor/datatables.net-bs/css/dataTables.bootstrap.min.css" />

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
<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #dddddd;
}
</style>
</head>
<body class="fixed-navbar fixed-sidebar">

<!-- Simple splash screen-->
<div class="splash"> <div class="color-line"></div><div class="splash-title"><h1>State Department for Wildlife</h1><div class="spinner"> <div class="rect1"></div> <div class="rect2"></div> <div class="rect3"></div> <div class="rect4"></div> <div class="rect5"></div> </div> </div> </div>
<!--[if lt IE 7]>
<p class="alert alert-danger">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
<![endif]-->

<!-- Header -->

<?php require('header.php');?>
<?php require('leftmenu.php');?>

<!-- Main Wrapper -->
<div id="wrapper">
<div class="content animate-panel">

    <div class="row">		
        <div class="col-lg-12">
            <div class="hpanel">
                <div class="panel-heading">					 
                    <div class="panel-tools">
                        <a class="showhide"><i class="fa fa-chevron-up"></i></a>
                        <a class="closebox"><i class="fa fa-times"></i></a>
                    </div>
                    <h4>Claim edit</h4>
                </div>
				<?php
				$Claimants=mysqli_real_escape_string($dbc,base64_decode($_REQUEST['case'])); 
				$type_s=mysqli_real_escape_string($dbc,base64_decode($_REQUEST['type'])); 
				$ClaimantBases=mysqli_real_escape_string($dbc,$_REQUEST['case']); 
				$ClaimantCaseID=mysqli_real_escape_string($dbc,base64_decode($_REQUEST['caseid'])); 
				
				if(empty($Claimants)){
					$Claimant=$_SESSION['Claimants'];
					$types=$_SESSION['type_s'];
					$case_id=$_SESSION['Claimants_case'];
					$ClaimantBase=$_SESSION['ClaimantBase'];
				}else{
					$Claimant=$Claimants;
					$ClaimantBase=$ClaimantBases;
					$types=$type_s;
					$case_id=$ClaimantCaseID;
					
					$_SESSION['type_s']=$type_s;
					$_SESSION['Claimants']=$Claimants;
					$_SESSION['Claimants_case']=$ClaimantCaseID;
					$_SESSION['ClaimantBase']=$ClaimantBases;
				}
				
				?>
                <div class="panel-body">					
                    <div id="step1" class="p-m tab-pane active">
                        <div class="row">
                            <div class="col-lg-8">
								<?php
								require("Phpmailer/class.PHPMailer.php");
								@session_start();	
								$ipAddress = $_SERVER['REMOTE_ADDR'];

								date_default_timezone_set("Africa/Nairobi");
								$time_out=date('Y/m/d h:i:sa');
								$TimeAffected=date('Y/m/d H:i:s');
								$Date=date('Y/m/d');
							
								include_once("ds/db_connect.php");	
								$selectSP="SELECT date_reported,Duration,date_of_commencement,Info_Consistent,Couse_circumstances,idservice_providers, Claim_ID,comments,recommendations,Incapacity,amount FROM service_providers WHERE Claim_ID='$case_id' AND type='$types'";
								$querys_SP=@mysqli_query($dbc,$selectSP);
								$Nums_SP=@mysqli_num_rows($querys_SP);
									if($Nums_SP>0){
										$rwCheckNums=@mysqli_fetch_array($querys_SP,MYSQLI_ASSOC);
										$comments_old=$rwCheckNums['comments'];
										$recommendations_old=$rwCheckNums['recommendations'];
										$Incapacity_old=$rwCheckNums['Incapacity'];
										$amount_old=$rwCheckNums['amount'];
										$idservice_providers=$rwCheckNums['idservice_providers'];
										
										$date_reported_old=mysqli_real_escape_string($dbc,$rwCheckNums['date_reported']);
										$Duration_old=mysqli_real_escape_string($dbc,$rwCheckNums['Duration']);
										$date_of_commencement_old=mysqli_real_escape_string($dbc,$rwCheckNums['date_of_commencement']);
										$Info_Consistent_old=mysqli_real_escape_string($dbc,$rwCheckNums['Info_Consistent']);
										$Couse_circumstances_old=mysqli_real_escape_string($dbc,$rwCheckNums['Couse_circumstances']);
										
										
										$selectSPEdited="SELECT date_reported,Duration,date_of_commencement,Info_Consistent,Couse_circumstances,idservice_providers, Claim_ID,comments,recommendations,Incapacity,amount FROM service_providers_edits WHERE idservice_providers='$Claimant'";
										$querys_SPEdited=@mysqli_query($dbc,$selectSPEdited);										
										$rwCheckNumsEd=@mysqli_fetch_array($querys_SPEdited,MYSQLI_ASSOC);
										
										$comments_old1=$rwCheckNumsEd['comments'];
										$recommendations_old1=$rwCheckNumsEd['recommendations'];
										$Incapacity_old1=$rwCheckNumsEd['Incapacity'];
										$amount_old1=$rwCheckNumsEd['amount'];
										$idservice_providers1=$rwCheckNumsEd['idservice_providers'];
										
										$date_reported=mysqli_real_escape_string($dbc,$rwCheckNums['date_reported']);
										$Duration=mysqli_real_escape_string($dbc,$rwCheckNums['Duration']);
										$date_of_commencement=mysqli_real_escape_string($dbc,$rwCheckNums['date_of_commencement']);
										$Info_Consistent=mysqli_real_escape_string($dbc,$rwCheckNums['Info_Consistent']);
										$Couse_circumstances=mysqli_real_escape_string($dbc,$rwCheckNums['Couse_circumstances']);

										if($types=='Doctor'){
											$sql_Incidence_Edits="UPDATE service_providers SET date_reported='$date_reported',Duration='$Duration',date_of_commencement='$date_of_commencement',Info_Consistent='$Info_Consistent',Couse_circumstances='$Couse_circumstances',
											comments='$comments_old1', recommendations='$recommendations_old1', Incapacity='$Incapacity_old1', editedby='$user_naa', date_edited='$TimeAffected' WHERE idservice_providers='$idservice_providers'";
										}elseif($types=='Investigator' OR $types=='Crop Assessor' OR $types=='Loss Adjuster' OR $types=='Paravet'){
											$sql_Incidence_Edits="UPDATE service_providers SET comments='$comments_old1', recommendations='$recommendations_old1', amount='$amount_old1', editedby='$user_naa', date_edited='$TimeAffected'
												WHERE idservice_providers='$idservice_providers'";														
										}else{
											$sql_Incidence_Edits="UPDATE service_providers SET comments='$comments_old1', recommendations='$recommendations_old1', editedby='$user_naa', date_edited='$TimeAffected'
												WHERE idservice_providers='$idservice_providers'";
										}
										$result_Incidence_Edits = mysqli_query($dbc ,$sql_Incidence_Edits);
												
										if($result_Incidence_Edits){
											if($types=='Doctor'){
												$sql_Incidence_Report="UPDATE service_providers_edits SET date_reported='$date_reported_old',Duration='$Duration_old',date_of_commencement='$date_of_commencement_old',Info_Consistent='$Info_Consistent_old',Couse_circumstances='$Couse_circumstances_old',
												comments='$comments_old', recommendations='$recommendations_old', Incapacity='$Incapacity_old', approvedBy='$user_naa', DateApproved='$TimeAffected', status='1' WHERE idservice_providers='$idservice_providers1'";
											}elseif($types=='Investigator' OR $types=='Crop Assessor' OR $types=='Loss Adjuster' OR $types=='Paravet'){
												$sql_Incidence_Report="UPDATE service_providers_edits SET comments='$comments_old', recommendations='$recommendations_old', amount='$amount_old', approvedBy='$user_naa', DateApproved='$TimeAffected', status='1'
													WHERE idservice_providers='$idservice_providers1'";														
											}else{
												$sql_Incidence_Report="UPDATE service_providers_edits SET comments='$comments_old', recommendations='$recommendations_old', approvedBy='$user_naa', DateApproved='$TimeAffected', status='1'
													WHERE idservice_providers='$idservice_providers1'";
											}
											
											$result_Incidence_Report = mysqli_query($dbc ,$sql_Incidence_Report);
											
											if($result_Incidence_Report){
												$sql="INSERT INTO audit (action,date_time, user)
													VALUES('Editing requested by $types report - Claim ID : $case_id has been approved','$TimeAffected','$user_naa')";
												$result = mysqli_query($dbc ,$sql);
												
												$case_type=base64_encode($types);
												$case_Claimant=base64_encode($case_id);
												
												header("LOCATION:view_edit_history?case=$case_Claimant&types=$case_type");
												
											}else{
												?>
													<div class="alert alert-danger">
														<strong>Alert!</strong> There was an error with your request
													</div>
												<?php
												}
										}else{
											?>
												<div class="alert alert-danger">
													<strong>Alert!</strong> Record does not exist  
												</div>
											<?php
										}
									}
										
								?>		
							
						</div>							
                    </div>		
                </div>
				
            </div>
        </div>
    </div>
    </div>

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
<!-- DataTables -->
<script src="vendor/datatables/media/js/jquery.dataTables.min.js"></script>
<script src="vendor/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<!-- DataTables buttons scripts -->
<script src="vendor/pdfmake/build/pdfmake.min.js"></script>
<script src="vendor/pdfmake/build/vfs_fonts.js"></script>
<script src="vendor/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="vendor/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="vendor/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="vendor/datatables.net-buttons-bs/js/buttons.bootstrap.min.js"></script>
<!-- App scripts -->
<script src="scripts/homer.js"></script>
<script src="vendor/chartjs/Chart.min.js"></script>


</body>
</html>