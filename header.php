<?php
	include_once("config/General.php");
	@session_start();	
	$ipAddress = $_SERVER['REMOTE_ADDR'];

	date_default_timezone_set("Africa/Nairobi");
	$time_out=date('Y/m/d h:i:sa');
	$TimeAffected=date('Y/m/d H:i:s');
	$Date=date('Y/m/d');
					
	include_once("ds/db_connect.php");

	$username=@$_SESSION['userlogs_d'];

	$select="SELECT * FROM users WHERE username='$username'";
	$querys=@mysqli_query($dbc,$select);
	$rw=@mysqli_fetch_array($querys,MYSQLI_ASSOC);

    $client_county=@$rw['county'];

?>

<div id="header">
    <div class="color-line">
    </div>
    <div id="logo" class="light-version">
        <span>
           HWC HUB
        </span>
    </div>
    <nav role="navigation">
        <div class="header-link hide-menu"><i class="fa fa-bars"></i></div>
        <div class="small-logo">
            <span class="text-primary">Minet Kenya</span>
        </div>
             
        <div class="navbar-right">
            <ul class="nav navbar-nav no-borders">                
                <li class="dropdown">
                    <a href="logout.php">
                        <i class="pe-7s-upload pe-rotate-90"></i>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
</div>