<?php
// KWS claims DataTables endpoint.
// No other file includes this script, so it must bootstrap the app itself:
// config/kws.php supplies $dbc, $user_naa and the session/access guard.
include_once("config/kws.php");

// DataTables request parameters (absent when the URL is opened directly).
$draw        = isset($_POST['draw'])   ? intval($_POST['draw'])   : 1;
$start       = isset($_POST['start'])  ? max(0, intval($_POST['start'])) : 0;
$length      = isset($_POST['length']) ? intval($_POST['length']) : 10000;
$searchValue = isset($_POST['search']['value']) ? trim((string)$_POST['search']['value']) : '';
if ($length <= 0) { $length = 10000; }   // DataTables sends -1 for "all rows"

// County for the logged-in KWS user (header.php does the same lookup).
$resUser = @mysqli_query($dbc, "SELECT county FROM users WHERE username='$user_naa'");
$rwUser  = $resUser ? @mysqli_fetch_array($resUser, MYSQLI_ASSOC) : null;
$county  = mysqli_real_escape_string($dbc, (string)($rwUser['county'] ?? ''));

// Base WHERE clause. The special account sees every non-rejected claim.
$where = (strtolower($user_naa) === 'watsonkws@test.com')
    ? "status NOT IN ('Rejected')"
    : "status NOT IN ('Rejected','Declined') AND county IN ('$county')";

if ($searchValue !== '') {
    $s = mysqli_real_escape_string($dbc, $searchValue);
    $where .= " AND (Claimant LIKE '%$s%' OR cellphone LIKE '%$s%' OR id_no LIKE '%$s%'"
            . " OR county LIKE '%$s%' OR subcounty LIKE '%$s%' OR category LIKE '%$s%')";
}

// Totals for DataTables.
$totalRecordsQuery = "SELECT COUNT(*) AS total FROM claims";
$resTotal          = @mysqli_query($dbc, $totalRecordsQuery);
$totalRecords      = $resTotal ? (int)mysqli_fetch_assoc($resTotal)['total'] : 0;

$resFiltered   = @mysqli_query($dbc, "SELECT COUNT(*) AS total FROM claims WHERE $where");
$totalFiltered = $resFiltered ? (int)mysqli_fetch_assoc($resFiltered)['total'] : 0;

// Page of results. BUG FIX (old line 16): this used the undefined variable
// $selectIncidents, which made mysqli_query() throw a TypeError on PHP 8.
// The query built here is the one that belongs to this endpoint.
$query            = "SELECT * FROM claims WHERE $where ORDER BY idclaims ASC LIMIT $start, $length";
$querysIncidents  = @mysqli_query($dbc, $query);
$data = array();
if ($querysIncidents) {
    while ($rw = mysqli_fetch_assoc($querysIncidents)) {
        $data[] = $rw;
    }
}

// Monthly chart series (GROUP BY kept ONLY_FULL_GROUP_BY-safe).
$productnames = array();
$saless       = array();
$sql = "SELECT DATE_FORMAT(datereported,'%Y-%m-01')as Dates,count(*)as items "
     . "FROM claims WHERE $where GROUP BY DATE_FORMAT(datereported,'%Y-%m-01') ORDER BY Dates DESC";
$result = @mysqli_query($dbc, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $productnames[] = date("Y-m", strtotime($row['Dates']));
        $saless[]       = (int)$row['items'];
    }
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode(array(
    'draw'            => $draw,
    'recordsTotal'    => $totalRecords,
    'recordsFiltered' => $totalFiltered,
    'data'            => $data,
    'chart'           => array('labels' => $productnames, 'values' => $saless),
));
