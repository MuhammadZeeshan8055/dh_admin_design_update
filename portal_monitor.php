<?php
include('database/db_connection.php');
include('session.php');
include('attendance_system/database.php');

if ($userrole != 'Super Admin') {
    header('Location: index.php');
    exit();
}

$obj = new Database();

$filter_user = isset($_GET['user_id']) ? trim($_GET['user_id']) : '';
$filter_status = isset($_GET['status']) ? trim($_GET['status']) : '';

$where = "case_source='portal'";
if ($filter_user !== '') {
    $uid = mysqli_real_escape_string($con, $filter_user);
    $where .= " AND created_by_user_id='$uid'";
}
if ($filter_status !== '' && $filter_status !== 'All') {
    $st = mysqli_real_escape_string($con, $filter_status);
    $where .= " AND status='$st'";
}

$obj->select('new_case_details', '*', null, $where, 'id DESC', 0);
$rows = $obj->getResult();
if (!is_array($rows)) {
    $rows = array();
}

// Portal users list for filter dropdown
$obj->select('users', 'user_id, firstname, lastname, email', null, "access_mode='portal_turkey'", 'firstname ASC', 0);
$portal_users = $obj->getResult();
if (!is_array($portal_users)) {
    $portal_users = array();
}
?>
<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1" />
   <link rel="icon" href="assets/images/favicon.ico">
   <title>Turkey Portal Monitor</title>
   <?php include('components/theme_head.php'); ?>
   <link rel="stylesheet" href="assets/js/jquery-ui/css/no-theme/jquery-ui-1.10.3.custom.min.css">
   <link rel="stylesheet" href="assets/css/font-icons/entypo/css/entypo.css">
   <link rel="stylesheet" href="assets/css/bootstrap.css">
   <link rel="stylesheet" href="assets/css/neon-core.css">
   <link rel="stylesheet" href="assets/css/neon-theme.css">
   <link rel="stylesheet" href="assets/css/neon-forms.css">
   <link rel="stylesheet" href="assets/css/custom.css">
   <link rel="stylesheet" href="assets/js/datatables/datatables.css">
   <script src="assets/js/jquery-1.11.3.min.js"></script>
</head>
<body class="page-body">
   <div class="page-container">
      <div class="sidebar-menu">
         <?php include('components/sidebar.php'); ?>
      </div>
      <div class="main-content">
         <?php include('components/header.php'); ?>
         <hr/>

         <h3>Turkey Portal Monitor</h3>
         <p>Portal cases only. Live Country → TURKEY records are not shown here.</p>

         <form method="get" class="form-inline" style="margin-bottom:20px;">
            <div class="form-group">
               <label>Portal User</label>
               <select name="user_id" class="form-control">
                  <option value="">All portal users</option>
                  <?php foreach ($portal_users as $pu) { ?>
                     <option value="<?= (int)$pu['user_id']; ?>" <?= ($filter_user == $pu['user_id']) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($pu['firstname'] . ' ' . $pu['lastname'] . ' (' . $pu['email'] . ')'); ?>
                     </option>
                  <?php } ?>
               </select>
            </div>
            <div class="form-group" style="margin-left:10px;">
               <label>Status</label>
               <input type="text" name="status" class="form-control" value="<?= htmlspecialchars($filter_status); ?>" placeholder="e.g. Applied">
            </div>
            <button type="submit" class="btn btn-info" style="margin-left:10px;">Filter</button>
            <a href="portal_monitor" class="btn btn-default" style="margin-left:5px;">Reset</a>
         </form>

         <table class="table table-bordered datatable" id="portal-monitor-table">
            <thead>
               <tr>
                  <th>S.no</th>
                  <th>ID</th>
                  <th>Name</th>
                  <th>PP NO</th>
                  <th>Tracking Id</th>
                  <th>Care Of</th>
                  <th>Submission Date</th>
                  <th>PNR</th>
                  <th>Reference No</th>
                  <th>Country</th>
                  <th>Status</th>
                  <th>Entered By</th>
                  <th>Created By User ID</th>
                  <th>Entry Date</th>
               </tr>
            </thead>
            <tbody>
               <?php
               $i = 0;
               foreach ($rows as $row) {
                   if (($row['case_source'] ?? '') !== 'portal') {
                       continue;
                   }
                   $i++;
               ?>
               <tr>
                  <td><?= $i; ?></td>
                  <td><?= (int)$row['id']; ?></td>
                  <td><?= htmlspecialchars($row['name'] ?? ''); ?></td>
                  <td><?= htmlspecialchars($row['pp_no'] ?? ''); ?></td>
                  <td><?= htmlspecialchars($row['tracking_id'] ?? ''); ?></td>
                  <td><?= htmlspecialchars($row['care_of'] ?? ''); ?></td>
                  <td><?= htmlspecialchars($row['submission_date'] ?? ''); ?></td>
                  <td><?= htmlspecialchars($row['pnr_number'] ?? ''); ?></td>
                  <td><?= htmlspecialchars($row['reference_number'] ?? ''); ?></td>
                  <td><?= htmlspecialchars($row['country'] ?? ''); ?></td>
                  <td><?= htmlspecialchars($row['status'] ?? ''); ?></td>
                  <td><?= htmlspecialchars($row['entered_by'] ?? ''); ?></td>
                  <td><?= htmlspecialchars($row['created_by_user_id'] ?? ''); ?></td>
                  <td><?= htmlspecialchars($row['entry_date'] ?? ''); ?></td>
               </tr>
               <?php } ?>
            </tbody>
         </table>

         <?php include('components/footer.php'); ?>
      </div>
   </div>

   <script src="assets/js/gsap/TweenMax.min.js"></script>
   <script src="assets/js/jquery-ui/js/jquery-ui-1.10.3.minimal.min.js"></script>
   <script src="assets/js/bootstrap.js"></script>
   <script src="assets/js/joinable.js"></script>
   <script src="assets/js/resizeable.js"></script>
   <script src="assets/js/neon-api.js"></script>
   <script src="assets/js/datatables/datatables.js"></script>
   <script src="assets/js/neon-custom.js"></script>
   <script>
      jQuery(document).ready(function ($) {
         $('#portal-monitor-table').DataTable({
            dom: 'Bfrtip',
            buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5']
         });
      });
   </script>
</body>
</html>
