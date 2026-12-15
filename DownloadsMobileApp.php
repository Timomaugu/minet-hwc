<?php



    $username=strip_tags(trim($_REQUEST['username']));


    //$access=@$_SESSION['_acc_'];
    @$_SESSION['_acc_'] = 'CVO';
    $_SESSION['userlogs_d'] = $username;

    include_once("config/Generalmobile.php");
    $access='CVO';

    if($access=='Admin'){
        $selectIncidents="SELECT * FROM claims";
    }elseif($access=='CVO'){
        $selectIncidents="SELECT * FROM claims WHERE cvo IS NOT NULL";
    }elseif($access=='Underwriter'){
        $selectIncidents="SELECT * FROM claims";
    }elseif($access=='KWS Outpost'){								
        $selectIncidents="SELECT * FROM claims";
    }elseif($access=='Crop Assessor'){
        $selectIncidents="SELECT * FROM claims WHERE cropassessor IS NOT NULL";
    }elseif($access=='Loss Adjuster'){								
        $selectIncidents="SELECT * FROM claims WHERE lossadjuster IS NOT NULL";
    }elseif($access=='Investigator'){
        $selectIncidents="SELECT * FROM claims WHERE investigator IS NOT NULL";
    }elseif($access=='Paravet'){								
        $selectIncidents="SELECT * FROM claims WHERE paravet IS NOT NULL";
    }elseif($access=='Doctor'){
        $selectIncidents="SELECT * FROM claims WHERE doctor IS NOT NULL";
    }elseif($access=='Broker'){
        $selectIncidents="SELECT * FROM claims";
    }else{
        $selectIncidents="SELECT * FROM claims";
    }

    $querysIncidents=@mysqli_query($dbc,$selectIncidents);

    if(mysqli_num_rows($querysIncidents) > 0){
        $response['success'] = 1;
        $claims = array();
    
            while($rw=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC)){
    
                array_push($claims, $rw);
            }
    
            $response = $claims;
        }
        else{
            $response['success'] = 0;
            $response['message'] = 'No data';
        }

        echo json_encode($response);

    // while($rw=@mysqli_fetch_array($querysIncidents,MYSQLI_ASSOC)){
    // $status=$rw['status'];
    // $category=$rw['category'];
    // $Claimant=$rw['idclaims'];
    
    // if($status=='Declined'){
    //     $class='button';
    //     $name='Declined';
    // }else{
    //     $Checkcomplete="SELECT cvo,doctor,cropassessor,lossadjuster,investigator,paravet,claim_exported,paid,seen FROM claims WHERE idclaims='$Claimant'";
    //     $queryssCaseSubComplete=@mysqli_query($dbc,$Checkcomplete);
    //     $rwClaimantComplete=@mysqli_fetch_array($queryssCaseSubComplete,MYSQLI_ASSOC);
    //     $cropassessor=$rwClaimantComplete['cropassessor'];
    //     $lossadjuster=$rwClaimantComplete['lossadjuster'];
    //     $investigator=$rwClaimantComplete['investigator'];
    //     $paravet=$rwClaimantComplete['paravet'];
    //     $doctor=$rwClaimantComplete['doctor'];
    //     $cvo=$rwClaimantComplete['cvo'];
    //     $claim_exported=$rwClaimantComplete['claim_exported'];
    //     $seen=$rwClaimantComplete['seen'];
    //     $paid=$rwClaimantComplete['paid'];
        
    //     //Update Payments
    //     $select_Incidents="SELECT * FROM claims WHERE claim_exported IS NOT NULL AND policynumber IS NOT NULL AND idclaims='$Claimant'";
    //     $querys_Incidents=mysqli_query($dbc,$select_Incidents);
    //     $numsSub=mysqli_num_rows($querys_Incidents);
            
    //     if($numsSub > 0){
    //         $rw_data=@mysqli_fetch_array($querys_Incidents,MYSQLI_ASSOC);
    //         $idclaims=$rw_data['idclaims'];
            
    //        // $claimsUpdate="UPDATE claims SET paid='1' WHERE idclaims='$idclaims'";
    //        // $queryUpdate=mysqli_query($dbc,$claimsUpdate);									
    //     }
        
    //     if($claim_exported =='1'){
    //         $class='buttonComplete';
    //         $name='Reports Complete';
    //     }elseif($claim_exported  !='1' ){
    //         $class='buttoninprogress';
    //         $name='In Progress';
    //     }else{
    //         $class='';
    //         $name='Claim Reported';
    //     }	
        
    //     if($paid =='1'){
    //         $class_s='buttonComplete';
    //         $name_s='Claim Paid';
    //     }else{
    //         $class_s='';
    //         $name_s='Claim Reported';
    //     }	
    // }	
//}							
?>