<?php 
$res=array();
  if(isset($_POST['btnSendOtp']) && isset($_REQUEST['reset']) && isset($_REQUEST['__step1']) && $_REQUEST['__step1']=='1'){
    ////////////////SEND OTP CODE TO EMAIL ADDRESS 
    $otp = mt_rand(000000, 999999);
    $datetime=date('Y-m-d H:i:s');
    $expires=date('Y-m-d H:i:s', strtotime($datetime.' +10mins'));
    $trx=date('YdmiHs').'-'.$otp;
    $token=md5($otp);

    $sqe=$cons->query("SELECT userid FROM otp WHERE userid='$rowu->userid'");
    if($sqe->num_rows > 0){
      $sqo=$cons->query("UPDATE otp SET 
        refno='$trx', 
        otp='$otp', 
        created_at='$datetime', 
        expired_at='$expires', 
        token='$token' 
        WHERE userid='$rowu->userid'
      ");       
    }
    else{
      $sqo=$cons->query("INSERT INTO otp SET 
        userid='$rowu->userid', 
        refno='$trx', 
        otp='$otp', 
        created_at='$datetime', 
        expired_at='$expires', 
        token='$token'
      ");       
    }

    if(!$sqo){
      $_SESSION['alert']=' OTP Code could NOT be generated at this time! Try again later. <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
      $res['status']='error';
      $res['message']=upper('OTP Code could NOT be generated at this time!');

      $_SESSION['msg']=$res;
      ?>
      <form method="post" id="step3form">
        <input type="hidden" name="__step1" value="1">
      </form>
      <script>
        document.getElementById("step3form").submit();
      </script>
      <?php 
      die();
    }
    else{
      $_SESSION['alert1']=' OTP Code has been sent to your email inbox!';
      $res['status']='success';
      $res['message']=upper('OTP Code has been sent to your email inbox!');

      $_SESSION['msg']=$res;

      //////SEND OTP TO EMAIL
      $subject = "Password Reset OTP | ".$sitetitle;
      $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                  <head>
                      <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                      <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                  </head>

                  <body>
                  <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                  <strong><h2><u>Password Reset OTP</u></h2></strong><br />
                  <small style="font-size: 16px;">Hi '.abbr($rowu->fullname).', <br><br>We noticed that you are RESETTING your Password. Kindly find below your One-Time PIN (OTP) as generated to continue.<br><br><h5><strong></strong></h5> <br><i><b>This PIN is only valid for 10mins.</b></i><br><br>NOTE: Ignore this if you did NOT initiate this process.</small><br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';

        
        $message = '<strong><h2><u>Password Reset OTP</u></h2></strong><br />
                  <small style="font-size: 16px;">Hi '.abbr($rowu->fullname).', <br><br>We noticed that you are RESETTING your Password. Kindly find below your One-Time PIN (OTP) as generated to continue.<br><br><h5><strong></strong></h5> <br><i><b>This PIN is only valid for 10mins.</b></i><br><br>NOTE: Ignore this if you did NOT initiate this process.</small><br />Thank you for using <strong>'.$sitetitle.'</strong>';

        $sqa=$cons->query("INSERT INTO notifications SET 
          userid='$rowu->userid',
          subject='$subject',
          description='$message',
          note_type='4',
          created_at=NOW(), 
          status='0'
        ");


      if(!empty($rof->email) && !is_null($rowu->email)){
        if(sendMail($subject, $body, $rowu->email)){}
      }

      ?>
      <form method="post" id="step3form">
        <input type="hidden" name="__step1" value="1">
      </form>
      <script>
        document.getElementById("step3form").submit();
      </script>
      <?php 
      die();
    }
  }





  ///////////////CHECK PASSWORD
  if(isset($_POST['btnVerifyOtp']) && isset($_REQUEST['reset']) && isset($_REQUEST['__step1']) && $_REQUEST['__step1']=='1'){
    $otp=$_POST['otp'];

    $sqo=$cons->query("SELECT * FROM otp WHERE userid='$rowu->userid' AND otp='$otp'");
    $roo=$sqo->fetch_object();

    if($sqo->num_rows == 0){
      $_SESSION['alert']=' Incorrect OTP-Code! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
      $res['status']='error';
      $res['message']=upper('Incorrect OTP-Code!');

      $_SESSION['msg']=$res;
      ?>
      <form method="post" id="step3form">
        <input type="hidden" name="otp" value="<?=$otp?>">
        <input type="hidden" name="__step1" value="1">
      </form>
      <script>
        document.getElementById("step3form").submit();
      </script>
      <?php 
      die();
    }
    else{
      if($roo->expired_at < date('Y-m-d H:i:s')){
        $_SESSION['alert']=' OTP-Code has expired! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
        $res['status']='error';
        $res['message']=upper('OTP-Code has expired!');

        $_SESSION['msg']=$res;
        ?>
        <form method="post" id="step3form">
          <input type="hidden" name="otp" value="<?=$otp?>">
          <input type="hidden" name="__step1" value="1">
        </form>
        <script>
          document.getElementById("step3form").submit();
        </script>
        <?php 
        die();
      }
      else{
        ?>
        <form method="post" id="step3form">
          <input type="hidden" name="__step1" value="2">
        </form>
        <script>
          document.getElementById("step3form").submit();
        </script>
        <?php 
        die();
      }
    }
  }



  ///////////////CHECK PASSWORD
  if(isset($_POST['btnNewPassword']) && isset($_REQUEST['reset']) && isset($_REQUEST['__step1']) && $_REQUEST['__step1']=='2'){
    $npin=hash_hmac('sha256', $_POST['npin'], $salt);
    $cpin=hash_hmac('sha256', $_POST['cpin'], $salt);

    if($npin !== $cpin){
      $_SESSION['alert']=' Incorrect New Password! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
      $res['status']='error';
      $res['message']=upper('Incorrect New Password!');

      $_SESSION['msg']=$res;
      ?>
      <form method="post" id="step3form">
        <input type="hidden" name="cpin" value="<?=$_POST['npin']?>">
        <input type="hidden" name="npin" value="<?=$_POST['cpin']?>">
        <input type="hidden" name="__step1" value="2">
      </form>
      <script>
        document.getElementById("step3form").submit();
      </script>
      <?php 
      die();
    }
    else{
      $sqo=$cons->query("UPDATE users SET password='$npin' WHERE id='$rowu->id'");
      if(!$sqo){
        $_SESSION['alert']=' Failed to Reset Password! Try again later. <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
        $res['status']='error';
        $res['message']=upper('Failed to Reset Password!');

        $_SESSION['msg']=$res;
        ?>
        <form method="post" id="step3form">
          <input type="hidden" name="cpin" value="<?=$_POST['npin']?>">
          <input type="hidden" name="npin" value="<?=$_POST['cpin']?>">
          <input type="hidden" name="__step1" value="2">
        </form>
        <script>
          document.getElementById("step3form").submit();
        </script>
        <?php 
        die();
      }
      else{
        ///////////////////////////////UPDATE OTP VALIDITY
        $squx=$cons->query("UPDATE otp SET expired_at=NOW() WHERE userid='$rowu->userid'");

        /////INSERT INTO LOGS

        $browse=$browser['name'].' Version: '.$browser['version'];
        $os=upper($browser['platform'].' OS');

        $ip=$_SERVER['REMOTE_ADDR'];
        if(!empty($geoplugin)){
          $city=$geoplugin['geoplugin_city'];
          $country=$geoplugin['geoplugin_countryName'];
          $countrycode=$geoplugin['geoplugin_countryCode'];
          $lat=$geoplugin['geoplugin_latitude'];
          $long=$geoplugin['geoplugin_longitude'];
        }
        else{
          $city='';
          $country='';
          $countrycode='';
          $lat='';
          $long='';
        }


        $sqa=$cons->query("INSERT INTO users_logs SET 
          userid='$rowu->userid',
          user_ip='$ip',
          city='$city',
          country='$country',
          country_code='$countrycode',
          latitude='$lat',
          longitude='$long',
          browser_agent='$browse',
          os='$os',
          activity_description='RESET OF PASSOWRD',
          created_at=NOW()
        ");


        //////SEND OTP TO EMAIL
        $subject = "Password Reset Successful | ".$sitetitle;
        $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                    <head>
                        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                        <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                    </head>

                    <body>
                    <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                    <strong><h2><u>Password Changed</u></h2></strong><br />
                    <small style="font-size: 16px;">Hi '.abbr($rowu->fullname).', <br><br>Your Password has been RESET successfully. Find below your New Password.<br><br><h5><strong>Password: **********</strong></h5> <br><br></small><br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';



        
        $message = '<strong><h2><u>Password Changed</u></h2></strong><br />
                    <small style="font-size: 16px;">Hi '.abbr($rowu->fullname).', <br><br>Your Password has been RESET successfully. Find below your New Password.<br><br><h5><strong>Password: **********</strong></h5> <br><br></small><br />Thank you for using <strong>'.$sitetitle.'</strong>';
                  
        $sqa=$cons->query("INSERT INTO notifications SET 
          userid='$rowu->userid',
          subject='$subject',
          description='$message',
          note_type='4',
          created_at=NOW(), 
          status='0'
        ");


        if(!empty($rof->email) && !is_null($rowu->email)){
          if(sendMail($subject, $body, $rowu->email)){}
        }

        ////////////SEND SMS 

        /////////////////////
        ?>
        <script>
          window.location.href='./change-password?success';
        </script>
        <?php 
        die();
      }
    }
  }


  ///////////////CHECK PASSWORD
  if(isset($_POST['btnPassword']) && isset($_REQUEST['opass'])){
    $opass=hash_hmac('sha256', $_POST['opass'], $salt);
    $npass=hash_hmac('sha256', $_POST['npass'], $salt);
    $cpass=hash_hmac('sha256', $_POST['cpass'], $salt);

    if($npass !== $cpass){
      $_SESSION['alert']=' Incorrect Confirm Password! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
      $res['status']='error';
      $res['message']=upper('Incorrect Confirm Password!');

      $_SESSION['msg']=$res;
      ?>
      <form method="post" id="step3form">
        <input type="hidden" name="opass" value="<?=$_POST['opass']?>">
        <input type="hidden" name="npass" value="<?=$_POST['npass']?>">
        <input type="hidden" name="cpass" value="<?=$_POST['cpass']?>">
      </form>

      <script>
        document.getElementById("step3form").submit();
      </script>
      <?php 
      die();
    }
    else{
      $sqox=$cons->query("SELECT * FROM users WHERE id='$rowu->id' AND password='$opass'");
      if($sqox->num_rows == 0){
        $_SESSION['alert']=' Incorrect Old Password! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
        $res['status']='error';
        $res['message']=upper('Incorrect Old Password!');

        $_SESSION['msg']=$res;
        ?>
        <form method="post" id="step3form">
          <input type="hidden" name="opass" value="<?=$_POST['opass']?>">
          <input type="hidden" name="npass" value="<?=$_POST['npass']?>">
          <input type="hidden" name="cpass" value="<?=$_POST['cpass']?>">
        </form>

        <script>
          document.getElementById("step3form").submit();
        </script>
        <?php 
        die();
      }
      else{
        $sqo=$cons->query("UPDATE users SET password='$npass' WHERE id='$rowu->id'");
        if(!$sqo){
          $_SESSION['alert']=' Failed to Update Password! Try again later. <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
          $res['status']='error';
          $res['message']=upper('Failed to Update Password!');

          $_SESSION['msg']=$res;
          ?>
          <form method="post" id="step3form">
            <input type="hidden" name="opass" value="<?=$_POST['opass']?>">
            <input type="hidden" name="npass" value="<?=$_POST['npass']?>">
            <input type="hidden" name="cpass" value="<?=$_POST['cpass']?>">
          </form>
          <script>
            document.getElementById("step3form").submit();
          </script>
          <?php 
          die();
        }
        else{
          /////INSERT INTO LOGS

          $browse=$browser['name'].' Version: '.$browser['version'];
          $os=upper($browser['platform'].' OS');

          $ip=$_SERVER['REMOTE_ADDR'];
          if(!empty($geoplugin)){
            $city=$geoplugin['geoplugin_city'];
            $country=$geoplugin['geoplugin_countryName'];
            $countrycode=$geoplugin['geoplugin_countryCode'];
            $lat=$geoplugin['geoplugin_latitude'];
            $long=$geoplugin['geoplugin_longitude'];
          }
          else{
            $city='';
            $country='';
            $countrycode='';
            $lat='';
            $long='';
          }


          $sqa=$cons->query("INSERT INTO users_logs SET 
            userid='$rowu->userid',
            user_ip='$ip',
            city='$city',
            country='$country',
            country_code='$countrycode',
            latitude='$lat',
            longitude='$long',
            browser_agent='$browse',
            os='$os',
            activity_description='PASSOWRD UPDATED',
            created_at=NOW()
          ");


          //////SEND OTP TO EMAIL
          $subject = "Password Updated Successfully | ".$sitetitle;
          $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                      <head>
                          <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                          <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                          <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                      </head>

                      <body>
                      <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                      <strong><h2><u>Password Changed</u></h2></strong><br />
                      <small style="font-size: 16px;">Hi '.abbr($rowu->fullname).', <br><br>Your Password has been UPDATED successfully. Find below your New Password.<br><br><h5><strong>Password: **********</strong></h5> <br><br></small><br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';



          
          $message = '<strong><h2><u>Password Changed</u></h2></strong><br />
                      <small style="font-size: 16px;">Hi '.abbr($rowu->fullname).', <br><br>Your Password has been UPDATED successfully. Find below your New Password.<br><br><h5><strong>Password: **********</strong></h5> <br><br></small><br />Thank you for using <strong>'.$sitetitle.'</strong>';
                    
          $sqa=$cons->query("INSERT INTO notifications SET 
            userid='$rowu->userid',
            subject='$subject',
            description='$message',
            note_type='4',
            created_at=NOW(), 
            status='0'
          ");


          if(!empty($rof->email) && !is_null($rowu->email)){
            if(sendMail($subject, $body, $rowu->email)){}
          }

          ////////////SEND SMS 

          /////////////////////
          ?>
          <script>
            window.location.href='./change-password?success';
          </script>
          <?php 
          die();
        }
      }
    }
  }


  if(isset($_REQUEST['success'])){
      $table='<div class="text-center pb-3 pt-3 text-success h4">
                <i class="ion ion-ios-checkmark-outline text-success" style="font-size: 65px;"></i><br>
                PASSWORD RESET/CHANGED Successful!
              </div>
              <div class="text-secondary border-bottom pb-3">
                NOTE: We strongly advise that you do NOT disclose your PASSWORD to anyone otherwise, you stand the chance of risking your wallet and we shall NOT be held responsible. 
              </div>';
      ?>
        <div class="content-header">
          <div class="container-fluid">
            <div class="row mb-2">
              <div class="col-sm-6">
                <h1 class="m-0">PASSWORD RESET/CHANGED SUCCESSFULLY</h1>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item"><a href="./">Home</a></li>
                  <li class="breadcrumb-item active">PASSWORD RESET/CHANGED SUCCESSFULLY</li>
                </ol>
              </div>
            </div>
          </div>
        </div>

        <section class="content">
          <div class="container-fluid">

            <div class="row">
              <div class="col-md-12">
                <?php if(isset($_SESSION['alert'])){
                  echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
                  unset($_SESSION['alert']); 
                  unset($_SESSION['msg']); 
                }
                ?>

                <div class="card">
                  <div class="col-12 col-md-4 offset-md-4">
                    <div class="form-group">
                      <div class="row">
                        <div class="col-12 col-md-12">

                          <?=$table?>

                          <div class="row mt-3">
                            <div class="col-md-12 col-12 mb-3">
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
      <?php
  }
  else{
    ?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3 class="m-0">Change Password </h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Change Password</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Main content -->
      <section class="content">
        <div class="container-fluid">
          <?php if(!isset($_REQUEST['reset'])){?>
            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <!-- <div class="card-header">
                    <h3 class="card-title font-weight-bold"><i class="fa fa-lock nav-icon"></i> Change Password</h3>

                    <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                      </button>
                      <button type="button" class="btn btn-tool" data-card-widget="maximize" data-role="button">
                        <i class="fas fa-expand"></i>
                      </button>
                    </div>
                  </div> -->

                  <div class="card-body">
                    <div class="col-12 col-md-4 offset-md-4">
                      <div class="card-body">
                        <?php if(isset($_SESSION['alert'])){
                          echo '<div class="alert alert-danger">
                                  <button type="button" class="close" data-dismiss="alert"><i class="fas fa-times"></i></button>
                                  <div class="row">
                                    <div class="col-1 p-0 pr-2"><i class="ion ion-ios-information-outline text-lg"></i></div>
                                    <div class="col-10">'.upper($_SESSION['alert']).'</div>
                                  </div>
                                </div>';  
                          echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
                          unset($_SESSION['alert']); 
                          unset($_SESSION['msg']); 
                        }
                        ?>

                        <form method="post">
                          <div class="row">
                            <div class="form-group col-md-12">
                              <label class="lead font-weight-normal">Old Password</label>
                              <input type="password" name="opass" id="opass" class="form-control rounded-0 amt" value="<?=(isset($_POST['opass'])?$_POST['opass']:'')?>" placeholder="Old Password" required="required" minlength="4">
                            </div>

                            <div class="form-group col-md-12">
                              <label class="lead font-weight-normal">New Password</label>
                              <input type="password" name="npass" id="npass" class="form-control rounded-0 amt" value="<?=(isset($_POST['npass'])?$_POST['npass']:'')?>" placeholder="New Password" required="required" minlength="4">
                            </div>

                            <div class="form-group col-md-12">
                              <label class="lead font-weight-normal">Confirm New Password</label>
                              <input type="password" name="cpass" id="cpass" class="form-control rounded-0 amt" value="<?=(isset($_POST['cpass'])?$_POST['cpass']:'')?>" placeholder="Confirm New Password" required="required" minlength="4">
                            </div>

                            <div class="form-group col-12 mt-3 pt-3 border-top">
                              <button type="submit" class="btn btn-info d-block w-100 rounded-0 text-uppercase" name="btnPassword">
                                Change <i class="ion ion-lock-combination ml-4"></i>
                              </button>

                              <div class="mt-4 text-center">
                                <a href="./change-password?reset" class="nav-item text-lg">
                                  Reset/Forgotten Password
                                </a>
                              </div>
                            </div>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          <?php }else{?>
            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title font-weight-bold">Reset Password</h3>

                    <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                      </button>
                      <button type="button" class="btn btn-tool" data-card-widget="maximize" data-role="button">
                        <i class="fas fa-expand"></i>
                      </button>
                    </div>
                  </div>

                  <div class="card-body">
                    <div class="col-12 col-md-4 offset-md-4">
                      <div class="card-body">
                        <?php if(isset($_SESSION['alert'])){
                          echo '<div class="alert alert-danger">
                                  <button type="button" class="close" data-dismiss="alert"><i class="fas fa-times"></i></button>
                                  <div class="row">
                                    <div class="col-1 p-0 pr-2"><i class="ion ion-ios-information-outline text-lg"></i></div>
                                    <div class="col-10">'.upper($_SESSION['alert']).'</div>
                                  </div>
                                </div>';  
                          echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
                          unset($_SESSION['alert']); 
                          unset($_SESSION['msg']); 
                        }
                        ?>
                              <div class="bs-stepper p-0">
                                <div class="bs-stepper-header mt-4 mb-4" role="tablist">
                                  <div class="step <?=(!isset($_POST['__step1']) || (isset($_POST['__step1']) && $_POST['__step1'] === '1')?'active':'')?>" data-target="#pin-part">
                                    <button type="button" class="step-trigger pl-1 pt-0 pb-0 pr-1 bg-transparent" role="tab" aria-controls="pin-part" id="pin-part-trigger" <?=((isset($_POST['__step1']) && $_POST['__step1'] === '1')?'aria-selected="true"':'aria-selected="false" disabled="disabled"')?>>
                                      <span class="bs-stepper-circle">1</span>
                                      <span class="bs-stepper-label">OTP</span>
                                    </button>
                                  </div>
                                  <div class="line"></div>
                                  <div class="step <?=((isset($_POST['__step1']) && $_POST['__step1'] === '2')?'active':'')?>" data-target="#reset-part">
                                    <button type="button" class="step-trigger pl-1 pt-0 pb-0 pr-1 bg-transparent" role="tab" aria-controls="reset-part" id="reset-part-trigger" <?=((isset($_POST['__step1']) && $_POST['__step1'] === '2')?'aria-selected="true"':'aria-selected="false" disabled="disabled"')?>>
                                      <span class="bs-stepper-circle">2</span>
                                      <span class="bs-stepper-label">Reset Password</span>
                                    </button>
                                  </div>
                                </div>

                                <div class="bs-stepper-content p-0 mt-5">
                                  <div id="pin-part" class="content <?=(!isset($_POST['__step1']) || (isset($_POST['__step1']) && $_POST['__step1'] === '1')?'active':'')?>" role="tabpanel" aria-labelledby="pin-part-trigger">

                                    <?php if(isset($_SESSION['alert1'])){
                                      echo '<div class="alert alert-success">
                                              <button type="button" class="close" data-dismiss="alert"><i class="fas fa-times"></i></button>
                                              <div class="row">
                                                <div class="col-1 p-0 pr-2"><i class="ion ion-ios-checkmark-outline text-xl"></i></div>
                                                <div class="col-10">'.upper($_SESSION['alert1']).'</div>
                                              </div>
                                            </div>';  
                                      echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
                                      unset($_SESSION['alert1']); 
                                      unset($_SESSION['msg']); 
                                    }
                                    ?>

                                    <form method="post" id="step2form">
                                      <div class="row">
                                        <div class="form-group col-md-12">
                                          <label class="lead font-weight-normal w-100">Enter OTP Code <span class="float-right text-danger font-weight-normal"><?php if(isset($_SESSION['alert2'])){echo $_SESSION['alert2']; unset($_SESSION['alert2']);}?></span></label>
                                          <div class="input-group">
                                            <input type="password" name="otp" id="otp" class="form-control rounded-0 huge amt" placeholder="OTP Code" maxlength="8" required="required">
                                            <span class="input-group-append">
                                              <button type="submit" class="btn btn-info rounded-0" onclick="javascript: document.getElementById('step_11x').value='1'; document.getElementById('otp').removeAttribute('required');" name="btnSendOtp">
                                              Generate OTP 
                                            </button>
                                            </span>
                                          </div>
                                        </div>
                                      </div>
                                              
                                      <div class="mt-3 pt-3 text-right justify-content-center d-flex d-flex-column">
                                        <input type="hidden" name="__step1" id="step_11x" value="2">

                                        <button type="submit" class="btn btn-danger rounded-0 pl-4 pr-4 w-50" name="btnPrev" onclick="javascript: document.getElementById('step_11x').value='1'; document.getElementById('otp').removeAttribute('required');">Close</button>
                                        <button type="submit" class="btn btn-info rounded-0 pl-3 pr-3 w-50" name="btnVerifyOtp" onclick="javascript: document.getElementById('step_11x').value='2';"><span class="text-uppercase font-weight-normal">Verify OTP</span><i class="fas fa-chevron-right ml-3"></i></button>
                                      </div>
                                    </form>
                                  </div>


                                  <div id="reset-part" class="content <?=((isset($_POST['__step1']) && $_POST['__step1'] === '2')?'active':'')?>" role="tabpanel" aria-labelledby="reset-part-trigger">

                                    <form method="post">
                                      <div class="row">
                                        <div class="form-group col-md-12">
                                          <label>Enter New Password</label>
                                          <input type="password" name="npin" id="npin" class="form-control rounded-0 amt" value="<?=(isset($_POST['npin'])?$_POST['npin']:'')?>" placeholder="New Password" required="required" maxlength="32">
                                        </div>

                                        <div class="form-group col-md-12">
                                          <label>Confirm New Password</label>
                                          <input type="password" name="cpin" id="cpin" class="form-control rounded-0 amt" value="<?=(isset($_POST['cpin'])?$_POST['cpin']:'')?>" placeholder="Confirm New Password" required="required" maxlength="32">
                                        </div>

                                        <div class="form-group col-12 mt-3 pt-3 border-top">
                                          <input type="hidden" name="__step1" id="step_11" value="2">
                                          <button type="submit" class="btn btn-info d-block w-100 rounded-0" name="btnNewPassword">
                                            Submit <i class="ion ion-lock-combination ml-4"></i>
                                          </button>

                                          <div class="mt-4 text-center">
                                            <a href="./change-password" class="nav-item text-lg">
                                              Cancel
                                            </a>
                                          </div>
                                        </div>
                                      </div>
                                    </form>

                                  </div>
                                </div>
                              </div>

                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          <?php }?>
        </div>
      </section>

    <?php 
  }
?>

