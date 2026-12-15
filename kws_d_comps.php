<?php
include_once("config/kws.php");
?>
<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Page title -->
    <title>::: KWS | HWC Incidence Reporting :::</title>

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

<?php
 
require('header.php');
require('leftmenu.php');

$Claimants=@mysqli_real_escape_string($dbc,base64_decode($_REQUEST['Case'])); 
$Case_type=@mysqli_real_escape_string($dbc,base64_decode($_REQUEST['c'])); 
$ClaimantBases=@mysqli_real_escape_string($dbc,$_REQUEST['Case']); 

if(empty($Claimants)){
	$Claimant=$_SESSION['Claimants_ids'];
	$claimant_Case_type=$_SESSION['claim_case_type'];
}else{
	$Claimant=$Claimants;
	$claimant_Case_type=$Case_type;
	
	$_SESSION['Claimants_ids']=$Claimants;
	$_SESSION['claim_case_type']=$Case_type;
}

if(strtolower($claimant_Case_type)=='livestock'){
	$claimant_Case_type='Livestock Predation';
}elseif(strtolower($claimant_Case_type)=='death'){
	$claimant_Case_type='Human Death';
}elseif(strtolower($claimant_Case_type)=='injury'){
	$claimant_Case_type='Human Injury';
}else{
	$claimant_Case_type=$claimant_Case_type;
}

?>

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
                   <h4>KWS <?php echo $claimant_Case_type;?> Report update </h4>
                </div>
				<?php
			
				$selectCla="SELECT * FROM claims WHERE idclaims='$Claimant'";
				$querysCla=@mysqli_query($dbc,$selectCla);
				$rwCla=@mysqli_fetch_array($querysCla,MYSQLI_ASSOC);
				$idusers=@$rwCla['cellphone'];
				$category=@$rwCla['category'];
				
				$selectClaimant="SELECT idusers,sublocation,subcounty,county,phonenumber,id_no,occupation,names FROM users WHERE phonenumber='$idusers'";
				$querysClaimant=@mysqli_query($dbc,$selectClaimant);
				$numrowsClaimant=mysqli_num_rows($querysClaimant);
				$rwClaimant=@mysqli_fetch_array($querysClaimant,MYSQLI_ASSOC);
				$idusers_no=$rwClaimant['idusers'];
				
				$CheckSub="SELECT idclaims FROM claims WHERE idclaims='$Claimant' AND cvo IS NOT NULL";
				$queryssCaseSub=@mysqli_query($dbc,$CheckSub);
				$numsSub=mysqli_num_rows($queryssCaseSub);
				
				$CheckNextofkee="SELECT id_no FROM next_of_keen WHERE principal_member='$idusers_no'";
				$queryssKeen=@mysqli_query($dbc,$CheckNextofkee);
				$numsKeen=mysqli_num_rows($queryssKeen);
				
				$CheckClaimantKra="SELECT Claim_id FROM file_upload WHERE Claim_id='$idusers_no' AND case_d='Claimant KRA Pin'";
				$queryssKRa=@mysqli_query($dbc,$CheckClaimantKra);
				$numsKra=mysqli_num_rows($queryssKRa);
				
					
					/*
					if($numsSub > 0){
						header("LOCATION:CAComplete");
					}else{
					*/
				
				?>
                <div class="panel-body">					
                    <div id="step1" class="p-m tab-pane active">
                        <div class="row">
                                <div class="col-lg-4">
                                    <p >
                                       <B>Claimant</B>
                                    </p>
									<table width=100%>
										<tr>
											<td>Name</td>
											<td><?php echo $rwCla['Claimant'];?></td>
										</tr>
										<tr>
											<td>Phone Number</td>
											<td><?php echo $rwCla['cellphone'];?></td>
										</tr>
										<tr>
											<td>ID Number</td>
											<td><?php echo $rwClaimant['id_no'];?></td>
										</tr>
										<tr>
											<td>Occupation</td>
											<td><?php echo $rwClaimant['occupation'];?></td>
										</tr>
										<tr>
											<td>County</td>
											<td><?php echo $rwCla['county'];?></td>
										</tr>
										<tr>
											<td>Sub-county</td>
											<td><?php echo $rwCla['subcounty'];?></td>
										</tr>
										<tr>
											<td>Exact Location</td>
											<td><?php echo $rwCla['ward'];?></td>
										</tr>
										<tr>
											<td>Policy type</td>
											<td><?php echo $category;?></td>
										</tr>								
										
									</table>
									<br>
									<br>
									<a class="btn btn-danger" href='Claim_Details?case=<?php echo base64_encode($rwCla['idclaims']);?>'>View Claim details</a>
                                </div>
                                <div class="col-lg-8">
								<?php
								//require("Phpmailer/class.PHPMailer.php");
								@session_start();	
								$ipAddress = $_SERVER['REMOTE_ADDR'];

								date_default_timezone_set("Africa/Nairobi");
								$time_out=date('Y/m/d h:i:sa');
								$TimeAffected=date('Y/m/d H:i:s');
								$Date=date('Y/m/d');
							
								include_once("ds/db_connect.php");						
								
								
								if(isset($_POST['submitted'])){	
									//residence_postal_code, residence_Address, SubCounty,anima_responsible,circumstances,o_time,plac_of_occ_gps,plac_of_occ_loc,Constituency,County,Division,Chief,Location,ass_chief,cellphone,postal_code,

									$o_date=mysqli_real_escape_string($dbc,$_POST['o_date']);
									$residence_postal_code=mysqli_real_escape_string($dbc,$_POST['residence_postal_code']);
									$residence_Address=mysqli_real_escape_string($dbc,$_POST['residence_Address']);
									$SubCounty=mysqli_real_escape_string($dbc,$_POST['SubCounty']);
									$anima_responsible=mysqli_real_escape_string($dbc,$_POST['anima_responsible']);
									$circumstances=mysqli_real_escape_string($dbc,$_POST['circumstances']);
									$o_time=mysqli_real_escape_string($dbc,$_POST['o_time']);
									$plac_of_occ_gps=mysqli_real_escape_string($dbc,$_POST['plac_of_occ_gps']);
									$plac_of_occ_loc=mysqli_real_escape_string($dbc,$_POST['plac_of_occ_loc']);
									$Constituency=mysqli_real_escape_string($dbc,$_POST['Constituency']);
									$County=mysqli_real_escape_string($dbc,$_POST['County']);
									$Division=mysqli_real_escape_string($dbc,$_POST['Division']);
									$Chief=mysqli_real_escape_string($dbc,$_POST['Chief']);
									$Location=mysqli_real_escape_string($dbc,$_POST['Location']);
									$ass_chief=mysqli_real_escape_string($dbc,$_POST['ass_chief']);
									$cellphone=mysqli_real_escape_string($dbc,$_POST['cellphone']);
									$postal_code=mysqli_real_escape_string($dbc,$_POST['postal_code']);																		
									$claimant=mysqli_real_escape_string($dbc,base64_decode($_POST['Case']));
									$claimant_type=mysqli_real_escape_string($dbc,base64_decode($_POST['c']));																			
									
									/*
									if(empty($ass_chief)){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> Assistant chief are required   
											</div>
										<?php
									}elseif(empty($cellphone)){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> Add Telephone   
											</div>
										<?php
									}elseif(empty($plac_of_occ_loc)){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> Place of occurence is required   
											</div>
										<?php
									}else{
										*/
										$errors='';
										
										$selectSP="SELECT claim_id FROM kws_form_report WHERE claim_id='$claimant'";
										$querys_SP=@mysqli_query($dbc,$selectSP);
										$Nums_SP=@mysqli_num_rows($querys_SP);
										
										if($Nums_SP < 1){
											$link="kws_d_comp?Case=".base64_encode($claimant)."&c=".base64_encode($claimant_type)."&msg=".base64_encode('Kindly Populate this Page before you proceed');
											
											header("location:$link");
										}else{		
											$upsClaims="UPDATE kws_form_report SET o_date='$o_date', residence_postal_code='$residence_postal_code', residence_Address='$residence_Address', SubCounty='$SubCounty',animal_responsible='$anima_responsible',circumstances='$circumstances',o_time='$o_time',plac_of_occ_gps='$plac_of_occ_gps',
												plac_of_occ_loc='$plac_of_occ_loc',Constituency='$Constituency',County='$County',Division='$Division',Chief='$Chief',Location='$Location',ass_chief='$ass_chief',cellphone='$cellphone',
												postal_code='$postal_code' WHERE claim_id='$claimant'";
											$result_rst = mysqli_query($dbc,$upsClaims);
											
											if($result_rst){
												$sql="INSERT INTO audit (action,date_time, user, claim_id)
													VALUES('Updating KWS report ($claimant_type Details) - Claim ID : $claimant','$TimeAffected','$user_naa','$claimant')";
												$result = mysqli_query($dbc ,$sql);	
													
												$link="warden_comments?Case=".base64_encode($claimant)."&c=".base64_encode($claimant_type);												
												header("location:$link");
											}else{
												?>
													<div class="alert alert-danger">
														<strong>Alert!</strong> There was an error. Kindly try again  
													</div>
												<?php
											}											
										}
									//}
								}
								
								$result="SELECT * from county order by county ASC";
								$queryscounty=mysqli_query($dbc,$result);
								?>
								<div class="text-center m-b-md" id="wizardControl">
									<a class="btn btn-danger" href="#"> KWS REPORTING FOR <?php echo strtoupper($claimant_Case_type);?> </a>								
								</div>
								<form action="kws_d_comps" method="post" enctype="multipart/form-data"> 
                                    <div class="row">
										<div class="form-group col-lg-12">
											<div class="text-left m-b-md" id="wizardControl">
												<a class="btn btn-success" href="#">PLACE OF RESIDENCE</a>								
											</div>
										</div>
										<div class="form-group col-lg-4">
											<label>Address </label>
											<input type="text" name="residence_Address"  id="residence_Address" class="form-control">
										</div>
										<div class="form-group col-lg-4">
											<label>Postal Code </label>
											<input type="text" name="residence_postal_code"  id="residence_postal_code" class="form-control">
										</div>
										<div class="form-group col-lg-4">
											<label>Telephone Number </label>
											<input type="number" name="cellphone"  id="cellphone" class="form-control">
										</div>
										<div class="form-group col-lg-4">
											<label>Assistant Chief </label>
											<input type="text" name="ass_chief"  id="ass_chief" class="form-control">
										</div>
										<div class="form-group col-lg-4">
											<label>Location </label>
											<input type="text" name="Location"  id="Location" class="form-control">
										</div>										
										<div class="form-group col-lg-4">
											<label>Chief </label>
											<input type="text" name="Chief"  id="Chief" class="form-control">
										</div>
										<div class="form-group col-lg-4">
											<label>Division </label>
											<input type="text" name="Division"  id="Division" class="form-control">
										</div>
										<div class="form-group col-lg-4">
											<label>County </label>
											<select class="form-control" name="County"  id="County">
												<option></option>
												<?php												
												while($county=mysqli_fetch_array($queryscounty,MYSQLI_ASSOC)){
												?>
													<option><?php echo $county['county']?></option>
												<?php
												}
												?>
											</select>
										</div>
										<div class="form-group col-lg-4">
                                            <label for="SubCounty">Sub County </label>
											   <select class="form-control select2" name='SubCounty'  id="SubCounty" >
													<option><?php echo @$_SESSION['SubCounty']; ?></option>
												</select>
                                        </div>
										<div class="form-group col-lg-4">
											<label>Constituency </label>
											<input type="text" name="Constituency"  id="Constituency" class="form-control">
										</div>
										
										<div class="form-group col-lg-12">
											<div class="text-left m-b-md" id="wizardControl">
												<a class="btn btn-success" href="#">PARTICULARS OF <?php echo strtoupper($claimant_Case_type);?></a>								
											</div>
										</div>										
										
										<div class="form-group col-lg-6">
											<label>Place of <?php echo ucwords($claimant_Case_type);?> (Location) </label>
											<input type="text" name="plac_of_occ_loc"  id="plac_of_occ_loc" class="form-control">
										</div>
										<div class="form-group col-lg-6">
											<label>Place of <?php echo ucwords($names_to_show);?>  (GPS Coordinates) </label>
											<input type="text" name="plac_of_occ_gps"  id="plac_of_occ_gps" class="form-control">
										</div>										
										<div class="form-group col-lg-6">
											<label>Date </label>
											<input type="date" name="o_date"  id="o_date" class="form-control">
										</div>																			
										<div class="form-group col-lg-6">
											<label>Time </label>
											<input type="text" name="o_time"  id="o_time" class="form-control">
										</div>
							
										<div class="form-group col-lg-12">
                                            <label>Circumstances Of <?php echo ucwords($claimant_Case_type);?> </label>
                                            <textarea  id="" class="form-control" name="circumstances" placeholder="Circumstances"></textarea>
                                        </div>
										
										<div class="form-group col-lg-12">
                                            <label>Animal Responsible For <?php echo ucwords($claimant_Case_type);?> </label>
                                            <textarea  id="" class="form-control" name="anima_responsible" placeholder="Animal Responsible"></textarea>
                                        </div>
										
                                    </div>
                                </div>
								<div class="text-right m-t-xs">
									<button type="submit" class="btn btn-success">Next</button>
									<input type="hidden" name="submitted" value="True">
									<input type="hidden" name="Case" value="<?php echo base64_encode($Claimant);?>">
									<input type="hidden" name="c" value="<?php echo base64_encode($claimant_Case_type);?>">
								</div>
							</form>	
						</div>							
                    </div>			
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Right sidebar -->
   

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


<script>

    $(function () {

        // Initialize Example 1
        $('#example1').dataTable( {
            
            dom: "<'row'<'col-sm-4'l><'col-sm-4 text-center'B><'col-sm-4'f>>tp",
            "lengthMenu": [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
            buttons: [
                {extend: 'copy',className: 'btn-sm'},
                { extend: 'csv', title: 'Cases Reported', className: 'btn-sm' },
                {extend: 'print',className: 'btn-sm'}
            ]
        });

        // Initialize Example 2
        $('#example2').dataTable();

    });


</script>


</body>
</html>