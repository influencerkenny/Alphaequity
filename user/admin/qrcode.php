<?php 
/*if((int)$rowu->kyc_status <= 0){
  $table ='<div class="text-center pb-3 pt-3 text-danger h4">
      <i class="fa fa-info-circle text-warning mb-4" style="font-size: 65px;"></i><br>
      Complete your "Know Your Customer (KYC)" Form to activate Transfer feature!
    </div>

    <div class="alert text-secondary border-bottom pb-4">
      Oops!, Your transfer has NOT been activated. Kindly complete your KYC to get started.
    </div>';
  ?>
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h3 class="m-0">Important Info</h3>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active">Important Info</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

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

                      <div class="row mt-4">
                        <div class="col-md-6 col-12 mb-3">
                          <a href="./kyc" class="btn btn-primary w-100 rounded-0">Complete KYC</a>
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
  <?php
}
else{*/

  $res=array();

  if(isset($_POST['btnCreateQr'])){
    $userid = clean($_POST['userid']);
    $amt = (float)str_replace(',','',str_replace(' ','',clean($_POST['amt'])));
    $pin = md5($_POST['pin']);
    $userb = clean($_POST['user-name']);
    $datetime=date('Y-m-d H:i:s');
    $exdatetime=date('Y-m-d H:i:s', strtotime($datetime .' +1 day'));

    $sqc=$cons->query("SELECT * FROM users WHERE userid='$rowu->userid' AND transfer_pin='$pin'");
    if($sqc->num_rows == 0){
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Incorrect Transfer PIN!
                         </div>';
      $res['status']='error';
      $res['message']='Incorrect Transfer PIN';
      $_SESSION['msg']=$res;
      ?>
      <form method="post" id="step3form">
        <input type="hidden" name="userid"  value="<?=$userid?>">
        <input type="hidden" name="amt"  value="<?=$amt?>">
        <input type="hidden" name="pin"  value="<?=$pin?>">
        <input type="hidden" name="user-name"  value="<?=$userb?>">
        <input type="hidden" name="ctype"  value="<?=$ctype?>">
      </form>
      <script>
        document.getElementById("step3form").submit();
      </script>
      <?php
      die();
    }
    else{
      $sqcx=$cons->query("SELECT * FROM users WHERE userid='$userid' AND userid != '$rowu->userid'");
      if($sqcx->num_rows == 0){
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Unknown Recipient! Enter the correct recipient account no.
                           </div>';
        $res['status']='error';
        $res['message']='Unknown Recipient! Enter the correct recipient account no.';
        $_SESSION['msg']=$res;
        ?>
        <form method="post" id="step3form">
          <input type="hidden" name="userid"  value="<?=$userid?>">
          <input type="hidden" name="amt"  value="<?=$amt?>">
          <input type="hidden" name="pin"  value="<?=$pin?>">
          <input type="hidden" name="user-name"  value="<?=$userb?>">
          <input type="hidden" name="ctype"  value="<?=$ctype?>">
        </form>
        <script>
          document.getElementById("step3form").submit();
        </script>
        <?php
        die();
      }
      else{
        /////////get charges
        $sqo=$cons->query("SELECT * FROM transfer_charges WHERE id='1'");
        $roo=$sqo->fetch_object();
        if($sqo->num_rows > 0){
          if((float)$amt > (float)$roo->max_amount){
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> You have exceeded maximum transfer limit!
                               </div>';
            $res['status']='error';
            $res['message']='You have exceeded maximum transfer limit!';
            $_SESSION['msg']=$res;
            ?>
            <form method="post" id="step3form">
              <input type="hidden" name="userid"  value="<?=$userid?>">
              <input type="hidden" name="amt"  value="<?=$amt?>">
              <input type="hidden" name="pin"  value="<?=$pin?>">
              <input type="hidden" name="user-name"  value="<?=$userb?>">
              <input type="hidden" name="ctype"  value="<?=$ctype?>">
            </form>
            <script>
              document.getElementById("step3form").submit();
            </script>
            <?php
            die();
          }
          elseif((float)$amt < (float)$roo->min_amount){
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> The amount you enter is less than minimum transfer limit!
                               </div>';
            $res['status']='error';
            $res['message']='The amount you enter is less than minimum transfer limit!';
            $_SESSION['msg']=$res;
            ?>
            <form method="post" id="step3form">
              <input type="hidden" name="userid"  value="<?=$userid?>">
              <input type="hidden" name="amt"  value="<?=$amt?>">
              <input type="hidden" name="pin"  value="<?=$pin?>">
              <input type="hidden" name="user-name"  value="<?=$userb?>">
              <input type="hidden" name="ctype"  value="<?=$ctype?>">
            </form>
            <script>
              document.getElementById("step3form").submit();
            </script>
            <?php
            die();
          }
          else{
            $charges = ((float)$amt * ((float)$roo->charges/100));
            $total = ((float)$amt + (float)$charges);

            $trx='QRC/'.$rowu->id.date('dHis-my',strtotime($datetime));
            $token=md5($trx);

            $sql=$cons->query("INSERT INTO qrcodes SET 
              refno='$trx',
              userid='$rowu->userid',
              amount='$amt',
              charges='$charges',
              total_amount='$total',
              qrcode_type='1',
              receiver_userid='$userid',
              status='1',
              qrcode_token='$token',
              created_at='$datetime',
              expiry_date='$exdatetime'
            ");

            if($sql){
            ?>
              <script>
                window.location.href='./qrcode?success=1&trx=<?=md5($trx)?>';
              </script>
            <?php
              exit();
            }
            else{
              $_SESSION['alert']='<div class="alert alert-danger">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-info-circle mr-3 mb-1"></i> Oops! We are unable to CREATE QRCODE at this time! Try again later.
                                 </div>';
              $res['status']='error';
              $res['message']='Oops! We are unable to CREATE QRCODE at this time! Try again later.';
              $_SESSION['msg']=$res;
              ?>
              <form method="post" id="step3form">
                <input type="hidden" name="userid"  value="<?=$userid?>">
                <input type="hidden" name="amt"  value="<?=$amt?>">
                <input type="hidden" name="pin"  value="<?=$pin?>">
                <input type="hidden" name="user-name"  value="<?=$userb?>">
                <input type="hidden" name="ctype"  value="<?=$ctype?>">
              </form>
              <script>
                document.getElementById("step3form").submit();
              </script>
              <?php
              exit();
            }
          }
        }
        else{
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Unable to create qrcode! Try again later.
                             </div>';
          $res['status']='error';
          $res['message']='Unable to create qrcode! Try again later.';
          $_SESSION['msg']=$res;
          ?>
          <form method="post" id="step3form">
            <input type="hidden" name="userid"  value="<?=$userid?>">
            <input type="hidden" name="amt"  value="<?=$amt?>">
            <input type="hidden" name="pin"  value="<?=$pin?>">
            <input type="hidden" name="user-name"  value="<?=$userb?>">
            <input type="hidden" name="ctype"  value="<?=$ctype?>">
          </form>
          <script>
            document.getElementById("step3form").submit();
          </script>
          <?php
          exit();
        }
      }
    }

  }

  if(isset($_POST['btnQRCode'])){
    $qrval=clean($_POST['qrval']);
    $datetime=date('Y-m-d H:i:s');
    $trx='QRC/'.$rowu->id.date('dHis-my',strtotime($datetime));

    $sqe=$cons->query("SELECT qrcodes.*, (SELECT fullname FROM users WHERE userid=qrcodes.userid LIMIT 1) AS sender, (SELECT balance FROM users WHERE userid=qrcodes.userid LIMIT 1) AS sender_bal, (SELECT id FROM users WHERE userid=qrcodes.userid LIMIT 1) AS sender_id, (SELECT email FROM users WHERE userid=qrcodes.userid LIMIT 1) AS sender_email FROM qrcodes WHERE qrcode_token='$qrval' AND receiver_userid='$rowu->userid'");
    $roe=$sqe->fetch_object();
    if($sqe->num_rows == 0){
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Invalid Qrcode! This Qrcode was NOT created for you!
                         </div>';
      $res['status']='error';
      $res['message']=upper('Invalid Qrcode! This Qrcode was NOT created for you.');
      $_SESSION['msg']=$res;
      ?>
      <form method="post" id="step3form">
        <input type="hidden" name="ctype"  value="2">
      </form>
      <script>
        document.getElementById("step3form").submit();
      </script>
      <?php
      die();
    }
    else{
      $trx2='QRC/'.$roe->sender_id.date('dHis-my',strtotime($datetime));

      if((int)$roe->status == 2){
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Oops! This Qrcode has been USED!
                           </div>';
        $res['status']='error';
        $res['message']=upper(' Oops! This Qrcode has been USED!');
        $_SESSION['msg']=$res;
        ?>
        <form method="post" id="step3form">
          <input type="hidden" name="ctype"  value="2">
        </form>
        <script>
          document.getElementById("step3form").submit();
        </script>
        <?php
        exit();
      }
      elseif((int)$roe->qrcode_type == 2){
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Oops! This Qrcode has been USED!
                           </div>';
        $res['status']='error';
        $res['message']=upper(' Oops! This Qrcode has been USED!');
        $_SESSION['msg']=$res;
        ?>
        <form method="post" id="step3form">
          <input type="hidden" name="ctype"  value="2">
        </form>
        <script>
          document.getElementById("step3form").submit();
        </script>
        <?php
        exit();
      }
      elseif($roe->expiry_date < date('Y-m-d H:i:s')){
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Oops! This Qrcode EXPIRED!
                           </div>';
        $res['status']='error';
        $res['message']=upper('Oops! This Qrcode EXPIRED!');
        $_SESSION['msg']=$res;
        ?>
        <form method="post" id="step3form">
          <input type="hidden" name="ctype"  value="2">
        </form>
        <script>
          document.getElementById("step3form").submit();
        </script>
        <?php
        exit();
      }
      else{
        $bal=$rowu->balance;
        $amtx=$currency_code.number_format($roe->amount);
        $charge=$currency_code.number_format($roe->charges);
        $total=((float)$roe->amount + (float)$roe->charges);

        /////CHECK IF BALANCE IF SUFFICIENT FROM THE SENDER'S ACCOUNT
        if((float)$roe->sender_bal < $total){
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Oops! The sender do NOT have sufficient funds to complete this transaction.
                             </div>';
          $res['status']='error';
          $res['message']=upper('Oops! The sender do NOT have sufficient funds to complete this transaction.');
          $_SESSION['msg']=$res;
          ?>
          <form method="post" id="step3form">
            <input type="hidden" name="ctype"  value="2">
          </form>
          <script>
            document.getElementById("step3form").submit();
          </script>
          <?php
          exit();
        }
        else{
          ///////UPDATE RECEIVER BALANCE
          $squ=$cons->query("UPDATE users SET 
            balance = (balance + (SELECT amount FROM qrcodes WHERE id='$roe->id')) 
            WHERE userid='$roe->receiver_userid'
          ");

          if(!$squ){
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> Oops! Transaction could NOT be completed at this time! Try again later.
                               </div>';
            $res['status']='error';
            $res['message']=upper(' Oops! Transaction could NOT be completed at this time! Try again later.');
            $_SESSION['msg']=$res;
            ?>
            <form method="post" id="step3form">
              <input type="hidden" name="ctype"  value="2">
            </form>
            <script>
              document.getElementById("step3form").submit();
            </script>
            <?php
            exit();
          }
          else{
            ///////UPDATE SENDER BALANCE
            $squn=$cons->query("UPDATE users SET 
              balance = (balance - (SELECT amount FROM qrcodes WHERE id='$roe->id')) 
              WHERE userid='$roe->userid'
            ");

            if(!$squn){
              /////REVERSE RECEIVER UPDATE
              $squss=$cons->query("UPDATE users SET 
                balance = (balance - (SELECT amount FROM qrcodes WHERE id='$roe->id')) 
                WHERE userid='$roe->receiver_userid'
              ");

              $_SESSION['alert']='<div class="alert alert-danger">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-info-circle mr-3 mb-1"></i> Oops! Transaction could NOT be completed at this time! Try again later.
                                 </div>';
              $res['status']='error';
              $res['message']=upper(' Oops! Transaction could NOT be completed at this time! Try again later.');
              $_SESSION['msg']=$res;
              ?>
              <form method="post" id="step3form">
                <input type="hidden" name="ctype"  value="2">
              </form>
              <script>
                document.getElementById("step3form").submit();
              </script>
              <?php
              exit();
            }
            else{
              ///////////////UPDATE QRCODES
              $squz=$cons->query("UPDATE qrcodes SET 
                qrcode_type='2',
                status='2',
                used_at=NOW() 
                WHERE id='$roe->id'
              ");

              if(!$squz){
                /////REVERSE USER UPDATE
                $squs=$cons->query("UPDATE users SET 
                  balance = (balance - (SELECT amount FROM qrcodes WHERE id='$roe->id')) 
                  WHERE userid='$roe->receiver_userid'
                ");

                ///////UPDATE SENDER BALANCE
                $squn=$cons->query("UPDATE users SET 
                  balance = (balance + (SELECT amount FROM qrcodes WHERE id='$roe->id')) 
                  WHERE userid='$roe->userid'
                ");

                $_SESSION['alert']='<div class="alert alert-danger">
                                      <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                      <i class="fas fa-info-circle mr-3 mb-1"></i> Oops! Transaction could NOT be completed at this time! Try again later.
                                   </div>';
                $res['status']='error';
                $res['message']=upper(' Oops! Transaction could NOT be completed at this time! Try again later.');
                $_SESSION['msg']=$res;
                ?>
                <form method="post" id="step3form">
                  <input type="hidden" name="ctype"  value="2">
                </form>
                <script>
                  document.getElementById("step3form").submit();
                </script>
                <?php
                exit();
              }
              else{
                ////////Add to transactions
                ///////////SENDER TRANSACTION
                $sqa=$cons->query("INSERT INTO transactions SET 
                  refno='$trx2',
                  userid='$roe->userid',
                  current_balance='$roe->sender_bal',
                  operation_type='2',
                  currency=(SELECT id FROM currencies WHERE currency_code='$currency_code' LIMIT 1),
                  charges='$roe->charges',
                  amount='$roe->amount',
                  new_balance=($roe->sender_bal - $roe->amount),
                  description='The Sum of $amtx was DEBITED from your account to $rowu->fullname | Ref. No.: $trx2 | Charges: $charge',
                  transaction_type='8', 
                  status='1', 
                  created_at='$datetime'
                ");

                if(!$sqa){
                  ///////REVERSE TRANSACTIONS
                  $squx=$cons->query("UPDATE users SET 
                    balance = (balance - (SELECT amount FROM qrcodes WHERE id='$roe->id')) 
                    WHERE id='$roe->sender_id'
                  ");

                  ///////UPDATE SENDER BALANCE
                  $squn=$cons->query("UPDATE users SET 
                    balance = (balance + (SELECT amount FROM qrcodes WHERE id='$roe->id')) 
                    WHERE userid='$roe->userid'
                  ");

                  ///////REVERSE TRANSACTIONS
                  $squy=$cons->query("UPDATE qrcodes SET 
                    qrcode_type='$roe->qrcode_type',
                    status='$roe->status',
                    used_at=NULL 
                    WHERE id='$roe->id'
                  ");

                  $_SESSION['alert']='<div class="alert alert-danger">
                                        <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                        <i class="fas fa-info-circle mr-3 mb-1"></i> Oops! Transaction could NOT be completed at this time! Try again later.
                                     </div>';
                  $res['status']='error';
                  $res['message']=upper(' Oops! Transaction could NOT be completed at this time! Try again later.');
                  $_SESSION['msg']=$res;
                  ?>
                  <form method="post" id="step3form">
                    <input type="hidden" name="ctype"  value="2">
                  </form>
                  <script>
                    document.getElementById("step3form").submit();
                  </script>
                  <?php
                  exit();
                }
                else{
                  $tid=$cons->insert_id;
                  ///////////RECIEVER TRANSACTION
                  $sqa2=$cons->query("INSERT INTO transactions SET 
                    refno='$trx',
                    userid='$rowu->userid',
                    current_balance='$bal',
                    operation_type='1',
                    currency=(SELECT id FROM currencies WHERE currency_code='$currency_code' LIMIT 1),
                    charges='0.00',
                    amount='$roe->amount',
                    new_balance=($bal + $roe->amount),
                    description='The Sum of $amtx was CREDITED into your account from $roe->sender | Ref. No.: $trx',
                    transaction_type='8', 
                    status='1', 
                    created_at='$datetime'
                  ");

                  if(!$sqa2){
                    ///////REVERSE TRANSACTIONS
                    $squx=$cons->query("UPDATE users SET 
                      balance = (balance - (SELECT amount FROM qrcodes WHERE id='$roe->id')) 
                      WHERE id='$roe->sender_id'
                    ");

                    ///////UPDATE SENDER BALANCE
                    $squnn=$cons->query("UPDATE users SET 
                      balance = (balance + (SELECT amount FROM qrcodes WHERE id='$roe->id')) 
                      WHERE userid='$roe->userid'
                    ");

                    ///////REVERSE TRANSACTIONS
                    $squy=$cons->query("UPDATE qrcodes SET 
                      qrcode_type='$roe->qrcode_type',
                      status='$roe->status',
                      used_at=NULL 
                      WHERE id='$roe->id'
                    ");

                    //////DELETE SENDER TRANSACTION
                    $sqld=$cons->query("DELETE FROM transactions WHERE id='$tid'");

                    $_SESSION['alert']='<div class="alert alert-danger">
                                          <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                          <i class="fas fa-info-circle mr-3 mb-1"></i> Oops! Transaction could NOT be completed at this time! Try again later.
                                       </div>';
                    $res['status']='error';
                    $res['message']=upper(' Oops! Transaction could NOT be completed at this time! Try again later.');
                    $_SESSION['msg']=$res;
                    ?>
                    <form method="post" id="step3form">
                      <input type="hidden" name="ctype"  value="2">
                    </form>
                    <script>
                      document.getElementById("step3form").submit();
                    </script>
                    <?php
                    exit();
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
                      activity_description='DEPOSIT BY QRCODE',
                      created_at=NOW()
                    ");



                    //////SEND NOTIFICATION
                    //////SEND EMAIL/SMS ALERT//////////////////////////////////////////////
                    if((int)$email_note == 1){
                      ////////////send email to sender
                      $message='<table id="tabx" class="table table-bordered table-hover table-striped table-sm">
                            <tr>
                              <td width="15%" nowrap="nowrap"><strong>Account Holder</strong></td>
                              <td>'.upper($roe->sender).'</td>
                            </tr>
                            <tr>
                              <td width="15%" nowrap="nowrap"><strong>User ID</strong></td>
                              <td>***********'.substr($roe->userid, strlen($roe->userid)-4, 4).'</td>
                            </tr>
                            <tr>
                              <td width="15%" nowrap="nowrap"><strong>Description</strong></td>
                              <td>Your Account has been DEBITED with the Sum of '.$amtx.' to '.abbr($rowu->fullname).' | Ref. No.: '.$trx2.'</td>
                            </tr>
                            <tr>
                              <td width="15%" nowrap="nowrap"><strong>Current Balance</strong></td>
                              <td>'.number_format(((float)$roe->sender_bal - (float)$total),2).$currency_code.'</td>
                            </tr>
                            <tr>
                              <td width="15%" nowrap="nowrap"><strong>Date / Time</strong></td>
                              <td>'.date('d-m-Y H:i:s', strtotime($datetime)).'</td>
                            </tr>
                          </table><br /><br />';
                        
                      $subject = "Debit Alert | ".$sitetitle;
                      $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                                  <head>
                                      <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                                      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                                      <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                                  </head>

                                  <body>
                                  <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                                  <strong><h2><u>Debit Alert</u></h2></strong><br />
                                  <small style="font-size: 16px;">Your account has been debited with the sum '.$amtx.' by '.$rowu->fullname.' | '.$sitetitle.'. </small>'.
                                  nl2br($message).'<br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';
                      
                      if(!empty($roe->sender_email) && !is_null($roe->sender_email)){
                        if(sendMail($subject, $body, $roe->sender_email)){}
                      }

                      ////////////send email to receiver
                      $message2='<table id="tabx" class="table table-bordered table-hover table-striped table-sm">
                            <tr>
                              <td width="15%" nowrap="nowrap"><strong>Account Holder</strong></td>
                              <td>'.upper($rowu->fullname).'</td>
                            </tr>
                            <tr>
                              <td width="15%" nowrap="nowrap"><strong>User ID</strong></td>
                              <td>***********'.substr($rowu->userid, strlen($rowu->userid)-4, 4).'</td>
                            </tr>
                            <tr>
                              <td width="15%" nowrap="nowrap"><strong>Description</strong></td>
                              <td>Your account has been CREDITED with the Sum of '.$amtx.' from '.abbr($roe->sender).' | Ref. No.: '.$trx.'</td>
                            </tr>
                            <tr>
                              <td width="15%" nowrap="nowrap"><strong>Current Balance</strong></td>
                              <td>'.number_format(((float)$rowu->balance + (float)$roe->amount),2).$currency_code.'</td>
                            </tr>
                            <tr>
                              <td width="15%" nowrap="nowrap"><strong>Date / Time</strong></td>
                              <td>'.date('d-m-Y H:i:s', strtotime($datetime)).'</td>
                            </tr>
                          </table><br /><br />';
                        
                      $subject2 = "Credit Alert | ".$sitetitle;
                      $body2    = '<html xmlns="http://www.w3.org/1999/xhtml">
                                  <head>
                                      <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                                      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                                      <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                                  </head>

                                  <body>
                                  <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                                  <strong><h2><u>Credit Alert</u></h2></strong><br />
                                  <small style="font-size: 16px;">Your Account has been credited with the sum '.$amtx.' from '.$roe->sender.' | '.$sitetitle.'. </small>'.
                                  nl2br($message2).'<br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';
                      
                      if(!empty($rowu->email) && !is_null($rowu->email)){
                        if(sendMail($subject2, $body2, $rowu->email)){}
                      }
                    }

                    //////////////END OF EMAIL NOTIFICATION/////////////////////////////





                    //////////SMS NOTIFICATION HERE//////////////////////////////////////
                    if((int)$sms_note == 1){


                    }
                    //////////////////////////////////////////////////////////////////////

                    die('<script>window.location.href="./qrcode?completed&trx='.md5($trx).'";</script>');
                  }
                }
              }
            }
          }
        }
      }
    }
  }



  if(isset($_REQUEST['success'])){
    $trx=clean($_GET['trx']);

    $table='<div class="text-center pb-3 pt-3 text-success h4">
              <i class="ion ion-ios-checkmark-outline text-success" style="font-size: 65px;"></i><br>
              Qrcode Created Successful!
            </div>
            <div class="text-secondary border-bottom pb-3 text-center">
              Send the below image to your client to deposit the amount into his account. 
            </div>

            <div class="col-12 text-center mt-3">
              <canvas id="qrr" style="width: 320px; height: 320px;"></canvas>
              <input type="hidden" id="trx" value="'.$trx.'">
            </div>
            ';
      ?>
      <script type="text/javascript" src="../assets/js/qrious.min.js"></script>
      <script type="text/javascript">
        $(document).ready(function(){
          var qr = new QRious({
              element: document.getElementById('qrr'),
              value: '<?=$trx?>'
          });




          $('#btnSave').click(function(){
            var htm=$('#btnSave').html();
            var trx=$('#trx').val();
            var canvasg = document.getElementById("qrr");
            passport = canvasg.toDataURL("image/png");

            //document.location = 'data:Application-octet-stream,' + encodeURIComponent(passport);
            $.ajax({
              url: 'save-qrcode.php',
              type: 'POST',
              dataType: 'json',
              data: {'trx': trx, 'userid': '<?=$rowu->userid?>', 'image': passport},
              beforeSend: function(){
                $('#btnSave').html('Saving ... <i class="fas fa-spinner fa-spin"></i>').attr('disabled', true);
              },
              success: function(res){
                $('#btnSave').html(htm).attr('disabled', false);
                if(res.success){
                  notify(['success'], ['SAVED']);
                  window.open('./' + res.link, 'Download Qrcode', 'width=240;height=240');
                }
                else{
                  $('#btnSave').html(htm).attr('disabled', false);
                  notify(['error'], ['SAVING FAILED']);
                }
              },
              error: function(err, txtype, txtr){
                $('#btnSave').html(htm).attr('disabled', false);
                notify(['error'], ['SAVING FAILED']);
              }
            });
          });


        });



      </script>


        <div class="content-header">
          <div class="container-fluid">
            <div class="row mb-2">
              <div class="col-sm-6">
                <h1 class="m-0">Qrcode Created Successfully</h1>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item"><a href="./">Home</a></li>
                  <li class="breadcrumb-item active">Qrcode Created</li>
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

                          <div class="row mt-4 pt-3 border-top">
                            <div class="col-md-12 col-12 mb-3 d-flex d-flex-column">
                              <button type="button" class="btn btn-primary rounded-0 w-100" id="btnSave">
                                SAVE / DOWNLOAD <i class="fas fa-save ml-3"></i>
                              </button>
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
  elseif(isset($_REQUEST['completed'])){
    $ref=clean($_REQUEST['trx']);

    $sqi=$cons->query("SELECT transactions.*, (SELECT currency_symbol FROM currencies WHERE id=transactions.currency LIMIT 1) AS cur, (SELECT currency_code FROM currencies WHERE id=transactions.currency LIMIT 1) AS ccode FROM transactions WHERE md5(refno)='$ref'");
    $roi=$sqi->fetch_object();
    if($sqi->num_rows > 0){
      $table='<div class="text-center border-bottom pb-3 pt-3 text-success h4">
                <i class="ion ion-ios-checkmark-outline text-success" style="font-size: 65px;"></i><br>
                Deposit Successful!
              </div>
              <div class="">
                <div class="text-center h4 mb-3 font-weight-bold">'.$currency_symbol.number_format($roi->amount,2).'<br><div class="h6 text-center">Amount</div></div>
                <table class="table table-borderless table-sm text-sm w-100" style="font-size: 12px;">
                  <tr>
                    <td width="5%" nowrap="nowrap">
                      <strong>Description</strong></td>
                    <td class="text-right">'.$roi->description.'</td>
                  </tr>
                  <tr>
                    <td width="5%" nowrap="nowrap">
                      <strong>Date/Time</strong></td>
                    <td class="text-right">'.date('d M Y, H:i G', strtotime($roi->created_at)).'</td>
                  </tr>
                </table>
              </div>';
      ?>
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3 class="m-0">Deposit Successful</h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Deposit Successful</li>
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
                          <div class="col-md-6 col-12 mb-3">
                            <a href="./qrcode" class="btn btn-primary w-100 rounded-0">Share</a>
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
      <?php
    }
  }
  elseif(isset($_REQUEST['error'])){
    $table ='<div class="text-center pb-3 pt-3 text-danger h4">
        <i class="fa fa-times-circle text-danger" style="font-size: 65px;"></i><br>
        Deposit Unsuccessful!
      </div>

      <div class="alert text-secondary border-bottom pb-4">
        Oops!, Your Deposit could not be completed at this time. Kindly try again later.
      </div>';
    ?>
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3 class="m-0">Deposit Failed</h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Deposit</li>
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

                        <div class="row mt-4">
                          <div class="col-md-6 col-12 mb-3">
                            <a href="./qrcode" class="btn btn-primary w-100 rounded-0">Try Again</a>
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
    <?php
  }
  else{
    ?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3 class="m-0">Send/Receive Money By Qrcode </h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Qrcode</li>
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
                    <h3 class="card-title font-weight-bold">Create/Scan Qrcode</h3>

                    <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                      </button>
                      <button type="button" class="btn btn-tool" data-card-widget="maximize" data-role="button">
                        <i class="fas fa-expand"></i>
                      </button>
                    </div>
                  </div> -->

                  <div class="card-body p-md-5">
                      <h3 class="lead font-weight-bold text-uppercase mb-4">Create/Scan Qrcode</h3>
                      <div class="col-12 col-md-6">
                        <?php if(isset($_SESSION['alert'])){
                          echo upper($_SESSION['alert']);  
                          echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
                          unset($_SESSION['alert']); 
                          unset($_SESSION['msg']); 
                        }
                        ?>

                        <div class="row">
                          <div class="form-group col-md-12 <?=(!isset($_POST['ctype'])?'':'d-none')?>">
                            <label class="text-uppercase">Operation Type</label>
                            <select name="ctype" id="ctype" class="custom-select rounded-0" required="required" onchange="javascript: 
                                if(this.value === '1'){
                                  document.getElementById('userid').value=''; 
                                  document.getElementById('amt').value=''; 
                                  document.getElementById('pin').value=''; 
                                  document.getElementById('user-name').innerHTML=''; 
                                  document.getElementById('receiveQr').classList.add('d-none');
                                  document.getElementById('createQr').classList.remove('d-none');
                                }else if(this.value === '2'){
                                  document.getElementById('userid').value=''; 
                                  document.getElementById('amt').value=''; 
                                  document.getElementById('pin').value=''; 
                                  document.getElementById('user-name').innerHTML=''; 
                                  document.getElementById('receiveQr').classList.remove('d-none');
                                  document.getElementById('createQr').classList.add('d-none');
                                }else{
                                  document.getElementById('userid').value=''; 
                                  document.getElementById('amt').value=''; 
                                  document.getElementById('receiveQr').classList.add('d-none');
                                  document.getElementById('createQr').classList.add('d-none');
                                }">
                              <option value="" selected="selected">Select</option>
                              <option value="1" <?=((isset($_POST['ctype']) && $_POST['ctype']=='1')?'selected="selected"':'')?>>CREATE QRCODE</option>
                              <option value="2" <?=((isset($_POST['ctype']) && $_POST['ctype']=='2')?'selected="selected"':'')?>>RECEIVE MONEY</option>
                            </select>
                          </div>

                          <div class="form-group col-md-12 <?=((isset($_POST['ctype']) && $_POST['ctype']=='2')?'':'d-none')?>" id="receiveQr">
                            <form method="post">
                              <div class="mt-4">
                                <label class="text-secondary font-weight-normal">NOTE: Using this option requires you to be having the Qrcode image sent to you by your customer/client/friend. Use the Scan button below to load Qrcode Image and click the Next button to proceed to the next phase.</label>
                                <div class="w-100 btn-group">
                                  <button type="button" id="btnScanQr" class="btn btn-info rounded-0 w-100">
                                    CLICK TO SCAN QRCODE <i class="ion ion-qr-scanner ml-3"></i>
                                  </button>
                                </div>
                              </div>

                              <div class="form-group col-md-12 mt-4 pl-0 pr-0">
                                <label id="feedback" class="w-100 text-center text-uppercase"></label>
                                <input type="hidden" name="qr" id="qr" class="form-control rounded-0" required="required" readonly="readonly">
                              </div>

                              <div class="form-group col-12 mt-3 pt-3 border-top">
                                <div class="mt-2 text-center btn-group w-100">
                                  <button type="button" onclick="javascript: window.location.href='./';" class="btn btn-danger rounded-0 w-100 text-lg">
                                    Close
                                  </button>

                                  <button type="submit" class="btn btn-primary d-block w-100 rounded-0" name="btnQR" id="btnQR" disabled="disabled">
                                    NEXT <i class="ion ion-chevron-right ml-4"></i>
                                  </button>
                                </div>
                              </div>
                              <input type="hidden" name="ctype" id="ctype" value="<?=(isset($_POST['ctype'])?$_POST['ctype']:'')?>">
                            </form>
                          </div>

                          <div class="form-group col-md-12 <?=(!isset($_POST['userid'])?'d-none':'')?>" id="createQr">
                            <form method="post">
                              <div class="row">
                                <div class="form-group col-12">
                                  <label>RECIPIENT A/C NO.</label>
                                  <div class="input-group">
                                    <input type="text" name="userid" id="userid" class="form-control rounded-0" value="<?=(isset($_POST['userid'])?$_POST['userid']:'')?>" placeholder="Account Number" required="required" oninput="javascript: document.getElementById('amt').value=''; document.getElementById('pin').value=''; document.getElementById('amt').setAttribute('readonly', true); document.getElementById('pin').setAttribute('readonly', true); document.getElementById('user-name').innerHTML=''; document.getElementById('user-name2').value='';">
                                    <span class="input-group-append">
                                      <button type="button" class="btn btn-primary rounded-0" id="btnCheck">
                                        Check <i class="fas fa-search ml-2"></i>
                                      </button>
                                    </span>
                                  </div>
                                  <div id="user-name" class="mt-2"><?=(isset($_POST['user-name'])?$_POST['user-name']:'')?></div>
                                  <input type="hidden" name="user-name" id="user-name2">
                                  <input type="hidden" name="ctype" id="ctype" value="<?=(isset($_POST['ctype'])?$_POST['ctype']:'')?>">
                                </div>
                              </div>

                              <div class="row">
                                <div class="form-group col-6">
                                  <label>AMOUNT</label>
                                  <input type="text" name="amt" id="amt" class="form-control rounded-0 amt" value="<?=(isset($_POST['amt'])?$_POST['amt']:'')?>" placeholder="0.00" required="required" readonly>
                                </div>

                                <div class="form-group col-6">
                                  <label>ENTER TRANSFER PIN</label>
                                  <input type="password" name="pin" id="pin" class="form-control rounded-0 amt" placeholder="0000" required="required" readonly maxlength="4" minlength="4">
                                </div>
                              </div>

                              <div class="row mt-3 pt-3 border-top">
                                <div class="form-group col-12">
                                  <div class="d-flex d-flex-column">
                                    <button type="button" class="btn btn-danger rounded-0 w-100" onclick="javascript: window.location.href='./';">
                                      Close
                                    </button>
                                    <button type="submit" class="btn btn-primary rounded-0 w-100 text-uppercase text-lg" name="btnCreateQr">
                                      CREATE NOW
                                    </button>
                                  </div>
                                </div>
                              </div>
                            </form>
                          </div>


                          <?php if(isset($_POST['btnQR']) && isset($_POST['qr'])){
                            $qrtoken=$_POST['qr'];
                            $sqr=$cons->query("SELECT qrcodes.*, (SELECT fullname FROM users WHERE userid=qrcodes.userid) AS sender FROM qrcodes WHERE qrcode_token='$qrtoken' AND receiver_userid='$rowu->userid'");
                            $ror=$sqr->fetch_object();
                            if($sqr->num_rows == 0){
                            ?>
                              <div class="form-group col-12">
                                <div class="alert text-danger text-center text-lg">
                                  <i class="fas fa-info-circle fa-5x"></i><br>
                                  Invalid Qrcode! This Qrcode was NOT created for you.
                                </div>

                                <div class="mt-4">
                                  <a href="./qrcode" class="btn btn-danger w-100">CLOSE</a>
                                </div>
                              </div>
                            <?php
                            }
                            else{
                              if((int)$ror->status == 2){
                                ?>
                                  <div class="form-group col-12">
                                    <div class="alert text-danger text-center text-lg">
                                      <i class="fas fa-info-circle fa-5x"></i><br>
                                      Oops! This Qrcode has been USED!
                                    </div>

                                    <div class="mt-4 border-top pt-3">
                                      <a href="./qrcode" class="btn btn-danger w-100">CLOSE</a>
                                    </div>
                                  </div>
                                <?php
                              }
                              elseif((int)$ror->qrcode_type == 2){
                                ?>
                                  <div class="form-group col-12">
                                    <div class="alert text-danger text-center text-lg">
                                      <i class="fas fa-info-circle fa-5x"></i><br>
                                      Oops! This Qrcode has been USED!
                                    </div>

                                    <div class="mt-4 border-top pt-3">
                                      <a href="./qrcode" class="btn btn-danger w-100">CLOSE</a>
                                    </div>
                                  </div>
                                <?php
                              }
                              elseif($ror->expiry_date < date('Y-m-d H:i:s')){
                                ?>
                                  <div class="form-group col-12">
                                    <div class="alert text-danger text-center text-lg">
                                      <i class="fas fa-info-circle fa-5x"></i><br>
                                      Oops! This Qrcode EXPIRED!
                                    </div>

                                    <div class="mt-4">
                                      <a href="./qrcode" class="btn btn-danger w-100">CLOSE</a>
                                    </div>
                                  </div>
                                <?php
                              }
                              else{
                                ?>
                                  <div class="form-group col-12">
                                    <h5 class="font-weight-bold mb-3"><u>QRCODE SUMMARY</u></h5>

                                    <ul class="nav flex-column card card-body">
                                      <li class="nav-item">
                                        <span class="nav-link pl-0 pr-0">
                                          <strong>From: </strong>
                                          <span class="float-right text-secondary text-lg">
                                            <?=upper($ror->sender)?>
                                            <br>A/C No.: <?=substr(upper($ror->receiver_userid),0, 4).'******'?>
                                          </span>
                                        </span>
                                      </li>

                                      <li class="nav-item">
                                        <span class="nav-link pl-0 pr-0">
                                          <strong>Amount: </strong>
                                          <span class="float-right text-secondary text-lg"><?=number_format($ror->amount,2).$currency_code?></span>
                                        </span>
                                      </li>
                                    </ul>

                                    <div class="row mt-3">
                                      <form method="post" class="w-100">
                                        <div class="d-flex d-flex-column w-100">
                                          <button type="button" class="btn btn-danger rounded-0 w-100" onclick="javascript: window.location.href='./';">Close</button>
                                          <button type="submit" class="btn btn-success rounded-0 w-100" name="btnQRCode">SUBMIT</button>
                                        </div>
                                        <input type="hidden" name="qrval" value="<?=$qrtoken?>">
                                      </form>
                                    </div>
                                  </div>
                                <?php 
                              }
                            }
                          }
                          ?>
                        </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

        </div>
      </section>
      
      <script type="text/javascript">

        $('#btnCheck').click(function(){
          var htm=$('#btnCheck').html();
          var userid=$.trim($('#userid').val());
          $.ajax({
            url: 'get-recipient.php',
            type: 'POST',
            dataType: 'json',
            data: {'userid': userid},
            beforeSend: function(){
              $('#btnCheck').html('Loading ... <i class="fas fa-spinner fa-spin"></i>').attr('disabled', true);
              $('#amt').attr('readonly', true);
            },
            success: function(res){ //alert(res);
              //$('#btnNext21').attr('disabled', false);
              $('#btnCheck').html(htm).attr('disabled', false);
              $('#amt').attr('readonly', false).focus();
              $('#pin').attr('readonly', false);
              $('#user-name2').val(res.data);
              $('#user-name').html(res.data);
            },
            error: function(err, txtype, txtr){
              //$('#btnNext21').attr('disabled', false);
              $('#btnCheck').html(htm).attr('disabled', false);
              $('#amt').attr('readonly', false);
              //$('#wid').val('');
              $('#user-name').html('<span class="text-danger font-weight-bold fas fa-exclamation-triangle"> ERROR: Unable to retrieve recipient info.!</span>');
            }
          });
        });

        $('#btnScanQr').click(function(){
          window.open('./scanner.php','Scan Qrcode', 'width=240;height=240');
        });

      </script>

    <?php 
  }
//}
?>

