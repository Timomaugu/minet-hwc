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
$access=@$_SESSION['_acc_'];
$count_kws=0;
$claim_type_1='';

if(isset($_POST['Submitted_1'])){
	$claim_type_1=mysqli_real_escape_string($dbc,stripslashes($_POST['claim_type_1']));
	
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
	
	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE idclaims IS NOT NULL $filters";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals=$rw_claims_claims['totals'];

	$select_claim_v="SELECT idclaims FROM claims WHERE status IN ('Reported','','Approved', 'Documentation Process','Verified') $filters";
	$querys_claims_v=@mysqli_query($dbc,$select_claim_v);
	while($rw_claims_ver_rep=@mysqli_fetch_array($querys_claims_v,MYSQLI_ASSOC)){
		
		$Claimant=$rw_claims_ver_rep['idclaims'];

		$select_Claim_ver="SELECT * FROM kws_form_report WHERE claim_id='$Claimant'";
		$querys_Claim_ver=@mysqli_query($dbc,$select_Claim_ver);	
		$count_nums_ver=mysqli_num_rows($querys_Claim_ver);
		
		if($count_nums_ver > 0){
			$count_kws=$count_kws+1;
		}
	}
	
	/*
	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status='Reported' $filters";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_cvo=$rw_claims_claims['totals']-$count_kws;
	*/

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status IN ('Rejected','declined') $filters";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_rej_cvo=$rw_claims_claims['totals'];

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status IN ('Approved', 'Documentation Process','Verified') $filters";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_kws=$rw_claims_claims['totals'];
	
	$total_totals_kws_numbers=$total_totals_kws-$count_kws;
	
	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status='KWS Verified' $filters";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_aie=$rw_claims_claims['totals'];

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status='KWS Rejected' $filters";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_decline=$rw_claims_claims['totals'];

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status='Approved By AIE' $filters";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_ps=$rw_claims_claims['totals'];

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status='Declined By AIE' $filters";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_rej_aie=$rw_claims_claims['totals'];

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status='Declined By PS' $filters";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_rej_ps=$rw_claims_claims['totals'];

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status='Approved By PS' $filters";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_app_ps=$rw_claims_claims['totals'];

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status='Approved By CFO' $filters";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_cfo=$rw_claims_claims['totals'];

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status='Declined By CFO' $filters";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_rej_cfo=$rw_claims_claims['totals'];
	
	/*
	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status='Declined By Analyst' $filters";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_rej_cl_A=$rw_claims_claims['totals'];
	*/
	
	//all rejected by claim analyst
	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE  status IN ('Rejected','declined', 'Declined By Analyst') $filters";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_rej_cl_A=$rw_claims_claims['totals'];
	
	//AB Declined
	if($claim_type_1 =='AB'){		
		$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status IN ('Rejected','declined') AND county IN ('taita taveta', 'laikipia', 'baringo')";
		$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
		$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
		$total_totals_rej_cl_AB=$rw_claims_claims['totals'];	
	}else{
		$total_totals_rej_cl_AB=0;
	}	
	
	//Pula CVO Pending
	$select_cvo_pending="SELECT count(idclaims)as totals FROM claims WHERE status IN ('Deferred','cvo pending','Assigned','Acknowledged','Onsite','Travel') $filters";
	$querys_cvo_pending=@mysqli_query($dbc,$select_cvo_pending);
	$rw_claims_cvo=@mysqli_fetch_array($querys_cvo_pending,MYSQLI_ASSOC);
	$total_cvo_pending=$rw_claims_cvo['totals'];
	
	//Pula CVO Completed
	$select_cvo_dec="SELECT count(idclaims)as totals FROM claims WHERE status IN ('CVO Completed','Checklist Submitted') $filters";
	$querys_cvo=@mysqli_query($dbc,$select_cvo_dec);
	$rw_cvo=@mysqli_fetch_array($querys_cvo,MYSQLI_ASSOC);
	$total_cvo_completed=$rw_cvo['totals'];
	
	//$count_kws=$count_kws+$total_cvo_completed;
	
	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status IN ('Reported','') $filters";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);	
	//$total_totals_cvo=$rw_claims_claims['totals']-$count_kws;
	$total_totals_cvo=$rw_claims_claims['totals'];
	
	$declined_by_claim_analyst=$total_totals_rej_cl_A;	
	$declined_by_cvo=$total_totals_rej_cvo-$total_totals_rej_cl_AB;

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status='Closed' $filters";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_closed=$rw_claims_claims['totals'];
	
}else{

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims ";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals=$rw_claims_claims['totals'];

	$select_claim_v="SELECT idclaims FROM claims WHERE status IN ('Reported','','Approved', 'Documentation Process','Verified')";
	$querys_claims_v=@mysqli_query($dbc,$select_claim_v);
	while($rw_claims_ver_rep=@mysqli_fetch_array($querys_claims_v,MYSQLI_ASSOC)){
		
		$Claimant=$rw_claims_ver_rep['idclaims'];

		$select_Claim_ver="SELECT * FROM kws_form_report WHERE claim_id='$Claimant'";
		$querys_Claim_ver=@mysqli_query($dbc,$select_Claim_ver);	
		$count_nums_ver=mysqli_num_rows($querys_Claim_ver);
		
		if($count_nums_ver > 0){
			$count_kws=$count_kws+1;
		}
	}

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status IN ('Rejected','declined')";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_rej_cvo=$rw_claims_claims['totals'];

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status IN ('Approved', 'Documentation Process','Verified')";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_kws=$rw_claims_claims['totals'];
	
	$total_totals_kws_numbers=$total_totals_kws-$count_kws;

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status='KWS Verified'";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_aie=$rw_claims_claims['totals'];

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status='KWS Rejected'";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_decline=$rw_claims_claims['totals'];

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status='Approved By AIE'";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_ps=$rw_claims_claims['totals'];

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status='Declined By AIE'";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_rej_aie=$rw_claims_claims['totals'];

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status='Declined By PS'";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_rej_ps=$rw_claims_claims['totals'];

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status='Approved By PS'";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_app_ps=$rw_claims_claims['totals'];

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status='Approved By CFO'";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_cfo=$rw_claims_claims['totals'];

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status='Declined By CFO'";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_rej_cfo=$rw_claims_claims['totals'];
	
	//all rejected by claim analyst
	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status IN ('Declined By Analyst','Rejected','declined')";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_rej_cl_A=$rw_claims_claims['totals'];
	
	//AB Declined
	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status IN ('Rejected','declined') AND county IN ('taita taveta', 'laikipia', 'baringo')";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_rej_cl_AB=$rw_claims_claims['totals'];
	
	//Pula CVO Pending
	$select_cvo_pending="SELECT count(idclaims)as totals FROM claims WHERE status IN ('Deferred','cvo pending','Assigned','Acknowledged','Onsite','Travel')";
	$querys_cvo_pending=@mysqli_query($dbc,$select_cvo_pending);
	$rw_claims_cvo=@mysqli_fetch_array($querys_cvo_pending,MYSQLI_ASSOC);
	$total_cvo_pending=$rw_claims_cvo['totals'];
	
	//Pula CVO Completed
	$select_cvo_dec="SELECT count(idclaims)as totals FROM claims WHERE status IN ('CVO Completed','Checklist Submitted')";
	$querys_cvo=@mysqli_query($dbc,$select_cvo_dec);
	$rw_cvo=@mysqli_fetch_array($querys_cvo,MYSQLI_ASSOC);
	$total_cvo_completed=$rw_cvo['totals'];
	
	//$count_kws=$count_kws+$total_cvo_completed;
	//$total_cvo_completed;
	
	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status IN ('Reported','')";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);	
	//$total_totals_cvo=$rw_claims_claims['totals']-$count_kws;
	$total_totals_cvo=$rw_claims_claims['totals'];
	
	$declined_by_claim_analyst=$total_totals_rej_cl_A;	
	$declined_by_cvo=$total_totals_rej_cvo-$total_totals_rej_cl_AB;

	$select_claim_ver="SELECT count(idclaims)as totals FROM claims WHERE status='Closed'";
	$querys_claims_ver=@mysqli_query($dbc,$select_claim_ver);
	$rw_claims_claims=@mysqli_fetch_array($querys_claims_ver,MYSQLI_ASSOC);
	$total_totals_closed=$rw_claims_claims['totals'];
}

?>
    <div class="row">      
		
		<div class="col-lg-12">
			<button id="popup" class="button" onclick="div_show()">Download Reports</button>
		</div>
		
		<div class="col-lg-12">
            <div class="hpanel">
                <div class="panel-heading">
					<h4>Claims Analysis <?php echo $claim_type_1;?>				
					
					<form action="Downloads.php" id="form" method="post" name="form">								
						<div class="form-group has-feedback">
						<span class="glyphicon glyphicon-filter form-control-feedback"></span>
							<select name='claim_type_1' onchange="this.form.submit()" class="form-control" required>
								<option>Select an option to filter</option>
								<option>All</option>
								<option>AB</option>
								<option>PULA</option>
								<option>MINET</option>
							</select>				
						</div>
						
						<input type="hidden" value='TRUE' name='Submitted_1' class="btn btn-primary">
					</form></h4>
                </div>
				
                <div class="panel-body">
					<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                        <thead>
                        <tr>
                            <th>All HWC Incidents</th>
							<th colspan="2">CVO</th>
                            <th colspan="2">KWS</th>                            
                            <th colspan="2">Claim Analyst</th>
                            <th colspan="2">Claims Checking</th>
                            <th colspan="2">Claim Approval</th>
                            <!--<th colspan="2">Maker(s) - Finance</th>-->
							<th colspan="2">Checker(s) - Finance</th>
                            <th colspan="2">Approver - Finance</th>
                            <th>Closed</th>
                        </tr>
						
                        </thead>
							<tr>
								<th rowspan='4' style="vertical-align : middle;text-align:center;" ><a href="all_vclaims.php?t=<?php echo base64_encode($claim_type_1);?>"><h2><?php echo number_format($total_totals); ?></h2></a></th>
								<th>Pending - Qued (CVO WIP)</th>
								<th class="button_Complete"><?php echo number_format($total_cvo_pending); ?></th>
								<th>Pending - Qued (KWS WIP)</th>
								<th class="button_Complete"><a href="all_vclaims.php?i=<?php echo base64_encode("'Approved', 'Documentation Process','Verified'");?>&l=<?php echo base64_encode("KWS_Approved");?>&t=<?php echo base64_encode($claim_type_1);?>"><?php echo number_format($total_totals_kws_numbers); ?></a></th>							
								<th>Pending - Qued (Analyst WIP)</th>
								<th class="button_Complete"><?php echo number_format($count_kws+$total_cvo_completed);?></th>
								<th>Pending - Qued (AIE WIP)</th>
								<th class="button_Complete"><a href="all_vclaims.php?i=<?php echo base64_encode("'KWS Verified'");?>&t=<?php echo base64_encode($claim_type_1);?>"><?php echo number_format($total_totals_aie); ?></a></th>
								<th>Pending - Qued (PS WIP)</th>
								<th class="button_Complete"><a href="all_vclaims.php?i=<?php echo base64_encode("'Approved By AIE'");?>&t=<?php echo base64_encode($claim_type_1);?>"><?php echo number_format($total_totals_ps); ?></a></th>
								<th>Pending - Qued</th>
								<th class="button_Complete"><?php echo number_format($total_totals_app_ps); ?></th>
								<!--
								<th>Pending - Qued (PA WIP)</th>
								<th class="button_Complete">0</th>-->
								<th>Pending - Qued</th>
								<th class="button_Complete"><?php echo number_format($total_totals_cfo); ?></th>								
								<th rowspan='4' style="vertical-align : middle;text-align:center;" class="button_Complete"><a href="all_vclaims.php?i=<?php echo base64_encode("'Closed'");?>&t=<?php echo base64_encode($claim_type_1);?>"><h2><?php echo number_format($total_totals_closed); ?></h2></a></th>
							</tr>
							
							<tr>
								<th>Approved</th>
								<th><?php echo number_format($total_cvo_completed);?></th>
								<th>Approved (Valid Incident)</th>
								<th><a href="all_vclaims.php?i=<?php echo base64_encode("'KWS Verified'");?>&t=<?php echo base64_encode($claim_type_1);?>"><?php echo number_format($total_totals_aie); ?></a></th>								
								<th>Submitted for Approval </th>
								<th><a href="all_vclaims.php?i=<?php echo base64_encode("'Approved', 'Documentation Process','Verified'");?>&t=<?php echo base64_encode($claim_type_1);?>"><?php echo number_format($total_totals_kws); ?></a></th>
								<th>Approved (by AIE)</th>
								<th><a href="all_vclaims.php?i=<?php echo base64_encode("'Approved By AIE'");?>&t=<?php echo base64_encode($claim_type_1);?>"><?php echo number_format($total_totals_ps); ?></a></th>
								<th>Approved (by PS)</th>
								<th><a href="all_vclaims.php?i=<?php echo base64_encode("'Approved By PS'");?>&t=<?php echo base64_encode($claim_type_1);?>"><?php echo number_format($total_totals_app_ps); ?></a></th>
								<!--<th>Approved (by PA)</th>
								<th >0</th>-->
								<th>Approved (by CFO)</th>
								<th><a href="all_vclaims.php?i=<?php echo base64_encode("'Approved By CFO'");?>&t=<?php echo base64_encode($claim_type_1);?>"><?php echo number_format($total_totals_cfo); ?></a></th>
								<th>Approved</th>
								<th>0</th>							
							</tr>
							
							<tr>
								<th>Declined</th>
								<th>0</th>
								<th>Declined (Incident Not Valid)</th>
								<th class="button_Complete"><a href="all_vclaims.php?i=<?php echo base64_encode("'KWS Rejected'");?>&t=<?php echo base64_encode($claim_type_1);?>"><?php echo number_format($total_totals_decline); ?></a></th>								
								<th>Declined (by Analyst) </th>
								<th class="button_Complete"><?php echo number_format($declined_by_claim_analyst);?></th>
								<th>Declined (by AIE)</th>
								<th class="button_Complete"><a href="all_vclaims.php?i=<?php echo base64_encode("'Declined By AIE'");?>&t=<?php echo base64_encode($claim_type_1);?>"><?php echo number_format($total_totals_rej_aie); ?></a></th>
								<th>Declined (by PS)</th>
								<th class="button_Complete"><a href="all_vclaims.php?i=<?php echo base64_encode("'Declined By PS'");?>&t=<?php echo base64_encode($claim_type_1);?>"><?php echo number_format($total_totals_rej_ps); ?></a></th>
								<!--<th>Declined (by PA)</th>
								<th class="button_Complete">0</th>-->
								<th>Declined</th>
								<th class="button_Complete"><a href="all_vclaims.php?i=<?php echo base64_encode("'Declined By CFO'");?>&t=<?php echo base64_encode($claim_type_1);?>"><?php echo number_format($total_totals_rej_cfo); ?></a></th>
								<th>Declined</th>
								<th class="button_Complete">0</th>								
							</tr>
							
							<tr>
								<th></th>
								<th></th>
								<th>Missing Claim Analyst</th>
								<th class="button_Complete"><a href="all_mclaims.php?i=<?php echo base64_encode("'Analyst Missing'");?>&t=<?php echo base64_encode($claim_type_1);?>"><?php echo $total_totals_kws-$total_totals_kws_numbers;?></a></th>
								<th>Unactioned New Incidents</th>
								<th class="button_Complete"><a href="all_vclaims.php?i=<?php echo base64_encode("'Reported',''");?>&t=<?php echo base64_encode($claim_type_1);?>"><?php echo number_format($total_totals_cvo); ?></a></th>								
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>								
							</tr>
							
						</thead>                          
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
		
	header("Location:reports?DateFrom=$Datefrom&DateTo=$Dateto&reporttype=$reporttype&claim_type=$claim_type");
	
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