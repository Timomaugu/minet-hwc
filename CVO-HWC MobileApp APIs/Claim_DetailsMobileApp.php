<?php

   include_once("ds/db_connect.php");

		$Claimant=@mysqli_real_escape_string($dbc,$_REQUEST['case']); 						

		if(empty($Claimant)){ 	
			
			$response['status'] = 1;
			$response['message'] = 'Empty required variables';

		} else {
		
				$selectCla="SELECT paid, policynumber, cellphone, category, datereported FROM claims WHERE idclaims='$Claimant'";
				$querysCla=@mysqli_query($dbc,$selectCla);
				$rwCla=@mysqli_fetch_array($querysCla,MYSQLI_ASSOC);
				$idusers=@$rwCla['cellphone'];
				$category=@$rwCla['category'];
				$policynumber=@$rwCla['policynumber'];
				$paid=@(float)$rwCla['paid'];
				$dates=@date("Y", strtotime($rwCla['datereported']));
				
				$selectClaimant="SELECT * FROM users WHERE phonenumber='$idusers'";
				$querysClaimant=@mysqli_query($dbc,$selectClaimant);
				$numrowsClaimant=mysqli_num_rows($querysClaimant);
				$rwClaimant=@mysqli_fetch_array($querysClaimant,MYSQLI_ASSOC);
				$PrincipalMember=$rwClaimant['idusers'];

				// Collapse repeated submissions for the same next of kin (same phone),
				// keeping the most recently inserted record. Mirrors Claim_Details.php.
				$selectIncidents="SELECT n.* FROM next_of_keen n INNER JOIN (SELECT MAX(idnext_of_keen) AS keep_id FROM next_of_keen WHERE principal_member='$PrincipalMember' GROUP BY Phone_number) g ON n.idnext_of_keen=g.keep_id ORDER BY n.idnext_of_keen DESC";
				$querysIncidents=@mysqli_query($dbc,$selectIncidents);

				if(mysqli_num_rows($querysIncidents) > 0){
					
					$response['status'] = 0;
					$Dependants = array();

					while($row=@mysqli_fetch_assoc($querysIncidents)){	

						# code...
						array_push($Dependants, $row);
					}
					$response['NextOfKin'] = $Dependants;

					$response["claim_category"] =$category;
					$response["PolicyYear"] = $dates;
					$response["ClaimNumber"] =$policynumber;
					$response["ClaimAmount"] = 'Ksh '. number_format($paid,2);
					$response["names"] =$rwClaimant['names'];
					$response["datecreated"] = @$rwClaimant['datecreated'];
					$response["phonenumber"] = $rwClaimant['phonenumber'];
					$response["id_no"] = $rwClaimant['id_no'];
					$response["occupation"] = $rwClaimant['occupation'];
					$response["county"] = $rwClaimant['county'];
					$response["subcounty"] = $rwClaimant['subcounty'];
					$response["exact_location"] = $rwClaimant['sublocation'];
				}
				else{
					$response['status'] = 1;
					$response['message'] = 'No data';
				}

			}
				
		echo json_encode($response);

?>
			
	