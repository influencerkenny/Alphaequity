<?php 
  require_once('conf/config.inc.php');
  if(!isset($_SESSION['userid_a']) && !isset($_COOKIE['userid_a'])){ 
    header('Location: ../');
    exit(); 
  }

  //var_dump(billCategories());
  
  $userid=$_SESSION['userid_a'];//;

  $sqlu=$cons->query("SELECT users.*, 
    (SELECT account_type FROM account_types WHERE id=users.account_type LIMIT 1) AS account,  
    (SELECT currency_code FROM currencies WHERE id=users.currency) AS currencycode, 
    (SELECT currency_symbol FROM currencies WHERE id=users.currency) AS currencysymbol, 
    (SELECT rate FROM currencies WHERE id=users.currency) AS rate, 
    (SELECT country FROM countries WHERE id=users.country) AS county,  
    (SELECT state FROM states WHERE id=users.state) AS province,  
    (SELECT account_type FROM account_types WHERE id=users.account_type LIMIT 1) AS accttype,   
    (SELECT city FROM cities WHERE id=users.city) AS town,  
    (SELECT SUM(total_payable) FROM loans WHERE userid=users.userid AND status='0') AS loan_payable,  
    (SELECT SUM(total_outstanding) FROM loans WHERE userid=users.userid AND status='0') AS loan_balance  
    FROM users WHERE md5(id)='$userid'");
  $rowu=$sqlu->fetch_object();

  if($sqlu->num_rows === 0){
    header('Location: ../');
    exit();
  }


  //UNVERIFIED ACCOUNT
  if((int)$rowu->email_verified == 0){
    header('Location: ../verify?email='.lower($rowu->email));
    exit();
  }

  /////////////////complete profile
  if(empty($rowu->passport) || is_null($rowu->passport)){
    require_once ('upload-signup-photo.php');
  }
  else{



      $sq=$cons->query("SELECT * FROM creditcards WHERE accountNumber='$rowu->userid'");
      $ro=$sq->fetch_object();
      if($sq->num_rows == 0){
          $found=false;
      }
      else{
          $found=true;
      }




    $sq8=$cons->query("SELECT * FROM kyc WHERE status='0'");
    $ky=$sq8->num_rows;

    if((int)$ky > 99){
      $ky='99+';
    }

    $username=sentence($rowu->fullname); ////////////////////This variable is used in transfer charges
    //////////////CURRENCY RATE
    $rate=1;

    if((int)$default_currency != (int)$rowu->currency){
        $rate = ((float)$default_rate / (float)$rowu->rate);
    }

    /////////LOANS
    $sq9=$cons->query("SELECT * FROM loans WHERE app_status='0'");
    $loanapp=$sq9->num_rows;

    if((int)$loanapp > 99){
      $loanapp='99+';
    }

    $sq2=$cons->query("SELECT * FROM loans WHERE status='0' AND app_status='1'");
    $loans=$sq2->num_rows;

    $sq22=$cons->query("SELECT SUM(principal) AS tot FROM loans WHERE status='0' AND app_status='1'");
    $ro22=$sq22->fetch_object();
    $totloans=$ro22->tot;


    $sq3=$cons->query("SELECT * FROM requests WHERE userid='$rowu->userid' AND status='0'");
    $requ=$sq3->num_rows;

    $sq4=$cons->query("SELECT * FROM mailbox WHERE email='$rowu->email' AND mread='0' ORDER BY id DESC");
    $row4=$sq4->fetch_object();
    $unread=$sq4->num_rows;

    if((int)$unread > 99){
      $unread='99+';
    }

    $sq5=$cons->query("SELECT * FROM notifications WHERE userid='$rowu->userid' AND status='0'");
    $unread5=$sq5->num_rows;

    if((int)$unread5 > 99){
      $unread5='99+';
    }





    $label=array();
    $income=array();
    $outcome=array();
    //$label[0]="0";
    //$income[0]="0";
    //$outcome[0]="0";

    $totcredits=0;
    $totdebits=0;

    $sqlf=$cons->query("SELECT DISTINCT(DATE(created_at)) AS cdate  FROM transactions WHERE DATE_FORMAT(created_at, '%Y')=DATE_FORMAT(DATE(NOW()), '%Y') ORDER BY id ASC") or die($cons->error);
    $r=0;
    while($rofn=$sqlf->fetch_object()){
      /////incomes
      $sqe=$cons->query("SELECT SUM(amount) AS income FROM transactions WHERE operation_type='1' AND DATE(created_at) = '$rofn->cdate'");
      $roc=$sqe->fetch_object();
      $totcredits += $roc->income;

      //////////transfer
      $sqe2=$cons->query("SELECT SUM(amount + charges) AS outcome FROM transactions WHERE operation_type='2' AND DATE(created_at) = '$rofn->cdate'");
      $roc2=$sqe2->fetch_object();
      $totdebits += $roc2->outcome;

      $r++;
    }

    $label[0]='Credit';
    $label[1]='Debit';
    $income[0]=$totcredits;
    $income[1]=$totdebits;



    include_once('process-data.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="author" content="Suly Digitals">
  <meta name="description" content="<?=$sitedesc?>">
  <meta name="keywords" content="<?=$sitekeywords?>">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?=$sitename?> | Dashboard</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../assets/css/all.min.css">
    <!-- DataTables -->
  <link rel="stylesheet" href="../assets/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="../assets/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="../assets/css/buttons.bootstrap4.min.css">

  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="../assets/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="../assets/css/icheck-bootstrap.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="../assets/css/OverlayScrollbars.min.css">
 <!-- Select2 -->
  <link rel="stylesheet" href="../assets/css/select2.min.css">
  <link rel="stylesheet" href="../assets/css/select2-bootstrap4.min.css">
   <!-- TOASTR  -->
  <link rel="stylesheet" href="../assets/css/iziToast.min.css" type="text/css">
    <link href="../assets/js/notification/snackbar/snackbar.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="./assets/css/elements/alert.css">
    <script src="../assets/js/sweetalerts/promise-polyfill.js"></script>
    <link href="../assets/js/sweetalerts/sweetalert2.min.css" rel="stylesheet" type="text/css" />
    <link href="../assets/js/sweetalerts/sweetalert.css" rel="stylesheet" type="text/css" />
    <link href="../assets/css/components/custom-sweetalert.css" rel="stylesheet" type="text/css" />

  <link rel="stylesheet" href="../assets/int/css/intlTelInput.css">

  <!-- BS Stepper -->
  <link rel="stylesheet" href="../assets/css/bs-stepper.min.css">

  <!-- Daterange picker -->
  <link rel="stylesheet" href="../assets/css/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="../assets/js/summernote/summernote-bs4.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../assets/css/adminlte.min.css">
  <link rel="stylesheet" href="../assets/css/displayCard.css">
  <link rel="stylesheet" href="../assets/css/card.css">
  <link rel="stylesheet" href="../assets/css/dash_1.css" type="text/css" />

   <link rel="stylesheet" type="text/css" href="../assets/css/forms/custom-clipboard.css">
  <link rel="stylesheet" type="text/css" href="../assets/js/dropify/dropify.min.css">

  <link href="../assets/js/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />

 <link rel="icon" href="../assets/img/<?=$favicon?>">
  <style type="text/css">
    .img-user{
       width: 80px !important; 
       height: 80px !important;
    }

    .h-40{
      height: 40px !important;
    }
  

    /*body, .content-wrapper{
      background-color: #f0ecfc;
      background-image: linear-gradient(315deg, #f0ecfc 0%, #C70039 74%);
      
      padding-bottom: 50px !important;
    }

    .content-wrapper h1, .content-wrapper li.breadcrumb-item, .content-wrapper li.breadcrumb-item a{
      text-shadow: 1px 2px 0px outset !important;
      color: #001E45 !important;
      text-transform: uppercase;
    }*/

    .content-wrapper h1{
      font-weight: normal;
      font-size: 36px !important;
    }

    aside.sidebar-dark-navy{
      color: #f59019 !important;
      background-color: #2759ab;
      background-image: linear-gradient(80deg, #2759ab 50%, #2759ab 20%);
      border-right: 2px solid #2759ab;
      margin-right: 30px !important;
    }

    nav.main-header{
      background-color: #2759ab;
      background-image: linear-gradient(316deg, #2759ab 40%, #2759ab 60%);
      color: #f59019 !important;
    }

    nav li a{
      color: #efefef !important;
      font-size: 16px !important;
    }

    .bg-card-1{
      background-color: #FCD128;
      background-image: linear-gradient(180deg, #FCD128 50%, #FCD128 50%);
      color: #ffffff;
    }

    .bg-card-2{
      background-color: #001E45;
      background-image: linear-gradient(315deg, #001E45 100%, #001E45 0%);
      color: #A2DCED;
      text-align: left !important;
    }

    .bg-card-3{
      background-color: #001E45; 
      color: #A2DCED;
      background-image: linear-gradient(180deg, #001E45 100%, #001E45 0%);
    }


    .card, .card input, .card select, .card select.selectbs4{
      color: #121212 !important;
    }


    /*aside.main-sidebar li.nav-item a:hover{
      background-color: #A2DCED !important;
      color: #001E45 !important;
      font-weight: 600 !important;
    }*/

    aside.main-sidebar li a.active{
      background-color: #3868ba !important;
      color: #efefef !important;
      font-weight: 600 !important;      
    }

    .card-title.title{
      border-bottom: 3px solid #121212;
      padding-bottom: 3px;
    }

    @media (max-width: 640px){
      .activities span.lead.desc-heading{
        font-size: 16px !important;
      }
      
      .desc-heading, .lead{
          font-size: 16px !important;
      }
    }

    input.h-54{
      height: 54px !important;
      padding-left: 20px;
      padding-right: 20px;
      color: #C0C0C0;
    }

    .h-54{
      height: 54px !important;
    }

    /*body, .wrapper > .content-wrapper{
      background-color: rgba(0, 30, 69, 0.1) !important;
    }

    label, table, table th, table td, input.form-control, select.custom-control, select.select2 {
      color: #121212 !important;
    }*/

    .telegram-icon{
      position: fixed; 
      right: 5px;
      bottom: 70px;
      z-index: 9999;
    }
  </style>


  <!-- jQuery -->
  <script src="../assets/js/jquery.min.js"></script>
  <!-- jQuery UI 1.11.4 -->
  <script src="../assets/js/jquery-ui.min.js"></script>
  <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
  <script>
    $.widget.bridge('uibutton', $.ui.button)
  </script>
  <!-- Bootstrap 4 -->
  <script src="../assets/js/bootstrap.bundle.min.js"></script>
  <!-- TOASTR -->
  <script src="../assets/js/jquery.numberonly.min.js"></script>
  <script type="text/javascript" src="../assets/js/iziToast.min.js"></script>

  <script type="text/javascript">
    "use strict";
    function notify(status,message) {
        iziToast[status]({
            message: message,
            position: "topRight"
        });
    }
  </script>


</head>
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed nav-flat text-sm">
  <input type="hidden" id="__token" value="<?=md5($rowu->id)?>">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center" style="background: rgba(0,0,0, 0.5); transition: opacity .25s, font-size .5s .25s, margin .5s .25s, padding .5s .25s;">
    <i class="fas fa-sync-alt fa-spin fa-5x"></i>
    <!-- <img class="animation__shake" src="../assets/img/AdminLTELogo.png" alt="" height="60" width="60"> -->
  </div>

  <?php if($req !== 'signout'){?>
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-dark navbar-light">
      <!-- Left navbar links -->
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        
        <li class="nav-item">
          <a class="nav-link" data-widget="fullscreen" href="#" role="button" title="Full Screen">
            <i class="fas fa-expand-arrows-alt"></i>
          </a>
        </li>
      </ul>

      <!-- Right navbar links -->
      <ul class="navbar-nav ml-auto">
        <!-- Navbar Search -->
        <li class="nav-item">
          <a class="nav-link" data-widget="navbar-search" href="#" role="button">
            <i class="fas fa-search"></i>
          </a>
          <div class="navbar-search-block">
            <form class="form-inline">
              <div class="input-group input-group-sm">
                <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search" required="required">
                <div class="input-group-append">
                  <button class="btn btn-navbar" type="submit">
                    <i class="fas fa-search"></i>
                  </button>
                  <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              </div>
            </form>
          </div>
        </li>

        <!-- Messages Dropdown Menu -->
        <li class="nav-item dropdown">
          <a class="nav-link" data-toggle="dropdown" href="#">
            <i class="far fa-comments"></i>
            <span class="badge badge-danger navbar-badge"><?=$unread?></span>
          </a>
          <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            <?php 
            $sqm=$cons->query("SELECT mailbox.*, (SELECT fullname FROM users WHERE email=mailbox.email_from) AS uname, (SELECT passport FROM users WHERE email=mailbox.email_from) AS photo FROM mailbox WHERE mread='0' AND email='$rowu->email' ORDER BY id DESC LIMIT 5");
            $p=0;
            while($rom=$sqm->fetch_object()){ 
              if(!empty($rom->photo) && !is_null($rom->photo)){
                $photo='<img src="../assets/img/users/'.$rom->photo.'" alt="" class="img-size-50 mr-3 img-circle" style="height: 50px; width: 50px;">';
              }
              else{
                $photo='<img src="../assets/img/users/avatar.png" alt="" class="img-size-50 mr-3 img-circle" style="height: 50px; width: 50px;">';
              }
            ?>
              <!-- Message Start -->
              <a href="./mailbox?readmail&ref=<?=$rom->id?>" class="dropdown-item text-secondary">
                <div class="media">
                  <?=$photo?>
                  <div class="media-body">
                    <h3 class="dropdown-item-title">
                      <?=sentence(abbr($rom->uname))?>
                    </h3>
                    <p class="text-sm"><?=truncateText($rom->subject,24)?></p>
                    <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> <?=formatOutput($rom->mdatetime)?></p>
                  </div>
                </div>
              </a>
              <!-- Message End -->
              <div class="dropdown-divider"></div>
            <?php 
              $p++;
            }

            if($p == 0){
            ?>
              <div class="dropdown-divider"></div>
            <?php 
            }
            ?>
            <a href="./mailbox" class="dropdown-item dropdown-footer text-secondary">See All Messages</a>
          </div>
        </li>



        <li class="nav-item dropdown">
          <a class="nav-link" data-toggle="dropdown" href="#">
            <i class="far fa-bell"></i>
            <span class="badge badge-warning navbar-badge"><?=(((int)$unread5 + (int)$unread) > 0?((int)$unread5 + (int)$unread):'0')?></span>
          </a>
          <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            <?php if(((int)$unread5 + (int)$unread) > 0){?>
              <span class="dropdown-item dropdown-header"><?=($unread5 + $unread)?> Notification<?=(((int)$unread5 + (int)$unread) > 0?'s':'')?></span>

              <?php if((int)$unread> 0){?>
                <div class="dropdown-divider"></div>
                <a href="./mailbox" class="dropdown-item">
                  <i class="fas fa-envelope mr-2"></i> <?=$unread.' New Message'.((int)$unread > 0?'s':'')?>
                  <span class="float-right text-muted text-sm"><?=((int)$unread > 0?formatOutput($row4->mdatetime):'')?></span>
                </a>
              <?php  
                }

                $sq6=$cons->query("SELECT DISTINCT(note_type) AS ntype, (SELECT created_at FROM notifications WHERE note_type=ntype ORDER BY created_at DESC LIMIT 1) AS date_time FROM notifications WHERE userid='$rowu->userid' AND status='0' ORDER BY note_type ASC");
                $r=0;
                while($row6 = $sq6->fetch_object()){
                  $sq7=$cons->query("SELECT COUNT(id) AS tot FROM notifications WHERE userid='$rowu->userid' AND status='0' AND note_type='$row6->ntype'");
                  $row7=$sq7->fetch_object();
                  if((int)$row6->ntype == 1){
                    $note='New Transfer'.((int)$row7->tot > 0?'s':'');
                    $icon='fas fas fa-route';
                  }
                  elseif((int)$row6->ntype == 2){
                    $note='Deposit'.((int)$row7->tot > 0?'s':'');
                    $icon='fas fa-wallet';
                  }
                  elseif((int)$row6->ntype == 3){
                    $note='Fund Request'.((int)$row7->tot > 0?'s':'');
                     $icon='fas fa-comment-dollar';
                  }
                  else{//if((int)$row6->ntype == 4){
                    $note='Other'.((int)$row7->tot > 0?'s':'');
                    $icon='fas fa-info-circle';
                  }
              ?>

              <div class="dropdown-divider"></div>
              <a href="./notifications?ref=<?=$row6->ntype?>" class="dropdown-item text-secondary">
                <i class="<?=$icon?> mr-2"></i> <?=$row7->tot.' '.$note?>
                <span class="float-right text-muted text-sm"><?=formatOutput($row6->date_time)?></span>
              </a>
              <?php 
              }
            }
            else{
            ?>
              <div class="text-center dropdown-item text-secondary">
                <i class="fas fa-info-circle mr-1"></i> No Notification!
              </div>
            <?php
            }
            ?>
            <div class="dropdown-divider"></div>
            <a href="./notifications" class="dropdown-item dropdown-footer text-secondary">See All Notifications</a>
          </div>
        </li>



        <!-- Notifications Dropdown Menu -->
        <li class="nav-item dropdown user-menu">
          <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
            <?php if(!is_null($rowu->passport) && !empty($rowu->passport)){?>
              <img class="img-circle elevation-2" src="../assets/img/users/<?=$rowu->passport?>" alt="User" style="height:24px; width:24px;">
            <?php }else{?>
              <img class="img-circle elevation-2" style="height:24px; width:24px;" src="../assets/img/users/avatar.png" alt="User">
            <?php }?>
            <span class="d-none d-md-inline"><?=explode(' ', $rowu->fullname)[1]?></span>
          </a>

          <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            <!-- User image -->
            <li class="user-header text-center w-100" style="align-items: center; text-align: center !important;">
              <?php if(!is_null($rowu->passport) && !empty($rowu->passport)){?>
                <img class="img-circle elevation-2" src="../assets/img/users/<?=$rowu->passport?>" alt="User" style="height:100px; width:100px;">
              <?php }else{?>
                <img class="img-circle elevation-2" style="height:100px; width:100px;" src="../assets/img/users/avatar.png" alt="User">
              <?php }?>

              <p>
                <?=abbr($rowu->fullname)?>
                <small>Member since <?=date('F, Y', strtotime($rowu->created_at))?></small>
              </p>
            </li>

            <li class="user-body">
              <div class="row">
                <div class="col-5 text-center">
                  <a href="./change-password" class="text-primary"><i class="fas fa-key"></i> Password</a>
                </div>
                <div class="col-4 text-center">
                  <a href="./transfer-pin" class="text-primary"><i class="fas fa-lock"></i> PIN</a>
                </div>
                <div class="col-3 text-center">
                  <a href="./2fa" class="text-primary"><i class="fas fa-user-circle"></i> 2FA</a>
                </div>
              </div>
            </li>

            <li class="user-footer">
              <a href="./profile" class="btn btn-default btn-flat text-primary"><i class="fas fa-user-circle mr-2"></i> Profile</a>
              <a href="./signout" class="btn btn-default btn-flat float-right text-primary"> Sign out <i class="fas fa-sign-out-alt text-danger ml-2"></i></a>
            </li>
          </ul>
        </li>

        <!-- <li class="nav-item">
          <a class="nav-link" data-widget="control-sidebar" data-controlsidebar-slide="true" href="#" role="button">
            <i class="fas fa-th-large"></i>
          </a>
        </li> -->
      </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-navy elevation-4">
      <a href="./" class="brand-link text-center bg-light">
        <span class="brand-text font-weight-light">
          <img src="../assets/img/<?=$lightlogo?>" height="32" alt="<?=$sitetitle?>">
        </span>
      </a>
      <!-- Sidebar -->
      <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 text-center">
          <div class="image w-100 d-block">
            <?php if(!is_null($rowu->passport) && !empty($rowu->passport)){?>
              <img class="img-circle elevation-4 img-user" src="../assets/img/users/<?=$rowu->passport?>" alt="User profile picture" style="height:150px; width:150px;">
            <?php }else{?>
              <img class="img-circle elevation-4 img-user" style="height:150px; width:150px;" src="../assets/img/users/avatar.png" alt="User profile picture">
            <?php }?>
          </div>
          <div class="info">
            <a href="./profile" class="d-block"><?=sentence(abbr($rowu->fullname))?></a>
          </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2 mb-4">
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <li class="nav-item text-sm">
              <a href="./" class="nav-link <?=($req=='./' || $req=='index.php'?'active':'')?>">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>
                  Dashboard
                </p>
              </a>
            </li>

            <li class="nav-item text-sm">
              <a href="./transfer" class="nav-link <?=($req=='transfer'?'active':'')?>">
                <i class="nav-icon fas fa-paper-plane"></i>
                <p class="title">
                  Credit/Debit Users
                </p>
              </a>
            </li>

            <li class="nav-item text-sm">
              <a href="./mgt-transactions" class="nav-link <?=($req=='mgt-transactions'?'active':'')?>">
                <i class="nav-icon fas fa-check"></i>
                <p class="title">
                  Approve Transactions
                </p>
              </a>
            </li>

            <!-- <li class="nav-item text-sm">
              <a href="./mobile-payment" class="nav-link <?=($req=='mobile-payment'?'active':'')?>">
                <i class="nav-icon fas fa-mobile"></i>
                <p>
                  Mobile Payment
                </p>
              </a>
            </li>

            <li class="nav-item text-sm">
              <a href="./request-fund" class="nav-link <?=($req=='request-fund'?'active':'')?>">
                <i class="nav-icon fas fa-comment-dollar"></i>
                <p>
                  Fund Request 
                </p>
              </a>
            </li> -->

            <!-- <li class="nav-item text-sm">
              <a href="./qrcode" class="nav-link <?=($req=='qrcode'?'active':'')?>">
                <i class="nav-icon fas fa-qrcode"></i>
                <p>
                  Qrcode
                </p>
              </a>
            </li> -->

            <li class="nav-item text-sm">
              <a href="./paybill" class="nav-link <?=($req=='paybill'?'active':'')?>">
                <i class="nav-icon fas fa-wallet"></i>
                <p>
                  Pay Bills
                </p>
              </a>
            </li>

            <li class="nav-item text-sm">
              <a href="./virtual-cards" class="nav-link <?=($req=='virtual-cards' || $req=='virtual-card'?'active':'')?>">
                <i class="nav-icon fas fa-credit-card"></i>
                <p>
                  Virtual Cards
                </p>
              </a>
            </li>

            <!-- <li class="nav-item text-sm">
              <a href="./gift-cards" class="nav-link <?=($req=='gift-cards'?'active':'')?>">
                <i class="nav-icon fas fa-gift"></i>
                <p>
                  Gift Card
                </p>
              </a>
            </li> -->

            <li class="nav-item text-sm <?=(($req=='crypto-deposit' || $req=='crypto-withdrawal' || $req=='crypto-settings')?'menu-open':'')?>">
              <a href="#" class="nav-link">
                <i class="nav-icon fab fa-btc"></i>
                <p class="">
                 Crypto Currency 
                  <i class="fas fa-angle-left right"></i>
                  <!-- <span class="badge badge-info right font-weight-normal" style="font-size: 10px;">New</span> -->
                </p>
              </a>
              <ul class="nav nav-treeview has-treeview pl-3">
                <li class="nav-item">
                  <a href="./crypto-deposit" class="nav-link <?=($req=='crypto-deposit'?'active':'')?>">
                    <!-- <i class="ion ion-arrow-right-b nav-icon"></i> -->
                    <span class="nav-icon">
                      <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 15v2a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3v-2m-8 1V4m0 12-4-4m4 4 4-4"/>
                      </svg>
                    </span>

                    <p>Deposit</p>
                  </a>
                </li>

                <li class="nav-item">
                  <a href="./crypto-withdrawal" class="nav-link <?=($req=='crypto-withdrawal'?'active':'')?>">
                    <span class="nav-icon">
                      <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 15v2a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3v-2M12 4v12m0-12 4 4m-4-4L8 8"/>
                      </svg>
                    </span>

                    <p>
                      Transfer
                    </p>
                  </a>
                </li>

                <li class="nav-item">
                  <a href="./crypto-settings" class="nav-link <?=($req=='crypto-settings'?'active':'')?>">
                    <span class="nav-icon">
                      <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M17 10v1.126c.367.095.714.24 1.032.428l.796-.797 1.415 1.415-.797.796c.188.318.333.665.428 1.032H21v2h-1.126c-.095.367-.24.714-.428 1.032l.797.796-1.415 1.415-.796-.797a3.979 3.979 0 0 1-1.032.428V20h-2v-1.126a3.977 3.977 0 0 1-1.032-.428l-.796.797-1.415-1.415.797-.796A3.975 3.975 0 0 1 12.126 16H11v-2h1.126c.095-.367.24-.714.428-1.032l-.797-.796 1.415-1.415.796.797A3.977 3.977 0 0 1 15 11.126V10h2Zm.406 3.578.016.016c.354.358.574.85.578 1.392v.028a2 2 0 0 1-3.409 1.406l-.01-.012a2 2 0 0 1 2.826-2.83ZM5 8a4 4 0 1 1 7.938.703 7.029 7.029 0 0 0-3.235 3.235A4 4 0 0 1 5 8Zm4.29 5H7a4 4 0 0 0-4 4v1a2 2 0 0 0 2 2h6.101A6.979 6.979 0 0 1 9 15c0-.695.101-1.366.29-2Z" clip-rule="evenodd"/>
                      </svg>
                    </span>

                    <p>
                      Crypto Settings
                    </p>
                  </a>
                </li>
              </ul>
            </li>



            <li class="nav-item text-sm <?=(($req=='new-loan' || $req=='view-loan' || $req=='loan-calculator')?'menu-open':'')?>">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-dollar-sign"></i>
                <p class="">
                 Loan 
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview has-treeview pl-3">
                <li class="nav-item">
                  <a href="./new-loan" class="nav-link <?=($req=='new-loan'?'active':'')?>">
                    <i class="ion ion-arrow-right-b nav-icon"></i>
                    <p>New Loan<?=((int)$loanapp > 1?'s':'')?><span class="right badge badge-danger img-circle"><?=$loanapp?></span></p>
                  </a>
                </li>

                <li class="nav-item">
                  <a href="./view-loan" class="nav-link <?=($req=='view-loan'?'active':'')?>">
                    <i class="ion ion-arrow-right-b nav-icon"></i>
                    
                    <p>View Loans<span class="right badge badge-danger img-circle"><?=$loans?></span></p>
                  </a>
                </li>

                <li class="nav-item">
                  <a href="./loan-calculator" class="nav-link <?=($req=='loan-calculator'?'active':'')?>">
                    <i class="ion ion-arrow-right-b nav-icon"></i>
                    <p>Calculator</p>
                  </a>
                </li>
              </ul>
            </li>


            <li class="nav-item text-sm <?=(($req=='currency' || $req=='charges' || $req=='users' || $req=='blog' || $req=='faq' || $req=='beneficiaries' || $req=='pending-deposit' || $req=='approved-deposit' || $req=='rejected-deposit' || $req=='banks' || $req=='request-limit' || $req=='bills' || $req == 'company-account')?'menu-open':'')?>">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-book mr-1"></i>
                <p class="text-uppercase">
                  Management
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <!-- <li class="nav-item">
                  <a href="./company-account" class="nav-link <?=($req=='company-account'?'active':'')?>">
                    <i class="fas fa-building nav-icon"></i>
                    <p>Company Account</p>
                  </a>
                </li> -->
                <li class="nav-item">
                  <a href="./currency" class="nav-link <?=($req=='currency'?'active':'')?>">
                    <i class="ion ion-pricetags nav-icon"></i>
                    <p>Currency</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="./banks" class="nav-link <?=($req=='banks'?'active':'')?>">
                    <i class="fas fa-building nav-icon"></i>
                    <p>Banks</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="./bills" class="nav-link <?=($req=='bills'?'active':'')?>">
                    <i class="fas fa-fire nav-icon"></i>
                    <p>Bill Vendors</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="./users" class="nav-link <?=($req=='users'?'active':'')?>">
                    <i class="ion ion-ios-people nav-icon"></i>
                    <p>Users</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="./beneficiaries" class="nav-link <?=($req=='beneficiaries'?'active':'')?>">
                    <i class="ion ion-arrow-swap nav-icon"></i>
                    <p>Beneficiary</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="./charges" class="nav-link <?=($req=='charges'?'active':'')?>">
                    <i class="nav-icon ion ion-arrow-graph-up-right"></i>
                    <p>
                      Transfer Charges
                    </p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="./blog" class="nav-link <?=($req=='blog'?'active':'')?>">
                    <i class="fa fa-newspaper nav-icon"></i>
                    <p>Blog</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="./faq" class="nav-link <?=($req=='faq'?'active':'')?>">
                    <i class="fa fa-question-circle nav-icon"></i>
                    <p>FAQs</p>
                  </a>
                </li>
              </ul>
            </li>

            <li class="nav-item text-sm <?=(($req=='profits' || $req=='transactions' || $req=='login-history' || $req=='view-request')?'menu-open':'')?>">
              <a href="#" class="nav-link">
                <i class="nav-icon fa fa-chart-pie"></i>
                <span class="badge badge-danger right img-circle"><?=(($requ > 9)?'9+':$requ)?></span>
                <p class="text-uppercase">
                 Report
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="./view-request" class="nav-link <?=($req=='view-request'?'active':'')?>">
                      <i class="ion ion-arrow-right-b nav-icon"></i>
                      <p>
                        View Requests
                        <span class="right badge badge-danger img-circle"><?=$requ?></span>
                      </p>
                    </a>
                  </li>
                <li class="nav-item">
                  <a href="./profits" class="nav-link <?=($req=='profits'?'active':'')?>">
                    <i class="ion ion-social-euro nav-icon"></i>
                    <p>Profit Log</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="./transactions" class="nav-link <?=($req=='transactions'?'active':'')?>">
                    <i class="ion ion-arrow-swap nav-icon"></i>
                    <p>Transaction Log</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="./login-history" class="nav-link <?=($req=='login-history'?'active':'')?>">
                    <i class="ion ion-log-in nav-icon"></i>
                    <p>Login History</p>
                  </a>
                </li>
              </ul>
            </li>

            <li class="nav-item text-sm <?=(($req=='change-password' || $req=='transfer-pin' || $req=='2fa' || $req=='profile')?'menu-open':'')?>">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-cog mr-1"></i>
                <p class="text-uppercase">
                  MY SETTINGS
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="./profile" class="nav-link <?=($req=='profile'?'active':'')?>">
                    <i class="nav-icon ion ion-person"></i>
                    <p>
                      Profile
                    </p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="./transfer-pin" class="nav-link <?=($req=='transfer-pin'?'active':'')?>">
                    <i class="ion ion-arrow-right-b nav-icon"></i>
                    <p>Transfer PIN</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="./2fa" class="nav-link <?=($req=='2fa'?'active':'')?>">
                    <i class="ion ion-arrow-right-b nav-icon"></i>
                    <p>2FA Login</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="./change-password" class="nav-link <?=($req=='change-password'?'active':'')?>">
                    <i class="ion ion-arrow-right-b nav-icon"></i>
                    <p>Change Password</p>
                  </a>
                </li>
              </ul>
            </li>

            <li class="nav-item text-sm <?=(($req=='general-settings' || $req=='module-settings' || $req=='extensions' || $req=='cookie-mgt' || $req=='email-mgt' || $req=='sms-mgt' || $req=='gateways')?'menu-open':'')?>">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-cogs mr-1"></i>
                <p class="text-uppercase">
                  SETTINGS
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="./general-settings" class="nav-link <?=($req=='general-settings'?'active':'')?>">
                    <i class="ion ion-ios-settings nav-icon"></i>
                    <p>General Settings</p>
                  </a>
                </li>
                <!-- <li class="nav-item">
                  <a href="./module-settings" class="nav-link <?=($req=='module-settings'?'active':'')?>">
                    <i class="ion ion-ios-settings-strong nav-icon"></i>
                    <p>Module Settings</p>
                  </a>
                </li> -->
                <li class="nav-item">
                  <a href="./email-mgt" class="nav-link <?=($req=='email-mgt'?'active':'')?>">
                    <i class="ion ion-ios-email-outline nav-icon"></i>
                    <p>Email Manager</p>
                  </a>
                </li>
                <!-- <li class="nav-item">
                  <a href="./cookie-mgt" class="nav-link <?=($req=='cookie-mgt'?'active':'')?>">
                    <i class="ion ion-ios-information-outline nav-icon"></i>
                    <p>GDPR Cookie</p>
                  </a>
                </li> -->
              </ul>
            </li>


            <li class="nav-item text-sm <?=(($req=='aboutus' || $req=='contactus' || $req=='province' || $req=='cities' || $req=='social-icon' || $req=='tc' || $req=='testimonial' || $req=='slider')?'menu-open':'')?>">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-book mr-1"></i>
                <p class="text-uppercase">
                  FRONTEND MANAGER
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <!-- <li class="nav-header">FRONTENT MANAGER</li> -->
                <li class="nav-item text-sm">
                  <a href="./aboutus" class="nav-link <?=($req=='aboutus'?'active':'')?>">
                    <i class="nav-icon fas fa-info-circle"></i>
                    <p>
                      About Us
                    </p>
                  </a>
                </li>
                <li class="nav-item text-sm">
                  <a href="./contactus" class="nav-link <?=($req=='contactus'?'active':'')?>">
                    <i class="nav-icon fas fa-info-circle"></i>
                    <p>
                      Contact Us
                    </p>
                  </a>
                </li>
                <li class="nav-item text-sm">
                  <a href="./province" class="nav-link <?=($req=='province'?'active':'')?>">
                    <i class="nav-icon fas fa-map-marker"></i>
                    <p>
                      State/Province
                    </p>
                  </a>
                </li>
                <li class="nav-item text-sm">
                  <a href="./cities" class="nav-link <?=($req=='cities'?'active':'')?>">
                    <i class="nav-icon fas fa-car"></i>
                    <p>
                      Cities/Towns
                    </p>
                  </a>
                </li>
                <li class="nav-item text-sm">
                  <a href="./social-icon" class="nav-link <?=($req=='social-icon'?'active':'')?>">
                    <i class="nav-icon fas fa-icons"></i>
                    <p>
                      Social Icon
                    </p>
                  </a>
                </li>
                <li class="nav-item text-sm">
                  <a href="./tc" class="nav-link <?=($req=='tc'?'active':'')?>">
                    <i class="nav-icon fas fa-exclamation-triangle"></i>
                    <p>
                      Terms & Policy
                    </p>
                  </a>
                </li>
                <li class="nav-item text-sm">
                  <a href="./testimonial" class="nav-link <?=($req=='testimonial'?'active':'')?>">
                    <i class="nav-icon fas fa-comments"></i>
                    <p>
                      Testimonial
                    </p>
                  </a>
                </li>
                <!-- <li class="nav-item text-sm">
                  <a href="./slider" class="nav-link <?=($req=='slider'?'active':'')?>">
                    <i class="nav-icon fas fa-exchange-alt"></i>
                    <p>
                      Sliders
                    </p>
                  </a>
                </li> -->
              </ul>
            </li>

            <li class="nav-item text-sm">
              <a href="./mailbox" class="nav-link <?=(($req=='mailbox' || $req=='sent' || $req=='compose')?'active':'')?>">
                <i class="nav-icon fas fa-envelope"></i>
                <p>
                  Support Ticket
                  <?=((int)$unread > 0?'<span class="right badge badge-danger img-circle">'.$unread.'</span>':'')?>
                </p>
              </a>
            </li>

            <li class="nav-item text-sm">
              <a href="./signout" class="nav-link <?=($req=='signout'?'active':'')?>">
                <i class="nav-icon fas fa-power-off"></i>
                <p>
                  Log Out
                </p>
              </a>
            </li>

          </ul>
        </nav>
        <!-- /.sidebar-menu -->
      </div>
      <!-- /.sidebar -->
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <div class="row" id="sticker_0">
        <div class="col-12 d-flex d-flex-column align-items-center justify-content-between">
            <!-- TradingView Widget BEGIN -->
          <div class="tradingview-widget-container">
            <div class="tradingview-widget-container__widget d-flex d-flex-column flex-nowrap"></div>
            <!-- <div class="tradingview-widget-copyright"><a href="https://www.tradingview.com/markets/" rel="noopener" target="_blank"><span class="blue-text">Markets today</span></a> by TradingView</div> -->
            <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js" async>
            {
            "symbols": [
              {
                "proName": "FOREXCOM:SPXUSD",
                "title": "S&P 500"
              },
              {
                "proName": "FOREXCOM:NSXUSD",
                "title": "US 100"
              },
              {
                "proName": "FX_IDC:EURUSD",
                "title": "EUR/USD"
              },
              {
                "proName": "BITSTAMP:BTCUSD",
                "title": "Bitcoin"
              },
              {
                "proName": "BITSTAMP:ETHUSD",
                "title": "Ethereum"
              },
              {
                "description": "Tetherus",
                "proName": "BINANCE:BTCUSDT"
              },
              {
                "description": "Gold",
                "proName": "TVC:GOLD"
              },
              {
                "description": "Silver",
                "proName": "TVC:SILVER"
              },
              {
                "description": "GBP/USD",
                "proName": "FX:GBPUSD"
              },
              {
                "description": "Naira",
                "proName": "FX_IDC:USDNGN"
              }
            ],
            "showSymbolLogo": true,
            "colorTheme": "dark",
            "isTransparent": false,
            "displayMode": "regular",
            "locale": "en"
            }
            </script>
          </div>
        </div>
      </div>

      <div class="container">
        <?php if($req !== './' && $req !== '' && !empty($req)){
          include_once $req.'.php';
        }
        else{
          ///////////TOTAL USER EXCL ADMIN
          $squ=$cons->query("SELECT * FROM users WHERE md5(id) != '$userid'");
          $totusers=$squ->num_rows;

          ///////////TOTAL BANKS
          $squb=$cons->query("SELECT * FROM banks");
          $totbanks=$squb->num_rows;

          ///////////TOTAL BILLS
          $squbi=$cons->query("SELECT * FROM bills");
          $totbills=$squbi->num_rows; 


        ?>
            <div class="content-header">
              <div class="container-fluid">
                <div class="row mb-2">
                  <div class="col-sm-6">
                    <!-- <h1 class="m-0">Dashboard</h1> -->
                  </div>
                  <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                      <li class="breadcrumb-item"><a href="./">Home</a></li>
                      <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                  </div>
                </div>
              </div>
            </div>

            <!-- Main content -->
            <section class="content">
              <div class="container-fluid">
                <?php /*if(isset($_SESSION['alert'])){?>
                    <div class="alert alert-success animated bounceIn">
                      <button type="button" class="close" data-dismiss="alert"><i class="fas fa-times"></i></button>
                      <i class="ion ion-ios-checkmark-outline"></i> <?=$_SESSION['alert']?>
                    </div>
                <?php*/       
                if(isset($_SESSION['alert'])){
                  //echo $_SESSION['alert']; 
                  unset($_SESSION['alert']);
                }
                ?>

              <div class="row mb-5">
                <div class="col-lg-4 col-12 order-lg-2 mb-4">
                  <h4><?=sentence($rowu->account)?></h4>
                  <div class="widget widget-account-invoice-three">

                      <div class="widget-heading">
                          <div class="wallet-usr-info">
                              <div class="usr-name">
                                  <span>
                                    <?php if(!is_null($rowu->passport) && !empty($rowu->passport)){?>
                                      <img class="img-fluid" src="../assets/img/users/<?=$rowu->passport?>" alt="">
                                    <?php }else{?>
                                      <img class="img-fluid" src="../assets/img/users/avatar.png" alt="">
                                    <?php }?> <?=$rowu->fullname?>
                                  </span>
                              </div>

                              <div class="add">
                                  <span><a  data-toggle="modal" data-target="#exampleModal"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus text-white"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg></a></span>
                              </div>
                          </div>
                          <div class="wallet-balance">
                              <p>Balance</p>
                              <h5 class=""><span class="w-currency"><?=$rowu->currencysymbol?></span><?php echo number_format($rowu->balance, 2, '.', ','); ?></h5>
                          </div>
                          <?php
                          if(!empty($rowu->loan_balance) && (float)$rowu->loan_balance > 0){
                            ?>
                            <div class="wallet-balance">
                                <p class="">Loan Amount</p>
                                <h5 class="text-danger"><span class="w-currency text-danger"><?=$rowu->currencysymbol?></span><?=$rowu->loan_balance?></h5>
                            </div>
                            <?php
                          }
                          ?>
                      </div>

                      <div class="widget-amount">

                          <div class="w-a-info">
                              <span class="fa-stack fa-sm">
                                <i class="far fa-circle fa-stack-2x"></i>
                                <i class="fas fa-stack-1x" style="font-size: 14px;">&euro;</i>
                              </span>
                              <span>EUR Bal </span>

                              <div class="text-center" style="letter-spacing: -1.3px; font-family: sans-serif; font-size: 16px;">
                                <span id="bal" class="bal">
                                  <?=number_format($rowu->euro_balance,2)?>
                                </span>

                                <!--<span id="balx" class="balx <?=((int)$rowu->hide_balance == 0?'d-none':'')?>" style="font-size: 16px; position: relative; top: -5px;">
                                  <i class="fas fa-asterisk"></i>
                                  <i class="fas fa-asterisk"></i>
                                  <i class="fas fa-asterisk"></i>
                                  <i class="fas fa-asterisk"></i>
                                  <i class="fas fa-asterisk"></i>
                                  <i class="fas fa-asterisk"></i>
                                  <i class="fas fa-asterisk"></i>
                                  <i class="fas fa-asterisk"></i>
                                  <i class="fas fa-asterisk"></i>
                                </span>--> 
                                <span class="font-weight-normal">&euro;</span>
                              </div>
                          </div>

                          <div class="w-a-info funds-spent">
                            <span class="fa-stack fa-sm">
                              <i class="far fa-circle fa-stack-2x"></i>
                              <i class="fas fa-hand-holding-usd fa-stack-1x" style="font-size: 14px;"></i>
                            </span>
                            <span>Loan<?=((int)$loans > 1?'s':'')?> </span>

                            <!-- <span><?=($loan_found > 0?$loan->rate_type:'NO LOAN')?></span> -->

                            <div class="text-center" style="letter-spacing: -1.3px; font-family: sans-serif; font-size: 16px;">
                              
                              <span id="bal" class="bal <?=((int)$rowu->hide_balance == 0?'':'d-none')?>"><?=number_format(round(((float)$totloans * (float)$rate),2),2)?></span>
                              
                              <span id="balx" class="balx <?=((int)$rowu->hide_balance == 0?'d-none':'')?>" style="font-size: 16px; position: relative; top: -5px;">
                                <i class="fas fa-asterisk"></i>
                                <i class="fas fa-asterisk"></i>
                                <i class="fas fa-asterisk"></i>
                                <i class="fas fa-asterisk"></i>
                                <i class="fas fa-asterisk"></i>
                                <i class="fas fa-asterisk"></i>
                                <i class="fas fa-asterisk"></i>
                                <i class="fas fa-asterisk"></i>
                                <i class="fas fa-asterisk"></i>
                              </span> 
                              <span class="font-weight-normal"><?=$rowu->currencysymbol?></span>
                            </div>
                          </div>
                      </div>

                      <div class="widget-content">
                        <div class="invoice-list">
                          <div class="inv-action">
                              <a href="./transaction-logs" class="btn btn-outline-primary view-details">View Transactions</a>
                          </div>
                        </div>
                      </div>

                  </div>
                </div>

                <div class="col-lg-4 col-12 order-lg-1 mb-4">
                  <h4 class="pl-4 pl-md-0">Transactions</h4>

                  <div class="widget widget-account-invoice-three">
                    <div class="widget-heading">
                      <div class="bills-stats text-center d-none">
                          <?php
                          if((int)$rowu->status == 1){
                            echo '<span class="btn btn-success">Active</span>';
                          }
                          else{
                            echo "Banned";
                          }
                          ?>
                      </div>

                      <div class="invoice-list pt-4">

                          <div class="inv-detail">
                              <?php
                              //$acct_id = userDetails('acct_no');

                              $sql2="SELECT * FROM transactions LEFT JOIN users ON transactions.userid =users.userid WHERE transactions.userid =users.userid ORDER BY transactions.id DESC LIMIT 1";
                              $stmt = $cons->query($sql2);

                              $sn=1;
                              while ($result = $stmt->fetch_object()){
                                $transStatus = transStatus($result);

                                if((int)$result->operation_type === 1){
                                    $trans_type = "<span class='text-success'>Credit</span>";
                                }else if((int)$result->operation_type === 2){
                                    $trans_type = "<span class='text-danger'>Debit</span>";
                                }

                                $senderName = $result->fullname;
                                $description = $result->description;

                                ?>
                          
                         
                                <div class="info-detail-3">
                                    <p class="text-white font-weight-normal">Last Transaction</p>
                                    
                                     <p><span class="text-white font-weight-normal lead"> <?= $rowu->currencysymbol.number_format($result->amount,2) ?></span></p>
                                </div>
                                <?php
                              }
                              ?>
                      
                            <div class="info-detail-2">
                                <p class="text-white font-weight-normal">Login IP:</p>
                                <p class="text-white"><span class="bill-amount text-white font-weight-normal"><?= '<img src="http://api.hostip.info/flag.php?ip='.get_client_ip().'" style="width:24px;"> '.get_client_ip() ?> </span></p>
                            </div>
                                  
                            <div class="info-detail-2">
                                <p class="text-white font-weight-normal">Login Date:</p>
                                <p class="text-white mb-0"><span class="bill-amount text-white"><?=date('d M Y H:i:s', strtotime($rowu->lastlogin))?> </span></p>
                            </div>
                          </div>
                      </div>
                    </div>

                    <div class="widget-amount">

                        <div class="w-a-info funds-received">
                          <a  class="btn btn-success btn-lg col-12" href="./deposit">
                            Deposit
                          </a>
                        </div>

                        <div class="w-a-info funds-spent">
                          <a href="./transfer" class="btn btn-primary btn-lg col-12">Credit/Debit Users</a>
                        </div>
                    </div>

                    <div class="widget-content">
                      <div class="invoice-list">
                        <div class="inv-action">
                          <a href="./transaction-logs" class="btn btn-outline-primary view-details">View Transactions</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-lg-4 col-12 order-lg-0 mb-4">
                  <h4 class="pl-4 pl-md-0">Credit Card</h4>

                  <div class="row">
                    <div class="col-12">
                      <div class="pb-0 w-100">
                        <div class="containerx preload m-0 p-0">
                          <div class="creditcard" style="min-width: 100% !important;">
                            <div class="front" id="flipback">
                                  <div id="ccsingle"><?=($found && (int)$ro->status==1?$ro->logo:'')?></div>
                                  <svg version="1.1" id="cardfront" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                       x="0px" y="0px" viewBox="0 0 750 471" style="enable-background:new 0 0 750 471;" xml:space="preserve">
                                  <g id="Front">
                                      <g id="CardBackground">
                                          <g id="Page-1_1_">
                                              <g id="amex_1_">
                                                  <path id="Rectangle-1_1_" class="lightcolor <?=($found && (int)$ro->status==1?$ro->lightcolor:'grey')?>" d="M40,0h670c22.1,0,40,17.9,40,40v391c0,22.1-17.9,40-40,40H40c-22.1,0-40-17.9-40-40V40
                                          C0,17.9,17.9,0,40,0z" />
                                              </g>
                                          </g>
                                          <path class="darkcolor <?=($found && (int)$ro->status==1?$ro->darkcolor:'greydark')?>" d="M750,431V193.2c-217.6-57.5-556.4-13.5-750,24.9V431c0,22.1,17.9,40,40,40h670C732.1,471,750,453.1,750,431z" />
                                      </g>
                                      <text transform="matrix(1 0 0 1 60.106 295.0121)" id="svgnumber" class="st2 st3 st4"><?=($found && (int)$ro->status==1?(substr($ro->cardNumber, 0, 4).' **** **** '.substr($ro->cardNumber, strlen($ro->cardNumber)-4, 4)):'0000 0000 0000 0000')?></text>
                                      <text transform="matrix(1 0 0 1 54.1064 428.1723)" id="svgname" class="st2 st5 st6"><?=($found && (int)$ro->status==1?$ro->accountName:'')?></text>
                                      <text transform="matrix(1 0 0 1 54.1074 389.8793)" class="st7 st5 st8">Card Holder Name</text>
                                      <text transform="matrix(1 0 0 1 479.7754 388.8793)" class="st7 st5 st8">Expiry</text>
                                      <text transform="matrix(1 0 0 1 65.1054 241.5)" class="st7 st5 st8">Card Number</text>
                                      <g>
                                          <text transform="matrix(1 0 0 1 574.4219 433.8095)" id="svgexpire" class="st2 st5 st9"><?=($found && (int)$ro->status==1?$ro->expiryDate:'00/00')?></text>
                                          <text transform="matrix(1 0 0 1 479.3848 417.0097)" class="st2 st10 st11">VALID</text>
                                          <text transform="matrix(1 0 0 1 479.3848 435.6762)" class="st2 st10 st11">THRU</text>
                                          <polygon class="st2" points="554.5,421 540.4,414.2 540.4,427.9    " />
                                      </g>
                                      <g id="cchip">
                                          <g>
                                              <path class="st2" d="M168.1,143.6H82.9c-10.2,0-18.5-8.3-18.5-18.5V74.9c0-10.2,8.3-18.5,18.5-18.5h85.3
                                      c10.2,0,18.5,8.3,18.5,18.5v50.2C186.6,135.3,178.3,143.6,168.1,143.6z" />
                                          </g>
                                          <g>
                                              <g>
                                                  <rect x="82" y="70" class="st12" width="1.5" height="60" />
                                              </g>
                                              <g>
                                                  <rect x="167.4" y="70" class="st12" width="1.5" height="60" />
                                              </g>
                                              <g>
                                                  <path class="st12" d="M125.5,130.8c-10.2,0-18.5-8.3-18.5-18.5c0-4.6,1.7-8.9,4.7-12.3c-3-3.4-4.7-7.7-4.7-12.3
                                          c0-10.2,8.3-18.5,18.5-18.5s18.5,8.3,18.5,18.5c0,4.6-1.7,8.9-4.7,12.3c3,3.4,4.7,7.7,4.7,12.3
                                          C143.9,122.5,135.7,130.8,125.5,130.8z M125.5,70.8c-9.3,0-16.9,7.6-16.9,16.9c0,4.4,1.7,8.6,4.8,11.8l0.5,0.5l-0.5,0.5
                                          c-3.1,3.2-4.8,7.4-4.8,11.8c0,9.3,7.6,16.9,16.9,16.9s16.9-7.6,16.9-16.9c0-4.4-1.7-8.6-4.8-11.8l-0.5-0.5l0.5-0.5
                                          c3.1-3.2,4.8-7.4,4.8-11.8C142.4,78.4,134.8,70.8,125.5,70.8z" />
                                              </g>
                                              <g>
                                                  <rect x="82.8" y="82.1" class="st12" width="25.8" height="1.5" />
                                              </g>
                                              <g>
                                                  <rect x="82.8" y="117.9" class="st12" width="26.1" height="1.5" />
                                              </g>
                                              <g>
                                                  <rect x="142.4" y="82.1" class="st12" width="25.8" height="1.5" />
                                              </g>
                                              <g>
                                                  <rect x="142" y="117.9" class="st12" width="26.2" height="1.5" />
                                              </g>
                                          </g>
                                      </g>
                                  </g>
                                    <g id="Back">
                                    </g>
                              </svg>
                            </div>

                            <div class="back" id="flipfront">
                                  <svg version="1.1" id="cardback" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                       x="0px" y="0px" viewBox="0 0 750 471" style="enable-background:new 0 0 750 471;" xml:space="preserve">
                              <g id="Front">
                                  <line class="st0" x1="35.3" y1="10.4" x2="36.7" y2="11" />
                              </g>
                              <g id="Back">
                                  <g id="Page-1_2_">
                                      <g id="amex_2_">
                                          <path id="Rectangle-1_2_" class="darkcolor greydark" d="M40,0h670c22.1,0,40,17.9,40,40v391c0,22.1-17.9,40-40,40H40c-22.1,0-40-17.9-40-40V40 C0,17.9,17.9,0,40,0z" />
                                      </g>
                                  </g>
                                  <rect y="61.6" class="st2" width="750" height="78" />
                                  <g>
                                      <path class="st3" d="M701.1,249.1H48.9c-3.3,0-6-2.7-6-6v-52.5c0-3.3,2.7-6,6-6h652.1c3.3,0,6,2.7,6,6v52.5 C707.1,246.4,704.4,249.1,701.1,249.1z" />
                                      <rect x="42.9" y="198.6" class="st4" width="664.1" height="10.5" />
                                      <rect x="42.9" y="224.5" class="st4" width="664.1" height="10.5" />
                                      <path class="st5" d="M701.1,184.6H618h-8h-10v64.5h10h8h83.1c3.3,0,6-2.7,6-6v-52.5C707.1,187.3,704.4,184.6,701.1,184.6z" />
                                  </g>
                                  <text transform="matrix(1 0 0 1 621.999 227.2734)" id="svgsecurity" class="st6 st7"><?=($found && (int)$ro->status==1?$ro->cvv:'000')?></text>
                                  <g class="st8">
                                      <text transform="matrix(1 0 0 1 518.083 280.0879)" class="st9 st6 st10">Security code</text>
                                  </g>
                                  <rect x="58.1" y="378.6" class="st11" width="375.5" height="13.5" />
                                  <rect x="58.1" y="405.6" class="st11" width="421.7" height="13.5" />
                                  <text transform="matrix(1 0 0 1 59.5073 228.6099)" id="svgnameback" class="st12 st13"><?=sentence($found && (int)$ro->status==1?$ro->cardType:'')?></text>
                              </g>
                              </svg>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-12 mt-5 mt-md-0">
                      <div class="card card-body">
                        <?php 
                        $sqb=$cons->query("SELECT SUM(amount) AS amt, SUM(charges) AS charged FROM transactions WHERE userid='$rowu->userid' AND operation_type='1' AND DATE(created_at)=DATE(NOW())");
                        $rowb=$sqb->fetch_object();
                        if($sqb->num_rows > 0){
                          $credited2 = $rowb->amt;
                        }
                        else{
                          $credited2=0;
                        }

                        $sqb2=$cons->query("SELECT SUM(amount) AS amt, SUM(charges) AS charged FROM transactions WHERE userid='$rowu->userid' AND operation_type='2' AND DATE(created_at)=DATE(NOW())");
                        $rowb2=$sqb2->fetch_object();
                        if($sqb2->num_rows > 0){
                          $debited2 = (float)$rowb2->amt + (float)$rowb2->charged;
                        }
                        else{
                          $debited2=0;
                        }

                        ?>
                        <div class="row">
                          <div class="col-6 font-weight-normal">
                            TODAY'S CREDIT: <br>
                            <span class="lead font-weight-bold">
                              <?=number_format($credited2, 0).' <span class="font-weight-light">'.$rowu->currencycode.'</span>'?>
                            </span> 
                          </div>

                          <div class="col-6 font-weight-normal">
                            TODAY'S DEBIT: <br>
                            <span class="lead font-weight-bold">
                              <?=number_format($debited2, 0).' <span class="font-weight-light">'.$rowu->currencycode.'</span>'?>
                            </span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>


              <div class="row mb-5">
                <div class="col-md-6 mb-5">
                  <h4>
                    Recent Transaction Activities 
                    <span class="float-right">
                      <a href="./transaction-logs" class="card-title title">All</a>
                    </span>
                  </h4>
                  <div class="card">
                    <div class="card-body p-0">
                     
                        <?php $j=1; $profits=0; $credit=0; $debit=0;
                            $sqlt=$cons->query("SELECT transactions.*, 
                              (SELECT fullname FROM users WHERE userid=transactions.userid LIMIT 1) AS sender, 
                              (SELECT biller_name FROM bills WHERE id=transactions.receiver_userid LIMIT 1) AS biller, 
                              (SELECT fullname FROM users WHERE userid=transactions.receiver_userid LIMIT 1) AS receiver, 
                              (SELECT phone FROM users WHERE userid=transactions.userid LIMIT 1) AS phone, 
                              (SELECT phone FROM users WHERE userid=transactions.receiver_userid LIMIT 1) AS phone2, 
                              (SELECT currency_code FROM currencies WHERE id=transactions.currency) AS curcode, 
                              (SELECT currency_symbol FROM currencies WHERE id=transactions.currency) AS cursymbol 
                              FROM transactions 
                              ORDER BY id DESC LIMIT 5
                            ");

                            while($rot=$sqlt->fetch_object()){
                              $receipt=false; $receipt2=false; $heading='';
                              ///////////TRANSFERS
                              if((int)$rot->transaction_type == 1 && (int)$rot->operation_type == 2){ ////DEBITS
                                $color="text-danger";
                                $sign='-';
                                $icon='bg-danger';
                                $sta='<span class="ion ion-arrow-swap text-lg"></span>';
                                $title='Transfer of funds';
                                $heading='FUND TRANSFER';
                                $receipt=true;
                              }
                              elseif((int)$rot->transaction_type == 1 && (int)$rot->operation_type == 1){ ////CREDIT
                                $color="text-success";
                                $sign='+';
                                $icon='bg-success';
                                $sta='<span class="ion ion-arrow-swap text-lg"></span>';
                                $title='Credit of funds';
                                $heading='FUND DEPOSIT';
                              }
                              //////////////////////DEPOSITS
                              elseif((int)$rot->transaction_type == 2 && (int)$rot->operation_type == 1){
                                $color="text-success";
                                $sign='+';
                                $icon='bg-success';
                                $sta='<span class="ion ion-arrow-graph-down-right text-lg"></span>';
                                $title='Deposit of funds';
                                $heading='FUND DEPOSIT';
                              }
                              elseif((int)$rot->transaction_type == 2 && (int)$rot->operation_type == 3){
                                $color="text-danger";
                                $sign='-';
                                $icon='bg-danger';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Deposit of funds';
                                $heading='FUND REQUEST';
                              }
                              ///////////////////FUND REQUESTS
                              elseif((int)$rot->transaction_type == 3 && (int)$rot->operation_type == 1){ /////APPROVAL
                                  $color="text-success";
                                  $sign='+';
                                  $icon='bg-success';
                                  $sta='<span class="ion ion-arrow-graph-up-left text-lg"></span>';
                                  $title='Deposit of funds from Request';
                                  $heading='REQUEST DEPOSIT';
                              }
                              elseif((int)$rot->transaction_type == 3 && (int)$rot->operation_type == 2){////////SENTS/REQUEST
                                $color="text-danger";
                                $sign='-';
                                $icon='bg-danger';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Request of funds';
                                $heading='FUND REQUEST';
                              }
                              elseif((int)$rot->transaction_type == 3 && (int)$rot->operation_type == 3){////////SENTS/REQUEST
                                $color="text-danger";
                                $sign='';
                                $icon='bg-danger';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Request of funds';
                                $heading='FUND REQUEST';
                              }
                              elseif((int)$rot->transaction_type == 4 && (int)$rot->operation_type == 2){////////SENTS/REQUEST
                                $color="text-danger";
                                $sign='-';
                                $icon='bg-danger';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Bill Payment';
                                $heading='BILL PAYMENT';
                                $receipt2=true;
                              }
                              elseif((int)$rot->transaction_type == 5 && (int)$rot->operation_type == 1){////////SENTS/REQUEST
                                $color="text-success";
                                $sign='+';
                                $icon='bg-success';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='International Transfer of funds';
                                $heading='INTERNATIONAL TRANSFER';
                              }
                              elseif((int)$rot->transaction_type == 5 && (int)$rot->operation_type == 2){////////SENTS/REQUEST
                                $color="text-danger";
                                $sign='-';
                                $icon='bg-danger';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='International Transfer of funds';
                                $heading='INTERNATIONAL TRANSFER';
                              }
                              elseif((int)$rot->transaction_type == 5 && (int)$rot->operation_type == 3){////////SENTS/REQUEST
                                $color="text-danger";
                                $sign='';
                                $icon='bg-danger';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='International Transfer of funds';
                                $heading='INTERNATIONAL TRANSFER';
                              }
                              elseif((int)$rot->transaction_type == 7 && (int)$rot->operation_type == 1){////////SENTS/MOBILE MONEY
                                $color="text-success";
                                $sign='+';
                                $icon='bg-success';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Mobile Transfer of funds';
                                $heading='MOBILE PAYMENT';
                              }
                              elseif((int)$rot->transaction_type == 7 && (int)$rot->operation_type == 2){////////SENTS/REQUEST
                                $color="text-danger";
                                $sign='-';
                                $icon='bg-danger';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Mobile Transfer of funds';
                                $heading='MOBILE PAYMENT';
                              }
                              elseif((int)$rot->transaction_type == 7 && (int)$rot->operation_type == 3){////////SENTS/REQUEST
                                $color="text-danger";
                                $sign='';
                                $icon='bg-danger';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Mobile Transfer of funds';
                                $heading='MOBILE PAYMENT';
                              }
                              elseif((int)$rot->transaction_type == 8 && (int)$rot->operation_type == 1){////////SENTS/MOBILE MONEY
                                $color="text-success";
                                $sign='+';
                                $icon='bg-success';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Qrcode Credit of funds';
                                $heading='QRCODE PAYMENT';
                              }
                              elseif((int)$rot->transaction_type == 8 && (int)$rot->operation_type == 2){////////SENTS/REQUEST
                                $color="text-danger";
                                $sign='-';
                                $icon='bg-danger';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Qrcode Transfer of funds';
                                $heading='QRCODE TRANSFER';
                              }
                              elseif((int)$rot->transaction_type == 8 && (int)$rot->operation_type == 3){////////SENTS/REQUEST
                                $color="text-danger";
                                $sign='';
                                $icon='bg-danger';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Qrcode Declined of funds';
                                $heading='QRCODE PAYMENT';
                              }
                              elseif((int)$rot->transaction_type == 9 && (int)$rot->operation_type == 1){////////SENTS/MOBILE MONEY
                                $color="text-success";
                                $sign='+';
                                $icon='bg-success';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Money Exchange Credit';
                                $heading='MONEY EXCHANGE';
                              }
                              elseif((int)$rot->transaction_type == 9 && (int)$rot->operation_type == 2){////////SENTS/REQUEST
                                $color="text-danger";
                                $sign='-';
                                $icon='bg-danger';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Money Exchange Debit';
                                $heading='MONEY EXCHANGE';
                              }
                              elseif((int)$rot->transaction_type == 9 && (int)$rot->operation_type == 3){////////SENTS/REQUEST
                                $color="text-danger";
                                $sign='';
                                $icon='bg-danger';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Money Exchange Declined';
                                $heading='MONEY EXCHANGE';
                              }
                              elseif((int)$rot->transaction_type == 10 && (int)$rot->operation_type == 1){////////SENTS/MOBILE MONEY
                                $color="text-success";
                                $sign='+';
                                $icon='bg-success';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Gift Card Credit (Created)';
                                $heading='GIFT CARD REDEEM';
                              }
                              elseif((int)$rot->transaction_type == 10 && (int)$rot->operation_type == 2){////////SENTS/REQUEST
                                $color="text-danger";
                                $sign='-';
                                $icon='bg-danger';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Gift Card Redeemed (Debit)';
                                $heading='GIFT CARD REDEEM';
                              }
                              elseif((int)$rot->transaction_type == 10 && (int)$rot->operation_type == 3){////////SENTS/REQUEST
                                $color="text-danger";
                                $sign='';
                                $icon='bg-danger';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Gift Card Declined';
                                $heading='GIFT CARD REDEEM';
                              }
                              elseif((int)$rot->transaction_type == 11 && (int)$rot->operation_type == 1){////////SENTS/MOBILE MONEY
                                $color="text-success";
                                $sign='+';
                                $icon='bg-success';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Loan has been Approved';
                                $heading='LOAN APPROVAL';
                              }
                              elseif((int)$rot->transaction_type == 11 && (int)$rot->operation_type == 2){////////SENTS/REQUEST
                                $color="text-danger";
                                $sign='-';
                                $icon='bg-danger';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Loan Deduction';
                                $heading='LOAN DEBITED';
                              }
                              elseif((int)$rot->transaction_type == 11 && (int)$rot->operation_type == 3){////////SENTS/REQUEST
                                $color="text-danger";
                                $sign='';
                                $icon='bg-danger';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Loan Declined';
                                $heading='LOAN REJECTED';
                              }
                              elseif((int)$rot->transaction_type == 12 && (int)$rot->operation_type == 1){////////SENTS/MOBILE MONEY
                                $color="text-success";
                                $sign='+';
                                $icon='bg-success';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Deposit';
                                $heading='CRYPTO DEPOSIT';
                              }
                              elseif((int)$rot->transaction_type == 12 && (int)$rot->operation_type == 2){////////SENTS/REQUEST
                                $color="text-danger";
                                $sign='-';
                                $icon='bg-danger';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Transfer';
                                $heading='CRYPTO TRANSFER';
                              }
                              else{
                                  $color="text-secondary";
                                  $sign='';
                                  $icon='bg-secondary';
                                  $sta='<span class="ion ion-contrast text-lg"></span>';
                                  $title='Other Transactions';
                                  $heading='';
                                  //$debit += 0;
                              }

                              $type="";
                              if((int)$rot->operation_type == 1){
                                $type="Credit";
                              }
                              elseif((int)$rot->operation_type == 2){
                                $type="Debit";
                              }
                              elseif((int)$rot->operation_type == 3){
                                $type="Decline";
                              }

                              if((int)$rot->status == 1){
                                $status='Completed';
                                $color1="text-success";
                              }
                              elseif((int)$rot->status == 2){
                                $status='Declined';
                                $color1="text-danger";
                              }
                              elseif((int)$rot->status == 3){
                                $status='Hold';
                                $color1="text-danger";
                              }
                              else{
                                $color="text-dark";
                                $color1="text-primary";
                                $status='Pending';
                              }
                            ?>

                            <div class="card-body border-bottom">
                              <div class="row justify-content-between align-items-center activities">
                                <div class="col-6">
                                  <span class="d-block lead text-dark desc-heading" style="letter-spacing: -1.1px; font-weight: 500; font-family: sans-serif; color: #2e182c !important;"><?=$rot->refno?></span>
                                  <span class="d-block text-muted"><?=date('d M Y h:i a', strtotime($rot->created_at))?></span>
                                  <span class="d-block lead text-primary">
                                    <?=$heading?>
                                  </span>
                                  <span class="d-block text-muted text-uppercase text-sm">
                                    <?=(!$receipt && !$receipt2?sentence($rot->sender):($receipt2?sentence($rot->biller):''))?>
                                  </span>
                                </div>

                                <div class="col-4 text-right">
                                  <span class="d-block text-secondary">Amount</span>
                                  <span class="d-block lead desc-heading <?=$color?>" style="letter-spacing: -1.1px; font-weight: 500;"><?=$sign.' '.number_format($rot->amount,2).' '.$rot->curcode?></span>
                                  <span class="d-block <?=$color1?>"><?=$status?></span>
                                </div>

                                <div class="col-2 text-right">
                                  <span class="d-block lead text-secondary" style="letter-spacing: -1.1px; font-weight: 500;"><?=$type?></span>
                                  <span class="d-block <?=$color?>">
                                    <?php if($receipt){?>
                                      <span class="btn btn-outline-success btn-sm pt-0 pb-0" style="cursor: pointer;" onclick="javascript: window.open('./print-receipt.php?trx=<?=md5($rot->id)?>&token=<?=md5($rowu->id)?>', 'Transfer Receipt', 'width=500;height=500;screenY=100;screenX=50;resizable=no;menubar=no');">Receipt</span>
                                    <?php }elseif($receipt2){?>
                                      <span class="btn btn-outline-success btn-sm pt-0 pb-0" style="cursor: pointer;" onclick="javascript: window.open('./print-billpayment.php?trx=<?=md5($rot->id)?>&token=<?=md5($rowu->id)?>', 'Bill Payment Receipt', 'width=500;height=500;screenY=100;screenX=50;resizable=no;menubar=no');">Receipt</span>
                                    <?php }?>
                                  </span>
                                </div>
                              </div>
                            </div>
                            <?php 
                              $j++; 
                            }


                            if($j==1){
                              ?>
                              <div class="card-body">
                                <div class="alert text-info text-center">
                                  <i class="fas fa-info-circle fa-3x"></i>
                                  <div class="d-block mt-2">
                                    NO RECENT TRANSACTION!
                                  </div>
                                </div>
                              </div>
                              <?php 
                            }
                          ?>
                    </div>
                  </div>
                </div>

                <div class="col-md-6 mb-5">
                  <h4>
                    Balance Flow 
                    <span class="float-right">
                      <a href="./transaction-logs" class="card-title title">This Year</a>
                    </span>
                  </h4>
                  <div class="card mb-4">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-12">
                          <p class="text-center">
                            <strong>Year: <?=date('Y')?></strong>
                          </p>

                          <div class="chart">
                            <!-- Sales Chart Canvas -->
                            <canvas id="areaChart" height="380" style="height: 240px;"></canvas>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="card-footer">
                      <div class="row">
                        <div class="col-sm-6 col-6">
                          <div class="description-block border-right">
                            <h5 class="description-header text-success">
                              <i class="fas fa-caret-down"></i> <?=number_format($totcredits,2).' '.$rowu->currencycode?>
                            </h5>
                            <span class="description-text text-secondary">TOTAL CREDITED</span>
                          </div>
                        </div>

                        <div class="col-sm-6 col-6">
                          <div class="description-block">
                            <h5 class="description-header text-danger">
                              <i class="fas fa-caret-up"></i> <?=number_format($totdebits,2).' '.$rowu->currencycode?>
                            </h5>
                            <span class="description-text text-secondary">TOTAL DEBITS</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="card">
                    <div class="card-body p-0">
                      <!-- TradingView Widget BEGIN -->
                      <div class="tradingview-widget-container_1">
                        <div class="tradingview-widget-container__widget_1"></div>
                        
                        <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-forex-cross-rates.js" async>
                        {
                        "width": "100%",
                        "height": 150,
                        "currencies": [
                          "USD",
                          "EUR"
                        ],
                        "isTransparent": true,
                        "colorTheme": "light",
                        "locale": "en"
                      }
                        </script>
                      </div>
                      <div class="tradingview-widget-copyright"><span>Live Rates</span> by <a href="https://www.tradingview.com/markets/currencies/" rel="noopener" target="_blank" class="blue-text">TradingView</a></div>
                      <!-- TradingView Widget END -->
                    </div>
                  </div>
                </div>

                <div class="col-12">
                  <div class="card">
                    <div class="card-body p-md-5">
                      <div class="row justify-content-between align-items-center">
                        <div class="col-4 col-md-2 mb-3">
                          <img src="../assets/img/support/support-3.png" style="height: 80px;">
                        </div>
                        <div class="col-8 col-md-8 mb-3">
                          <h4 class="lead font-weight-bold text-secondary">We're here to help you!</h4>
                          <span class="text-secondary">
                            Ask a question or file a support ticket, manage request, report an issues. Our team support will get back to you by email.
                          </span>
                        </div>
                        <div class="col-md-2 text-right">
                          <button type="button" class="btn btn-outline-primary btn-lg w-100" onclick="javascript: window.location.href='./mailbox';">
                            Get Support Now
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>


              </div>
            </section>
        <?php 
        }
        ?>
      </div>
    </div>
  <?php }else{
    include_once($req.'.php');
  }?>

  <footer class="main-footer mt-5">
    <strong><?=$sitetitle?> Copyright &copy; 2021-<?=date('Y')?> </strong>
    All rights reserved.
    <div class="float-right d-flex flex-row d-sm-inline-block">
      <div id="google_translate_element"></div>
    </div>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark"></aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->


  <div class="modal fade" id="modal-creditcard3" data-backdrop="static" data-keyboard="true" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h6 class="modal-title">VIRTUAL CARD</h6>
          <button type="button" class="close btnCloseModal-card" id="btnCloseModal2" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body pb-4" id="vcbody">

        </div>

        <div class="modal-footer justify-content-center btn-group">
          <button type="button" class="btn btn-primary btn-lg rounded-0 d-none" id="btnApprove"><i class="fas fa-check"></i> APPROVE</button>
          <button type="button" class="btn btn-danger btn-lg rounded-0 d-none" id="btnReject"><i class="fas fa-ban"></i> REJECT</button>
          <button type="button" class="btn btn-default btn-lg rounded-0 btnCloseModal-card" id="btnCloseModal">CLOSE</button>
        </div>
      </div>
    </div>
  </div>



    <div class="modal fade" id="modal-block-card">
      <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
              <h4 class="modal-title">CONFIRM</h4>
              <button type="button" class="close btnCloseBlock" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="alert text-center text-lg" id="block-alert">
                
              </div>
            </div>
            <div class="modal-footer justify-content-center">
              <input type="hidden" name="ref-cid" id="ref-cid">
              <input type="hidden" name="ref-type" id="ref-type">
              <button type="button" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnBlockCard" id="btnBlockCard">YES</button>
              <button type="button" class="btn btn-default rounded-0 pl-5 pr-5 btnCloseBlock" id="btnCloseBlock">NO</button>
            </div>

        </div>
      </div>
    </div>



    <div class="modal fade" id="modal-remove-card">
      <div class="modal-dialog">
        <div class="modal-content">
          <form method="post" action="./virtual-cards">
            <div class="modal-header">
              <h4 class="modal-title">DELETE</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="alert text-center text-lg">
                ARE YOU SURE YOU WANT TO REMOVE VIRTUAL CARD?
              </div>
            </div>
            <div class="modal-footer justify-content-center">
              <input type="hidden" name="ref2" id="ref2">
              <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemove">YES</button>
              <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal">NO</button>
            </div>
          </form>
        </div>
      </div>
    </div>


    <div class="modal fade" id="modal-remove-transaction" data-backdrop="static" data-keyboard="true" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <form method="post" action="./mgt-transactions">
            <div class="modal-header">
              <h4 class="modal-title">DELETE</h4>
              <button type="button" class="close" onclick="javascript: document.getElementById('transref2').val('');" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="alert text-center text-lg">
                ARE YOU SURE YOU WANT TO REMOVE TRANSACTION(S)?
              </div>
            </div>
            <div class="modal-footer justify-content-center">
              <input type="hidden" name="transref2" id="transref2">
              <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemoveTransaction">YES</button>
              <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" onclick="javascript: document.getElementById('transref2').val('');" data-dismiss="modal">NO</button>
            </div>
          </form>
        </div>
      </div>
    </div>

<!-- Select2 -->
<script src="../assets/js/select2.full.min.js"></script>
<!-- ChartJS -->
<script src="../assets/js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="../assets/js/sparkline.js"></script>
<!-- daterangepicker -->
<script src="../assets/js/moment.min.js"></script>
<script src="../assets/js/jquery.inputmask.min.js"></script>
<script src="../assets/js/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="../assets/js/tempusdominus-bootstrap-4.min.js"></script>

<script src="../assets/js/jquery.dataTables.min.js"></script>
<script src="../assets/js/dataTables.bootstrap4.min.js"></script>
<script src="../assets/js/dataTables.responsive.min.js"></script>
<script src="../assets/js/responsive.bootstrap4.min.js"></script>
<script src="../assets/js/dataTables.buttons.min.js"></script>
<script src="../assets/js/buttons.bootstrap4.min.js"></script>

<script src="../assets/js/buttons.html5.min.js"></script>
<script src="../assets/js/buttons.print.min.js"></script>
<script src="../assets/js/buttons.colVis.min.js"></script>

<script src="../assets/js/jszip/jszip.min.js"></script>
<script src="../assets/js/pdfmake/pdfmake.min.js"></script>
<script src="../assets/js/pdfmake/vfs_fonts.js"></script>

<!-- Summernote -->
<script src="../assets/js/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="../assets/js/jquery.overlayScrollbars.min.js"></script>

<script src="../assets/js/bootstrap-iconpicker.bundle.min.js"></script>

<!-- AdminLTE App -->
<script src="../assets/js/adminlte.js"></script>
<!-- AdminLTE for demo purposes
<script src="dist/js/demo.js"></script> -->
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="../assets/int/js/intlTelInput.js"></script>

<script src="../assets/js/notification/snackbar/snackbar.min.js"></script>
<!-- END PAGE LEVEL PLUGINS -->


<!--  BEGIN CUSTOM SCRIPTS FILE  -->
<script src="../assets/css/components/notification/custom-snackbar.js"></script>
<!--  END CUSTOM SCRIPTS FILE  -->

<!-- BEGIN THEME GLOBAL STYLE -->
<script src="../assets/js/sweetalerts/sweetalert2.min.js"></script>
<script src="../assets/js/sweetalerts/custom-sweetalert.js"></script>
<!-- END THEME GLOBAL STYLE -->


<script type="text/javascript">
  "use strict";

  $('.textarea').summernote();

  $('.select2bs4').select2({
      theme: 'bootstrap4'
  });

  $('.iconPicker').iconpicker().on('change', function (e) {
      $(this).parent().siblings('.icon').val('<i class="'+ e.icon +'"></i>');
  });



  $('.btnCloseModal-card').click(function(){
    $('#vcbody').html('');
    $('#modal-creditcard3').modal('toggle');
  });

  $('.btnCloseBlock').click(function(){
    $('#ref-cid').val('');
    $('#block-alert').html('');
    $('#modal-block-card').modal('toggle');
  });


    $('#trans_date').daterangepicker({
      singleDatePicker: true, 
      showDropdowns: true, 
      timePicker: true,
      locale: {
          format: 'YYYY-MM-DD HH:mm:ss'
      }
    }); 

    $('#btn-trans_date').on('click', function(){
      $('#trans_date').click();
    });

  $('#btnApprove').click(function(){
    var cid=$('#cardid').val();

    $.ajax({
      url: 'process-card.php',
      type: 'POST',
      dataType: 'json',
      data: {'cid': cid, 'type': 'Approve'},
      success: function(res){
        $('#vcbody').html(res.msg);

        if(res.success){
          document.getElementById('btnApprove').classList.add('d-none');
          document.getElementById('btnReject').classList.add('d-none');
          document.getElementById('status' + cid).classList.remove('badge-danger');
          document.getElementById('status' + cid).classList.add('badge-success');
          document.getElementById('status' + cid).innerHTML='ACTIVE';
        }
      }
    });
  });




  $('#btnReject').click(function(){
    var cid=$('#cardid').val();

    $.ajax({
      url: 'process-card.php',
      type: 'POST',
      dataType: 'json',
      data: {'cid': cid, 'type': 'Reject'},
      success: function(res){
        $('#vcbody').html(res.msg);

        if(res.success){
          document.getElementById('btnApprove').classList.remove('d-none');
          document.getElementById('btnReject').classList.add('d-none');
          document.getElementById('status' + cid).classList.remove('badge-success');
          document.getElementById('status' + cid).classList.add('badge-danger');
          document.getElementById('status' + cid).innerHTML='REJECTED';
        }
      }
    });
  });


  $('#btnBlockCard').click(function(){
    var cid=$('#ref-cid').val();
    var ctype=$('#ref-type').val();

    $.ajax({
      url: 'process-card.php',
      type: 'POST',
      dataType: 'json',
      data: {'cid': cid, 'ref-type': ctype, 'type': 'Un-Block'},
      success: function(res){
        $('#block-alert').html(res.msg);

        if(res.success){
          document.getElementById('btnBlockCard' + cid).removeAttribute('title');

          if(ctype==='BLOCK'){
            document.getElementById('status' + cid).classList.remove('badge-success');
            document.getElementById('status' + cid).classList.add('badge-danger');
            document.getElementById('status' + cid).innerHTML='BLOCKED';
            document.getElementById('block-icon' + cid).classList.remove('fa-lock');
            document.getElementById('block-icon' + cid).classList.add('fa-lock-open');
            document.getElementById('btnBlockCard').classList.add('d-none');
            document.getElementById('btnBlockCard' + cid).setAttribute('title', 'UNBLOCK');
          }
          else{
            document.getElementById('status' + cid).classList.remove('badge-danger');
            document.getElementById('status' + cid).classList.add('badge-success');
            document.getElementById('status' + cid).innerHTML='ACTIVE';
            document.getElementById('block-icon' + cid).classList.remove('fa-lock-open');
            document.getElementById('block-icon' + cid).classList.add('fa-lock');
            document.getElementById('btnBlockCard').classList.add('d-none');
            document.getElementById('btnBlockCard' + cid).setAttribute('title', 'BLOCK');
          }
        }
      }
    });
  });



  $('#hide-show').change(function(){
    var status = 0;
    var user=$('#__token').val();

    if(this.checked){
      $('#lblhide-show').html('SHOW');
      $('.bal').addClass('d-none');
      $('.balx').removeClass('d-none');
      status=1;
    }
    else{
      $('#lblhide-show').html('HIDE');
      $('.balx').addClass('d-none');
      $('.bal').removeClass('d-none');
      status = 0;
    }

    $.ajax({
      url: 'hideshow-balance.php',
      type: 'POST',
      dataType: 'json',
      data: {'usernn': user, 'status': status},
      success: function(res){}
    });
  });


  /*function notify(status,message) {
      iziToast[status]({
          message: message,
          position: "topRight"
      });
  }*/

    $(".tabTable2").DataTable({
      "responsive": true, 
      "lengthChange": true,
      "bPaginate": true, 
      "autoWidth": true,
      "bInfo": true,
       "language": {
          "sSearchPlaceholder": "Search",
          "search": "",
          "infoEmpty": "No records to show"
       },
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#tabxTable_wrapper .col-md-6:eq(0)');



    $("#tabxTable").DataTable({
      "responsive": true, 
      "lengthChange": false,
      "bPaginate": false, 
      "autoWidth": false,
      "bInfo": false,
       "language": {
          "sSearchPlaceholder": "Search",
          "search": "",
          "infoEmpty": "No records to show"
       },
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#tabxTable_wrapper .col-md-6:eq(0)');



    ///////////////////////Table settings
    $('#tTable').dataTable( {
      "responsive": false, 
      "bPaginate": false,
      "bInfo": false,
      "autoWidth": true,
       "language": {
          "sSearchPlaceholder": "Search",
          "search": "",
          "infoEmpty": "No records to show"
       },
       "columnDefs": [{
        "orderable": false, "targets": 0
       }]
     } );


    ///////////////////////Table settings
    $('.tTable2').dataTable( {
      "responsive": false, 
      "bPaginate": true,
      "bInfo": true,
      "autoWidth": true,
       "language": {
          "sSearchPlaceholder": "Search",
          "search": "",
          "infoEmpty": "No records to show"
       },
       "columnDefs": [{
        "orderable": false, "targets": 0
       }]
     } );



  $('#btn-pdate').daterangepicker(
    {
      //singleDatePicker: true,
      showDropdowns: true,
      drops: 'auto',
      opens: 'right',
      minYear: 1940
    },
    function (start, end) {
      $('#pdate').val(start.format('YYYY/MM/DD') + ' - ' + end.format('YYYY/MM/DD'));
    }
  );

  $(' #pdate').click(function(){
    $('#btn-pdate').trigger('click');
  });

  $('#btn-dob').daterangepicker(
    {
      singleDatePicker: true,
      showDropdowns: true,
      drops: 'auto',
      opens: 'left',
      minYear: 1940
    },
    function (start, end) {
      $('#dob').val(start.format('YYYY-MM-DD'));
    }
  );

  $('.btnGetUser').click(function(){
    var htm=$(this).html();
    var ref=$(this).val();

    $.ajax({
      url: 'get-userform.php',
      type: 'POSt',
      dataType: 'html',
      data: 'ref=' + ref,
      beforeSend: function(){
        $('.btnGetUser' + ref).html('<i class="fa fa-spinner fa-spin"></i>').attr('disabled', true);
      },
      success: function(res){
        $('.btnGetUser' + ref).html(htm).attr('disabled', false);

        if($.trim(res) === 'No Record'){
          $('#btnUserUpdate').attr('disabled', true);
          $('#cbody').html('<div class="alert text-center"><i class="fa fa-info-triangle text-danger" style="font-size: 65px;"></i><p>NO RECORD WAS FOUND!</p></div>');
        }
        else{
          $('#btnUserUpdate').attr('disabled', false);
          $('#cbody').html(res);
        }

        $('#modal-add').modal('toggle');
      }
    });
  });


  
  $('#btnDarkLogo').click(function(){
    $('#dark-logo').trigger('click');
  });
  
  $('#btnLightLogo').click(function(){
    $('#light-logo').trigger('click');
  });
  
  $('#btnFaviconLogo').click(function(){
    $('#favicon-logo').trigger('click');
  });
  
  $('#imgIcon').click(function(){
    $('#glogo').trigger('click');
  });

  $('#glogo').change(function(){
    $('#logo-img').addClass('d-none');
    $('#logo').removeClass('d-none');
    var canvas = document.getElementById("logo");
    var ctx = canvas.getContext("2d");
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    if (this.files && this.files[0]) {
      var reader = new FileReader();
  
      reader.onload = function (e) {
        var img = new Image();
        img.src = e.target.result;
          img.onload = function() {
          ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
          };
      };
  
      reader.readAsDataURL(this.files[0]);
    }
  });



  $('#dark-logo').change(function(){
    $('#dark-logo-img').addClass('d-none');
    $('#dark-logo-canvas').removeClass('d-none');
    
    var canvas = document.getElementById("dark-logo-canvas");
    var ctx = canvas.getContext("2d");
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    if (this.files && this.files[0]) {
      var reader = new FileReader();
  
      reader.onload = function (e) {
        var img = new Image();
        img.src = e.target.result;
          img.onload = function() {
          ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
          };
      };
  
      reader.readAsDataURL(this.files[0]);
    }
  });


  $('#light-logo').change(function(){
    $('#light-logo-img').addClass('d-none');
    $('#light-logo-canvas').removeClass('d-none');
    
    var canvas = document.getElementById("light-logo-canvas");
    var ctx = canvas.getContext("2d");
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    if (this.files && this.files[0]) {
      var reader = new FileReader();
  
      reader.onload = function (e) {
        var img = new Image();
        img.src = e.target.result;
          img.onload = function() {
          ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
          };
      };
  
      reader.readAsDataURL(this.files[0]);
    }
  });

  $('#favicon-logo').change(function(){
    $('#favicon-logo-img').addClass('d-none');
    $('#favicon-logo-canvas').removeClass('d-none');
    
    var canvas = document.getElementById("favicon-logo-canvas");
    var ctx = canvas.getContext("2d");
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    if (this.files && this.files[0]) {
      var reader = new FileReader();
  
      reader.onload = function (e) {
        var img = new Image();
        img.src = e.target.result;
          img.onload = function() {
          ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
          };
      };
  
      reader.readAsDataURL(this.files[0]);
    }
  });


  $('.btnModule').click(function(){
    var id = $(this).val();
    var status = 0;

    if(this.checked){
      status = 1;
    }
    else{
      status = 0;
    }

    $.ajax({
      url: 'update-module-settings.php',
      type: 'POST',
      dataType: 'json',
      data: {'id': id, 'status': status},
      success: function(res){ 
        if(res.success){
          notify(res.status, res.msg);
        }
        else{
          notify('error', res.error);
        }
      }
    });
  });


  $('#btnAboutImg').click(function(){
    $('#about-bg').trigger('click');
  });
  
  $('#about-bg').change(function(){
    $('#about-img').addClass('d-none');
    $('#about-canvas').removeClass('d-none');
    
    var canvas = document.getElementById("about-canvas");
    var ctx = canvas.getContext("2d");
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    if (this.files && this.files[0]) {
      var reader = new FileReader();
  
      reader.onload = function (e) {
        var img = new Image();
        img.src = e.target.result;
          img.onload = function() {
          ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
          };
      };
  
      reader.readAsDataURL(this.files[0]);
    }
  });
</script>

<script type="text/javascript">
  var input = document.querySelector("#txtphone");
  var zip = document.querySelector("#txtzip");
  var countryData = window.intlTelInputGlobals.getCountryData();
  var errorMsg = document.querySelector("#error-msg"), validMsg = document.querySelector("#valid-msg");
  // here, the index maps to the error code returned from getValidationError - see readme
  var errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];

  var iti = window.intlTelInput(input, {
    // allowDropdown: false,
    // autoHideDialCode: false,
    // autoPlaceholder: "off",
    // dropdownContainer: document.body,
    // excludeCountries: ["us"],
    // formatOnDisplay: false,
     initialCountry: "auto",
     geoIpLookup: function(callback) {
       $.get("http://ipinfo.io", function() {}, "jsonp").always(function(resp) {
         var countryCode = (resp && resp.country) ? resp.country : "us";
         callback(countryCode);
       });
     },
     hiddenInput: "full_number",
    // localizedCountries: { 'de': 'Deutschland' },
     //nationalMode: false,
    // onlyCountries: ['us', 'gb', 'ch', 'ca', 'do'],
     placeholderNumberType: "MOBILE",
    // preferredCountries: ['cn', 'jp'],
     separateDialCode: true,
    utilsScript: "../assets/int/js/utils.js",
  });

  input.addEventListener('countrychange', function(e) {
    zip.value = iti.getSelectedCountryData().dialCode;
  });

  var reset = function() {
    input.classList.remove("is-invalid");
    errorMsg.innerHTML = "";
    errorMsg.classList.add("d-none");
    //validMsg.classList.add("d-none");
  };

  // on blur: validate
  input.addEventListener('blur', function() {
    reset();
    if (input.value.trim()) {
      if (iti.isValidNumber()) {
        //validMsg.classList.remove("d-none");
        input.classList.add("is-valid");
      } else {
        input.classList.add("is-invalid");
        var errorCode = iti.getValidationError();
        errorMsg.innerHTML = errorMap[errorCode];
        errorMsg.classList.remove("d-none");
      }
    }
  });

  input.addEventListener('keyup', reset);
  input.addEventListener('change', reset);

</script>



<script type="text/javascript">

    //--------------
    //- AREA CHART -
    //--------------

    // Get context with jQuery - using jQuery's .get() method.
    var areaChartCanvas = $('#areaChart').get(0).getContext('2d')

    var areaChartData = {
      labels  : <?=json_encode($label)?>, //['January', 'February', 'March', 'April', 'May', 'June', 'July'],
      datasets: [
        {
          label               : ['Credits', 'Debits'],
          backgroundColor     : ['rgba(6,141,8, 0.55)', 'rgba(210, 14, 22, 0.55)'],
          data                : <?=json_encode($income)?> //[28, 48, 40, 19, 86, 27, 90]
        },
      ]
    }

    var areaChartOptions = {
      maintainAspectRatio : false,
      responsive : true,
      legend: {
        display: true
      }
    }

    // This will get the first returned node in the jQuery collection.
    new Chart(areaChartCanvas, {
      type: 'pie',
      data: areaChartData,
      options: areaChartOptions
    })


</script>




    <script type="text/javascript">
          function googleTranslateElementInit() {
            new google.translate.TranslateElement({pageLanguage: 'en', layout: google.translate.TranslateElement.InlineLayout.SIMPLE}, 'google_translate_element');
          }
      </script>

      <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
      
<script>
      function googleTranslateElementInit() {
       new google.translate.TranslateElement(
                  {pageLanguage: 'en'},
                  'google_translate_element'
              );
          /*
          To remove the "powered by google",
          uncomment one of the following code blocks.
          NB: This breaks Google's Attribution Requirements:
          https://developers.google.com/translate/v2/attribution#attribution-and-logos
      */

      // Native (but only works in browsers that support query selector)
      if(typeof(document.querySelector) == 'function') {
          document.querySelector('.goog-logo-link').setAttribute('style', 'display: none');
          document.querySelector('.goog-te-gadget').setAttribute('style', 'font-size: 0');
      }

      // If you have jQuery - works cross-browser - uncomment this
      jQuery('.goog-logo-link').css('display', 'none');
      jQuery('.goog-te-gadget').css('font-size', '0');
      }
</script>

</body>
</html>

<?php 
}
?>