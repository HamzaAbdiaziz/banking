<?php 
// session_start();
// $id=$_SESSION['user'];

// if (!isset($_SESSION['username'])) {
//   header('Location:login2.php');
//   die();
// }

?>




<!DOCTYPE html>

<!-- =========================================================
* Sneat - Bootstrap 5 HTML Admin Template - Pro | v1.0.0
==============================================================

* Product Page: https://themeselection.com/products/sneat-bootstrap-html-admin-template/
* Created by: ThemeSelection
* License: You must have a valid license purchased in order to legally use the theme for your project.
* Copyright ThemeSelection (https://themeselection.com)

=========================================================
 -->
<!-- beautify ignore:start -->
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="assets/"
  data-template="vertical-menu-template-free"
>
  <!-- header -->
  <?php include "include/header.php" ?>
  <!-- header -->

<?php include "config/SYD_Class.php";
$coder=new sydClass();
?>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->

        <!-- sidebar -->
        <?php include "mydata/sidebar.php" ?>
        <!-- sidebar -->
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->

          <!-- navbar -->
          <?php include "include/navbar.php" ?>
          <!-- navbar -->

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
              <!-- home -->
              <div class="tab-content">
              <?php include "mydata/home.php" ?>
            </div>
              <!-- home -->
              
            </div>
            <!-- / Content -->

            <!-- Footer -->
            <?php include "include/footer.php" ?>
            <!-- / Footer -->

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

   <!--  <div class="buy-now">
      <a
        href="https://themeselection.com/products/sneat-bootstrap-html-admin-template/"
        target="_blank"
        class="btn btn-danger btn-buy-now"
        >Upgrade to Pro</a
      >
    </div> -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->

    <!-- pluging -->
    <?php include "mydata/pluging.php" ?>
    <!-- pluging -->
    
    <!-- events -->
    <?php include "mydata/events.php" ?>
    <!-- events -->    

    <!-- modals -->
    <?php include "mydata/modals.php" ?>
    <!-- modals -->

  </body>
</html>

<script type="text/javascript">
  $(".nav-link").click(()=>{
    $(".nav-link").removeClass("active");
    $(this).addClass("active");
  })
</script>