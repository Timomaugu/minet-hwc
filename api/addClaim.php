<?php
						//$selectClaimExist="SELECT idclaims FROM claims WHERE YEAR(datereported)='$Year' AND Reporter_phone='$telephone' AND category='$type_of_claim'";
						$selectClaimExist="SELECT idclaims FROM claims WHERE YEAR(datereported)='$Year' AND Reporter_phone='$telephone' AND category='$type_of_claim'";
						$querys_ClaimExist=@mysqli_query($dbc,$selectClaimExist);
						$nums_Rows=mysqli_num_rows($querys_ClaimExist);
												
						if($nums_Rows>10){
							$responses["status"] = 0;
							$responses["claim_id"] = 'Null';
							$responses["message"] = "Claim Already Added";
						}else{			
							$sql="INSERT INTO claims (Reporter_phone,Reporter_name,rportingas,ward,Claimant,category, county,subcounty,exactlocation,cellphone,datereported,status,source,externalID)
								VALUES('$telephone','$Your_Name','AB Consulting','','$Your_Name','$type_of_claim','','','$location','$telephone','$TimeAffected','Reported','AB Consulting','$externalID')";
							$result = mysqli_query($dbc ,$sql);
							
							$comments='statement-from-the-claimant '.$statement_from_the_claimant.' statement-from-the-witness '.$statement_from_the_witness.' chiefs-statement '.$chiefs_statement;
								if($result){
									$selectClaim="SELECT idclaims FROM claims WHERE datereported='$TimeAffected' AND Reporter_phone='$telephone'";
									$querys_Claim=@mysqli_query($dbc,$selectClaim);
									$rwClaims=@mysqli_fetch_array($querys_Claim,MYSQLI_ASSOC);
									$claimant=$rwClaims['idclaims'];
									
									$sql_Incidence_Report="INSERT INTO service_providers (Claim_ID, comments, recommendations, added_by, date_added, type,source)
										VALUES('$claimant','$comments','$extent_of_damage','$externalID','$TimeAffected','CVO','AB Consulting')";
									$result_Incidence_Report = mysqli_query($dbc ,$sql_Incidence_Report);
									
									$upsClaims="UPDATE claims SET cvo ='1' WHERE idclaims='$claimant'";
									$result_rst = mysqli_query($dbc,$upsClaims);
									
									if($incident_report_from_kws !=''){										
										$sqlKwsReport="INSERT INTO kws_report (claimant, causes, Locations, Date_of_loss, detailsofIncident, Date_reported, ReportedBy,source)
												VALUES('$claimant','$incident_report_from_kws','$location', '$eventDateTime','$incident_report_from_kws','$TimeAffected','$externalID','AB Consulting')";
										$resultKwsReport = mysqli_query($dbc ,$sqlKwsReport);
										
										$upsClaims="UPDATE claims SET kws ='1' WHERE idclaims='$claimant'";
										$result_rst = mysqli_query($dbc,$upsClaims);
									}
										
										foreach ($docs_Cvo as $address){
											$cvo_report=$address;		
											$url = $cvo_report;
											$file1Names = basename($url);
											$mimetype=mime_content_type($file1Names);
											@$randomNumber1=rand(10, 2000).'.'.$file1Names;
											$Filenames1=$randomNumber1.''.$file1Names;										
											$target_file1 = $uploads_dir . $randomNumber1;	
											
											if(file_put_contents($target_file1, file_get_contents($url))) {
												$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$externalID','$claimant','','$randomNumber1','CVO','CVO Report')");
											}
										};

										foreach ($docs_photographs as $address){
											$photographs=$address;		
											$url = $photographs;
											$file1Names = basename($url);
											$mimetype=mime_content_type($file1Names);
											@$randomNumber1=rand(10, 2000).'.'.$file1Names;
											$Filenames1=$randomNumber1.''.$file1Names;										
											$target_file1 = $uploads_dir . $randomNumber1;	
											
											if(file_put_contents($target_file1, file_get_contents($url))) {
												$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$externalID','$claimant','$filetype','$randomNumber1','CVO','Photographs')");
											}
										};										
									
										foreach ($docs_id_document as $address){
											$id_document=$address;		
											$url = $docs_id_document;
											$file1Names = basename($url);
											$mimetype=mime_content_type($file1Names);											
											@$randomNumber1=rand(10, 2000).'.'.$file1Names;
											$Filenames1=$randomNumber1.''.$file1Names;										
											$target_file1 = $uploads_dir . $randomNumber1;	
											
											if(file_put_contents($target_file1, file_get_contents($url))) {
												$qry=mysqli_query($dbc, "INSERT INTO file_upload(date_Uploaded,uploaded_by,Claim_id,file_type,file_name,case_d,type_of_file_uploaded) VALUE('$TimeAffected','$externalID','$claimant','$filetype','$randomNumber1','CVO','Claimant ID')");
											}
										};
													
									$sqlAllReport="INSERT INTO CompleteABReport (externalID,title,incidentType,eventId,eventDateTime,incidentLatitude,incidentLongitude,assignedToIDs,primaryAssignment,description,
									deviceIdentity,travelledDistance,name,id,location,telephone,statement_from_the_claimant,statement_from_the_witness,type_of_claim,incident_report_from_kws,
									extent_of_damage,estimates_for_repair,chiefs_statement,id_document,cvo_report,photographs,date_added)
										VALUES('$externalID','$title','$incidentType','$eventId','$eventDateTime','$incidentLatitude','$incidentLongitude','$assignedToIDs','$primaryAssignment','$description',
										'$deviceIdentity','$travelledDistance','$name','$id','$location','$telephone','$statement_from_the_claimant','$statement_from_the_witness','$type_of_claim',
										'$incident_report_from_kws','$extent_of_damage','$estimates_for_repair','$chiefs_statement','$id_document','$cvo_report','$photographs','$TimeAffected')";
									$resultAllRep = mysqli_query($dbc ,$sqlAllReport);
									
									$sqlAudit="INSERT INTO audit (action,date_time, user)
										VALUES('Reporting $type_of_claim by $name Cell Phone $telephone','$TimeAffected','$telephone')";
									$resultAudit = mysqli_query($dbc ,$sqlAudit);
									
									$responses["status"] = 1;
									$responses["claim_id"] = 'MK_CL_'.$claimant;
									$responses["message"] = "Request is Successful";
								}else{									
									$responses["status"] = 0;
									$responses["claim_id"] = 'Null';
									$responses["message"] = "Request Not Successful";
								}
						}
?>