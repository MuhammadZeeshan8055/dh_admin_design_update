<?php
include('bootstrap.php');

// Which status list to show
$status = 'Total';
if (isset($_GET['status'])) {
    $status = $_GET['status'];
}

// Start with portal cases only
$where = "case_source='portal' AND country='TURKEY'";

if ($status == 'Total') {
    // all portal cases
} elseif ($status == 'Ready To Apply') {
    $where = $where . " AND status='Ready To Apply' AND docs_missing!='Yes'";
} elseif ($status == 'Yes') {
    $where = $where . " AND docs_missing='Yes' AND status NOT IN ('Returned','Fly')";
} elseif ($status == 'passport_expiry_under_year') {
    $where = $where . " AND pp_expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 1 YEAR) AND status NOT IN ('Returned','Fly')";
} elseif ($status == 'PNR Generated') {
    $where = $where . " AND status='PNR Generated'";
} elseif ($status == 'Reference Number Generated') {
    $where = $where . " AND status='Reference Number Generated'";
} else {
    $status_safe = mysqli_real_escape_string($con, $status);
    $where = $where . " AND status='$status_safe'";
}

// Get rows
$obj->select('new_case_details', '*', null, $where, 'id DESC', 0);
$rows = $obj->getResult();

if (!is_array($rows)) {
    $rows = array();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1" />
   <link rel="icon" href="../assets/images/favicon.ico">
   <title>Dhothar International | Turkey Portal Cases</title>
   <link rel="stylesheet" href="../assets/js/jquery-ui/css/no-theme/jquery-ui-1.10.3.custom.min.css">
   <link rel="stylesheet" href="../assets/css/font-icons/entypo/css/entypo.css">
   <link rel="stylesheet" href="../assets/css/bootstrap.css">
   <link rel="stylesheet" href="../assets/css/neon-core.css">
   <link rel="stylesheet" href="../assets/css/custom.css">
   <link rel="stylesheet" href="../assets/js/datatables/datatables.css">
   <?php include('../components/theme_head.php'); ?>
   <script src="../assets/js/jquery-1.11.3.min.js"></script>
</head>
<body class="dh-dashboard">
   <div class="page-container">
      <div class="sidebar-menu">
         <?php include('components/sidebar.php'); ?>
      </div>
      <div class="main-content">
         <?php include('components/header.php'); ?>

         <div class="dh-dash-welcome dh-animate">
            <div>
               <span class="dh-brand">Dhothar</span>
               <h1><?php echo htmlspecialchars($status); ?></h1>
               <p>Turkey Portal cases — <?php echo count($rows); ?> record(s).</p>
            </div>
         </div>

         <p>
            <a href="dashboard.php" class="btn btn-default btn-sm">&larr; Back to Dashboard</a>
            <a href="add_case.php" class="btn btn-success btn-sm">Add New Case</a>
         </p>
         <br/>

         <table class="table table-bordered datatable" id="portal-cases-table">
            <thead>
               <tr>
                  <th>S.no</th>
                  <th>Name</th>
                  <th>Father Name</th>
                  <th>PP NO</th>
                  <th>PP Expiry</th>
                  <th>Tracking Id</th>
                  <th>Care Of</th>
                  <th>Submission Date</th>
                  <th>PNR</th>
                  <th>Reference No</th>
                  <th>Entered By</th>
                  <th>Status</th>
                  <th>Action</th>
               </tr>
            </thead>
            <tbody>
               <?php
               $i = 0;
               foreach ($rows as $row) {
                   $i++;
               ?>
               <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php echo $row['name']; ?></td>
                  <td><?php echo $row['fname']; ?></td>
                  <td><?php echo $row['pp_no']; ?></td>
                  <td><?php echo $row['pp_expiry']; ?></td>
                  <td><?php echo $row['tracking_id']; ?></td>
                  <td><?php echo $row['care_of']; ?></td>
                  <td><?php echo $row['submission_date']; ?></td>
                  <td><?php echo $row['pnr_number']; ?></td>
                  <td><?php echo $row['reference_number']; ?></td>
                  <td><?php echo $row['entered_by']; ?></td>
                  <td>
                     <?php if ($row['status'] == 'Returned') { ?>
                        <button class="btn btn-danger btn-xs"><?php echo $row['status']; ?></button>
                     <?php } else { ?>
                        <button class="btn btn-primary btn-xs"><?php echo $row['status']; ?></button>
                     <?php } ?>
                  </td>
                  <td>
                     <a href="edit_case.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-xs">Edit</a>
                     <?php if ($can_delete == 'on' || $is_super_admin == 1) { ?>
                        <a href="delete_case.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-xs" onclick="return confirm('Mark this case as Returned?');">Delete</a>
                     <?php } ?>
                  </td>
               </tr>
               <?php } ?>
            </tbody>
         </table>

         <footer class="main">
            &copy; <strong>Dhothar International</strong> — Turkey Portal
         </footer>
      </div>
   </div>

   <script src="../assets/js/gsap/TweenMax.min.js"></script>
   <script src="../assets/js/jquery-ui/js/jquery-ui-1.10.3.minimal.min.js"></script>
   <script src="../assets/js/bootstrap.js"></script>
   <script src="../assets/js/joinable.js"></script>
   <script src="../assets/js/resizeable.js"></script>
   <script src="../assets/js/neon-api.js"></script>
   <script src="../assets/js/datatables/datatables.js"></script>
   <script src="../assets/js/neon-custom.js"></script>
   <script>
      jQuery(document).ready(function ($) {
         $('#portal-cases-table').DataTable({
            dom: 'Bfrtip',
            buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5']
         });
      });
   </script>
</body>
</html>
