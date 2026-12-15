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
    <title>::: Incidence data :::</title>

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
		  background-color: red; /* Green */
		  border: none;
		  color: white;
		  padding: 1px 20px;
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
		
		.button_Complete{
		  background-color: red; 
		  border: none;
		  color: white;
		  padding: 1px 4px;
		  text-align: center;
		  font-size: 12px;
		}
		.button_Complete a{
		  background-color: red; 
		  border: none;
		  color: white;
		  padding: 1px 4px;
		  text-align: center;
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
                            <span>Cases</span>
                        </li>
                    </ol>
                </div>
                <h2 class="font-light m-b-xs">
                    Claims
                </h2>
                <small>Cases reported</small>
            </div>
        </div>
    </div>


<div class="content animate-panel">
	
	<?php
	$select_claim_ver="SELECT status, count(idclaims)as counted FROM claims WHERE county IN ('narok', 'kajiado', 'meru') AND category NOT IN('Death', 'Injury') GROUP BY status ORDER BY Status";
	//$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	
	
	
	?>
	<div class="row">
		<div class="col-lg-12">
			<button id="popup" class="button" onclick="div_show()">Download Reports</button>
		</div>
		<div class="col-lg-12">
            <div class="hpanel">
				<div class="panel-body">				
					<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
						
                        <thead>							
                        <tr>
                            <th>All HWC Reported Incidents</th>
							<th>CVO Pending</th>
                            <th>CVO Completed</th>                            
                            <th>KWS Pending</th>
                            <th>KWS Approved</th>
                            <th>KWS Rejected</th>
                            <th>Analyst Pending</th>
							<th>Analyst Approved</th>
                            <th>Analyst Declined</th>
                            <th>Closed</th>
                        </tr>
						<tr>
							<th colspan='10' style="vertical-align : middle;text-align:center;" >PULA CLAIMS</th>	
						</tr>						
                        </thead>
							<?php
							$counties = "'narok', 'kajiado', 'meru'";	
							
							$CVO_Pending=0;
							$CVO_Completed=0;
							$KWS_Pending=0;
							$KWS_Approved=0;
							$Analyst_Pending=0;
							$Analyst_Approved=0;
							$Analyst_Declined=0;
							$Closed=0;
							
							//Total_Claims
							$select_claim_check="SELECT idclaims FROM claims WHERE county IN ($counties) AND category NOT IN('Death', 'Injury')";
							$querys_claims_check=@mysqli_query($dbc,$select_claim_check);	
							$total_claims=mysqli_num_rows($querys_claims_check);
							
							//CVO pending
							$select_claim_check="SELECT idclaims FROM claims WHERE status IN('cvo pending','reported') AND county IN ($counties) AND category NOT IN('Death', 'Injury')";
							$querys_claims_check=@mysqli_query($dbc,$select_claim_check);	
							$CVO_Pending=mysqli_num_rows($querys_claims_check);
							
							//CVO Completed (NO KWS, NO Analyst)
							$id_to_check='0';	
							$select_claim_check="SELECT status, idclaims FROM claims WHERE status IN ('CVO Completed') AND county IN ($counties) AND category NOT IN('Death', 'Injury')";
							$querys_claims_check=@mysqli_query($dbc,$select_claim_check);
							$CVO_count=mysqli_num_rows($querys_claims_check);
							while($rw_claims_check=@mysqli_fetch_array($querys_claims_check,MYSQLI_ASSOC)){
								$id_to_check=$id_to_check.','.$rw_claims_check['idclaims'];
							}
							
							$select_count_cvo="SELECT claim_id FROM kws_form_report WHERE claim_id IN ($id_to_check)";									
							$querys_count_cvo=@mysqli_query($dbc,$select_count_cvo);									
							$kws_num_counts=mysqli_num_rows($querys_count_cvo);							
							$CVO_Completed=$CVO_count-$kws_num_counts;
															
							//KWS Pending (ONLY CVO Approved)
							$KWS_Pending=$CVO_Completed;
							
							//KWS Approved (ONLY KWS)
							$id_kws="0";
							$kws_claim="SELECT status, idclaims FROM claims WHERE county IN ($counties) AND category NOT IN('Death', 'Injury')";
							$querys_claims_kws=@mysqli_query($dbc,$kws_claim);
							while($rw_claims_kws=@mysqli_fetch_array($querys_claims_kws,MYSQLI_ASSOC)){
								$id_kws=$id_kws.','.$rw_claims_kws['idclaims'];
							}
							
							$select_count_kws="SELECT claim_id FROM kws_form_report WHERE claim_id IN ($id_kws)";									
							$querys_count_kws=@mysqli_query($dbc,$select_count_kws);									
							$KWS_Approved=mysqli_num_rows($querys_count_kws);
							
							//KWS Rejected
							$kws_claim_check="SELECT status, idclaims FROM claims WHERE status IN('KWS Rejected') AND county IN ($counties) AND category NOT IN('Death', 'Injury')";
							$querys_claims=@mysqli_query($dbc,$kws_claim_check);	
							$kws_rejected_counts=mysqli_num_rows($querys_claims);

							//Analyst Pending (Has KWS Report No Action from Analyst)
							$id_analyst="0";
							$analyst_claim_check="SELECT status, idclaims FROM claims WHERE status IN('Analyst Pending') AND county IN ($counties) AND category NOT IN('Death', 'Injury')";
							$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
							$analyst_num_counts=mysqli_num_rows($querys_claims);
							while($rw_claims_analyst=@mysqli_fetch_array($querys_claims,MYSQLI_ASSOC)){
								$id_analyst=$id_analyst.','.$rw_claims_analyst['idclaims'];
							}
							
							$count_kws_analyst="SELECT claim_id FROM kws_form_report WHERE claim_id IN ($id_analyst)";									
							$analyst_count_kws=@mysqli_query($dbc,$count_kws_analyst);									
							$Analyst_Pending=mysqli_num_rows($analyst_count_kws);	
							
							//Analyst Approved (Analyst Aproved)
							$analyst_claim_check="SELECT status, idclaims FROM claims WHERE status IN('Approved') AND county IN ($counties) AND category NOT IN('Death', 'Injury')";
							$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
							$Analyst_Approved=mysqli_num_rows($querys_claims);
							
							//Analyst Approved (Analyst Aproved)
							$analyst_claim_check="SELECT status, idclaims FROM claims WHERE status IN('Rejected','Declined') AND county IN ($counties) AND category NOT IN('Death', 'Injury')";
							$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
							$Analyst_Declined=mysqli_num_rows($querys_claims);
							
							//Closed
							$analyst_claim_check="SELECT status, idclaims FROM claims WHERE status IN('closed') AND county IN ($counties) AND category NOT IN('Death', 'Injury')";
							$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
							$Closed=mysqli_num_rows($querys_claims);
							
							?>
							<tr>
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('Pula');?>&tc=<?php echo base64_encode('All_Claims');?>"><h4><?php echo number_format($total_claims); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('Pula');?>&tc=<?php echo base64_encode('CVO_Pending');?>"><h4><?php echo number_format($CVO_Pending); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('Pula');?>&tc=<?php echo base64_encode('CVO_Completed');?>"><h4><?php echo number_format($CVO_Completed); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('Pula');?>&tc=<?php echo base64_encode('KWS_Pending');?>"><h4><?php echo number_format($KWS_Pending); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('Pula');?>&tc=<?php echo base64_encode('KWS_Approved');?>"><h4><?php echo number_format($KWS_Approved); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('Pula');?>&tc=<?php echo base64_encode('KWS_Rejected');?>"><h4><?php echo number_format($kws_rejected_counts); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('Pula');?>&tc=<?php echo base64_encode('Analyst_Pending');?>"><h4><?php echo number_format($Analyst_Pending); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('Pula');?>&tc=<?php echo base64_encode('Analyst_Approved');?>"><h4><?php echo number_format($Analyst_Approved); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('Pula');?>&tc=<?php echo base64_encode('Analyst_Declined');?>"><h4><?php echo number_format($Analyst_Declined); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('Pula');?>&tc=<?php echo base64_encode('Closed');?>"><h4><?php echo number_format($Closed); ?></h4></a></th>														
							</tr>						                         
							
							<tr>
								<th colspan='10' style="vertical-align : middle;text-align:center;" >AB CLAIMS</th>	
							</tr>
				
							
							<?php
							$counties = "'taita taveta', 'laikipia', 'baringo'";	
							
							$CVO_Pending=0;
							$CVO_Completed=0;
							$KWS_Pending=0;
							$KWS_Approved=0;
							$Analyst_Pending=0;
							$Analyst_Approved=0;
							$Analyst_Declined=0;
							$Closed=0;
							
							//Total_Claims
							$select_claim_check="SELECT idclaims FROM claims WHERE county IN ($counties) AND category NOT IN('Death', 'Injury')";
							$querys_claims_check=@mysqli_query($dbc,$select_claim_check);	
							$total_claims=mysqli_num_rows($querys_claims_check);
							
							//CVO pending
							$select_claim_check="SELECT idclaims FROM claims WHERE status IN('cvo pending','reported', 'Acknowledged', 'Assigned', 'Onsite', 'Travel') AND county IN ($counties) AND category NOT IN('Death', 'Injury')";
							$querys_claims_check=@mysqli_query($dbc,$select_claim_check);	
							$CVO_Pending=mysqli_num_rows($querys_claims_check);
							
							//CVO Completed (NO KWS, NO Analyst)
							$id_to_check='0';	
							$select_claim_check="SELECT status, idclaims FROM claims WHERE status IN ('CVO Completed', 'Checklist Submitted') AND county IN ($counties) AND category NOT IN('Death', 'Injury')";
							$querys_claims_check=@mysqli_query($dbc,$select_claim_check);
							$CVO_count=mysqli_num_rows($querys_claims_check);
							while($rw_claims_check=@mysqli_fetch_array($querys_claims_check,MYSQLI_ASSOC)){
								$id_to_check=$id_to_check.','.$rw_claims_check['idclaims'];
							}
							
							$select_count_cvo="SELECT claim_id FROM kws_form_report WHERE claim_id IN ($id_to_check)";									
							$querys_count_cvo=@mysqli_query($dbc,$select_count_cvo);									
							$kws_num_counts=mysqli_num_rows($querys_count_cvo);							
							$CVO_Completed=$CVO_count-$kws_num_counts;
															
							//KWS Pending (ONLY CVO Approved)
							$KWS_Pending=$CVO_Completed;
							
							//KWS Approved (ONLY KWS)
							$id_kws="0";
							$kws_claim="SELECT status, idclaims FROM claims WHERE county IN ($counties) AND category NOT IN('Death', 'Injury')";
							$querys_claims_kws=@mysqli_query($dbc,$kws_claim);
							while($rw_claims_kws=@mysqli_fetch_array($querys_claims_kws,MYSQLI_ASSOC)){
								$id_kws=$id_kws.','.$rw_claims_kws['idclaims'];
							}
							
							$select_count_kws="SELECT claim_id FROM kws_form_report WHERE claim_id IN ($id_kws)";									
							$querys_count_kws=@mysqli_query($dbc,$select_count_kws);									
							$KWS_Approved=mysqli_num_rows($querys_count_kws);
							
							//KWS Rejected
							$kws_claim_check="SELECT status, idclaims FROM claims WHERE status IN('KWS Rejected') AND county IN ($counties) AND category NOT IN('Death', 'Injury')";
							$querys_claims=@mysqli_query($dbc,$kws_claim_check);	
							$kws_rejected_counts=mysqli_num_rows($querys_claims);

							//Analyst Pending (Has KWS Report No Action from Analyst)
							$id_analyst="0";
							$analyst_claim_check="SELECT status, idclaims FROM claims WHERE status IN('Checklist Submitted') AND county IN ($counties) AND category NOT IN('Death', 'Injury')";
							$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
							$analyst_num_counts=mysqli_num_rows($querys_claims);
							while($rw_claims_analyst=@mysqli_fetch_array($querys_claims,MYSQLI_ASSOC)){
								$id_analyst=$id_analyst.','.$rw_claims_analyst['idclaims'];
							}
							
							$count_kws_analyst="SELECT claim_id FROM kws_form_report WHERE claim_id IN ($id_analyst)";									
							$analyst_count_kws=@mysqli_query($dbc,$count_kws_analyst);									
							$Analyst_Pending=mysqli_num_rows($analyst_count_kws);	
							
							//Analyst Approved (Analyst Aproved)
							$analyst_claim_check="SELECT status, idclaims FROM claims WHERE status IN('Approved') AND county IN ($counties) AND category NOT IN('Death', 'Injury')";
							$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
							$Analyst_Approved=mysqli_num_rows($querys_claims);
							
							//Analyst Declined (Rejected)
							$analyst_claim_check="SELECT status, idclaims FROM claims WHERE status IN('Rejected','Declined','Deferred') AND county IN ($counties) AND category NOT IN('Death', 'Injury')";
							$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
							$Analyst_Declined=mysqli_num_rows($querys_claims);
							
							//Closed
							$analyst_claim_check="SELECT status, idclaims FROM claims WHERE status IN('closed') AND county IN ($counties) AND category NOT IN('Death', 'Injury')";
							$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
							$Closed=mysqli_num_rows($querys_claims);
							
							?>
							<tr>
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('AB');?>&tc=<?php echo base64_encode('All_Claims');?>"><h4><?php echo number_format($total_claims); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('AB');?>&tc=<?php echo base64_encode('CVO_Pending');?>"><h4><?php echo number_format($CVO_Pending); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('AB');?>&tc=<?php echo base64_encode('CVO_Completed');?>"><h4><?php echo number_format($CVO_Completed); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('AB');?>&tc=<?php echo base64_encode('KWS_Pending');?>"><h4><?php echo number_format($KWS_Pending); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('AB');?>&tc=<?php echo base64_encode('KWS_Approved');?>"><h4><?php echo number_format($KWS_Approved); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('AB');?>&tc=<?php echo base64_encode('KWS_Rejected');?>"><h4><?php echo number_format($kws_rejected_counts); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('AB');?>&tc=<?php echo base64_encode('Analyst_Pending');?>"><h4><?php echo number_format($Analyst_Pending); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('AB');?>&tc=<?php echo base64_encode('Analyst_Approved');?>"><h4><?php echo number_format($Analyst_Approved); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('AB');?>&tc=<?php echo base64_encode('Analyst_Declined');?>"><h4><?php echo number_format($Analyst_Declined); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('AB');?>&tc=<?php echo base64_encode('Closed');?>"><h4><?php echo number_format($Closed); ?></h4></a></th>													
							</tr>
							<tr>
								<th colspan='10' style="vertical-align : middle;text-align:center;" >MINET CLAIMS</th>	
							</tr>
							<?php
							$counties = "'taita taveta', 'laikipia', 'baringo'";	
							
							$CVO_Pending=0;
							$CVO_Completed=0;
							$KWS_Pending=0;
							$KWS_Approved=0;
							$Analyst_Pending=0;
							$Analyst_Approved=0;
							$Analyst_Declined=0;
							$Closed=0;
							
							//Total_Claims
							$select_claim_check="SELECT idclaims FROM claims WHERE category IN('Death', 'Injury')";
							$querys_claims_check=@mysqli_query($dbc,$select_claim_check);	
							$total_claims=mysqli_num_rows($querys_claims_check);
							
							//CVO pending
							$select_claim_check="SELECT idclaims FROM claims WHERE status IN('cvo pending','reported', 'Acknowledged', 'Assigned', 'Onsite', 'Travel') AND category IN('Death', 'Injury')";
							$querys_claims_check=@mysqli_query($dbc,$select_claim_check);	
							$CVO_Pending=mysqli_num_rows($querys_claims_check);
							
							//CVO Completed (NO KWS, NO Analyst)
							$id_to_check='0';	
							$select_claim_check="SELECT status, idclaims FROM claims WHERE status IN ('CVO Completed', 'Checklist Submitted') AND category IN('Death', 'Injury')";
							$querys_claims_check=@mysqli_query($dbc,$select_claim_check);
							$CVO_count=mysqli_num_rows($querys_claims_check);
							while($rw_claims_check=@mysqli_fetch_array($querys_claims_check,MYSQLI_ASSOC)){
								$id_to_check=$id_to_check.','.$rw_claims_check['idclaims'];
							}
							
							$select_count_cvo="SELECT claim_id FROM kws_form_report WHERE claim_id IN ($id_to_check)";									
							$querys_count_cvo=@mysqli_query($dbc,$select_count_cvo);									
							$kws_num_counts=mysqli_num_rows($querys_count_cvo);							
							$CVO_Completed=$CVO_count-$kws_num_counts;
														
							//KWS Approved (ONLY KWS)
							$id_kws="0";
							$kws_claim="SELECT status, idclaims FROM claims WHERE category IN('Death', 'Injury')";
							$querys_claims_kws=@mysqli_query($dbc,$kws_claim);
							while($rw_claims_kws=@mysqli_fetch_array($querys_claims_kws,MYSQLI_ASSOC)){
								$id_kws=$id_kws.','.$rw_claims_kws['idclaims'];
							}
							
							$select_count_kws="SELECT claim_id FROM kws_form_report, claims WHERE claims.idclaims=kws_form_report.claim_id AND claim_id IN ($id_kws) AND claims.status NOT IN ('Rejected')";									
							$querys_count_kws=@mysqli_query($dbc,$select_count_kws);									
							$KWS_Approved=mysqli_num_rows($querys_count_kws);
							
							//KWS Rejected
							$kws_claim_check="SELECT status, idclaims FROM claims WHERE status IN('KWS Rejected') AND category IN('Death', 'Injury')";
							$querys_claims=@mysqli_query($dbc,$kws_claim_check);	
							$kws_rejected_counts=mysqli_num_rows($querys_claims);

							//Analyst Pending (Has KWS Report No Action from Analyst)
							$id_analyst="0";
							$analyst_claim_check="SELECT status, idclaims FROM claims WHERE status IN('Analyst Pending', 'Verified','Documentation Process') AND category IN('Death', 'Injury')";
							$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
							$analyst_num_counts=mysqli_num_rows($querys_claims);
							while($rw_claims_analyst=@mysqli_fetch_array($querys_claims,MYSQLI_ASSOC)){
								$id_analyst=$id_analyst.','.$rw_claims_analyst['idclaims'];
							}
							
							$count_kws_analyst="SELECT claim_id FROM kws_form_report WHERE claim_id IN ($id_analyst)";									
							$analyst_count_kws=@mysqli_query($dbc,$count_kws_analyst);									
							//$Analyst_Pending=mysqli_num_rows($analyst_count_kws);
					
														
							$analyst_claim_check="SELECT status, idclaims FROM claims WHERE status IN('Approved','Documentation Process') AND category IN('Death', 'Injury')";
							$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
							$Analyst_Approved=mysqli_num_rows($querys_claims);
							
							//Analyst Approved (Analyst Aproved)
							$analyst_claim_check="SELECT status, idclaims FROM claims WHERE status IN('Fully Documented') AND category IN('Death', 'Injury')";
							$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
							$Analyst_Approved_real=mysqli_num_rows($querys_claims);
							
							//Analyst Pending (Analyst Pending)
							$analyst_claim_check="SELECT status, idclaims FROM claims WHERE status IN('Approved','Documentation Process') AND category IN('Death', 'Injury')";
							$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
							$Analyst_Pending=mysqli_num_rows($querys_claims);
							
							//KWS Pending (Analyst Approved No KWS)
							$kws_analyst="0";
							$analyst_claim_check="SELECT status, idclaims FROM claims WHERE status IN('Approved','Documentation Process') AND category IN('Death', 'Injury')";
							$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
							$analyst_num_counts=mysqli_num_rows($querys_claims);
							while($rw_claims_analyst=@mysqli_fetch_array($querys_claims,MYSQLI_ASSOC)){
								$kws_analyst=$kws_analyst.','.$rw_claims_analyst['idclaims'];
							}
							
							$count_kws_analyst="SELECT claim_id FROM kws_form_report WHERE claim_id IN ($kws_analyst)";									
							$analyst_count_kws=@mysqli_query($dbc,$count_kws_analyst);									
							$KWS_Pending=$Analyst_Approved-mysqli_num_rows($analyst_count_kws);
														
							//Analyst Declined (Rejected)
							$analyst_claim_check="SELECT status, idclaims FROM claims WHERE status IN('Rejected','Declined','Deferred') AND category IN('Death', 'Injury')";
							$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
							$Analyst_Declined=mysqli_num_rows($querys_claims);
							
							//Closed
							$analyst_claim_check="SELECT status, idclaims FROM claims WHERE status IN('closed') AND category IN('Death', 'Injury')";
							$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
							$Closed=mysqli_num_rows($querys_claims);
							
							?>
							<tr>
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('Minet');?>&tc=<?php echo base64_encode('All_Claims');?>"><h4><?php echo number_format($total_claims); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('Minet');?>&tc=<?php echo base64_encode('CVO_Pending');?>"><h4><?php echo number_format($CVO_Pending); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('Minet');?>&tc=<?php echo base64_encode('CVO_Completed');?>"><h4><?php echo number_format($CVO_Completed); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('Minet');?>&tc=<?php echo base64_encode('KWS_Pending');?>"><h4><?php echo number_format($KWS_Pending); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('Minet');?>&tc=<?php echo base64_encode('KWS_Approved');?>"><h4><?php echo number_format($KWS_Approved); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('Minet');?>&tc=<?php echo base64_encode('KWS_Rejected');?>"><h4><?php echo number_format($kws_rejected_counts); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('Minet');?>&tc=<?php echo base64_encode('Analyst_Pending');?>"><h4><?php echo number_format($Analyst_Pending); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('Minet');?>&tc=<?php echo base64_encode('Analyst_Approved');?>"><h4><?php echo number_format($Analyst_Approved_real); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('Minet');?>&tc=<?php echo base64_encode('Analyst_Declined');?>"><h4><?php echo number_format($Analyst_Declined); ?></h4></a></th>														
								<th style="vertical-align : middle;text-align:center;" ><a href="all_lclaims.php?t=<?php echo base64_encode('Minet');?>&tc=<?php echo base64_encode('Closed');?>"><h4><?php echo number_format($Closed); ?></h4></a></th>													
							</tr>
						</thead>  

						<tr>
							<th colspan='10' style="vertical-align : middle;text-align:center;" >STATE DEPARTMENT APPROVALS</th>	
						</tr>
						
						<?php
						$select_state="SELECT status, count(idclaims)as Counted FROM claims WHERE status IN ('Approved By AIE', 'Declined By AIE','Approved By Finance', 'Approved By PS','Approved By CFO', 'Declined By Finance', 'Declined By PS','Declined By CFO') GROUP BY status";
						$querys_state=@mysqli_query($dbc,$select_state);
						
						?>						
                    </table>
					<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
						
                        <thead>							
                        <tr>                            
							<th>Status</th>
                            <th>Number of Claims</th>   
                        </tr>
						</thead>
						
						<?php
						while($rw_claims_state=@mysqli_fetch_array($querys_state,MYSQLI_ASSOC)){
							?>
							<tr>                            
								<th><h5><?php echo $rw_claims_state['status'];?></h5></th>
								<th><a href="all_lclaims.php?t=<?php echo base64_encode('State Department');?>&tc=<?php echo base64_encode($rw_claims_state['status']);?>"><h5><?php echo number_format($rw_claims_state['Counted']);?></a></h5></th> 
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

<?php

if(isset($_POST['Submitted_'])){
	$reporttype=mysqli_real_escape_string($dbc,stripslashes($_POST['reporttype']));
	$Datefrom=mysqli_real_escape_string($dbc,stripslashes($_POST['datefrom']));
	$Dateto=mysqli_real_escape_string($dbc,stripslashes($_POST['dateto']));
	$claim_type=mysqli_real_escape_string($dbc,stripslashes($_POST['claim_type']));
		
	//header("Location:reports?DateFrom=$Datefrom&DateTo=$Dateto&reporttype=$reporttype&claim_type=$claim_type");
	header("Location:https://dmvic.minet.co.ke/hwc_report/reports.php?DateFrom=$Datefrom&DateTo=$Dateto&reporttype=$reporttype&claim_type=$claim_type");
	
}

?>
<div class="pops">
	<div id="abc" style="overflow:hidden;">
	<!-- Popup Div Starts Here -->
		<div id="popupContact">
		<!-- Contact Us Form -->
			<form action="Downloads.php" id="form" method="post" name="form">
				<img id="close" src="images/close.png" width='10%' onclick ="div_hide()">
				<h2>Reports Configuration</h2>
				<hr>
				<div class="form-group has-feedback">
				<span class="glyphicon glyphicon-filter form-control-feedback"></span>
					<select name='reporttype' class="form-control" required>
						<option></option>
						<option>All</option>
						<option>Approved</option>
						<option>Approved By AIE</option>
						<option>Approved By AIE 2</option>
						<option>Declined By AIE</option>
						<option>KWS Rejected</option>
						<option>KWS Verified</option>
						<option>Rejected</option>
						<option>Paid</option>
						<option>Reported</option>
						<option>Verified</option>						
					</select>				
				</div>	
				
				<div class="form-group has-feedback">
				<span class="glyphicon glyphicon-filter form-control-feedback"></span>
					<select name='claim_type' class="form-control" required>
						<option></option>
						<option>All</option>
						<option>AB</option>
						<option>PULA</option>
						<option>MINET</option>
						<option>Death</option>
						<option>Injury</option>
						<option>Crop Damage</option>
						<option>Property Damage</option>
						<option>Livestock Predation</option>
					</select>				
				</div>	
				
				<div class="form-group has-feedback">
					<input type="date" class="form-control" name='datefrom' required>
					<span class="glyphicon glyphicon-calendar form-control-feedback"></span>
				</div>
				
				<div class="form-group has-feedback">
					<input type="date" class="form-control" name='dateto' required>
					<span class="glyphicon glyphicon-calendar form-control-feedback"></span>
				</div>
				
				<hr>
				<input type='submit' id="submit">
				<input type="hidden" value='TRUE' name='Submitted_' class="btn btn-primary">
			</form>
		</div>
	<!-- Popup Div Ends Here -->
	</div>
</div>	



<script>
//Function To Display Popup
function div_show() {
document.getElementById('abc').style.display = "block";
document.getElementById('OtherForm').style.display = "none";
}

function div_hide() {
document.getElementById('abc').style.display = "none";
document.getElementById('OtherForm').style.display = "block";

}

//Function To Display Popup
function div_show_1() {
document.getElementById('abc_1').style.display = "block";
document.getElementById('OtherForm').style.display = "none";
}

function div_hide_1() {
document.getElementById('abc_1').style.display = "none";
document.getElementById('OtherForm').style.display = "block";

}
</script>
<style>
.bars{
  height :500px;
  width:100%;
  text-align:center;
}

</style>
<style>
.button {
  background-color: #FA0C1C;
  width: 100%;
  border: none;
  color: white;
  padding: 5px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 12px;
  margin: 2px 2px;
  cursor: pointer;
}
</style>
<!-- Vendor scripts -->
<link href="css/elements.css" rel="stylesheet">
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
                
            ]
        });
		
		

        // Initialize Example 2
        $('#example2').dataTable();

    });


</script>


</body>
</html>