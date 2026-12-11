<?php
/**
 * Safe one-time setup for Turkey Portal.
 * Open once in browser (local/live), then delete this file.
 */
include(__DIR__ . '/db_connection.php');

function column_exists($con, $table, $column)
{
    $table = mysqli_real_escape_string($con, $table);
    $column = mysqli_real_escape_string($con, $column);
    $sql = "SHOW COLUMNS FROM `$table` LIKE '$column'";
    $result = mysqli_query($con, $sql);
    return $result && mysqli_num_rows($result) > 0;
}

function index_exists($con, $table, $index)
{
    $table = mysqli_real_escape_string($con, $table);
    $index = mysqli_real_escape_string($con, $index);
    $sql = "SHOW INDEX FROM `$table` WHERE Key_name = '$index'";
    $result = mysqli_query($con, $sql);
    return $result && mysqli_num_rows($result) > 0;
}

echo "<h3>Turkey Portal Setup</h3><pre>";

if (!column_exists($con, 'users', 'access_mode')) {
    $ok = mysqli_query($con, "ALTER TABLE users ADD COLUMN access_mode VARCHAR(32) NOT NULL DEFAULT 'main'");
    echo $ok ? "OK: users.access_mode added\n" : "FAIL users.access_mode: " . mysqli_error($con) . "\n";
} else {
    echo "SKIP: users.access_mode already exists\n";
}

if (!column_exists($con, 'new_case_details', 'case_source')) {
    $ok = mysqli_query($con, "ALTER TABLE new_case_details ADD COLUMN case_source VARCHAR(16) NOT NULL DEFAULT 'main'");
    echo $ok ? "OK: new_case_details.case_source added\n" : "FAIL case_source: " . mysqli_error($con) . "\n";
} else {
    echo "SKIP: new_case_details.case_source already exists\n";
}

if (!column_exists($con, 'new_case_details', 'created_by_user_id')) {
    $ok = mysqli_query($con, "ALTER TABLE new_case_details ADD COLUMN created_by_user_id INT NULL");
    echo $ok ? "OK: new_case_details.created_by_user_id added\n" : "FAIL created_by_user_id: " . mysqli_error($con) . "\n";
} else {
    echo "SKIP: new_case_details.created_by_user_id already exists\n";
}

if (!index_exists($con, 'new_case_details', 'idx_case_source')) {
    $ok = mysqli_query($con, "ALTER TABLE new_case_details ADD INDEX idx_case_source (case_source)");
    echo $ok ? "OK: idx_case_source added\n" : "FAIL idx_case_source: " . mysqli_error($con) . "\n";
} else {
    echo "SKIP: idx_case_source already exists\n";
}

if (!index_exists($con, 'new_case_details', 'idx_created_by_user_id')) {
    $ok = mysqli_query($con, "ALTER TABLE new_case_details ADD INDEX idx_created_by_user_id (created_by_user_id)");
    echo $ok ? "OK: idx_created_by_user_id added\n" : "FAIL idx_created_by_user_id: " . mysqli_error($con) . "\n";
} else {
    echo "SKIP: idx_created_by_user_id already exists\n";
}

$email = 'turkey.portal@dhothar.local';
$check = mysqli_query($con, "SELECT user_id FROM users WHERE email='$email' LIMIT 1");
if ($check && mysqli_num_rows($check) > 0) {
    $row = mysqli_fetch_assoc($check);
    echo "SKIP: portal user already exists (user_id={$row['user_id']})\n";
} else {
    $password = md5('Turkey@123');
    $date = date('Y-m-d');
    $sql = "INSERT INTO users (
        firstname, lastname, email, profile, password, register_date,
        only_view, can_add, can_update, can_delete,
        manage_petty_cash, manage_accounts, role, access_mode
    ) VALUES (
        'Turkey', 'Portal', '$email', 'default_profile.png', '$password', '$date',
        'on', 'on', 'on', '',
        '', '', '', 'portal_turkey'
    )";
    $ok = mysqli_query($con, $sql);
    if ($ok) {
        echo "OK: portal user created\n";
        echo "Email: turkey.portal@dhothar.local\n";
        echo "Password: Turkey@123\n";
        echo "New user_id: " . mysqli_insert_id($con) . "\n";
    } else {
        echo "FAIL user insert: " . mysqli_error($con) . "\n";
    }
}

echo "\nDone. Delete this file after running.\n</pre>";
