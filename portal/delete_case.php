<?php
include('bootstrap.php');

// Check delete permission
if ($can_delete != 'on' && $is_super_admin == 0) {
    echo '<script>';
    echo 'alert("No delete permission");';
    echo 'window.location.href="status_wise.php?status=Total";';
    echo '</script>';
    exit();
}

$id = $_GET['id'];

// Check this is a portal case
$check_where = "id='$id' AND case_source='portal' AND country='TURKEY'";
$exists = $obj->count('new_case_details', 'id', $check_where);

if ($exists == 0) {
    echo '<script>';
    echo 'alert("Case not found in portal");';
    echo 'window.location.href="status_wise.php?status=Total";';
    echo '</script>';
    exit();
}

// Soft delete = mark as Returned
$updated_by = $firstname . ' ' . $lastname;
$today = date('Y-m-d');

$data = array(
    'status' => 'Returned',
    'status_changed_by' => $updated_by,
    'status_updated_at' => $today,
    'updated_by' => $updated_by,
    'updated_on' => $today
);

$where = "id='$id' AND case_source='portal'";
$update = $obj->update('new_case_details', $data, $where);

if ($update == true) {
    echo '<script>';
    echo 'alert("Case marked as Returned");';
    echo 'window.location.href="status_wise.php?status=Total";';
    echo '</script>';
} else {
    echo '<script>';
    echo 'alert("Delete failed");';
    echo 'window.location.href="status_wise.php?status=Total";';
    echo '</script>';
}
?>
