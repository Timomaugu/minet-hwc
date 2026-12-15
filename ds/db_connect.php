<?php
/**
 * Single shared database connection for the whole application.
 *
 * This is the ONLY file that holds DB credentials and the ONLY file that calls
 * mysqli_connect(). Include it from any directory (web page, CLI, cron) with a
 * path relative to __DIR__, for example:
 *
 *     require_once __DIR__ . '/ds/db_connect.php';        // from /hwc
 *     require_once __DIR__ . '/../ds/db_connect.php';    // from /hwc/hwc_report
 *
 * Re-entrant: including it more than once (even with plain include/require)
 * reuses the same mysqli link, so one request never opens a second connection.
 */

$hwc_shared = null;
foreach (array('hwc_db_connection', 'dbc') as $hwc_key) {
	if (!isset($GLOBALS[$hwc_key]) || !($GLOBALS[$hwc_key] instanceof mysqli)) {
		continue;
	}
	try {
		if (@mysqli_ping($GLOBALS[$hwc_key])) {
			$hwc_shared = $GLOBALS[$hwc_key];
			break;
		}
	} catch (Throwable $e) {
		// A closed/broken link: open a fresh one below.
	}
}

if ($hwc_shared === null) {
	$servername = "localhost";
	$username = "root";
	$password = "@!Admin254";
	$dbname = "hwc";

	$dbc = mysqli_connect($servername, $username, $password, $dbname)
		or die("Connection failed: " . mysqli_connect_error());
	if (mysqli_connect_errno()) {
		printf("Connect failed: %s\n", mysqli_connect_error());
		exit();
	}
	$hwc_shared = $dbc;
}

// $dbc stays usable even when this file is included from inside a function.
$dbc = $hwc_shared;
$GLOBALS['dbc'] = $hwc_shared;
$GLOBALS['hwc_db_connection'] = $hwc_shared;

/* ------------------------------------------------------------------------- */
/* Inbound Authorization header bootstrap                                     */
/* ------------------------------------------------------------------------- */
if (empty($_SERVER['HTTP_AUTHORIZATION'])) {
    if (!empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
        $_SERVER['HTTP_AUTHORIZATION'] = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
    } elseif (function_exists('getallheaders')) {
        foreach (getallheaders() as $headerName => $headerValue) {
            if (strcasecmp((string) $headerName, 'Authorization') === 0) {
                $_SERVER['HTTP_AUTHORIZATION'] = $headerValue;
                break;
            }
        }
    }
}
if (!isset($_SERVER['HTTP_AUTHORIZATION'])) {
    $_SERVER['HTTP_AUTHORIZATION'] = '';
}
$_SERVER['HTTP_AUTHORIZATION'] = trim((string) $_SERVER['HTTP_AUTHORIZATION']);
if (preg_match('/^Bearer\s+Bearer\s+/i', $_SERVER['HTTP_AUTHORIZATION'])) {
    $_SERVER['HTTP_AUTHORIZATION'] = preg_replace('/^Bearer\s+/i', '', $_SERVER['HTTP_AUTHORIZATION']);
}

/* Intentionally no closing ?> tag: any text after it would be sent to the
   client and corrupt JSON API responses. */
