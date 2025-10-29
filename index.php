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
      <title>Cauldron - Welcome to Online Banking</title>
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
      <!-- ===============>> Mobile menu start here <<================= -->
      <div class="cu-menu-wrapper">
         <div class="cu-menu-area text-center">
            <button class="cu-menu-toggle"><i class="fal fa-times"></i></button>
            <div class="mobile-logo">
               <a href="index.php"><img src="assets/img/dark-logo.png" class="header-logo-dark" alt="Cauldron"></a>
            </div>
            <div class="cu-mobile-menu">
               <ul>
                  <li class="menu-item-has-children">
                     <a href="index.php">Home</a>
                     
                  </li>
                  <li>
                     <a href="services.php">Services</a>
                  
                  </li>
                  <li>
                     <a href="about.php">About</a>
                    </li>
                                 <li>
                     <a href="blog.php">Blog</a>
                     
                  </li>
                  <li>
                     <a href="contact.html">Contact</a>
                  </li>
               </ul>
            </div>
         </div>
      </div>
      <!-- ===============>> Mobile menu end here <<================= -->
      <!-- ===============>> Search start here <<================= -->
      <div class="popup-search-box d-none d-lg-block">
         <button class="searchClose"><i class="fal fa-times"></i></button>
         <form action="home-2.html#">
            <input type="text" placeholder="Search Cauldron...">
            <button type="submit"><i class="fal fa-search"></i></button>
         </form>
      </div>
      <!-- ===============>> Search end here <<================= -->
      <!-- ===============>> Header area start here <<================= -->
      <header class="cu-header header-layout7">
         <div class="top-area" data-bg-src="assets/img/bg/header_bg_1.png">
            <div class="header-top">
               <div class="container">
                  <div class="row justify-content-center justify-content-md-between align-items-center">
                     <div class="col-auto">
                        <div class="cu-social">
                           <a href="home-2.html#"><i class="fab fa-facebook-f"></i></a>
                           <a href="home-2.html#"><i class="fab fa-x-twitter"></i></a>
                           <a href="home-2.html#"><i class="fab fa-linkedin-in"></i></a>
                           <a href="home-2.html#"><i class="fab fa-behance"></i></a>
                        </div>
                     </div>
                     <div class="col-auto d-none d-md-block">
                        <div class="header-links">
                           <ul>
                              <li><i class="far fa-user"></i><a href="signin.php">Customer Sign In</a></li>
							  
                              
                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="sticky-wrapper">
            <div class="sticky-active">
               <div class="menu-area">
                  <div class="container">
                     <div class="row align-items-center justify-content-between">
                        <div class="col-auto">
                           <div class="header-logo">
                              <a href="index.php"><img src="assets/img/white-logo.png" class="header-logo-white" alt="Cauldron"></a>
                           </div>
                        </div>
                        <div class="col-auto">
                           <div class="row align-items-center justify-content-between">
                              <div class="col-auto">
                                 <nav class="main-menu d-none d-lg-inline-block">
                                    <ul>
                                       <li>
                                          <a href="index.php">Home</a>
                                          
                                       </li>
                                       <li>
                                          <a href="services.php">Services</a>
                                          
                                       </li>
                                       <li>
                                          <a href="about.php">About</a>
                                       </li>
                                       
                                       <li>
                                          <a href="blog.php">Blog</a>
                                         
                                       </li>
                                       <li>
                                          <a href="contact.php">Contact</a>
                                       </li>
                                    </ul>
                                 </nav>
                                 
                              </div>
                              <div class="col-auto d-none d-xl-block">
                                 <div class="header-button">
                                   
                                    
                                    <a href="register.php" class="cu-btn style2">Join Now<i class="fas fa-long-arrow-right ms-2"></i></a>
                                 </div>
                              </div>
                              <!-- Mobile Menu Toggle Button -->
                              <div class="col-auto d-lg-none">
                                 <button class="mobile-toggle-btn" type="button">
                                    <span class="hamburger-line"></span>
                                    <span class="hamburger-line"></span>
                                    <span class="hamburger-line"></span>
                                 </button>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </header>
      <!-- ===============>> Header area end here <<================= -->
      <!-- ===============>> Hero section start here <<================= -->
      <div class="about-sec-cu background-image" data-overlay="title" data-opacity="8" style="background-image: url('assets/img/bg/bg1.jpg');">
         <div class="container">
            <div class="row">
               <div class="col-lg-7">
                  <div class="title-area mb-0 text-lg-start">
                     <span class="sub-title  style3">#Simple & Secure Payment Banking.</span>
                     <h2 class="text-white fw-extrabold">Easy, fee-free banking.</h2>
                     <p class="fs-md  text-white">Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae donec velit neque, auctor sit amet aliquam vel.. Get the financial tools and insights to start, build, and grow your business.</p>
                  </div>
                  <div class="btn-wrap mt-30 mb-50">
                     <a href="contact.html" class="cu-btn style1 mt-0">Join Now<i class="far fa-arrow-right"></i></a>
                  </div>
				  
				  
               </div>
               <div class="col-xl-5 align-self-end ">
                  <div class="bg-navy login-form-wrap">
                     <div class="title-area mb-40">
                        <span class="sub-title">Sign In Account..</span>
                        <h4 class="sec-title text-white">Login to your account </h4>
                        <p class="text-body2">Enter your details and proceed below </p>
                     </div>
                     <?php 
                     if(isset($_SESSION['alert'])){
                         echo '<div class="alert alert-danger mb-3" style="background-color: rgba(220, 53, 69, 0.1); border: 1px solid #dc3545; color: #dc3545; border-radius: 5px; padding: 10px;">';
                         echo $_SESSION['alert']; 
                         echo '</div>';
                         unset($_SESSION['alert']);
                     }
                     ?>
                     <form action="login-handler.php" method="POST" class="">
                        <div class="row">
                           <div class="col-lg-12">
                              <div class="form-group">
                                 <input type="text" class="form-control style-white" name="details" id="details" placeholder="Email, Account Number, or User ID" required>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="form-group">
                                 <input type="password" class="form-control style-white" name="password" id="password" placeholder="Enter your password" required>
                              </div>
                           </div>
                           <div class="form-check">
                              <input class="form-check-input" type="checkbox" id="remember-check">
                              <label class="form-check-label text-body2" for="remember-check">
                              Remember me
                              </label>
                           </div>
                        </div>
                        <div class="btn-group form-btn col-12">
                           <button type="submit" name="btnSignin" class="cu-btn cu-btn-max">Login Now ... <i class="far fa-arrow-right"></i></button>
                        </div>
                     </form>
                     <p class="small text-center mt-3 mb-0 fw-semibold text-body2">Connection secured <i class="fa-light fa-lock"></i></p>
                     <p class="text-center mt-3 mb-0 text-body2">Don't have an account? <a href="register.php" class="text-white fw-bold">Sign up here</a></p>
                     <p class="text-center mt-2 mb-0 text-body2"><a href="admin-login.php" class="text-white-50 fw-medium">Admin Portal <i class="fas fa-shield-alt"></i></a></p>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- ===============>> / Hero Section end here <<================= -->
      <!-- ===============>> Partners area start here <<================= -->
      <div class="brand-sec1 bg-tetiary">
         <div class="container">
            <ul class="brand-logo-group text-center">
               <li class="partner-logo"> <img src="assets/img/brand/logo-buffer.png" class="pat-cu" alt=""> </li>
               <li class="partner-logo"> <img src="assets/img/brand/logo-buzzumo.png" class="pat-cu" alt=""> </li>
               <li class="partner-logo"> <img src="assets/img/brand/logo-clearbit.png" class="pat-cu" alt=""> </li>
               <li class="partner-logo"> <img src="assets/img/brand/logo-converkit.png" class="pat-cu" alt=""> </li>
               <li class="partner-logo"> <img src="assets/img/brand/logo-envato.png" class="pat-cu" alt=""> </li>
			   <li class="partner-logo"> <img src="assets/img/brand/logo-frame.png" class="pat-cu d-lg-none" alt=""> </li>
            </ul>
         </div>
      </div>
      <!-- ===============>> Partners area end here <<================= -->
      <!-- ===============>> About us area start here <<================= -->
      <div class="about-sec3 overflow-hidden space-top">
         <div class="shape-mockup jump d-none d-xl-block" data-top="0" data-right="0">
            <img src="assets/img/normal/about_3-bg-shape1.png" alt="shape">
         </div>
         <div class="shape-mockup jump d-none d-xl-block" data-bottom="-8%" data-left="0">
            <img src="assets/img/normal/about_3-bg-shape2.png" alt="shape">
         </div>
         <div class="container">
            <div class="row align-items-center">
               <div class="col-xl-7 pe-xxl-5 mb-30 mb-xl-0">
                  <div class="wcu-thumb2">
                     <img src="assets/img/normal/7.png" alt="image">
                  </div>
               </div>
               <div class="col-xl-5">
                  <div class="title-area mb-20">
                     <span class="sub-title style2">
                     About Cauldron Bank
                     </span>
                     <h2 class="sec-title">Building A More Compact Our Future Economy</h2>
                  </div>
                  <p class="mb-30">Aenean pulvinar turpis nec quam condimentum, a iaculis eros ornare. Curabitur mi massa, commodo nec diam eu, facilisis consectetur nisi. Curabitur cursus scelerisque Ut ducimus omnis ut maxime dignissimos est saepe minus. </p>
                  <p class="mb-30">Et soluta obca ecati quo autem voluptatem et asperiores eligendi aut culpa nobis a sunt minima est cupiditate dolores ut ipsa voluptas. </p>
                  <div class="btn-wrap mb-40">
                     <a href="register.php" class="cu-btn">Apply For An Account <i class="far fa-arrow-right"></i></a>
                  </div>
                  <blockquote>
                     <p>Eius aeque complectitur no eum, propriae liberavisse usu ad. Partem denique repudiandae id has, in probo scripta pri, eam an justo corpora.. </p>
                     <cite>Bmarri Pussell</cite>
                  </blockquote>
               </div>
            </div>
         </div>
      </div>
      <!-- ===============>> About us area end here <<================= -->
      <!-- ===============>> Video area start here <<================= -->
      <div class="video-sec1 overlay-image" data-bg-src="assets/img/bg/9.jpg">
         <div class="container-fluid p-0">
            <div class="video-wrap-1">
               <div class="row">
                  <div class="col-xl-7 col-lg-7">
                     <div class="title-area mb-lg-0">
                        <span class="sub-title style-white">Banking for the modern world</span>
                        <h2 class="sec-title text-white">Apply For Our Award-Winning Credit Cards & Bank Accounts Today</h2>
                        <p class="text-white fs-md">Pellentesqe nunc quis vel nibh lorem integer. Egestas morbi ornare sit</p>
                        <div class="btn-wrap mt-20">
                           <a href="register.php" class="cu-btn style3 mb-0">Apply For Account <i class="far fa-arrow-right"></i></a>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-4 col-lg-4">
                     <div class="video-box1 d-none">
                        <a href="#" class="play-btn popup-video"><i class="fa-sharp fa-solid fa-play"></i></a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- ===============>> Video area end here <<================= -->
      <!-- ===============>> Service area start here <<================= -->
      <section class="service-sec4 space-bottom bg-navy">
         <div class="container">
            <div class="title-area pb-30 text-center">
               <span class="sub-title style2 text-center">
               What We Offer.
               </span>
               <h2 class="sec-title text-white text-center">Building A More Compact Our Future Economy</h2>
            </div>
            <div class="row g-0">
               <div class="col-md-6 col-xl-4 service-grid style2">
                  <div class="service-grid_content">
                     <div class="service-box_icon service-box_icon-awesome pb-20 text-white">
                        <i class="fa-light fa-stack-exchange"></i>
                     </div>
                     <h5 class="service-grid_title h5">
                     <a href="https://demos.dlinkservices.co.uk/cauldron/service-single.html">Exchange</a></h5>
                     <p class="service-grid_text">Justo dolor pede pede sit. Eu amet eos mauris, iaculis in. Maecenas placerat</p>
                     <a href="https://demos.dlinkservices.co.uk/cauldron/service-single.html" class="half-line-btn" tabindex="0">Read More</a>
                  </div>
               </div>
               <div class="col-md-6 col-xl-4 service-grid style2">
                  <div class="service-grid_content">
                     <div class="service-box_icon service-box_icon-awesome pb-20 text-white">
                        <i class="fa-light fa-handshake"></i>
                     </div>
                     <h5 class="service-grid_title h5">
                     <a href="https://demos.dlinkservices.co.uk/cauldron/service-single.html">Consultancy</a></h5>
                     <p class="service-grid_text">Justo dolor pede pede sit. Eu amet eos mauris, iaculis in. Maecenas placerat</p>
                     <a href="https://demos.dlinkservices.co.uk/cauldron/service-single.html" class="half-line-btn" tabindex="0">Read More</a>
                  </div>
               </div>
               <div class="col-md-6 col-xl-4 service-grid style2">
                  <div class="service-grid_content">
                     <div class="service-box_icon service-box_icon-awesome pb-20 text-white">
                        <i class="fa-light fa-money-bill"></i>
                     </div>
                     <h5 class="service-grid_title h5">
                     <a href="https://demos.dlinkservices.co.uk/cauldron/service-single.html">Overdraft</a></h5>
                     <p class="service-grid_text">Justo dolor pede pede sit. Eu amet eos mauris, iaculis in. Maecenas placerat</p>
                     <a href="https://demos.dlinkservices.co.uk/cauldron/service-single.html" class="half-line-btn" tabindex="0">Read More</a>
                  </div>
               </div>
               <div class="col-md-6 col-xl-4 service-grid style2">
                  <div class="service-grid_content">
                     <div class="service-box_icon service-box_icon-awesome pb-20 text-white">
                        <i class="fa-light fa-wallet"></i>
                     </div>
                     <h5 class="service-grid_title h5">
                     <a href="https://demos.dlinkservices.co.uk/cauldron/service-single.html">Wealth Management</a></h5>
                     <p class="service-grid_text">Justo dolor pede pede sit. Eu amet eos mauris, iaculis in. Maecenas placerat</p>
                     <a href="https://demos.dlinkservices.co.uk/cauldron/service-single.html" class="half-line-btn" tabindex="0">Read More</a>
                  </div>
               </div>
               <div class="col-md-6 col-xl-4 service-grid style2">
                  <div class="service-grid_content">
                     <div class="service-box_icon service-box_icon-awesome pb-20 text-white">
                        <i class="fa-light fa-warehouse"></i>
                     </div>
                     <h5 class="service-grid_title h5">
                     <a href="https://demos.dlinkservices.co.uk/cauldron/service-single.html">Mortgage Services</a></h5>
                     <p class="service-grid_text">Justo dolor pede pede sit. Eu amet eos mauris, iaculis in. Maecenas placerat</p>
                     <a href="https://demos.dlinkservices.co.uk/cauldron/service-single.html" class="half-line-btn" tabindex="0">Read More</a>
                  </div>
               </div>
               <div class="col-md-6 col-xl-4 service-grid style2">
                  <div class="service-grid_content">
                     <div class="service-box_icon service-box_icon-awesome pb-20 text-white">
                        <i class="fa-light fa-credit-card"></i>
                     </div>
                     <h5 class="service-grid_title h5">
                     <a href="https://demos.dlinkservices.co.uk/cauldron/service-single.html">Credit Cards</a></h5>
                     <p class="service-grid_text">Justo dolor pede pede sit. Eu amet eos mauris, iaculis in. Maecenas placerat</p>
                     <a href="https://demos.dlinkservices.co.uk/cauldron/service-single.html" class="half-line-btn" tabindex="0">Read More</a>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- ===============>> Service area end here <<================= -->
      <!-- ===============>> Why choose us area start here <<================= -->
      <div class="wcu-area-2 overflow-hidden space">
         <div class="shape-mockup jump-reverse d-none d-xl-block" data-top="-10%" data-right="0">
            <img src="assets/img/bg/wcu-bg-shape3-1.png" alt="shape">
         </div>
         <div class="container">
            <div class="row">
               <div class="col-xl-5">
                  <div class="title-area mb-50">
                     <span class="sub-title style2">Why Us?</span>
                     <h2 class="sec-title">Everything You Get With Cauldron Banking.</h2>
                     <p class="mt-20 mb-30">Ut ducimus omnis ut maxime dignissimos est saepe minus. Et soluta obca ecati quo autem voluptatem et asperiores eligendi aut culpa nobis a sunt minima est cupiditate dolores ut ipsa voluptas.</p>
                     <div class="checklist mb-n1">
                        <ul>
                           <li><i class="fa fa-check"></i> No monthly fees for current account</li>
                           <li><i class="fa fa-check"></i> 100% digitally supported sign up</li>
                           <li><i class="fa fa-check"></i> 24/7 quick customer support</li>
                           <li><i class="fa fa-check"></i> Protected by Money Laundering Protection Scheme</li>
                           <li><i class="fa fa-check"></i> Get Instant payment notifications</li>
                        </ul>
                     </div>
                  </div>
                  <div class="btn-wrap mb-50">
                     <a href="register.php" class="cu-btn">View Account Types <i class="far fa-arrow-right"></i></a>
                  </div>
               </div>
               <div class="col-xl-7">
                  <div class="me-xxl-5 pe-xxl-4">
                     <div class="wcu-thumb2">
                        <img src="assets/img/normal/choose.jpg" alt="image">
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- ===============>> Why choose us area end here <<================= -->
      <!-- ===============>> FAQ area start here <<================= -->
      <div class="wcu-area-2 overflow-hidden space">
         <div class="container">
            <div class="row">
               <div class="col-xl-5">
                  <div class="me-xxl-5 pe-xxl-4">
                     <div class="wcu-thumb2 wcu-thumb2-custom-filter">
                        <img src="assets/img/normal/faq-1.png" alt="image">
                     </div>
                  </div>
               </div>
               <div class="col-xl-7">
                  <div class="title-area mb-50">
                     <span class="sub-title style2">FAQ</span>
                     <h2 class="sec-title">Frequently Asked Questions.</h2>
                     <div class="accordion-area accordion style2" id="faqAccordion">
                        <div class="accordion-card active">
                           <div class="accordion-header" id="collapse-item-1">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-1" aria-expanded="false" aria-controls="collapse-1"><span class="text-theme d-sm-none d-md-block">01.</span>
                              How Does A Customer Request A Cheque Book.</button>
                           </div>
                           <div id="collapse-1" class="accordion-collapse collapse" aria-labelledby="collapse-item-1" data-bs-parent="#faqAccordion" style="">
                              <div class="accordion-body">
                                 <p class="faq-text">Ut ducimus omnis ut maxime dignissimos est saepe minus. Et soluta obca ecati quo autem voluptatem et asperiores eligendi aut culpa nobis a sunt minima est cupiditate dolores ut ipsa voluptas.Et soluta obca ecati quo autem voluptatem et asperiores eligendi aut.</p>
                              </div>
                           </div>
                        </div>
                        <div class="accordion-card ">
                           <div class="accordion-header" id="collapse-item-2">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-2" aria-expanded="false" aria-controls="collapse-2"><span class="text-theme d-sm-none d-md-block">02.</span> I have a technical, i need resolved, who do I email?</button>
                           </div>
                           <div id="collapse-2" class="accordion-collapse collapse" aria-labelledby="collapse-item-2" data-bs-parent="#faqAccordion" style="">
                              <div class="accordion-body">
                                 <p class="faq-text">Ut ducimus omnis ut maxime dignissimos est saepe minus. Et soluta obca ecati quo autem voluptatem et asperiores eligendi aut culpa nobis a sunt minima est cupiditate dolores ut ipsa voluptas.Et soluta obca ecati quo autem voluptatem et asperiores eligendi aut.</p>
                              </div>
                           </div>
                        </div>
                        <div class="accordion-card ">
                           <div class="accordion-header" id="collapse-item-3">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-3" aria-expanded="false" aria-controls="collapse-3"><span class="text-theme d-sm-none d-md-block">03.</span> What other services are you compatible with?</button>
                           </div>
                           <div id="collapse-3" class="accordion-collapse collapse " aria-labelledby="collapse-item-3" data-bs-parent="#faqAccordion">
                              <div class="accordion-body">
                                 <p class="faq-text">Ut ducimus omnis ut maxime dignissimos est saepe minus. Et soluta obca ecati quo autem voluptatem et asperiores eligendi aut culpa nobis a sunt minima est cupiditate dolores ut ipsa voluptas.Et soluta obca ecati quo autem voluptatem et asperiores eligendi aut.</p>
                              </div>
                           </div>
                        </div>
                        <div class="accordion-card ">
                           <div class="accordion-header" id="collapse-item-4">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-4" aria-expanded="false" aria-controls="collapse-4"><span class="text-theme d-sm-none d-md-block">04.</span> Are you currently hiring?</button>
                           </div>
                           <div id="collapse-4" class="accordion-collapse collapse " aria-labelledby="collapse-item-4" data-bs-parent="#faqAccordion">
                              <div class="accordion-body">
                                 <p class="faq-text">Ut ducimus omnis ut maxime dignissimos est saepe minus. Et soluta obca ecati quo autem voluptatem et asperiores eligendi aut culpa nobis a sunt minima est cupiditate dolores ut ipsa voluptas.Et soluta obca ecati quo autem voluptatem et asperiores eligendi aut.</p>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- ===============>> FAQ area end here <<================= -->
      <!-- ===============>> Couter area start here <<================= -->
      <div class="container ">
         <div class="counter-sec2 bg-theme">
            <div class="row gy-40 justify-content-between">
               <div class="col-lg-auto col-md-6 counter-divider">
                  <div class="counter-wrapper style-2">
                     <div class="global-icon">
                        <i class="fa-light fa-money-check font-cu-color icon-cu-50"></i>
                     </div>
                     <h3 class="counter-wrap_title text-white"><span class="counter-number">23548</span>+</h3>
                     <p class="counter-wrap_text text-white">Investment</p>
                  </div>
               </div>
               <div class="col-lg-auto col-md-6 counter-divider">
                  <div class="counter-wrapper style-2">
                     <div class="global-icon">
                        <i class="fa-light fa-bar-chart font-cu-color icon-cu-50"></i>
                     </div>
                     <h3 class="counter-wrap_title text-white"><span class="counter-number">3758</span>k</h3>
                     <p class="counter-wrap_text text-white">Capitalization</p>
                  </div>
               </div>
               <div class="col-lg-auto col-md-6 counter-divider">
                  <div class="counter-wrapper style-2">
                     <div class="global-icon">
                        <i class="fa-light fa-users font-cu-color icon-cu-50"></i>
                     </div>
                     <h3 class="counter-wrap_title text-white"><span class="counter-number">9210</span>+</h3>
                     <p class="counter-wrap_text text-white">Coperation </p>
                  </div>
               </div>
               <div class="col-lg-auto col-md-6 counter-divider">
                  <div class="counter-wrapper style-2">
                     <div class="global-icon">
                        <i class="fa-light fa-credit-card font-cu-color icon-cu-50"></i>
                     </div>
                     <h3 class="counter-wrap_title text-white"><span class="counter-number">92818</span>+</h3>
                     <p class="counter-wrap_text text-white">Deposits</p>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- ===============>> Counter area end here <<================= -->
      <!-- ===============>> Team area start here <<================= -->
      <section class="team-sec-1 bg-gradient1 overflow-hidden space-bottom ">
         <div class="container">
            <div class="title-area text-center">
               <span class="sub-title style2">Our Team</span>
               <h2 class="sec-title">Experience Team Members</h2>
            </div>
            <div class="row cu-carousel team-slider1" data-slide-show="4" data-lg-slide-show="3" data-md-slide-show="2" data-sm-slide-show="2" data-xs-slide-show="1" data-dots="false">
               <!-- Single Item -->
               <div class="col-sm-6 col-lg-4 col-xxl-3">
                  <div class="cu-team team-card">
                     <div class="team-img-wrap">
                        <div class="team-img">
                           <img src="assets/img/team/1.png" alt="Team">
                        </div>
                        <div class="team-social-activate">
                           <a href="home-2.html#" class="team-social-activate_btn">
                           <i class="far fa-plus"></i>
                           </a>
                           <div class="team-social">
                              <a  href="home-2.html#"><i class="fab fa-facebook-f"></i></a>
                              <a  href="home-2.html#"><i class="fab fa-linkedin-in"></i></a>
                           </div>
                        </div>
                     </div>
                     <div class="team-content">
                        <h3 class="team-title"><a href="team-details.html">Eleanor Pena</a></h3>
                        <span class="team-desig">Chief Executive Officer</span>
                     </div>
                  </div>
               </div>
               <!-- Single Item -->
               <div class="col-sm-6 col-lg-4 col-xxl-3">
                  <div class="cu-team team-card">
                     <div class="team-img-wrap">
                        <div class="team-img">
                           <img src="assets/img/team/2.png" alt="Team">
                        </div>
                        <div class="team-social-activate">
                           <a href="home-2.html#" class="team-social-activate_btn">
                           <i class="far fa-plus"></i>
                           </a>
                           <div class="team-social">
                              <a  href="home-2.html#"><i class="fab fa-facebook-f"></i></a>
                              <a  href="home-2.html#"><i class="fab fa-linkedin-in"></i></a>
                           </div>
                        </div>
                     </div>
                     <div class="team-content">
                        <h3 class="team-title"><a href="team-details.html">Esther Howard</a></h3>
                        <span class="team-desig">Chief Marketing Officer</span>
                     </div>
                  </div>
               </div>
               <!-- Single Item -->
               <div class="col-sm-6 col-lg-4 col-xxl-3">
                  <div class="cu-team team-card">
                     <div class="team-img-wrap">
                        <div class="team-img">
                           <img src="assets/img/team/3.png" alt="Team">
                        </div>
                        <div class="team-social-activate">
                           <a href="home-2.html#" class="team-social-activate_btn">
                           <i class="far fa-plus"></i>
                           </a>
                           <div class="team-social">
                              <a  href="home-2.html#"><i class="fab fa-facebook-f"></i></a>
                              <a  href="home-2.html#"><i class="fab fa-linkedin-in"></i></a>
                           </div>
                        </div>
                     </div>
                     <div class="team-content">
                        <h3 class="team-title"><a href="team-details.html">Annette Black</a></h3>
                        <span class="team-desig">Chief Operating Officer</span>
                     </div>
                  </div>
               </div>
               <!-- Single Item -->
               <div class="col-sm-6 col-lg-4 col-xxl-3">
                  <div class="cu-team team-card">
                     <div class="team-img-wrap">
                        <div class="team-img">
                           <img src="assets/img/team/4.png" alt="Team">
                        </div>
                        <div class="team-social-activate">
                           <a href="home-2.html#" class="team-social-activate_btn">
                           <i class="far fa-plus"></i>
                           </a>
                           <div class="team-social">
                              <a  href="home-2.html#"><i class="fab fa-facebook-f"></i></a>
                              <a  href="home-2.html#"><i class="fab fa-linkedin-in"></i></a>
                           </div>
                        </div>
                     </div>
                     <div class="team-content">
                        <h3 class="team-title"><a href="team-details.html">Ronald Richards</a></h3>
                        <span class="team-desig">Chief Financial Officer</span>
                     </div>
                  </div>
               </div>
               <!-- Single Item -->
               <div class="col-sm-6 col-lg-4 col-xxl-3">
                  <div class="cu-team team-card">
                     <div class="team-img-wrap">
                        <div class="team-img">
                           <img src="assets/img/team/5.png" alt="Team">
                        </div>
                        <div class="team-social-activate">
                           <a href="home-2.html#" class="team-social-activate_btn">
                           <i class="far fa-plus"></i>
                           </a>
                           <div class="team-social">
                              <a  href="home-2.html#"><i class="fab fa-facebook-f"></i></a>
                              <a  href="home-2.html#"><i class="fab fa-linkedin-in"></i></a>
                           </div>
                        </div>
                     </div>
                     <div class="team-content">
                        <h3 class="team-title"><a href="team-details.html">Jade Smith</a></h3>
                        <span class="team-desig">Management</span>
                     </div>
                  </div>
               </div>
               <!-- Single Item -->
               <div class="col-sm-6 col-lg-4 col-xxl-3">
                  <div class="cu-team team-card">
                     <div class="team-img-wrap">
                        <div class="team-img">
                           <img src="assets/img/team/6.png" alt="Team">
                        </div>
                        <div class="team-social-activate">
                           <a href="home-2.html#" class="team-social-activate_btn">
                           <i class="far fa-plus"></i>
                           </a>
                           <div class="team-social">
                              <a  href="home-2.html#"><i class="fab fa-facebook-f"></i></a>
                              <a  href="home-2.html#"><i class="fab fa-linkedin-in"></i></a>
                           </div>
                        </div>
                     </div>
                     <div class="team-content">
                        <h3 class="team-title"><a href="team-details.html">Selena Mariasha</a></h3>
                        <span class="team-desig">Sales Management</span>
                     </div>
                  </div>
               </div>
               <!-- Single Item -->
               <div class="col-sm-6 col-lg-4 col-xxl-3">
                  <div class="cu-team team-card">
                     <div class="team-img-wrap">
                        <div class="team-img">
                           <img src="assets/img/team/7.png" alt="Team">
                        </div>
                        <div class="team-social-activate">
                           <a href="home-2.html#" class="team-social-activate_btn">
                           <i class="far fa-plus"></i>
                           </a>
                           <div class="team-social">
                              <a  href="home-2.html#"><i class="fab fa-facebook-f"></i></a>
                              <a  href="home-2.html#"><i class="fab fa-linkedin-in"></i></a>
                           </div>
                        </div>
                     </div>
                     <div class="team-content">
                        <h3 class="team-title"><a href="team-details.html">Emerson Anderson</a></h3>
                        <span class="team-desig">Operations management</span>
                     </div>
                  </div>
               </div>
               <!-- Single Item -->
               <div class="col-sm-6 col-lg-4 col-xxl-3">
                  <div class="cu-team team-card">
                     <div class="team-img-wrap">
                        <div class="team-img">
                           <img src="assets/img/team/8.png" alt="Team">
                        </div>
                        <div class="team-social-activate">
                           <a href="home-2.html#" class="team-social-activate_btn">
                           <i class="far fa-plus"></i>
                           </a>
                           <div class="team-social">
                              <a  href="home-2.html#"><i class="fab fa-facebook-f"></i></a>
                              <a  href="home-2.html#"><i class="fab fa-linkedin-in"></i></a>
                           </div>
                        </div>
                     </div>
                     <div class="team-content">
                        <h3 class="team-title"><a href="team-details.html">Evelyn Romano</a></h3>
                        <span class="team-desig">Human Resources</span>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="shape-mockup jump d-none d-xl-block" data-top="0%" data-right="0%"><img src="assets/img/bg/about_bg_dot1.png" alt="shape"></div>
         <div class="shape-mockup jump-reverse d-none d-xl-block" data-bottom="0" data-left="0%"><img src="assets/img/bg/about_bg_dot2.png" alt="shape"></div>
      </section>
      <!-- ===============>> Team area end here <<================= -->
      <!-- ===============>> Testimonials area start here <<================= -->
      <section class="testimonial-sec1 space bg-white">
         <div class="container">
            <div class="title-area text-center">
               <span class="sub-title style2">Testimonials</span>
               <h2 class="sec-title">What clients say About Us</h2>
            </div>
            <div class="row cu-carousel testi-slider1" data-slide-show="3" data-lg-slide-show="2" data-md-slide-show="2" data-dots="true" data-ml-dots="true">
               <div class="col-lg-4">
                  <div class="testi-box">
                     <div class="testi-box_profile">
                        <div class="media-body">
                           <h3 class="testi-box_name h5">Ralph Edwards</h3>
                           <span class="testi-box_desig">Banking Agent.</span>
                           <div class="review-rating">
                              <i class="fas fa-heart"></i>
                              <i class="fas fa-heart"></i>
                              <i class="fas fa-heart"></i>
                              <i class="fas fa-heart"></i>
                              <i class="far fa-heart"></i>
                           </div>
                        </div>
                        <div class="testi-box_avater">
                           <img src="assets/img/testimonial/testimonial-1.jpg" class="textimonial_x_100" alt="testimonial">
                           <div class="testi-box_quote">
                              <i class="fa fa-quote-right"></i>
                           </div>
                        </div>
                     </div>
                     <p class="testi-box_text">Duis tincidunt dolor et augue rhoncus vulputate. Integer consectetur at purus sit amet aliquam. Vestibulum nec nulla eleifend, venenatis dui id</p>
                  </div>
               </div>
               <div class="col-lg-4">
                  <div class="testi-box">
                     <div class="testi-box_profile">
                        <div class="media-body">
                           <h3 class="testi-box_name h5">Hamper Lucas</h3>
                           <span class="testi-box_desig">Customer Support.</span>
                           <div class="review-rating">
                              <i class="fas fa-heart"></i>
                              <i class="fas fa-heart"></i>
                              <i class="fas fa-heart"></i>
                              <i class="fas fa-heart"></i>
                              <i class="far fa-heart"></i>
                           </div>
                        </div>
                        <div class="testi-box_avater">
                           <img src="assets/img/testimonial/testimonial-2.jpg" class="textimonial_x_100" alt="testimonial">
                           <div class="testi-box_quote">
                              <i class="fa fa-quote-right"></i>
                           </div>
                        </div>
                     </div>
                     <p class="testi-box_text">Vestibulum tincidunt dolor et augue rhoncus vulputate. Integer consectetur at purus sit amet aliquam. Duis nec nulla eleifend, venenatis dui id</p>
                  </div>
               </div>
               <div class="col-lg-4">
                  <div class="testi-box testi-box-cus">
                     <div class="testi-box_profile">
                        <div class="media-body">
                           <h3 class="testi-box_name h5">Belal Hossainn</h3>
                           <span class="testi-box_desig">Bank Manager.</span>
                           <div class="review-rating">
                              <i class="fas fa-heart"></i>
                              <i class="fas fa-heart"></i>
                              <i class="fas fa-heart"></i>
                              <i class="fas fa-heart"></i>
                              <i class="far fa-heart"></i>
                           </div>
                        </div>
                        <div class="testi-box_avater">
                           <img src="assets/img/testimonial/testimonial-3.jpg" class="textimonial_x_100" alt="testimonial">
                           <div class="testi-box_quote">
                              <i class="fa fa-quote-right"></i>
                           </div>
                        </div>
                     </div>
                     <p class="testi-box_text">Integer tincidunt dolor et augue rhoncus vulputate. Vestibulum consectetur at purus sit amet aliquam. Duis nec nulla eleifend, venenatis dui id</p>
                  </div>
               </div>
               <div class="col-lg-4">
                  <div class="testi-box">
                     <div class="testi-box_profile">
                        <div class="media-body">
                           <h3 class="testi-box_name h5">Steve Hawkins</h3>
                           <span class="testi-box_desig">Financial Adviser.</span>
                           <div class="review-rating">
                              <i class="fas fa-heart"></i>
                              <i class="fas fa-heart"></i>
                              <i class="fas fa-heart"></i>
                              <i class="fas fa-heart"></i>
                              <i class="far fa-heart"></i>
                           </div>
                        </div>
                        <div class="testi-box_avater">
                           <img src="assets/img/testimonial/testimonial-3.jpg" class="textimonial_x_100" alt="testimonial">
                           <div class="testi-box_quote">
                              <i class="fa fa-quote-right"></i>
                           </div>
                        </div>
                     </div>
                     <p class="testi-box_text">Purus tincidunt dolor et augue rhoncus vulputate. Vestibulum consectetur at purus sit amet aliquam. Duis nec nulla eleifend, venenatis dui id</p>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- ===============>> Testimonials area end here <<================= -->
      <!-- ===============>> Blog area start here <<================= -->
      <section class="space bg-gradient1">
         <div class="container">
            <div class="title-area text-center">
               <span class="sub-title style2">Blog & News</span>
               <h2 class="sec-title">Latest Blog & News</h2>
            </div>
            <div class="row slider-shadow cu-carousel" id="blogSlide1" data-slide-show="3" data-lg-slide-show="2" data-md-slide-show="2" data-sm-slide-show="1" data-arrows="true">
               <div class="col-md-6 col-xl-4">
                  <div class="blog-card style3">
                     <div class="blog-img">
                        <img src="assets/img/blog/1.png" class="blog-height-cu" alt="blog image">
                     </div>
                     <div class="blog-card_content">
                        <div class="blog-xylene">
                           <a href="blog.html"><i class="far fa-user"></i>Hossain</a>
                           <a href="blog.html"><i class="fal fa-calendar-alt"></i>12 Oct. 2023</a>
                           <a href="blog.html"><i class="fal fa-square-quote"></i>14 Comment</a>
                        </div>
                        <h3 class="blog-title box-title"><a href="blog-details.html">Face the challenges of chain..</a></h3>
                     </div>
                  </div>
               </div>
               <div class="col-md-6 col-xl-4">
                  <div class="blog-card style3">
                     <div class="blog-img">
                        <img src="assets/img/blog/2.png" class="blog-height-cu" alt="blog image">
                     </div>
                     <div class="blog-card_content">
                        <div class="blog-xylene">
                           <a href="blog.html"><i class="far fa-user"></i>Hawkins</a>
                           <a href="blog.html"><i class="fal fa-calendar-alt"></i>13 Oct. 2023</a>
                           <a href="blog.html"><i class="fal fa-square-quote"></i>14 Comment</a>
                        </div>
                        <h3 class="blog-title box-title"><a href="blog-details.html">10 Tips for successful Banking..</a></h3>
                     </div>
                  </div>
               </div>
               <div class="col-md-6 col-xl-4">
                  <div class="blog-card style3">
                     <div class="blog-img">
                        <img src="assets/img/blog/3.png" class="blog-height-cu" alt="blog image">
                     </div>
                     <div class="blog-card_content">
                        <div class="blog-xylene">
                           <a href="blog.html"><i class="far fa-user"></i>Belal</a>
                           <a href="blog.html"><i class="fal fa-calendar-alt"></i>14 Oct. 2023</a>
                           <a href="blog.html"><i class="fal fa-square-quote"></i>14 Comment</a>
                        </div>
                        <h3 class="blog-title box-title"><a href="blog-details.html">Quick Fundamental Analysis.</a></h3>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- ===============>> Blog area end here <<================= -->
      <!-- ===============>> Cta area start here <<================= -->
      <section class="cta-sec7">
         <div class="container">
            <div class="row justify-content-end align-items-center">
               <div class="col-lg-8 col-md-8">
                  <div class="title-area mb-0">
                     <h2 class="cta-title h3 text-white">Hey! Have Account? Login Today!</h2>
                  </div>
               </div>
               <div class="col-lg-4 col-md-4 mt-4 mt-md-0 text-md-end">
                  <a href="signin.php" class="cu-btn style3">Login Now.. <i class="far fa-arrow-right"></i></a>
               </div>
            </div>
         </div>
      </section>
      <!-- ===============>>  CTA area end here <<================= -->
      <!-- ===============>> Footer area start here <<================= -->
      <footer class="footer-wrapper footer-layout3">
         <div class="widget-area">
            <div class="container">
               <div class="row justify-content-between">
                  <div class="col-md-6 col-xxl-4 col-xl-4">
                     <div class="widget footer-widget">
                        <div class="cu-widget-about">
                           <div class="about-logo">
                              <a href="index.html"><img src="assets/img/dark-logo.png" class="about-logo-dark" alt="Cauldron"></a>
                           </div>
                           <p class="about-text">Welcome to our remote and online banking site! We offer the best, standard and the most affordable products and banking services around. Register now and start finding great deals!..</p>
                           <div class="footer__app">
                              <div class="footer__app-item footer__app-item--apple">
                                 <div class="footer__app-inner">
                                    <div class="footer__app-thumb">
                                       <a href="https://www.apple.com/app-store/"  class="stretched-link">
                                       <img src="assets/img/widget/apple.png" alt="apple-icon">
                                       </a>
                                    </div>
                                    <div class="footer__app-content">
                                       <span>Download on the</span>
                                       <p class="mb-0">App Store</p>
                                    </div>
                                 </div>
                              </div>
                              <div class="footer__app-item footer__app-item--playstore">
                                 <div class="footer__app-inner">
                                    <div class="footer__app-thumb">
                                       <a href="https://play.google.com/store"  class="stretched-link">
                                       <img src="assets/img/widget/play.png" alt="playstore-icon">
                                       </a>
                                    </div>
                                    <div class="footer__app-content">
                                       <span>GET IT ON</span>
                                       <p class="mb-0 text-white">Google Play</p>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6 col-xl-auto">
                     <div class="widget widget_nav_menu footer-widget">
                        <h3 class="widget_title">Our Company</h3>
                        <div class="menu-all-pages-container">
                           <ul class="menu">
                              <li><a href="about.html">About Us</a></li>
                              <li><a href="blog.html">Blog & News</a></li>
                              <li><a href="services.html">Company Services</a></li>
                              <li><a href="team.html">Board of Directors</a></li>
                              <li><a href="testimonials.html">Testimonial</a></li>
                           </ul>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6 col-xl-auto">
                     <div class="widget widget_nav_menu footer-widget">
                        <h3 class="widget_title">Support</h3>
                        <div class="menu-all-pages-container">
                           <ul class="menu">
                              <li><a href="about.html">API Documentation</a></li>
                              <li><a href="faqs.html">FAQ</a></li>
                              <li><a href="https://demos.dlinkservices.co.uk/cauldron/service.html">Follow</a></li>
                              <li><a href="faqs.html">Quick Support</a></li>
                              <li><a href="home-2.html#">Merchadising License</a></li>
                              <li><a href="https://demos.dlinkservices.co.uk/cauldron/service-single.html">Google Workspace</a></li>
                           </ul>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6 col-xl-3">
                     <div class="widget footer-widget">
                        <h3 class="widget_title">Get In Touch</h3>
                        <div class="cu-widget-contact">
                           <div class="info-wrap">
                              <p class="info-wrap_text">
                                 218 Summit Boulevard, Birmingham, AL 35243
                              </p>
                           </div>
                           <div class="info-wrap">
                              <p class="info-wrap_text">
                                 Mon-Fri : 09.00 am-05.00 pm
                              </p>
                              <p class="info-wrap_text">
                                 Sat : 10.00 am-03.00 pm
                              </p>
                           </div>
                           <div class="info-wrap">
                              <a href="tel:1145656865" class="info-wrap_link">
                              +56 (239) 182-812
                              </a>
                              <a href="https://demos.dlinkservices.co.uk/cdn-cgi/l/email-protection#adc5c8c1c1c2eddec4d9c8c3ccc0c883cec2c0" class="info-wrap_link"><span class="__cf_email__" data-cfemail="20634f4e544143540d555360534954454e414d450e434f4d">[email&#160;protected]</span></a>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="copyright-wrap bg-navy">
            <div class="container">
               <div class="row justify-content-between">
                  <div class="col-auto">
                     <p class="copyright-text text-center pb-md-0 pb-4"><i class="fal fa-copyright"></i> 2023 Cauldron. All Rights Reserved By <a href="home-2.html#">Wublex Design.</a></p>
                  </div>
                  <div class="col-auto">
                     <div class="footer-links">
                        <div class="cu-social">
                           <a href="home-2.html#"><i class="fab fa-facebook-f"></i></a>
                           <a href="home-2.html#"><i class="fab fa-x-twitter"></i></a>
                           <a href="home-2.html#"><i class="fab fa-linkedin-in"></i></a>
                           <a href="home-2.html#"><i class="fab fa-behance"></i></a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </footer>
      <!-- ===============>> Footer area end here <<================= -->
      <!-- ===============>> ScrollToTop start here <<================= -->
      <div class="scroll-top">
         <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 307.919;"></path>
         </svg>
      </div>
      <!-- ===============>> ScrollToTop end here <<================= -->
      <!-- ===============>> All Js File <<================= -->
      <!-- Jquery -->
      <script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="assets/js/vendor/jquery-3.6.0.min.js"></script>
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
   <script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'97e1bbbdb9e3e913',t:'MTc1NzcwNDUyNA=='};var a=document.createElement('script');a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>