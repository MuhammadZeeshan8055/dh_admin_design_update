<?php
include('bootstrap.php');

// Only when form is submitted
if (!isset($_POST['new_case_entry'])) {
    header('Location: add_case.php');
    exit();
}

// Get form values (same style as save_form.php)
$name = strtoupper($_POST['name']);
$fname = strtoupper($_POST['fname']);
$pp_no = strtoupper($_POST['pp_no']);
$pp_expiry = $_POST['pp_expiry'];
$tracking_id = strtoupper($_POST['tracking_id']);
$new_case_date = $_POST['new_case_date'];
$date_of_birth = $_POST['date_of_birth'];
$client_age = $_POST['client_age'];
$care_of = strtoupper($_POST['care_of']);
$trade = '';
if (isset($_POST['trade'])) {
    $trade = strtoupper($_POST['trade']);
}
$mobile_no_1 = $_POST['mobile_no_1'];
$mobile_no_2 = '';
if (isset($_POST['mobile_no_2'])) {
    $mobile_no_2 = $_POST['mobile_no_2'];
}
$missing_documents = '';
if (isset($_POST['missing_documents'])) {
    $missing_documents = strtoupper($_POST['missing_documents']);
}
$first_character_expiry = '';
if (isset($_POST['first_character_expiry'])) {
    $first_character_expiry = $_POST['first_character_expiry'];
}

// Missing docs checkbox
$docs_missing = 'No';
if (isset($_POST['missing'])) {
    $docs_missing = 'Yes';
}

$entered_by = $firstname . ' ' . $lastname;
$entry_date = date('Y-m-d');

// Always force portal values
$country = 'TURKEY';
$case_source = 'portal';
$created_by_user_id = $userid;
$status = 'Ready To Apply';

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

// Check duplicate in portal only
$check_where = "name='$name' AND fname='$fname' AND pp_no='$pp_no' AND case_source='portal'";
$exists = $obj->count('new_case_details', 'id', $check_where);

if ($exists > 0) {
    echo '<script>';
    echo 'alert("User Details Already Exists in Portal");';
    echo 'window.location.href="add_case.php";';
    echo '</script>';
    exit();
}

// Insert using Database object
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
    'country' => $country,
    'first_character_expiry' => $first_character_expiry,
    'entered_by' => $entered_by,
    'entry_date' => $entry_date,
    'docs_missing' => $docs_missing,
    'status' => $status,
    'case_source' => $case_source,
    'created_by_user_id' => $created_by_user_id
);

$insert = $obj->insert('new_case_details', $data);

if ($insert == true) {
    echo '<script>';
    echo 'alert("Data Submitted Successfully");';
    echo 'window.location.href="add_case.php";';
    echo '</script>';
} else {
    echo '<script>';
    echo 'alert("Data Not Submitted");';
    echo 'window.location.href="add_case.php";';
    echo '</script>';
}
?>
