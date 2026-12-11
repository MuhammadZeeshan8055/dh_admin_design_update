<?php
$fileName = pathinfo($_SERVER['SCRIPT_NAME'], PATHINFO_FILENAME);

function portalIsActive($current, $pages)
{
    $pages = is_array($pages) ? $pages : array($pages);
    return in_array($current, $pages, true) ? 'active opened active' : '';
}
?>
<script>
(function () {
  try {
    var t = localStorage.getItem('dhothar-theme');
    if (t !== 'light' && t !== 'dark') {
      t = (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
    }
    document.documentElement.setAttribute('data-theme', t);
  } catch (e) {
    document.documentElement.setAttribute('data-theme', 'light');
  }
})();
</script>
<script src="../assets/js/dhothar-theme.js" defer></script>

<div class="sidebar-menu-inner">
   <header class="logo-env">
      <div class="logo">
         <a href="dashboard.php">
            <img src="../dhothar_logo.png" width="120" alt="Dhothar International" />
         </a>
      </div>
      <div class="sidebar-mobile-menu visible-xs">
         <a href="#" class="with-animation">
            <i class="entypo-menu"></i>
         </a>
      </div>
   </header>

   <ul id="main-menu" class="main-menu">
      <li class="<?= portalIsActive($fileName, 'dashboard') ?>">
         <a href="dashboard.php">
            <i class="entypo-chart-pie"></i>
            <span class="title">Dashboard</span>
         </a>
      </li>

      <li class="<?= portalIsActive($fileName, 'add_case') ?>">
         <a href="add_case.php">
            <i class="entypo-plus"></i>
            <span class="title">Add New Case</span>
         </a>
      </li>

      <li class="<?= portalIsActive($fileName, array('status_wise', 'edit_case')) ?>">
         <a href="status_wise.php?status=Total">
            <i class="entypo-list"></i>
            <span class="title">All Cases</span>
         </a>
      </li>

      <li>
         <a href="../logout.php">
            <i class="entypo-logout"></i>
            <span class="title">Logout</span>
         </a>
      </li>
   </ul>
</div>
