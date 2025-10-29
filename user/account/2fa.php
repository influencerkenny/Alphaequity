<?php 
$res=array();
  if(isset($_POST['save2fa'])){
    $fa2=$_POST['save2fa']; 

    $sqk=$cons->query("UPDATE users SET login_2fa='$fa2' WHERE id='$rowu->id'");

    if(!$sqk){
      $res['status']='error';
      $res['message']=upper('2FA could NOT be process at this time! Try again later.');

      $_SESSION['msg']=$res;
      $_SESSION['alertr']='<div class="text-danger text-uppercase font-weight-bold text-center">
                            <i class="ion-ios-information-outline"></i> 2FA could NOT be process at this time! Try again later.
                           </div>';
      ?>
      <script>
        window.location.href='./2fa';
      </script>
      <?php
      die();
    }
    else{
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
        activity_description='2FA UPDATED',
        created_at=NOW()
      ");

      if((int)$fa2 == 1){
        $subject = '2FA has been ENABLED';
        $detail = 'Hi '.explode(' ', sentence($rowu->fullname))[1].', 
                  <p>
                    You have successfully ENABLED Two Factor Authentication (2FA) Sign In.
                  </p>
                  <p>
                    NOTE: If you did NOT perform this action, we strongly advised that you reachout to our customercare at '.$sitemail.' immediately. Also, Sign into your account and update your password.
                  </p>
                  Thank you for using '.$sitetitle.'!';
      }
      else{
        $subject = '2FA has been DISABLED';
        $detail = 'Hi '.explode(' ', sentence($rowu->fullname))[1].', 
                  <p>
                    You have successfully DISABLED Two Factor Authentication (2FA) Sign In. We strongly recommends that you enabled this feature to keep your account safer.
                  </p>
                  <p>
                    NOTE: If you did NOT perform this action, we strongly advised that you reachout to our customercare at '.$sitemail.' immediately. Also, Sign into your account and update your password.
                  </p>
                  Thank you for using '.$sitetitle.'!';
      }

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
          
        $subject = "2FA Updated | ".$sitetitle;
        $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                    <head>
                        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                        <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                    </head>

                    <body>
                    <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                    <strong><h2><u>2FA Updated</u></h2></strong><br />
                    <small style="font-size: 16px;">Hi '.abbr($rowu->fullname).', <br><br>You 2FA has been UPDATED successfully. </small><br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';


        if(!empty($rof->email) && !is_null($rowu->email)){
          if(sendMail($subject, $body, $rowu->email)){}
        }
      }

      //////////////END OF EMAIL NOTIFICATION/////////////////////////////

      //////////SMS NOTIFICATION HERE//////////////////////////////////////
      if((int)$sms_note == 1){


      }
      //////////////////////////////////////////////////////////////////////
      $res['status']='success';
      $res['message']=upper('2FA has been UPDATED successfully!');
      $_SESSION['msg']=$res;
      $_SESSION['alertr']='<div class="text-success text-uppercase font-weight-bold text-center align-contents-middle">
                            <i class="ion-ios-checkmark-outline"></i> 2FA has been UPDATED successfully!
                           </div>';

      ?>
      <script>
        window.location.href='./2fa';
      </script>
      <?php 
    }
  }

?>

  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h3 class="m-0">2 Factor-Authentication (2FA) </h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">2FA</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <!-- <div class="card-header">
                <h3 class="card-title font-weight-bold"><i class="fas fa-user-lock nav-icon"></i> 2FA</h3>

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
                    <div class="text-center pt-3 text-success">
                      <i class="ion ion-ios-information-outline text-warning" style="font-size: 65px;"></i>
                    </div>
                    <div class="text-secondary border-bottom pb-3 text-justify">
                      NOTE: By enabling the feature, you will be required to login/sign in with your Account Password and OTP-Code. We strongly recommends you to enable this feature to keep your account safer.
                    </div>

                    <div class="border-bottom pb-3 w-100">
                      <div class="mt-3">
                        <?php 
                        if(isset($_SESSION['alertr'])){ 
                          echo $_SESSION['alertr'];
                          unset($_SESSION['msg']); 
                          unset($_SESSION['alertr']);
                        }
                        ?>
                        <!-- <label class="mr-4 text-lg font-weight-normal">ENABLE.DISABLE</label> -->
                        <form method="post" id="form-2fa">
                          <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                            <label class="btn <?=((int)$rowu->login_2fa == 0)?'bg-success active':'bg-danger'?> rounded-0" id="btnNO">
                              <input type="radio" name="save2fa" id="option_b1" autocomplete="off" value="0" <?=((int)$rowu->login_2fa == 0)?'checked="checked"':''?> onchange="javascript: if(this.checked){document.getElementById('btnNO').classList.remove('bg-danger'); document.getElementById('btnNO').classList.add('bg-success');
                                document.getElementById('btnYES').classList.remove('bg-success'); document.getElementById('btnYES').classList.add('bg-danger');} document.getElementById('form-2fa').submit();"> DISABLED
                            </label>
                            <label class="btn <?=((int)$rowu->login_2fa == 1)?'bg-success active':'bg-danger'?> rounded-0" id="btnYES">
                              <input type="radio" name="save2fa" id="option_b2" autocomplete="off" value="1" <?=((int)$rowu->login_2fa == 1)?'checked="checked"':''?> onchange="javascript: if(this.checked){document.getElementById('btnNO').classList.add('bg-danger'); document.getElementById('btnNO').classList.remove('bg-success');
                                document.getElementById('btnYES').classList.add('bg-success'); document.getElementById('btnYES').classList.remove('bg-danger');} document.getElementById('form-2fa').submit();"> ENABLED
                            </label>
                          </div>
                        </form>
                      </div>
                    </div>

                    <div class="form-group">
                      <div class="mt-4 text-center">
                        <a href="./" class="btn btn-danger w-100 text-lg">
                          Close
                        </a>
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

