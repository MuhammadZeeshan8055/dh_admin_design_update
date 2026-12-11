<?php
include('bootstrap.php');

// Care of dropdown list
$obj->select('care_off_persons', '*', null, null, null, 0);
$care_of = $obj->getResult();
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1" />
   <link rel="icon" href="../assets/images/favicon.ico">
   <title>Dhothar International | Add Case</title>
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
               <h1>Add New Case</h1>
               <p>Turkey Portal entry form — country is locked to TURKEY.</p>
            </div>
         </div>

         <div class="row">
            <div class="col-md-12">
               <div class="panel panel-primary" data-collapsed="0">
                  <div class="panel-heading">
                     <div class="panel-title">Entry Form</div>
                  </div>
                  <div class="panel-body">
                     <form action="save_case.php" method="post">
                        <div class="row">
                           <div class="col-md-6">
                              <label>Name <span style="color:red">*</span></label>
                              <input type="text" name="name" required class="form-control" placeholder="Enter Name">
                           </div>
                           <div class="col-md-6">
                              <label>Father Name <span style="color:red">*</span></label>
                              <input type="text" name="fname" required class="form-control" placeholder="Enter Father Name">
                           </div>
                        </div>
                        <br/>

                        <div class="row">
                           <div class="col-md-6">
                              <label>PP NO <span style="color:red">*</span></label>
                              <input type="text" name="pp_no" required class="form-control" placeholder="Enter PP NO">
                           </div>
                           <div class="col-md-6">
                              <label>PP Expiry <span style="color:red">*</span></label>
                              <input type="date" name="pp_expiry" required class="form-control">
                           </div>
                        </div>
                        <br/>

                        <div class="row">
                           <div class="col-md-6">
                              <label>Tracking Id <span style="color:red">*</span></label>
                              <input type="text" name="tracking_id" pattern="\d{4}" title="Please enter exactly 4 digits" required class="form-control" placeholder="4 digit tracking id">
                           </div>
                           <div class="col-md-6">
                              <label>New Case Date <span style="color:red">*</span></label>
                              <input type="date" name="new_case_date" required class="form-control">
                           </div>
                        </div>
                        <br/>

                        <div class="row">
                           <div class="col-md-6">
                              <label>Date Of Birth <span style="color:red">*</span></label>
                              <input type="date" name="date_of_birth" required class="form-control">
                           </div>
                           <div class="col-md-6">
                              <label>Age</label>
                              <input type="text" name="client_age" class="form-control" placeholder="Age" readonly>
                           </div>
                        </div>
                        <br/>

                        <div class="row">
                           <div class="col-md-6">
                              <label>Care Of <span style="color:red">*</span></label>
                              <select name="care_of" id="care_of" class="js-example-basic-single form-control" required>
                                 <option value="">Search Care of</option>
                                 <?php
                                 if (!empty($care_of)) {
                                    foreach ($care_of as $c) {
                                 ?>
                                    <option value="<?php echo $c['name']; ?>"><?php echo $c['name']; ?></option>
                                 <?php
                                    }
                                 }
                                 ?>
                              </select>
                           </div>
                           <div class="col-md-6">
                              <label>Trade</label>
                              <input type="text" name="trade" class="form-control" placeholder="Enter Trade">
                           </div>
                        </div>
                        <br/>

                        <div class="row">
                           <div class="col-md-6">
                              <label>Mobile No 1 <span style="color:red">*</span></label>
                              <input type="text" name="mobile_no_1" required pattern="^\d{4}\d{3}\d{4}$" class="form-control" placeholder="03001234567">
                           </div>
                           <div class="col-md-6">
                              <label>Mobile No 2</label>
                              <input type="text" name="mobile_no_2" pattern="^\d{4}\d{3}\d{4}$" class="form-control" placeholder="03001234567">
                           </div>
                        </div>
                        <br/>

                        <div class="row">
                           <div class="col-md-6">
                              <label>First Character Issue Date</label>
                              <input type="date" name="first_character_issue_date" id="first_character_issue_date" class="form-control">
                           </div>
                           <div class="col-md-6">
                              <label>First Character Expiry</label>
                              <input type="date" name="first_character_expiry" id="first_character_expiry" class="form-control">
                           </div>
                        </div>
                        <br/>

                        <div class="row">
                           <div class="col-md-6">
                              <label>
                                 <input type="checkbox" name="missing" value="Documents Missing" id="showInput"> Any Documents Missing?
                              </label>
                              <div id="inputContainer" class="hidden" style="margin-top:10px;">
                                 <label>Missing Documents</label>
                                 <input type="text" name="missing_documents" id="inputField" class="form-control">
                              </div>
                           </div>
                           <div class="col-md-6">
                              <label>Country</label>
                              <input type="text" class="form-control" value="TURKEY" readonly>
                              <input type="hidden" name="country" value="TURKEY">
                           </div>
                        </div>
                        <br/>

                        <div class="text-center">
                           <button type="submit" name="new_case_entry" class="btn btn-success">Submit Details</button>
                           <a href="dashboard.php" class="btn btn-default">Cancel</a>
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
      $(document).ready(function() {
         $('.js-example-basic-single').select2();
      });

      document.getElementById('showInput').addEventListener('change', function() {
         var box = document.getElementById('inputContainer');
         if (this.checked) {
            box.classList.remove('hidden');
         } else {
            box.classList.add('hidden');
         }
      });

      $(document).on('change', '#first_character_issue_date', function() {
         var issueDate = new Date($(this).val());
         if (!isNaN(issueDate.getTime())) {
            var expiryDate = new Date(issueDate);
            expiryDate.setDate(expiryDate.getDate() + 180);
            $('#first_character_expiry').val(expiryDate.toISOString().split('T')[0]);
         }
      });

      document.querySelector('input[name="date_of_birth"]').addEventListener('change', function() {
         var dob = new Date(this.value);
         var today = new Date();
         if (!isNaN(dob.getTime())) {
            var age = today.getFullYear() - dob.getFullYear();
            var monthDiff = today.getMonth() - dob.getMonth();
            var dayDiff = today.getDate() - dob.getDate();
            if (monthDiff < 0 || (monthDiff == 0 && dayDiff < 0)) {
               age--;
            }
            document.querySelector('input[name="client_age"]').value = age + ' Years Old';
         }
      });
   </script>
</body>
</html>
