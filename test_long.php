<?php

$claimant_gps_location='-38.8951, 77.0364';

$lats_long=explode(',', $claimant_gps_location);
$lat=$lats_long[0];
$long=$lats_long[1];

echo $long.'<br>';
echo $lat.'<br>';
							
?>