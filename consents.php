<?php
ob_start();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="theme-color" content="#f90707" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>::: Minet Kenya | Consent :::</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="https://retail.minet.co.ke/bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://retail.minet.co.ke/bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://retail.minet.co.ke/bower_components/Ionicons/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="https://retail.minet.co.ke/dist/css/AdminLTE.min.css">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="https://retail.minet.co.ke/dist/css/skins/_all-skins.min.css">
 <!-- Select2 -->
  <link rel="stylesheet" href="https://retail.minet.co.ke/bower_components/select2/dist/css/select2.min.css">
  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    <script type="text/javascript">
function confirm_del(){
 return confirm("Are you sure you want to delete file?");
}
</script>

<style>
* {
  box-sizing: border-box;
}

.column {
  float: left;
  width: 33.33%;
  padding: 5px;
}

/* Clearfix (clear floats) */
.row::after {
  content: "";
  clear: both;
  display: table;
}
</style>

</head>
<body class="hold-transition skin-blue sidebar-mini">

<div class="wrapper">

<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->
        <?php 
		@session_start();
		$Page=basename($_SERVER['PHP_SELF']); 
		 	
		$_SESSION['Redirect'] = $_SERVER['REQUEST_URI'];
		include_once("ds/db_connect.php");	
		date_default_timezone_set("Africa/Nairobi");
		$month=date('m');

		$TimeAffected=date('Y/m/d H:i:s');
		$DateToday=date('d/m/Y');
		$TimeAffectedNow=date('h:i:sa d/m/Y');
		?>
      <!-- sidebar menu: : style can be found in sidebar.less -->
     
    </section>
    <!-- /.sidebar -->
  </aside>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Minet Kenya.
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Consent Declaration</li>
      </ol>
    </section>
    <section class="invoice">
      <!-- title row -->
      <div class="row">
        <div class="col-xs-12">
          <h2 class="page-header">
            <i class="fa fa-globe"></i> Declaration
            <small class="pull-right">Time & Date: <?php  echo $TimeAffectedNow;?></small>
          </h2>
        </div>
        <!-- /.col -->
      </div>	  
      <div class="row">
        <div class="col-xs-12">
			<div class="row invoice-info">			
				<div class="col-sm-2 invoice-col">
				<?php
								
				$page=@mysqli_real_escape_string($dbc,$_REQUEST['page']);
				$ipAddress = $_SERVER['REMOTE_ADDR'];
				
				if(isset($_POST['SubmitPayments'])){	
					$pages=@mysqli_real_escape_string($dbc,$_POST['pages']);
					$_user_ids=@mysqli_real_escape_string($dbc,$_REQUEST['_user_ids']);
					$username=@$_SESSION['userloggedinsss'];
					
					$cookie=$_COOKIE["user_access"];
					
					$insertConsent="INSERT INTO consent(cell_phone,date_added,ip_address,session) 
                      VALUE('$username','$TimeAffected','$ipAddress','$cookie')";
                    $queryNotif=mysqli_query($dbc,$insertConsent);
					
					if($queryNotif){
						header("LOCATION:$pages");
					}					
				}
				?>
				</div>		
				<div class="col-sm-8 invoice-col">
					<p>I acknowledge that any Personal Information supplied to Minet is provided voluntarily and that Minet may not be able to comply with its obligations if the correct Personal Information is not supplied.</p>
					<p>I warrant that all information, including Personal Information, supplied to Minet is accurate and current and agree to correct and update such information when necessary.</p>
					<p><b> By submitting any Personal Information to Minet in any form, I acknowledge that such conduct constitutes a reasonable unconditional, specific and voluntary consent to the processing of such Personal Information </b></p>
				
					<form action='consents' method='Post'>						  
						<div class="row no-print">
							<div class="col-xs-12">
								<div class="col-xs-6">					
								</div>
								<div class="col-xs-3">
									<a href="decline" class="btn btn-danger pull-right">Decline</a>						
								</div>
								<div class="col-xs-3">
									<input type="submit" name='Submit' class="btn btn-success pull-left" value='Accept'>
									<input type="hidden" value='TRUE' name='SubmitPayments'>	
									<input type="hidden" value='<?php echo $_SESSION['uniqueID']?>' name='_user_ids'>
									<input type="hidden" value='<?php echo $page ;?>' name='pages'>									
								</div>
							</div>
						</div>
					</form>
				</div>
				<div class="col-sm-42 invoice-col">
				 
				</div>
			</div>
        </div>
      </div>
       
    </section>
    <!-- /.content -->
    <div class="clearfix"></div>
  
  <!-- /.content-wrapper -->

  <!-- /.control-sidebar -->
  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->


</body>
</html>
