<?php
include_once("config/General.php");
?>
<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Page title -->
    <title>::: Claims Hub Call Centre :::</title>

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
	<style>
		.button {
		  background-color: red; /* RED */
		  border: none;
		  color: white;
		  padding: 1px 20px;
		  text-align: center;
		  text-decoration: none;
		  display: inline-block;
		  font-size: 12px;
		}
		.buttonNotapproved{
		  background-color: red; /* RED */
		  border: none;
		  color: white;
		  padding: 1px 10px;
		  text-align: center;
		  text-decoration: none;
		  display: inline-block;
		  font-size: 12px;
		}
		.buttonComplete {
		  background-color: #339900; 
		  border: none;
		  color: white;
		  padding: 1px 20px;
		  text-align: center;
		  text-decoration: none;
		  display: inline-block;
		  font-size: 12px;
		}
		.buttonApproved{
		  background-color: #339900; 
		  border: none;
		  color: white;
		  padding: 1px 20px;
		  text-align: center;
		  text-decoration: none;
		  display: inline-block;
		  font-size: 12px;
		}
		.buttoninprogress {
		  background-color: #ff9966; /* Green */
		  border: none;
		  color: white;
		  padding: 1px 20px;
		  text-align: center;
		  text-decoration: none;
		  display: inline-block;
		  font-size: 12px;
		}
		.buttonreported {
		  background-color: #FCFBFB; /* Green */
		  border: none;
		  color: black;
		  padding: 1px 20px;
		  text-align: center;
		  text-decoration: none;
		  display: inline-block;
		  font-size: 12px;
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

    <div class="normalheader transition animated fadeIn">
        <div class="hpanel">
            <div class="panel-body">
                <a class="small-header-action" href="">
                    <div class="clip-header">
                        <i class="fa fa-arrow-up"></i>
                    </div>
                </a>

                <div id="hbreadcrumb" class="pull-right m-t-lg">
                    <ol class="hbreadcrumb breadcrumb">
                        <li><a href="">Dashboard</a></li>
                        <li>
                            <span>Incidence</span>
                        </li>
                        <li class="active">
                            <span>Claims Hub</span>
                        </li>
                    </ol>
                </div>
                <h2 class="font-light m-b-xs">
                    Call Centre
                </h2>
                <small>Cases reported</small>
            </div>
        </div>
    </div>


<div class="content animate-panel">
<?php
$username=@$_SESSION['userlogs_d'];	

$selectIncidents="SELECT * FROM claims WHERE staff_username='$username' AND status != 'Declined'";
$querysIncidents=@mysqli_query($dbc,$selectIncidents);

?>

    <div class="row">
		
        <div class="col-lg-12">
            <div class="hpanel">
                <div class="panel-heading">
                    <div class="panel-tools">
                        <a class="showhide"><i class="fa fa-chevron-up"></i></a>
                        <a class="closebox"><i class="fa fa-times"></i></a>
                    </div>
                    All Claims
                </div>
                <div class="panel-body">
					
                    <table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                        <thead>
                        <tr>
                            <th>Category</th>
                            <th>Name</th>
                            <th>Phone No</th>
                            <th>County</th>
                            <th>Sub-County</th>
                            <th>Exact Location</th>
                            <th>Status</th>
                            <th>Date Reported</th>
                            <th></th>
                        </tr>
                        </thead>
							<?php
								while($rw=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC)){
									$status=$rw['status'];
								$Claimant=$rw['idclaims'];
								
								if($status=='Declined'){
									$class='button';
									$name='Declined';
								}else{
									$Checkcomplete="SELECT kws,police,category,cvo,doctor,cropassessor,lossadjuster,investigator,paravet FROM claims WHERE idclaims='$Claimant'";
									$queryssCaseSubComplete=@mysqli_query($dbc,$Checkcomplete);
									$rwClaimantComplete=@mysqli_fetch_array($queryssCaseSubComplete,MYSQLI_ASSOC);
									$cropassessor=$rwClaimantComplete['cropassessor'];
									$lossadjuster=$rwClaimantComplete['lossadjuster'];
									$investigator=$rwClaimantComplete['investigator'];
									$paravet=$rwClaimantComplete['paravet'];
									$doctor=$rwClaimantComplete['doctor'];
									$cvo=$rwClaimantComplete['cvo'];
									$police=$rwClaimantComplete['police'];
									$category=$rwClaimantComplete['category'];
									$kws=$rwClaimantComplete['kws'];
									
									if($kws==1){
										$inState='Approved';
										$classapp='buttonApproved';										
										if($category=='Death'){
											if($cvo =='1' AND $investigator =='1' AND $doctor =='1' AND $police=='1'){
												$class='buttonComplete';
												$name='Reports Complete';
											}elseif($cvo =='1' OR $investigator =='1' OR $doctor =='1' OR $police=='1'){
												$class='buttoninprogress';
												$name='In Progress';
											}else{
												$class='buttonreported';
												$name='Claim Reported';
											}
										}										
										if($category=='Crop Damage'){
											if($cvo =='1' AND $investigator =='1' AND $lossadjuster =='1' AND $cropassessor=='1'){
												$class='buttonComplete';
												$name='Reports Complete';
											}elseif($cvo =='1' OR $investigator =='1' OR $lossadjuster =='1' OR $cropassessor=='1'){
												$class='buttoninprogress';
												$name='In Progress';
											}else{
												$class='buttonreported';
												$name='Claim Reported';
											}
										}										
										if($category=='Property Damage'){
											if($cvo =='1' AND $lossadjuster =='1' AND $investigator =='1'){
												$class='buttonComplete';
												$name='Reports Complete';
											}elseif($cvo =='1' OR $lossadjuster =='1' OR $investigator =='1'){
												$class='buttoninprogress';
												$name='In Progress';
											}else{
												$class='buttonreported';
												$name='Claim Reported';
											}
										}
										if($category=='Livestock'){
											if($cvo =='1' AND $investigator =='1' AND $paravet =='1' AND $lossadjuster=='1'){
												$class='buttonComplete';
												$name='Reports Complete';
											}elseif($cvo =='1' OR $investigator =='1' OR $paravet =='1' OR $lossadjuster=='1'){
												$class='buttoninprogress';
												$name='In Progress';
											}else{
												$class='buttonreported';
												$name='Claim Reported';
											}
										}
										if($category=='Injury'){
											if($cvo =='1' AND $investigator =='1' AND $doctor =='1'){
												$class='buttonComplete';
												$name='Reports Complete';
											}elseif($cvo =='1' OR $investigator =='1' OR $doctor =='1'){
												$class='buttoninprogress';
												$name='In Progress';
											}else{
												$class='buttonreported';
												$name='Claim Reported';
											}
										}										
									}else{
										$inState='NOT Approved';
										$classappnot='buttonNotapproved';
										$classapp='buttonNotapproved';
										if($category=='Death'){
											if($cvo =='1' AND $investigator =='1' AND $doctor =='1' AND $police=='1'){
												$class='buttonComplete';
												$name='Reports Complete';
											}elseif($cvo =='1' OR $investigator =='1' OR $doctor =='1' OR $police=='1'){
												$class='buttoninprogress';
												$name='In Progress';
											}else{
												$class='buttonreported';
												$name='Claim Reported';
											}
										}										
										if($category=='Crop Damage'){
											if($cvo =='1' AND $investigator =='1' AND $lossadjuster =='1' AND $cropassessor=='1'){
												$class='buttonComplete';
												$name='Reports Complete';
											}elseif($cvo =='1' OR $investigator =='1' OR $lossadjuster =='1' OR $cropassessor=='1'){
												$class='buttoninprogress';
												$name='In Progress';
											}else{
												$class='buttonreported';
												$name='Claim Reported';
											}
										}										
										if($category=='Property Damage'){
											if($cvo =='1' AND $lossadjuster =='1' AND $investigator =='1'){
												$class='buttonComplete';
												$name='Reports Complete';
											}elseif($cvo =='1' OR $lossadjuster =='1' OR $investigator =='1'){
												$class='buttoninprogress';
												$name='In Progress';
											}else{
												$class='buttonreported';
												$name='Claim Reported';
											}
										}
										if($category=='Livestock'){
											if($cvo =='1' AND $investigator =='1' AND $paravet =='1' AND $lossadjuster=='1'){
												$class='buttonComplete';
												$name='Reports Complete';
											}elseif($cvo =='1' OR $investigator =='1' OR $paravet =='1' OR $lossadjuster=='1'){
												$class='buttoninprogress';
												$name='In Progress';
											}else{
												$class='buttonreported';
												$name='Claim Reported';
											}
										}
										if($category=='Injury'){
											if($cvo =='1' AND $investigator =='1' AND $doctor =='1'){
												$class='buttonComplete';
												$name='Reports Complete';
											}elseif($cvo =='1' OR $investigator =='1' OR $doctor =='1'){
												$class='buttoninprogress';
												$name='In Progress';
											}else{
												$class='buttonreported';
												$name='Claim Reported';
											}
										}
										
										if(empty($class) OR empty($name)){
											$class='buttonreported';
											$name='Claim Reported';
										}
									}										
								}
							?>
						<tr>
                            <th><?php echo $rw['category'];?></th>
							<th><?php echo $rw['Claimant'];?></th>                            
                            <th><?php echo $rw['cellphone'];?></th>
                            <th><?php echo $rw['county'];?></th>
                            <th><?php echo $rw['subcounty'];?></th>
                            <th><?php echo $rw['exactlocation'];?></th>
                            <th><div class="<?php if($inState=='Approved'){ echo $classapp;}else{echo $classappnot;}?>"> <?php echo 'KWS '.$inState;?></div><div class="<?php echo $class;?>"> <?php echo $name;?></div></th>
                            <th><?php echo $rw['datereported'];?></th>
							<th><a href="Details?case=<?php echo base64_encode($rw['idclaims']);?>&Cases=<?php echo base64_encode($rw['category']) ;?>">Details</a></th>
                        </tr>
							<?php
							}
							?>
                          
                    </table>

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