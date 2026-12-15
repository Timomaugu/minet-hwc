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
    <title>::: Claims Summary Per Claim Admin :::</title>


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
                    EXECUTIVE PERFORMANCE DASHBOARDS
                </h2>
                <small>CLAIM ADMINISTRATOR VIEW</small>
            </div>
        </div>
    </div>


<div class="content animate-panel">
	<?php
		$date_today=date("Y/m/d");
		$inception="2023";
		$year_selection="";
		$date_selections="";
		$year_number=1;
		
		if(isset($_POST['consortium_members'])){
			$claim_admin=mysqli_real_escape_string($dbc,stripslashes($_POST['claim_admin']));
	
			if($claim_admin=='SELECT CLAIM ADMINISTRATOR' OR $claim_admin=='All'){
				$claim_admin="";
			}	
			
			if($claim_admin=='AB-ENTHEOS'){
				$member_disp="AB-ENTHEOS";
				$member_qry="county IN ('taita taveta', 'laikipia', 'baringo') AND category NOT IN('Death', 'Injury')";
				$member_count="WHERE county IN ('taita taveta', 'laikipia', 'baringo') AND category NOT IN('Death', 'Injury')";
				$member_category=" AND category NOT IN('Death', 'Injury')";
			}elseif($claim_admin=='MINET'){
				$member_disp="MINET";
				$member_qry="category IN('Death', 'Injury')";
				$member_count="WHERE category IN('Death', 'Injury')";
				$member_category=" AND category IN('Death', 'Injury')";
			}elseif($claim_admin=='PULA'){
				$member_disp="PULA";
				$member_qry="county IN ('narok', 'kajiado', 'meru') AND category NOT IN('Death', 'Injury')";
				$member_count="WHERE county IN ('narok', 'kajiado', 'meru') AND category NOT IN('Death', 'Injury')";
				$member_category=" AND category NOT IN('Death', 'Injury')";
			}else{
				$member_disp="";
				$member_qry="";
				$member_count="";
				$member_category="";
			}
			
			
			$date_to_user=mysqli_real_escape_string($dbc,stripslashes($_POST['date_to']));
			$date_from_user=mysqli_real_escape_string($dbc,stripslashes($_POST['date_from']));
			$year=mysqli_real_escape_string($dbc,stripslashes($_POST['year']));
							
			if(!empty($date_from_user)){
				if(!empty($date_to_user)){
					$date_to_user=$date_to_user." 23:59:59";
					$date_from_user=$date_from_user." 00:00:00";					
				}else{
					$date_to_user=date("Y/m/d")." 23:59:59";
					$date_from_user=$date_from_user." 00:00:00";
				}
				
				$date_selections=" AND datereported BETWEEN '$date_from_user' AND '$date_to_user'";
			}
			
			
			if(!empty($year)){
				$year_number=$year;
				if($year == 1){								
					$actual_year_sel=2023;
					$next_actual_year=$actual_year_sel+1;
					
					$date_from_years=$actual_year_sel."/12/30";
					$date_to_years=$next_actual_year."/11/29";
					
				}elseif($year == 2){								
					$actual_year_sel=2024;
					$next_actual_year=$actual_year_sel+1;
					
					$date_from_years=$actual_year_sel."/11/30";
					$date_to_years=$next_actual_year."/11/29";
					
				}else{
					$actual_year_sel=$inception+$year-1;
					$next_actual_year=$actual_year_sel+1;
					
					$date_from_years=$actual_year_sel."/11/30";
					$date_to_years=$next_actual_year."/11/29";				
				}
				
				$year_selection=" AND datereported BETWEEN '$date_from_years' AND '$date_to_years'";
				
			}
			
			
			$select_claim_year="SELECT count(idclaims)as counted, EXTRACT(YEAR FROM datereported) AS report_year FROM claims WHERE $member_qry $year_selection $date_selections GROUP BY report_year ORDER BY report_year ASC";
			$querys_claims_year=@mysqli_query($dbc,$select_claim_year);
			$count_years=mysqli_num_rows($querys_claims_year);
			
	?>
	<div class="row">
		<div class="col-lg-12">
			<?php
				include('exec_menus.php');
			?>
			
			<div class="hpanel">
				<div class="panel-body">						
					<table id="example1_1" class="table table-striped table-bordered table-hover" width="100%">						
						<form action="exec_claim_admin.php" id="form" method="post" name="form">
							<tr>
								<th>
									Scheme Administrator
									<select name='claim_admin' class="form-control">
										<option>SELECT CLAIM ADMINISTRATOR</option>
										<option>AB-ENTHEOS</option>
										<option>MINET</option>
										<option>PULA</option>										
									</select>	
								</th>
								<th>
									Period
									<select name='year' class="form-control">
										<option></option>
										<option>1</option>
										<option>2</option>										
									</select>	
								</th>
								
								<th>
									Date From<input type="date" name='date_from' class="form-control">
								</th>
								<th>
									Date to<input type="date" name='date_to' class="form-control">										
								</th>
							</tr>
							<tr>
								<td colspan='4'><input type="submit" value='Filter Selection' name='consortium_members' class="btn btn-success"></td>
							</tr>
								<input type="hidden" value='TRUE' name='consortium_members' class="btn btn-primary">
						</form>					
					</table>
					
					<b>Scheme Administrator : <?php echo $member_disp;	?><br></b>
					<b>Period : Year <?php echo $year_number;	?><br></b>
					<b>Date Range : <?php echo $date_to_user." - ".$date_from_user	;	?>	</b>		
				</div>				
			</div>			
		</div>
		
			<?php
			
			while($claims_years=@mysqli_fetch_array($querys_claims_year,MYSQLI_ASSOC)){			
				$actual_year=$claims_years['report_year'];
				
				//Next Year
				$next_actual_year=$actual_year+1;
				
				//Dates for grouping
				if(!empty($date_from_user)){
					$date_from=$date_from_user;
					$date_to=$date_to_user;
				}else{				
					$date_from=$actual_year."/11/30";
					$date_to=$next_actual_year."/11/29";
				}
				
				if($year_number==$count_years){
					if($date_to > $date_today){
						$date_reported=date("d M Y", strtotime(date("Y/m/d")));
					}else{					
						$date_reported=date("d M Y", strtotime($date_to));
					}
				}else{
					if($date_to > $date_today){
						$date_reported=date("d M Y", strtotime(date("Y/m/d")));
					}else{					
						$date_reported=date("d M Y", strtotime($date_to));
					}
				}
								
				if($date_from > $date_today){
					
				}else{
					$date_from=$date_from." 00:00:00";
					$date_to=$date_to." 23:59:59";
										
					$select_claim_county="SELECT county, count(idclaims)as counted, sum(Preliminary_Reserve_Amount)as Reserved, sum(paid)as paids, county FROM claims WHERE $member_qry AND datereported BETWEEN '$date_from' AND '$date_to' GROUP BY county ORDER BY county ASC";
					$querys_claims_county=@mysqli_query($dbc,$select_claim_county);
					while($claims_county=@mysqli_fetch_array($querys_claims_county,MYSQLI_ASSOC)){			
						$county_name=$claims_county['county'];	

						if(!empty($date_from_user)){
							$year_number=$actual_year;
						}else{
							$year_number=$year_number;
						}								
					?>
					<div class="col-lg-6">
						<div class="hpanel">
							<div class="panel-body">					
								<table id="example1_1" class="table table-striped table-bordered table-hover" width="100%">						
									<thead>								
										<tr>								
											<th colspan=2 style="background-color:#BE5014;color:black; text-align:center;">YEAR <?php echo $year_number;?></th>
											<th colspan=2 style="background-color:#BE5014;color:black;text-align:center;"><?php echo $county_name;?> </th>
										</tr>
										<tr>								
											<th style="background-color:#C0E6F5;color:black; text-align:left;">Description</th>
											<th style="background-color:#C0E6F5;color:black;text-align:left;">Count</th>
											<th style="background-color:#C0E6F5;color:black;text-align:left;">Reserved Estimate Amount</th>
											<th style="background-color:#C0E6F5;color:black;text-align:left;">Recommended Amount</th>
										</tr>												
									</thead>
									
									<tbody>
										<?php
										$select_claim_years_t="SELECT count(idclaims)as counted, sum(Preliminary_Reserve_Amount)as Reserved, sum(paid)as paids FROM claims WHERE county='$county_name' $member_category AND datereported BETWEEN '$date_from' AND '$date_to'";
										$querys_claims_year_t=@mysqli_query($dbc,$select_claim_years_t);
										$claims_years_year_t=@mysqli_fetch_array($querys_claims_year_t,MYSQLI_ASSOC);
										?>
										<tr>
											<th style="background-color:#FFFFFF;color:black;text-align:left;"><?php echo $county_name;?></th>
											<th style="background-color:#FFFFFF;color:black;text-align:right;"><?php echo number_format($claims_years_year_t['counted']); ?></th>
											<th style="background-color:#FFFFFF;color:black;text-align:right;"><?php echo number_format($claims_years_year_t['Reserved'],2); ?></th>
											<th style="background-color:#FFFFFF;color:black;text-align:right;"><?php echo number_format($claims_years_year_t['paids'],2); ?></th>
										</tr>
										<?php
										$array_data=['Rejected','Outstanding','Ready for Payment','Paid'];
										foreach($array_data as $data){	
											if($data=='Rejected'){
												$status="'declined','Rejected'";
											}elseif($data=='Outstanding'){
												$status="'Acknowledged','Analyst Pending','Approved','Approved By AIE','Approved By PS','Assigned','Checklist Submitted','CVO Completed','CVO Pending','Declined By AIE','Deferred','Documentation Process','KWS Rejected','KWS Verified','Onsite','Reported','Reverted To KWS','Travel'";
											}elseif($data=='Ready for Payment'){
												$status="'Approved By CFO','Approved By Finance'";
											}elseif($data=='Paid'){
												$status="'Closed'";
											}
											
											$select_claim_totals="SELECT count(idclaims)as counted, sum(Preliminary_Reserve_Amount)as Reserved, sum(paid)as paids FROM claims WHERE county='$county_name' $member_category AND status IN($status) AND datereported BETWEEN '$date_from' AND '$date_to'";
											$querys_claims_totals=@mysqli_query($dbc,$select_claim_totals);
											$claims_years_totals=@mysqli_fetch_array($querys_claims_totals,MYSQLI_ASSOC);										
											?>
											<tr>
												<th style="background-color:#D0D0D0;color:black;text-align:left;"><?php echo $data;?></th>
												<th style="background-color:#D0D0D0;color:black;text-align:right;"><?php echo number_format($claims_years_totals['counted']); ?></th>
												<th style="background-color:#D0D0D0;color:black;text-align:right;"><?php echo number_format($claims_years_totals['Reserved'],2); ?></th>
												<th style="background-color:#D0D0D0;color:black;text-align:right;"><?php echo number_format($claims_years_totals['paids'],2); ?></th>
											</tr>										
											<?php
											$select_claim_category="SELECT category, count(idclaims)as counted, sum(Preliminary_Reserve_Amount)as Reserved, sum(paid)as paids FROM claims WHERE county='$county_name' $member_category AND status IN($status) AND datereported BETWEEN '$date_from' AND '$date_to' GROUP BY category";
											$querys_claims_category=@mysqli_query($dbc,$select_claim_category);
											while($claims_years_ycategory=@mysqli_fetch_array($querys_claims_category,MYSQLI_ASSOC)){
												$category=$claims_years_ycategory['category'];
												?>									
												<tr>
													<th><?php echo $category;?></th>												
													<td style="color:black;text-align:right;"><?php echo number_format($claims_years_ycategory['counted']); ?></td>										
													<td style="color:black;text-align:right;"><?php echo number_format($claims_years_ycategory['Reserved'],2); ?></td>													
													<td style="color:black;text-align:right;"><?php echo number_format($claims_years_ycategory['paids'],2); ?></td>													
												</tr>
												<?php
												}
										}
										?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
					<?php
					}
			$year_number=$year_number+1;
			}
		}
	?>		
    </div>
	<?php
}else{
	?>
	<div class="row">
		<div class="col-lg-12">
			<?php
				include('exec_menus.php');
			?>	
			<div class="hpanel">
				<div class="panel-body">					
					<table id="example1_1" class="table table-striped table-bordered table-hover" width="100%">						
						<form action="exec_claim_admin.php" id="form" method="post" name="form">
							<tr>
								<th>
									Scheme Administrator
									<select name='claim_admin' class="form-control">
										<option>SELECT CLAIM ADMINISTRATOR</option>
										<option>AB-ENTHEOS</option>
										<option>MINET</option>
										<option>PULA</option>										
									</select>	
								</th>
								<th>
									Period
									<select name='year' class="form-control">
										<option></option>
										<option>1</option>
										<option>2</option>										
									</select>	
								</th>
								
								<th>
									Date From<input type="date" name='date_from' class="form-control">
								</th>
								<th>
									Date to<input type="date" name='date_to' class="form-control">										
								</th>
							</tr>
							<tr>
								<td colspan='4'><input type="submit" value='Filter Selection' name='consortium_members' class="btn btn-success"></td>
							</tr>
								<input type="hidden" value='TRUE' name='consortium_members' class="btn btn-primary">
						</form>					
					</table>
				</div>
			</div>
		</div>
	</div>
	<?php
}
?>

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