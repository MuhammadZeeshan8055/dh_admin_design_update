<?php
/**
 * Add Turkey portal process fields (safe / re-runnable).
 * Open once, then delete this file.
 */
include(__DIR__ . '/db_connection.php');

function column_exists($con, $table, $column)
{
    $table = mysqli_real_escape_string($con, $table);
    $column = mysqli_real_escape_string($con, $column);
    $result = mysqli_query($con, "SHOW COLUMNS FROM `$table` LIKE '$column'");
    return $result && mysqli_num_rows($result) > 0;
}

echo "<h3>Turkey Portal Extra Fields</h3><pre>";

$fields = array(
    'pnr_number' => "ALTER TABLE new_case_details ADD COLUMN pnr_number VARCHAR(100) NULL AFTER apply_date",
    'reference_number' => "ALTER TABLE new_case_details ADD COLUMN reference_number VARCHAR(100) NULL AFTER pnr_number",
    'submission_date' => "ALTER TABLE new_case_details ADD COLUMN submission_date DATE NULL AFTER reference_number"
);

foreach ($fields as $col => $sql) {
    if (!column_exists($con, 'new_case_details', $col)) {
        $ok = mysqli_query($con, $sql);
        echo $ok ? "OK: $col added\n" : "FAIL $col: " . mysqli_error($con) . "\n";
    } else {
        echo "SKIP: $col already exists\n";
    }
}

echo "\nDone. Delete this file after running.\n</pre>";
