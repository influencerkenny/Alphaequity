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
      <title>Cauldron - Sign In</title>
      <!-- Sites meta Data -->
      <meta name="author" content="Cauldron">
      <meta name="description" content="Cauldron - HTML Website Template for companies and private individuals that Banking and Finance business.">
      <meta name="keywords" content="Cauldron - HTML Website Template for companies and private individuals that Banking and Finance business.">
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
   </head>
   <body>
      <!-- ===============>> Account section start here <<================= -->
      <div class="account-pages my-5 pt-sm-5">
         <div class="container">
            <div class="row justify-content-center">
               <div class="col-md-8 col-lg-6 col-xl-5">
                  <div class="card overflow-hidden">
                     <div class="bg-tetiary">
                        <div class="row">
                           <div class="col-7">
                              <div class="text-primary p-4">
                                 <h5 class="text-title2 fs-md mb-2 fw-bold">Welcome Back !</h5>
                                 <p class="mb-3 cu-tl text-title2">Sign in to continue to Cauldron.</p>
                              </div>
                           </div>
                           <div class="col-5 align-self-end">
                              <img src="assets/img/auth/profile-img.png" alt="" class="img-fluid">
                           </div>
                        </div>
                     </div>
                     <div class="card-body bg-gradient1 pt-0">
                        <div class="auth-logo">
                           <a href="index.html" class="auth-logo-dark">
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
                           <form class="form-horizontal" method="POST" action="login-handler.php">
                              <div class="mb-3">
                                 <label for="username" class="form-label">Email Address</label>
                                 <input type="text" class="form-control" id="username" name="details" placeholder="your_name@company.com" required>
                              </div>
                              <div class="mb-3">
                                 <label class="form-label">Password</label>
                                 <div class="input-group auth-pass-inputgroup">
                                    <input type="password" class="form-control" name="password" placeholder="Enter password" required>
                                    
                                 </div>
                              </div>
                              <div class="form-check">
                                 <input class="form-check-input" type="checkbox" id="remember-check">
                                 <label class="form-check-label label-cu" for="remember-check">
                                 Remember me
                                 </label>
                              </div>
                              <div class="mt-3 d-grid">
                                 <button class="btn bg-theme fw-bold cu-btn" type="submit" name="btnSignin">Sign In..</button>
                              </div>
                              <div class="mt-4 text-center">
                                 <h6 class="font-size-14 mb-3">Sign in with</h6>
                                 <ul class="list-inline">
                                    <li class="list-inline-item">
                                       <a href="javascript::void()" class="cu-social-list-item bg-primary text-white border-primary">
                                       <i class="fab fa-facebook-f"></i>
                                       </a>
                                    </li>
                                    <li class="list-inline-item">
                                       <a href="javascript::void()" class="cu-social-list-item bg-info text-white border-info">
                                       <i class=" fab fa-twitter"></i>
                                       </a>
                                    </li>
                                    <li class="list-inline-item">
                                       <a href="javascript::void()" class="cu-social-list-item bg-danger text-white border-danger">
                                       <i class="fab fa-google"></i>
                                       </a>
                                    </li>
                                 </ul>
                              </div>
                              <div class="mt-4 text-center">
                                 <a href="forgot-password.html" class="text-muted"><i class="fa fa-lock me-1"></i> Forgot your password?</a>
                              </div>
                           </form>
                        </div>
                     </div>
                  </div>
                  <div class="mt-5 text-center">
                     <div>
                        <p>Don't have an account ? <a href="register.php" class="fw-medium text-theme"> Signup now </a> </p>
                        <!-- <p>
                           © <script>document.write(new Date().getFullYear())</script> Cauldron. Made with <i class="fa fa-heart text-danger"></i> by WublexDesign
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
   <script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'97e1bd38dc2de913',t:'MTc1NzcwNDU4NQ=='};var a=document.createElement('script');a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>