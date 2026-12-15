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
    <title>::: HWC Scheme Admin :::</title>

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

<?php require('header.php');

require('leftmenu.php');

$claimant_name=@strip_tags(trim(base64_decode($_REQUEST['i'])));

?>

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
                            <span>Scheme Admin</span>
                        </li>
                    </ol>
                </div>
                <h2 class="font-light m-b-xs">
                   Claims <?php echo str_replace("'","",$claimant_name);?>
                </h2>
                <small>Cases reported</small>
            </div>
        </div>
    </div>


<div class="content animate-panel">
<?php
$less=@strip_tags(trim(base64_decode($_REQUEST['l'])));
$claim_type_1=@strip_tags(trim(base64_decode($_REQUEST['t'])));

if(!empty($claimant_name)){
	if(empty($claim_type_1)){
		if($claimant_name=="'Analyst Missing'"){
			$selectIncidents="SELECT *, concat('TAS', idclaims) as id_claims, idclaims FROM claims WHERE status IN ('Reported','Approved', 'Documentation Process','Verified')";
		}else{
			$selectIncidents="SELECT *, concat('TAS', idclaims) as id_claims, idclaims FROM claims WHERE status IN ($claimant_name)";
		}
	}else{
		if($claim_type_1 =='AB'){		
			$ab_counties = "'taita taveta', 'laikipia', 'baringo'";		
			$filters="AND county IN ($ab_counties)";		
		}elseif($claim_type_1 =='PULA'){
			$pula_counties = "'narok', 'kajiado', 'meru'";		
			$filters="AND county IN ($pula_counties)";
		}elseif($claim_type_1 =='MINET'){
			$filters="AND category IN ('Death','Injury')";
		}else{
			$filters="";
		}
		if($claimant_name=="'Analyst Missing'"){
			$selectIncidents="SELECT *, concat('TAS', idclaims) as id_claims, idclaims FROM claims WHERE status IN ('Reported','Approved', 'Documentation Process','Verified') $filters";
		}else{
			$selectIncidents="SELECT *, concat('TAS', idclaims) as id_claims, idclaims FROM claims WHERE status IN ($claimant_name) $filters";
		}
	}
}else{
	$selectIncidents="SELECT *, concat('TAS', idclaims) as id_claims, idclaims FROM claims";
}

//echo "Type : ".$selectIncidents;
//echo "Type : ".$claimant_name;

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
							<th>Claim No</th>
                            <th>Category</th>
                            <th>Name</th>
							<th>Phone No</th>
                            <th>Date Reported</th>
                            <th>County</th>
                            <th>Sub-County</th>
                            <th>Exact Location</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                        </thead>
							<?php
							while($rw=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC)){
								$Claimant=$rw['idclaims'];
								
								$select_Claim_ver="SELECT * FROM kws_form_report WHERE claim_id='$Claimant'";
								$querys_Claim_ver=@mysqli_query($dbc,$select_Claim_ver);	
								$count_nums_ver=mysqli_num_rows($querys_Claim_ver);
								
								if($less=='KWS_Approved'){
									$count_nums_ver=$count_nums_ver;
								}elseif($claimant_name=="'Analyst Missing'"){
									$count_nums_ver=$count_nums_ver;
								}else{
									$count_nums_ver=0;
								}
								
								if($count_nums_ver > 0){
																				
								?>
								<tr>						
									<th><?php echo mysqli_real_escape_string($dbc,$rw['id_claims']);?></th>
									<th><?php echo mysqli_real_escape_string($dbc,$rw['category']);?></th>
									<th><?php echo mysqli_real_escape_string($dbc,$rw['Claimant']);?></th>  
									<th><?php echo mysqli_real_escape_string($dbc,$rw['cellphone']);?></th>  
									<th><?php echo mysqli_real_escape_string($dbc,$rw['datereported']);?></th> 
									<th><?php echo mysqli_real_escape_string($dbc,$rw['county']);?></th>
									<th><?php echo mysqli_real_escape_string($dbc,$rw['subcounty']);?></th>
									<th><?php echo mysqli_real_escape_string($dbc,$rw['exactlocation']);?></th>						
								   <th><?php echo mysqli_real_escape_string($dbc,$rw['status']);?></th>
								   <th><a href="vClaim_Details?case=<?php echo base64_encode($rw['idclaims']);?>">Details</a></th>
								</tr>
								<?php
								}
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