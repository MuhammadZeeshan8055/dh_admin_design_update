<?php
// Common file for all portal pages
include('../database/db_connection.php');
include('../session.php');
include('../attendance_system/database.php');

$obj = new Database();

// Default access
if (!isset($access_mode) || $access_mode == '') {
    $access_mode = 'main';
}

// Check who can open portal pages
$is_portal_user = 0;
$is_super_admin = 0;

if ($access_mode == 'portal_turkey') {
    $is_portal_user = 1;
}

if (isset($userrole) && $userrole == 'Super Admin') {
    $is_super_admin = 1;
}

// Block other users
if ($is_portal_user == 0 && $is_super_admin == 0) {
    header('Location: ../index.php');
    exit();
}

// Portal cases only (not main live Turkey records)
$portal_country = 'TURKEY';
$portal_source = 'portal';
$portal_where = "case_source='portal' AND country='TURKEY'";
?>
