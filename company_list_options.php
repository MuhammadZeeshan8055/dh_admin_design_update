<?php
/**
 * Fresh company (and trade) <option> HTML for Assign/Edit dropdowns.
 * Avoids stale lists after company_list / trade changes.
 */
include('database/db_connection.php');
include('session.php');
session_write_close();

header('Content-Type: application/json; charset=utf-8');

$companies = '<option value="">Select Company</option>';
$co_q = mysqli_query($con, "SELECT company_name FROM company_list WHERE company_name <> '' ORDER BY company_name");
if ($co_q) {
	while ($co = mysqli_fetch_assoc($co_q)) {
		$cn = htmlspecialchars(trim($co['company_name']), ENT_QUOTES, 'UTF-8');
		if ($cn === '') {
			continue;
		}
		$companies .= "<option value=\"{$cn}\">{$cn}</option>";
	}
}

$trades = '<option value="">Select Trade</option>';
$tr_q = mysqli_query($con, "SELECT trade FROM trade WHERE trade <> '' ORDER BY trade");
if ($tr_q) {
	while ($tr = mysqli_fetch_assoc($tr_q)) {
		$tn = htmlspecialchars(trim($tr['trade']), ENT_QUOTES, 'UTF-8');
		if ($tn === '') {
			continue;
		}
		$trades .= "<option value=\"{$tn}\">{$tn}</option>";
	}
}

echo json_encode(array(
	'companies' => $companies,
	'trades' => $trades,
));
