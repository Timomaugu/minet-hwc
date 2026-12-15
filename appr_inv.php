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
    <title>::: HWC - Invoices :::</title>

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
			ul {
				padding: 0;
				list-style: none;				
			}
			ul li {
				display: inline-block;
				position: relative;
				line-height: 21px;
				text-align: left;
			}
			ul li a {
				display: block;
				padding: 8px 10px;
				color: #333;
				text-decoration: none;
			}
			ul li a:hover {
				color: #fff;
				background: #939393;
			}
			ul li ul.dropdown {
				min-width: 210px; /* Set width of the dropdown */
				background: #f2f2f2;
				display: none;
				position: absolute;
				z-index: 999;
				right: 0;
			}
			ul li:hover ul.dropdown {
				display: block; /* Display the dropdown */
			}
			ul li ul.dropdown li {
				display: block;
			}
		.link1{

		}		
			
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
		
		[data-href] { cursor: pointer; }
	</style>
	
	
	 <script type="text/javascript">  
		function selects(){  
			var ele=document.getElementsByName('risks[]');
			//console.log(ele);
			for(var i=0; i<ele.length; i++){  
				if(ele[i].type=='checkbox')  
					ele[i].checked=true;  
			}  
		}  
		function deSelect(){  
			var ele=document.getElementsByName('risks[]');  
			for(var i=0; i<ele.length; i++){  
				if(ele[i].type=='checkbox')  
					ele[i].checked=false;  
				  
			}  
		}             
	</script> 
</head>
<body class="fixed-navbar fixed-sidebar">

<!-- Simple splash screen-->
<div class="splash"> <div class="color-line"></div><div class="splash-title"><h1>State Department for Wildlife</h1><div class="spinner"> <div class="rect1"></div> <div class="rect2"></div> <div class="rect3"></div> <div class="rect4"></div> <div class="rect5"></div> </div> </div> </div>
<!--[if lt IE 7]>
<p class="alert alert-danger">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
<![endif]-->

<!-- Header -->

<?php require('header.php');?>
<?php require('leftmenu.php');

$inv_no=@mysqli_real_escape_string($dbc,$_REQUEST['inv_no']); 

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
                            <span>Invoices</span>
                        </li>
                        <li class="active">
                            <span>Invoices Estimates</span>
                        </li>
                    </ol>
                </div>
                <h2 class="font-light m-b-xs">
                   Approved Invoices Estimates
                </h2>
                <small>Estimates</small>
            </div>
        </div>
    </div>


<div class="content animate-panel">
<?php
$selectIncidents="SELECT i.*, g.total_sum, g.Num_claims FROM invoices i INNER JOIN (SELECT MIN(idinvoices) AS keep_id, sum(amount) as total_sum, count(one_invoice_no)as Num_claims FROM invoices WHERE status NOT IN ('paid') GROUP BY one_invoice_no) g ON i.idinvoices=g.keep_id ORDER BY i.idinvoices DESC";
$querysIncidents=@mysqli_query($dbc,$selectIncidents);

if(!empty($inv_no)){	
	?>
	<div class="alert alert-success alert-dismissible">
			<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
			<h4><i class="icon fa fa-info"></i> Info !</h4>
				<?php
				echo 'Invoice Generated. Invoice No : INV_'.$inv_no;
				?>
		</div>
	<?php
}

$reasonText=@base64_decode($_SESSION['case_res']);
$bankStatus=@base64_decode($_SESSION['case_res_s']);

if(!empty($bankStatus)){
	if(strtoupper($bankStatus)=='REJECTED'){
		?>
		<div class="alert alert-danger alert-dismissible">
				<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
				<h4><i class="icon fa fa-info"></i> Alert !</h4>
					<?php
					echo $reasonText;
					?>
			</div>
		<?php
	}else{			
	?>
		<div class="alert alert-success alert-dismissible">
			<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
			<h4><i class="icon fa fa-info"></i> Info !</h4>
				<?php
				echo $reasonText;
				?>
		</div>
	<?php
	}
	
	unset($_SESSION['case_res_s']);
	unset($_SESSION['case_res']);
}
?>

    <div class="row">		
        <div class="col-lg-12">
			<?php
			if($acc =='CFO'){
			?>
			<div class="text-center m-b-md" id="wizardControl">
				<a class="btn btn-default" href="payment_file">Generate EFT File</a>
				<a class="btn btn-default" href="payment_file_upload">Upload Payments File</a>
			</div>
			<?php
			}
			?>
            <div class="hpanel">
                <div class="panel-heading">
                    <div class="panel-tools">
                        <a class="showhide"><i class="fa fa-chevron-up"></i></a>
                        <a class="closebox"><i class="fa fa-times"></i></a>
                    </div>
                    All Approved Invoices
                </div>
				<?php
				if(isset($_POST['submitted_form_2'])){
					$checked_count = count($_POST['risks']);
								
					if($checked_count < 1){
						echo '<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
							<h4><i class="icon fa fa-check"></i> Alert!</h4>Kindly select atleast one Claim</div>';
					}else{
						$_SESSION['all_selected_data']=$_POST['risks'];
						
						//print_r($_POST['risks']);

						header("LOCATION:aie_pdf.php");	
					}					
				}
				?>
                <div class="panel-body">
					<form action="appr_inv.php" id="form_2" method="post" name="form_2">
					<div class="form-group">
						<div align="right">
						<br>
							<input type="button" class="btn btn-primary right" onclick='selects()' value="Select All"/>  
							<input type="button" class="btn btn-secondary" onclick='deSelect()' value="Deselect All"/> 
												
							<button type="submit" class="btn btn-danger float-right" type="submit">Generate Selected Invoices </button>
							<input type="hidden" name="submitted_form_2" value="True">
						</div>
					</div>
					
                    <table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                        <thead>
                        <tr>
                            <th>Claim No</th>
                            <th>Category</th>
                            <th>Claimant</th>
                            <th>Mode of Pay</th>
                            <th>Total Claimed</th>
                            <th>Generated by</th>
                            <th>Actioned by</th>
                            <th>Date Generated</th>
                            <th>Status</th>
                            <th></th>
                            <th></th>
                        </tr>
                        </thead>
							<?php
							while($rw=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC)){
								$invNo=$rw['idinvoices'];
								$one_invoice_no=$rw['one_invoice_no'];
								$Num_claims=$rw['Num_claims'];
								$status=$rw['status'];
								$claim_id=$rw['claim_id'];
								$claimant=$rw['claimant'];
								$total_sum=$rw['total_sum'];
								$claim_type=$rw['claim_type'];
								$added_by=$rw['added_by'];
								$date_added=@date('d/m/Y',strtotime($rw['date_added']));
							

								$selectCla_ims="SELECT * FROM claims WHERE idclaims='$claim_id'";
								$querysCla_ims=@mysqli_query($dbc,$selectCla_ims);
								$rwCla=@mysqli_fetch_array($querysCla_ims,MYSQLI_ASSOC);
								$Claimant_name=$rwCla['Claimant'];
								$payment_method=$rwCla['mode_payment'];
								
								if($payment_method=='2'){
									$payment_methods='Bank Transfer';
								}elseif($payment_method=='1'){
									$payment_methods='Mobile Transfer';
								}else{
									$payment_methods=$payment_method;
								}
							
								$select_added="SELECT names FROM users WHERE username='$added_by'";
								$querys_added=@mysqli_query($dbc,$select_added);
								$rwCla_aad=@mysqli_fetch_array($querys_added,MYSQLI_ASSOC);
								$names=$rwCla_aad['names'];		

								$select_approvals="SELECT * FROM approvals WHERE claim_id='$claim_id'";
								$querys_claims_check=@mysqli_query($dbc,$select_approvals);
								$nums_count=mysqli_num_rows($querys_claims_check);
								$rwCla_aad_apprvode=@mysqli_fetch_array($querys_claims_check,MYSQLI_ASSOC);
								$approved_by=@$rwCla_aad_apprvode['approved_by'].' ('.@$rwCla_aad_apprvode['access_level'].')';
								$status=@$rwCla_aad_apprvode['status'];

								if($Num_claims > 1){
									$invNo=$one_invoice_no;
									$Claimant_name="Multiple Claims";
									$claim_type="Multiple Claim Types";
									$payment_methods="Multiple Mode of Payments";
									$claim_id=$one_invoice_no;
								}else{
									$invNo=$invNo;
									$Claimant_name=$Claimant_name;
									$claim_id=$claim_id;
									$claim_type=$claim_type;
									$payment_methods=$payment_methods;
								}

								if($nums_count > 0){								
									?>
									<tr> 
										<th><?php echo 'INV_'.@$invNo;?></th>
										<th><?php echo @$claim_type;?></th>
										<th><?php echo @$Claimant_name;?></th> 
										<th><?php echo @$payment_methods;?></th> 
										<th><?php echo 'Ksh '.@number_format($total_sum,2);?></th>
										<th><?php echo @$names;?></th>
										<th><?php echo @$approved_by;?></th>
										<th><?php echo @$date_added;?></th>	
										<th><?php echo @$status;?></th>
										<th><a target='_blank' href='Invoices/<?php echo $claim_id;?>_invoice.pdf'><i class="pe-7s-look" style="color:red"></i> View</a></th>
										<th><input type="checkbox" name="risks[]" id="risks" value="<?php echo base64_encode($claim_id);?>"><span style="<?php echo $color;?>"> Select </span></th>										
																	
									</tr>
									<?php
								}
							}
							?>
                          
                    </table>
					<div class="form-group">
						<div align="right">
						<br>
							<button type="submit" class="btn btn-danger float-right" type="submit">Generate Selected Invoices </button>
							<input type="hidden" name="submitted_form_2" value="True">
						</div>
					</div>
					</form>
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