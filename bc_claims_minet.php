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
    <title>::: HWC Claim Listing :::</title>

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

$requested_by=@strip_tags(trim(base64_decode($_REQUEST['t'])));
$claim_type=@strip_tags(trim(base64_decode($_REQUEST['tc'])));

$member_disp=@base64_decode($_SESSION['member_di']);
$member_qry=@base64_decode($_SESSION['member_qy']);
$member_co=@base64_decode($_SESSION['member_co']);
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
                  <?php echo $member_disp; ?> Claims, under - <?php echo str_replace("_"," ",strtoupper($claim_type));?>
                </h2>
                <small>Cases reported</small>
            </div>
        </div>
    </div>


<div class="content animate-panel">
<?php


if(empty($claim_type)){
	header("LOCATION:Downloads.php");
}else{
	if($claim_type=='cvo'){
		$select_claim_check="SELECT * FROM claims WHERE status IN('cvo pending','reported','Acknowledged', 'Assigned', 'Onsite', 'Travel') $member_qry";
	}elseif($claim_type=='CVO Deferred'){
		$select_claim_check="SELECT * FROM claims WHERE status IN('Defered') $member_qry";
	}elseif($claim_type=='CONSORTIUM'){
		$select_claim_check="SELECT * FROM claims WHERE status IN('Approved','Documentation Process') $member_qry";
	}elseif($claim_type=='KWS'){
		$select_claim_check="SELECT * FROM claims WHERE status IN('KWS Rejected') $member_qry";
	}elseif($claim_type=='AIE APPROVER'){
		$select_claim_check="SELECT * FROM claims WHERE paid > 1 AND status IN('Approved','KWS Verified','Fully Documented') AND idclaims IN (SELECT claim_id FROM kws_form_report) AND idclaims IN (SELECT Claim_id FROM file_upload) $member_qry";
	}elseif($claim_type=='PS'){
		$select_claim_check="SELECT * FROM claims WHERE status IN('Approved By AIE', 'Deferred By AIE','Declined By PS') $member_qry";
	}elseif($claim_type=='CFO'){
		$select_claim_check="SELECT * FROM claims WHERE status IN('Approved By PS','Deferred By PS') $member_qry";
	}elseif($claim_type=='HOA'){
		$select_claim_check="SELECT * FROM claims WHERE status IN('Approved By CFO','Approved By Finance', 'Deferred By Finance') $member_qry";
	}elseif($claim_type=='CVO Pending'){
		$select_claim_check="SELECT * FROM claims WHERE status IN('cvo pending','reported','Acknowledged', 'Assigned', 'Onsite', 'Travel','CVO Defered') $member_qry";
	}elseif($claim_type=='CONSORTIUM Pending'){
		$select_claim_check="SELECT * FROM claims WHERE status IN('KWS Verified','Analyst Pending') $member_qry";
	}elseif($claim_type=='CONSORTIUM Rejected'){
		$select_claim_check="SELECT * FROM claims WHERE status IN('Rejected','Declined') $member_qry";
	}elseif($claim_type=='CONSORTIUM Deferred'){
		$select_claim_check="SELECT * FROM claims WHERE status IN('Deferred','Declined By AIE','Declined By CWCC','Declined By Finance','Declined By PS','Declined By CFO','Deferred By AIE','Deferred By CFO','Deferred By PS','Deferred By Finance','KWS Deferred','Documentation Process') $member_qry";
	}elseif($claim_type=='KWS Pending'){
		$select_claim_check="SELECT * FROM claims WHERE status IN('CVO Completed','Approved','Checklist Submitted') $member_qry";
	}elseif($claim_type=='KWS Verified'){
		$select_claim_check="SELECT * FROM claims WHERE status IN('KWS Verified') $member_qry";
	}elseif($claim_type=='KWS Deferred'){
		$select_claim_check="SELECT * FROM claims WHERE status IN('KWS Deferred') $member_qry";
	}elseif($claim_type=='KWS Rejected'){
		$select_claim_check="SELECT * FROM claims WHERE status IN('KWS Rejected') $member_qry";
	}elseif($claim_type=='Closed'){
		$select_claim_check="SELECT * FROM claims WHERE status IN('Closed') $member_qry";
	}elseif($claim_type=='All Claims'){
		$select_claim_check="SELECT * FROM claims $member_co";

	}elseif($claim_type=='Total Deferred'){
		$select_claim_check="SELECT * FROM claims $member_co";
	}elseif($claim_type=='Total Rejected'){
		$select_claim_check="SELECT * FROM claims $member_co";
	}elseif($claim_type=='Total Pending'){
		$select_claim_check="SELECT * FROM claims WHERE status IN('KWS Verified','Analyst Pending','cvo pending','reported','Acknowledged', 'Assigned', 'Onsite', 'Travel','CVO Defered') $member_co";

	}
}

$querysIncidents=@mysqli_query($dbc,$select_claim_check);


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
                <div class="panel-body" style="overflow-x:auto;">
					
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
								
								//echo $Claimant;
								
								if($claim_type=='CONSORTIUM' OR $claim_type=='AIE APPROVER'){
									$select_Claim_ver="SELECT claim_id FROM kws_form_report WHERE claim_id='$Claimant' ";
									$querys_Claim_ver=@mysqli_query($dbc,$select_Claim_ver);	
									$count_nums_ver=mysqli_num_rows($querys_Claim_ver);									
								}else{
									$count_nums_ver=0;
								}
																
								if($claim_type=='CONSORTIUM'){
									
								}elseif($claim_type=='AIE APPROVER'){
									echo "AIE TEST";
									
									?>
									<tr>						
										<th>TAS<?php echo mysqli_real_escape_string($dbc,$rw['idclaims']);?></th>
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
								}elseif($claim_type=='KWS' OR $claim_type=='cvo' OR $claim_type=='PS' OR $claim_type=='CFO' OR $claim_type=='HOA' 
								OR $claim_type=='Closed' OR $claim_type=='All Claims' OR $claim_type=='CVO Pending' OR $claim_type=='CONSORTIUM Pending' 
								OR $claim_type=='Total Pending'
								OR $claim_type=='KWS Verified' OR $claim_type=='CONSORTIUM Rejected' OR $claim_type=='KWS Rejected'
								OR $claim_type=='CVO Deferred' OR $claim_type=='CONSORTIUM Deferred' OR $claim_type=='KWS Deferred'){
									
									//OR $claim_type=='Total Pending'
								?>
									<tr>						
										<th>TAS<?php echo mysqli_real_escape_string($dbc,$rw['idclaims']);?></th>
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
							
							if($claim_type=='CONSORTIUM Pending'){
								
								$select_additional="SELECT * FROM claims WHERE status IN('Checklist Submitted') $member_qry";
								$querys_additional=@mysqli_query($dbc,$select_additional);								
								
								while($rw_ad=@mysqli_fetch_array($querys_additional,MYSQLI_ASSOC)){
									$Claimant=$rw_ad['idclaims'];
									
									$select_Claim_ver="SELECT claim_id FROM kws_form_report WHERE claim_id='$Claimant' ";
									$querys_Claim_ver=@mysqli_query($dbc,$select_Claim_ver);	
									$count_nums_ver=mysqli_num_rows($querys_Claim_ver);	

									if($count_nums_ver < 1){

									}else{
										?>
										<tr>						
											<th>TAS<?php echo mysqli_real_escape_string($dbc,$rw_ad['idclaims']);?></th>
											<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['category']);?></th>
											<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['Claimant']);?></th>  
											<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['cellphone']);?></th>  
											<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['datereported']);?></th> 
											<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['county']);?></th>
											<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['subcounty']);?></th>
											<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['exactlocation']);?></th>						
										   <th><?php echo mysqli_real_escape_string($dbc,$rw_ad['status']);?></th>
										   <th><a href="vClaim_Details?case=<?php echo base64_encode($rw_ad['idclaims']);?>">Details</a></th>
										</tr>
										<?php
									}										
								}
							}
							
							//,'Checklist Submitted'
							
							if($claim_type=='CONSORTIUM'){
								
								$select_additional="SELECT * FROM claims WHERE status IN('Declined By AIE','Declined By CWCC','Declined By Finance','Declined By PS','Declined By CFO','Deferred By AIE','Deferred By CFO','Deferred By PS','Deferred By Finance','KWS Verified','Declined By AIE','Rejected','Declined','Deferred','Analyst Pending','Documentation Process') $member_qry";
								$querys_additional=@mysqli_query($dbc,$select_additional);								
								
								while($rw_ad=@mysqli_fetch_array($querys_additional,MYSQLI_ASSOC)){
									?>
									<tr>						
										<th>TAS<?php echo mysqli_real_escape_string($dbc,$rw_ad['idclaims']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['category']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['Claimant']);?></th>  
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['cellphone']);?></th>  
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['datereported']);?></th> 
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['county']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['subcounty']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['exactlocation']);?></th>						
									   <th><?php echo mysqli_real_escape_string($dbc,$rw_ad['status']);?></th>
									   <th><a href="vClaim_Details?case=<?php echo base64_encode($rw_ad['idclaims']);?>">Details</a></th>
									</tr>
									<?php
								}

								
								$analyst_claim_1="SELECT * FROM claims, kws_form_report WHERE claim_id=idclaims AND status IN('Checklist Submitted') $member_qry";
								$querys_claims_1=@mysqli_query($dbc,$analyst_claim_1);	
								
								while($rw_ad_kws=@mysqli_fetch_array($querys_claims_1,MYSQLI_ASSOC)){
									?>
									<tr>						
										<th>TAS<?php echo mysqli_real_escape_string($dbc,$rw_ad_kws['idclaims']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad_kws['category']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad_kws['Claimant']);?></th>  
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad_kws['cellphone']);?></th>  
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad_kws['datereported']);?></th> 
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad_kws['county']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad_kws['subcounty']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad_kws['exactlocation']);?></th>						
									   <th><?php echo mysqli_real_escape_string($dbc,$rw_ad_kws['status']);?></th>
									   <th><a href="vClaim_Details?case=<?php echo base64_encode($rw_ad['idclaims']);?>">Details</a></th>
									</tr>
									<?php
								}	
							}elseif($claim_type=='KWS'){
								//KWS Approved (Analyst Approved & KWS Form)
								
								$analyst_claim_check="SELECT idclaims, category, Claimant, cellphone, status, exactlocation, subcounty, county, datereported FROM claims WHERE status IN('Reverted To KWS','CVO Completed','Approved','Checklist Submitted','Documentation Process') $member_qry";

								$querys_claims=@mysqli_query($dbc,$analyst_claim_check);								
								while($rw_ad=@mysqli_fetch_array($querys_claims,MYSQLI_ASSOC)){
									$kws_analyst=$rw_ad['idclaims'];
									$status=strtolower($rw_ad['status']);
															
									$count_kws_analyst="SELECT claim_id FROM kws_form_report WHERE claim_id = '$kws_analyst'";									
									$analyst_count_kws=@mysqli_query($dbc,$count_kws_analyst);									
									$kws_approved_analyst_approved=mysqli_num_rows($analyst_count_kws);
																	
									if($kws_approved_analyst_approved > 0){
										
									}else{
									?>
									<tr>						
										<th>TAS<?php echo mysqli_real_escape_string($dbc,$rw_ad['idclaims']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['category']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['Claimant']);?></th>  
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['cellphone']);?></th>  
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['datereported']);?></th> 
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['county']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['subcounty']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['exactlocation']);?></th>						
									   <th><?php echo mysqli_real_escape_string($dbc,$rw_ad['status']);?></th>
									   <th><a href="vClaim_Details?case=<?php echo base64_encode($rw_ad['idclaims']);?>">Details</a></th>
									</tr>
									<?php
									}
								}
							}elseif($claim_type=='KWS Pending'){
								//KWS Approved (Analyst Approved & KWS Form)
								

								$analyst_claim_check="SELECT idclaims, category, Claimant, claims.cellphone, datereported, claims.county, claims.subcounty, exactlocation, status FROM claims WHERE status IN('CVO Completed','Approved','Checklist Submitted','Reverted To KWS') AND claims.idclaims 
								NOT IN (SELECT idclaims FROM claims, kws_form_report WHERE claim_id=idclaims AND status IN('CVO Completed','Approved','Fully Documented','Checklist Submitted')) $member_qry";
								
								$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
								while($rw_ad=@mysqli_fetch_array($querys_claims,MYSQLI_ASSOC)){
									$kws_analyst=$rw_ad['idclaims'];
										
										
									?>
									<tr>						
										<th>TAS<?php echo mysqli_real_escape_string($dbc,$rw_ad['idclaims']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['category']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['Claimant']);?></th>  
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['cellphone']);?></th>  
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['datereported']);?></th> 
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['county']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['subcounty']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['exactlocation']);?></th>						
									   <th><?php echo mysqli_real_escape_string($dbc,$rw_ad['status']);?></th>
									   <th><a href="vClaim_Details?case=<?php echo base64_encode($rw_ad['idclaims']);?>">Details</a></th>
									</tr>
									<?php
								}
							}elseif($claim_type=='Total Deferred'){
								$analyst_claim_check="SELECT * FROM claims WHERE status IN('CVO Defered','Deferred','Declined By AIE','Declined By CWCC','Declined By Finance','Declined By PS','Declined By CFO','Deferred By AIE','Deferred By CFO','Deferred By PS','Deferred By Finance','KWS Deferred','Documentation Process') $member_qry";

			
								$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
								while($rw_ad=@mysqli_fetch_array($querys_claims,MYSQLI_ASSOC)){
									$kws_analyst=$rw_ad['idclaims'];

									
									?>
									<tr>						
										<th>TAS<?php echo mysqli_real_escape_string($dbc,$rw_ad['idclaims']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['category']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['Claimant']);?></th>  
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['cellphone']);?></th>  
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['datereported']);?></th> 
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['county']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['subcounty']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['exactlocation']);?></th>						
									   <th><?php echo mysqli_real_escape_string($dbc,$rw_ad['status']);?></th>
									   <th><a href="vClaim_Details?case=<?php echo base64_encode($rw_ad['idclaims']);?>">Details</a></th>
									</tr>
									<?php									
								}
							}elseif($claim_type=='Total Rejected'){
								$analyst_claim_check="SELECT * FROM claims WHERE status IN('KWS Rejected','Rejected','Declined') $member_qry";
			
								$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
								while($rw_ad=@mysqli_fetch_array($querys_claims,MYSQLI_ASSOC)){
									$kws_analyst=$rw_ad['idclaims'];
									
									?>
									<tr>						
										<th>TAS<?php echo mysqli_real_escape_string($dbc,$rw_ad['idclaims']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['category']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['Claimant']);?></th>  
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['cellphone']);?></th>  
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['datereported']);?></th> 
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['county']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['subcounty']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['exactlocation']);?></th>						
									   <th><?php echo mysqli_real_escape_string($dbc,$rw_ad['status']);?></th>
									   <th><a href="vClaim_Details?case=<?php echo base64_encode($rw_ad['idclaims']);?>">Details</a></th>
									</tr>
									<?php									
								}
							}elseif($claim_type=='Total Pending'){
								
								$select_additional="SELECT * FROM claims WHERE status IN('Checklist Submitted') $member_qry";
								$querys_additional=@mysqli_query($dbc,$select_additional);								
								
								while($rw_ad=@mysqli_fetch_array($querys_additional,MYSQLI_ASSOC)){
									$Claimant=$rw_ad['idclaims'];
									
									$select_Claim_ver="SELECT claim_id FROM kws_form_report WHERE claim_id='$Claimant' ";
									$querys_Claim_ver=@mysqli_query($dbc,$select_Claim_ver);	
									$count_nums_ver=mysqli_num_rows($querys_Claim_ver);	

									if($count_nums_ver < 1){

									}else{
										?>
										<tr>						
											<th>TAS<?php echo mysqli_real_escape_string($dbc,$rw_ad['idclaims']);?></th>
											<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['category']);?></th>
											<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['Claimant']);?></th>  
											<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['cellphone']);?></th>  
											<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['datereported']);?></th> 
											<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['county']);?></th>
											<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['subcounty']);?></th>
											<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['exactlocation']);?></th>						
										   <th><?php echo mysqli_real_escape_string($dbc,$rw_ad['status']);?></th>
										   <th><a href="vClaim_Details?case=<?php echo base64_encode($rw_ad['idclaims']);?>">Details</a></th>
										</tr>
										<?php
									}										
								}
								
								//AIE Approved Data									
								$analyst_claim_check="SELECT * FROM claims, kws_form_report WHERE claim_id=idclaims AND status IN('CVO Completed','Approved','Fully Documented') $member_qry";
								$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
								while($rw_ad=@mysqli_fetch_array($querys_claims,MYSQLI_ASSOC)){
									$kws_analyst=$rw_ad['idclaims'];									
									?>
									<tr>						
										<th>TAS<?php echo mysqli_real_escape_string($dbc,$rw_ad['idclaims']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['category']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['Claimant']);?></th>  
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['cellphone']);?></th>  
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['datereported']);?></th> 
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['county']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['subcounty']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['exactlocation']);?></th>						
									   <th><?php echo mysqli_real_escape_string($dbc,$rw_ad['status']);?></th>
									   <th><a href="vClaim_Details?case=<?php echo base64_encode($rw_ad['idclaims']);?>">Details</a></th>
									</tr>
									<?php									
								}
								
								
								$analyst_claim_check="SELECT * FROM claims WHERE status IN('Approved By AIE', 'Deferred By AIE','Approved By PS','Approved By CFO','Approved By Finance', 'Deferred By Finance') $member_qry";			
								$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
								while($rw_ad=@mysqli_fetch_array($querys_claims,MYSQLI_ASSOC)){
									$kws_analyst=$rw_ad['idclaims'];
									
									?>
									<tr>						
										<th>TAS<?php echo mysqli_real_escape_string($dbc,$rw_ad['idclaims']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['category']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['Claimant']);?></th>  
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['cellphone']);?></th>  
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['datereported']);?></th> 
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['county']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['subcounty']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['exactlocation']);?></th>						
									   <th><?php echo mysqli_real_escape_string($dbc,$rw_ad['status']);?></th>
									   <th><a href="vClaim_Details?case=<?php echo base64_encode($rw_ad['idclaims']);?>">Details</a></th>
									</tr>
									<?php									
								}
								
								//KWS Approved (Analyst Approved & KWS Form)									
								$analyst_claim_check="SELECT idclaims, category, Claimant, claims.cellphone, datereported, claims.county, claims.subcounty, exactlocation, status FROM claims WHERE status IN('CVO Completed','Approved','Checklist Submitted','Reverted To KWS') AND claims.idclaims 
								NOT IN (SELECT idclaims FROM claims, kws_form_report WHERE claim_id=idclaims AND status IN('CVO Completed','Approved','Fully Documented','Checklist Submitted')) $member_qry";
								$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
								while($rw_ad=@mysqli_fetch_array($querys_claims,MYSQLI_ASSOC)){
									$kws_analyst=$rw_ad['idclaims'];

									?>
									<tr>						
										<th>TAS<?php echo mysqli_real_escape_string($dbc,$rw_ad['idclaims']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['category']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['Claimant']);?></th>  
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['cellphone']);?></th>  
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['datereported']);?></th> 
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['county']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['subcounty']);?></th>
										<th><?php echo mysqli_real_escape_string($dbc,$rw_ad['exactlocation']);?></th>						
									   <th><?php echo mysqli_real_escape_string($dbc,$rw_ad['status']);?></th>
									   <th><a href="vClaim_Details?case=<?php echo base64_encode($rw_ad['idclaims']);?>">Details</a></th>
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