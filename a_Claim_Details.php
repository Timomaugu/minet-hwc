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
    <title>::: HWC Claim Estimates :::</title>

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
div.gallery, images {
  margin: 5px;
  border: 1px solid #ccc;
  float: left;
  width: 200px;
}

div.gallery:hover {
  border: 1px solid #777;
}

div.gallery img {
	height: 150px;
	width: 200px;
}

div.desc {
  padding: 15px;
  text-align: center;
}

.right {float:right}
</style>
</head>
<body class="fixed-navbar fixed-sidebar">

<div class="splash"> <div class="color-line"></div><div class="splash-title"><h1>State Department for Wildlife</h1><div class="spinner"> <div class="rect1"></div> <div class="rect2"></div> <div class="rect3"></div> <div class="rect4"></div> <div class="rect5"></div> </div> </div> </div>
<!--[if lt IE 7]>
<p class="alert alert-danger">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
<![endif]-->

<!-- Header -->

<?php require('header.php');?>
<?php require('leftmenu.php');

	$Claimants=@mysqli_real_escape_string($dbc,base64_decode($_REQUEST['case'])); 						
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
	
	$taskIdentity='TAS'.$Claimants;

	//include_once('file_download_pula.php');	
	
	$selectCla="SELECT * FROM claims WHERE idclaims='$Claimant'";
	$querysCla=@mysqli_query($dbc,$selectCla);
	$rwCla=@mysqli_fetch_array($querysCla,MYSQLI_ASSOC);
	$idusers=@$rwCla['cellphone'];
	$category=@$rwCla['category'];
	$policynumber=@$rwCla['policynumber'];
	$paid=@$rwCla['paid'];
	$dates=@date("Y", strtotime($rwCla['datereported']));
	
	$selectClaimant="SELECT idusers,sublocation,subcounty,county,phonenumber,id_no,occupation,names FROM users WHERE phonenumber='$idusers'";
	$querysClaimant=@mysqli_query($dbc,$selectClaimant);
	$numrowsClaimant=mysqli_num_rows($querysClaimant);
	$rwClaimant=@mysqli_fetch_array($querysClaimant,MYSQLI_ASSOC);
	$PrincipalMember=$rwClaimant['idusers'];
	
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
	<span class="pull-right"><a target='_blank' class="btn btn-success" href='<?php echo $links;?>'>Print</a></span>
    <span class="pull-right"><a class="btn btn-danger" href='change_c_status?case=<?php echo base64_encode($Claimant);?>'>Update Claim Status</a></span>
    <span class="f">Human Wildlife Conflict Compensation Scheme (HWCCS) Combined Insurance</span><br><br>
	<span class="f">Policy Year : <?php echo $dates; ?> </span><br>
    <span class="f">Claim Number : <?php echo $policynumber; ?></span><br>
    <span class="f">Claim Amount : <?php echo 'Ksh '. $paid; ?> </span><br> <!--Changed this--> <!--death_amount -->
	
	
</div>


<div class="panel-body">
    <div class="media">
        <div class="media-image pull-left">
            <img src="images/profile.jpg" alt="profile-picture">
            <div class="author-info">
                <strong><?php echo @$rwCla['Claimant'];?></strong><br>
                <?php echo @$rwCla['datereported'];?>
            </div>
        </div>
        <div class="media-body">
		
            <h5><?php echo @$rwCla['Claimant'];?></h5>
			
			<div class="row projects">
				<div class="col-lg-12">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="row">
                                    <div class="col-sm-2">
                                        <div class="project-label">Phone Number</div>
                                        <small><?php echo $rwCla['cellphone'];?></small>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="project-label">ID Number</div>
                                        <small><?php echo $rwCla['id_no'];?></small>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="project-label">Occupation</div>
                                        <small><?php echo $rwClaimant['occupation'];?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">County</div>
                                        <small><?php echo $rwCla['county'];?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Sub-county</div>
                                        <small><?php echo $rwCla['subcounty'];?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Exact Location</div>
                                        <small><?php echo $rwCla['exactlocation'];?></small>
                                    </div>
                                </div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<br>
			<div class="row projects">
				<div class="col-lg-12">
                    <div class="panel-body">
						<div class="row">
                            <div class="col-sm-12">		
								<div class="row">
                                    <div class="col-sm-2">
                                        <div class="project-label">Claim Identity</div>
                                        <small><?php if(empty($rwCla['claim_identity'])){echo "N/A";}else{echo $rwCla['claim_identity'];}?></small>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="project-label">Status</div>
                                        <small><?php if(empty($rwCla['verification_status'])){echo "N/A";}else{echo $rwCla['verification_status'];}?></small>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="project-label">Verification Comment</div>
                                        <small><?php if(empty($rwCla['verification_comment'])){echo "N/A";}else{echo $rwCla['verification_comment'];}?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Constituency</div>
                                        <small><?php if(empty($rwCla['claimant_constituency'])){echo "N/A";}else{echo $rwCla['claimant_constituency'];}?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Landamrk</div>
                                        <small><?php if(empty($rwCla['claimant_location_landmark'])){echo "N/A";}else{echo $rwCla['claimant_location_landmark'];}?></small>
                                    </div>
									
                                </div>
                            </div>                           
                        </div>
                    </div>
                </div>
			</div>
			</div>	
			<br>
			<h5>Next of Kin</h5>
			<br>			
			<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
				<thead>
				<tr>
					<th>Full Name</th>
					<th>Relationship</th>
					<th>Phone Number</th>
					<th>ID Number</th>
				</tr>
				</thead>
					<?php
						// Collapse repeated submissions for the same next of kin (same phone),
						// keeping the most recently inserted record. Mirrors Claim_Details.php.
						include_once("nok_display.php");
						$selectIncidents="SELECT n.* FROM next_of_keen n INNER JOIN (SELECT MAX(idnext_of_keen) AS keep_id FROM next_of_keen WHERE principal_member='$PrincipalMember' GROUP BY Phone_number) g ON n.idnext_of_keen=g.keep_id ORDER BY n.idnext_of_keen DESC";
						$querysIncidents=@mysqli_query($dbc,$selectIncidents);
						while($rw=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC)){								
					?>
				<tr>
					<th><?php if(empty($rw['name'])){echo "N/A";}else{echo $rw['name'];}?></th>
					<?php $nokFields = hwc_nok_display_fields($dbc, $Claimants, $rw); ?><th><?php echo $nokFields['relationship'] === '' ? 'N/A' : $nokFields['relationship']; ?></th>  
					<th><?php if(empty($rw['Phone_number'])){echo "N/A";}else{echo $rw['Phone_number'];}?></th>
					<th><?php echo $nokFields['id_no'] === '' ? 'N/A' : $nokFields['id_no']; ?></th>
				</tr>
					<?php
					}
					?>				  
			</table> 
			<br>
			<h5>Bank Details</h5>
			<br>			
			<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
				<thead>
				<tr>
					<th>Bank Name</th>
					<th>Account Name</th>
					<th>Account No</th>
					<th>Branch</th>
					<th>Swift Code</th>
					<th>Mpesa Number</th>
				</tr>
				</thead>
					<?php
						$select_bank_details="SELECT bank_name, account_no, branch, account_name, swift_code FROM bank_details WHERE claimant='$Claimants'";
						$querys_bank_details=@mysqli_query($dbc,$select_bank_details);
						$collected_mpesa_number = function_exists('hwc_collected_mpesa_number') ? hwc_collected_mpesa_number($dbc, $Claimants) : '';
						$bank_rows_shown = 0;
						while($rwClaimant_bank_details=@mysqli_fetch_array($querys_bank_details,MYSQLI_ASSOC)){ $bank_rows_shown++;								
					?>
				<tr>
				<?php
				echo'
					<td>'. $rwClaimant_bank_details['bank_name'].'</td>
					<td>'. $rwClaimant_bank_details['account_name'].'</td>
					<td>'. $rwClaimant_bank_details['account_no'].'</td>
					<td>'. $rwClaimant_bank_details['branch'].'</td>
					<td>'. $rwClaimant_bank_details['swift_code'].'</td>
					<td>'. htmlspecialchars($collected_mpesa_number).'</td>
				';?>
				</tr>
					<?php
					}
					if ($bank_rows_shown === 0 && $collected_mpesa_number !== '') {
						echo "<tr><td></td><td></td><td></td><td></td><td></td><td>" . htmlspecialchars($collected_mpesa_number) . "</td></tr>";
					}
					?>				  
			</table> 
			<?php
			$selectDocuments_Nok="SELECT type_of_file_uploaded,file_type,file_name,case_d FROM file_upload WHERE case_d='Next of Kin' AND Claim_id='$Claimant' LIMIT 4";
			$querysDocuments_Nok=@mysqli_query($dbc,$selectDocuments_Nok);
			
			?>
			<br/>			
			<?php		
			while($rwDocument=@mysqli_fetch_array($querysDocuments_Nok,MYSQLI_ASSOC)){			
				$type=strtolower($rwDocument['file_type']);
				$file_name=$rwDocument['file_name'];	
				$type_of_file_uploaded=$rwDocument['type_of_file_uploaded'];	
				
				if($type=='mp4' OR $type=='mpeg-4' OR $type=='mov'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/video.png" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='mp3'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/audio.png" alt="Images Files" width="100" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='jpg' OR $type=='png' OR $type=='jpeg' OR strtolower($type)=='image'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="Witness_Uploads/<?php echo $file_name;?>" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='docx' OR $type=='doc'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/word.png" alt="Images Files" width="100" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='pdf'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/pdf.png" alt="Images Files" width="50" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php					
				}else{
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/unknown.png" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}
			}	
			?>
    </div>
</div>
<?php
$selectCVO="SELECT * FROM service_providers WHERE (type='CVO' OR type='CVOS') AND Claim_ID='$Claimant'";
$querysCVo=@mysqli_query($dbc,$selectCVO);
$numscol=@mysqli_num_rows($querysCVo);
$rwClaimantcvo=@mysqli_fetch_array($querysCVo,MYSQLI_ASSOC);

$added_by=@$rwClaimantcvo['added_by'];

$selectCVOname="SELECT * FROM users WHERE username='$added_by'";
$querysCVoname=@mysqli_query($dbc,$selectCVOname);
$rwClaimantcvonam=@mysqli_fetch_array($querysCVoname,MYSQLI_ASSOC);
$types=@$rwClaimantcvonam['access'];
$type='CVO';

$selectDocuments="SELECT type_of_file_uploaded,file_type,file_name,case_d FROM file_upload WHERE case_d='CVO' AND Claim_id='$Claimant' LIMIT 4";
$querysDocuments=@mysqli_query($dbc,$selectDocuments);

if($numscol > 0){
?>
<div class="panel-body">
    <div class="media">
        <div class="media-image pull-left">
            <img src="images/cvo.jpg" alt="profile-picture">
            <div class="author-info">
                <strong><?php echo @$rwClaimantcvonam['names'];?></strong><br>
                <?php echo @$rwClaimantcvo['date_added'];?>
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
				$type=strtolower($rwDocument['file_type']);
				$file_name=$rwDocument['file_name'];	
				$type_of_file_uploaded=$rwDocument['type_of_file_uploaded'];	
				
				if($type=='mp4' OR $type=='mpeg-4' OR $type=='mov'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/video.png" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='mp3'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/audio.png" alt="Images Files" width="100" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='jpg' OR $type=='png' OR $type=='jpeg' OR strtolower($type)=='image'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="Witness_Uploads/<?php echo $file_name;?>" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='docx' OR $type=='doc'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/word.png" alt="Images Files" width="100" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='pdf'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/pdf.png" alt="Images Files" width="50" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php					
				}else{
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/unknown.png" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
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

$added_by=@$rwClaimantcvo['added_by'];

$selectCVOname="SELECT * FROM users WHERE username='$added_by'";
$querysCVoname=@mysqli_query($dbc,$selectCVOname);
$rwClaimantcvonam=@mysqli_fetch_array($querysCVoname,MYSQLI_ASSOC);
$types=@$rwClaimantcvonam['access'];
$type='Crop Assessor';

$selectDocuments="SELECT type_of_file_uploaded,file_type,file_name,case_d FROM file_upload WHERE case_d='Crop Assessor' AND Claim_id='$Claimant' LIMIT 4";
$querysDocuments=@mysqli_query($dbc,$selectDocuments);

if($numscol > 0){
?>
<div class="panel-body">
    <div class="media">	
        <div class="media-image pull-left">
		<h5><u>Crop Assessor</u></h5>
            <img src="images/croppng.png" alt="profile-picture">
            <div class="author-info">				
                <strong><?php echo @$rwClaimantcvonam['names'];?></strong><br>
                <?php echo @$rwClaimantcvo['date_added'];?>
                <div class="badges">
                   <i class="fa fa-money text-warning"></i><?php echo ' Kshs '.number_format(@$rwClaimantcvo['amount'],2);?>
                </div>
            </div>
        </div>
        <div class="media-body">
			<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
				<thead>
				<tr>
					<th>Data Source</th>
					<th>Owner Name</th>
					<th>ID Number</th>
					<th>Phone Number</th>
					<th>Date Added</th>				
				</tr>
				</thead>
					<?php
						$selectIncidents="SELECT d.* FROM damages d INNER JOIN (SELECT MAX(idlivestock_predation) AS keep_id FROM damages WHERE Claim_ID='$Claimant' AND type='Crop Assessor' GROUP BY owner_id_number) g ON d.idlivestock_predation=g.keep_id";
						$querysIncidents=@mysqli_query($dbc,$selectIncidents);
						while($rw=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC)){								
					?>
				<tr>
					<th><?php echo strtoupper($rw['added_by']);?></th>
					<th><?php echo $rw['owner_name'];?></th>
					<th><?php echo $rw['owner_id_number'];?></th>  
					<th><?php echo $rw['owner_phone_number'];?></th>
					<th><?php echo $rw['date_added'];?></th>
				</tr>
					<?php
					}
					?>			  
			</table>
		
		<!--
		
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
		-->
			<?php		
			while($rwDocument=@mysqli_fetch_array($querysDocuments,MYSQLI_ASSOC)){			
				$type=strtolower($rwDocument['file_type']);
				$file_name=$rwDocument['file_name'];	
				$type_of_file_uploaded=$rwDocument['type_of_file_uploaded'];	
				
				if($type=='mp4' OR $type=='mpeg-4' OR $type=='mov'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/video.png" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='mp3'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/audio.png" alt="Images Files" width="100" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='jpg' OR $type=='png' OR $type=='jpeg' OR strtolower($type)=='image'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="Witness_Uploads/<?php echo $file_name;?>" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='docx' OR $type=='doc'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/word.png" alt="Images Files" width="100" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='pdf'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/pdf.png" alt="Images Files" width="50" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php					
				}else{
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/unknown.png" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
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

$added_by=@$rwClaimantcvo['added_by'];

$selectCVOname="SELECT * FROM users WHERE username='$added_by'";
$querysCVoname=@mysqli_query($dbc,$selectCVOname);
$rwClaimantcvonam=@mysqli_fetch_array($querysCVoname,MYSQLI_ASSOC);
$types=@$rwClaimantcvonam['access'];
$type='Investigator';

$selectDocuments="SELECT type_of_file_uploaded,file_type,file_name,case_d FROM file_upload WHERE case_d='Investigator' AND Claim_id='$Claimant' LIMIT 4";
$querysDocuments=@mysqli_query($dbc,$selectDocuments);

if($numscol > 0){
?>
<div class="panel-body">
    <div class="media">
        <div class="media-image pull-left">
			<h5><u>Investigator</u></h5>
            <img src="images/Investigator.jpg" alt="profile-picture">
            <div class="author-info">
                <strong><?php echo @$rwClaimantcvonam['names'];?></strong><br>				 
                <?php echo @$rwClaimantcvo['date_added'];?>
				
                <div class="badges">
                    <i class="fa fa-money text-warning"></i><?php echo ' Kshs '.number_format(@$rwClaimantcvo['amount'],2);?>

                </div>
            </div>
        </div>		
        <div class="media-body">
			<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
				<thead>
				<tr>
					<th>Data Source</th>
					<th>Owner Name</th>
					<th>ID Number</th>
					<th>Phone Number</th>
					<th>Date Added</th>				
				</tr>
				</thead>
					<?php
						$selectIncidents="SELECT d.* FROM damages d INNER JOIN (SELECT MAX(idlivestock_predation) AS keep_id FROM damages WHERE Claim_ID='$Claimant' AND type='Investigator' GROUP BY owner_id_number) g ON d.idlivestock_predation=g.keep_id";
						$querysIncidents=@mysqli_query($dbc,$selectIncidents);
						while($rw=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC)){								
					?>
				<tr>
					<th><?php echo strtoupper($rw['added_by']);?></th>
					<th><?php echo $rw['owner_name'];?></th>
					<th><?php echo $rw['owner_id_number'];?></th>  
					<th><?php echo $rw['owner_phone_number'];?></th>
					<th><?php echo $rw['date_added'];?></th>
				</tr>
					<?php
					}
					?>			  
			</table>
		<!--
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
		-->
			<?php		
			while($rwDocument=@mysqli_fetch_array($querysDocuments,MYSQLI_ASSOC)){			
				$type=strtolower($rwDocument['file_type']);
				$file_name=$rwDocument['file_name'];	
				$type_of_file_uploaded=$rwDocument['type_of_file_uploaded'];	
				
				if($type=='mp4' OR $type=='mpeg-4' OR $type=='mov'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/video.png" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='mp3'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/audio.png" alt="Images Files" width="100" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='jpg' OR $type=='png' OR $type=='jpeg' OR strtolower($type)=='image'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="Witness_Uploads/<?php echo $file_name;?>" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='docx' OR $type=='doc'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/word.png" alt="Images Files" width="100" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='pdf'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/pdf.png" alt="Images Files" width="50" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php					
				}else{
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/unknown.png" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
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

$added_by=@$rwClaimantcvo['added_by'];

$selectCVOname="SELECT * FROM users WHERE username='$added_by'";
$querysCVoname=@mysqli_query($dbc,$selectCVOname);
$rwClaimantcvonam=@mysqli_fetch_array($querysCVoname,MYSQLI_ASSOC);
$types=@$rwClaimantcvonam['access'];
$type='Loss Adjuster';

$selectDocuments="SELECT type_of_file_uploaded,file_type,file_name,case_d FROM file_upload WHERE case_d='Loss Adjuster' AND Claim_id='$Claimant' LIMIT 4";
$querysDocuments=@mysqli_query($dbc,$selectDocuments);

if($numscol > 0){
?>
<div class="panel-body">
    <div class="media">
	<h5><u>Loss Adjuster</u></h5>
        <div class="media-image pull-left">
            <img src="images/Loss Adjuster.png" alt="profile-picture">
            <div class="author-info">
                <strong><?php echo @$rwClaimantcvonam['names'];?></strong><br>
                <?php echo @$rwClaimantcvo['date_added'];?>
                <div class="badges">
                    <i class="fa fa-money text-warning"></i><?php echo ' Kshs '.number_format(@$rwClaimantcvo['amount'],2);?>

                </div>
            </div>
        </div>
        <div class="media-body">
			<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
				<thead>
				<tr>
					<th>Data Source</th>
					<th>Owner Name</th>
					<th>ID Number</th>
					<th>Phone Number</th>
					<th>Date Added</th>				
				</tr>
				</thead>
					<?php
						$selectIncidents="SELECT d.* FROM damages d INNER JOIN (SELECT MAX(idlivestock_predation) AS keep_id FROM damages WHERE Claim_ID='$Claimant' AND type='Loss Adjuster' GROUP BY owner_id_number) g ON d.idlivestock_predation=g.keep_id";
						$querysIncidents=@mysqli_query($dbc,$selectIncidents);
						while($rw=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC)){								
					?>
				<tr>
					<th><?php echo strtoupper($rw['added_by']);?></th>
					<th><?php echo $rw['owner_name'];?></th>
					<th><?php echo $rw['owner_id_number'];?></th>  
					<th><?php echo $rw['owner_phone_number'];?></th>
					<th><?php echo $rw['date_added'];?></th>
				</tr>
					<?php
					}
					?>			  
			</table>
		<!--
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
		-->
			<?php		
			while($rwDocument=@mysqli_fetch_array($querysDocuments,MYSQLI_ASSOC)){			
				$type=strtolower($rwDocument['file_type']);
				$file_name=$rwDocument['file_name'];	
				$type_of_file_uploaded=$rwDocument['type_of_file_uploaded'];	
				
				if($type=='mp4' OR $type=='mpeg-4' OR $type=='mov'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/video.png" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='mp3'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/audio.png" alt="Images Files" width="100" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='jpg' OR $type=='png' OR $type=='jpeg' OR strtolower($type)=='image'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="Witness_Uploads/<?php echo $file_name;?>" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='docx' OR $type=='doc'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/word.png" alt="Images Files" width="100" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='pdf'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/pdf.png" alt="Images Files" width="50" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php					
				}else{
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/unknown.png" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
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

$added_by=@$rwClaimantcvo['added_by'];

$selectCVOname="SELECT * FROM users WHERE username='$added_by'";
$querysCVoname=@mysqli_query($dbc,$selectCVOname);
$rwClaimantcvonam=@mysqli_fetch_array($querysCVoname,MYSQLI_ASSOC);
$types=@$rwClaimantcvonam['access'];
$type='Paravet';

$selectDocuments="SELECT type_of_file_uploaded,file_type,file_name,case_d FROM file_upload WHERE case_d='Paravet' AND Claim_id='$Claimant' LIMIT 4";
$querysDocuments=@mysqli_query($dbc,$selectDocuments);

if($numscol > 0){
?>
<div class="panel-body">
    <div class="media">
        <div class="media-image pull-left">
		<h5><u>Paravet</u></h5>
            <img src="images/Paravet.png" alt="profile-picture">
            <div class="author-info">
                <strong><?php echo @$rwClaimantcvonam['names'];?></strong><br>
                <?php echo @$rwClaimantcvo['date_added'];?>
                <div class="badges">
                    <i class="fa fa-money text-warning"></i><?php echo ' Kshs '.number_format(@$rwClaimantcvo['amount'],2);?>

                </div>
            </div>
        </div>
        <div class="media-body">
			<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
				<thead>
				<tr>
					<th>Data Source</th>
					<th>Owner Name</th>
					<th>ID Number</th>
					<th>Phone Number</th>
					<th>Date Added</th>				
				</tr>
				</thead>
					<?php
						$selectIncidents="SELECT * FROM damages WHERE Claim_ID='$Claimant' AND type='Paravet'";
						$querysIncidents=@mysqli_query($dbc,$selectIncidents);
						while($rw=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC)){								
					?>
				<tr>
					<th><?php echo strtoupper($rw['added_by']);?></th>
					<th><?php echo $rw['owner_name'];?></th>
					<th><?php echo $rw['owner_id_number'];?></th>  
					<th><?php echo $rw['owner_phone_number'];?></th>
					<th><?php echo $rw['date_added'];?></th>
				</tr>
					<?php
					}
					?>			  
			</table>
		<!--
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
		-->
			<?php		
			while($rwDocument=@mysqli_fetch_array($querysDocuments,MYSQLI_ASSOC)){			
				$type=strtolower($rwDocument['file_type']);
				$file_name=$rwDocument['file_name'];	
				$type_of_file_uploaded=$rwDocument['type_of_file_uploaded'];	
				
				if($type=='mp4' OR $type=='mpeg-4' OR $type=='mov'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/video.png" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='mp3'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/audio.png" alt="Images Files" width="100" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='jpg' OR $type=='png' OR $type=='jpeg' OR strtolower($type)=='image'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="Witness_Uploads/<?php echo $file_name;?>" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='docx' OR $type=='doc'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/word.png" alt="Images Files" width="100" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='pdf'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/pdf.png" alt="Images Files" width="50" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php					
				}else{
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/unknown.png" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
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

$added_by=@$rwClaimantcvo['added_by'];

$selectCVOname="SELECT * FROM users WHERE username='$added_by'";
$querysCVoname=@mysqli_query($dbc,$selectCVOname);
$rwClaimantcvonam=@mysqli_fetch_array($querysCVoname,MYSQLI_ASSOC);
$types=@$rwClaimantcvonam['access'];
$type='Doctor';

$selectDocuments="SELECT type_of_file_uploaded,file_type,file_name,case_d FROM file_upload WHERE case_d='Doctor' AND Claim_id='$Claimant' LIMIT 4";
$querysDocuments=@mysqli_query($dbc,$selectDocuments);

if($numscol > 0){
?>
<div class="panel-body">
    <div class="media">
	<h5><u>Doctor</u></h5>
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
		<?php
		if(!empty($rwClaimantcvo['comments'])){
		?>
		<b><?php if($types != $type){ echo $types.' updated claim on behalf of '.$type; }?></b><br><br>
            <h5><?php echo $rwClaimantcvo['type'];?></h5>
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
		}else{
			?>
			<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
				<thead>
				<tr>
					<th>Data Source</th>
					<th>Comments</th>
					<th>Recommendations</th>
					<th>Reported By</th>
					<th>Phone Number</th>
					<th>Force Number</th>
					<th>Station</th>
					<th>Date Added</th>				
				</tr>
				</thead>
					<?php
						$selectIncidents="SELECT * FROM service_providers WHERE Claim_ID='$Claimant' AND type='Doctor'";
						$querysIncidents=@mysqli_query($dbc,$selectIncidents);
						while($rw=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC)){								
					?>
				<tr>
					<th><?php echo strtoupper($rw['added_by']);?></th>
					<th><?php echo $rw['comments'];?></th>
					<th><?php echo $rw['recommendations'];?></th>
					<th><?php echo $rw['name'];?></th>
					<th><?php echo $rw['phone_no'];?></th>  
					<th><?php echo $rw['force_number'];?></th>
					<th><?php echo $rw['station'];?></th>
					<th><?php echo $rw['date_added'];?></th>
				</tr>
					<?php
					}
					?>			  
			</table>
			<?php
		}
		while($rwDocument=@mysqli_fetch_array($querysDocuments,MYSQLI_ASSOC)){			
			$type=strtolower($rwDocument['file_type']);
			$file_name=$rwDocument['file_name'];	
			$type_of_file_uploaded=$rwDocument['type_of_file_uploaded'];	
				
				if($type=='mp4' OR $type=='mpeg-4' OR $type=='mov'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/video.png" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='mp3'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/audio.png" alt="Images Files" width="100" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='jpg' OR $type=='png' OR $type=='jpeg' OR strtolower($type)=='image'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="Witness_Uploads/<?php echo $file_name;?>" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='docx' OR $type=='doc'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/word.png" alt="Images Files" width="100" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='pdf'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/pdf.png" alt="Images Files" width="50" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php					
				}else{
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/unknown.png" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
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

$added_by=@$rwClaimantcvo['added_by'];

$selectCVOname="SELECT * FROM users WHERE username='$added_by'";
$querysCVoname=@mysqli_query($dbc,$selectCVOname);
$rwClaimantcvonam=@mysqli_fetch_array($querysCVoname,MYSQLI_ASSOC);
$types=@$rwClaimantcvonam['access'];
$type='Police Post';

$selectDocuments="SELECT type_of_file_uploaded,file_type,file_name,case_d FROM file_upload WHERE case_d='Police Post' AND Claim_id='$Claimant' LIMIT 4";
$querysDocuments=@mysqli_query($dbc,$selectDocuments);

if($numscol > 0){
?>
<div class="panel-body">
    <div class="media">
	<h5><u>Police Post</u></h5>
        <div class="media-image pull-left">
            <img src="images/Police Post.png" alt="profile-picture">
            <div class="author-info">
                <strong><?php echo @$rwClaimantcvonam['names'];?></strong><br>
                <?php echo @$rwClaimantcvo['date_added'];?>
                <div class="badges">
                    <i class="fa fa-money text-warning"></i><?php echo ' Kshs '.number_format($rwClaimantcvo['amount'],2);?>
                </div>
            </div>
        </div>
        <div class="media-body">
			<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
				<thead>
				<tr>
					<th>Data Source</th>
					<th>Comments</th>
					<th>Recommendations</th>
					<th>Reported By</th>
					<th>Phone Number</th>
					<th>Force Number</th>
					<th>Station</th>
					<th>Date Added</th>				
				</tr>
				</thead>
					<?php
						$selectIncidents="SELECT * FROM service_providers WHERE Claim_ID='$Claimant' AND type='Police Post'";
						$querysIncidents=@mysqli_query($dbc,$selectIncidents);
						while($rw=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC)){								
					?>
				<tr>
					<th><?php echo strtoupper($rw['added_by']);?></th>
					<th><?php echo $rw['comments'];?></th>
					<th><?php echo $rw['recommendations'];?></th>
					<th><?php echo $rw['name'];?></th>
					<th><?php echo $rw['phone_no'];?></th>  
					<th><?php echo $rw['force_number'];?></th>
					<th><?php echo $rw['station'];?></th>
					<th><?php echo $rw['date_added'];?></th>
				</tr>
					<?php
					}
					?>			  
			</table>
		<!--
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
		-->
			<?php		
			while($rwDocument=@mysqli_fetch_array($querysDocuments,MYSQLI_ASSOC)){			
				$type=strtolower($rwDocument['file_type']);
				$file_name=$rwDocument['file_name'];	
				$type_of_file_uploaded=$rwDocument['type_of_file_uploaded'];	
				
				if($type=='mp4' OR $type=='mpeg-4' OR $type=='mov'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/video.png" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='mp3'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/audio.png" alt="Images Files" width="100" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='jpg' OR $type=='png' OR $type=='jpeg' OR strtolower($type)=='image'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="Witness_Uploads/<?php echo $file_name;?>" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='docx' OR $type=='doc'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/word.png" alt="Images Files" width="100" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='pdf'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/pdf.png" alt="Images Files" width="50" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php					
				}else{
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/unknown.png" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}
			}	
			?>
        </div>
    </div>
</div>

<?php
}
$selectDocuments="SELECT type_of_file_uploaded,file_type,file_name,case_d,date_Uploaded FROM file_upload WHERE case_d='Witness Statement' AND Claim_id='$Claimant' LIMIT 4";
$querysDocuments=@mysqli_query($dbc,$selectDocuments);
$querysDocuments_dates=@mysqli_query($dbc,$selectDocuments);
$numscol=@mysqli_num_rows($querysDocuments);
$rwClaimantcvo=@mysqli_fetch_array($querysDocuments_dates,MYSQLI_ASSOC);

if($numscol > 0){
?>
<div class="panel-body">
    <div class="media">
	<h5><u>Witness Statements</u></h5>
        <div class="media-image pull-left">
            <img src="images/witness.png" alt="profile-picture">
            <div class="author-info">
                <strong></strong><br>
                <?php echo @$rwClaimantcvo['date_Uploaded'];?>
               
            </div>
        </div>
        <div class="media-body">			
			<?php		
			while($rwDocument=@mysqli_fetch_array($querysDocuments,MYSQLI_ASSOC)){			
				$type=strtolower($rwDocument['file_type']);
				$file_name=$rwDocument['file_name'];	
				$type_of_file_uploaded=$rwDocument['type_of_file_uploaded'];	
				
				if($type=='mp4' OR $type=='mpeg-4' OR $type=='mov'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/video.png" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='mp3'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/audio.png" alt="Images Files" width="100" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='jpg' OR $type=='png' OR $type=='jpeg' OR strtolower($type)=='image'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="Witness_Uploads/<?php echo $file_name;?>" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='docx' OR $type=='doc'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/word.png" alt="Images Files" width="100" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='pdf'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/pdf.png" alt="Images Files" width="50" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php					
				}else{
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/unknown.png" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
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
<div class="panel-body">
    <div class="media">
	<h5><u>Additionals</u></h5>
        <div class="media-image pull-left">
			<?php
			if($category=='Livestock'){
				?>
					<img src="images/wildlife.png" alt="profile-picture">
				<?php
			}elseif($category=='Injury'){
				?>
					<img src="images/Doctor.jpg" alt="profile-picture">
				<?php
			}elseif($category=='Death'){
				?>
					<img src="images/close.png" alt="profile-picture">
				<?php
			}elseif($category=='Crop Damage'){
				?>
					<img src="images/croppng.png" alt="profile-picture">
				<?php
			}elseif($category=='Property Damage'){
				?>
					<img src="images/Investigator.jpg" alt="profile-picture">
				<?php
			}else{
				?>
					<img src="images/wildlife.png" alt="profile-picture">
				<?php
			}
            ?>
            <div class="author-info">
                <strong><?php echo @$category;?></strong><br>
            </div>
        </div>
        <div class="media-body">
			<?php
			if($category=='Livestock'){
				
				$selectIncidents="SELECT * FROM damages WHERE Claim_ID='$Claimant' AND type='Paravet'";
				$querysIncidents=@mysqli_query($dbc,$selectIncidents);
				$rw_livestock=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC);
			?>
			<div class="row projects">
				<div class="col-lg-12">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="row">
                                    <div class="col-sm-2">
                                        <div class="project-label">Incidence GPS</div>
                                        <small><?php if(empty($rw_livestock['livestock_incident_gps_location'])){echo "N/A";}else{echo $rw_livestock['livestock_incident_gps_location'];}?></small>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="project-label">Species Responsible</div>
                                        <small><?php if(empty($rw_livestock['livestock_species_responsible'])){echo "N/A";}else{echo $rw_livestock['livestock_species_responsible'];}?></small>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="project-label">Time of Occurrence</div>
                                        <small><?php if(empty($rw_livestock['livestock_date_time_of_occurrence'])){echo "N/A";}else{echo $rw_livestock['livestock_date_time_of_occurrence'];}?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Area Description</div>
                                        <small><?php if(empty($rw_livestock['livestock_area_description'])){echo "N/A";}else{echo $rw_livestock['livestock_area_description'];}?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Livestock Species</div>
                                        <small><?php if(empty($rw_livestock['livestock_livestock_species'])){echo "N/A";}else{echo $rw_livestock['livestock_livestock_species'];}?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Number involved</div>
                                        <small><?php if(empty($rw_livestock['livestock_number_of_livestock_involved'])){echo "N/A";}else{echo $rw_livestock['livestock_number_of_livestock_involved'];}?></small>
                                    </div>
                                </div>
                            </div>  
							<br>
							<br>
							<div class="col-sm-12">
                                <div class="row">
                                    <div class="col-sm-2">
                                        <div class="project-label">Identification</div>
                                        <small><?php if(empty($rw_livestock['livestock_animal_identification_details'])){echo "N/A";}else{echo $rw_livestock['livestock_animal_identification_details'];}?></small>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="project-label">Animal Age Breed</div>
                                        <small><?php if(empty($rw_livestock['livestock_animal_age_sex_breed'])){echo "N/A";}else{echo $rw_livestock['livestock_animal_age_sex_breed'];}?></small>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="project-label">Occurence Description</div>
                                        <small><?php if(empty($rw_livestock['livestock_occurance_description'])){echo "N/A";}else{echo $rw_livestock['livestock_occurance_description'];}?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Predator Description</div>
                                        <small><?php if(empty($rw_livestock['livestock_predator_description'])){echo "N/A";}else{echo $rw_livestock['livestock_predator_description'];}?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Estimated Monetary</div>
                                        <small><?php if(empty($rw_livestock['livestock_estimated_monetary_value'])){echo "N/A";}else{echo $rw_livestock['livestock_estimated_monetary_value'];}?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Animal Description</div>
                                        <small><?php if(empty($rw_livestock['livestock_injured_or_surviving_animal_description'])){echo "N/A";}else{echo $rw_livestock['livestock_injured_or_surviving_animal_description'];}?></small>
                                    </div>
                                </div>
                            </div>
							<br>
							<br>
							<div class="col-sm-12">
                                <div class="row">
                                    <div class="col-sm-2">
                                        <div class="project-label">Salvageable Items</div>
                                        <small><?php if(empty($rw_livestock['livestock_salvageable_items'])){echo "N/A";}else{echo $rw_livestock['livestock_salvageable_items'];}?></small>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="project-label">Weather Conditions</div>
                                        <small><?php if(empty($rw_livestock['livestock_weather_conditions'])){echo "N/A";}else{echo $rw_livestock['livestock_weather_conditions'];}?></small>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="project-label">Health Conditions</div>
                                        <small><?php if(empty($rw_livestock['livestock_animal_health_conditions'])){echo "N/A";}else{echo $rw_livestock['livestock_animal_health_conditions'];}?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Security Measures Description</div>
                                        <small><?php if(empty($rw_livestock['livestock_security_measures_description'])){echo "N/A";}else{echo $rw_livestock['livestock_security_measures_description'];}?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Security Measures Files</div>
                                        <small><?php if(empty($rw_livestock['livestock_security_measures_files'])){echo "N/A";}else{echo $rw_livestock['livestock_security_measures_files'];}?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Chronological Events</div>
                                        <small><?php if(empty($rw_livestock['livestock_chronological_events'])){echo "N/A";}else{echo $rw_livestock['livestock_chronological_events'];}?></small>
                                    </div>
                                </div>
                            </div> 
 							
                        </div>
                    </div>
                </div>
            </div> 
			
			<?php
			}elseif($category=='Crop Damage'){
				
				$selectIncidents="SELECT d.* FROM damages d INNER JOIN (SELECT MAX(idlivestock_predation) AS keep_id FROM damages WHERE Claim_ID='$Claimant' AND type='Crop Assessor' GROUP BY owner_id_number) g ON d.idlivestock_predation=g.keep_id";
				$querysIncidents=@mysqli_query($dbc,$selectIncidents);
				$rw_livestock=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC);
			?>
			<div class="row projects">
				<div class="col-lg-12">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="row">
                                    <div class="col-sm-2">
                                        <div class="project-label">CVO Comments</div>
                                        <small><?php if(empty($rw_livestock['cvo_comments'])){echo "N/A";}else{echo $rw_livestock['cvo_comments'];}?></small>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="project-label">Pest/Disease Responsible</div>
                                        <small><?php if(empty($rw_livestock['damage_disease_or_pests'])){echo "N/A";}else{echo $rw_livestock['damage_disease_or_pests'];}?></small>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="project-label">Salvageable Items</div>
                                        <small><?php if(empty($rw_livestock['livestock_salvageable_items'])){echo "N/A";}else{echo $rw_livestock['livestock_salvageable_items'];}?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Mitigation Efforts</div>
                                        <small><?php if(empty($rw_livestock['mitigation_efforts'])){echo "N/A";}else{echo $rw_livestock['mitigation_efforts'];}?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Weather Conditions</div>
                                        <small><?php if(empty($rw_livestock['livestock_weather_conditions'])){echo "N/A";}else{echo $rw_livestock['livestock_weather_conditions'];}?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Species Responsible</div>
                                        <small><?php if(empty($rw_livestock['livestock_species_responsible'])){echo "N/A";}else{echo $rw_livestock['livestock_species_responsible'];}?></small>
                                    </div>
                                </div>
                            </div>  
							<br>
							<br>
							<div class="col-sm-12">
                                <div class="row">
                                    <div class="col-sm-2">
                                        <div class="project-label">Estimated Value per Acre</div>
                                        <small><?php if(empty($rw_livestock['estimated_value_per_acre'])){echo "N/A";}else{echo $rw_livestock['estimated_value_per_acre'];}?></small>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="project-label">% loss</div>
                                        <small><?php if(empty($rw_livestock['percentage_of_loss'])){echo "N/A";}else{echo $rw_livestock['percentage_of_loss'];}?></small>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="project-label">Occurence Date and Time</div>
                                        <small><?php if(empty($rw_livestock['livestock_date_time_of_occurrence'])){echo "N/A";}else{echo $rw_livestock['livestock_date_time_of_occurrence'];}?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Predator Description</div>
                                        <small><?php if(empty($rw_livestock['livestock_predator_description'])){echo "N/A";}else{echo $rw_livestock['livestock_predator_description'];}?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Estimated Monetary</div>
                                        <small><?php if(empty($rw_livestock['livestock_estimated_monetary_value'])){echo "N/A";}else{echo $rw_livestock['livestock_estimated_monetary_value'];}?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">Caltivation Practices</div>
                                        <small><?php if(empty($rw_livestock['caltivation_practices'])){echo "N/A";}else{echo $rw_livestock['caltivation_practices'];}?></small>
                                    </div>
                                </div>
                            </div>
							<br>
							<br>
							<div class="col-sm-12">
                                <div class="row">
                                    <div class="col-sm-2">
                                        <div class="project-label">Estimated Quantity</div>
                                        <small><?php if(empty($rw_livestock['estimated_quantity_per_acre'])){echo "N/A";}else{echo $rw_livestock['estimated_quantity_per_acre'];}?></small>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="project-label">Damage By</div>
                                        <small><?php if(empty($rw_livestock['was_caused_by_disease_or_pests'])){echo "N/A";}else{echo $rw_livestock['was_caused_by_disease_or_pests'];}?></small>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="project-label">GPS Location</div>
                                        <small><?php if(empty($rw_livestock['gps_location_accuracy'])){echo "N/A";}else{echo $rw_livestock['gps_location_accuracy'];}?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">GPS Altitude</div>
                                        <small><?php if(empty($rw_livestock['gps_location_altitude'])){echo "N/A";}else{echo $rw_livestock['gps_location_altitude'];}?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">GPS Latitude</div>
                                        <small><?php if(empty($rw_livestock['gps_location_latitude'])){echo "N/A";}else{echo $rw_livestock['gps_location_latitude'];}?></small>
                                    </div>
									<div class="col-sm-2">
                                        <div class="project-label">GPS Longitude</div>
                                        <small><?php if(empty($rw_livestock['gps_location_longitude'])){echo "N/A";}else{echo $rw_livestock['gps_location_longitude'];}?></small>
                                    </div>
                                </div>
                            </div>  							
                        </div>
                    </div>
                </div>
            </div> 
			<?php
			}elseif($category=='Property Damage'){
				
				$selectIncidents="SELECT d.* FROM damages d INNER JOIN (SELECT MAX(idlivestock_predation) AS keep_id FROM damages WHERE Claim_ID='$Claimant' AND type='Investigator' GROUP BY owner_id_number) g ON d.idlivestock_predation=g.keep_id";
				$querysIncidents=@mysqli_query($dbc,$selectIncidents);
				$rw_livestock=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC);
			?>
			<div class="row projects">
				<div class="col-lg-12">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="row">
                                    <div class="col-sm-3">
                                        <div class="project-label">Chronological Events</div>
                                        <small><?php if(empty($rw_livestock['livestock_chronological_events'])){echo "N/A";}else{echo $rw_livestock['livestock_chronological_events'];}?></small>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="project-label">Preditor Description</div>
                                        <small><?php if(empty($rw_livestock['livestock_predator_description'])){echo "N/A";}else{echo $rw_livestock['livestock_predator_description'];}?></small>
                                    </div>
									<div class="col-sm-3">
                                        <div class="project-label">Damage Description</div>
                                        <small><?php if(empty($rw_livestock['description_of_damage'])){echo "N/A";}else{echo $rw_livestock['description_of_damage'];}?></small>
                                    </div>
									<div class="col-sm-3">
                                        <div class="project-label">Description</div>
                                        <small><?php if(empty($rw_livestock['description_of_property'])){echo "N/A";}else{echo $rw_livestock['description_of_property'];}?></small>
                                    </div>
									
                                </div>
                            </div>  
							<br>
							<br>
							<div class="col-sm-12">
                                <div class="row">
									<div class="col-sm-3">
                                        <div class="project-label">Species Responsible</div>
                                        <small><?php if(empty($rw_livestock['livestock_species_responsible'])){echo "N/A";}else{echo $rw_livestock['livestock_species_responsible'];}?></small>
                                    </div>
									<div class="col-sm-3">
                                        <div class="project-label">Occurence Date and Time</div>
                                        <small><?php if(empty($rw_livestock['livestock_date_time_of_occurrence'])){echo "N/A";}else{echo $rw_livestock['livestock_date_time_of_occurrence'];}?></small>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="project-label">Estimated Monetary Value</div>
                                        <small><?php if(empty($rw_livestock['livestock_estimated_monetary_value'])){echo "N/A";}else{echo $rw_livestock['livestock_estimated_monetary_value'];}?></small>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="project-label">Estimated Repair Cost</div>
                                        <small><?php if(empty($rw_livestock['estimated_cost_of_repair'])){echo "N/A";}else{echo $rw_livestock['estimated_cost_of_repair'];}?></small>
                                    </div>
									
                                </div>
                            </div>
							<br>
							<br>
							<div class="col-sm-12">
                                <div class="row">
                                    <div class="col-sm-3">
                                        <div class="project-label">GPS Location</div>
                                        <small><?php if(empty($rw_livestock['livestock_incident_gps_location'])){echo "N/A";}else{echo $rw_livestock['livestock_incident_gps_location'];}?></small>
                                    </div>
									<div class="col-sm-3">
                                        <div class="project-label">Weather Conditions</div>
                                        <small><?php if(empty($rw_livestock['livestock_weather_conditions'])){echo "N/A";}else{echo $rw_livestock['livestock_weather_conditions'];}?></small>
                                    </div>
									<div class="col-sm-3">
                                        <div class="project-label">Security Measures Files</div>
                                        <small><?php if(empty($rw_livestock['livestock_security_measures_files'])){echo "N/A";}else{echo $rw_livestock['livestock_security_measures_files'];}?></small>
                                    </div>
									<div class="col-sm-3">
                                        <div class="project-label">Mitigation Efforts</div>
                                        <small><?php if(empty($rw_livestock['mitigation_efforts'])){echo "N/A";}else{echo $rw_livestock['mitigation_efforts'];}?></small>
                                    </div>
                                </div>
                            </div>  							
                        </div>
                    </div>
                </div>
            </div> 
			<?php
			}
			?>
		</div>
    </div>
</div>

<?php
$selectCVO="SELECT * FROM kws_report WHERE claimant='$Claimant'";
$querysCVo=@mysqli_query($dbc,$selectCVO);
$numscol=@mysqli_num_rows($querysCVo);
$rwClaimantcvo=@mysqli_fetch_array($querysCVo,MYSQLI_ASSOC);
$added_by=@$rwClaimantcvo['ReportedBy'];

$selectCVOname="SELECT * FROM users WHERE username='$added_by'";
$querysCVoname=@mysqli_query($dbc,$selectCVOname);
$rwClaimantcvonam=@mysqli_fetch_array($querysCVoname,MYSQLI_ASSOC);
if($numscol > 0){
	
?>
<div class="panel-body">
    <div class="media">
	<h5><u>KWS Report</u></h5>
        <div class="media-image pull-left">
            <img src="images/wildlife.png" alt="profile-picture">
            <div class="author-info">
                <strong><?php echo @$rwClaimantcvonam['names'];?></strong><br>
                <?php echo @$rwClaimantcvo['Date_of_loss'];?>
            </div>
        </div>
        <div class="media-body">
			<h6><b>KWS Station : </b><?php echo nl2br($rwClaimantcvo['kws_station']);?></h6>				
            
			<h6><b>Identification : </b><?php echo nl2br($rwClaimantcvo['kws_force_number']);?>
				
            <h6><b>Identified Cause : </b><?php echo nl2br($rwClaimantcvo['causes']);?></h6>
				
			<h6><b>Details of Incident : </b><?php echo nl2br($rwClaimantcvo['detailsofIncident']);?></h6>
			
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
$added_by=@$rwClaimantcvo['added_by'];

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
$added_by=@$rwClaimantcvo['added_by'];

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
$select_kws="SELECT * FROM kws_form_report WHERE claim_id='$Claimant' ";
$querys_kws=@mysqli_query($dbc,$select_kws);
$nums_kws=@mysqli_num_rows($querys_kws);

if($nums_kws > 0){	

$rwClaimantcvo=@mysqli_fetch_array($querys_kws,MYSQLI_ASSOC);
$added_by=@$rwClaimantcvo['added_by'];

$selectCVOname="SELECT * FROM users WHERE username='$added_by'";
$querysCVoname=@mysqli_query($dbc,$selectCVOname);
$rwClaimantcvonam=@mysqli_fetch_array($querysCVoname,MYSQLI_ASSOC);

?>
<div class="panel-body">
    <div class="media">
        <div class="media-image pull-left">
            <img src="images/lists.png" alt="profile-picture">
            <div class="author-info">
                <strong><?php echo $rwClaimantcvonam['names'];?></strong><br>
                <?php echo $rwClaimantcvo['date_added'];?>
            </div>
        </div>
        <div class="media-body">
            <h5>KWS REPORTING </h5>       
			<?php
			if(strtolower($category)=='death' OR strtolower($category)=='injury'){
				?>
				<br>
				<span><b><u>CLAIMANT DETAILS</u></b></span>				
				<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                   <thead>
						<tr>
                            <th colspan="2">STATION</th>  
                            <td colspan="3"><?php echo $rwClaimantcvo['station_name'].' OB No : '.$rwClaimantcvo['ob_no'];?></td>  
						</tr>
                        <tr>

                            <th colspan="2"><?php if (strtolower($category)=='injury'){echo "NAME OF INJURED"; }else{echo "NAME OF DECEASED";}?></th>  

                            <td colspan="3"><?php echo $rwClaimantcvo['claimant_f_name'].' '.$rwClaimantcvo['claimant_middle'].' '.$rwClaimantcvo['claimant_surname'];?></td>  
						</tr>
						<tr>
                            <th>ID NUMBER</th>
							<th>ADDRESS</th>  							
                            <th>TEL. NUMBER</th> 
							<th>GENDER</th> 
							<th>AGE</th> 
						</tr>
						<tr>
                            <td><?php echo $rwClaimantcvo['claimant_id_no'];?></td>  
                            <td><?php echo $rwClaimantcvo['claimant_post_address'].', '.$rwClaimantcvo['claimant_postal_code'];?></td>  
                            <td><?php echo $rwClaimantcvo['tel_claimant'];?></td>
                            <td><?php echo $rwClaimantcvo['gender'];?></td>  
                            <td><?php echo $rwClaimantcvo['age'];?></td>  
						</tr>
						
						<tr>
                            <th colspan="2">NEXT OF KIN</th>  
                            <td colspan="3"><?php echo $rwClaimantcvo['next_of_kin_data'];?></td>  
						</tr>
						<tr>
                            <th>ID NUMBER</th>
							<th>ADDRESS</th>  							
                            <th>TEL. NUMBER</th> 
							<th colspan="3">RELATIONSHIP TO DECEASED</th> 
						</tr>
						<tr>
                            <td><?php echo $rwClaimantcvo['id_no'];?></td>  
                            <td><?php echo $rwClaimantcvo['address'];?></td>  
                            <td><?php echo $rwClaimantcvo['tel_phone'];?></td>
                            <td colspan="3"><?php echo $rwClaimantcvo['relationship_to'];?></td>  
						</tr>
                    </thead>
				</table>
				<span><b><u>PLACE OF RESIDENCE</u></b></span>				
				<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                   <thead>
						<tr>
                            <th colspan="2">ADDRESS</th>  
                            <td colspan="3"><?php echo $rwClaimantcvo['residence_postal_code'].', '.$rwClaimantcvo['residence_Address'];?></td>  
						</tr>
                        <tr>
                            <th colspan="2">ASSISSTANT CHIEF</th>  
                            <td colspan="3"><?php echo $rwClaimantcvo['ass_chief'];?></td>  
						</tr>
						<tr>
                            <th>LOCATION</th>
							<th>CHIEF</th>  							
                            <th>DIVISION</th> 
							<th>COUNTY</th> 
							<th>CONSTITUENCY</th> 
						</tr>
						<tr>
                            <td><?php echo $rwClaimantcvo['Location'];?></td>  
                            <td><?php echo $rwClaimantcvo['Chief'];?></td>  
                            <td><?php echo $rwClaimantcvo['Division'];?></td>
                            <td><?php echo $rwClaimantcvo['County'];?></td>  
                            <td><?php echo $rwClaimantcvo['Constituency'];?></td>  
						</tr>
                    </thead>
				</table>
				<span><b><u>PARTICULARS OF <?php echo strtoupper($category); ?></u></b></span>	
				<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                   <thead>
						<tr>
                            <th colspan="2">PLACE OF <?php echo strtoupper($category); ?></th>  
                            <td colspan="3"><?php echo '<b>Location : </b>'.$rwClaimantcvo['plac_of_occ_loc'].'. <b>GPS Coordinates : </b>'.$rwClaimantcvo['plac_of_occ_gps'];?></td>  
						</tr>
                        <tr>
                            <th colspan="2">DATE & TIME </th>  
                            <td colspan="3"><?php echo $rwClaimantcvo['o_date'].' : '.$rwClaimantcvo['o_time'];?></td>  
						</tr>
						<tr>
                            <th>CIRCUMSTANCES OF <?php echo strtoupper($category); ?></th>  
                            <td colspan="4"><?php echo nl2br($rwClaimantcvo['circumstances']);?></td>  
						</tr>
						<tr>
                            <th>ANIMAL RESPONSIBLE FOR <?php echo strtoupper($category); ?></th>  
                            <td colspan="4"><?php echo nl2br($rwClaimantcvo['animal_responsible']);?></td>  
						</tr>
                    </thead>
				</table>
				<span><b><u>KWS WARDEN</u></b></span>	
				<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                   <thead>
						<tr>
                            <th>COMMENT BY KWS WARDEN</th>  
                            <td colspan="4"><?php echo nl2br($rwClaimantcvo['comments']);?></td>  
						</tr>						
						<tr>
                            <th colspan="2">NAME</th>  
							<th>DESIGNATION</th>  
							<th>DATE</th> 
						</tr>
                        <tr>                             
                            <td colspan="2"><?php echo $rwClaimantcvo['warden_name'];?></td>  
                            <td><?php echo $rwClaimantcvo['Designtation'];?></td>  
                            <td><?php echo $rwClaimantcvo['date_added'];?></td>  
						</tr>
                    </thead>
				</table>
               
				<?php
			}elseif(strtolower($category)=='crop damage' OR strtolower($category)=='livestock' OR strtolower($category)=='property damage'){
				?>
				<br>
				<span><b><u>CLAIMANT DETAILS</u></b></span>				
				<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                   <thead>
						<tr>
                            <th colspan="2">STATION</th>  
                            <td colspan="3"><?php echo $rwClaimantcvo['station_name'].' OB No : '.$rwClaimantcvo['ob_no'];?></td>  
						</tr>
                        <tr>
                            <th colspan="2">NAME OF AFFECTED</th>  
                            <td colspan="3"><?php echo $rwClaimantcvo['claimant_f_name'].' '.$rwClaimantcvo['claimant_middle'].' '.$rwClaimantcvo['claimant_surname'];?></td>  
						</tr>
						<tr>
                            <th>ID NUMBER</th>
							<th>ADDRESS</th>  							
                            <th>TEL. NUMBER</th> 
							<th>GENDER</th> 
							<th>AGE</th> 
						</tr>
						<tr>
                            <td><?php echo $rwClaimantcvo['claimant_id_no'];?></td>  
                            <td><?php echo $rwClaimantcvo['claimant_post_address'].', '.$rwClaimantcvo['claimant_postal_code'];?></td>  
                            <td><?php echo $rwClaimantcvo['tel_claimant'];?></td>
                            <td><?php echo $rwClaimantcvo['gender'];?></td>  
                            <td><?php echo $rwClaimantcvo['age'];?></td>  
						</tr>
						
						<tr>
                            <th colspan="2">NEXT OF KIN</th>  
                            <td colspan="3"><?php echo $rwClaimantcvo['next_of_kin_data'];?></td>  
						</tr>
						<tr>
                            <th>ID NUMBER</th>
							<th>ADDRESS</th>  							
                            <th>TEL. NUMBER</th> 
							<th>COUNTY</th> 
							<th>SUB-COUNTY</th> 
						</tr>
						<tr>
                            <td><?php echo $rwClaimantcvo['id_no'];?></td>  
                            <td><?php echo $rwClaimantcvo['address'];?></td>  
                            <td><?php echo $rwClaimantcvo['tel_phone'];?></td>
                            <td><?php echo $rwClaimantcvo['County'];?></td>  
                            <td><?php echo $rwClaimantcvo['SubCounty'];?></td>  
						</tr>
						
						<tr>
                            <th>WARD</th>
							<th>VILLAGE</th>  							
                            <th>CONSTITUENCY</th> 
							<th colspan="2">OWNERSHIP STATUS OF THE LAND</th> 
						</tr>
						<tr>
                            <td><?php echo $rwClaimantcvo['ward'];?></td>  
                            <td><?php echo $rwClaimantcvo['village'];?></td>  
                            <td><?php echo $rwClaimantcvo['Constituency'];?></td>
                            <td colspan="2"><?php echo $rwClaimantcvo['land_ownership'];?></td>  
						</tr>						
                    </thead>					
				</table>
				<?php
				if(strtolower($category)=='crop damage'){						
				?>
				<span><b><u>CROP DESTRUCTION</u></b></span>
				<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                   <thead>
						<tr>
                            <th colspan="2">CROP NAME</th>  
                            <td colspan="3"><?php echo $rwClaimantcvo['crop_name'];?></td>  
						</tr>
                        <tr>
                            <th colspan="2">ANIMAL RESPONSIBLE </th>  
                            <td colspan="3"><?php echo $rwClaimantcvo['animal_responsible'];?></td>  
						</tr>
						<tr>
                            <th colspan="2">APPROXIMATE ACREAGE DESTROYED </th>  
                            <td colspan="3"><?php echo $rwClaimantcvo['aproximate_acre'];?></td>  
						</tr>
						<tr>
                            <th>STATUS OF THE CROP </th>  
                            <td colspan="4"><?php echo nl2br($rwClaimantcvo['crop_status']);?></td>  
						</tr>
						<tr>
                            <th>MEASURES PLACED	TO	PROTECT	CROPS	AGAINST	DESTRUCTION	BY WILDLIFE</th>  
                            <td colspan="4"><?php echo nl2br($rwClaimantcvo['meassures']);?></td>  
						</tr>
						<tr>
                            <th>ADVISE GIVEN TO THE FARMER</th>  
                            <td colspan="4"><?php echo nl2br($rwClaimantcvo['advice_to_farmer']);?></td>  
						</tr>
                    </thead>
				</table>
				<?php
				}elseif(strtolower($category)=='livestock'){
				?>
				<span><b><u>LIVESTOCK PREDATION</u></b></span>
				<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                   <thead>
						<tr>
                            <th colspan="2">LIVESTOCK TYPE</th>  
                            <td colspan="3"><?php echo $rwClaimantcvo['livestock_type'];?></td>  
						</tr>
                        <tr>
                            <th colspan="2">ANIMAL RESPONSIBLE </th>  
                            <td colspan="3"><?php echo $rwClaimantcvo['animal_responsible'];?></td>  
						</tr>
						<tr>
                            <th colspan="2">NO. OF LIVESTOCK AFFECTED </th>  
                            <td colspan="3"><?php echo $rwClaimantcvo['number_livestock'];?></td>  
						</tr>
						<tr>
                            <th colspan="2">NO. DEAD</th>  
                            <td colspan="3"><?php echo $rwClaimantcvo['number_dead'];?></td>  
						</tr>
						<tr>
                            <th colspan="2">NO. INJURED</th>  
                            <td colspan="3"><?php echo $rwClaimantcvo['number_injured'];?></td>  
						</tr>
						<tr>
                            <th>MEASURES PLACED TO PROTECT LIVESTOCK AGAINST PREDATION/INJURY BY WILDLIFE</th>  
                            <td colspan="4"><?php echo nl2br($rwClaimantcvo['meassures']);?></td>  
						</tr>
						<tr>
                            <th>ADVISE GIVEN TO THE FARMER</th>  
                            <td colspan="4"><?php echo nl2br($rwClaimantcvo['advice_to_farmer']);?></td>  
						</tr>
                    </thead>
				</table>
				<?php
				}elseif(strtolower($category)=='property damage'){
				?>
				<span><b><u>PROPERTY DESTRUCTION</u></b></span>
				<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                   <thead>
						<tr>
                            <th>DESCRIPTION OF PROPERTY DESROYED </th>  
                            <td colspan="4"><?php echo nl2br($rwClaimantcvo['description_of_property_destroyed']);?></td>  
						</tr>
						<tr>
                            <th colspan="2">ANIMAL RESPONSIBLE </th>  
                            <td colspan="3"><?php echo $rwClaimantcvo['animal_responsible'];?></td>  
						</tr>
						<tr>
                            <th colspan="2">ESTMATED PROPERTY VALUE/REPAIR VALUE</th>  
                            <td colspan="3"><?php echo $rwClaimantcvo['estimated_value'];?></td>  
						</tr>
						<tr>
                            <th>MEASURES IN PLACE TO PROTECT PROPERTY AGAINST DESTRUCTION BY WILDLIFE</th>  
                            <td colspan="4"><?php echo nl2br($rwClaimantcvo['meassures']);?></td>  
						</tr>
                    </thead>
				</table>
				
				<?php
				}
				?>
				<span><b><u>KWS WARDEN</u></b></span>	
				<table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                   <thead>
						<tr>
                            <th>COMMENT BY KWS WARDEN</th>  
                            <td colspan="4"><?php echo nl2br($rwClaimantcvo['comments']);?></td>  
						</tr>						
						<tr>
                            <th colspan="2">NAME</th>  
							<th>DESIGNATION</th>  
							<th>DATE</th> 
						</tr>
                        <tr>                             
                            <td colspan="2"><?php echo $rwClaimantcvo['warden_name'];?></td>  
                            <td><?php echo $rwClaimantcvo['Designtation'];?></td>  
                            <td><?php echo $rwClaimantcvo['date_added'];?></td>  
						</tr>
                    </thead>
				</table>
				<?php
			}
			?>				
        </div>			
    </div>
</div>
<?php
}

$selectDocuments="SELECT f.file_type,f.file_name,f.case_d,f.type_of_file_uploaded FROM file_upload f INNER JOIN (SELECT MAX(idFile_upload) AS keep_id FROM file_upload WHERE Claim_id='$Claimant' GROUP BY case_d) g ON f.idFile_upload=g.keep_id LIMIT 15";
$querysDocuments=@mysqli_query($dbc,$selectDocuments);
$numscol_Documents=@mysqli_num_rows($querysDocuments);

if($numscol_Documents > 0){
?>
<div class="panel-body">
    <div class="media_scrap">
        <div class="media-image pull-left">           
            <div class="author-info">
                <strong><h4>Documents</h4></strong><br>
            </div>
        </div>
        <div class="media-body">
		<b>
			<?php		
			while($rwDocument=@mysqli_fetch_array($querysDocuments,MYSQLI_ASSOC)){			
				$type=$rwDocument['file_type'];
				$file_name=$rwDocument['file_name'];	
				$type_of_file_uploaded=$rwDocument['type_of_file_uploaded'];	
				
				if($type=='mp4' OR $type=='mpeg-4' OR $type=='mov'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/video.png" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='mp3'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/audio.png" alt="Images Files" width="100" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='jpg' OR $type=='png' OR $type=='jpeg' OR strtolower($type)=='image'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="Witness_Uploads/<?php echo $file_name;?>" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='docx' OR $type=='doc'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/word.png" alt="Images Files" width="100" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php
				}elseif($type=='pdf'){
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/pdf.png" alt="Images Files" width="50" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
					<?php					
				}else{
					?>
					<a target='_blank' href="Witness_Uploads/<?php echo $file_name;?>">
						<div class="gallery">					  
							<img src="images/unknown.png" alt="Images Files" width="200" height="100">					 
							<div class="desc"><?php echo $type_of_file_uploaded;?></div>
						</div> 
					</a>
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
<div class="panel-body">
	<span class="pull-right"><a class="btn btn-danger" href='change_c_status?case=<?php echo base64_encode($Claimant);?>'>Update Claim Status</a></span>
</div>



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