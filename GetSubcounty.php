<?php
  require_once('ds/db_connect.php');
 
 $County=mysqli_real_escape_string($dbc,$_POST["County"]);
 
 $selectc="SELECT * FROM county WHERE county='$County'";
$querysc=mysqli_query($dbc,$selectc);	
$rwc=@mysqli_fetch_array($querysc,MYSQLI_ASSOC);
$countycode=@$rwc['county_code'];
					
 
  $result="select * FROM subcounty where county='$countycode'";
  
 $querysc=mysqli_query($dbc,$result) or die(mysqli_error($dbc));
  ?><option>Select Sub County</option> <?php
  while($city=mysqli_fetch_array($querysc,MYSQLI_ASSOC)){
	  ?>  
    <option><?php echo $city['subcounty'];?></option><?php
 
  }
  
 
?>