<?php

$username=strip_tags(trim($_REQUEST['username']));
$Sublocation=strip_tags(trim($_REQUEST['Sublocation']));

@session_start();
$_SESSION['_acc_'] ='CVO';
$_SESSION['userlogs_d'] = $username;	


include_once("config/cvo.php");

$selectIncidents="SELECT * FROM claims 
                            LEFT JOIN location ON claims.idclaims = location.addedBy
                            WHERE claims.cvo IS NULL AND claims.status != 'Declined' LIMIT 30";
$querysIncidents=@mysqli_query($dbc,$selectIncidents);

$sql ="SELECT date(datereported)as Dates,count(*)as items FROM claims WHERE subcounty='$Sublocation' AND cvo IS NULL AND status != 'Declined' Group by date(datereported)";
 //$sql ="SELECT date(datereported)as Dates,count(*)as items FROM claims WHERE cvo IS NULL AND status != 'Declined' Group by date(datereported)";
$result = mysqli_query($dbc,$sql) ;


    while ($row = mysqli_fetch_array($result)) { 
        $productnames[]  = $row['Dates']  ;
        $saless[] = $row['items'];
	} 

    

    
if(mysqli_num_rows($result) > 0){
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

?>