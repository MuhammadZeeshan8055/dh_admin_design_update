<?php
include('bootstrap.php');

// Get case id from url
$id = $_GET['id'];

// Load only portal case
$where = "id='$id' AND case_source='portal' AND country='TURKEY'";
$obj->select('new_case_details', '*', null, $where, null, 0);
$rows = $obj->getResult();

if (count($rows) == 0) {
    echo '<script>';
    echo 'alert("Case not found in portal");';
    echo 'window.location.href="status_wise.php?status=Total";';
    echo '</script>';
    exit();
}

$row = $rows[0];

// Care of list
$obj->select('care_off_persons', '*', null, null, null, 0);
$care_of = $obj->getResult();

// Portal status list
$portal_statuses = array(
    'Ready To Apply',
    'Applied',
    'PNR Generated',
    'Reference Number Generated',
    'Visa Issued',
    'Return From Embassy',
    'Fly',
    'Returned'
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1" />
   <link rel="icon" href="../assets/images/favicon.ico">
   <title>Dhothar International | Edit Case</title>
   <link rel="stylesheet" href="../assets/js/jquery-ui/css/no-theme/jquery-ui-1.10.3.custom.min.css">
   <link rel="stylesheet" href="../assets/css/font-icons/entypo/css/entypo.css">
   <link rel="stylesheet" href="../assets/css/bootstrap.css">
   <link rel="stylesheet" href="../assets/css/neon-core.css">
   <link rel="stylesheet" href="../assets/css/custom.css">
   <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
   <?php include('../components/theme_head.php'); ?>
   <script src="../assets/js/jquery-1.11.3.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
               <h1>Edit Case #<?= (int)$row['id']; ?></h1>
               <p>Update Turkey Portal case details and status.</p>
            </div>
         </div>

         <div class="row">
            <div class="col-md-12">
               <div class="panel panel-primary" data-collapsed="0">
                  <div class="panel-heading">
                     <div class="panel-title">Edit Form</div>
                  </div>
                  <div class="panel-body">
                     <form action="update_case.php" method="post">
                        <input type="hidden" name="id" value="<?= (int)$row['id']; ?>">

                        <div class="row">
                           <div class="col-md-6">
                              <label>Name <span style="color:red">*</span></label>
                              <input type="text" name="name" required class="form-control" value="<?= htmlspecialchars($row['name'] ?? ''); ?>">
                           </div>
                           <div class="col-md-6">
                              <label>Father Name <span style="color:red">*</span></label>
                              <input type="text" name="fname" required class="form-control" value="<?= htmlspecialchars($row['fname'] ?? ''); ?>">
                           </div>
                        </div>
                        <br/>

                        <div class="row">
                           <div class="col-md-6">
                              <label>PP NO <span style="color:red">*</span></label>
                              <input type="text" name="pp_no" required class="form-control" value="<?= htmlspecialchars($row['pp_no'] ?? ''); ?>">
                           </div>
                           <div class="col-md-6">
                              <label>PP Expiry <span style="color:red">*</span></label>
                              <input type="date" name="pp_expiry" required class="form-control" value="<?= htmlspecialchars($row['pp_expiry'] ?? ''); ?>">
                           </div>
                        </div>
                        <br/>

                        <div class="row">
                           <div class="col-md-6">
                              <label>Tracking Id</label>
                              <input type="text" name="tracking_id" class="form-control" value="<?= htmlspecialchars($row['tracking_id'] ?? ''); ?>">
                           </div>
                           <div class="col-md-6">
                              <label>New Case Date</label>
                              <input type="date" name="new_case_date" class="form-control" value="<?= htmlspecialchars($row['new_case_date'] ?? ''); ?>">
                           </div>
                        </div>
                        <br/>

                        <div class="row">
                           <div class="col-md-6">
                              <label>Date Of Birth</label>
                              <input type="date" name="date_of_birth" class="form-control" value="<?= htmlspecialchars($row['date_of_birth'] ?? ''); ?>">
                           </div>
                           <div class="col-md-6">
                              <label>Age</label>
                              <input type="text" name="client_age" class="form-control" value="<?= htmlspecialchars($row['client_age'] ?? ''); ?>">
                           </div>
                        </div>
                        <br/>

                        <div class="row">
                           <div class="col-md-6">
                              <label>Care Of</label>
                              <select name="care_of" class="js-example-basic-single form-control">
                                 <option value="">Search Care of</option>
                                 <?php foreach ($care_of as $c) {
                                    $sel = (($row['care_of'] ?? '') === $c['name']) ? 'selected' : '';
                                 ?>
                                    <option value="<?= htmlspecialchars($c['name']); ?>" <?= $sel; ?>><?= htmlspecialchars($c['name']); ?></option>
                                 <?php } ?>
                                 <?php if (!empty($row['care_of'])) { ?>
                                    <option value="<?= htmlspecialchars($row['care_of']); ?>" selected><?= htmlspecialchars($row['care_of']); ?></option>
                                 <?php } ?>
                              </select>
                           </div>
                           <div class="col-md-6">
                              <label>Trade</label>
                              <input type="text" name="trade" class="form-control" value="<?= htmlspecialchars($row['trade'] ?? ''); ?>">
                           </div>
                        </div>
                        <br/>

                        <div class="row">
                           <div class="col-md-6">
                              <label>Mobile No 1</label>
                              <input type="text" name="mobile_no_1" class="form-control" value="<?= htmlspecialchars($row['mobile_no_1'] ?? ''); ?>">
                           </div>
                           <div class="col-md-6">
                              <label>Mobile No 2</label>
                              <input type="text" name="mobile_no_2" class="form-control" value="<?= htmlspecialchars($row['mobile_no_2'] ?? ''); ?>">
                           </div>
                        </div>
                        <br/>

                        <div class="row">
                           <div class="col-md-6">
                              <label>First Character Expiry</label>
                              <input type="date" name="first_character_expiry" class="form-control" value="<?= htmlspecialchars($row['first_character_expiry'] ?? ''); ?>">
                           </div>
                           <div class="col-md-6">
                              <label>Country</label>
                              <input type="text" class="form-control" value="TURKEY" readonly>
                           </div>
                        </div>
                        <br/>

                        <div class="row">
                           <div class="col-md-6">
                              <label>Status</label>
                              <select name="status" id="portal_status" class="form-control" required>
                                 <?php foreach ($portal_statuses as $st) {
                                    $sel = (($row['status'] ?? '') === $st) ? 'selected' : '';
                                 ?>
                                    <option value="<?= htmlspecialchars($st); ?>" <?= $sel; ?>><?= htmlspecialchars($st); ?></option>
                                 <?php } ?>
                              </select>
                           </div>
                           <div class="col-md-6">
                              <label>
                                 <input type="checkbox" name="docs_missing_flag" value="1" id="showInput" <?= (strtoupper($row['docs_missing'] ?? '') === 'YES') ? 'checked' : ''; ?>>
                                 Documents Missing?
                              </label>
                              <div id="inputContainer" style="margin-top:10px;<?= (strtoupper($row['docs_missing'] ?? '') === 'YES') ? '' : 'display:none;'; ?>">
                                 <label>Missing Documents</label>
                                 <input type="text" name="missing_documents" class="form-control" value="<?= htmlspecialchars($row['missing_documents'] ?? ''); ?>">
                              </div>
                           </div>
                        </div>
                        <br/>

                        <hr/>
                        <h4>Process Details <small>(after Applied)</small></h4>
                        <p class="text-muted">Fill these when status moves past Ready To Apply — same idea as main edit fields.</p>

                        <div class="row portal-process-fields">
                           <div class="col-md-4 field-apply">
                              <label>Apply Date</label>
                              <input type="date" name="apply_date" class="form-control" value="<?= htmlspecialchars($row['apply_date'] ?? ''); ?>">
                           </div>
                           <div class="col-md-4 field-submission">
                              <label>Submission Date</label>
                              <input type="date" name="submission_date" class="form-control" value="<?= htmlspecialchars($row['submission_date'] ?? ''); ?>">
                           </div>
                           <div class="col-md-4 field-pnr">
                              <label>PNR Number</label>
                              <input type="text" name="pnr_number" class="form-control" placeholder="Enter PNR" value="<?= htmlspecialchars($row['pnr_number'] ?? ''); ?>">
                           </div>
                        </div>
                        <br/>

                        <div class="row portal-process-fields">
                           <div class="col-md-4 field-reference">
                              <label>Reference Number</label>
                              <input type="text" name="reference_number" class="form-control" placeholder="Enter Reference Number" value="<?= htmlspecialchars($row['reference_number'] ?? ''); ?>">
                           </div>
                           <div class="col-md-4 field-visa">
                              <label>Visa Issue Date</label>
                              <input type="date" name="visa_issue_date" class="form-control" value="<?= htmlspecialchars($row['visa_issue_date'] ?? ''); ?>">
                           </div>
                           <div class="col-md-4 field-visa">
                              <label>Visa Expiry Date</label>
                              <input type="date" name="visa_expiry_date" class="form-control" value="<?= htmlspecialchars($row['visa_expiry_date'] ?? ''); ?>">
                           </div>
                        </div>
                        <br/>

                        <div class="row">
                           <div class="col-md-12">
                              <label>Comments</label>
                              <textarea name="comments" class="form-control" rows="3"><?= htmlspecialchars($row['comments'] ?? ''); ?></textarea>
                           </div>
                        </div>
                        <br/>

                        <div class="text-center">
                           <button type="submit" name="update_case" class="btn btn-success">Update Case</button>
                           <a href="status_wise.php?status=Total" class="btn btn-default">Back</a>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         </div>

         <footer class="main">
            &copy; <strong>Dhothar International</strong> — Turkey Portal
         </footer>
      </div>
   </div>

   <script src="../assets/js/bootstrap.js"></script>
   <script src="../assets/js/neon-api.js"></script>
   <script src="../assets/js/neon-custom.js"></script>
   <script>
      $(document).ready(function () {
         $('.js-example-basic-single').select2();
      });

      // Show / hide missing documents box
      document.getElementById('showInput').addEventListener('change', function () {
         if (this.checked) {
            document.getElementById('inputContainer').style.display = 'block';
         } else {
            document.getElementById('inputContainer').style.display = 'none';
         }
      });
   </script>
</body>
</html>
