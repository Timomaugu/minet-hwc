<?php
/**
 * Server-side data source for claims_view.php.
 *
 * The claims table now holds 24k+ rows. Rendering all of them on every page
 * load produced ~5.7 MB of HTML and made the screen unusable. This endpoint
 * returns only the page DataTables asks for, plus a CSV mode for exporting
 * the full filtered result on demand.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/ds/db_connect.php';

$csvMode = (($_GET['format'] ?? '') === 'csv');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
if (!$csvMode) {
    header('Content-Type: application/json; charset=utf-8');
}

$draw = (int) ($_GET['draw'] ?? 0);

if (empty($_SESSION['userlogs_d'])) {
    http_response_code(401);
    if ($csvMode) {
        echo 'Unauthorized';
    } else {
        echo json_encode(array(
            'draw' => $draw,
            'recordsTotal' => 0,
            'recordsFiltered' => 0,
            'data' => array(),
            'error' => 'Session expired'
        ));
    }
    exit;
}

// Make sure the session still belongs to a real user before releasing data.
$username = (string) $_SESSION['userlogs_d'];
$userCheck = mysqli_prepare($dbc, 'SELECT 1 FROM users WHERE username = ? LIMIT 1');
if ($userCheck) {
    mysqli_stmt_bind_param($userCheck, 's', $username);
    mysqli_stmt_execute($userCheck);
    mysqli_stmt_store_result($userCheck);
    $userExists = mysqli_stmt_num_rows($userCheck) > 0;
    mysqli_stmt_close($userCheck);
} else {
    $userExists = false;
}
if (!$userExists) {
    http_response_code(401);
    if ($csvMode) {
        echo 'Unauthorized';
    } else {
        echo json_encode(array(
            'draw' => $draw,
            'recordsTotal' => 0,
            'recordsFiltered' => 0,
            'data' => array(),
            'error' => 'Session expired'
        ));
    }
    exit;
}

/**
 * Keep the status display logic identical to the old claims_view.php loop.
 */
$statusExpr = "CASE "
    . "WHEN status = 'Declined' THEN 'Declined' "
    . "WHEN status <> 'Reported' THEN REPLACE(status, 'Finance', 'AIE 2nd Approver') "
    . "WHEN CAST(paid AS DECIMAL(12,2)) > 100 THEN 'Approved' "
    . "ELSE status END";

// Column order must match the table header in claims_view.php.
$searchExprs = array(
    "CONCAT('TAS', idclaims)",
    'category',
    'Claimant',
    'CAST(datereported AS CHAR)',
    'county',
    'subcounty',
    'exactlocation',
    $statusExpr
);
$orderExprs = array(
    'idclaims',
    'category',
    'Claimant',
    'datereported',
    'county',
    'subcounty',
    'exactlocation',
    $statusExpr
);

/**
 * Escape a LIKE term, including % and _ so they are matched literally.
 */
function cv_like_term($link, $term)
{
    $term = str_replace(array('\\', '%', '_'), array('\\\\', '\\%', '\\_'), $term);
    return '%' . mysqli_real_escape_string($link, $term) . '%';
}

function cv_html($value)
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$where = array();

$globalSearch = trim((string) ($_GET['search']['value'] ?? ''));
if ($globalSearch !== '') {
    $like = cv_like_term($dbc, $globalSearch);
    $parts = array();
    foreach ($searchExprs as $expr) {
        $parts[] = $expr . " LIKE '" . $like . "'";
    }
    $where[] = '(' . implode(' OR ', $parts) . ')';
}

foreach ($searchExprs as $index => $expr) {
    $columnSearch = trim((string) ($_GET['columns'][$index]['search']['value'] ?? ''));
    if ($columnSearch !== '') {
        $where[] = $expr . " LIKE '" . cv_like_term($dbc, $columnSearch) . "'";
    }
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$orderIndex = (int) ($_GET['order'][0]['column'] ?? 0);
if (!isset($orderExprs[$orderIndex])) {
    $orderIndex = 0;
}
$orderDir = (strtolower((string) ($_GET['order'][0]['dir'] ?? 'asc')) === 'desc') ? 'DESC' : 'ASC';
$orderSql = ' ORDER BY ' . $orderExprs[$orderIndex] . ' ' . $orderDir;

$totalRow = mysqli_fetch_row(mysqli_query($dbc, 'SELECT COUNT(*) FROM claims'));
$recordsTotal = (int) ($totalRow[0] ?? 0);
$recordsFiltered = $recordsTotal;
if ($whereSql !== '') {
    $filteredRow = mysqli_fetch_row(mysqli_query($dbc, 'SELECT COUNT(*) FROM claims' . $whereSql));
    $recordsFiltered = (int) ($filteredRow[0] ?? 0);
}

$selectSql = 'SELECT idclaims, category, Claimant, datereported, county, subcounty, '
    . 'exactlocation, ' . $statusExpr . ' AS display_status '
    . 'FROM claims' . $whereSql . $orderSql;

if ($csvMode) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="all_claims_' . date('Ymd_His') . '.csv"');

    $out = fopen('php://output', 'w');
    fputcsv($out, array('Task ID', 'Category', 'Name', 'Date Reported', 'County', 'Sub-County', 'Exact Location', 'Status'), ',', '"', '\\');
    $result = mysqli_query($dbc, $selectSql);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            fputcsv($out, array(
                'TAS' . $row['idclaims'],
                $row['category'] ?? '',
                $row['Claimant'] ?? '',
                $row['datereported'] ?? '',
                $row['county'] ?? '',
                $row['subcounty'] ?? '',
                $row['exactlocation'] ?? '',
                $row['display_status'] ?? ''
            ), ',', '"', '\\');
        }
    }
    fclose($out);
    exit;
}

$start = max(0, (int) ($_GET['start'] ?? 0));
$length = (int) ($_GET['length'] ?? 25);
if ($length < 1) {
    $length = 25;
}
if ($length > 500) {
    $length = 500;
}

$result = mysqli_query($dbc, $selectSql . ' LIMIT ' . $start . ', ' . $length);
$data = array();
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = array(
            'TAS' . $row['idclaims'],
            cv_html($row['category']),
            cv_html($row['Claimant']),
            cv_html($row['datereported']),
            cv_html($row['county']),
            cv_html($row['subcounty']),
            cv_html($row['exactlocation']),
            cv_html($row['display_status']),
            '<a href="vClaim_Details?case=' . rawurlencode(base64_encode((string) $row['idclaims'])) . '">Details</a>'
        );
    }
}

echo json_encode(array(
    'draw' => $draw,
    'recordsTotal' => $recordsTotal,
    'recordsFiltered' => $recordsFiltered,
    'data' => $data
), JSON_UNESCAPED_SLASHES);
