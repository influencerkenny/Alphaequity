<?php
if((session_id()=='')||(!isset($_COOKIE['PHPSESSID']))||(!isset($_SESSION))){
    ob_start();
    session_start();
}
?>
<!doctype html>
<html class="no-js" lang="zxx">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="x-ua-compatible" content="ie=edge">
      <!-- Site Title  -->
      <title>Cauldron - Admin Portal</title>
      <!-- Sites meta Data -->
      <meta name="author" content="Cauldron">
      <meta name="description" content="Cauldron - Admin Portal for Banking and Finance Management">
      <meta name="keywords" content="Cauldron - Admin Portal for Banking and Finance Management">
      <meta name="robots" content="INDEX,FOLLOW">
      <!-- Mobile Specific Metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <!-- Favicon -->
      <link rel="shortcut icon" href="assets/img/favicons/favicon.png">
      <!-- ===============>> Google Fonts <<================= -->
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
      <!-- ===============>> All Css Files <<================= -->
      <!-- Bootstrap -->
      <link rel="stylesheet" href="assets/css/bootstrap.min.css">
      <!-- Fontawesome Icon -->
      <link rel="stylesheet" href="assets/css/font-awesome-pro.css">
      <!-- Magnific Popup -->
      <link rel="stylesheet" href="assets/css/magnific-popup.min.css">
      <!-- Slick Slider -->
      <link rel="stylesheet" href="assets/css/slick.min.css">
      <!-- Theme Custom CSS -->
      <link rel="stylesheet" href="assets/css/style.css">
      <style>
         /* Admin-specific styling - Red and White Theme */
         .admin-login-bg {
            background: #ffffff;
            min-height: 100vh;
         }
         .admin-card {
            background: #ffffff;
            border: 2px solid #dc3545;
            box-shadow: 0 8px 32px rgba(220, 53, 69, 0.1);
            border-radius: 10px;
         }
         .admin-header {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
         }
         .admin-badge {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
         }
         .admin-btn {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 8px;
            transition: all 0.3s ease;
         }
         .admin-btn:hover {
            background: linear-gradient(135deg, #c82333 0%, #721c24 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);
            color: white;
         }
         .admin-link {
            color: #dc3545;
            font-weight: 600;
         }
         .admin-link:hover {
            color: #c82333;
         }
         /* Red and White Form Styling */
         .form-control {
            border: 2px solid #dc3545;
            border-radius: 8px;
            padding: 12px 15px;
            transition: all 0.3s ease;
         }
         .form-control:focus {
            border-color: #c82333;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
         }
         .form-label {
            color: #dc3545;
            font-weight: 600;
         }
         .form-check-input:checked {
            background-color: #dc3545;
            border-color: #dc3545;
         }
         .form-check-label {
            color: #dc3545;
            font-weight: 500;
         }
         /* Alert Styling */
         .alert-danger {
            background-color: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
         }
         /* Security Icons */
         .cu-social-list-item.bg-success {
            background-color: #dc3545 !important;
            border-color: #dc3545 !important;
         }
         .cu-social-list-item.bg-info {
            background-color: #c82333 !important;
            border-color: #c82333 !important;
         }
         .cu-social-list-item.bg-warning {
            background-color: #721c24 !important;
            border-color: #721c24 !important;
         }
         /* Text Colors */
         .text-muted {
            color: #dc3545 !important;
         }
         /* Card Body */
         .card-body {
            background-color: #ffffff;
         }
      </style>
   </head>
   <body class="admin-login-bg">
      <!-- ===============>> Account section start here <<================= -->
      <div class="account-pages my-5 pt-sm-5">
         <div class="container">
            <div class="row justify-content-center">
               <div class="col-md-8 col-lg-6 col-xl-5">
                  <div class="card overflow-hidden admin-card">
                     <div class="admin-header">
                        <div class="row">
                           <div class="col-7">
                              <div class="text-white p-4">
                                 <div class="d-flex align-items-center mb-2">
                                    <span class="admin-badge me-2">ADMIN</span>
                                    <i class="fas fa-shield-alt"></i>
                                 </div>
                                 <h5 class="text-white fs-md mb-2 fw-bold">Admin Portal Access</h5>
                                 <p class="mb-3 text-white-50">Secure administrative login to Cauldron Management System</p>
                              </div>
                           </div>
                           <div class="col-5 align-self-end">
                              <img src="assets/img/auth/profile-img.png" alt="" class="img-fluid">
                           </div>
                        </div>
                     </div>
                     <div class="card-body bg-gradient1 pt-0">
                        <div class="auth-logo">
                           <a href="index.php" class="auth-logo-dark">
                              <div class="avatar-md profile-user-wid mb-4">
                                 <span class="avater-title rounded-circle bg-light">
                                 <img src="assets/img/auth/Cauldron-logo.png" alt="" class="rounded-circle" height="34">
                                 </span>
                              </div>
                           </a>
                        </div>
                        <div class="p-2">
                           <?php 
                           if(isset($_SESSION['alert'])){
                               echo $_SESSION['alert']; 
                               unset($_SESSION['alert']);
                           }
                           ?>
                           <form class="form-horizontal" method="POST" action="admin-login-handler.php">
                              <div class="mb-3">
                                 <label for="admin-username" class="form-label">Admin Email Address</label>
                                 <input type="text" class="form-control" id="admin-username" name="details" placeholder="admin@company.com" required>
                              </div>
                              <div class="mb-3">
                                 <label class="form-label">Admin Password</label>
                                 <div class="input-group auth-pass-inputgroup">
                                    <input type="password" class="form-control" name="password" placeholder="Enter admin password" required>
                                 </div>
                              </div>
                              <div class="form-check">
                                 <input class="form-check-input" type="checkbox" id="admin-remember-check">
                                 <label class="form-check-label label-cu" for="admin-remember-check">
                                 Remember me
                                 </label>
                              </div>
                              <div class="mt-3 d-grid">
                                 <button class="btn admin-btn fw-bold cu-btn" type="submit" name="btnAdminSignin">Access Admin Portal</button>
                              </div>
                              <div class="mt-4 text-center">
                                 <h6 class="font-size-14 mb-3">Secure Access</h6>
                                 <ul class="list-inline">
                                    <li class="list-inline-item">
                                       <span class="cu-social-list-item bg-success text-white border-success">
                                       <i class="fas fa-lock"></i>
                                       </span>
                                    </li>
                                    <li class="list-inline-item">
                                       <span class="cu-social-list-item bg-info text-white border-info">
                                       <i class="fas fa-shield-alt"></i>
                                       </span>
                                    </li>
                                    <li class="list-inline-item">
                                       <span class="cu-social-list-item bg-warning text-white border-warning">
                                       <i class="fas fa-key"></i>
                                       </span>
                                    </li>
                                 </ul>
                              </div>
                              <div class="mt-4 text-center">
                                 <a href="forgot-password.html" class="text-muted"><i class="fa fa-lock me-1"></i> Forgot admin password?</a>
                              </div>
                           </form>
                        </div>
                     </div>
                  </div>
                  <div class="mt-5 text-center">
                     <div>
                        <!-- <p>Need user access? <a href="signin.php" class="admin-link"> User Login </a> | <a href="index.php" class="admin-link"> Back to Home </a></p>
                        <p class="text-white-50 small">
                           © <script>document.write(new Date().getFullYear())</script> Cauldron Admin Portal. Secure Access Only.
                        </p> -->
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- ===============>> Account Section end here <<================= -->
	  <!-- ===============>>  scrollToTop start here <<================= -->
      <div class="scroll-top show">
         <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 250.424;"></path>
         </svg>
      </div>
      <!-- ===============>> scrollToTop end here <<================= -->
      <!-- ===============>> All Js Files <<================= -->
      <!-- Jquery -->
      <script src="assets/js/vendor/jquery-3.6.0.min.js"></script>
      <!-- Slick Slider -->
      <script src="assets/js/slick.min.js"></script>
      <!-- Bootstrap -->
      <script src="assets/js/bootstrap.min.js"></script>
      <!-- Magnific Popup -->
      <script src="assets/js/jquery.magnific-popup.min.js"></script>
      <!-- Counter Up -->
      <script src="assets/js/jquery.counterup.min.js"></script>
      <!-- Range Slider -->
      <script src="assets/js/jquery-ui.min.js"></script>
      <!-- Detect Images -->
      <script src="assets/js/imagesloaded.pkgd.min.js"></script>
      <!-- tilt image -->
      <script src="assets/js/tilt.min.js"></script>
      <!-- Circle Progress -->
      <script src="assets/js/circle-progress.js"></script>
      <!-- Main Js File -->
      <script src="assets/js/main.js"></script>
   <script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'97e1bd38dc2de913',t:'MTc1NzcwNDU4NQ=='};var a=document.createElement('script');a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe';a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
