<?php
include('bootstrap.php');

// Only when update form is submitted
if (!isset($_POST['update_case'])) {
    header('Location: status_wise.php?status=Total');
    exit();
}

$id = $_POST['id'];

// Check this case is a portal case
$check_where = "id='$id' AND case_source='portal' AND country='TURKEY'";
$exists = $obj->count('new_case_details', 'id', $check_where);

if ($exists == 0) {
    echo '<script>';
    echo 'alert("Case not found in portal");';
    echo 'window.location.href="status_wise.php?status=Total";';
    echo '</script>';
    exit();
}

// Get form values
$name = strtoupper($_POST['name']);
$fname = strtoupper($_POST['fname']);
$pp_no = strtoupper($_POST['pp_no']);
$pp_expiry = $_POST['pp_expiry'];
$tracking_id = $_POST['tracking_id'];
$new_case_date = $_POST['new_case_date'];
$date_of_birth = $_POST['date_of_birth'];
$client_age = $_POST['client_age'];
$care_of = strtoupper($_POST['care_of']);
$trade = $_POST['trade'];
$mobile_no_1 = $_POST['mobile_no_1'];
$mobile_no_2 = $_POST['mobile_no_2'];
$missing_documents = $_POST['missing_documents'];
$first_character_expiry = $_POST['first_character_expiry'];
$apply_date = $_POST['apply_date'];
$submission_date = $_POST['submission_date'];
$pnr_number = strtoupper($_POST['pnr_number']);
$reference_number = strtoupper($_POST['reference_number']);
$visa_issue_date = $_POST['visa_issue_date'];
$visa_expiry_date = $_POST['visa_expiry_date'];
$comments = $_POST['comments'];
$status = $_POST['status'];

// Docs missing checkbox
$docs_missing = 'No';
if (isset($_POST['docs_missing_flag'])) {
    $docs_missing = 'Yes';
}

// Simple status check
if ($status == '') {
    $status = 'Ready To Apply';
}

$updated_by = $firstname . ' ' . $lastname;
$current_date = date('Y-m-d');

// Make safe for SQL
$name = mysqli_real_escape_string($con, $name);
$fname = mysqli_real_escape_string($con, $fname);
$pp_no = mysqli_real_escape_string($con, $pp_no);
$pp_expiry = mysqli_real_escape_string($con, $pp_expiry);
$tracking_id = mysqli_real_escape_string($con, $tracking_id);
$new_case_date = mysqli_real_escape_string($con, $new_case_date);
$date_of_birth = mysqli_real_escape_string($con, $date_of_birth);
$client_age = mysqli_real_escape_string($con, $client_age);
$care_of = mysqli_real_escape_string($con, $care_of);
$trade = mysqli_real_escape_string($con, $trade);
$mobile_no_1 = mysqli_real_escape_string($con, $mobile_no_1);
$mobile_no_2 = mysqli_real_escape_string($con, $mobile_no_2);
$missing_documents = mysqli_real_escape_string($con, $missing_documents);
$first_character_expiry = mysqli_real_escape_string($con, $first_character_expiry);
$apply_date = mysqli_real_escape_string($con, $apply_date);
$submission_date = mysqli_real_escape_string($con, $submission_date);
$pnr_number = mysqli_real_escape_string($con, $pnr_number);
$reference_number = mysqli_real_escape_string($con, $reference_number);
$visa_issue_date = mysqli_real_escape_string($con, $visa_issue_date);
$visa_expiry_date = mysqli_real_escape_string($con, $visa_expiry_date);
$comments = mysqli_real_escape_string($con, $comments);
$status = mysqli_real_escape_string($con, $status);

// Get old status
$obj->select('new_case_details', 'status, status_updated_at', null, "id='$id'", null, 0);
$old_rows = $obj->getResult();
$old_status = $old_rows[0]['status'];
$old_status_updated_at = $old_rows[0]['status_updated_at'];

// If status changed, update the date
$status_updated_at = $old_status_updated_at;
if ($status != $old_status) {
    $status_updated_at = $current_date;
}

// Update using Database object (portal rows only)
$data = array(
    'name' => $name,
    'fname' => $fname,
    'pp_no' => $pp_no,
    'pp_expiry' => $pp_expiry,
    'tracking_id' => $tracking_id,
    'new_case_date' => $new_case_date,
    'date_of_birth' => $date_of_birth,
    'client_age' => $client_age,
    'care_of' => $care_of,
    'trade' => $trade,
    'mobile_no_1' => $mobile_no_1,
    'mobile_no_2' => $mobile_no_2,
    'missing_documents' => $missing_documents,
    'docs_missing' => $docs_missing,
    'first_character_expiry' => $first_character_expiry,
    'apply_date' => $apply_date,
    'submission_date' => $submission_date,
    'pnr_number' => $pnr_number,
    'reference_number' => $reference_number,
    'visa_issue_date' => $visa_issue_date,
    'visa_expiry_date' => $visa_expiry_date,
    'comments' => $comments,
    'status' => $status,
    'status_changed_by' => $updated_by,
    'status_updated_at' => $status_updated_at,
    'updated_by' => $updated_by,
    'updated_on' => $current_date,
    'country' => 'TURKEY',
    'case_source' => 'portal'
);

$where = "id='$id' AND case_source='portal'";
$update = $obj->update('new_case_details', $data, $where);

if ($update == true) {
    echo '<script>';
    echo 'alert("Case Updated Successfully");';
    echo 'window.location.href="edit_case.php?id=' . $id . '";';
    echo '</script>';
} else {
    echo '<script>';
    echo 'alert("Update Failed");';
    echo 'window.location.href="edit_case.php?id=' . $id . '";';
    echo '</script>';
}
?>
