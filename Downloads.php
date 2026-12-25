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
    <title>::: Claims Summary :::</title>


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

		<div class="col-lg-6">
			<button id="popup" class="button" onclick="div_show()">Download Reports</button>
		</div>
		<div class="col-lg-6">
			<div class="text-center m-b-md" id="wizardControl">				
				<a class="btn btn-success" href="mpayment_file_ps">Generate M-Pesa File</a>
				<a class="btn btn-primary" href="payment_file_cs">Generate EFT File</a>
				
				<a class="btn btn-danger" href="mpayment_file">M-Pesa Upload File</a>
				<a class="btn btn-warning" href="payment_file">EFT Upload File</a>
			</div>
		</div>
		<div class="col-lg-12">
            <div class="hpanel">
				<div class="panel-body">
					<?php
					unset($_SESSION['member_di']);
					unset($_SESSION['member_qy']);
					unset($_SESSION['member_co']);
					
					if(isset($_POST['consortium_members'])){
						$consortium_member=mysqli_real_escape_string($dbc,stripslashes($_POST['consortium_member']));
						
						if($consortium_member=='SELECT CONSORTIUM MEMBER' OR $consortium_member=='All'){
							$member_disp="";
							$member_qry="";
							$member_count="";
						}else{
							if($consortium_member=='AB-Entheos'){
								$member_disp="AB-ENTHEOS";
								$member_qry="AND county IN ('taita taveta', 'laikipia', 'baringo') AND category NOT IN('Death', 'Injury')";
								$member_count="WHERE county IN ('taita taveta', 'laikipia', 'baringo') AND category NOT IN('Death', 'Injury')";
							}elseif($consortium_member=='MINET'){
								$member_disp="MINET";
								$member_qry="AND category IN('Death', 'Injury')";
								$member_count="WHERE category IN('Death', 'Injury')";
							}elseif($consortium_member=='PULA'){
								$member_disp="PULA";
								$member_qry="AND county IN ('narok', 'kajiado', 'meru') AND category NOT IN('Death', 'Injury')";
								$member_count="WHERE county IN ('narok', 'kajiado', 'meru') AND category NOT IN('Death', 'Injury')";
							}else{
								$member_disp="";
								$member_qry="";
								$member_count="";
							}
							
							$_SESSION['member_di']=base64_encode($member_disp);
							$_SESSION['member_qy']=base64_encode($member_qry);
							$_SESSION['member_co']=base64_encode($member_count);
						}	
					}else{
						$member_disp="";
						$member_qry="";
						$member_count="";
						
						$_SESSION['member_di']=base64_encode($member_disp);
						$_SESSION['member_qy']=base64_encode($member_qry);
						$_SESSION['member_co']=base64_encode($member_count);
					}
					?>
					<table id="example1" class="table table-striped table-bordered table-hover" width="100%">						
                        <thead>	
						<tr>
							<th colspan='11' style="vertical-align : middle;text-align:center; font-weight: bold;"><b><h3><?php if(!empty($member_disp)){echo $member_disp;}else{echo "ALL";} ?> HWC CLAIMS SUMMARY REPORT</h3></b></th>
                        </tr>
						
						<tr>
                            <th colspan=2>
								<form action="Downloads.php" id="form" method="post" name="form">
									<select name='consortium_member' class="form-control" onchange="this.form.submit()">
										<option>SELECT CONSORTIUM MEMBER</option>
										<option>All</option>
										<option>AB-Entheos</option>
										<option>MINET</option>
										<option>PULA</option>										
									</select>											
									<input type="hidden" value='TRUE' name='consortium_members' class="btn btn-primary">
								</form>
							</th>
                            <th colspan=2 style="background-color:#00B0F0;color:black; text-align:center;">CONSORTIUM</th>
							<th style="background-color:#D86DCD;color:black;text-align:center;">KWS</th>
                            <th colspan=4 style="background-color:#47D359;color:black;text-align:center;">STATE DEPARTMENT OF WILDLIFE</th>                            
                            <th colspan=2 style="background-color:#F7C7AC;color:black;text-align:center;">CLAIMS HUB</th>
                        </tr>
						
                        <tr>
                            <th>#</th>
                            <th style="background-color:#00B0F0;color:black;text-align:center;">ALL CLAIMS</th>
							<th style="background-color:#00B0F0;color:black;text-align:center;">CVO</th>
                            <th style="background-color:#00B0F0;color:black;text-align:center;">CONSORTIUM</th>                            
                            <th style="background-color:#D86DCD;color:black;text-align:center;">KWS</th>
                            <th style="background-color:#47D359;color:black;text-align:center;">AIE APPROVER</th>
                            <th style="background-color:#47D359;color:black;text-align:center;">PS</th>
                            <th style="background-color:#47D359;color:black;text-align:center;">CFO</th>
							<th style="background-color:#47D359;color:black;text-align:center;">HOA</th>
                            <th style="background-color:#F7C7AC;color:black;text-align:center;">PAID (COUNT)</th>
                            <th style="background-color:#F7C7AC;color:black;text-align:center;">GRAND TOTAL</th>
                        </tr>
						
                        </thead>
							<?php
							$total_kws_rejected=0;
							
							//STATE DEPARTMENT
							//AIE Approved
							$select_state="SELECT status, count(idclaims)as Counted FROM claims WHERE status IN ('Approved By AIE', 'Deferred By AIE') AND paid > 0 $member_qry GROUP BY status";
							$querys_state=@mysqli_query($dbc,$select_state);
							$rw_aie=@mysqli_fetch_array($querys_state,MYSQLI_ASSOC);
							$aie_aaprover=@$rw_aie['Counted'];
							
							//Declined
							$select_state="SELECT status, count(idclaims)as Counted FROM claims WHERE status IN ('Declined By AIE') $member_qry GROUP BY status";
							$querys_state=@mysqli_query($dbc,$select_state);
							$rw_aie=@mysqli_fetch_array($querys_state,MYSQLI_ASSOC);
							$aie_declined=@$rw_aie['Counted'];
																	
							//CFO
							$select_state="SELECT status, count(idclaims)as Counted FROM claims WHERE status IN ('Approved By PS') $member_qry";
							$querys_state=@mysqli_query($dbc,$select_state);
							$rw_aie=@mysqli_fetch_array($querys_state,MYSQLI_ASSOC);
							$cfo_aaprover=@$rw_aie['Counted'];
							
							//Declined
							$select_state="SELECT status, count(idclaims)as Counted FROM claims WHERE status IN ('Declined By PS') $member_qry GROUP BY status";
							$querys_state=@mysqli_query($dbc,$select_state);
							$rw_aie=@mysqli_fetch_array($querys_state,MYSQLI_ASSOC);
							$cfo_declined=@$rw_aie['Counted'];
							
							//HOA
							$select_state="SELECT count(idclaims)as Counted FROM claims WHERE status IN ('Approved By CFO','Approved By Finance', 'Deferred By Finance') $member_qry";
							$querys_state=@mysqli_query($dbc,$select_state);
							$rw_aie=@mysqli_fetch_array($querys_state,MYSQLI_ASSOC);
							$hoa_aaprover=@$rw_aie['Counted'];
							
							//CVO COUNT							
							//Total
							$select_claim_cvo="SELECT idclaims FROM claims WHERE status IN('cvo pending','reported','Acknowledged', 'Assigned', 'Onsite', 'Travel') $member_qry";
							$querys_cvo=@mysqli_query($dbc,$select_claim_cvo);
							$rw_cvos=@mysqli_num_rows($querys_cvo);
							
							//Deferred
							$select_defered_cvo="SELECT idclaims FROM claims WHERE status IN('CVO Defered') $member_qry";
							$querys_cvo_defered=@mysqli_query($dbc,$select_defered_cvo);
							$rw_cvo_defered=@mysqli_num_rows($querys_cvo_defered);
							
							//Consortium Completed
							$kws_analyst_1="0";
							$analyst_claim_1="SELECT status, idclaims FROM claims WHERE status IN('Checklist Submitted', 'Documentation Process') $member_qry";
							$querys_claims_1=@mysqli_query($dbc,$analyst_claim_1);	
							while($rw_claims_1=@mysqli_fetch_array($querys_claims_1,MYSQLI_ASSOC)){
								$kws_analyst_1=$kws_analyst_1.','.@$rw_claims_1['idclaims'];
							}
							$count_kws_1="SELECT claim_id FROM kws_form_report WHERE claim_id IN ($kws_analyst_1)";									
							$analyst_1=@mysqli_query($dbc,$count_kws_1);									
							$kws_approved_analyst_1=mysqli_num_rows($analyst_1);
							
							
							$select_completed_cvo="SELECT idclaims FROM claims WHERE status IN('Checklist Submitted') $member_qry";
							$querys_cvo_completed=@mysqli_query($dbc,$select_completed_cvo);
							//$rw_cvo_completed=@mysqli_num_rows($querys_cvo_completed);
							$rw_cvo_completed=0;
							
							
							//CLAIM ANALYST
							//Declined
							$sel_dec_analyst="SELECT idclaims FROM claims WHERE status IN('Rejected','Declined','Duplicate') $member_qry";
							$querys_dec_analyst=@mysqli_query($dbc,$sel_dec_analyst);
							$all_analyst_declined=@mysqli_num_rows($querys_dec_analyst);
							
							
							//Defered
							$sel_defered_analyst="SELECT idclaims FROM claims WHERE status IN('Deferred','Declined By AIE','Declined By CWCC','Declined By Finance','Declined By PS','Declined By CFO','Deferred By AIE','Deferred By CFO','Deferred By PS','Deferred By Finance','KWS Deferred','Documentation Process') $member_qry";
							$querys_def_analyst=@mysqli_query($dbc,$sel_defered_analyst);
							$all_analyst_defered=@mysqli_num_rows($querys_def_analyst);							
							
							//Completed
							$sel_comp_analyst="SELECT idclaims FROM claims WHERE status IN('CVO Completed','Approved','Checklist Submitted') $member_qry";
							$querys_comp_analyst=@mysqli_query($dbc,$sel_comp_analyst);
							$all_analyst_completed=@mysqli_num_rows($querys_comp_analyst);
														
							
							//Pending
							$analyst_pending_members="0";
							$sel_pending_analyst="SELECT idclaims FROM claims WHERE status IN('Analyst Pending','Pending PTD Assessment') $member_qry";
							$querys_pending_analyst=@mysqli_query($dbc,$sel_pending_analyst);
							$all_analyst_pending=@mysqli_num_rows($querys_pending_analyst);							
							while($rw_claims_pending=@mysqli_fetch_array($querys_pending_analyst,MYSQLI_ASSOC)){
								$analyst_pending_members=$analyst_pending_members.','.@$rw_claims_pending['idclaims'];
							}							
							$count_analyst_1="SELECT claim_id FROM kws_form_report WHERE claim_id IN ($analyst_pending_members)";									
							$analyst_pending=@mysqli_query($dbc,$count_analyst_1);									
							$kws_analyst_pending=mysqli_num_rows($analyst_pending);
							
							
							//echo $sel_pending_analyst;							
							//KWS COUNT							
							//KWS Approved (Analyst Approved & KWS Form)
							$kws_analyst="0";
							$analyst_claim_check="SELECT status, idclaims FROM claims WHERE status IN('Approved','Fully Documented') $member_qry";

							$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
							$analyst_num_counts=mysqli_num_rows($querys_claims);
							while($rw_claims_analyst=@mysqli_fetch_array($querys_claims,MYSQLI_ASSOC)){
								$kws_analyst=$kws_analyst.','.$rw_claims_analyst['idclaims'];
							}							
							$count_kws_analyst="SELECT claim_id FROM kws_form_report WHERE claim_id IN ($kws_analyst)";									
							$analyst_count_kws=@mysqli_query($dbc,$count_kws_analyst);									
							$kws_approved_analyst_approved=mysqli_num_rows($analyst_count_kws);

							//AIE APPROVER column: same rule as the AIE desk in fin_team.php - amount, approved status, KWS form and uploaded documents
							$aie_desk_sql="SELECT idclaims FROM claims WHERE paid > 1 AND status IN('Approved','KWS Verified','Fully Documented') AND idclaims IN (SELECT claim_id FROM kws_form_report) AND idclaims IN (SELECT Claim_id FROM file_upload) $member_qry";
							$aie_desk_query=@mysqli_query($dbc,$aie_desk_sql);
							$aie_desk_count=$aie_desk_query ? mysqli_num_rows($aie_desk_query) : 0;
							
							
							//Reverted To KWS
							$sel_reverted="SELECT idclaims FROM claims WHERE status IN('Reverted To KWS') $member_qry";
							$querys_reverted=@mysqli_query($dbc,$sel_reverted);
							$all_kws_reverted=@mysqli_num_rows($querys_reverted);
							
							//KWS Pending
							$kws_pen=$all_kws_reverted+$all_analyst_completed-$kws_approved_analyst_approved-$kws_approved_analyst_1;
							
							if($kws_pen < 1){
								$kws_pen =0;
							}
							
							//echo $kws_pen.' '.$kws_approved_analyst_1;
														
							//Declined
							$sel_dec_kws="SELECT idclaims FROM claims WHERE status IN('KWS Rejected') $member_qry";
							$querys_dec_kws=@mysqli_query($dbc,$sel_dec_kws);
							$all_kws_declined=@mysqli_num_rows($querys_dec_kws);							
							
							
							//Completed													
							$sel_comp_kws="SELECT idclaims FROM claims WHERE status IN('KWS Verified') $member_qry";
							$querys_comp_kws=@mysqli_query($dbc,$sel_comp_kws);
							$all_kws_completed=@mysqli_num_rows($querys_comp_kws);
																					
							//PAID
							//Closed
							$analyst_claim_check="SELECT status, idclaims FROM claims WHERE status IN('closed') $member_qry";
							$querys_claims=@mysqli_query($dbc,$analyst_claim_check);	
							$Closed=mysqli_num_rows($querys_claims);
							
							//CLAIMS Count
							$all_count="SELECT status, idclaims FROM claims $member_count";
							$querys_claims_count=@mysqli_query($dbc,$all_count);	
							$all_claims_count=mysqli_num_rows($querys_claims_count);
							
							//echo $all_count;
																					
							//All Calculations
							//$consortium_total=$all_kws_completed+$rw_cvo_completed+$all_analyst_declined+$all_analyst_defered+$all_analyst_completed+$all_analyst_pending-$kws_approved_analyst_approved-$kws_pen;
							
							
							$kws_total=$all_kws_declined+$kws_pen;
							$total_defered=$all_analyst_defered+$rw_cvo_defered;
							
							$cvo_pending=$rw_cvos+$rw_cvo_defered;
							$analyst_pending_claims=$kws_approved_analyst_1+$all_analyst_pending+$rw_cvo_completed+$all_kws_completed;
							$kws_pending_claims=$kws_pen;
							$total_pending=$cvo_pending+$analyst_pending_claims+$kws_pending_claims+$kws_approved_analyst_approved+$cfo_aaprover+$hoa_aaprover+$aie_aaprover;
							
							$total_analyst_declined=$all_analyst_declined;
							$total_kws_rejected=$all_kws_declined;
							$total_row_rejected=$total_analyst_declined+$total_kws_rejected;
							
							$consortium_total=$all_analyst_defered+$total_analyst_declined+$analyst_pending_claims;
														
							?>
							<tr>
								<th>1</th>												
								<th>By Count</th>
								<th style="background-color:#00B0F0;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('cvo');?>"> <?php echo number_format($rw_cvos);?></a></th>												
								<th style="background-color:#00B0F0;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('CONSORTIUM');?>"> <?php echo number_format($consortium_total);?></a></th>												
								<th style="background-color:#D86DCD;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('KWS');?>"> <?php echo number_format($kws_total);?></a></th>												
								<th style="background-color:#47D359;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('AIE APPROVER');?>"> <?php echo number_format($aie_desk_count);?></a></th>												
								<th style="background-color:#47D359;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('PS');?>"><?php echo number_format($aie_aaprover);?></a></th>													
								<th style="background-color:#47D359;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('CFO');?>"><?php echo number_format($cfo_aaprover);?></a></th>												
								<th style="background-color:#47D359;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('HOA');?>"><?php echo number_format($hoa_aaprover);?></a></th>												
								<th style="background-color:#F7C7AC;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('Closed');?>"><?php echo number_format($Closed);?></a></th>												
								<th style="background-color:#F7C7AC;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('All Claims');?>"><?php echo number_format($all_claims_count);?></a></th>													
																			
							</tr>
							
							<tr>
								<th>2</th>												
								<th>By Status</th>												
								<th style="background-color:#00B0F0;color:black; text-align:center;"></th>												
								<th style="background-color:#00B0F0;color:black; text-align:center;"></th>												
								<th style="background-color:#D86DCD;color:black;text-align:center;"></th>												
								<th style="background-color:#47D359;color:black;text-align:center;"></th>												
								<th style="background-color:#47D359;color:black;text-align:center;"></th>													
								<th style="background-color:#47D359;color:black;text-align:center;"></th>												
								<th style="background-color:#47D359;color:black;text-align:center;"></th>												
								<th style="background-color:#F7C7AC;color:black;text-align:center;"></th>												
								<th style="background-color:#F7C7AC;color:black;text-align:center;"></th>												
							</tr>
							<tr>
								<th></th>												
								<th style="text-align:right;">Pending Action by</th>												
								<th style="background-color:#00B0F0;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('CVO Pending');?>"><?php echo number_format($cvo_pending);?></a></th>												
								<th style="background-color:#00B0F0;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('CONSORTIUM Pending');?>"><?php echo number_format($analyst_pending_claims);?></a></th>												
								<th style="background-color:#D86DCD;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('KWS Pending');?>"><?php echo number_format($kws_pending_claims);?></a></th>												
								<th style="background-color:#47D359;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('AIE APPROVER');?>"><?php echo number_format($aie_desk_count);?></a></th>												
								<th style="background-color:#47D359;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('PS');?>"><?php echo number_format($aie_aaprover+$cfo_declined);?></a></th>													
								<th style="background-color:#47D359;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('CFO');?>"><?php echo number_format($cfo_aaprover);?></a></th>												
								<th style="background-color:#47D359;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('HOA');?>"><?php echo number_format($hoa_aaprover);?></a></th>												
								<th style="background-color:#F7C7AC;color:black;text-align:center;">-</th>												
								<th style="background-color:#F7C7AC;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('Total Pending');?>"><?php echo number_format($total_pending);?></a></th>												
							</tr>
							<tr>
								<th></th>												
								<th style="text-align:right;">Verified by</th>												
								<th style="background-color:#00B0F0;color:black;text-align:center;">-</th>												
								<th style="background-color:#00B0F0;color:black;text-align:center;">-</th>												
								<th style="background-color:#D86DCD;color:black;text-align:center;">-</th>												
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>												
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>													
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>												
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>												
								<th style="background-color:#F7C7AC;color:black;text-align:center;">-</th>												
								<th style="background-color:#F7C7AC;color:black;text-align:center;">-</th>											
							</tr>
							
							<tr>
								<th></th>												
								<th style="text-align:right;">Validated by</th>												
								<th style="background-color:#00B0F0;color:black; text-align:center;">-</th>												
								<th style="background-color:#00B0F0;color:black; text-align:center;">-</th>												
								<th style="background-color:#D86DCD;color:black;text-align:center;">-</th>												
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>												
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>													
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>												
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>												
								<th style="background-color:#F7C7AC;color:black;text-align:center;">-</th>												
								<th style="background-color:#F7C7AC;color:black;text-align:center;">-</th>											
							</tr>
							<tr>
								<th></th>												
								<th style="text-align:right;">Rejected by</th>												
								<th style="background-color:#00B0F0;color:black; text-align:center;">-</th>												
								<th style="background-color:#00B0F0;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('CONSORTIUM Rejected');?>"><?php echo number_format($total_analyst_declined);?></a></th>												
								<th style="background-color:#D86DCD;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('KWS Rejected');?>"><?php echo $total_kws_rejected;?></a></th>
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>													
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>												
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>												
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>												
								<th style="background-color:#F7C7AC;color:black;text-align:center;">-</th>												
								<th style="background-color:#F7C7AC;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('Total Rejected');?>"><?php echo number_format($total_row_rejected);?></a></th>											
							</tr>
							<tr>
								<th></th>												
								<th style="text-align:right;">Deferred by</th>												
								<th style="background-color:#00B0F0;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('CVO Deferred');?>"><?php echo number_format($rw_cvo_defered);?></a></th>												
								<th style="background-color:#00B0F0;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('CONSORTIUM Deferred');?>"><?php echo number_format($all_analyst_defered);?></a></th>												
								<th style="background-color:#D86DCD;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('KWS Deferred');?>"><?php echo 0;?></a></th>
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>												
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>												
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>												
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>												
								<th style="background-color:#F7C7AC;color:black;text-align:center;">-</th>												
								<th style="background-color:#F7C7AC;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('Total Deferred');?>"><?php echo number_format($total_defered);?></a></th>											
							</tr><tr>
								<th></th>												
								<th style="text-align:right;">Approved by</th>												
								<th style="background-color:#00B0F0;color:black; text-align:center;">-</th>												
								<th style="background-color:#00B0F0;color:black; text-align:center;">-</th>												
								<th style="background-color:#D86DCD;color:black;text-align:center;">--</th>												
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>												
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>													
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>												
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>												
								<th style="background-color:#F7C7AC;color:black;text-align:center;">-</th>												
								<th style="background-color:#F7C7AC;color:black;text-align:center;">-</th>												
							</tr>
							<tr>
								<th></th>												
								<th style="text-align:right;">Paid & Closed</th>												
								<th style="background-color:#00B0F0;color:black; text-align:center;">-</th>												
								<th style="background-color:#00B0F0;color:black; text-align:center;">-</th>												
								<th style="background-color:#D86DCD;color:black;text-align:center;">--</th>												
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>												
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>													
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>												
								<th style="background-color:#47D359;color:black;text-align:center;">-</th>												
								<th style="background-color:#F7C7AC;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('Closed');?>"><?php echo number_format($Closed);?></a></th>												
								<th style="background-color:#F7C7AC;color:black;text-align:center;"><a href="bc_claims.php?t=<?php echo base64_encode('all');?>&tc=<?php echo base64_encode('Closed');?>"><?php echo number_format($Closed);?></a></th>												
							</tr>
						</thead>  						
					<tr>
						<th></th>															
						<th colspan='2' style="background-color:#47D359;color:black;">KEY</th>															
						<th colspan='8'></th>															
					</tr>	
					<tr>	
						<th></th>
						<th colspan='2'>CVO</th>														
						<th colspan='9'>Claims Verification Officer</th>												
					</tr>
					<tr>	
						<th></th>
						<th colspan='2'>CONSORTIUM</th>														
						<th colspan='9'>HWC Claims Analyst</th>												
					</tr>
					<tr>	
						<th></th>
						<th colspan='2'>KWS</th>														
						<th colspan='9'>Kenya Wildlife Service</th>												
					</tr>	
					<tr>
						<th></th>
						<th colspan='2'>AIE APPROVER</th>														
						<th colspan='9'>Authority to Incur Expenditure Approver</th>												
					</tr>						
					<tr>
						<th></th>
						<th colspan='2'>PS</th>														
						<th colspan='9'>Principle Secretary</th>												
					</tr>
					<tr>
						<th></th>
						<th colspan='2'>CFO</th>														
						<th colspan='9'>Chief Finance Officer</th>												
					</tr>
					<tr>
						<th></th>
						<th colspan='2'>PAID</th>														
						<th colspan='9'>Count of actual payments to claimants</th>												
					</tr>						
					<tr>	
						<th></th>
						<th colspan='2'>HOA</th>														
						<th colspan='9'>Head of Accounts</th>												
					</tr>					
					<tr>
						<th></th>
						<th colspan='2'>Pending Action by</th>														
						<th colspan='9'>Claims which no action or review done from when assigned</th>												
					</tr>
					<tr>
						<th></th>
						<th colspan='2'>Deferred by</th>														
						<th colspan='9'>Claims which action or review done and are in progress but additional information or documentation is required/Pending</th>												
					</tr>
									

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
define("LOG_FILE", "logs/Appendix.log");

if(isset($_POST['Submitted_'])){
	$reporttype=mysqli_real_escape_string($dbc,stripslashes($_POST['reporttype']));
	$Datefrom=mysqli_real_escape_string($dbc,stripslashes($_POST['datefrom']));
	$Dateto=mysqli_real_escape_string($dbc,stripslashes($_POST['dateto']));
	$claim_type=mysqli_real_escape_string($dbc,stripslashes($_POST['claim_type']));

	
	if($reporttype=='Appendix'){
		header("Location:https://dmvic.minet.co.ke/hwc_report/appendix_word.php?DateFrom=$Datefrom&DateTo=$Dateto&reporttype=$reporttype&claim_type=$claim_type");
		
		$url="https://dmvic.minet.co.ke/hwc_report/appendix_word.php?DateFrom=$Datefrom&DateTo=$Dateto&reporttype=$reporttype&claim_type=$claim_type";
		
		//error_log("[INFO: " . date("Y-m-d H:i:s") . "] App : ".$url." \n", 3, LOG_FILE);
	}elseif($reporttype=='Excel Appendix'){
		//header("Location:reports?DateFrom=$Datefrom&DateTo=$Dateto&reporttype=$reporttype&claim_type=$claim_type");
		header("Location:https://dmvic.minet.co.ke/hwc_report/appendix.php?DateFrom=$Datefrom&DateTo=$Dateto&reporttype=$reporttype&claim_type=$claim_type");
		//echo "https://dmvic.minet.co.ke/hwc_report/appendix.php?DateFrom=$Datefrom&DateTo=$Dateto&reporttype=$reporttype&claim_type=$claim_type";
	}elseif($reporttype=='PAID'){		
		header("Location:https://dmvic.minet.co.ke/hwc_report/paid.php?DateFrom=$Datefrom&DateTo=$Dateto&reporttype=$reporttype&claim_type=$claim_type");
	}else{
		//header("Location:reports?DateFrom=$Datefrom&DateTo=$Dateto&reporttype=$reporttype&claim_type=$claim_type");
		header("Location:https://dmvic.minet.co.ke/hwc_report/reports_upgrade.php?DateFrom=$Datefrom&DateTo=$Dateto&reporttype=$reporttype&claim_type=$claim_type");
		
		
		//include("hwc_report/reports_upgrade.php");
	}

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

						<option>CVO</option>						
						<option>KWS</option>
						<option>AIE APPROVER</option>
						<option>PS</option>
						<option>CFO</option>
						<option>HOA</option>
						<option>PAID</option>					
						<option>Appendix</option>					
						<!--<option>Word Appendix</option>		-->			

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