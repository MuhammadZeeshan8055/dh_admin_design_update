<?php
include('bootstrap.php');

$today_date     = date('Y-m-d') . '/' . date('Y-m-d');
$yesterday_date = date('Y-m-d', strtotime(date('Y-m-d') . " -1 day")) . '/' . date('Y-m-d', strtotime(date('Y-m-d') . " -1 day"));
$last7days_date = date('Y-m-d', strtotime(date('Y-m-d') . " -6 day")) . '/' . date('Y-m-d');
$thismonth_date = date('Y-m-d', strtotime(date('Y-m-') . "1")) . '/' . date('Y-m-t', strtotime(date('Y-m-d')));
$lastmonth_date = date('Y-m-d', strtotime(date('Y-m-') . "1 -1 month")) . '/' . date('Y-m-t', strtotime(date('Y-m-d') . "-1 month"));
$thisyear_date  = date('Y-01-01') . '/' . date('Y-12-31');
$lastyear_date  = date('Y-01-01', strtotime(date('Y-01-01') . "-1 year")) . '/' . date('Y-12-31', strtotime(date('Y-12-31') . "-1 year"));
$alltime_date   = '1969-12-31/' . date('Y-12-31');

// Date filter (optional)
$date_filter = '';
$date_label = 'all portal cases';

if (isset($_POST['date_select']) && $_POST['date'] != '') {
    $parts = explode('/', $_POST['date']);
    $d1 = mysqli_real_escape_string($con, $parts[0]);
    $d2 = mysqli_real_escape_string($con, $parts[1]);
    $date_filter = " AND entry_date BETWEEN '$d1' AND '$d2'";
    $date_label = $d1 . ' to ' . $d2;
}

if (isset($_POST['date_range']) && $_POST['date1'] != '' && $_POST['date2'] != '') {
    $d1 = mysqli_real_escape_string($con, $_POST['date1']);
    $d2 = mysqli_real_escape_string($con, $_POST['date2']);
    $date_filter = " AND entry_date BETWEEN '$d1' AND '$d2'";
    $date_label = $d1 . ' to ' . $d2;
}

// Base where for portal cases only
$base = "case_source='portal' AND country='TURKEY'" . $date_filter;

// Status counts (simple, one by one)
$total_records = $obj->count('new_case_details', 'id', $base);
$total_active = $obj->count('new_case_details', 'id', $base . " AND status != 'Returned'");
$ready_to_apply = $obj->count('new_case_details', 'id', $base . " AND status='Ready To Apply' AND docs_missing!='Yes'");
$applied = $obj->count('new_case_details', 'id', $base . " AND status='Applied'");
$pnr_generated = $obj->count('new_case_details', 'id', $base . " AND status='PNR Generated'");
$reference_no = $obj->count('new_case_details', 'id', $base . " AND status='Reference Number Generated'");
$visa_issued = $obj->count('new_case_details', 'id', $base . " AND status='Visa Issued'");
$return_embassy = $obj->count('new_case_details', 'id', $base . " AND status='Return From Embassy'");
$fly = $obj->count('new_case_details', 'id', $base . " AND status='Fly'");
$missing_docs = $obj->count('new_case_details', 'id', $base . " AND docs_missing='Yes' AND status NOT IN ('Returned','Fly')");
$pp_under_year = $obj->count('new_case_details', 'id', $base . " AND pp_expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 1 YEAR) AND status NOT IN ('Returned','Fly')");

// Chart data (this month if no date filter)
$chart_where = $base;
if ($date_filter == '') {
    $chart_where = $base . " AND MONTH(entry_date)=MONTH(now()) AND YEAR(entry_date)=YEAR(now())";
}

$exp_category_dc = mysqli_query($con, "SELECT status FROM new_case_details WHERE $chart_where GROUP BY status");
$exp_amt_dc = mysqli_query($con, "SELECT count(id) FROM new_case_details WHERE $chart_where GROUP BY status");
$exp_date_line = mysqli_query($con, "SELECT entry_date FROM new_case_details WHERE $chart_where GROUP BY entry_date ORDER BY entry_date ASC");
$exp_amt_line = mysqli_query($con, "SELECT count(id) FROM new_case_details WHERE $chart_where GROUP BY entry_date ORDER BY entry_date ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1" />
   <meta name="description" content="Dhothar International" />
   <link rel="icon" href="../assets/images/favicon.ico">
   <title>Dhothar International | Turkey Portal</title>
   <link rel="stylesheet" href="../assets/js/jquery-ui/css/no-theme/jquery-ui-1.10.3.custom.min.css">
   <link rel="stylesheet" href="../assets/css/font-icons/entypo/css/entypo.css">
   <link rel="stylesheet" href="../assets/css/bootstrap.css">
   <link rel="stylesheet" href="../assets/css/neon-core.css">
   <link rel="stylesheet" href="../assets/css/custom.css">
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
               <h1>Welcome back<?php echo !empty($firstname) ? ', ' . htmlspecialchars($firstname) : ''; ?>!</h1>
               <p>Here’s what’s happening with your cases today — TURKEY Portal (<?= htmlspecialchars($date_label); ?>).</p>
            </div>
         </div>

         <div class="row dh-stat-grid dh-animate dh-animate-delay-1">
            <div class="col-sm-4 col-xs-6">
               <a href="status_wise.php?status=Total">
                  <div class="tile-stats tile-green">
                     <div class="icon"><i class="entypo-users"></i></div>
                     <div class="num" data-start="0" data-end="<?= $total_records; ?>" data-postfix data-duration="500" data-delay="0">0</div>
                     <h3>Total Registered Cases <span style="font-size:1.1rem;float:right;margin-top:3px">Active Cases (<?= $total_active; ?>)</span></h3>
                  </div>
               </a>
            </div>

            <div class="col-sm-4 col-xs-6">
               <a href="status_wise.php?status=Ready To Apply">
                  <div class="tile-stats tile-aqua">
                     <div class="icon"><i class="entypo-chart-bar"></i></div>
                     <div class="num" data-start="0" data-end="<?= $ready_to_apply; ?>" data-postfix data-duration="500" data-delay="600">0</div>
                     <h3>Ready To Apply</h3>
                  </div>
               </a>
            </div>

            <div class="col-sm-4 col-xs-6">
               <div class="tile-stats tile-blue" onclick="window.location='status_wise.php?status=<?= urlencode('Applied') ?>'" style="cursor:pointer">
                  <div class="icon"><i class="entypo-mail"></i></div>
                  <div class="num" data-start="0" data-end="<?= $applied; ?>" data-postfix data-duration="500" data-delay="1200">0</div>
                  <h3>Applied
                     <span onclick="event.stopPropagation(); window.location='status_wise.php?status=<?= urlencode('PNR Generated') ?>';" style="font-size:1.1rem; display:block; margin-top:5px; cursor:pointer;">
                        PNR Generated (<?= $pnr_generated; ?>)
                     </span>
                  </h3>
               </div>
            </div>

            <div class="col-sm-4 col-xs-6">
               <a href="status_wise.php?status=Reference Number Generated">
                  <div class="tile-stats tile-green">
                     <div class="icon"><i class="entypo-docs"></i></div>
                     <div class="num" data-start="0" data-end="<?= $reference_no; ?>" data-postfix data-duration="500" data-delay="1800">0</div>
                     <h3>Reference Number Generated</h3>
                  </div>
               </a>
            </div>

            <div class="col-sm-4 col-xs-6">
               <a href="status_wise.php?status=Visa Issued">
                  <div class="tile-stats tile-aqua">
                     <div class="icon"><i class="entypo-check"></i></div>
                     <div class="num" data-start="0" data-end="<?= $visa_issued; ?>" data-postfix data-duration="500" data-delay="1800">0</div>
                     <h3>Visa Issued</h3>
                  </div>
               </a>
            </div>

            <div class="col-sm-4 col-xs-6">
               <a href="status_wise.php?status=Return From Embassy">
                  <div class="tile-stats tile-red">
                     <div class="icon"><i class="entypo-rss"></i></div>
                     <div class="num" data-start="0" data-end="<?= $return_embassy; ?>" data-postfix data-duration="500" data-delay="1800">0</div>
                     <h3>Return From Embassy</h3>
                  </div>
               </a>
            </div>

            <div class="col-sm-4 col-xs-6">
               <a href="status_wise.php?status=Fly">
                  <div class="tile-stats tile-green">
                     <div class="icon"><i class="entypo-flight"></i></div>
                     <div class="num" data-start="0" data-end="<?= $fly; ?>" data-postfix data-duration="500" data-delay="1800">0</div>
                     <h3>Departed</h3>
                  </div>
               </a>
            </div>

            <div class="col-sm-4 col-xs-6">
               <a href="status_wise.php?status=Yes">
                  <div class="tile-stats tile-red">
                     <div class="icon"><i class="entypo-attention"></i></div>
                     <div class="num" data-start="0" data-end="<?= $missing_docs; ?>" data-postfix data-duration="500" data-delay="1800">0</div>
                     <h3>Missing Documents</h3>
                  </div>
               </a>
            </div>

            <div class="col-sm-4 col-xs-6">
               <a href="status_wise.php?status=passport_expiry_under_year">
                  <div class="tile-stats tile-red">
                     <div class="icon"><i class="entypo-clock"></i></div>
                     <div class="num" data-start="0" data-end="<?= $pp_under_year; ?>" data-postfix data-duration="500" data-delay="1800">0</div>
                     <h3>PP Expiry Under 1 Year</h3>
                  </div>
               </a>
            </div>
         </div>

         <div class="row dh-animate dh-animate-delay-2">
            <div class="col-12 col-lg-6 col-xl-6 d-flex">
               <div class="card radius-10 overflow-hidden w-100 dh-panel">
                  <div class="card-body">
                     <h6 class="dh-panel-title">Quick date filter</h6>
                     <form action="dashboard.php" method="post">
                        <table class="table-1">
                           <tr>
                              <td>
                                 <select class="form-control" name="date" required>
                                    <option value="">Select</option>
                                    <option value="<?= $today_date; ?>">Today</option>
                                    <option value="<?= $yesterday_date; ?>">Yesterday</option>
                                    <option value="<?= $last7days_date; ?>">Last 7 Days</option>
                                    <option value="<?= $thismonth_date; ?>">This Month</option>
                                    <option value="<?= $lastmonth_date; ?>">Last Month</option>
                                    <option value="<?= $thisyear_date; ?>">This Year</option>
                                    <option value="<?= $lastyear_date; ?>">Last Year</option>
                                    <option value="<?= $alltime_date; ?>">All Time</option>
                                 </select>
                              </td>
                              <td>
                                 <input type="submit" name="date_select" value="Search" class="form-control">
                              </td>
                           </tr>
                        </table>
                     </form>
                  </div>
               </div>
            </div>

            <div class="col-12 col-lg-6 col-xl-6 d-flex">
               <div class="card radius-10 overflow-hidden w-100 dh-panel">
                  <div class="card-body">
                     <h6 class="dh-panel-title">Custom date range</h6>
                     <form action="dashboard.php" method="post">
                        <table class="table-2">
                           <tr>
                              <td>
                                 <input type="date" name="date1" class="form-control" value="<?= !empty($_POST['date1']) ? htmlspecialchars($_POST['date1']) : '' ?>" />
                              </td>
                              <td>
                                 <input type="date" name="date2" class="form-control" value="<?= !empty($_POST['date2']) ? htmlspecialchars($_POST['date2']) : '' ?>" />
                              </td>
                              <td>
                                 <input type="submit" name="date_range" value="Search" class="form-control">
                              </td>
                           </tr>
                        </table>
                     </form>
                  </div>
               </div>
            </div>
         </div>

         <div class="row dh-animate dh-animate-delay-3" style="margin-top:8px">
            <div class="col-12 col-lg-6 col-xl-6 d-flex">
               <div class="card radius-10 overflow-hidden w-100 dh-panel">
                  <div class="card-body">
                     <h6 class="dh-panel-title">Date Wise Entry Graph</h6>
                     <div class="dh-chart-wrap">
                        <canvas id="myChart"></canvas>
                     </div>
                  </div>
               </div>
            </div>

            <div class="col-12 col-lg-6 col-xl-6 d-flex">
               <div class="card radius-10 overflow-hidden w-100 dh-panel">
                  <div class="card-body">
                     <h6 class="dh-panel-title">Status Wise Data</h6>
                     <div class="dh-chart-wrap">
                        <canvas id="myChart2"></canvas>
                     </div>
                  </div>
               </div>
            </div>
         </div>

         <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
         <script>
         (function () {
            var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            var textColor = isDark ? '#a8bdd0' : '#5a6f82';
            Chart.defaults.color = textColor;
            var ctx = document.getElementById('myChart');
            var ctx2 = document.getElementById('myChart2');
            if (!ctx || !ctx2) return;

            new Chart(ctx, {
               type: 'line',
               data: {
                  labels: [<?php
                     if ($exp_date_line) {
                        while ($c = mysqli_fetch_array($exp_date_line)) {
                           echo '"' . $c['entry_date'] . '",';
                        }
                     }
                  ?>],
                  datasets: [{
                     label: 'Entry by Date',
                     data: [<?php
                        if ($exp_amt_line) {
                           while ($d = mysqli_fetch_array($exp_amt_line)) {
                              echo '"' . $d['count(id)'] . '",';
                           }
                        }
                     ?>],
                     borderColor: '#00afeb',
                     backgroundColor: 'rgba(86, 201, 246, 0.25)',
                     pointBackgroundColor: '#d8ba6f',
                     pointBorderColor: '#00afeb',
                     fill: true,
                     tension: 0.35,
                     borderWidth: 2
                  }]
               },
               options: {
                  responsive: true,
                  maintainAspectRatio: true,
                  plugins: { legend: { display: true } },
                  scales: {
                     x: { grid: { color: 'rgba(0,175,235,0.08)' } },
                     y: { grid: { color: 'rgba(0,175,235,0.08)' }, beginAtZero: true }
                  }
               }
            });

            new Chart(ctx2, {
               type: 'bar',
               data: {
                  labels: [<?php
                     if ($exp_category_dc) {
                        while ($a = mysqli_fetch_array($exp_category_dc)) {
                           echo '"' . addslashes($a['status']) . '",';
                        }
                     }
                  ?>],
                  datasets: [{
                     label: 'Status by Category',
                     data: [<?php
                        if ($exp_amt_dc) {
                           while ($b = mysqli_fetch_array($exp_amt_dc)) {
                              echo '"' . $b['count(id)'] . '",';
                           }
                        }
                     ?>],
                     backgroundColor: [
                        'rgba(0, 175, 235, 0.55)',
                        'rgba(216, 186, 111, 0.65)',
                        'rgba(86, 201, 246, 0.55)',
                        'rgba(229, 216, 171, 0.7)',
                        'rgba(0, 175, 235, 0.4)',
                        'rgba(216, 186, 111, 0.45)',
                        'rgba(86, 201, 246, 0.4)'
                     ],
                     borderColor: ['#00afeb', '#d8ba6f', '#56c9f6', '#e5d8ab', '#00afeb', '#d8ba6f', '#56c9f6'],
                     borderWidth: 1,
                     borderRadius: 6
                  }]
               },
               options: {
                  responsive: true,
                  plugins: { legend: { display: false } },
                  scales: {
                     x: { grid: { display: false } },
                     y: { grid: { color: 'rgba(0,175,235,0.08)' }, beginAtZero: true }
                  }
               }
            });
         })();
         </script>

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
   <script src="../assets/js/cookies.min.js"></script>
   <script src="../assets/js/neon-custom.js"></script>
</body>
</html>
