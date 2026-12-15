<?php
	include_once("config/General.php");
	@session_start();	
	$ipAddress = $_SERVER['REMOTE_ADDR'];

	date_default_timezone_set("Africa/Nairobi");
	$time_out=date('Y/m/d h:i:sa');
	$TimeAffected=date('Y/m/d H:i:s');
	$Date=date('Y/m/d');
	$username=@$_SESSION['userlogs_d'];	
	
	$selectSP="SELECT * FROM service_providers_edits WHERE status='0'";
	$querys_SP=@mysqli_query($dbc,$selectSP);
	$Nums_SP=@mysqli_num_rows($querys_SP);
	
	//Users
	$selectUsers="SELECT idusers FROM users WHERE username='$username'";
	$querys_User=@mysqli_query($dbc,$selectUsers);
	$rwCheck=@mysqli_fetch_array($querys_User,MYSQLI_ASSOC);
	$user=@$rwCheck['idusers'];
	
	//Approve Edit
	$selectsCaseEdit="SELECT rights FROM access_rights WHERE user ='$user' AND rights='Can approve Edit'";
	$queryssCaseEdit=@mysqli_query($dbc,$selectsCaseEdit);
	$numsEdit=mysqli_num_rows($queryssCaseEdit);
		
	//view audit trail
	$selectsCase="SELECT rights FROM access_rights WHERE user ='$user' AND rights='Can view audit trail'";
	$queryssCase=@mysqli_query($dbc,$selectsCase);
	$nums=mysqli_num_rows($queryssCase);
?>
<aside id="menu">
    <div id="navigation">
        <div class="profile-picture">
            <a href="Dashboards">
                <img width="100%" src="images/logo.png" class="img-circle m-b" alt="logo">
				STATE DEPARTMENT FOR WILDLIFE
            </a>
			<br>
			<hr>
            <div class="stats-label text-color">

                <a href="acc_details?usr=<?php echo base64_encode(@$rw['username']);?>"><span class="font-extra-bold font-uppercase"><?php echo @$rw['names'];?></span></a>


                <div class="dropdown">
                    <ul class="dropdown-menu animated flipInX m-t-xs">                        
                        <li class="divider"></li>
                        <li><a href="logout.php">Logout</a></li>
                    </ul>
                </div>              
            </div>
        </div>

        <ul class="nav" id="side-menu"> 
			<?php 
			$acc=@$rw['access'];
			
			//echo 'Datas '.$acc;
			
			//Role Rights Based 
			if($acc=='Admin'){
				?>
				<li>
					<a href="users"> <span class="nav-label"><i class="pe-7s-culture" style="color:green"></i> Home</span></a>                
				</li>
				<li>
					<a href="escallation"> <span class="nav-label"><i class="pe-7s-umbrella" style="color:green"></i> Escallation Matrix</span></a>                
				</li>
				<li>
					<a href="kws_rpt"> <span class="nav-label"><i class="pe-7s-upload"></i> KWS Report</span></a>                
				</li>
				<li>
					<a href="claims_sync"> <span class="nav-label"><i class="pe-7s-shuffle"></i> Sync Claims</span></a>                
				</li>
				<!--
				<li>
					<a href="in_notices"> <span class="nav-label"><i class="pe-7s-umbrella"></i> Incidence Notices</span></a>                
				</li>
				<li>
					<a href="claims"> <span class="nav-label"><i class="pe-7s-umbrella"></i> Claims</span></a>                
				</li>
				-->
				<li>
					<a href="users"> <span class="nav-label"><i class="pe-7s-users" style="color:green"></i> User Management</span></a>                
				</li>				
				<?php
			}elseif($acc=='CVO'){
				?>
				<li>
					<a href="cvo"> <span class="nav-label"><i class="pe-7s-culture" style="color:green"></i> Home</span></a>                
				</li>
				<li>
					<a href="incidence_notices"> <span class="nav-label"><i class="pe-7s-umbrella" style="color:green"></i> Incidence Notices</span></a>                
				</li>
				<li>
					<a href="Incomcvo"> <span class="nav-label"><i class="fa fa-refresh" aria-hidden="true" style="color:green"></i> Incomplete Claims</span></a>                
				</li>
				<li>
					<a href="completed_cases"> <span class="nav-label"><i class="fa fa-check" aria-hidden="true" style="color:green"></i> Completed Claims</span></a>                
				</li>
				<?php
			}elseif($acc=='Underwriter' OR $acc=='Consultant' ){
				?>
				<li>
					<a href="Underwriter"> <span class="nav-label"><i class="pe-7s-culture" style="color:green"></i> Home</span></a>                
				</li>
				<li>
					<a href="admitted"> <span class="nav-label"><i class="fa fa-list" aria-hidden="true" style="color:green"></i> Admitted</span></a>                
				</li>
				<li>
					<a href="comp"> <span class="nav-label"><i class="fa fa-check" aria-hidden="true" style="color:green"></i> Approved Claims</span></a>                
				</li>
				<li>
					<a href="declined"> <span class="nav-label"><i class="fa fa-close" aria-hidden="true" style="color:red"></i> Invalid / Declined</span></a>                
				</li>
				<?php
				if($numsEdit>0){				
				?>
				<li>
					<a href="Claim_Edits"> <span class="nav-label"><i class="fa fa-pencil" style="color:green"></i> Claim Edits (<?php echo $Nums_SP;?>)</span></a>                
				</li>
				<?php
				}
				if($nums>0){
					?>
					<li>
						<a href="Auditrail"> <span class="nav-label"><i class="fa fa-file" style="color:green"></i> Audit Trail </span></a>                
					</li>
					<?php
				}
			}elseif($acc=='Broker'){
				?>
				<li>
					<a href="SchemeAdmin"> <span class="nav-label"><i class="pe-7s-culture" style="color:green"></i> Home</span></a>                
				</li>
				<li>
					<a href="MinsEstimates"> <span class="nav-label"><i class="pe-7s-cash" style="color:green"></i> Minet Incidents </span></a>                
				</li>
				<li>
					<a href="IEstimates"> <span class="nav-label"><i class="pe-7s-file-o" style="color:green"></i> Incidents </span></a>                
				</li>
				<li>
					<a href="Incomcvo"> <span class="nav-label"><i class="fa fa-refresh" aria-hidden="true" style="color:green"></i> Verified Claims</span></a>                
				</li>
				<li>
					<a href="kws_vclaims"> <span class="nav-label"><i class="fa fa-bug" aria-hidden="true" style="color:green"></i> KWS Verified Claims</span></a>                
				</li>
				<li>
					<a href="completed_cases"> <span class="nav-label"><i class="fa fa-check" aria-hidden="true" style="color:green"></i> Completed Claims</span></a>                
				</li>
				<li>
					<a href="inv_claim"> <span class="nav-label"><i class="fa fa-close" aria-hidden="true" style="color:red"></i> Invalid Claims</span></a>                
				</li>
				<li>
					<a href="inv"> <span class="nav-label"><i class="pe-7s-note2" style="color:green"></i> Invoices </span></a>                
				</li>
				<li>
					<a href="receipts"> <span class="nav-label"><i class="pe-7s-cash" style="color:green"></i> Receipts </span></a>                
				</li>
				
				<?php				
				if($numsEdit > 0){				
				?>
				<li>
					<a href="Historical_claims"> <span class="nav-label"><i class="pe-7s-cloud-upload" style="color:green"></i> Historical Claims </span></a>                
				</li>
				<li>
					<a href="Claim_Edits"> <span class="nav-label"><i class="fa fa-pencil" style="color:green"></i> Claim Edits (<?php echo $Nums_SP;?>)</span></a>                
				</li>
				<li>
					<a href="Additional_Claims__Documents"> <span class="nav-label"><i class="fa fa-file-o" style="color:green"></i> Additional Documents </span></a>                
				</li>
				<?php
				}
				if($nums>0){
					?>
					<li>
						<a href="Auditrail"> <span class="nav-label"><i class="fa fa-file" style="color:green"></i> Audit Trail </span></a>                
					</li>
					<?php
				}
			}elseif($acc=='CFO' OR $acc=='Finance Team' OR $acc=='AIE' OR $acc=='PS' OR $acc=='Finance Level 2' OR $acc=='Head of Account' ){								
				?>
				<li>
					<a href="fin_team"> <span class="nav-label"><i class="pe-7s-culture" style="color:green"></i> Home</span></a>                
				</li>
				<li>
					<a href="claims_view"> <span class="nav-label"><i class="pe-7s-server" style="color:green"></i> All Claims</span></a>                
				</li>
				<li>
					<a href="dec_aie"> <span class="nav-label"><i class="pe-7s-close-circle" style="color:red"></i> Declined Claims </span></a>                
				</li>
				<li>
					<a href="app_claims"> <span class="nav-label"><i class="pe-7s-paper-plane" style="color:green"></i> Approved Claims </span></a>                
				</li>
				<li>
					<a href="inv"> <span class="nav-label"><i class="pe-7s-note2" style="color:green"></i> Invoices </span></a>                
				</li>
				<?php
				if($acc=='Head of Account_no'){
					
				
					?>				
					<li>
						<a href="appr_inv"> <span class="nav-label"><i class="pe-7s-menu" style="color:green"></i> Actioned Invoices </span></a>                
					</li>
					<?php
				}
				?>
				<li>
					<a href="receipts"> <span class="nav-label"><i class="pe-7s-cash" style="color:green"></i> Receipts </span></a>                
				</li>
				<?php				
			}elseif($acc=='CWCC'){								
				?>
				<li>
					<a href="cwcc"> <span class="nav-label"><i class="pe-7s-culture" style="color:green"></i> Home</span></a>                
				</li>
				<li>
					<a href="claims_view"> <span class="nav-label"><i class="pe-7s-server" style="color:green"></i> All Claims</span></a>                
				</li>
				<li>
					<a href="dec_aie"> <span class="nav-label"><i class="pe-7s-close-circle" style="color:red"></i> Declined Claims </span></a>                
				</li>
				<li>
					<a href="app_claims"> <span class="nav-label"><i class="pe-7s-paper-plane" style="color:green"></i> Approved Claims </span></a>                
				</li>
				<?php				
			}elseif($acc=='KWS Outpost' OR $acc=='GOK'){								
				?>
				<li>
					<a href="kws"> <span class="nav-label"><i class="pe-7s-culture" style="color:green"></i> Home</span></a>                
				</li>
				<li>
					<a href="kws_rpt"> <span class="nav-label"><i class="pe-7s-upload"></i> KWS Report</span></a>                
				</li>
				<li>
					<a href="kws_vrpt"> <span class="nav-label"><i class="pe-7s-download"></i> KWS Verified</span></a>                
				</li>
				<li>
					<a href="kws_rej"> <span class="nav-label"><i class="pe-7s-close"></i> KWS Rejected</span></a>                
				</li>
				<!--
				<li>
					<a href="incidence_notices"> <span class="nav-label"><i class="pe-7s-umbrella" style="color:green"></i> Incidence Notices</span></a>                
				</li>
				-->
				<li>
					<a href="inv"> <span class="nav-label"><i class="pe-7s-note2" style="color:green"></i> Invoices </span></a>                
				</li>
				
				<li>
					<a href="receipts"> <span class="nav-label"><i class="pe-7s-cash" style="color:green"></i> Receipts </span></a>                
				</li>
				<!--
				<li>
					<a href="Historical_claims"> <span class="nav-label"><i class="pe-7s-cloud-upload" style="color:green"></i> Historical Claims </span></a>                
				</li>-->
				<?php
				if($numsEdit>0){				
				?>
				<li>
					<a href="Claim_Edits"> <span class="nav-label"><i class="fa fa-pencil" style="color:green"></i> Claim Edits (<?php echo $Nums_SP;?>)</span></a>                
				</li>
				<?php
				}
				
				/*
				<li>
					<a href="approved_notices"> <span class="nav-label"><i class="pe-7s-umbrella" style="color:green"></i> Verified Notices</span></a>                
				</li>
				*/
				
				if($nums>0){
					?>
					<li>
						<a href="Auditrail"> <span class="nav-label"><i class="fa fa-file" style="color:green"></i> Audit Trail </span></a>                
					</li>
					<?php
				}
			}elseif($acc=='Police Post'){
				?>
				<li>
					<a href="police"> <span class="nav-label"><i class="pe-7s-culture" style="color:green"></i> Home</span></a>                
				</li>
				<li>
					<a href="p_incidence_notices"> <span class="nav-label"><i class="pe-7s-umbrella" style="color:green"></i> Claims Reported</span></a>                
				</li>
				<li>
					<a href="completed_cases"> <span class="nav-label"><i class="fa fa-check" aria-hidden="true" style="color:green"></i> Completed Claims</span></a>                
				</li>
				<?php	
			}elseif($acc=='Crop Assessor'){
				?>
				<li>
					<a href="cropassessor"> <span class="nav-label"><i class="pe-7s-culture" style="color:green"></i> Home</span></a>                
				</li>
				<li>
					<a href="incidence_notices"> <span class="nav-label"><i class="pe-7s-umbrella" style="color:green"></i> Incidence Notices</span></a>                
				</li>
				<li>
					<a href="completed_cases"> <span class="nav-label"><i class="fa fa-check" aria-hidden="true" style="color:green"></i> Completed Claims</span></a>                
				</li>
				<?php
			}elseif($acc=='Loss Adjuster'){								
				?>
				<li>
					<a href="lossadjuster"> <span class="nav-label"><i class="pe-7s-culture" style="color:green"></i> Home</span></a>                
				</li>
				<li>
					<a href="incidence_notices"> <span class="nav-label"><i class="pe-7s-umbrella" style="color:green"></i> Incidence Notices</span></a>                
				</li>
				<li>
					<a href="completed_cases"> <span class="nav-label"><i class="fa fa-check" aria-hidden="true" style="color:green"></i> Completed Claims</span></a>                
				</li>
				<?php
			}elseif($acc=='Investigator'){
				?>
				<li>
					<a href="investigator"> <span class="nav-label"><i class="pe-7s-culture" style="color:green"></i> Home</span></a>                
				</li>
				<li>
					<a href="incidence_notices"> <span class="nav-label"><i class="pe-7s-umbrella" style="color:green"></i> Incidence Notices</span></a>                
				</li>
				<?php
			}elseif($acc=='Paravet'){								
				?>
				<li>
					<a href="paravet"> <span class="nav-label"><i class="pe-7s-culture" style="color:green"></i> Home</span></a>                
				</li>
				<li>
					<a href="incidence_notices"> <span class="nav-label"><i class="pe-7s-umbrella" style="color:green"></i> Incidence Notices</span></a>                
				</li>
				<li>
					<a href="completed_cases"> <span class="nav-label"><i class="fa fa-check" aria-hidden="true" style="color:green"></i> Completed Claims</span></a>                
				</li>
				<?php
			}elseif($acc=='Doctor'){
				?>
				<li>
					<a href="doctor"> <span class="nav-label"><i class="pe-7s-culture" style="color:green"></i> Home</span></a>                
				</li>
				<li>
					<a href="incidence_notices"> <span class="nav-label"><i class="pe-7s-umbrella" style="color:green"></i> Incidence Notices</span></a>                
				</li>
				<li>
					<a href="completed_cases"> <span class="nav-label"><i class="fa fa-check" aria-hidden="true" style="color:green"></i> Completed Claims</span></a>                
				</li>
				<?php
			}elseif($acc=='Call Centre'){
				?>
				<li>
					<a href="call_centre"> <span class="nav-label"><i class="pe-7s-culture" style="color:green"></i> Home</span></a>                
				</li>
				<li>
					<a href="new_claim"> <span class="nav-label"><i class="pe-7s-umbrella" style="color:green"></i> Register Claim</span></a>                
				</li>
				<li>
					<a href="all_claims_call"> <span class="nav-label"><i class="fa fa-check" aria-hidden="true" style="color:green"></i> Claims Registered</span></a>                
				</li>
				<?php
			}else{
				?>
				<li>
					<a href="Claimant"> <span class="nav-label"><i class="pe-7s-culture" style="color:green"></i> Home</span></a>                
				</li>
				<?php
			}
			//Rights based on permision
			
			
			//Users Reports
			if($acc=='Broker_account'){
				?>
				<li>
					<a href="int_rpts"> <span class="nav-label"><i class="pe-7s-server" style="color:green"></i> Internal BI </span></a>                
				</li>
				<?php
			}

			if($acc=='CWCC' OR $acc=='Admin' OR $acc=='CVO' OR $acc=='KWS Outpost' OR $acc=='Broker' OR $acc=='GOK' OR $acc=='CFO' 
			OR $acc=='Underwriter' OR $acc=='Consultant' OR $acc=='AIE' OR $acc=='PS' OR $acc=='Finance Level 2'){
				?>
					<li>
					<!--rpts-->
						<a href="rpts"> <span class="nav-label"><i class="pe-7s-graph3" style="color:green"></i> Claims Dashboards</span></a>                
						<a href="Downloads"> <span class="nav-label"><i class="pe-7s-graph3" style="color:green"></i> Claims Statistics</span></a>                

					</li>			
				<?php
			}elseif($acc=='Police Post'){
				?>
					<li>

						<a href="rpts"> <span class="nav-label"><i class="pe-7s-graph3" style="color:green"></i> Claims Dashboards</span></a>  
						<a href="Download"> <span class="nav-label"><i class="pe-7s-graph3" style="color:green"></i> Claims Statistics</span></a>                

					</li>
				<?php	
			}
			
			if($acc=='Claimant'){
				?>	
				<li>
					<a href="logouts"> <span class="nav-label"><i class="pe-7s-upload pe-rotate-90" style="color:green"></i> Logout</span></a>                
				</li>
				<?php
			}else{
			?>	
			<li>
				<a href="logout"> <span class="nav-label"><i class="pe-7s-upload pe-rotate-90" style="color:green"></i> Logout</span></a>                
			</li>
			<?php
			}
			?>			
        </ul>
    </div>
</aside>
