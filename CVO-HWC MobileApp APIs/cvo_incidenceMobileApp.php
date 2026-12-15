<?php

$Claimant=strip_tags(trim($_REQUEST['Case']));

include_once("config/Generalmobile.php");


    $selectCla="SELECT cellphone, category FROM claims WHERE idclaims='$Claimant'";
    $querysCla=@mysqli_query($dbc,$selectCla);
    $rwCla=@mysqli_fetch_array($querysCla,MYSQLI_ASSOC);
    $idusers=@$rwCla['cellphone'];
    $category=@$rwCla['category'];

    $selectClaimant="SELECT idusers,sublocation,subcounty,county,phonenumber,id_no,occupation,names FROM users WHERE phonenumber='$idusers'";
    $querysClaimant=@mysqli_query($dbc,$selectClaimant);
    $numrowsClaimant=mysqli_num_rows($querysClaimant);
    $rwClaimant=@mysqli_fetch_array($querysClaimant,MYSQLI_ASSOC);
   @$idusers_no=$rwClaimant['idusers'];

    $CheckSub="SELECT idclaims,ward FROM claims WHERE idclaims='$Claimant' AND cvo IS NULL";
    $queryssCaseSub=@mysqli_query($dbc,$CheckSub);
    $rwClaimant_cll=@mysqli_fetch_array($queryssCaseSub,MYSQLI_ASSOC);
    $numsSub=mysqli_num_rows($queryssCaseSub);

    $CheckNextofkee="SELECT id_no FROM next_of_keen WHERE principal_member='$idusers_no'";
    $queryssKeen=@mysqli_query($dbc,$CheckNextofkee);
    $numsKeen=mysqli_num_rows($queryssKeen);

    $CheckClaimantKra="SELECT Claim_id FROM file_upload WHERE Claim_id='$idusers_no' AND case_d='Claimant KRA Pin'";
    $queryssKRa=@mysqli_query($dbc,$CheckClaimantKra);
    $numsKra=mysqli_num_rows($queryssKRa);

        if($numsSub<1){

            $response['status'] = 1;
            $response['message'] = 'No data';

        }else{


        $response["status"] = 0;
        $response["message"] = "details fetch successful";
        $response["idusers"] = $rwClaimant['idusers'];
        $response["names"] = $rwClaimant['names'];
        $response["phonenumber"] = $rwClaimant['phonenumber'];
        $response["id_no"] = $rwClaimant['id_no'];
        $response["occupation"] =  $rwClaimant['occupation'];
        $response["county"] = $rwClaimant['county'];
        $response["subcounty"] = $rwClaimant['subcounty'];
        $response["ward"] = $rwClaimant_cll['ward'];
        $response["sublocation"] = $rwClaimant['sublocation'];
        $response["category"] =  $category;

        if(empty($rwClaimant['id_no']) OR empty($id_no)) {

            $response["claimantDetails"] = 'Kindly update Claimant Details';
        } else {
            $response["claimantDetails"] = 'Claim updated';
        }

        if($numsKeen<1){
            $response["nextKinDetails"] = 'Update Claimant Next of Kin Details';
        } else {
            $response["nextKinDetails"] = 'Upto date';
        }

        if($numsKra<1){
            $response["claimantKraPin"] = 'Upload Claimant KRA PIN';
        } else {
            $response["claimantKraPin"] = 'Upto date';
        }

    }

    echo json_encode($response);


?>