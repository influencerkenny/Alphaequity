<?php 
$res=array();
  if(isset($_POST['btnPIN'])){
    $opin=md5($_POST['opin']);
    $npin=md5($_POST['npin']);
    $cpin=md5($_POST['cpin']);

    $opin1=$_POST['opin'];
    $npin2=$_POST['npin'];
    $cpin3=$_POST['cpin'];


    /////////AMOUNT TO BALNCE
    if($npin !== $cpin){
      $_SESSION['alert']=' PIN does not match! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
      $res['status']='error';
      $res['message']='PIN DOES NOT MATCH!';

      $_SESSION['msg']=$res;
      ?>
      <form method="post" id="step3form">
        <input type="hidden" name="opin" value="<?=$opin1?>">
        <input type="hidden" name="npin" value="<?=$npin2?>">
        <input type="hidden" name="cpin" value="<?=$cpin3?>">
      </form>
      <?php
      die('<script>javascript: document.getElementById("step3form").submit();</script>');
    }
    else{
      $sqk=$cons->query("SELECT * FROM users WHERE id='$rowu->id' AND transfer_pin='$opin'");
      if(!$sqk){
        $_SESSION['alert']=' Transfer PIN could NOT be process at this time! Try again later. <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
        $res['status']='error';
        $res['message']=upper('Transfer PIN could NOT be process at this time! Try again later.');

        $_SESSION['msg']=$res;
        ?>
        <form method="post" id="step3form">
          <input type="hidden" name="opin" value="<?=$opin1?>">
          <input type="hidden" name="npin" value="<?=$npin2?>">
          <input type="hidden" name="cpin" value="<?=$cpin3?>">
        </form>
        <?php
        die('<script>javascript: document.getElementById("step3form").submit();</script>');
      }
      else{
        if($sqk->num_rows == 0){
          $_SESSION['alert']=' Old Transfer PIN does NOT match! Try again later. <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
          $res['status']='error';
          $res['message']=upper('Old Transfer PIN does NOT match!'.$rowu->id);

          $_SESSION['msg']=$res;
          ?>
          <form method="post" id="step3form">
            <input type="hidden" name="opin" value="<?=$opin1?>">
            <input type="hidden" name="npin" value="<?=$npin2?>">
            <input type="hidden" name="cpin" value="<?=$cpin3?>">
          </form>
          <?php
          die('<script>javascript: document.getElementById("step3form").submit();</script>');
        }
        else{
          $sqw=$cons->query("UPDATE users SET transfer_pin='$cpin' WHERE id='$rowu->id'");
          if(!$sqw){
            $_SESSION['alert']=' Old Transfer PIN could NOT be update at this time! Try again later. <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
            $res['status']='error';
            $res['message']=upper('Old Transfer PIN could NOT be update at this time!');

            $_SESSION['msg']=$res;
            ?>
            <form method="post" id="step3form">
              <input type="hidden" name="opin" value="<?=$opin1?>">
              <input type="hidden" name="npin" value="<?=$npin2?>">
              <input type="hidden" name="cpin" value="<?=$cpin3?>">
            </form>
            <?php
            die('<script>javascript: document.getElementById("step3form").submit();</script>');
          }
          else{
            ///////////////////USER LOGS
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
              activity_description='CHANGE OF TRANSFER PIN',
              created_at=NOW()
            ");

            $subject = 'Transfer PIN Changed';
            $detail = 'Hi '.explode(' ', sentence($rowu->fullname))[1].', 
                      <p>
                        Your Transfer PIN has been RESET successfully. We sytongly advise you NOT to disclose your PIN to anyone.
                      </p>
                      <p>
                        NOTE: If you did NOT perform this action, we strongly advised that you reachout to our customercare at '.$sitemail.' immediately.
                      </p>
                      Thank you for using '.$sitetitle.'!';

            $sqa=$cons->query("INSERT INTO notifications SET 
              userid='$rowu->userid',
              subject='$subject',
              description='$detail',
              note_type='4',
              created_at=NOW(), 
              status='0'
            ");



            //////SEND EMAIL/SMS ALERT//////////////////////////////////////////////
            if((int)$email_note == 1){
              ////////////send email to reciever
                
              $subject = "Transfer PIN | ".$sitetitle;
              $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                          <head>
                              <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                              <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                              <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                          </head>

                          <body>
                          <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                          <strong><h2><u>Transfer PIN</u></h2></strong><br />
                          <small style="font-size: 16px;">Hi '.abbr($rowu->fullname).', <br><br>Your Transfer PIN has been RESET successfully. We sytongly advise you NOT to disclose your PIN to anyone. </small><br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';


              if(!empty($rowu->email) && !is_null($rowu->email)){
                if(sendMail($subject, $body, $rowu->email)){}
              }
            }

                //////////////END OF EMAIL NOTIFICATION/////////////////////////////





            //////////SMS NOTIFICATION HERE//////////////////////////////////////
            if((int)$sms_note == 1){


            }
            //////////////////////////////////////////////////////////////////////

            die('<script>window.location.href="./transfer-pin?success";</script>');

          }
        }
      }
    }
  }

  ///////////////CHECK PASSWORD
  if(isset($_POST['btnPassConfirm']) && isset($_REQUEST['reset']) && isset($_REQUEST['__step1']) && $_REQUEST['__step1']=='2'){
    $cpass=hash_hmac('sha256', $_POST['cpass'], $salt);
    $pass=$_POST['cpass'];

    if($rowu->password !== $cpass){
      $_SESSION['alert']=' Incorrect Password! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
      $res['status']='error';
      $res['message']=upper('Incorrect Password!');

      $_SESSION['msg']=$res;
      ?>
      <form method="post" id="step3form">
        <input type="hidden" name="cpass" value="<?=$pass?>">
        <input type="hidden" name="__step1" value="1">
      </form>
      <script>
        document.getElementById("step3form").submit();
      </script>
      <?php 
      die();
    }
    else{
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
        $_SESSION['alert']=' OTP could NOT be generated at this time! Try again later. <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
        $res['status']='error';
        $res['message']=upper('OTP could NOT be generated at this time!');

        $_SESSION['msg']=$res;
        ?>
        <form method="post" id="step3form">
          <input type="hidden" name="cpass" value="<?=$pass?>">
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
        $subject = "Transfer PIN Reset OTP | ".$sitetitle;
        $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                    <head>
                        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                        <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                    </head>

                    <body>
                    <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                    <strong><h2><u>Transfer PIN Reset OTP</u></h2></strong><br />
                    <small style="font-size: 16px;">Hi '.abbr($rowu->fullname).', <br><br>We noticed that you are RESETTING your Transfer PIN. Kindly find below One-Time PIN (OTP) as generated to continue.<br><br><h5><strong></strong></h5> <br><i><b>This PIN is only valid for 10mins.</b></i><br><br>NOTE: Ignore this if you did NOT initiate this process.</small><br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';


        if(!empty($rof->email) && !is_null($rowu->email)){
          if(sendMail($subject, $body, $rowu->email)){}
        }

        ?>
        <form method="post" id="step3form">
          <input type="hidden" name="cpass" value="<?=$pass?>">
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



  if(isset($_POST['btnResendOtp']) && isset($_REQUEST['reset']) && isset($_REQUEST['__step1']) && $_REQUEST['__step1']=='2'){
    $cpass=md5($_POST['cpass']);
    $pass=$_POST['cpass'];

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
        <input type="hidden" name="cpass" value="<?=$pass?>">
        <input type="hidden" name="__step1" value="2">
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
      $subject = "Transfer PIN Reset OTP | ".$sitetitle;
      $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                  <head>
                      <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                      <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                  </head>

                  <body>
                  <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                  <strong><h2><u>Credit Alert</u></h2></strong><br />
                  <small style="font-size: 16px;">Hi '.abbr($rowu->fullname).', <br><br>We noticed that you are RESETTING your Transfer PIN. Kindly find below One-Time PIN (OTP) as generated to continue.<br><br><h5><strong></strong></h5> <br><i><b>This PIN is only valid for 10mins.</b></i><br><br>NOTE: Ignore this if you did NOT initiate this process.</small><br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';


      if(!empty($rof->email) && !is_null($rowu->email)){
        if(sendMail($subject, $body, $rowu->email)){}
      }

      ?>
      <form method="post" id="step3form">
        <input type="hidden" name="cpass" value="<?=$pass?>">
        <input type="hidden" name="__step1" value="2">
      </form>
      <script>
        document.getElementById("step3form").submit();
      </script>
      <?php 
      die();
    }
  }




  ///////////////CHECK PASSWORD
  if(isset($_POST['btnVerifyOtp']) && isset($_REQUEST['reset']) && isset($_REQUEST['__step1']) && $_REQUEST['__step1']=='3'){
    $cpass=md5($_POST['cpass']);
    $pass=$_POST['cpass'];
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
        <input type="hidden" name="cpass" value="<?=$cpass?>">
        <input type="hidden" name="otp" value="<?=$otp?>">
        <input type="hidden" name="__step1" value="2">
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
          <input type="hidden" name="cpass" value="<?=$cpass?>">
          <input type="hidden" name="otp" value="<?=$otp?>">
          <input type="hidden" name="__step1" value="2">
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
          <input type="hidden" name="cpass" value="<?=$cpass?>">
          <input type="hidden" name="__step1" value="3">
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
  if(isset($_POST['btnNewPIN']) && isset($_REQUEST['reset']) && isset($_REQUEST['__step1']) && $_REQUEST['__step1']=='4'){
    $npin=$_POST['npin'];
    $cpin=$_POST['cpin'];
    $cpass=$_POST['cpass'];

    if($npin !== $cpin){
      $_SESSION['alert']=' Incorrect New PIN! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
      $res['status']='error';
      $res['message']=upper('Incorrect New PIN!');

      $_SESSION['msg']=$res;
      ?>
      <form method="post" id="step3form">
        <input type="hidden" name="cpin" value="<?=$cpin?>">
        <input type="hidden" name="npin" value="<?=$npin?>">
        <input type="hidden" name="cpass" value="<?=$cpass?>">
        <input type="hidden" name="__step1" value="3">
      </form>
      <script>
        document.getElementById("step3form").submit();
      </script>
      <?php 
      die();
    }
    else{
      $sqo=$cons->query("UPDATE users SET transfer_pin='$npin' WHERE id='$rowu->id'");
      if(!$sqo){
        $_SESSION['alert']=' Failed to Reset Transfer PIN! Try again later. <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
        $res['status']='error';
        $res['message']=upper('Failed to Reset Transfer PIN!');

        $_SESSION['msg']=$res;
        ?>
        <form method="post" id="step3form">
          <input type="hidden" name="cpin" value="<?=$cpin?>">
          <input type="hidden" name="npin" value="<?=$npin?>">
          <input type="hidden" name="cpass" value="<?=$cpass?>">
          <input type="hidden" name="__step1" value="3">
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
          activity_description='RESET OF TRANSFER PIN',
          created_at=NOW()
        ");



        //////SEND OTP TO EMAIL
        $subject = "Transfer PIN Reset Successful | ".$sitetitle;
        $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                    <head>
                        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                        <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                    </head>

                    <body>
                    <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                    <strong><h2><u>CTransfer PIN Changed</u></h2></strong><br />
                    <small style="font-size: 16px;">Hi '.abbr($rowu->fullname).', <br><br>Your Transfer PIN has been RESET successfully. Find below your New Transfer PIN.<br><br><h5><strong>PIN: '.$npin.'</strong></h5> <br><i><b>This PIN is only valid for transfer.</b></i><br></small><br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';


        if(!empty($rof->email) && !is_null($rowu->email)){
          if(sendMail($subject, $body, $rowu->email)){}
        }

        ////////////SEND SMS 

        /////////////////////
        ?>
        <script>
          window.location.href='./transfer-pin?success';
        </script>
        <?php 
        die();
      }
    }
  }



  if(isset($_REQUEST['success'])){
      $table='<div class="text-center pb-3 pt-3 text-success h4">
                <i class="ion ion-ios-checkmark-outline text-success" style="font-size: 65px;"></i><br>
                Transfer PIN RESET/CHANGED Successful!
              </div>
              <div class="text-secondary mt-4 border-bottom pb-3">
                NOTE: We strongly advise that you do NOT disclose your Transfer PIN to anyone otherwise, you stand the chance of risking your wallet and we shall NOT be held responsible. 
              </div>';
      ?>
        <div class="content-header">
          <div class="container-fluid">
            <div class="row mb-2">
              <div class="col-sm-6">
                <h3 class="m-0">PIN RESET/CHANGED Successful</h3>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item"><a href="./">Home</a></li>
                  <li class="breadcrumb-item active">PIN RESET/CHANGED Successful</li>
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
                  if(isset($_SESSION['msg']) && is_array($_SESSION['msg'])){
                    echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
                  }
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
  elseif(isset($_REQUEST['error'])){
    $table ='<div class="text-center pb-3 pt-3 text-danger h4">
        <i class="fa fa-times-circle text-danger" style="font-size: 65px;"></i><br>
        Transfer PIN Unsuccessful!
      </div>

      <div class="alert text-secondary border-bottom pb-4">
        Oops!, Your transfer PIN could not be completed at this time. Kindly try again later.
      </div>';
    ?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3 class="m-0">Transfer PIN Failed</h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Transferr PIN</li>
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
                if(isset($_SESSION['msg']) && is_array($_SESSION['msg'])){
                  echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
                }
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

                        <div class="row mt-4">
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
    <?php
  }
  else{
    ?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3 class="m-0">Change Transfer PIN </h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Change PIN</li>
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
                    <h3 class="card-title font-weight-bold"><i class="ion ion-pin nav-icon"></i> Change Transfer PIN</h3>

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
                          if(isset($_SESSION['msg']) && is_array($_SESSION['msg'])){
                            echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
                          }
                          unset($_SESSION['alert']); 
                          unset($_SESSION['msg']); 
                        }
                        ?>

                        <form method="post">
                          <div class="row">
                            <div class="form-group col-md-12">
                              <label>Old PIN</label>
                              <input type="password" name="opin" id="opin" class="form-control rounded-0 amt" value="<?=(isset($_POST['opin'])?$_POST['opin']:'')?>" placeholder="Old Transfer PIN" required="required" maxlength="4" minlength="4">
                            </div>

                            <div class="form-group col-md-12">
                              <label>New PIN</label>
                              <input type="password" name="npin" id="npin" class="form-control rounded-0 amt" value="<?=(isset($_POST['npin'])?$_POST['npin']:'')?>" placeholder="New Transfer PIN" required="required" maxlength="4" minlength="4">
                            </div>

                            <div class="form-group col-md-12">
                              <label>Confirm New PIN</label>
                              <input type="password" name="cpin" id="cpin" class="form-control rounded-0 amt" value="<?=(isset($_POST['cpin'])?$_POST['cpin']:'')?>" placeholder="Confirm New PIN" required="required" maxlength="4" minlength="4">
                            </div>

                            <div class="form-group col-12 mt-3 pt-3 border-top">
                              <button type="submit" class="btn btn-info d-block w-100 rounded-0" name="btnPIN">
                                Change <i class="ion ion-lock-combination ml-4"></i>
                              </button>

                              <div class="mt-4 text-center">
                                <a href="./transfer-pin?reset" class="nav-item text-lg">
                                  Reset/Forgotten Transfer PIN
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
                    <h3 class="card-title font-weight-bold">Reset Transfer PIN</h3>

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
                          if(isset($_SESSION['msg']) && is_array($_SESSION['msg'])){
                            echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
                          }
                          unset($_SESSION['alert']); 
                          unset($_SESSION['msg']); 
                        }
                        ?>
                              <div class="bs-stepper p-0">
                                <div class="bs-stepper-header mt-4 mb-4" role="tablist">
                                  <div class="step <?=((isset($_POST['__step1']) && $_POST['__step1'] === '1')?'active':'')?>" data-target="#pass-part">
                                    <button type="button" class="step-trigger pl-0 pt-0 pb-0 pr-1 bg-transparent" role="tab" aria-controls="pass-part" id="pass-part-trigger" <?=((isset($_POST['__step1']) && $_POST['__step1'] === '1')?'aria-selected="true"':'aria-selected="false" disabled="disabled"')?> aria-selected="true">
                                      <span class="bs-stepper-circle">1</span>
                                      <span class="bs-stepper-label">Password</span>
                                    </bytton>
                                  </div>
                                  <div class="line"></div>
                                  <div class="step <?=((isset($_POST['__step1']) && $_POST['__step1'] === '2')?'active':'')?>" data-target="#pin-part">
                                    <button type="button" class="step-trigger pl-1 pt-0 pb-0 pr-1 bg-transparent" role="tab" aria-controls="pin-part" id="pin-part-trigger" <?=((isset($_POST['__step1']) && $_POST['__step1'] === '2')?'aria-selected="true"':'aria-selected="false" disabled="disabled"')?>>
                                      <span class="bs-stepper-circle">2</span>
                                      <span class="bs-stepper-label">OTP</span>
                                    </button>
                                  </div>
                                  <div class="line"></div>
                                  <div class="step <?=((isset($_POST['__step1']) && $_POST['__step1'] === '3')?'active':'')?>" data-target="#reset-part">
                                    <button type="button" class="step-trigger pl-1 pt-0 pb-0 pr-1 bg-transparent" role="tab" aria-controls="reset-part" id="reset-part-trigger" <?=((isset($_POST['__step1']) && $_POST['__step1'] === '3')?'aria-selected="true"':'aria-selected="false" disabled="disabled"')?>>
                                      <span class="bs-stepper-circle">3</span>
                                      <span class="bs-stepper-label">Reset</span>
                                    </button>
                                  </div>
                                </div>

                                <div class="bs-stepper-content p-0 mt-5">
                                  <div id="pass-part" class="content <?=((!isset($_POST['__step1']) || (isset($_POST['__step1']) && $_POST['__step1'] === '1'))?'active':'')?>" role="tabpanel" aria-labelledby="pass-part-trigger">
                                    <form method="post">
                                      <div class="row">
                                        <div class="form-group col-md-12">
                                          <label>Enter Your Password</label>
                                          <input type="password" name="cpass" id="cpass" class="form-control rounded-0" value="<?=(isset($_POST['cpass'])?$_POST['cpass']:'')?>" placeholder="Your Password" required="required" maxlength="32">
                                        </div>

                                        <div class="form-group col-12 mt-3 pt-3 border-top">
                                          <input type="hidden" name="__step1" id="step_11" value="2">
                                          <button type="submit" class="btn btn-info d-block w-100 rounded-0" name="btnPassConfirm">
                                            Confirm <i class="ion ion-lock-combination ml-4"></i>
                                          </button>

                                          <div class="mt-4 text-center">
                                            <a href="./transfer-pin" class="nav-item text-lg">
                                              Cancel
                                            </a>
                                          </div>
                                        </div>
                                      </div>
                                    </form>
                                  </div>

                                  <div id="pin-part" class="content <?=((isset($_POST['__step1']) && $_POST['__step1'] === '2')?'active':'')?>" role="tabpanel" aria-labelledby="pin-part-trigger">

                                    <?php if(isset($_SESSION['alert1'])){
                                      echo '<div class="alert alert-success">
                                              <button type="button" class="close" data-dismiss="alert"><i class="fas fa-times"></i></button>
                                              <div class="row">
                                                <div class="col-1 p-0 pr-2"><i class="ion ion-ios-checkmark-outline text-xl"></i></div>
                                                <div class="col-10">'.upper($_SESSION['alert1']).'</div>
                                              </div>
                                            </div>';  
                                      if(isset($_SESSION['msg']) && is_array($_SESSION['msg'])){
                                        echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
                                      }
                                      unset($_SESSION['alert1']); 
                                      unset($_SESSION['msg']); 
                                    }
                                    ?>

                                    <form method="post" id="step2form" onsubmit="javascript: document.getElementById('resend').classList.add('fa-spin');">
                                      <div class="row">
                                        <div class="form-group col-md-12">
                                          <label class="w-100">Enter OTP Code <span class="float-right text-danger font-weight-normal"><?php if(isset($_SESSION['alert2'])){echo $_SESSION['alert2']; unset($_SESSION['alert2']);}?></span></label>
                                          <div class="input-group">
                                            <input type="password" name="otp" id="otp" class="form-control rounded-0 huge amt" placeholder="OTP Code" maxlength="8" required="required">
                                            <span class="input-group-append input-group-text bg-light">
                                              <i class="ion ion-pin"></i>
                                            </span>
                                          </div>

                                          <div class="w-100 mt-3 d-flex d-flex-column">
                                            <span class="pt-2 mr-3">Did NOT resceive an OTP Code? </span>
                                            <button type="submit" class="btn btn-info rounded-0" onclick="javascript: document.getElementById('step_11x').value='2'; document.getElementById('otp').removeAttribute('required');" name="btnResendOtp">
                                              Resend OTP Code <i class="ion ion-ios-refresh-outline ml-2" id="resend"></i>
                                            </button>
                                          </div>
                                        </div>
                                      </div>
                                              
                                      <div class="mt-3 pt-3 border-top text-right justify-content-center d-flex d-flex-column">
                                        <input type="hidden" name="cpass" id="cpass" value="<?=(isset($_POST['cpass'])?$_POST['cpass']:'')?>">
                                        <input type="hidden" name="__step1" id="step_11x" value="3">

                                        <button type="submit" class="btn btn-default rounded-0 pl-4 pr-4 w-50" name="btnPrev" onclick="javascript: document.getElementById('step_11x').value='1'; document.getElementById('otp').removeAttribute('required');"><i class="fas fa-chevron-left mr-3"></i>Back</button>
                                        <button type="submit" class="btn btn-info rounded-0 pl-4 pr-4 w-50" name="btnVerifyOtp" onclick="javascript: document.getElementById('step_11x').value='3';">Verify OTP<i class="fas fa-chevron-right ml-3"></i></button>
                                      </div>
                                    </form>
                                  </div>


                                  <div id="reset-part" class="content <?=((isset($_POST['__step1']) && $_POST['__step1'] === '3')?'active':'')?>" role="tabpanel" aria-labelledby="reset-part-trigger">

                                    <form method="post">
                                      <div class="row">
                                        <div class="form-group col-md-12">
                                          <label>Enter New PIN</label>
                                          <input type="password" name="npin" id="npin" class="form-control rounded-0 amt" value="<?=(isset($_POST['npin'])?$_POST['npin']:'')?>" placeholder="New PIN" required="required" maxlength="4" minlength="4">
                                        </div>

                                        <div class="form-group col-md-12">
                                          <label>Confirm New PIN</label>
                                          <input type="password" name="cpin" id="cpin" class="form-control rounded-0 amt" value="<?=(isset($_POST['cpin'])?$_POST['cpin']:'')?>" placeholder="Confirm New PIN" required="required" maxlength="4" minlength="4">
                                        </div>

                                        <div class="form-group col-12 mt-3 pt-3 border-top">
                                          <input type="hidden" name="__step1" id="step_11" value="4">
                                          <input type="hidden" name="cpass" id="cpass" value="<?=(isset($_POST['cpass'])?$_POST['cpass']:'')?>">
                                          <button type="submit" class="btn btn-info d-block w-100 rounded-0" name="btnNewPIN">
                                            Submit <i class="ion ion-lock-combination ml-4"></i>
                                          </button>

                                          <div class="mt-4 text-center">
                                            <a href="./transfer-pin" class="nav-item text-lg">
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

