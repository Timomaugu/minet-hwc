<?php
include_once("config/SchemeAdmin.php");
?>
<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Page title -->
    <title>::: Livestock Claim Estimate Per Incident :::</title>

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
                    Total Livestock Claim Estimate, per Incident
                </div>
				<?php
				$Claimants=@mysqli_real_escape_string($dbc,base64_decode($_REQUEST['case'])); 
				$ClaimantBases=@mysqli_real_escape_string($dbc,$_REQUEST['case']); 
				
				if(empty($Claimants)){
					$Claimant=$_SESSION['Claimants'];
					$ClaimantBase=$_SESSION['ClaimantBase'];
				}else{
					$Claimant=$Claimants;
					$ClaimantBase=$ClaimantBases;
					
					$_SESSION['Claimants']=$Claimants;
					$_SESSION['ClaimantBase']=$ClaimantBases;
				}
				
				$selectCla="SELECT cellphone, category, county, subcounty, exactlocation FROM claims WHERE idclaims='$Claimant'";
				$querysCla=@mysqli_query($dbc,$selectCla);
				$rwCla=@mysqli_fetch_array($querysCla,MYSQLI_ASSOC);
				$idusers=@$rwCla['cellphone'];
				$category=@$rwCla['category'];
				
				$selectClaimant="SELECT sublocation,subcounty,county,phonenumber,id_no,occupation,names FROM users WHERE phonenumber='$idusers'";
				$querysClaimant=@mysqli_query($dbc,$selectClaimant);
				$numrowsClaimant=mysqli_num_rows($querysClaimant);
				$rwClaimant=@mysqli_fetch_array($querysClaimant,MYSQLI_ASSOC);
				$claimant_name=$rwClaimant['names'];
				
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
											<td><?php echo $rwClaimant['names'];?></td>
										</tr>
										<tr>
											<td>Phone Number</td>
											<td><?php echo $rwClaimant['phonenumber'];?></td>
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
											<td><?php echo $rwCla['exactlocation'];?></td>
										</tr>
										<tr>
											<td>Policy type</td>
											<td><?php echo $category;?></td>
										</tr>									
										
									</table>									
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
									$name_of_Claimant=mysqli_real_escape_string($dbc,$_POST['name_of_Claimant']);
									$claimant=mysqli_real_escape_string($dbc,base64_decode($_POST['claimant']));	
									//$file=mysqli_real_escape_string($dbc,stripslashes($_POST['file']));
									//$file1Size=@mysqli_real_escape_string($dbc,stripslashes($_FILES['file']['size']));									
									$allowed = array("jpg", "jpeg", "png","pdf","doc","docx","mp4","mpeg-4","mov","JPG","JPEG", "PNG","PDF","DOC","DOCX","MP4","MPEG-4","MOV","");
									//$file1Name=@pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
									$maxsize = 10097152; //2 MB maximum allowed.
									
									$total = count($_FILES['file']['name']);
									
									$uploads_dir = './Witness_Uploads/';
									/*
									$file1Names=@str_replace("'","",$_FILES['file']['name']);
									@$randomNumber1=rand(10, 2000).'.'.$file1Names;
									$Filenames1=$randomNumber1.''.$file1Names;
									$target_file1 = $uploads_dir . $randomNumber1;
									*/
										
									$sub='Witnesses Uploads';
									$Kv=0;									
																		
									if(empty($name_of_Claimant)){
										?>
											<div class="alert alert-danger">
												<strong>Alert!</strong> Name of Claimant is required   
											</div>
										<?php
									}else{
										$errors='';
										for( $i=0 ; $i < $total ; $i++ ) {
											$file1Size=@mysqli_real_escape_string($dbc,stripslashes($_FILES['file']['size'][$i]));
											$file1Name=@pathinfo($_FILES['file']['name'][$i], PATHINFO_EXTENSION);
											if($file1Size > $maxsize){
												$errors.='Error 1';
												?>
													<div class="alert alert-danger">
														<strong>Alert!</strong> File size is larger than the allowed limit 10MB  
													</div>
												<?php										
											}elseif(!in_array($file1Name, $allowed)){
												$errors.='Error 2';
												?>
													<div class="alert alert-danger">
														<strong>Alert!</strong> Error: Please select a valid file format, Either Image, Doc or PDF. Your File Format is not allowed<?php echo $file1Name;?>
													</div>
												<?php
											}
										}
										
										if(empty($errors)){										
											$amount_calculated=0;
											$Calamount=0;
											
											//TLUS
											$cattle=1;
											$camel=1.4;
											$goats=0.15;
											$sheep=0.15;
											$donkey=0.5;
											
											//TLUAmounts
											$AmTLUcattle=30000*$cattle;
											$AmTLUcamel=30000*$camel;
											$AmTLUgoats=30000*$goats;
											$AmTLUsheep=30000*$sheep;
											$AmTLUdonkey=30000*$donkey;
											
											for($i = 0; $i < count($_POST['livestock']); $i++){
												$livestock=mysqli_real_escape_string($dbc,$_POST['livestock'][$i]);											
												$tNumber=mysqli_real_escape_string($dbc,$_POST['tNumber'][$i]);	
												
												if($livestock=='Cattle'){
													$Calamount=$AmTLUcattle*$tNumber;
												}elseif($livestock=='Camel'){
													$Calamount=$AmTLUcamel*$tNumber;
												}elseif($livestock=='Goat'){
													$Calamount=$AmTLUgoats*$tNumber;
												}elseif($livestock=='Sheep'){
													$Calamount=$AmTLUsheep*$tNumber;
												}elseif($livestock=='Donkey'){
													$Calamount=$AmTLUdonkey*$tNumber;
												}
												
												$amount_calculated+=$Calamount;
											}
											
											$sql_Incidence_Report="INSERT INTO incidentestimate (lossamount,claimed_amount,name_of_Claimant,Claim_ID,added_by,date_added)
												VALUES('$amount_calculated','$amount_calculated','$name_of_Claimant','$claimant','$user_naa','$TimeAffected')";
											$result_Incidence_Report = mysqli_query($dbc ,$sql_Incidence_Report);							
											
											
												if($result_Incidence_Report){
													$selectproperty="SELECT idIncidentEstimate FROM incidentestimate WHERE Claim_ID='$Claimant' AND status IS NULL ORDER BY date_added DESC limit 1";
													$querysEPDProperty=@mysqli_query($dbc,$selectproperty);
													$rwCProperty=@mysqli_fetch_array($querysEPDProperty,MYSQLI_ASSOC);
													$idIncidentEstimate=@$rwCProperty['idIncidentEstimate'];
													
													for($i = 0; $i < count($_POST['livestock']); $i++){
														$livestock=mysqli_real_escape_string($dbc,$_POST['livestock'][$i]);											
														$tNumber=mysqli_real_escape_string($dbc,$_POST['tNumber'][$i]);												
														
														if($livestock=='Cattle'){
															$Calamount=$AmTLUcattle*$tNumber;
															$tlu=$cattle;
															$AmTLU=$AmTLUcattle;
															$catlleAmount=$Calamount;
														}elseif($livestock=='Camel'){
															$Calamount=$AmTLUcamel*$tNumber;
															$tlu=$camel;
															$AmTLU=$AmTLUcamel;
															$camelAmount=$Calamount;
														}elseif($livestock=='Goat'){
															$Calamount=$AmTLUgoats*$tNumber;
															$tlu=$goats;
															$AmTLU=$AmTLUgoats;
															$goatAmount=$Calamount;
														}elseif($livestock=='Sheep'){
															$Calamount=$AmTLUsheep*$tNumber;
															$tlu=$sheep;
															$AmTLU=$AmTLUsheep;
															$sheepAmount=$Calamount;
														}elseif($livestock=='Donkey'){
															$Calamount=$AmTLUdonkey*$tNumber;
															$tlu=$donkey;														
															$AmTLU=$AmTLUdonkey;
															$donkeyAmount=$Calamount;
														}													
														
														$sql_Incidence_Report="INSERT INTO property_destroyed (number,tlu,tlu_amount,Property_Destroyed,Amount,date_added,added_by,claim_ID,service_provider_ID)
															VALUES('$tNumber','$tlu','$AmTLU','$livestock','$Calamount','$TimeAffected','$user_naa','$claimant','$idIncidentEstimate')";
														$result_Incidence_Report = mysqli_query($dbc ,$sql_Incidence_Report);
													}
													
													$totals = count($_FILES['file']['name']);
													
													for( $is=0 ; $is < $totals ; $is++ ) {												
														$file1Names=basename($_FILES['file']['name'][$is]);
														//$mimetype=mime_content_type($file1Names);
														@$randomNumber1=rand(10, 2000).'.'.$file1Names;
														$Filenames1=$randomNumber1.''.$file1Names;
														$target_file1 = $uploads_dir . $randomNumber1;		
														$filetype=@strtolower(pathinfo($_FILES['file']['name'][$is], PATHINFO_EXTENSION));
														
														if(move_uploaded_file(str_replace("'","",$_FILES["file"]["tmp_name"][$is]), $target_file1)){ 
															chmod($target_file1, 0755);
															mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d) VALUE('$TimeAffected','$user_naa','$claimant','$filetype','$randomNumber1','Broker - Livestock Estimate')");
																if(mysqli_insert_id($dbc)){
																	$Kv++;
																	$Kv_items[] = mysqli_insert_id($dbc);  
																}else{
																	echo "Error";
																}																	
														}else{
															
														}
													}
													
													$sql="INSERT INTO audit (action,date_time, user, msg)
														VALUES('Updating per Broker incident Estimates, Livestock Claim  - Claim ID : $claimant','$TimeAffected','$user_naa','Claimant $name_of_Claimant')";
													$result = mysqli_query($dbc ,$sql);
														?>
															<div class="alert alert-success">
																<strong>infor!</strong> Claimant added
															</div>
														<?php
												}else{
													?>
														<div class="alert alert-danger">
															<strong>Alert!</strong> There was an error. Kindly try again 
														</div>
													<?php
												}
											}
									}
									
								}
								?>
								
							<form action="ELivestock" method="post" enctype="multipart/form-data">  
                                    <div class="row">
										<div class="form-group col-lg-12">
                                            <label>Name of Claimant<span class="required">*</span></label>
											<input type='text' required class="form-control" name="name_of_Claimant" value="<?php echo @$claimant_name; ?>" placeholder="Name of Claimant">
										</div>
										<div>
											<div class="form-group col-lg-6">
												<label>Livestock<span class="required">*</span></label>
												<select required class="form-control" name="livestock[]" value="<?php echo @$_POST['livestock']; ?>">
													<option></option>
													<option>Cattle</option>
													<option>Camel</option>
													<option>Goat</option>
													<option>Sheep</option>
													<option>Donkey</option>
												</select>
											</div>	
											<div class="form-group col-lg-6">
												<label>Total Number<span class="required">*</span></label>
												<input type='number' min=0 required class="form-control" name="tNumber[]" value="<?php echo @$_POST['tNumber']; ?>" placeholder="Total Number">
											</div>											
										</div>
										<div class="form-group col-lg-12">
											<label>Select files to upload <span class="required">*</span></label>
											<input type="file" name="file[]" required id="file" accept="audio/*,video/*,image/*,pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/msword" class="form-control" multiple>
										</div>
										<div class="box-body fieldGroups"> </div>										
										<div class="input-group-addon"> 
											<a href="javascript:void(0)" class="btn btn-success addMores"><span class="glyphicon glyphicon glyphicon-plus" aria-hidden="true"></span> Add More Livestock</a>
										</div>	
                                    </div>
                                </div>
								
								<div class="text-right m-t-xs">	
									<a class="btn btn-danger" href='Claim_Details?case=<?php echo  base64_encode($ClaimantBase);?>'>View Claim details</a>								
									<button type="submit" class="btn btn-success">Save Record</button>
									<input type="hidden" name="submitted" value="True">
									<input type="hidden" name="claimant" value="<?php echo $ClaimantBase;?>">
								</div>
							</form>	
						</div>							
                    </div>			
               
		<?php
		$ClaimantBase_=base64_decode($ClaimantBase);
		$selectIncidents="SELECT * FROM incidentestimate WHERE Claim_ID='$ClaimantBase_' AND status IS NULL";
		$querysIncidents=@mysqli_query($dbc,$selectIncidents);	 
		?>
            <div class="hpanel">
                 <div class="panel-body">					
                    <table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                        <thead>
                        <tr>
                            <th>Claimant</th>
                            <th>Amount</th>
                            <th>Computed Loss</th>                           
                            <th>
								<table border="0">
									<tr>
										<th>Livestock</th>
										<th>TLU</th>
										<th>TLU amount</th>
										<th>Total Amount</th>
									</tr>
								</table>
							</th>  
							<th></th>							
                        </tr>
                        </thead>
							<?php
								while($rw=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC)){
									$idIncidentEstimate=$rw['idIncidentEstimate'];
									
									$select="SELECT * FROM property_destroyed WHERE service_provider_ID='$idIncidentEstimate'";
									$querysIn=@mysqli_query($dbc,$select);
							?>
						<tr>
                            <th><?php echo $rw['name_of_Claimant'];?></th>
							<th><?php echo 'Kshs '.number_format($rw['claimed_amount'],2);?></th> 					
							<th><?php echo 'Kshs '.number_format($rw['lossamount'],2);?></th> 					
                            <th>
								<table>
								<?php
								while($rwIn=@mysqli_fetch_array($querysIn,MYSQLI_ASSOC)){
									?>
									<tr>
										<th><?php echo $rwIn['Property_Destroyed'];?></th> 	
										<th><?php echo $rwIn['tlu'];?></th> 								
										<th><?php echo 'Kshs '.number_format($rwIn['tlu_amount'],2);?></th> 										
										<th><?php echo 'Kshs '.number_format($rwIn['Amount'],2);?></th>
									</tr>
								<?php
								}
								?>
								</table>
							</th>
							<th><a href='DeleIncidence?cl=<?php echo base64_encode($rw['idIncidentEstimate']);?>&cls=<?php echo base64_encode($rw['Claim_ID']);?>' onclick="return confirm('Are you sure you want to REMOVE selected Record Claimant : <?php echo $rw['name_of_Claimant'];?>?');" ><i class="fa fa-trash" aria-hidden="true"></i> Remove Record</th> 
                        </tr>
							<?php
							}
							?>
                          
                    </table>
					<a class="btn btn-danger" href='gen_invoice?case=<?php echo  base64_encode($ClaimantBase);?>'> Generate Invoice</a>
                </div>
            </div>
        </div>
		
    </div>
    </div>

    <!-- Right sidebar -->
<div class="form-group fieldGroupCopys" style="display: none;">
	<div class="form-group col-lg-5">
		<label>Livestock<span class="required">*</span></label>
		<select class="form-control" name="livestock[]" value="<?php echo @$_POST['livestock']; ?>">
			<option></option>
			<option>Cattle</option>
			<option>Camel</option>
			<option>Goat</option>
			<option>Sheep</option>
			<option>Donkey</option>
		</select>
	</div>	
	<div class="form-group col-lg-5">
		<label>Total Number<span class="required">*</span></label>
		<input type='number' min=0 required class="form-control" name="tNumber[]" value="<?php echo @$_POST['tNumber']; ?>" placeholder="Total Number">
	</div>
	<div class="form-group col-lg-2"> 
		<label> </label>
		<a href="javascript:void(0)" class="btn btn-danger removes"><span class="glyphicon glyphicon glyphicon-remove" aria-hidden="true"></span> Remove</a>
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
<script src="js/jquery.min.js"></script>
<script type="text/javascript">

$(document).ready(function(){
		var maxGroup = 100;
		//add more fields group
		$(".addMores").click(function(){
			if($('body').find('.fieldGroups').length <= maxGroup){
				var fieldHTML = '<div class="form-group fieldGroups">'+$(".fieldGroupCopys").html()+'</div>';
				$('body').find('.fieldGroups:last').after(fieldHTML);
			}
		});
		
		//remove fields group
		$("body").on("click",".removes",function(){ 
				$(this).parents(".fieldGroups").remove();
		});
});

</script>
<script>
function myFunction() {
  var x = document.getElementById("mySelect").value;
  if(x=='Other'){
	$('#conceal-note').show();
  }else{
	 $('#conceal-note').hide();
  }
 
}

function myFunction_causes() {
  var x = document.getElementById("mySelect_causes").value;
  if(x=='Other'){
	$('#conceal-note_cause').show();
  }else{
	 $('#conceal-note_cause').hide();
  }
 
}

function myFunction_Location() {
  var x = document.getElementById("mySelect_Location").value;
  if(x=='Other'){
	$('#conceal-note_sel').show();
  }else{
	 $('#conceal-note_sel').hide();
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
<script>
$(function () {


        /**
         * Options for Line chart
         */
        var lineData = {
            labels: <?php echo json_encode(@$productnames); ?>,
            datasets: [
               
                {
                    label: "Example dataset",
                    fillColor: "rgba(98,203,49,0.5)",
                    strokeColor: "rgba(98,203,49,0.7)",
                    pointColor: "rgba(98,203,49,1)",
                    pointStrokeColor: "#fff",
                    pointHighlightFill: "#fff",
                    pointHighlightStroke: "rgba(26,179,148,1)",
                    data: <?php echo json_encode(@$saless); ?>
                }
            ]
        };

        var lineOptions = {
            scaleShowGridLines : true,
            scaleGridLineColor : "rgba(0,0,0,.05)",
            scaleGridLineWidth : 1,
            bezierCurve : true,
            bezierCurveTension : 0.4,
            pointDot : true,
            pointDotRadius : 4,
            pointDotStrokeWidth : 1,
            pointHitDetectionRadius : 20,
            datasetStroke : true,
            datasetStrokeWidth : 1,
            datasetFill : true,
            responsive: true
        };


        var ctx = document.getElementById("lineOptions").getContext("2d");
        var myNewChart = new Chart(ctx).Line(lineData, lineOptions);

        /**
         * Options for Sharp Line chart
         */
        var sharpLineData = {
            labels: ["January", "February", "March", "April", "May", "June", "July"],
            datasets: [
                {
                    label: "Example dataset",
                    fillColor: "rgba(98,203,49,0.5)",
                    strokeColor: "rgba(98,203,49,0.7)",
                    pointColor: "rgba(98,203,49,1)",
                    pointStrokeColor: "#fff",
                    pointHighlightFill: "#fff",
                    pointHighlightStroke: "rgba(98,203,49,1)",
                    data: [33, 48, 40, 19, 54, 27, 54]
                }
            ]
        };

        var sharpLineOptions = {
            scaleShowGridLines : true,
            scaleGridLineColor : "rgba(0,0,0,.05)",
            scaleGridLineWidth : 1,
            bezierCurve : false,
            pointDot : true,
            pointDotRadius : 4,
            pointDotStrokeWidth : 1,
            pointHitDetectionRadius : 20,
            datasetStroke : true,
            datasetStrokeWidth : 1,
            datasetFill : true,
            responsive: true
        };

        var ctx = document.getElementById("sharpLineOptions").getContext("2d");
        var myNewChart = new Chart(ctx).Line(sharpLineData, sharpLineOptions);


        /**
         * Options for Bar chart
         */
        var barOptions = {
            scaleBeginAtZero : true,
            scaleShowGridLines : true,
            scaleGridLineColor : "rgba(0,0,0,.05)",
            scaleGridLineWidth : 1,
            barShowStroke : true,
            barStrokeWidth : 1,
            barValueSpacing : 5,
            barDatasetSpacing : 1,
            responsive:true
        };

        /**
         * Data for Bar chart
         */
        var barData = {
            labels: ["January", "February", "March", "April", "May", "June", "July"],
            datasets: [
                {
                    label: "My First dataset",
                    fillColor: "rgba(220,220,220,0.5)",
                    strokeColor: "rgba(220,220,220,0.8)",
                    highlightFill: "rgba(220,220,220,0.75)",
                    highlightStroke: "rgba(220,220,220,1)",
                    data: [65, 59, 80, 81, 56, 55, 40]
                },
                {
                    label: "My Second dataset",
                    fillColor: "rgba(98,203,49,0.5)",
                    strokeColor: "rgba(98,203,49,0.8)",
                    highlightFill: "rgba(98,203,49,0.75)",
                    highlightStroke: "rgba(98,203,49,1)",
                    data: [28, 48, 40, 19, 86, 27, 90]
                }
            ]
        };

        var ctx = document.getElementById("barOptions").getContext("2d");
        var myNewChart = new Chart(ctx).Bar(barData, barOptions);

        /**
         * Options for Bar chart
         */
        var singleBarOptions = {
            scaleBeginAtZero : true,
            scaleShowGridLines : true,
            scaleGridLineColor : "rgba(0,0,0,.05)",
            scaleGridLineWidth : 1,
            barShowStroke : true,
            barStrokeWidth : 1,
            barValueSpacing : 5,
            barDatasetSpacing : 1,
            responsive:true
        };

        /**
         * Data for Bar chart
         */
        var singleBarData = {
            labels: <?php echo json_encode(@$productnames); ?>,
            datasets: [
                {
                    label: "My Second dataset",
                    fillColor: "rgba(98,203,49,0.5)",
                    strokeColor: "rgba(98,203,49,0.8)",
                    highlightFill: "rgba(98,203,49,0.75)",
                    highlightStroke: "rgba(98,203,49,1)",
                    data: <?php echo json_encode(@$saless); ?>,
                }
            ]
        };

        var ctx = document.getElementById("singleBarOptions").getContext("2d");
        var myNewChart = new Chart(ctx).Bar(singleBarData, singleBarOptions);


        var polarData = [
            {
                value: 120,
                color:"#62cb31",
                highlight: "#57b32c",
                label: "Homer"
            },
            {
                value: 140,
                color: "#80dd55",
                highlight: "#57b32c",
                label: "Inspinia"
            },
            {
                value: 100,
                color: "#a3e186",
                highlight: "#57b32c",
                label: "Luna"
            }
        ];

        var polarOptions = {
            scaleShowLabelBackdrop: true,
            scaleBackdropColor: "rgba(255,255,255,0.75)",
            scaleBeginAtZero: true,
            scaleBackdropPaddingY: 1,
            scaleBackdropPaddingX: 1,
            scaleShowLine: true,
            segmentShowStroke: true,
            segmentStrokeColor: "#fff",
            segmentStrokeWidth: 2,
            animationSteps: 100,
            animationEasing: "easeOutBounce",
            animateRotate: true,
            animateScale: false,
            responsive: true,

        };

        var ctx = document.getElementById("polarOptions").getContext("2d");
        var myNewChart = new Chart(ctx).PolarArea(polarData, polarOptions);


        var doughnutData = [
            {
                value: 20,
                color:"#62cb31",
                highlight: "#57b32c",
                label: "App"
            },
            {
                value: 120,
                color: "#91dc6e",
                highlight: "#57b32c",
                label: "Software"
            },
            {
                value: 100,
                color: "#a3e186",
                highlight: "#57b32c",
                label: "Laptop"
            }
        ];

        var doughnutOptions = {
            segmentShowStroke: true,
            segmentStrokeColor: "#fff",
            segmentStrokeWidth: 2,
            percentageInnerCutout: 45, // This is 0 for Pie charts
            animationSteps: 100,
            animationEasing: "easeOutBounce",
            animateRotate: true,
            animateScale: false,
            responsive: true,
        };


        var ctx = document.getElementById("doughnutChart").getContext("2d");
        var myNewChart = new Chart(ctx).Doughnut(doughnutData, doughnutOptions);

        var radarData = {
            labels: ["Eating", "Drinking", "Sleeping", "Designing", "Coding", "Cycling", "Running"],
            datasets: [
                {
                    label: "My First dataset",
                    fillColor: "rgba(98,203,49,0.2)",
                    strokeColor: "rgba(98,203,49,1)",
                    pointColor: "rgba(98,203,49,1)",
                    pointStrokeColor: "#fff",
                    pointHighlightFill: "#fff",
                    pointHighlightStroke: "#62cb31",
                    data: [65, 59, 66, 45, 56, 55, 40]
                },
                {
                    label: "My Second dataset",
                    fillColor: "rgba(98,203,49,0.4)",
                    strokeColor: "rgba(98,203,49,1)",
                    pointColor: "rgba(98,203,49,1)",
                    pointStrokeColor: "#fff",
                    pointHighlightFill: "#fff",
                    pointHighlightStroke: "#62cb31",
                    data: [28, 12, 40, 19, 63, 27, 87]
                }
            ]
        };

        var radarOptions = {
            scaleShowLine : true,
            angleShowLineOut : true,
            scaleShowLabels : false,
            scaleBeginAtZero : true,
            angleLineColor : "rgba(0,0,0,.1)",
            angleLineWidth : 1,
            pointLabelFontFamily : "'Arial'",
            pointLabelFontStyle : "normal",
            pointLabelFontSize : 10,
            pointLabelFontColor : "#666",
            pointDot : true,
            pointDotRadius : 2,
            pointDotStrokeWidth : 1,
            pointHitDetectionRadius : 20,
            datasetStroke : true,
            datasetStrokeWidth : 1,
            datasetFill : true,
        };

        var ctx = document.getElementById("radarChart").getContext("2d");
        var myNewChart = new Chart(ctx).Radar(radarData, radarOptions);
    });

</script>

</body>
</html>