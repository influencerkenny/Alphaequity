<?php 
  require_once('conf/config.inc.php');
  if(isset($_GET['trx'])){

  if(!isset($_SESSION['userid_id']) && !isset($_COOKIE['userid_id'])){ 
    header('Location: ../');
    exit(); 
  }
  
  $userid=$_SESSION['userid_id'];

  $sqlu=$cons->query("SELECT users.*, 
    (SELECT id FROM currencies WHERE currency_country=users.country) AS currency, 
    (SELECT rate FROM currencies WHERE currency_country=users.country) AS rate, 
    (SELECT country FROM countries WHERE id=users.country) AS county,  
    (SELECT state FROM states WHERE id=users.state) AS province,  
    (SELECT city FROM cities WHERE id=users.city) AS town  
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
  if((int)$rowu->status == 0){
    require_once ('complete-signup.php');
  }
  elseif(empty($rowu->passport) || is_null($rowu->passport)){
    require_once ('upload-signup-photo.php');
  }
  else{
      echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
      unset($_SESSION['msg']); 

      $ref=clean($_GET['trx']);

      $sqi=$cons->query("SELECT transactions.*, (SELECT currency_symbol FROM currencies WHERE id=transactions.currency LIMIT 1) AS cur, (SELECT currency_code FROM currencies WHERE id=transactions.currency LIMIT 1) AS ccode, (SELECT fullname FROM users WHERE userid=transactions.receiver_userid) AS beneficiary FROM transactions WHERE refno='$ref'");
      $roi=$sqi->fetch_object();
      if($sqi->num_rows > 0){
        $table='<div class="text-center border-bottom pb-3 pt-3 text-success h4">
                  <i class="ion ion-ios-checkmark-outline text-success" style="font-size: 65px;"></i><br>
                  Transfer Successful!
                </div>
                <div class="">
                  <div class="text-center h4 mb-3 font-weight-bold">'.$currency_symbol.number_format($roi->amount,2).'<br><div class="h6 text-center">Amount Sent</div></div>
                  <table class="table table-borderless table-sm text-sm w-100" style="font-size: 12px;">
                    <tr>
                      <td width="5%" nowrap="nowrap">
                        <strong>Sender</strong></td>
                      <td class="text-right">'.upper($rowu->fullname).'</td>
                    </tr>
                    <tr>
                      <td width="5%" nowrap="nowrap">
                        <strong>Recipient</strong></td>
                      <td class="text-right">'.(!empty($roi->beneficiary) && !is_null($roi->beneficiary)?upper($roi->beneficiary).' - ':'').$roi->receiver_userid.'</td>
                    </tr>
                    <tr>
                      <td width="5%" nowrap="nowrap">
                        <strong>Date/Time</strong></td>
                      <td class="text-right">'.date('d M Y, H:i G', strtotime($roi->created_at)).'</td>
                    </tr>
                    <tr>
                      <td width="5%" nowrap="nowrap">
                        <strong>Amount</strong></td>
                      <td class="text-right">'.number_format($roi->amount,2).' '.$roi->ccode.'</td>
                    </tr>
                    <tr>
                      <td width="5%" nowrap="nowrap">
                        <strong>Fee</strong></td>
                      <td class="text-right">'.number_format($roi->charges,2).' '.$roi->ccode.'</td>
                    </tr>
                    <tr class="bg-light">
                      <td width="5%" nowrap="nowrap">
                        <strong>Total Debit Amount</strong></td>
                      <td class="text-right font-weight-bold">'.number_format((float)$roi->amount + (float)$roi->charges,2).' '.$roi->ccode.'</td>
                    </tr>
                    <tr class="bg-light">
                      <td colspan="2">
                        <strong>Description</strong>
                        <div class="text-left font-weight-normal mt-2 pl-3">'.$roi->description.'</div>
                      </td>
                    </tr>
                  </table>
                  <hr />
                </div>';

                //<div class="text-center mt-3 text-sm"><i>NOTE: '.$roi->cur.number_format((float)$roi->amount + (float)$roi->charges,2).' was also debited from your account!</i></div>
      ?>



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
  <link rel="stylesheet" href="../assets/css/animate.css">
   <!-- DataTables -->
  <link rel="stylesheet" href="../assets/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="../assets/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="../assets/css/buttons.bootstrap4.min.css">
<!-- normalize CSS
    ============================================ -->
    <!-- <link rel="stylesheet" href="../assets/css/bootstrap-table.css">
    <link rel="stylesheet" href="../assets/css/bootstrap-editable.css">  --> 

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
  <link rel="stylesheet" type="text/css" href="../assets/css/iziToast.min.css">

  <!-- BS Stepper -->
  <link rel="stylesheet" href="../assets/css/bs-stepper.min.css">
  
  <!-- Daterange picker -->
  <link rel="stylesheet" href="../assets/css/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="../assets/js/summernote/summernote-bs4.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../assets/css/adminlte.min.css">
  <style type="text/css">
    .img-user{
       width: 140px !important; 
       height: 140px !important;
    }

    .h-40{
      height: 40px !important;
    }
  </style>


  <!-- jQuery -->
  <script src="../assets/js/jquery.min.js"></script>
  <!-- Bootstrap 4 -->
  <script src="../assets/js/bootstrap.bundle.min.js"></script>
</head>
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed text-sm">
                  <section class="content">
                    <div class="container-fluid">

                      <div class="row">
                        <div class="col-md-12">
                          <div class="card">
                            <div class="col-12 col-md-4 offset-md-4">
                              <div class="form-group">
                                <div class="row">
                                  <div class="col-12 col-md-12">

                                    <?=$table?>

                                    <div class="row mt-3">
                                      <div class="col-md-6 col-12 mb-3">
                                        <a href="./mobile-payment" class="btn btn-primary w-100 rounded-0">Share</a>
                                      </div>
                                      <div class="col-md-6 col-12 mb-3">
                                        <a href="./" class="btn btn-danger w-100 rounded-0">Close</a>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </section>
</body>
</html>
                <?php
                }
              }
