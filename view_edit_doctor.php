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
    <title>::: HWC Insurer Claim Estimates :::</title>

    <!-- Place favicon.ico and apple-touch-icon.png in the root directory -->
    <!--<link rel="shortcut icon" type="image/ico" href="favicon.ico" />-->

    <!-- Vendor styles -->
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.css" />
    <link rel="stylesheet" href="vendor/metisMenu/dist/metisMenu.css" />
    <link rel="stylesheet" href="vendor/animate.css/animate.css" />
    <link rel="stylesheet" href="vendor/bootstrap/dist/css/bootstrap.css" />

    <!-- App styles -->
    <link rel="stylesheet" href="fonts/pe-icon-7-stroke/css/pe-icon-7-stroke.css" />
    <link rel="stylesheet" href="fonts/pe-icon-7-stroke/css/helper.css" />
    <link rel="stylesheet" href="styles/style.css">
<style>
	.imagefile {
		border: 1px solid #ddd;
		padding: 5px;
		width: 150px;
	}
</style>
</head>
<body class="fixed-navbar fixed-sidebar">

<div class="splash"> <div class="color-line"></div><div class="splash-title"><h1>State Department for Wildlife</h1><div class="spinner"> <div class="rect1"></div> <div class="rect2"></div> <div class="rect3"></div> <div class="rect4"></div> <div class="rect5"></div> </div> </div> </div>
<!--[if lt IE 7]>
<p class="alert alert-danger">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
<![endif]-->

<!-- Header -->

<?php require('header.php');?>
<?php require('leftmenu.php');?>
	<?php
				$Claimants=@mysqli_real_escape_string($dbc,base64_decode($_REQUEST['case'])); 						
				if(is_numeric($Claimants) !=1){
					$Claimants=@mysqli_real_escape_string($dbc,base64_decode(base64_decode($_REQUEST['case']))); 
					$ClaimantBases=@mysqli_real_escape_string($dbc,base64_decode(base64_decode($_REQUEST['case'])));
				}else{
					$Claimants=@mysqli_real_escape_string($dbc,base64_decode($_REQUEST['case'])); 
					$ClaimantBases=@mysqli_real_escape_string($dbc,base64_decode($_REQUEST['case']));
				}


				
				if(empty($Claimants)){
					$Claimant=$_SESSION['Claimants'];
					$ClaimantBase=$_SESSION['ClaimantBase'];
				}else{
					$Claimant=$Claimants;
					$ClaimantBase=$ClaimantBases;
					
					$_SESSION['Claimants']=$Claimants;
					$_SESSION['ClaimantBase']=$ClaimantBases;
				}
				
				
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
                            <span>Doctors Edits</span>
                        </li>
                        <li class="active">
                            <span>Claim</span>
                        </li>
                    </ol>
                </div>
                <h2 class="font-light m-b-xs">
                    <?php echo $category;?> Doctors Edits
                </h2>
                <small>Claim Details</small>
            </div>
        </div>
    </div>

<div class="content animate-panel">



<div class="row" >
<div class="col-lg-12">

<div class="hpanel forum-box">

<?php
$selectCVO="SELECT * FROM service_providers_edits WHERE idservice_providers='$Claimant'";
$querysCVo=@mysqli_query($dbc,$selectCVO);
$numscol=@mysqli_num_rows($querysCVo);
$rwClaimantcvo=@mysqli_fetch_array($querysCVo,MYSQLI_ASSOC);

$added_by=$rwClaimantcvo['added_by'];
$Claim_id=$rwClaimantcvo['Claim_ID'];

$selectCVOname="SELECT * FROM users WHERE username='$added_by'";
$querysCVoname=@mysqli_query($dbc,$selectCVOname);
$rwClaimantcvonam=@mysqli_fetch_array($querysCVoname,MYSQLI_ASSOC);

$selectDocuments="SELECT file_type,file_name,case_d FROM file_upload WHERE Additional='Claim Edit' AND Claim_id='$Claim_id'";
$querysDocuments=@mysqli_query($dbc,$selectDocuments);

if($numscol > 0){
?>
<div class="panel-body">
    <div class="media">
        <div class="media-image pull-left">
            <img src="images/cvo.jpg" alt="profile-picture">
            <div class="author-info">
                <strong><?php echo $rwClaimantcvonam['names'];?></strong><br>
                <?php echo $rwClaimantcvo['date_added'];?>
                <div class="badges">
                    <i class="fa fa-star text-warning"></i>
                    <i class="fa fa-star text-warning"></i>
                    <i class="fa fa-star text-warning"></i>

                </div>
            </div>
        </div>
        <div class="media-body">
            <h6><b>Cause and circumstances of the injury as stated</b></h6>
				<?php echo nl2br($rwClaimantcvo['Couse_circumstances']);?>
            <br/>
            <br/>
			<h6><b>Are the appearances of the injuries consistent therewith and do you believe they were caused as stated</b></h6>
				<?php echo nl2br($rwClaimantcvo['Info_Consistent']);?>
            <br/>
            <br/>
			<h6><b>Nature of injuries please give details</b></h6>
				<?php echo nl2br($rwClaimantcvo['comments']);?>
            <br/>
            <br/>
			<h6><b>Patient on your advice</b></h6>
				<?php echo nl2br($rwClaimantcvo['recommendations']);?>
            <br/>
            <br/>
			<h6><b>Date of Commencement of Total Disability</b></h6>
				<?php echo nl2br($rwClaimantcvo['date_of_commencement']);?>
            <br/>
            <br/>
			<h6><b>Probable duration from the date of injury</b></h6>
				<?php echo nl2br($rwClaimantcvo['Duration']);?> Days
            <br/>
            <br/>
			<h6><b>On what date did the patient consult you in relation to this accident</b></h6>
				<?php echo nl2br($rwClaimantcvo['date_reported']);?>
            <br/>
            <br/>
			<h6><b>Incapacity</b></h6>
				<?php echo nl2br($rwClaimantcvo['Incapacity']);?>
            <br/>
            <br/>
				
			
			<?php		
			while($rwDocument=@mysqli_fetch_array($querysDocuments,MYSQLI_ASSOC)){			
				$type=$rwDocument['file_type'];
				$file_name=$rwDocument['file_name'];	
				
				if($type=='mp4' OR $type=='mpeg-4' OR $type=='mov'){
					?>
					<a target='_blank' href='Witness_Uploads/<?php echo $file_name;?>'><img class="imagefile" src="images/video.png" alt=" Video files"></a>
					<?php
				}elseif($type=='mp3'){
					?>
					<a target='_blank' href='Witness_Uploads/<?php echo $file_name;?>'><img class="imagefile" src="images/audio.png" alt=" Audio Files"></a>
					<?php
				}elseif($type=='jpg' OR $type=='png' OR $type=='jpeg'){
					?>
					<a target='_blank' href='Witness_Uploads/<?php echo $file_name;?>'><img class="imagefile" src="Witness_Uploads/<?php echo $file_name;?>" alt=" images files"></a>
					<?php
				}elseif($type=='docx' OR $type=='doc'){
					?>
					<a target='_blank' href='Witness_Uploads/<?php echo $file_name;?>'><img class="imagefile" src="images/word.png" alt=" Documents files"></a>
					<?php
				}elseif($type=='pdf'){
					?>
					<a target='_blank' href='Witness_Uploads/<?php echo $file_name;?>'><img class="imagefile" src="images/pdf.png" alt=" pdf files"></a>
					<?php
				}else{
					?>
					<a target='_blank' href='Witness_Uploads/<?php echo $file_name;?>'><img class="imagefile" src="images/unknown.png" alt=" Other files"></a>
					<?php
				}
			}	
			?>
        </div>
		
    </div>
</div>

<?php
}
?>
</div>

</div>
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

<!-- Vendor scripts -->
<script src="vendor/jquery/dist/jquery.min.js"></script>
<script src="vendor/jquery-ui/jquery-ui.min.js"></script>
<script src="vendor/slimScroll/jquery.slimscroll.min.js"></script>
<script src="vendor/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="vendor/metisMenu/dist/metisMenu.min.js"></script>
<script src="vendor/iCheck/icheck.min.js"></script>
<script src="vendor/sparkline/index.js"></script>

<!-- App scripts -->
<script src="scripts/homer.js"></script>

</body>
</html>