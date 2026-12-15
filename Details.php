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
    <title>::: Claim Details :::</title>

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
				$Claimants=mysqli_real_escape_string($dbc,base64_decode($_REQUEST['case'])); 						
				if(is_numeric($Claimants) !=1){
					$Claimants=mysqli_real_escape_string($dbc,base64_decode(base64_decode($_REQUEST['case']))); 
					$ClaimantBases=mysqli_real_escape_string($dbc,base64_decode(base64_decode($_REQUEST['case'])));
				}else{
					$Claimants=mysqli_real_escape_string($dbc,base64_decode($_REQUEST['case'])); 
					$ClaimantBases=mysqli_real_escape_string($dbc,base64_decode($_REQUEST['case']));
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
				
				$selectCla="SELECT cellphone, category, datereported FROM claims WHERE idclaims='$Claimant'";
				$querysCla=@mysqli_query($dbc,$selectCla);
				$rwCla=@mysqli_fetch_array($querysCla,MYSQLI_ASSOC);
				$idusers=@$rwCla['cellphone'];
				$category=@$rwCla['category'];
				$dates=@date("Y", strtotime($rwCla['datereported']));
				
				$selectClaimant="SELECT sublocation,subcounty,county,phonenumber,id_no,occupation,names FROM users WHERE phonenumber='$idusers'";
				$querysClaimant=@mysqli_query($dbc,$selectClaimant);
				$numrowsClaimant=mysqli_num_rows($querysClaimant);
				$rwClaimant=@mysqli_fetch_array($querysClaimant,MYSQLI_ASSOC);
				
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
                            <span>Claims</span>
                        </li>
                        <li class="active">
                            <span>Claim</span>
                        </li>
                    </ol>
                </div>
                <h2 class="font-light m-b-xs">
                    <?php echo $category;?> Claim
                </h2>
                <small>Claim Details</small>
            </div>
        </div>
    </div>

<div class="content animate-panel">



<div class="row" >
<div class="col-lg-12">

<div class="hpanel forum-box">

<div class="panel-heading">
    <span class="pull-right"></span>
    <span class="f">Human Wildlife Conflict Compensation Scheme (HWCCS) </span><br><br>
	<span class="f">Policy Year : <?php echo $dates; ?> </span><br>
    <span class="f">Policy Number : </span><br>
    <span class="f">Policy Premiums : </span><br>
</div>


<div class="panel-body">
    <div class="media">
        <div class="media-image pull-left">
            <img src="images/profile.jpg" alt="profile-picture">
            <div class="author-info">
                <strong><?php echo $rwClaimant['names'];?></strong><br>
                <?php echo $rwClaimant['datecreated'];?>
            </div>
        </div>
        <div class="media-body">
		
            <h5><?php echo $rwClaimant['names'];?></h5>
			
			<div class="row projects">
				<div class="col-lg-12">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="row">
                                    <div class="col-sm-2">
                                        <div class="project-label">Phone Number</div>
                                        <small><?php echo $rwClaimant['phonenumber'];?></small>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="project-label">ID Number</div>
                                        <small><?php echo $rwClaimant['id_no'];?></small>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="project-label">Occupation</div>
                                        <small><?php echo $rwClaimant['occupation'];?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">County</div>
                                        <small><?php echo $rwClaimant['county'];?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Sub-county</div>
                                        <small><?php echo $rwClaimant['subcounty'];?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Exact Location</div>
                                        <small><?php echo $rwClaimant['sublocation'];?></small>
                                    </div>
                                </div>
                            </div>                           
                        </div>
                    </div>
                </div>
            </div>           
        </div>
    </div>
</div>
<?php
$selectCVO="SELECT * FROM service_providers WHERE type='CVO' AND Claim_ID='$Claimant'";
$querysCVo=@mysqli_query($dbc,$selectCVO);
$numscol=@mysqli_num_rows($querysCVo);
$rwClaimantcvo=@mysqli_fetch_array($querysCVo,MYSQLI_ASSOC);

$added_by=$rwClaimantcvo['added_by'];

$selectCVOname="SELECT * FROM users WHERE username='$added_by'";
$querysCVoname=@mysqli_query($dbc,$selectCVOname);
$rwClaimantcvonam=@mysqli_fetch_array($querysCVoname,MYSQLI_ASSOC);
$types=$rwClaimantcvonam['access'];
$type='CVO';

$selectDocuments="SELECT file_type,file_name,case_d FROM file_upload WHERE case_d='CVO' AND Claim_id='$Claimant'";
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
			<b><?php if($types != $type){ echo $types.' updated claim on behalf of '.$type; }?></b><br><br>
            <h5><?php echo $rwClaimantcvo['type'];?></h5>
            <h6>Brief comments and findings</h6>
				<?php echo nl2br($rwClaimantcvo['comments']);?>
            <br/>
            <br/>
			<h6>Recommendations</h6>
				<?php echo nl2br($rwClaimantcvo['recommendations']);?>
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

$selectCVO="SELECT * FROM service_providers WHERE type='Crop Assessor' AND Claim_ID='$Claimant'";
$querysCVo=@mysqli_query($dbc,$selectCVO);
$numscol=@mysqli_num_rows($querysCVo);
$rwClaimantcvo=@mysqli_fetch_array($querysCVo,MYSQLI_ASSOC);

$added_by=$rwClaimantcvo['added_by'];

$selectCVOname="SELECT * FROM users WHERE username='$added_by'";
$querysCVoname=@mysqli_query($dbc,$selectCVOname);
$rwClaimantcvonam=@mysqli_fetch_array($querysCVoname,MYSQLI_ASSOC);
$types=$rwClaimantcvonam['access'];
$type='Crop Assessor';

$selectDocuments="SELECT file_type,file_name,case_d FROM file_upload WHERE case_d='Crop Assessor' AND Claim_id='$Claimant'";
$querysDocuments=@mysqli_query($dbc,$selectDocuments);

if($numscol > 0){
?>
<div class="panel-body">
    <div class="media">
        <div class="media-image pull-left">
            <img src="images/croppng.png" alt="profile-picture">
            <div class="author-info">
                <strong><?php echo $rwClaimantcvonam['names'];?></strong><br>
                <?php echo $rwClaimantcvo['date_added'];?>
                <div class="badges">
                   <i class="fa fa-money text-warning"></i><?php echo ' Kshs '.number_format($rwClaimantcvo['amount'],2);?>

                </div>
            </div>
        </div>
        <div class="media-body">
		<b><?php if($types != $type){ echo $types.' updated claim on behalf of '.$type; }?></b><br><br>
            <h5><?php echo $rwClaimantcvo['type'];?></h5>
            <h6>Brief comments and findings</h6>
				<?php echo nl2br($rwClaimantcvo['comments']);?>
            <br/>
            <br/>
			<h6>Recommendations</h6>
				<?php echo nl2br($rwClaimantcvo['recommendations']);?>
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
$selectCVO="SELECT * FROM service_providers WHERE type='Investigator' AND Claim_ID='$Claimant'";
$querysCVo=@mysqli_query($dbc,$selectCVO);
$numscol=@mysqli_num_rows($querysCVo);
$rwClaimantcvo=@mysqli_fetch_array($querysCVo,MYSQLI_ASSOC);

$added_by=$rwClaimantcvo['added_by'];

$selectCVOname="SELECT * FROM users WHERE username='$added_by'";
$querysCVoname=@mysqli_query($dbc,$selectCVOname);
$rwClaimantcvonam=@mysqli_fetch_array($querysCVoname,MYSQLI_ASSOC);
$types=$rwClaimantcvonam['access'];
$type='Investigator';

$selectDocuments="SELECT file_type,file_name,case_d FROM file_upload WHERE case_d='Investigator' AND Claim_id='$Claimant'";
$querysDocuments=@mysqli_query($dbc,$selectDocuments);

if($numscol > 0){
?>
<div class="panel-body">
    <div class="media">
        <div class="media-image pull-left">
            <img src="images/Investigator.jpg" alt="profile-picture">
            <div class="author-info">
                <strong><?php echo $rwClaimantcvonam['names'];?></strong><br>				 
                <?php echo $rwClaimantcvo['date_added'];?>
				
                <div class="badges">
                    <i class="fa fa-money text-warning"></i><?php echo ' Kshs '.number_format($rwClaimantcvo['amount'],2);?>

                </div>
            </div>
        </div>
        <div class="media-body">
			<b><?php if($types != $type){ echo $types.' updated claim on behalf of '.$type; }?></b><br><br>
            <h5><?php echo $rwClaimantcvo['type'];?></h5>
            <h6>Brief comments and findings</h6>
				<?php echo nl2br($rwClaimantcvo['comments']);?>
            <br/>
            <br/>
			<h6>Recommendations</h6>
				<?php echo nl2br($rwClaimantcvo['recommendations']);?>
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
$selectCVO="SELECT * FROM service_providers WHERE type='Loss Adjuster' AND Claim_ID='$Claimant'";
$querysCVo=@mysqli_query($dbc,$selectCVO);
$numscol=@mysqli_num_rows($querysCVo);
$rwClaimantcvo=@mysqli_fetch_array($querysCVo,MYSQLI_ASSOC);

$added_by=$rwClaimantcvo['added_by'];

$selectCVOname="SELECT * FROM users WHERE username='$added_by'";
$querysCVoname=@mysqli_query($dbc,$selectCVOname);
$rwClaimantcvonam=@mysqli_fetch_array($querysCVoname,MYSQLI_ASSOC);
$types=$rwClaimantcvonam['access'];
$type='Loss Adjuster';

$selectDocuments="SELECT file_type,file_name,case_d FROM file_upload WHERE case_d='Loss Adjuster' AND Claim_id='$Claimant'";
$querysDocuments=@mysqli_query($dbc,$selectDocuments);

if($numscol > 0){
?>
<div class="panel-body">
    <div class="media">
        <div class="media-image pull-left">
            <img src="images/Loss Adjuster.png" alt="profile-picture">
            <div class="author-info">
                <strong><?php echo $rwClaimantcvonam['names'];?></strong><br>
                <?php echo $rwClaimantcvo['date_added'];?>
                <div class="badges">
                    <i class="fa fa-money text-warning"></i><?php echo ' Kshs '.number_format($rwClaimantcvo['amount'],2);?>

                </div>
            </div>
        </div>
        <div class="media-body">
		<b><?php if($types != $type){ echo $types.' updated claim on behalf of '.$type; }?></b><br><br>
            <h5><?php echo $rwClaimantcvo['type'];?></h5>
            <h6>Brief comments and findings</h6>
				<?php echo nl2br($rwClaimantcvo['comments']);?>
            <br/>
            <br/>
			<h6>Recommendations</h6>
				<?php echo nl2br($rwClaimantcvo['recommendations']);?>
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
$selectCVO="SELECT * FROM service_providers WHERE type='Paravet' AND Claim_ID='$Claimant'";
$querysCVo=@mysqli_query($dbc,$selectCVO);
$numscol=@mysqli_num_rows($querysCVo);
$rwClaimantcvo=@mysqli_fetch_array($querysCVo,MYSQLI_ASSOC);

$added_by=$rwClaimantcvo['added_by'];

$selectCVOname="SELECT * FROM users WHERE username='$added_by'";
$querysCVoname=@mysqli_query($dbc,$selectCVOname);
$rwClaimantcvonam=@mysqli_fetch_array($querysCVoname,MYSQLI_ASSOC);
$types=$rwClaimantcvonam['access'];
$type='Paravet';

$selectDocuments="SELECT file_type,file_name,case_d FROM file_upload WHERE case_d='Paravet' AND Claim_id='$Claimant'";
$querysDocuments=@mysqli_query($dbc,$selectDocuments);

if($numscol > 0){
?>
<div class="panel-body">
    <div class="media">
        <div class="media-image pull-left">
            <img src="images/Paravet.png" alt="profile-picture">
            <div class="author-info">
                <strong><?php echo $rwClaimantcvonam['names'];?></strong><br>
                <?php echo $rwClaimantcvo['date_added'];?>
                <div class="badges">
                    <i class="fa fa-money text-warning"></i><?php echo ' Kshs '.number_format($rwClaimantcvo['amount'],2);?>

                </div>
            </div>
        </div>
        <div class="media-body">
		<b><?php if($types != $type){ echo $types.' updated claim on behalf of '.$type; }?></b><br><br>
            <h5><?php echo $rwClaimantcvo['type'];?></h5>
            <h6>Brief comments and findings</h6>
				<?php echo nl2br($rwClaimantcvo['comments']);?>
            <br/>
            <br/>
			<h6>Recommendations</h6>
				<?php echo nl2br($rwClaimantcvo['recommendations']);?>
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
$selectCVO="SELECT * FROM service_providers WHERE type='Doctor' AND Claim_ID='$Claimant'";
$querysCVo=@mysqli_query($dbc,$selectCVO);
$numscol=@mysqli_num_rows($querysCVo);
$rwClaimantcvo=@mysqli_fetch_array($querysCVo,MYSQLI_ASSOC);

$added_by=$rwClaimantcvo['added_by'];

$selectCVOname="SELECT * FROM users WHERE username='$added_by'";
$querysCVoname=@mysqli_query($dbc,$selectCVOname);
$rwClaimantcvonam=@mysqli_fetch_array($querysCVoname,MYSQLI_ASSOC);
$types=$rwClaimantcvonam['access'];
$type='Doctor';

$selectDocuments="SELECT file_type,file_name,case_d FROM file_upload WHERE case_d='Doctor' AND Claim_id='$Claimant'";
$querysDocuments=@mysqli_query($dbc,$selectDocuments);

if($numscol > 0){
?>
<div class="panel-body">
    <div class="media">
        <div class="media-image pull-left">
            <img src="images/Doctor.jpg" alt="profile-picture">
            <div class="author-info">
                <strong><?php echo $rwClaimantcvonam['names'];?></strong><br>
                <?php echo $rwClaimantcvo['date_added'];?>
                <div class="badges">
                    <i class="fa fa-money text-warning"></i><?php echo ' Kshs '.number_format($rwClaimantcvo['amount'],2);?>

                </div>
            </div>
        </div>
        <div class="media-body">
		<b><?php if($types != $type){ echo $types.' updated claim on behalf of '.$type; }?></b><br><br>
            <h5><?php echo $rwClaimantcvo['type'];?></h5>
            <h6>Brief comments and findings</h6>
				<?php echo nl2br($rwClaimantcvo['comments']);?>
            <br/>
            <br/>
			<h6>Recommendations</h6>
				<?php echo nl2br($rwClaimantcvo['recommendations']);?>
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
$selectCVO="SELECT * FROM service_providers WHERE type='Police Post' AND Claim_ID='$Claimant'";
$querysCVo=@mysqli_query($dbc,$selectCVO);
$numscol=@mysqli_num_rows($querysCVo);
$rwClaimantcvo=@mysqli_fetch_array($querysCVo,MYSQLI_ASSOC);

$added_by=$rwClaimantcvo['added_by'];

$selectCVOname="SELECT * FROM users WHERE username='$added_by'";
$querysCVoname=@mysqli_query($dbc,$selectCVOname);
$rwClaimantcvonam=@mysqli_fetch_array($querysCVoname,MYSQLI_ASSOC);
$types=$rwClaimantcvonam['access'];
$type='Police Post';

$selectDocuments="SELECT file_type,file_name,case_d FROM file_upload WHERE case_d='Police Post' AND Claim_id='$Claimant'";
$querysDocuments=@mysqli_query($dbc,$selectDocuments);

if($numscol > 0){
?>
<div class="panel-body">
    <div class="media">
        <div class="media-image pull-left">
            <img src="images/Police Post.png" alt="profile-picture">
            <div class="author-info">
                <strong><?php echo $rwClaimantcvonam['names'];?></strong><br>
                <?php echo $rwClaimantcvo['date_added'];?>
                <div class="badges">
                    <i class="fa fa-money text-warning"></i><?php echo ' Kshs '.number_format($rwClaimantcvo['amount'],2);?>
                </div>
            </div>
        </div>
        <div class="media-body">
		<b><?php if($types != $type){ echo $types.' updated claim on behalf of '.$type; }?></b><br><br>
            <h5><?php echo $rwClaimantcvo['type'];?></h5>
            <h6>Brief comments and findings</h6>
				<?php echo nl2br($rwClaimantcvo['comments']);?>
            <br/>
            <br/>
			<h6>Recommendations</h6>
				<?php echo nl2br($rwClaimantcvo['recommendations']);?>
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
$selectCVO="SELECT * FROM kws_report WHERE claimant='$Claimant'";
$querysCVo=@mysqli_query($dbc,$selectCVO);
$numscol=@mysqli_num_rows($querysCVo);
$rwClaimantcvo=@mysqli_fetch_array($querysCVo,MYSQLI_ASSOC);
$added_by=$rwClaimantcvo['ReportedBy'];

$selectCVOname="SELECT * FROM users WHERE username='$added_by'";
$querysCVoname=@mysqli_query($dbc,$selectCVOname);
$rwClaimantcvonam=@mysqli_fetch_array($querysCVoname,MYSQLI_ASSOC);
if($numscol > 0){
	
?>
<div class="panel-body">
    <div class="media">
        <div class="media-image pull-left">
            <img src="images/wildlife.png" alt="profile-picture">
            <div class="author-info">
                <strong><?php echo $rwClaimantcvonam['names'];?></strong><br>
                <?php echo $rwClaimantcvo['Date_of_loss'];?>
            </div>
        </div>
        <div class="media-body">
            <h5>KWS Report</h5>
            <h6>Identified Cause</h6>
				<?php echo nl2br($rwClaimantcvo['causes']);?>
            <br/>
            <br/>
			<h6>Details of Incident</h6>
				<?php echo nl2br($rwClaimantcvo['detailsofIncident']);?>
            <br/>
            <br/>
			<?php
				if($category=='Livestock'){
					?>
						<h6>Policy Type</h6>
							<?php echo nl2br($rwClaimantcvo['Policy_types2']);?>
						<br/>
							<?php echo nl2br($rwClaimantcvo['Policy_types1']);?>
						<br/>
			<?php
				}
				?>
        </div>
		<div class="row projects">
				<div class="col-lg-12">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="row">
                                    <div class="col-sm-2">
                                        <div class="project-label">Location</div>
                                        <small><?php echo $rwClaimantcvo['Locations'];?></small>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="project-label">Date and Time of Loss</div>
                                        <small><?php echo $rwClaimantcvo['Date_of_loss'];?></small>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="project-label">Scene GPS Coordinates</div>
                                        <small><?php echo $rwClaimantcvo['GPS_Coordiantes'];?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Wildlife</div>
                                        <small><?php echo $rwClaimantcvo['Wildlife_Causing_others'];?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Policy Type</div>
                                        <small><?php echo $rwClaimantcvo['policy_type'];?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Scene of Loss</div>
                                        <small><?php echo $rwClaimantcvo['scene_loss'];?></small>
                                    </div>
                                </div>
                            </div>                           
                        </div>
                    </div>
                </div>
            </div> 
			
    </div>
</div>
<?php
}

$selectCVO="SELECT * FROM incidentestimate WHERE Claim_ID='$Claimant'";
$querysCVo=@mysqli_query($dbc,$selectCVO);
$querysCVos=@mysqli_query($dbc,$selectCVO);
$numscol=@mysqli_num_rows($querysCVo);
$rwClaimantcvo=@mysqli_fetch_array($querysCVo,MYSQLI_ASSOC);
$added_by=$rwClaimantcvo['added_by'];

$selectCVOname="SELECT * FROM users WHERE username='$added_by'";
$querysCVoname=@mysqli_query($dbc,$selectCVOname);
$rwClaimantcvonam=@mysqli_fetch_array($querysCVoname,MYSQLI_ASSOC);
if($numscol > 0){	
?>
<div class="panel-body">
    <div class="media">
        <div class="media-image pull-left">
            <img src="images/brokers.jpg" alt="profile-picture">
            <div class="author-info">
                <strong><?php echo $rwClaimantcvonam['names'];?></strong><br>
                <?php echo $rwClaimantcvo['date_added'];?>
            </div>
        </div>
        <div class="media-body">
            <h5>Total <?php echo $category;?> Claim Estimate, per Incident</h5>            
            <br/>
			<?php
			if($category=='Injury'){
				//$link='EInjury';
				?>
				<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                   <thead>
                        <tr>
                            <th>Name</th>
                            <th>Funeral Amount</th>
                            <th>Medical Amount</th>
                            <th>TTD Amount</th>
                            <th>PTD Amount</th>
                            <th>Claimed Amount</th>
                        </tr>
                    </thead>
					<?php
						while($rw=@mysqli_fetch_array($querysCVos,MYSQLI_ASSOC)){
					?>
						<tr>
                            <th><?php echo $rw['name_of_Claimant'];?></th>
                            <th><?php echo 'Kshs '.number_format($rw['Funeral_amount'],2);?></th>
							<th><?php echo 'Kshs '.number_format($rw['medical_amount'],2);?></th>                            
                            <th><?php echo 'Kshs '.number_format($rw['ttd_amount'],2);?></th>
                            <th><?php echo 'Kshs '.number_format($rw['ptd_amount'],2);?></th>
                            <th><?php echo 'Kshs '.number_format($rw['claimed_amount'],2);?></th>
                        </tr>
					<?php
						}
					?>                          
                </table>
				<?php
			}elseif($category=='Death'){
				//$link='EDeath';
				?>
				<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                   <thead>
                        <tr>
                            <th>Name</th>
                            <th>Funeral Amount</th>
                            <th>Medical Amount</th>
                            <th>Death</th>
                            <th>Claimed Amount</th>
                        </tr>
                    </thead>
					<?php
						while($rw=@mysqli_fetch_array($querysCVos,MYSQLI_ASSOC)){
					?>
						<tr>
                            <th><?php echo $rw['name_of_Claimant'];?></th>
                            <th><?php echo 'Kshs '.number_format($rw['Funeral_amount'],2);?></th>
							<th><?php echo 'Kshs '.number_format($rw['medical_amount'],2);?></th>                            
                            <th><?php echo 'Kshs '.number_format($rw['death_amount'],2);?></th>
                            <th><?php echo 'Kshs '.number_format($rw['claimed_amount'],2);?></th>
                        </tr>
					<?php
						}
					?>                          
                </table>
				<?php
			}elseif($category=='Livestock'){
				//$link='ELivestock';
				?>
				<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                   <thead>
                       <tr>
                            <th>Claimant</th>
                            <th>Amount</th>
                            <th>Computed Loss</th>
                            <th>
								<table class="table-striped" width="100%">
									<tr>
										<th width=10%>Livestock</th>
										<th width=10%>TLU</th>
										<th width=10%>TLU amount</th>
										<th width=10%>Total Amount</th>
									</tr>
								</table>
							</th>                            
                        </tr>
                    </thead>
					<?php
						while($rw=@mysqli_fetch_array($querysCVos,MYSQLI_ASSOC)){
							$idIncidentEstimate=$rw['idIncidentEstimate'];
							
							$select="SELECT * FROM property_destroyed WHERE service_provider_ID='$idIncidentEstimate'";
							$querysIn=@mysqli_query($dbc,$select);
					?>
						<tr>
                            <th><?php echo $rw['name_of_Claimant'];?></th>
							<th><?php echo 'Kshs '.number_format($rw['claimed_amount'],2);?></th> 					
							<th><?php echo 'Kshs '.number_format($rw['lossamount'],2);?></th> 					
                            <th>
								<table class="table-striped" width="100%">
								<?php
								while($rwIn=@mysqli_fetch_array($querysIn,MYSQLI_ASSOC)){
									?>
									<tr>
										<th width=10%><?php echo $rwIn['Property_Destroyed'];?></th> 	
										<th width=10%><?php echo $rwIn['tlu'];?></th> 								
										<th width=10%><?php echo 'Kshs '.number_format($rwIn['tlu_amount'],2);?></th> 										
										<th width=10%><?php echo 'Kshs '.number_format($rwIn['Amount'],2);?></th>
									</tr>
								<?php
								}
								?>
								</table>
							</th>
                        </tr>
					<?php
						}
					?>                          
                </table>
				<?php
			}elseif($category=='Crop Damage'){
				//$link='ECDamage';
				?>
				<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                   <thead>
                        <tr>
                            <th>Claimant</th>
                            <th>Claimed Amount</th>
                            <th>Acreage</th>
                            <th>Standard Cost per Acre</th>
							<th>Computed Loss</th>  
                        </tr>
                    </thead>
					<?php
						while($rw=@mysqli_fetch_array($querysCVos,MYSQLI_ASSOC)){
					?>
						<tr>
                           <th><?php echo $rw['name_of_Claimant'];?></th>
							<th><?php echo 'Kshs '.number_format($rw['claimed_amount'],2);?></th> 					
							<th><?php echo $rw['acreage'];?></th> 					
							<th><?php echo 'Kshs '.number_format($rw['inputcost'],2);?></th> 					
							<th><?php echo 'Kshs '.number_format($rw['lossamount'],2);?></th> 
                        </tr>
					<?php
						}
					?>                          
                </table>
				<?php
			}elseif($category=='Property Damage'){
				//$link='EPDamage';
				?>
				<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                   <thead>
                        <th>Claimant</th>
                            <th>Amount</th>
                            <th>Computed Loss</th>
                            <th>
								<table  class="table-striped" width="100%">
									<tr>
										<th>Property</th>
										<th>Total Amount</th>
									</tr>
								</table>
							</th>  
                    </thead>
					<?php
						while($rw=@mysqli_fetch_array($querysCVos,MYSQLI_ASSOC)){
							$idIncidentEstimate=$rw['idIncidentEstimate'];
							
							$select="SELECT * FROM property_destroyed WHERE service_provider_ID='$idIncidentEstimate'";
							$querysIn=@mysqli_query($dbc,$select);
					?>
						<tr>
                           <th><?php echo $rw['name_of_Claimant'];?></th>
							<th><?php echo 'Kshs '.number_format($rw['claimed_amount'],2);?></th> 					
							<th><?php echo 'Kshs '.number_format($rw['lossamount'],2);?></th> 					
                            <th>
								<table class="table-striped" width="100%">
								<?php
								while($rwIn=@mysqli_fetch_array($querysIn,MYSQLI_ASSOC)){
									?>
									<tr>
										<th><?php echo $rwIn['Property_Destroyed'];?></th> 											
										<th><?php echo 'Kshs '.number_format($rwIn['Amount'],2);?></th>
									</tr>
								<?php
								}
								?>
								</table>
							</th>
                        </tr>
					<?php
						}
					?>                          
                </table>
				<?php
			}
			?>
        </div>			
    </div>
</div>
<?php
}

$selectCVO="SELECT * FROM individual_claimant WHERE claim_id='$Claimant'";
$querysCVo=@mysqli_query($dbc,$selectCVO);
$querysCVos=@mysqli_query($dbc,$selectCVO);
$numscol=@mysqli_num_rows($querysCVo);
$rwClaimantcvo=@mysqli_fetch_array($querysCVo,MYSQLI_ASSOC);
$added_by=$rwClaimantcvo['added_by'];

$selectCVOname="SELECT * FROM users WHERE username='$added_by'";
$querysCVoname=@mysqli_query($dbc,$selectCVOname);
$rwClaimantcvonam=@mysqli_fetch_array($querysCVoname,MYSQLI_ASSOC);
if($numscol > 0){	
?>
<div class="panel-body">
    <div class="media">
        <div class="media-image pull-left">
            <img src="images/brokers.jpg" alt="profile-picture">
            <div class="author-info">
                <strong><?php echo $rwClaimantcvonam['names'];?></strong><br>
                <?php echo $rwClaimantcvo['date_added'];?>
            </div>
        </div>
        <div class="media-body">
            <h5>Individual <?php echo $category;?> Claim Estimate Per Case</h5>            
            <br/>
			
				<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                   <thead>
                        <tr>
                            <th>Aggregate <?php echo $category;?> Claim Estimate (Excluding Fees and other claim Administration costs)</th>                           
                        </tr>
                    </thead>
					<?php
						while($rw=@mysqli_fetch_array($querysCVos,MYSQLI_ASSOC)){
					?>
						<tr>
                            <th><?php echo 'Kshs '.number_format($rw['claim_estimates'],2);?></th>                           
                        </tr>
					<?php
						}
					?>                          
                </table>
				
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