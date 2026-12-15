<?php						
		@session_start();
						include_once("config/General.php");
						date_default_timezone_set("Africa/Nairobi");
						$time_out=date('Y/m/d h:i:sa');
						$Today_Date=date('Y-m-d');
												
						$DateFrom=@mysqli_real_escape_string($dbc,$_REQUEST['DateFrom']).' 00:00:00';
						$DateTo=@mysqli_real_escape_string($dbc,$_REQUEST['DateTo']).' 23:59:59';
						$reporttype=@mysqli_real_escape_string($dbc,$_REQUEST['reporttype']);					

						$sqls="SELECT * FROM audit WHERE date_time between '$DateFrom' AND '$DateTo'";
						$results =mysqli_query($dbc,$sqls) or die(mysqli_error($dbc));

						$filename = $reporttype." Audit Trail Reports ".$time_out;  //your_file_name				
							
							
							header("Content-Type: application/xls");    
							header("Content-Disposition: attachment; filename=$filename.xls");  
							header("Pragma: no-cache"); 
							header("Expires: 0");						
							
							
							echo '<table border="1">';
								echo '</tr>
										<th>Name</th>
										<th>Action</th>
										<th>Date</th>
									<tr>';
								echo $reporttype;
								
							while($rw=@mysqli_fetch_array($results,MYSQLI_ASSOC)){
								$action=$rw['action'];
								$date_time=$rw['date_time'];
								$user=$rw['user'];
								$msg=$rw['msg'];
								
								$Checkcomplete="SELECT names FROM users WHERE username='$user'";
								$queryssCaseSubComplete=@mysqli_query($dbc,$Checkcomplete);
								$rwClaimantComplete=@mysqli_fetch_array($queryssCaseSubComplete,MYSQLI_ASSOC);
								$names=$rwClaimantComplete['names'];		
							
								echo '<tr>
									<td>'. $names.'</td>
									<td>'. $action.'</td>
									<td>'. $date_time.'</td>
									';								
									echo '</tr>';							
								}
													
						
						echo '</table>';
						
?>					