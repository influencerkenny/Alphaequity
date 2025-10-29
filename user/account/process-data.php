<?php

  $res=array();
  $email = lower($rowu->email);

  /////////////////////MOBILE PAYMENT 
  if(isset($_POST['mobileRemoveTransfer'])){
    $ref=clean($_POST['ref2']);

    if(!empty($paging)){
      $pgg='?pg='.explode('=', explode('&',clean($paging))[0])[1].'&';
    }
    else{
      $pgg='';
    }

    $sq=$cons->query("DELETE FROM mobile_transfer WHERE id='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> Pending Transfer has been removed successfully!
                         </div>';
      $res['status']='success';
      $res['message']='Pending Transfer has been removed successfully';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./mobile-payment'.$pgg.'";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Pending Transfer could not be removed!
                         </div>';
                         
      $res['status']='error';
      $res['message']='Pending Transfer could not be removed';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./mobile-payment'.$pgg.'";</script>');
    }
  }


  if(isset($_POST['mobileuseridx'])){
    $ref=clean($_POST['mrefidx']);
    $userid=addslashes(trim($_POST['mobileuseridx']));
    $amount=(float)str_replace(array(' ', ','), '', trim($_POST['amount']));
    $narrate=addslashes(trim($_POST['narrate']));

    $pin = (string)(clean($_POST['transpin1']).clean($_POST['transpin2']).clean($_POST['transpin3']).clean($_POST['transpin4']));

    $pin = md5($pin);
    
    if($pin != $rowu->transfer_pin){
      ?>
      <form method="post" id="form-err" name="form-err">
        <input type="hidden" name="muserid" id="muserid" value="<?=$_POST['mobileuseridx']?>">
        <input type="hidden" name="amt" id="amt" value="<?=$_POST['amount']?>">
        <textarea name="descr" id="descr" style="display: none !important;"><?=$_POST['narrate']?></textarea>
      </form>
      <?php 
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Incorrect Transfer PIN!
                         </div>';
      $res['status']='error';
      $res['message']='Incorrect Transfer PIN!';

      $_SESSION['msg']=$res;
      die('<script type="text/javascript">document.getElementById("form-err").submit();</script>');
    }
    else{
      ////////CHECK CURRENT BALANCE
      $sqz=$cons->query("SELECT * FROM transfer_charges WHERE id='2'");
      $roz=$sqz->fetch_object();
      if($sqz->num_rows == 0){
        $charge=2;
      }
      else{
        $charge=$roz->charges;
      }

      $total=(float)((float)$amount + (((float)$charge/100) * (float)$amount));
      $charges=((((float)$charge/100) * (float)$amount));

      if((float)$total > (float)$rowu->balance){
        ?>
        <form method="post" id="form-err" name="form-err">
          <input type="hidden" name="muserid" id="muserid" value="<?=$_POST['mobileuseridx']?>">
          <input type="hidden" name="amt" id="amt" value="<?=$_POST['amount']?>">
          <textarea name="descr" id="descr" style="display: none !important;"><?=$_POST['narrate']?></textarea>
        </form>
        <?php 

        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Insufficent Balance!
                           </div>';
        $res['status']='error';
        $res['message']='Insufficent Balance!';

        $_SESSION['msg']=$res;
        die('<script type="text/javascript">document.getElementById("form-err").submit();</script>');
      }
      else{
        ////////generate token
        $pin=''; $r=0; $f=0;
        $pin2=array();
        while($r < 6){
          $pin .= mt_rand(0,9);
          $pin2[$r] = mt_rand(0,9);
          $r++;
        } 

        $otp=$pin;

        /*shuffle($pin2);
        $cot = $pin2[0].$pin2[1].$pin2[2].$pin2[3].$pin2[4].$pin2[5];

        shuffle($pin2);
        $tax = $pin2[0].$pin2[1].$pin2[2].$pin2[3].$pin2[4].$pin2[5];

        shuffle($pin2);
        $ant = $pin2[0].$pin2[1].$pin2[2].$pin2[3].$pin2[4].$pin2[5];*/

        if(empty($ref)){
          $sqr=$cons->query("SELECT * FROM users WHERE userid='$userid'");
          $ror=$sqr->fetch_object();
          if($sqr->num_rows == 0){
            ?>
            <form method="post" id="form-err" name="form-err">
              <input type="hidden" name="muserid" id="muserid" value="<?=$_POST['mobileuseridx']?>">
              <input type="hidden" name="amt" id="amt" value="<?=$_POST['amount']?>">
              <textarea name="descr" id="descr" style="display: none !important;"><?=$_POST['narrate']?></textarea>
            </form>
            <?php 

            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> Beneficiary Account does not exists!
                               </div>';
            $res['status']='error';
            $res['message']='Beneficiary Account does not exists!';

            $_SESSION['msg']=$res;
            die('<script type="text/javascript">document.getElementById("form-err").submit();</script>');
          }
          else{
            $refno='MBP/'.$rowu->id.date('dHis-my');

            //recipient_bank='$bank', recipient_acctno='$acctno', recipient_acctname='$acctname',
            $sqla=$cons->query("INSERT INTO mobile_transfer SET refno='$refno', userid='$rowu->userid', recipient_id='$userid', amount='$amount', description='$narrate', otp_code='$otp', status='0', charges='$charges', created_at=NOW()");

            if($sqla){
              $tid=$cons->insert_id;

              //////////SMS NOTIFICATION HERE//////////////////////////////////////
              if((int)$sms_note == 1){
                if(!empty($rowu->phone) && !is_null($rowu->phone)){
                  $sms2='Your OTP Code is: '.$otp;
                  if(sendOTP($rowu->phone, $sms2)){}
                  //if(sendSMS($rowu->phone, $sms2)){}
                }
              }

              if((int)$email_note == 1){
                /////////////SEND EMAIL
                $subject = 'Transfer OTP Code | '.$sitename;
                $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                        <head>
                            <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                            <link rel="stylesheet" href="'.$link.'css/bootstrap.min.css">
                          <title>Transfer OTP Code</title>
                        </head>
                      <body>
                        <img src="'.$link.'assets/img/dark_logo.png" alt="" style="height: 65px;" /><br /><br />
                        <p>Hi '.sentence(explode(' ', $rowu->fullname)[count(explode(' ', $rowu->fullname))-1]).'!<br>Find your transfer OTP code below.</p>
                        <h4>OTP Code: '.$otp.'</h4>
                        <p><br>Thank you.<br><strong>'.$sitename.'</strong></p>
                        <br /><br />
                        <p><small>Kindly ignore this message if you did not initial the process.</small><br /></p>
                      </body>
                      </html>';


                if(sendMail($subject, $body, $rowu->email)){}
              }

                  
              $_SESSION['alert']='<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-check-circle"></i> An OTP Code has been sent to your Phone / Email.</div>';

              $res['status']='success';
              $res['message']='OTP Code has been sent to your Phone / Email!';

              $_SESSION['msg']=$res;

              die('<script>window.location.href="./mobile-payment?otpcode&mobiletxid='.md5($tid).'";</script>');
            }
            else{              
              $_SESSION['alert']='<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-times-circle"></i> OTP Code could NOT be sent to your Phone / Email! Try again later.</div>';

              $res['status']='error';
              $res['message']='OTP Code could NOT be sent to your Phone / Email!';

              $_SESSION['msg']=$res;
              ?>
              <form method="post" id="form-err" name="form-err">
                <input type="hidden" name="muserid" id="muserid" value="<?=$_POST['mobileuseridx']?>">
                <input type="hidden" name="amt" id="amt" value="<?=$_POST['amount']?>">
                <textarea name="descr" id="descr" style="display: none !important;"><?=$_POST['narrate']?></textarea>
              </form>
              <?php 

              die('<script type="text/javascript">document.getElementById("form-err").submit();</script>');
            }
          }
        }
        else{
          $sqlp=$cons->query("SELECT * FROM mobile_transfer WHERE id='$ref' AND userid='$rowu->userid'");
          if($sqlp->num_rows === 0){
            $_SESSION['alert']='<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-times-circle"></i> Unknown Transaction reference! Try again later.</div>';

            $res['status']='error';
            $res['message']='Unknown Transaction reference!';

            $_SESSION['msg']=$res;
            ?>
            <form method="post" id="form-err" name="form-err">
              <input type="hidden" name="muserid" id="muserid" value="<?=$_POST['mobileuseridx']?>">
              <input type="hidden" name="amt" id="amt" value="<?=$_POST['amount']?>">
              <textarea name="descr" id="descr" style="display: none !important;"><?=$_POST['narrate']?></textarea>
            </form>
            <?php 

            die('<script type="text/javascript">document.getElementById("form-err").submit();</script>');
          }
          else{
            $sqla=$cons->query("UPDATE mobile_transfer SET otp_code='$otp', status='0', charges='$charges', description='$narrate', updated_at=NOW() WHERE id='$ref' AND userid='$rowu->userid'");

            if($sqla){
              //////////SMS NOTIFICATION HERE//////////////////////////////////////
              if((int)$sms_note == 1){
                if(!empty($rowu->phone) && !is_null($rowu->phone)){
                  $sms2='Your OTP Code is: '.$otp;
                  if(sendOTP($rowu->phone, $sms2)){}
                  //if(sendSMS($rowu->phone, $sms2)){}
                }
              }

              if((int)$email_note == 1){
                /////////////SEND EMAIL
                $subject = 'Transfer OTP Code | '.$sitename;
                $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                        <head>
                            <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                            <link rel="stylesheet" href="'.$link.'css/bootstrap.min.css">
                          <title>Transfer OTP Code</title>
                        </head>
                      <body>
                        <img src="'.$link.'assets/img/dark_logo.png" alt="" style="height: 65px;" /><br /><br />
                        <p>Hi '.sentence(explode(' ', $rowu->fullname)[count(explode(' ', $rowu->fullname))-1]).'!<br>Find your transfer OTP code below.</p>
                        <h4>OTP Code: '.$otp.'</h4>
                        <p><br>Thank you.<br><strong>'.$sitename.'</strong></p>
                        <br /><br />
                        <p><small>Kindly ignore this message if you did not initial the process.</small><br /></p>
                      </body>
                      </html>';


                if(sendMail($subject, $body, $rowu->email)){}
              }

                  
              $_SESSION['alert']='<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-check-circle"></i> An OTP Code has been sent to your Phone / Email.</div>';

              $res['status']='success';
              $res['message']='OTP Code has been sent to your Phone / Email!';

              $_SESSION['msg']=$res;

              die('<script>window.location.href="./mobile-payment?otpcode&mobiletxid='.md5($ref).'";</script>');
            }
            else{              
              $_SESSION['alert']='<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-times-circle"></i> OTP Code could NOT be sent to your Phone / Email! Try again later.</div>';

              $res['status']='error';
              $res['message']='OTP Code could NOT be sent to your Phone / Email!';

              $_SESSION['msg']=$res;
              ?>
              <form method="post" id="form-err" name="form-err">
                <input type="hidden" name="muserid" id="muserid" value="<?=$_POST['mobileuseridx']?>">
                <input type="hidden" name="amt" id="amt" value="<?=$_POST['amount']?>">
                <textarea name="descr" id="descr" style="display: none !important;"><?=$_POST['narrate']?></textarea>
              </form>
              <?php 

              die('<script type="text/javascript">document.getElementById("form-err").submit();</script>');
            }
          }
        }
      }
    }
  }


  if(isset($_POST['mobiletxid'])){
    $ref=clean($_POST['mobiletxid']);
    $otp = (string)(clean($_POST['transpin1']).clean($_POST['transpin2']).clean($_POST['transpin3']).clean($_POST['transpin4']).clean($_POST['transpin5']).clean($_POST['transpin6']));


    $sqt=$cons->query("SELECT *, (SELECT fullname FROM users WHERE (userid=mobile_transfer.recipient_id OR email=mobile_transfer.recipient_id OR phone=mobile_transfer.recipient_id) LIMIT 1) AS recipient, (SELECT userid FROM users WHERE (userid=mobile_transfer.recipient_id OR email=mobile_transfer.recipient_id OR phone=mobile_transfer.recipient_id) LIMIT 1) AS recipient_userid, (SELECT id FROM users WHERE (userid=mobile_transfer.recipient_id OR email=mobile_transfer.recipient_id OR phone=mobile_transfer.recipient_id) LIMIT 1) AS recipient_sn, (SELECT email FROM users WHERE (userid=mobile_transfer.recipient_id OR email=mobile_transfer.recipient_id OR phone=mobile_transfer.recipient_id) LIMIT 1) AS recipient_email, (SELECT phone FROM users WHERE (userid=mobile_transfer.recipient_id OR email=mobile_transfer.recipient_id OR phone=mobile_transfer.recipient_id) LIMIT 1) AS recipient_phone, (SELECT balance FROM users WHERE (userid=mobile_transfer.recipient_id OR email=mobile_transfer.recipient_id OR phone=mobile_transfer.recipient_id) LIMIT 1) AS recipient_balance FROM mobile_transfer WHERE md5(id)='$ref' AND userid='$rowu->userid'");
    $rot=$sqt->fetch_object();

    if($sqt->num_rows == 0){
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Unknown Transaction!
                         </div>';
      $res['status']='error';
      $res['message']='Unknown Transaction!';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./mobile-payment";</script>');
      exit();
    }
    else{
      if($otp != $rot->otp_code){
        $_SESSION['alert']='<div class="alert alert-danger text-uppercase">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Incorrect OTP Code!
                           </div>';
        $res['status']='error';
        $res['message']=upper('Incorrect OTP Code!');

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./mobile-payment?otpcode&mobiletxid='.$ref.'";</script>');
        exit();
      }
      else{
        if((int)$rot->status > 0){
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Transfer completed successfully!
                             </div>';
          $res['status']='error';
          $res['message']='Transfer completed successfully!';

          $_SESSION['msg']=$res;

          die('<script>window.location.href="./mobile-payment?success&trx='.md5($rot->refno).'";</script>');
          exit();
        }
        else{
          ////////CHECK CURRENT BALANCE
          $sqz=$cons->query("SELECT * FROM transfer_charges WHERE id='2'");
          $roz=$sqz->fetch_object();

          if($sqz->num_rows == 0){
            $charge=2;
          }
          else{
            $charge=$roz->charges;
          }

          $total=(float)((float)$rot->amount + (float)$rot->charges);

          if((float)$total > (float)$rowu->balance){
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> Insufficent Balance!
                               </div>';
            $res['status']='error';
            $res['message']='Insufficent Balance!';

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./mobile-payment?otpcode&mobiletxid='.$ref.'";</script>');
            exit();
          }
          else{
            ///////////////CHECK IF TRANSACTION ALREADY EXIST!
            $sqw=$cons->query("SELECT * FROM transactions WHERE refno='$rot->refno' AND userid='$rot->userid' AND status='1'");
            if($sqw->num_rows > 0){
              $_SESSION['alert']='<div class="alert alert-danger">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-info-circle mr-3 mb-1"></i> Transfer completed successfully!
                                 </div>';
              $res['status']='error';
              $res['message']='Transfer completed successfully!';

              $_SESSION['msg']=$res;

              /////UPDATE Mobile Payment
              $sqb=$cons->query("UPDATE mobile_transfer SET status='1' WHERE id='$rot->id'");

              die('<script>window.location.href="./mobile-payment?success&trx='.md5($rot->refno).'";</script>');
              exit();
            }
            else{
              //////////INSERT INTO TRANSACTION TABLE
              $amtx=number_format($rot->amount,2).' '.$currency_code;
              $fname=abbr($rowu->fullname);
              $charge=number_format($rot->charges,2).' '.$currency_code;
              $rname=abbr($rot->recipient);

              $amt=((float)$rot->amount + (float)$rot->charges);
              $oldbal=$rowu->balance;

              $total=number_format($amt,2).' '.$currency_code;

              ///////////UPDATE USER ACCOUNT
              $sqe=$cons->query("UPDATE users SET balance=($rowu->balance - $amt) WHERE id='$rowu->id'");
              if(!$sqe){
                $_SESSION['alert']=' Transfer could not be completed! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
                $res['status']='error';
                $res['message']=upper('Transfer could not be completed!');

                $_SESSION['msg']=$res;
                die('<script>window.location.href="./mobile-payment?error";</script>');
                exit();
              }
              else{
                ///////////UPDATE RECIPIENT ACCOUNT
                $sqe2=$cons->query("UPDATE users SET balance=(balance + $rot->amount) WHERE (userid='$rot->recipient_id' OR email='$rot->recipient_id' OR phone='$rot->recipient_id')");
                if(!$sqe2){
                  ////////////REVERSE USER ACCOUNT UPDATE
                  $sqe3=$cons->query("UPDATE users SET balance='$oldbal' WHERE id='$rowu->id'");


                  $_SESSION['alert']=' Transfer could not be completed! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
                  $res['status']='error';
                  $res['message']=upper('Transfer could not be completed!');

                  $_SESSION['msg']=$res;
                  die('<script>window.location.href="./mobile-payment?error";</script>');
                  exit();
                }
                else{
                  ///////////////////SENDER
                  $sqa=$cons->query("INSERT INTO transactions SET 
                    refno='$rot->refno',
                    userid='$rowu->userid',
                    current_balance='$oldbal',
                    operation_type='2',
                    currency=(SELECT id FROM currencies WHERE currency_code='$currency_code' LIMIT 1),
                    charges='$rot->charges',
                    amount='$rot->amount',
                    new_balance=($oldbal-$amt),
                    description='The Sum of ".$total." was debited from your account (transfer charges inclusive) to ".$rot->recipient." - ".$rot->recipient_id." | Ref. No.: ".$rot->refno." | Charges: ".$charge."',
                    receiver_userid='$rot->recipient_userid',
                    transaction_type='7',
                    status='1',
                    created_at=NOW()
                  ");

                  if(!$sqa){
                    //////////REVISED USER TRANSACTION
                    $sqe4=$cons->query("UPDATE users SET balance='$oldbal' WHERE id='$rowu->id'");
                    $sqe5=$cons->query("UPDATE users SET balance=(balance - $rot->amount) WHERE userid='$rot->recipient_userid'");

                    $_SESSION['alert']=' Transfer could not be completed! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
                    $res['status']='error';
                    $res['message']=upper('Transfer could not be completed!');

                    $_SESSION['msg']=$res;
                    die('<script>window.location.href="./mobile-payment?error";</script>');
                    exit();
                  }
                  else{
                    ///////SAVE SESSION TO AVOID DUPLICATE 
                    //$_SESSION['trx']=$rot->refno;

                    $trx2 = 'MBP/'.$rot->recipient_sn.date('dHis-my');

                    /////////////////RECEIVER 
                    $sqa2=$cons->query("INSERT INTO transactions SET 
                      refno='$trx2',
                      userid='$rot->recipient_userid',
                      current_balance='$rot->recipient_balance',
                      operation_type='1',
                      currency=(SELECT id FROM currencies WHERE currency_code='$currency_code' LIMIT 1),
                      charges='0.00',
                      amount='$rot->amount',
                      new_balance=($rot->recipient_balance + $rot->amount),
                      description='Your account has been CREDITED with the Sum of ".$amtx." from ".$fname." | Ref. No.: ".$trx2."',
                      receiver_userid='$rot->recipient_userid',
                      transaction_type='7', 
                      status='1', 
                      created_at=NOW()
                    ");


                    /////UPDATE Mobile Payment
                    $sqb=$cons->query("UPDATE mobile_transfer SET status='1' WHERE id='$rot->id'");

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


                    $sqa3=$cons->query("INSERT INTO users_logs SET 
                      userid='$rowu->userid',
                      user_ip='$ip',
                      city='$city',
                      country='$country',
                      country_code='$countrycode',
                      latitude='$lat',
                      longitude='$long',
                      browser_agent='$browse',
                      os='$os',
                      activity_description='MOBILE PAYMENT TRANSFER',
                      created_at=NOW()
                    ");



                    ////////////send email to sender
                    $message2='<table id="tabx" class="table table-bordered table-hover table-striped table-sm">
                          <tr>
                            <td width="15%" nowrap="nowrap"><strong>Account Holder</strong></td>
                            <td>'.upper($rowu->fullname).'</td>
                          </tr>
                          <tr>
                            <td width="15%" nowrap="nowrap"><strong>Account Number</strong></td>
                            <td>***********'.substr($rowu->userid, strlen($rowu->userid)-4, 4).'</td>
                          </tr>
                          <tr>
                            <td width="15%" nowrap="nowrap"><strong>Description</strong></td>
                            <td>Your account has been DEBITED with the Sum of '.$amtx.' to $rot->recipient - $rot->recipient_id | Ref. No.: '.$rot->refno.'</td>
                          </tr>
                          <tr>
                            <td width="15%" nowrap="nowrap"><strong>Current Balance</strong></td>
                            <td>'.number_format(((float)$rowu->balance - (float)$amt),2).$currency_code.'</td>
                          </tr>
                          <tr>
                            <td width="15%" nowrap="nowrap"><strong>Date / Time</strong></td>
                            <td>'.date('d-m-Y H:i:s').'</td>
                          </tr>
                        </table>';
                      
                    $subject2 = "Debit Alert - ".$sitetitle;
                    $body2    = '<html xmlns="http://www.w3.org/1999/xhtml">
                                <head>
                                    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                                    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                                    <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                                </head>

                                <body>
                                <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                                <h5><u><strong>Debit Alert</strong></u></h5>
                                <small style="font-size: 16px;">Your account has been debited with the sum '.number_format($amt,2).$currency_symbol.' to $rot->recipient - $recipient_id | '.$sitetitle.'. </small>'.
                                nl2br($message2).'<br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';





                    ////////////send email to reciever
                    $message='<table id="tabx" class="table table-bordered table-hover table-striped table-sm">
                          <tr>
                            <td width="15%" nowrap="nowrap"><strong>Account Holder</strong></td>
                            <td>'.upper($rot->recipient).'</td>
                          </tr>
                          <tr>
                            <td width="15%" nowrap="nowrap"><strong>Account Number</strong></td>
                            <td>***********'.substr($rot->recipient_userid, strlen($rot->recipient_userid)-4, 4).'</td>
                          </tr>
                          <tr>
                            <td width="15%" nowrap="nowrap"><strong>Description</strong></td>
                            <td>Your account has been CREDITED with the Sum of '.$amtx.' from '.$fname.' | Ref. No.: '.$trx2.'</td>
                          </tr>
                          <tr>
                            <td width="15%" nowrap="nowrap"><strong>Current Balance</strong></td>
                            <td>'.number_format(((float)$rot->recipient_balance + (float)$amt),2).$currency_code.'</td>
                          </tr>
                          <tr>
                            <td width="15%" nowrap="nowrap"><strong>Date / Time</strong></td>
                            <td>'.date('d-m-Y H:i:s').'</td>
                          </tr>
                        </table>';
                      
                    $subject = "Credit Alert - ".$sitetitle;
                    $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                                <head>
                                    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                                    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                                    <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                                </head>

                                <body>
                                <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                                <h5><u><strong>Credit Alert</strong></u></h5>
                                <small style="font-size: 16px;">Your account has been credited with the sum '.number_format($amt,2).' to '.$rot->recipient.' | '.$sitetitle.'. </small>'.number_format($amt,2).' by '.$rowu->fullname.' | '.$sitetitle.'. </small>'.nl2br($message).'<br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';

                    


                    //////////////SENDER NOTE
                    $sqa4=$cons->query("INSERT INTO notifications SET 
                      userid='$rowu->userid',
                      subject='$subject2',
                      description='$message2',
                      note_type='1',
                      created_at=NOW(), 
                      status='0'
                    ");


                    //////////////RECEIVER NOTE
                    $sqa5=$cons->query("INSERT INTO notifications SET 
                      userid='$rot->recipient_userid',
                      subject='$subject',
                      description='$message',
                      note_type='2',
                      created_at=NOW(), 
                      status='0'
                    ");



                    //////SEND EMAIL/SMS ALERT//////////////////////////////////////////////
                    if((int)$email_note == 1){
                      if(!empty($rot->recipient_email) && !is_null($rot->recipient_email)){
                        if(sendMail($subject, $body, $rot->recipient_email)){
                          if(!empty($rowu->email) && !is_null($rowu->email)){
                            if(sendMail($subject2, $body2, $rowu->email)){}
                          }
                        }
                      }

                    }
                    //////////////END OF EMAIL NOTIFICATION/////////////////////////////





                    //////////SMS NOTIFICATION HERE//////////////////////////////////////
                    if((int)$sms_note == 1){
                      if(!empty($rot->recipient_phone) && !is_null($rot->recipient_phone)){
                        $sms='Your account has been credited with the sum '.$currency_code.number_format($amt,2).' | from '.$rowu->fullname;
                        if(sendSMS($rot->recipient_phone, $sms)){}
                      }


                      if(!empty($rowu->phone) && !is_null($rowu->phone)){
                        $sms2='Your Account has been debited with the sum '.$currency_code.number_format($amt,2).' | to '.$rname;
                        if(sendSMS($rowu->phone, $sms2)){}
                      }
                    }
                    //////////////////////////////////////////////////////////////////////



                    //$_SESSION['alert']=' Transfer Completed! <i class="ion ion-checkmark-circled mr-1 mb-1"></i>';
                    $res['status']='success';
                    $res['message']=upper('Transfer Completed!');

                    $_SESSION['msg']=$res;

                    die('<script type="text/javascript">window.location.href="./mobile-payment?success&trx='.md5($rot->refno).'";</script>');
                    exit();
                  }
                }
              }
            }
          }
        }
      }
    }
  }


  if(isset($_GET['mresendotp']) && isset($_GET['mobiletxid'])){
    $ref=clean($_GET['mobiletxid']);
    $sqt=$cons->query("SELECT * FROM mobile_transfer WHERE md5(id)='$ref' AND userid='$rowu->userid'");
    $rot=$sqt->fetch_object();

    if($sqt->num_rows == 0){
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Unknown Transaction!
                         </div>';
      $res['status']='error';
      $res['message']='Unknown Transaction!';

      $_SESSION['msg']=$res;

      die('<script>window.location.href="./mobile-payment";</script>');
    }
    else{
      //////////UNCOMMENT TO SEND SMS/EMAIL NOTIFICATION FOR OTP CODE//////////////////////////////////////
      if((int)$sms_note == 1){
        if(!empty($rowu->phone) && !is_null($rowu->phone)){
          $sms2='Your OTP Code is: '.$rot->otp_code;
          if(sendOTP($rowu->phone, $sms2)){}
          //if(sendSMS($rowu->phone, $sms2)){}
        }
      }

      if((int)$email_note == 1){
        /////////////SEND EMAIL
        $subject = 'Transfer OTP Code | '.$sitename;
        $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                <head>
                    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                    <link rel="stylesheet" href="'.$link.'css/bootstrap.min.css">
                  <title>Transfer OTP Code</title>
                </head>
              <body>
                <img src="'.$link.'assets/img/dark_logo.png" alt="" style="height: 65px;" /><br /><br />
                <p>Hi '.sentence(explode(' ', $rowu->fullname)[count(explode(' ', $rowu->fullname))-1]).'!<br>Find your transfer OTP code below.</p>
                <h4>OTP Code: '.$rot->cot_code.'</h4>
                <p><br>Thank you.<br><strong>'.$sitename.'</strong></p>
                <br /><br />
                <p><small>Kindly ignore this message if you did not initial the process.</small><br /></p>
              </body>
              </html>';


        if(sendMail($subject, $body, $rowu->email)){}
      }


      $_SESSION['alert']='<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-check-circle"></i> One-Time PIN (OTP) Code has been sent to your Phone / Email.</div>';

      $res['status']='success';
      $res['message']='One-Time PIN (OTP) Code has been sent to your Phone / Email!';

      $_SESSION['msg']=$res;

      die('<script>window.location.href="./mobile-payment?otpcode&mobiletxid='.$ref.'";</script>');

    }
  }
  /////////////////////END OF MIBILE PAYMENT


  //////////WIRE TRANSFER///////////////////////////////
  if(isset($_POST['btnRemoveTransfer'])){
    $ref=clean($_POST['ref2']);

    if(!empty($paging)){
      $pgg='?pg='.explode('=', explode('&',clean($paging))[0])[1].'&';
    }
    else{
      $pgg='';
    }

    $sq=$cons->query("DELETE FROM wire_transfer WHERE md5(id)='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> Pending Transfer has been removed successfully!
                         </div>';
      $res['status']='success';
      $res['message']='Pending Transfer has been removed successfully';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./wire-transfer'.$pgg.'";</script>');
      exit();
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Pending Transfer could not be removed!
                         </div>';
                         
      $res['status']='error';
      $res['message']='Pending Transfer could not be removed';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./wire-transfer'.$pgg.'";</script>');
      exit();
    }
  }


  if(isset($_POST['biller2'])){
    $biller=trim($_POST['biller2']);
    $billername=upper(addslashes(trim($_POST['billername2'])));
    $curr=trim($_POST['currency2']);
    $amount=(float)str_replace(array(' ', ','), '', trim($_POST['amount']));
    $narrate=addslashes(trim($_POST['narrate']));
    $datetime=date('Y-m-d H:i:s');

    $pin = (string)(clean($_POST['transpin1']).clean($_POST['transpin2']).clean($_POST['transpin3']).clean($_POST['transpin4']));

    $pin = md5($pin);

    if($pin != $rowu->transfer_pin){
      ?>
      <form method="post" id="form-err" name="form-err">
        <input type="hidden" name="biller" id="biller" value="<?=$_POST['biller2']?>">
        <input type="hidden" name="billername2" id="billername2" value="<?=$_POST['billername2']?>">
        <input type="hidden" name="currency2" id="currency2" value="<?=$_POST['currency2']?>">
        <input type="hidden" name="amt" id="amt" value="<?=$_POST['amount']?>">
        <textarea name="descr" id="descr" style="display: none !important;"><?=$_POST['narrate']?></textarea>
      </form>
      <?php 
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Incorrect Transfer PIN!
                         </div>';
      $res['status']='error';
      $res['message']='Incorrect Transfer PIN!';

      $_SESSION['msg']=$res;
      die('<script type="text/javascript">document.getElementById("form-err").submit();</script>');
      exit();
    }
    else{
      /////ADD NEW BILLER
      if((int)$biller == 0){
        $sqp=$cons->query("SELECT * FROM bills WHERE biller_name='$billername'");
        $rop=$sqp->fetch_object();
        if($sqp->num_rows > 0){
          $biller = $rop->id;
          $billername = $rop->biller_name;
        }
        else{
          $sqp2=$cons->query("INSERT INTO bills SET biller_title='$billername', biller_name='$billername', date_added=DATE(NOW())");
          if($sqp2){
            $biller = $cons->insert_id;
            $billername = $billername;
          }
          else{
            ?>
            <form method="post" id="form-err" name="form-err">
              <input type="hidden" name="biller" id="biller" value="<?=$_POST['biller2']?>">
              <input type="hidden" name="billername2" id="billername2" value="<?=$_POST['billername2']?>">
              <input type="hidden" name="currency2" id="currency2" value="<?=$_POST['currency2']?>">
              <input type="hidden" name="amt" id="amt" value="<?=$_POST['amount']?>">
              <textarea name="descr" id="descr" style="display: none !important;"><?=$_POST['narrate']?></textarea>
            </form>
            <?php 
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> Unable to create biller!
                               </div>';
            $res['status']='error';
            $res['message']='Unable to create biller!';

            $_SESSION['msg']=$res;
            die('<script type="text/javascript">document.getElementById("form-err").submit();</script>');
            exit();
          }
        }
      }



      ////////CHECK CURRENT BALANCE
      $charge=1;

      $total=(float)((float)$amount + (((float)$charge/100) * (float)$amount));
      $charges=((((float)$charge/100) * (float)$amount));


      ////////get currency conversion
      $sqv=$cons->query("SELECT * FROM currencies WHERE id='$curr'");
      $rov=$sqv->fetch_object();

      if($rov->currency_code == 'USD'){
        $convertedbal=(float)$rowu->balance;
        $converted=$total;
        $convertedstring=number_format($converted,2).' '.$rov->currency_code;
        $convertedamt=(float)$amount;
        $convertedcharges=(float)$charges;
      }
      elseif($rov->currency_code == 'EUR'){
        $convertedbal=(float)$rowu->euro_balance;
        $converted=$total;
        $convertedstring=number_format($converted,2).' '.$rov->currency_code;
        $convertedamt=(float)$amount;
        $convertedcharges=(float)$charges;
      }
      else{
        $new_rate=1;

        if($rov->id != $rowu->currency){
          $new_rate = ((float)$rov->rate / (float)$rowu->rate);
        }

        $convertedbal=($new_rate * (float)$rowu->balance);
        $converted=($new_rate * $total);
        $convertedstring=number_format($converted,2).' '.$rov->currency_code;
        $convertedamt=($new_rate * (float)$amount);
        $convertedcharges=($new_rate * (float)$charges);
      }


      if((float)$converted > (float)$convertedbal){
        ?>
        <form method="post" id="form-err" name="form-err">
          <input type="hidden" name="biller" id="biller" value="<?=$_POST['biller2']?>">
          <input type="hidden" name="billername2" id="billername2" value="<?=$_POST['billername2']?>">
          <input type="hidden" name="currency2" id="currency2" value="<?=$_POST['currency2']?>">
          <input type="hidden" name="amt" id="amt" value="<?=$_POST['amount']?>">
          <textarea name="descr" id="descr" style="display: none !important;"><?=$_POST['narrate']?></textarea>
        </form>
        <?php 

        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Insufficent Balance!
                           </div>';
        $res['status']='error';
        $res['message']='Insufficent Balance!';

        $_SESSION['msg']=$res;
        die('<script type="text/javascript">document.getElementById("form-err").submit();</script>');
      }
      else{
        $trx='BIL/'.$rowu->id.date('dHis-my');
        if($rov->currency_code == 'USD'){
          $bal = $rowu->balance;
          $baln = $rowu->balance - $total;
        }
        elseif($rov->currency_code == 'EUR'){
          $bal = $rowu->euro_balance;
          $baln = $rowu->euro_balance - $total;
        }

        ///////////////////SENDER
        $sqa=$cons->query("INSERT INTO transactions SET 
          refno='$trx',
          userid='$rowu->userid',
          current_balance='$bal',
          operation_type='2',
          currency=(SELECT id FROM currencies WHERE currency_code='$currency_code' LIMIT 1),
          charges='$charges',
          amount='$amount',
          new_balance=($bal-$total),
          description='The Sum of $convertedstring was debited from your account to $billername | Ref. No.: $trx | Charges: $charge',
          receiver_userid='$biller',
          transaction_type='4', 
          status='1', 
          created_at='$datetime'
        ");

        if(!$sqa){
          $_SESSION['alert']=' Bill Payment could not be completed! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
          $res['status']='error';
          $res['message']=upper('Bill Payment could not be completed!');

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./paybill?error";</script>');
        }
        else{
          $tid=$cons->insert_id;

          ///////SAVE SESSION TO AVOID DUPLICATE 
          $_SESSION['trx']=$trx;

          $_SESSION['alert']=' Bill Payment to '.upper($billername).' was successful! <i class="ion ion-checkmark-circled mr-1 mb-1"></i>';
          $res['status']='success';
          $res['message']=upper('Bill Payment to '.upper($billername).' Completed!');

          $_SESSION['msg']=$res;

          /////DEDUCT FROM MAIN BALANCE
          if($rov->currency_code == 'EUR'){
            $oldbal=$rowu->euro_balance;
            $sqee=$cons->query("UPDATE users SET euro_balance=($rowu->euro_balance - $converted) WHERE id='$rowu->id'");
          }
          else{
            $oldbal=$rowu->balance;
            $sqee=$cons->query("UPDATE users SET balance=($rowu->balance - $converted) WHERE id='$rowu->id'");
          }

          ///////////UPDATE USER ACCOUNT
          if(!$sqee){
            /////////////REVERSE INSERT 
            $sqy=$cons->query("DELETE FROM transactions WHERE id='$tid'");

            $_SESSION['alert']=' Bill Payment could not be completed! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
            $res['status']='error';
            $res['message']=upper('Bill Payment could not be completed!');

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./paybill?error";</script>');
            exit();
          }
          else{
            //////////SMS NOTIFICATION HERE//////////////////////////////////////
            if((int)$sms_note == 1){
              if(!empty($rowu->phone) && !is_null($rowu->phone)){
                $sms2=upper($billername).' bill payment of '.$convertedstring.' was successful!';
                if(sendOTP($rowu->phone, $sms2)){}
              }
            }

            if((int)$email_note == 1){
              /////////////SEND EMAIL
              $subject = 'Bill Payment | '.$sitename;
              $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                      <head>
                          <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                          <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                          <link rel="stylesheet" href="'.$link.'css/bootstrap.min.css">
                        <title>Bill Payment successful</title>
                      </head>
                    <body>
                      <img src="'.$link.'assets/img/dark_logo.png" alt="" style="height: 65px;" /><br /><br />
                      <p>Hi '.sentence(explode(' ', $rowu->fullname)[count(explode(' ', $rowu->fullname))-1]).'!<br>Your '.upper($billername).' bill payment of '.$convertedstring.' was successful!</p>
                      <p><br>Thank you.<br><strong>'.$sitename.'</strong></p>
                      <br /><br />
                      <p><small>Kindly contact us if you did not initial the action.</small><br /></p>
                    </body>
                    </html>';


              if(sendMail($subject, $body, $rowu->email)){}
            }

                
            $_SESSION['alert']='<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-check-circle"></i> Your '.upper($billername).' bill payment of '.$convertedstring.' was successful!</div>';

            $res['status']='success';
            $res['message']='Your '.upper($billername).' bill payment of '.$convertedstring.' was successful!';

            $_SESSION['msg']=$res;

            die('<script>window.location.href="./paybill?success&trx='.md5($trx).'";</script>');
            exit();
          }
        }
      }
    }
  }


  if(isset($_POST['newbeneficiary'])){
      $buser=clean($_POST['userid']);
      
      $sqb=$cons->query("SELECT * FROM beneficiaries WHERE userid='$rowu->userid' AND beneficiary_userid='$buser'");
      if($sqb->num_rows > 0){
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Beneficiary already exists!
                             </div>';
                             
          $res['status']='error';
          $res['message']='Beneficiary already exists!';
    
          $_SESSION['msg']=$res;
          die('<script>window.location.href="./beneficiaries";</script>');
          exit();
      }
      else{
          $sqa=$cons->query("INSERT INTO beneficiaries SET 
            userid='$rowu->userid', 
            beneficiary=(SELECT fullname FROM users WHERE userid='$buser' LIMIT 1), 
            beneficiary_userid='$buser', 
            beneficiary_bank='$sitetitle', 
            beneficiary_type='0', 
            created_at=NOW()
        ");
        
        if(!$sqa){
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Beneficiary could not be added!
                             </div>';
                             
          $res['status']='error';
          $res['message']='Beneficiary could not be added!';
    
          $_SESSION['msg']=$res;
          die('<script>window.location.href="./beneficiaries";</script>');
          exit();
        }
        else{
          $_SESSION['alert']='<div class="alert alert-success text-lg">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-check mr-3 mb-1"></i> Beneficiary added successfully!
                             </div>';
          $res['status']='success';
          $res['message']='Beneficiary added successfully';
    
          $_SESSION['msg']=$res;
          die('<script>window.location.href="./beneficiaries";</script>');
          exit();
        }
      }
  }

  if(isset($_POST['swiftcode2'])){
    $ref=clean($_POST['refidx']);
    $acctno=addslashes(trim($_POST['acct']));
    $bank=addslashes(trim($_POST['bank']));
    $curr=trim($_POST['funding']);
    $swiftcode=addslashes(trim($_POST['swiftcode2']));
    $acctname=addslashes(upper(trim($_POST['acname'])));
    $amount=(float)str_replace(array(' ', ','), '', trim($_POST['amount']));
    $narrate=addslashes(trim($_POST['narrate']));

    $pin = (string)(clean($_POST['transpin1']).clean($_POST['transpin2']).clean($_POST['transpin3']).clean($_POST['transpin4']));

    $pin = md5($pin);

    if($pin != $rowu->transfer_pin){
      ?>
      <form method="post" id="form-err" name="form-err">
        <input type="hidden" name="acctno" id="acctno" value="<?=$_POST['acct']?>">
        <input type="hidden" name="swiftcode" id="swiftcode" value="<?=$_POST['swiftcode2']?>">
        <input type="hidden" name="funding" id="funding" value="<?=$_POST['funding']?>">
        <input type="hidden" name="acctname" id="acctname" value="<?=$_POST['acname']?>">
        <input type="hidden" name="bkname" id="bkname" value="<?=$_POST['bank']?>">
        <input type="hidden" name="amt" id="amt" value="<?=$_POST['amount']?>">
        <textarea name="descr" id="descr" style="display: none !important;"><?=$_POST['narrate']?></textarea>
      </form>
      <?php 
      /*$_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Incorrect Transfer PIN!
                         </div>';*/
      $res['status']='error';
      $res['message']='Incorrect Transfer PIN!';

      $_SESSION['msg']=$res;
      die('<script type="text/javascript">document.getElementById("form-err").submit();</script>');
      exit();
    }
    else{
      ////////CHECK CURRENT BALANCE
      $sqz=$cons->query("SELECT * FROM transfer_charges WHERE id='2'");
      $roz=$sqz->fetch_object();
      if($sqz->num_rows == 0){
        $charge=2;
      }
      else{
        $charge=$roz->charges;
      }

      $total=(float)((float)$amount + (((float)$charge/100) * (float)$amount));
      $charges=((((float)$charge/100) * (float)$amount));


      ////////get currency conversion
      if(!empty($ref)){
        $sqv=$cons->query("SELECT * FROM currencies WHERE id=(SELECT currency FROM wire_transfer WHERE id='$ref')");
      }
      else{
        $sqv=$cons->query("SELECT * FROM currencies WHERE id='$curr'");
      }

      $rov=$sqv->fetch_object();

      /*if($rov->currency_code == 'USD'){
        $convertedbal=(float)$rowu->balance;
        $converted=$total;
        $convertedstring=$rov->currency_code.number_format($converted,2);
        $convertedamt=(float)$amount;
        $convertedcharges=(float)$charges;
      }
      else*/if($rov->currency_code == 'EUR'){
        $convertedbal=(float)$rowu->euro_balance;
        $converted=$total;
        $convertedstring=$rov->currency_code.number_format($converted,2);
        $convertedamt=(float)$amount;
        $convertedcharges=(float)$charges;
      }
      else{
        $new_rate=1;

        /*if($rov->id != $rowu->currency){
          $new_rate = ((float)$rov->rate / (float)$rowu->rate);
        }*/

        $convertedbal=($new_rate * (float)$rowu->balance);
        $converted=($new_rate * $total);
        $convertedstring=$rov->currency_code.number_format($converted,2);
        $convertedamt=($new_rate * (float)$amount);
        $convertedcharges=($new_rate * (float)$charges);
      }


      if((float)$converted > (float)$convertedbal){
        ?>
        <form method="post" id="form-err" name="form-err">
          <input type="hidden" name="acctno" id="acctno" value="<?=$_POST['acct']?>">
          <input type="hidden" name="swiftcode" id="swiftcode" value="<?=$_POST['swiftcode2']?>">
          <input type="hidden" name="funding" id="funding" value="<?=$_POST['funding']?>">
          <input type="hidden" name="acctname" id="acctname" value="<?=$_POST['acname']?>">
          <input type="hidden" name="bkname" id="bkname" value="<?=$_POST['bank']?>">
          <input type="hidden" name="amt" id="amt" value="<?=$_POST['amount']?>">
          <textarea name="descr" id="descr" style="display: none !important;"><?=$_POST['narrate']?></textarea>
        </form>
        <?php 

        /*$_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Insufficent Balance!
                           </div>';*/
        $res['status']='error';
        $res['message']='Insufficent Balance!';

        $_SESSION['msg']=$res;
        die('<script type="text/javascript">document.getElementById("form-err").submit();</script>');
      }
      else{
        ////////generate token
        $pin=''; $r=0; $f=0;
        $pin2=array();
        while($r < 6){
          $pin .= mt_rand(0,9);
          $pin2[$r] = mt_rand(0,9);
          $r++;
        } 

        $otp=$pin;

        shuffle($pin2);
        $cot = $pin2[0].$pin2[1].$pin2[2].$pin2[3].$pin2[4].$pin2[5];

        shuffle($pin2);
        $tax = $pin2[0].$pin2[1].$pin2[2].$pin2[3].$pin2[4].$pin2[5];

        shuffle($pin2);
        $ant = $pin2[0].$pin2[1].$pin2[2].$pin2[3].$pin2[4].$pin2[5];

        if(empty($ref)){
          $refno='WTR/'.$rowu->id.date('dHis-my');

          $sqla=$cons->query("INSERT INTO wire_transfer SET recipient_bank='$bank', recipient_acctno='$acctno', recipient_acctname='$acctname', swift_bic_code='$swiftcode', currency='$curr', refno='$refno', userid='$rowu->userid', recipient_id='$acctno', amount='$convertedamt', description='$narrate', otp_code='$otp', cot_code='$cot', tax_code='$tax', ant_code='$ant', status='0', charges='$convertedcharges', created_at=NOW()");

          if($sqla){
            $tid=$cons->insert_id;

            /////DEDUCT FROM MAIN BALANCE
            if($rov->currency_code == 'EUR'){
              $oldbal=$rowu->euro_balance;
              $sqee=$cons->query("UPDATE users SET euro_balance=($rowu->euro_balance - $converted) WHERE id='$rowu->id'");
            }
            else{
              $oldbal=$rowu->balance;
              $sqee=$cons->query("UPDATE users SET balance=($rowu->balance - $converted) WHERE id='$rowu->id'");
            }

            ///////////UPDATE USER ACCOUNT

            if(!$sqee){
              /////////////REVERSE INSERT 
              $sqy=$cons->query("DELETE FROM wire_transfer WHERE id='$tid'");

              $_SESSION['alert']=' Transfer could not be completed! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
              $res['status']='error';
              $res['message']=upper('Transfer could not be completed!');

              $_SESSION['msg']=$res;
              die('<script>window.location.href="./wire-transfer?error";</script>');
              exit();
            }
            else{
              //////////SMS NOTIFICATION HERE//////////////////////////////////////
              if((int)$sms_note == 1){
                if(!empty($rowu->phone) && !is_null($rowu->phone)){
                  $sms2='Your OTP Code is: '.$otp;
                  if(sendOTP($rowu->phone, $sms2)){}
                  //if(sendSMS($rowu->phone, $sms2)){}
                }
              }

              if((int)$email_note == 1){
                /////////////SEND EMAIL
                $subject = 'Transfer OTP Code | '.$sitename;
                $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                        <head>
                            <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                            <link rel="stylesheet" href="'.$link.'css/bootstrap.min.css">
                          <title>Transfer OTP Code</title>
                        </head>
                      <body>
                        <img src="'.$link.'assets/img/dark_logo.png" alt="" style="height: 65px;" /><br /><br />
                        <p>Hi '.sentence(explode(' ', $rowu->fullname)[count(explode(' ', $rowu->fullname))-1]).'!<br>Find your transfer OTP code below.</p>
                        <h4>OTP Code: '.$otp.'</h4>
                        <p><br>Thank you.<br><strong>'.$sitename.'</strong></p>
                        <br /><br />
                        <p><small>Kindly ignore this message if you did not initial the process.</small><br /></p>
                      </body>
                      </html>';


                if(sendMail($subject, $body, $rowu->email)){}
              }

                  
              //$_SESSION['alert']='<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-check-circle"></i> An OTP Code has been sent to your Phone / Email.</div>';

              $res['status']='success';
              $res['message']='OTP Code has been sent to your Phone / Email!';

              $_SESSION['msg']=$res;

              die('<script>window.location.href="./wire-transfer?otpcode&tid='.md5($tid).'";</script>');
              exit();
            }
          }
          else{              
            //$_SESSION['alert']='<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-times-circle"></i> OTP Code could NOT be sent to your Phone / Email! Try again later.</div>';

            $res['status']='error';
            $res['message']='OTP Code could NOT be sent to your Phone / Email!';

            $_SESSION['msg']=$res;
            ?>
            <form method="post" id="form-err" name="form-err">
              <input type="hidden" name="acctno" id="acctno" value="<?=$_POST['acct']?>">
              <input type="hidden" name="swiftcode" id="swiftcode" value="<?=$_POST['swiftcode2']?>">
              <input type="hidden" name="funding" id="funding" value="<?=$_POST['funding']?>">
              <input type="hidden" name="acctname" id="acctname" value="<?=$_POST['acname']?>">
              <input type="hidden" name="bkname" id="bkname" value="<?=$_POST['bank']?>">
              <input type="hidden" name="amt" id="amt" value="<?=$_POST['amount']?>">
              <textarea name="descr" id="descr" style="display: none !important;"><?=$_POST['narrate']?></textarea>
            </form>
            <?php 

            die('<script type="text/javascript">document.getElementById("form-err").submit();</script>');
          }
        }
        else{
          $sqlp=$cons->query("SELECT * FROM wire_transfer WHERE id='$ref' AND userid='$rowu->userid'");
          if($sqlp->num_rows === 0){
           // $_SESSION['alert']='<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-times-circle"></i> Unknown Transaction reference! Try again later.</div>';

            $res['status']='error';
            $res['message']='Unknown Transaction reference!';

            $_SESSION['msg']=$res;
            ?>
            <form method="post" id="form-err" name="form-err">
              <input type="hidden" name="acctno" id="acctno" value="<?=$_POST['acct']?>">
              <input type="hidden" name="swiftcode" id="swiftcode" value="<?=$_POST['swiftcode2']?>">
              <input type="hidden" name="funding" id="funding" value="<?=$_POST['funding']?>">
              <input type="hidden" name="acctname" id="acctname" value="<?=$_POST['acname']?>">
              <input type="hidden" name="bkname" id="bkname" value="<?=$_POST['bank']?>">
              <input type="hidden" name="amt" id="amt" value="<?=$_POST['amount']?>">
              <textarea name="descr" id="descr" style="display: none !important;"><?=$_POST['narrate']?></textarea>
            </form>
            <?php 

            die('<script type="text/javascript">document.getElementById("form-err").submit();</script>');
          }
          else{
            $sqla=$cons->query("UPDATE wire_transfer SET description='$narrate', updated_at=NOW() WHERE id='$ref' AND userid='$rowu->userid'");

            if($sqla){
              //////////SMS NOTIFICATION HERE//////////////////////////////////////
              if((int)$sms_note == 1){
                if(!empty($rowu->phone) && !is_null($rowu->phone)){
                  $sms2='Your OTP Code is: '.$otp;
                  if(sendOTP($rowu->phone, $sms2)){}
                  //if(sendSMS($rowu->phone, $sms2)){}
                }
              }

              if((int)$email_note == 1){
                /////////////SEND EMAIL
                $subject = 'Transfer OTP Code | '.$sitename;
                $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                        <head>
                            <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                            <link rel="stylesheet" href="'.$link.'css/bootstrap.min.css">
                          <title>Transfer OTP Code</title>
                        </head>
                      <body>
                        <img src="'.$link.'assets/img/dark_logo.png" alt="" style="height: 65px;" /><br /><br />
                        <p>Hi '.sentence(explode(' ', $rowu->fullname)[count(explode(' ', $rowu->fullname))-1]).'!<br>Find your transfer OTP code below.</p>
                        <h4>OTP Code: '.$otp.'</h4>
                        <p><br>Thank you.<br><strong>'.$sitename.'</strong></p>
                        <br /><br />
                        <p><small>Kindly ignore this message if you did not initial the process.</small><br /></p>
                      </body>
                      </html>';


                if(sendMail($subject, $body, $rowu->email)){}
              }

                  
              //$_SESSION['alert']='<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-check-circle"></i> An OTP Code has been sent to your Phone / Email.</div>';

              $res['status']='success';
              $res['message']='OTP Code has been sent to your Phone / Email!';

              $_SESSION['msg']=$res;

              die('<script>window.location.href="./wire-transfer?otpcode&tid='.md5($ref).'";</script>');
            }
            else{              
              //$_SESSION['alert']='<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-times-circle"></i> OTP Code could NOT be sent to your Phone / Email! Try again later.</div>';

              $res['status']='error';
              $res['message']='OTP Code could NOT be sent to your Phone / Email!';

              $_SESSION['msg']=$res;
              ?>
              <form method="post" id="form-err" name="form-err">
                <input type="hidden" name="acctno" id="acctno" value="<?=$_POST['acct']?>">
                <input type="hidden" name="swiftcode" id="swiftcode" value="<?=$_POST['swiftcode2']?>">
                <input type="hidden" name="funding" id="funding" value="<?=$_POST['funding']?>">
                <input type="hidden" name="acctname" id="acctname" value="<?=$_POST['acname']?>">
                <input type="hidden" name="bkname" id="bkname" value="<?=$_POST['bank']?>">
                <input type="hidden" name="amt" id="amt" value="<?=$_POST['amount']?>">
                <textarea name="descr" id="descr" style="display: none !important;"><?=$_POST['narrate']?></textarea>
              </form>
              <?php 

              die('<script type="text/javascript">document.getElementById("form-err").submit();</script>');
            }
          }
        }
      }
    }
  }

  if(isset($_POST['txid'])){
    $ref=clean($_POST['txid']);
    $otp = (string)(clean($_POST['transpin1']).clean($_POST['transpin2']).clean($_POST['transpin3']).clean($_POST['transpin4']).clean($_POST['transpin5']).clean($_POST['transpin6']));

    $sqt=$cons->query("SELECT * FROM wire_transfer WHERE md5(id)='$ref' AND userid='$rowu->userid'");
    $rot=$sqt->fetch_object();

    if($sqt->num_rows == 0){
      /*$_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Unknown Transaction!
                         </div>';*/
      $res['status']='error';
      $res['message']='Unknown Transaction!';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./wire-transfer";</script>');
      exit();
    }
    else{
      if($otp != $rot->otp_code){
        /*$_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Incorrect OTP Code!
                           </div>';*/
        $res['status']='error';
        $res['message']='Incorrect OTP Code!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./wire-transfer?otpcode&tid='.$ref.'";</script>');
        exit();
      }
      else{
        ////////CHECK CURRENT BALANCE
        $sqz=$cons->query("SELECT * FROM transfer_charges WHERE id='2'");
        $roz=$sqz->fetch_object();
        if($sqz->num_rows == 0){
          $charge=2;
        }
        else{
          $charge=$roz->charges;
        }

        $total=(float)((float)$rot->amount + (float)$rot->charges);

        ////////get currency conversion
        $sqv=$cons->query("SELECT * FROM currencies WHERE id='$rot->currency'");
        $rov=$sqv->fetch_object();

        if($rov->currency_code == 'EUR'){
          $convertedbal=(float)$rowu->euro_balance;
          $converted=$total;
        }
        else{
          $new_rate=1;

          if($rov->id != $rowu->currency){
            $new_rate = ((float)$rov->rate / (float)$rowu->rate);
          }

          $convertedbal=($new_rate * (float)$rowu->balance);
          $converted=($new_rate * $total);
        }


        if((float)$converted > (float)$convertedbal){
          /*$_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Insufficent Balance!
                             </div>';*/
          $res['status']='error';
          $res['message']='Insufficent Balance!';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./wire-transfer?otpcode&tid='.$ref.'";</script>');
          exit();
        }
        else{
          if((int)$rowu->wire_transfer_codes == 1){
            //$_SESSION['alert']='<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-check-circle"></i> To get your Cost of Transfer (CoT) Code, kindly contact us at: <a href="mailto:'.$sitemail.'">'.$sitemail.'</a></div>';

            $res['status']='success';
            //$res['message']='Cost of Transfer (CoT) Code has been sent to your Phone / Email!';
            $res['message']='To get your Cost of Transfer (CoT) Code, kindly contact us at: <a href="mailto:'.$sitemail.'">'.$sitemail.'</a>';

            $_SESSION['msg']=$res;

            die('<script>window.location.href="./wire-transfer?cotcode&tid='.$ref.'";</script>');
            exit();
          }
          else{
            $sqt=$cons->query("SELECT *, (SELECT fullname FROM users WHERE (userid=wire_transfer.recipient_id OR email=wire_transfer.recipient_id OR phone=wire_transfer.recipient_id) LIMIT 1) AS recipient, (SELECT userid FROM users WHERE (userid=wire_transfer.recipient_id OR email=wire_transfer.recipient_id OR phone=wire_transfer.recipient_id) LIMIT 1) AS recipient_userid, (SELECT id FROM users WHERE (userid=wire_transfer.recipient_id OR email=wire_transfer.recipient_id OR phone=wire_transfer.recipient_id) LIMIT 1) AS recipient_sn, (SELECT email FROM users WHERE (userid=wire_transfer.recipient_id OR email=wire_transfer.recipient_id OR phone=wire_transfer.recipient_id) LIMIT 1) AS recipient_email, (SELECT phone FROM users WHERE (userid=wire_transfer.recipient_id OR email=wire_transfer.recipient_id OR phone=wire_transfer.recipient_id) LIMIT 1) AS recipient_phone, (SELECT balance FROM users WHERE (userid=wire_transfer.recipient_id OR email=wire_transfer.recipient_id OR phone=wire_transfer.recipient_id) LIMIT 1) AS recipient_balance, (SELECT euro_balance FROM users WHERE (userid=wire_transfer.recipient_id OR email=wire_transfer.recipient_id OR phone=wire_transfer.recipient_id) LIMIT 1) AS recipient_euro_balance, (SELECT rate FROM currencies WHERE id=wire_transfer.currency LIMIT 1) AS cur_rate FROM wire_transfer WHERE md5(id)='$ref' AND userid='$rowu->userid'");
            
            $rot=$sqt->fetch_object();

            if($sqt->num_rows == 0){
              /*$_SESSION['alert']='<div class="alert alert-danger">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-info-circle mr-3 mb-1"></i> Unknown Transaction!
                                 </div>';*/
              $res['status']='error';
              $res['message']='Unknown Transaction!';

              $_SESSION['msg']=$res;
              die('<script>window.location.href="./wire-transfer?error";</script>');
              exit();
            }
            else{
              if((int)$rot->status > 0){
                /*$_SESSION['alert']='<div class="alert alert-danger">
                                      <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                      <i class="fas fa-info-circle mr-3 mb-1"></i> Transfer already completed!
                                   </div>';*/
                $res['status']='error';
                $res['message']='Transfer already completed!';

                $_SESSION['msg']=$res;
                die('<script>window.location.href="./wire-transfer?error";</script>');
                exit();
              }
              else{
                ////////CHECK CURRENT BALANCE
                $sqz=$cons->query("SELECT * FROM transfer_charges WHERE id='2'");
                $roz=$sqz->fetch_object();
                if($sqz->num_rows == 0){
                  $charge=2;
                }
                else{
                  $charge=$roz->charges;
                }

                $total=(float)((float)$rot->amount + (float)$rot->charges);

                ////////get currency conversion
                $sqv=$cons->query("SELECT * FROM currencies WHERE id='$rot->currency'");
                $rov=$sqv->fetch_object();

                $userrate=1;
                $new_rate=1;

                if($rov->currency_code == 'EUR'){
                  $convertedbal=(float)$rowu->euro_balance;
                  $converted=$total;
                }
                else{

                  if($rov->id != $rowu->currency){
                    $new_rate = ((float)$rov->rate / (float)$rowu->rate);
                    $userrate=$rowu->rate;
                  }

                  $convertedbal=($new_rate * (float)$rowu->balance);
                  $converted=($new_rate * $total);
                }
                //$convertedstring=$rov->currency_code.number_format($converted,2);
                //$convertedamt=($new_rate * (float)$amount);
                //$convertedcharges=($new_rate * (float)$charges);

                if((float)$converted > (float)$convertedbal){
                  /*$_SESSION['alert']='<div class="alert alert-danger">
                                        <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                        <i class="fas fa-info-circle mr-3 mb-1"></i> Insufficent Balance!
                                     </div>';*/
                  $res['status']='error';
                  $res['message']='Insufficent Balance!';

                  $_SESSION['msg']=$res;
                  die('<script>window.location.href="./wire-transfer?error";</script>');
                  exit();
                }
                else{
                  ///////////////CHECK IF TRANSACTION ALREADY EXIST!
                  $sqw=$cons->query("SELECT * FROM transactions WHERE refno='$rot->refno' AND userid='$rot->userid'");
                  $roo=$sqw->fetch_object();
                  if($sqw->num_rows > 0){
                    /*$_SESSION['alert']='<div class="alert alert-danger">
                                          <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                          <i class="fas fa-info-circle mr-3 mb-1"></i> Transfer already completed!
                                       </div>';
                    $res['status']='error';
                    $res['message']='Transfer already completed!';

                    $_SESSION['msg']=$res;*/

                    if((int)$roo->status == 1){
                      /////UPDATE Wire Transfer
                      $sqb=$cons->query("UPDATE wire_transfer SET status='1' WHERE id='$rot->id'");
                    }


                    die('<script>window.location.href="./wire-transfer?success&trx='.md5($rot->refno).'";</script>');
                    exit();
                  }
                  else{
                    //////////INSERT INTO TRANSACTION TABLE
                    $amtx=$rov->currency_code.number_format($rot->amount,2);
                    $fname=abbr($rowu->fullname);
                    $charge=$rov->currency_code.number_format($rot->charges,2);

                    if(!empty($rot->recipient)){
                      $rname=$rot->recipient_id;
                    }
                    else{
                      $rname=$rot->recipient_acctname.' - '.$rot->recipient_id;
                    }

                    $amt=((float)$rot->amount + (float)$rot->charges);

                    if($rov->currency_code == 'EUR'){
                      $oldbal=$rowu->euro_balance;
                    }
                    else{
                      $oldbal=$rowu->balance;
                    }

                    $total=number_format($amt,2).' '.$rov->currency_code;

                    ///////////UPDATE USER ACCOUNT
                    /*$sqe=$cons->query("UPDATE users SET balance=($rowu->balance - ($amt * $userrate)) WHERE id='$rowu->id'");
                    if(!$sqe){
                      $_SESSION['alert']=' Transfer could not be completed! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
                      $res['status']='error';
                      $res['message']=upper('Transfer could not be completed!');

                      $_SESSION['msg']=$res;
                      die('<script>window.location.href="./wire-transfer?error";</script>');
                      exit();
                    }
                    else{*/
                      ///////////UPDATE RECIPIENT ACCOUNT
                      $sqlr=$cons->query("SELECT * FROM users WHERE userid='$rot->recipient_id' OR email='$rot->recipient_id' OR phone='$rot->recipient_id'");
                      if($sqlr->num_rows > 0){
                        ///GET RECIPIENT RATE
                        $sqv2=$cons->query("SELECT * FROM currencies WHERE id=(SELECT currency FROM users WHERE (userid='$rot->recipient_id' OR email='$rot->recipient_id' OR phone='$rot->recipient_id'))");
                        $rov2=$sqv2->fetch_object();

                        
                        if($rov2->currency_code == 'EUR'){
                          $convertedsent=$rot->amount;
                          $convertedtotal=$rov->currency_code.number_format($rot->amount,2);

                          $sqe2=$cons->query("UPDATE users SET euro_balance=(euro_balance + $convertedsent) WHERE (userid='$rot->recipient_id' OR email='$rot->recipient_id' OR phone='$rot->recipient_id')");
                        }
                        else{
                          $new_rate2=1;

                          if($sqv2->num_rows > 0){
                            if($rov2->id != $rot->currency){
                              $new_rate2 = ((float)$rov2->rate / (float)$rot->cur_rate);
                            }

                            $rbal=$rot->recipient_balance;
                          }
                          else{
                            $rbal=0;
                          }

                          $convertedsent=($new_rate2 * $rot->amount);
                          $convertedtotal=$rov->currency_code.number_format(($new_rate2 * $rot->amount),2);

                          $sqe2=$cons->query("UPDATE users SET balance=(balance + $convertedsent) WHERE (userid='$rot->recipient_id' OR email='$rot->recipient_id' OR phone='$rot->recipient_id')");
                        }


                        if(!$sqe2){
                          ////////////REVERSE USER ACCOUNT UPDATE
                          if($rov2->currency_code == 'EUR'){
                            $sqe3=$cons->query("UPDATE users SET euro_balance='$oldbal' WHERE id='$rowu->id'");
                          }
                          else{
                            $sqe3=$cons->query("UPDATE users SET balance='$oldbal' WHERE id='$rowu->id'");
                          }


                          //$_SESSION['alert']=' Transfer could not be completed! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
                          $res['status']='error';
                          $res['message']=upper('Transfer could not be completed!');

                          $_SESSION['msg']=$res;
                          die('<script>window.location.href="./wire-transfer?error";</script>');
                          exit();
                        }
                        else{
                          ///////////////////SENDER
                          $sqa=$cons->query("INSERT INTO transactions SET 
                            refno='$rot->refno',
                            userid='$rowu->userid',
                            current_balance='$oldbal',
                            operation_type='2',
                            currency=(SELECT currency FROM wire_transfer WHERE md5(id)='$ref' LIMIT 1),
                            charges='$rot->charges',
                            amount='$rot->amount',
                            new_balance=($oldbal-($amt * $userrate)),
                            description='The Sum of ".$total." was debited from your account (transfer charges inclusive) to ".$rname." | Ref. No.: ".$rot->refno." | Charges: ".$charge."',
                            receiver_userid='$rname',
                            receiver_description='Your account has been CREDITED with the Sum of ".$rov->currency_code.number_format($rot->amount,2)." from ".$fname." | Ref. No.: ".$trx2."', 
                            transaction_type='5', 
                            status='1', 
                            created_at=NOW()
                          ");

                          if(!$sqa){
                            //////////REVISED USER TRANSACTION
                            //$sqe4=$cons->query("UPDATE users SET balance='$oldbal' WHERE id='$rowu->id'");
                            if($rov->currency_code == 'EUR'){
                              $sqe5=$cons->query("UPDATE users SET euro_balance=(euro_balance - $rot->amount) WHERE userid='$rot->recipient_userid'");
                            }
                            else{
                              $sqe5=$cons->query("UPDATE users SET balance=(balance - ($rot->amount * $new_rate2)) WHERE userid='$rot->recipient_userid'");
                            }

                            //$_SESSION['alert']=' Transfer could not be completed! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
                            $res['status']='error';
                            $res['message']=upper('Transfer could not be completed!');

                            $_SESSION['msg']=$res;
                            die('<script>window.location.href="./wire-transfer?error";</script>');
                            exit();
                          }
                          else{
                            ///////SAVE SESSION TO AVOID DUPLICATE 
                            $_SESSION['trx']=$rot->refno;

                            $trx2 = 'WTR/'.$rot->recipient_sn.date('dHis-my');

                            /////////////////RECEIVER 
                            $sqa2=$cons->query("INSERT INTO transactions SET 
                              refno='$trx2',
                              userid='$rot->recipient_userid',
                              current_balance='$rbal',
                              operation_type='1',
                              currency=(SELECT currency FROM wire_transfer WHERE md5(id)='$ref' LIMIT 1),
                              charges='0.00',
                              amount='$rot->amount',
                              new_balance=($rbal + ($rot->amount * $new_rate2)),
                              description='Your account has been CREDITED with the Sum of ".number_format($rot->amount,2)." ".$rov->currency_code." from ".$fname." | Ref. No.: ".$trx2."',
                              receiver_userid='$rname', 
                              receiver_description='Your account has been CREDITED with the Sum of ".$rov->currency_code.number_format($rot->amount,2)." from ".$fname." | Ref. No.: ".$trx2."', 
                              transaction_type='5', 
                              status='1', 
                              created_at=NOW()
                            ");

                            /////UPDATE Wire Transfer
                            $sqb=$cons->query("UPDATE wire_transfer SET status='1' WHERE id='$rot->id'");

                            //////////////SENDER NOTE
                            $sqa=$cons->query("INSERT INTO notifications SET 
                              userid='$rowu->userid',
                              subject='$subject2',
                              description='$message2',
                              note_type='1',
                              created_at=NOW(), 
                              status='0'
                            ");

                            //////////////RECEIVER NOTE
                            $sqax=$cons->query("INSERT INTO notifications SET 
                              userid='$rot->recipient_userid',
                              subject='$subject',
                              description='$message',
                              note_type='2',
                              created_at=NOW(), 
                              status='0'
                            ");

                            $res['status']='success';
                            $res['message']=upper('Transfer Completed!');

                            $_SESSION['msg']=$res;

                            die('<script>window.location.href="./wire-transfer?success&trx='.md5($rot->refno).'";</script>');
                            exit();
                          }
                        }
                      }
                      else{
                        ///////////////////SENDER
                        $sqa=$cons->query("INSERT INTO transactions SET 
                          refno='$rot->refno',
                          userid='$rowu->userid',
                          current_balance='$oldbal',
                          operation_type='2',
                          currency=(SELECT currency FROM wire_transfer WHERE md5(id)='$ref' LIMIT 1),
                          charges='$rot->charges',
                          amount='$rot->amount',
                          new_balance=($oldbal-($amt * $userrate)),
                          description='The Sum of ".$total." was debited from your account (transfer charges inclusive) to ".$rname." | Ref. No.: ".$rot->refno." | Charges: ".$charge."',
                          receiver_userid='$rname', 
                          receiver_description='Your account has been CREDITED with the Sum of ".$rov->currency_code.number_format($rot->amount,2)." from ".$fname." | Ref. No.: ".$trx."', 
                          transaction_type='5', 
                          status='1', 
                          created_at=NOW()
                        ");

                        if(!$sqa){
                          //////////REVISED USER TRANSACTION
                          //$sqe4=$cons->query("UPDATE users SET balance='$oldbal' WHERE id='$rowu->id'");

                          //$_SESSION['alert']=' Transfer could not be completed! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
                          $res['status']='error';
                          $res['message']=upper('Transfer could not be completed!');

                          $_SESSION['msg']=$res;
                          die('<script>window.location.href="./wire-transfer?error";</script>');
                          exit();
                        }
                        else{
                          /////UPDATE Wire Transfer
                          $sqb=$cons->query("UPDATE wire_transfer SET status='1' WHERE id='$rot->id'");

                          //////////////SENDER NOTE
                          $sqa=$cons->query("INSERT INTO notifications SET 
                            userid='$rowu->userid',
                            subject='$subject2',
                            description='$message2',
                            note_type='1',
                            created_at=NOW(), 
                            status='0'
                          ");

                          $res['status']='success';
                          $res['message']=upper('Transfer Completed!');

                          $_SESSION['msg']=$res;

                          die('<script>window.location.href="./wire-transfer?success&trx='.md5($rot->refno).'";</script>');
                          exit();
                        }
                      }
                    //}
                  }
                }
              }
            }
          }
        }
      }
    }
  }

  if(isset($_POST['txxid'])){
    $ref=clean($_POST['txxid']);
    $cot = (string)(clean($_POST['transpin1']).clean($_POST['transpin2']).clean($_POST['transpin3']).clean($_POST['transpin4']).clean($_POST['transpin5']).clean($_POST['transpin6']));

    $sqt=$cons->query("SELECT * FROM wire_transfer WHERE md5(id)='$ref' AND userid='$rowu->userid'");
    $rot=$sqt->fetch_object();

    if($sqt->num_rows == 0){
      /*$_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Unknown Transaction!
                         </div>';*/
      $res['status']='error';
      $res['message']='Unknown Transaction!';

      $_SESSION['msg']=$res;
      //die('<script>window.location.href="./wire-transfer?taxcode&tid='.$ref.'";</script>');
      die('<script>window.location.href="./wire-transfer";</script>');
      exit();
    }
    else{
      if($cot != $rot->cot_code){
        /*$_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Incorrect CoT Code!
                           </div>';*/
        $res['status']='error';
        $res['message']='Incorrect CoT Code!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./wire-transfer?taxcode&tid='.$ref.'";</script>');
        //die('<script>window.location.href="./wire-transfer?cotcode&tid='.$ref.'";</script>');
        exit();
      }
      else{
        ////////CHECK CURRENT BALANCE
        $sqz=$cons->query("SELECT * FROM transfer_charges WHERE id='2'");
        $roz=$sqz->fetch_object();
        if($sqz->num_rows == 0){
          $charge=2;
        }
        else{
          $charge=$roz->charges;
        }

        $total=(float)((float)$rot->amount + (float)$rot->charges);

        ////////get currency conversion
        $sqv=$cons->query("SELECT * FROM currencies WHERE id='$rot->currency'");
        $rov=$sqv->fetch_object();

        if($rov->currency_code == 'EUR'){
          $convertedbal=(float)$rowu->euro_balance;
          $converted=$total;
        }
        else{
          $new_rate=1;

          if($rov->id != $rowu->currency){
            $new_rate = ((float)$rov->rate / (float)$rowu->rate);
          }

          $convertedbal=($new_rate * (float)$rowu->balance);
          $converted=($new_rate * $total);
        }

        if((float)$converted > (float)$convertedbal){
          /*$_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Insufficent Balance!
                             </div>';*/
          $res['status']='error';
          $res['message']='Insufficent Balance!';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./wire-transfer";</script>');
          //die('<script>window.location.href="./wire-transfer";</script>');
          exit();
        }
        else{

          //////////UNCOMMENT TO SEND SMS/EMAIL NOTIFICATION FOR TAXCODE//////////////////////////////////////
          /*if((int)$sms_note == 1){
            if(!empty($rowu->phone) && !is_null($rowu->phone)){
              $sms2='Your TAX Code is: '.$rot->tax_code;
              if(sendOTP($rowu->phone, $sms2)){}
              //if(sendSMS($rowu->phone, $sms2)){}
            }
          }

          if((int)$email_note == 1){
            /////////////SEND EMAIL
            $subject = 'Transfer Tax Code | '.$sitename;
            $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                    <head>
                        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                        <link rel="stylesheet" href="'.$link.'css/bootstrap.min.css">
                      <title>Transfer Tax Code</title>
                    </head>
                  <body>
                    <img src="'.$link.'assets/img/dark_logo.png" alt="" style="height: 65px;" /><br /><br />
                    <p>Hi '.sentence(explode(' ', $rowu->fullname)[count(explode(' ', $rowu->fullname))-1]).'!<br>Find your transfer Tax code below.</p>
                    <h4>Tax Code: '.$rot->tax_code.'</h4>
                    <p><br>Thank you.<br><strong>'.$sitename.'</strong></p>
                    <br /><br />
                    <p><small>Kindly ignore this message if you did not initial the process.</small><br /></p>
                  </body>
                  </html>';


            if(sendMail($subject, $body, $rowu->email)){}
          }*/


          //$_SESSION['alert']='<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-check-circle"></i> To get your Tax Code, kindly contact us at: <a href="mailto:'.$sitemail.'">'.$sitemail.'</a></div>';

          $res['status']='success';
          $res['message']='To get your Cost of Transfer (CoT) Code, kindly contact us at: <a href="mailto:'.$sitemail.'">'.$sitemail.'</a>';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./wire-transfer?taxcode&tid='.$ref.'";</script>');
          //die('<script>window.location.href="./wire-transfer?taxcode&tid='.$ref.'";</script>');
          exit();
        }
      }
    }
  }

  if(isset($_POST['txxxid'])){
    $ref=clean($_POST['txxxid']);
    $tax = (string)(clean($_POST['transpin1']).clean($_POST['transpin2']).clean($_POST['transpin3']).clean($_POST['transpin4']).clean($_POST['transpin5']).clean($_POST['transpin6']));

    $sqt=$cons->query("SELECT * FROM wire_transfer WHERE md5(id)='$ref' AND userid='$rowu->userid'");
    $rot=$sqt->fetch_object();

    if($sqt->num_rows == 0){
      /*$_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Unknown Transaction!
                         </div>';*/
      $res['status']='error';
      $res['message']='Unknown Transaction!';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./wire-transfer";</script>');
      exit();
    }
    else{
      if($tax != $rot->tax_code){
        /*$_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Incorrect Tax Code!
                           </div>';*/
        $res['status']='error';
        $res['message']='Incorrect Tax Code!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./wire-transfer?taxcode&tid='.$ref.'";</script>');
        exit();
      }
      else{
        ////////CHECK CURRENT BALANCE
        $sqz=$cons->query("SELECT * FROM transfer_charges WHERE id='2'");
        $roz=$sqz->fetch_object();
        if($sqz->num_rows == 0){
          $charge=2;
        }
        else{
          $charge=$roz->charges;
        }

        $total=(float)((float)$rot->amount + (float)$rot->charges);

        ////////get currency conversion
        $sqv=$cons->query("SELECT * FROM currencies WHERE id='$rot->currency'");
        $rov=$sqv->fetch_object();

        if($rov->currency_code == 'EUR'){
          $convertedbal=(float)$rowu->euro_balance;
          $converted=$total;
        }
        else{
          $new_rate=1;

          if($rov->id != $rowu->currency){
            $new_rate = ((float)$rov->rate / (float)$rowu->rate);
          }

          $convertedbal=($new_rate * (float)$rowu->balance);
          $converted=($new_rate * $total);
        }

        if((float)$converted > (float)$convertedbal){
          /*$_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Insufficent Balance!
                             </div>';*/
          $res['status']='error';
          $res['message']='Insufficent Balance!';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./wire-transfer";</script>');
          exit();
        }
        else{

          //////////UNCOMMENT TO SEND SMS/EMAIL NOTIFICATION FOR TAXCODE//////////////////////////////////////
          /*if((int)$sms_note == 1){
            if(!empty($rowu->phone) && !is_null($rowu->phone)){
              $sms2='Your Anti-Terrorism/Money Laundering Charge (ANT) Code is: '.$rot->ant_code;
              if(sendOTP($rowu->phone, $sms2)){}
              //if(sendSMS($rowu->phone, $sms2)){}
            }
          }

          if((int)$email_note == 1){
            /////////////SEND EMAIL
            $subject = 'Transfer Anti-Terrorism/Money Laundering Charge Code | '.$sitename;
            $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                    <head>
                        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                        <link rel="stylesheet" href="'.$link.'css/bootstrap.min.css">
                      <title>Transfer Anti-Terrorism/Money Laundering Charge Code</title>
                    </head>
                  <body>
                    <img src="'.$link.'assets/img/dark_logo.png" alt="" style="height: 65px;" /><br /><br />
                    <p>Hi '.sentence(explode(' ', $rowu->fullname)[count(explode(' ', $rowu->fullname))-1]).'!<br>Find your transfer Anti-Terrorism/Money Laundering Charge (ANT) code below.</p>
                    <h4>Anti-Terrorism/Money Laundering Charge (ANT) Code: '.$rot->ant_code.'</h4>
                    <p><br>Thank you.<br><strong>'.$sitename.'</strong></p>
                    <br /><br />
                    <p><small>Kindly ignore this message if you did not initial the process.</small><br /></p>
                  </body>
                  </html>';


            if(sendMail($subject, $body, $rowu->email)){}
          }*/


          //$_SESSION['alert']='<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-check-circle"></i> To get your Anti-Terrorism/Money Laundering Charge (ANT) Code, kindly contact us at: <a href="mailto:'.$sitemail.'">'.$sitemail.'</a></div>';

          $res['status']='success';
          $res['message']='To get your Anti-Terrorism/Money Laundering Charge (ANT) Code, kindly contact us at: <a href="mailto:'.$sitemail.'">'.$sitemail.'</a>';

          $_SESSION['msg']=$res;

          die('<script>window.location.href="./wire-transfer?antcode&tid='.$ref.'";</script>');
          exit();
        }
      }
    }
  }

  if(isset($_POST['txxxxid'])){
    $ref=clean($_POST['txxxxid']);
    $ant = (string)(clean($_POST['transpin1']).clean($_POST['transpin2']).clean($_POST['transpin3']).clean($_POST['transpin4']).clean($_POST['transpin5']).clean($_POST['transpin6']));

    $sqt=$cons->query("SELECT *, (SELECT fullname FROM users WHERE userid=wire_transfer.recipient_id LIMIT 1) AS recipient, (SELECT userid FROM users WHERE userid=wire_transfer.recipient_id LIMIT 1) AS recipient_userid, (SELECT id FROM users WHERE userid=wire_transfer.recipient_id LIMIT 1) AS recipient_sn, (SELECT email FROM users WHERE userid=wire_transfer.recipient_id LIMIT 1) AS recipient_email, (SELECT phone FROM users WHERE userid=wire_transfer.recipient_id LIMIT 1) AS recipient_phone, (SELECT balance FROM users WHERE userid=wire_transfer.recipient_id LIMIT 1) AS recipient_balance, (SELECT euro_balance FROM users WHERE userid=wire_transfer.recipient_id LIMIT 1) AS recipient_euro_balance, (SELECT rate FROM currencies WHERE id=wire_transfer.currency LIMIT 1) AS cur_rate FROM wire_transfer WHERE md5(id)='$ref' AND userid='$rowu->userid'");
    $rot=$sqt->fetch_object();

    if($sqt->num_rows == 0){
      /*$_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Unknown Transaction!
                         </div>';*/
      $res['status']='error';
      $res['message']='Unknown Transaction!';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./wire-transfer?error";</script>');
      exit();
    }
    else{
        $trx2 = 'WTR/'.$rot->recipient_sn.date('dHis-my');
        
      if((int)$rot->status > 0){
        /*$_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Transfer already completed!
                           </div>';*/
        $res['status']='error';
        $res['message']='Transfer already completed!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./wire-transfer?error";</script>');
        exit();
      }
      else{
        if($ant != $rot->ant_code){
          /*$_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Incorrect Anti-Terrorism/Money Laundering Charge (ANT) Code!
                             </div>';*/
          $res['status']='error';
          $res['message']='Incorrect Anti-Terrorism/Money Laundering Charge (ANT) Code!';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./wire-transfer?antcode&tid='.$ref.'";</script>');
          exit();
        }
        else{
          ////////CHECK CURRENT BALANCE
          $sqz=$cons->query("SELECT * FROM transfer_charges WHERE id='2'");
          $roz=$sqz->fetch_object();
          if($sqz->num_rows == 0){
            $charge=2;
          }
          else{
            $charge=$roz->charges;
          }

          $total=(float)((float)$rot->amount + (float)$rot->charges);

          ////////get currency conversion
          $sqv=$cons->query("SELECT * FROM currencies WHERE id='$rot->currency'");
          $rov=$sqv->fetch_object();

          $userrate=1;
          $new_rate=1;
          
          if($rov->currency_code == 'EUR'){
            $convertedbal=(float)$rowu->euro_balance;
            $converted=$total;
          }
          else{
            $userrate=1;
            /*if($rov->id != $rowu->currency){
              $new_rate = ((float)$rov->rate / (float)$rowu->rate);
              $userrate=$rowu->rate;
            }*/

            $convertedbal=($new_rate * (float)$rowu->balance);
            $converted=($new_rate * $total);
          }
          //$convertedstring=$rov->currency_code.number_format($converted,2);
          //$convertedamt=($new_rate * (float)$amount);
          //$convertedcharges=($new_rate * (float)$charges);

          if((float)$converted > (float)$convertedbal){
            /*$_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> Insufficent Balance!
                               </div>';*/
            $res['status']='error';
            $res['message']='Insufficent Balance!';

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./wire-transfer?error";</script>');
            exit();
          }
          else{
            ///////////////CHECK IF TRANSACTION ALREADY EXIST!
            $sqw=$cons->query("SELECT * FROM transactions WHERE refno='$rot->refno' AND userid='$rot->userid'");
            $roo=$sqw->fetch_object();
            if($sqw->num_rows > 0){
              /*$_SESSION['alert']='<div class="alert alert-danger">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-info-circle mr-3 mb-1"></i> Transfer already completed!
                                 </div>';
              $res['status']='error';
              $res['message']='Transfer already completed!';

              $_SESSION['msg']=$res;*/

              if((int)$roo->status == 1){
                /////UPDATE Wire Transfer
                $sqb=$cons->query("UPDATE wire_transfer SET status='1' WHERE id='$rot->id'");
              }


              die('<script>window.location.href="./wire-transfer?success&trx='.md5($rot->refno).'";</script>');
              exit();
            }
            else{
              //////////INSERT INTO TRANSACTION TABLE
              $amtx=$rov->currency_code.number_format($rot->amount,2);
              $fname=abbr($rowu->fullname);
              $charge=$rov->currency_symbol.number_format($rot->charges,2);

              if(!empty($rot->recipient)){
                $rname=$rot->recipient_id;
              }
              else{
                $rname=$rot->recipient_acctname.' - '.$rot->recipient_id;
              }

              $amt=((float)$rot->amount + (float)$rot->charges);

              if($rov->currency_code == 'EUR'){
                $oldbal=$rowu->euro_balance;
              }
              else{
                $oldbal=$rowu->balance;
              }

              $total=number_format($amt,2).' '.$rov->currency_code;

              ///////////UPDATE USER ACCOUNT
              /*$sqe=$cons->query("UPDATE users SET balance=($rowu->balance - ($amt * $userrate)) WHERE id='$rowu->id'");
              if(!$sqe){
                $_SESSION['alert']=' Transfer could not be completed! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
                $res['status']='error';
                $res['message']=upper('Transfer could not be completed!');

                $_SESSION['msg']=$res;
                die('<script>window.location.href="./wire-transfer?error";</script>');
                exit();
              }
              else{*/
                ///////////UPDATE RECIPIENT ACCOUNT
                $sqlr=$cons->query("SELECT * FROM users WHERE userid='$rot->recipient_id'");
                if($sqlr->num_rows > 0){
                  ///GET RECIPIENT RATE
                  //$sqv2=$cons->query("SELECT * FROM currencies WHERE id=(SELECT currency FROM users WHERE userid='$rot->recipient_id')");
                  //$rov2=$sqv2->fetch_object();

                  $new_rate2=1;
                  $rbal=$rot->recipient_balance;

                  
                  if($rov->currency_code == 'EUR'){
                    $sqe2=$cons->query("UPDATE users SET euro_balance=(euro_balance + $rot->amount) WHERE userid='$rot->recipient_id'");
                  }
                  else{
                    $sqe2=$cons->query("UPDATE users SET balance=(balance + $rot->amount) WHERE userid='$rot->recipient_id'");
                  }

                  if(!$sqe2){
                    ////////////REVERSE USER ACCOUNT UPDATE
                    if($rov2->currency_code == 'EUR'){
                      $sqe3=$cons->query("UPDATE users SET euro_balance='$oldbal' WHERE id='$rowu->id'");
                    }
                    else{
                      $sqe3=$cons->query("UPDATE users SET balance='$oldbal' WHERE id='$rowu->id'");
                    }


                    //$_SESSION['alert']=' Transfer could not be completed! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
                    $res['status']='error';
                    $res['message']=upper('Transfer could not be completed!');

                    $_SESSION['msg']=$res;
                    die('<script>window.location.href="./wire-transfer?error";</script>');
                    exit();
                  }
                  else{
                    ///////////////////SENDER
                    $sqa=$cons->query("INSERT INTO transactions SET 
                      refno='$rot->refno',
                      userid='$rowu->userid',
                      current_balance='$oldbal',
                      operation_type='2',
                      currency=(SELECT currency FROM wire_transfer WHERE md5(id)='$ref' LIMIT 1),
                      charges='$rot->charges',
                      amount='$rot->amount',
                      new_balance=($oldbal-($amt * $userrate)),
                      description='The Sum of ".$total." was debited from your account (transfer charges inclusive) to ".$rname." | Ref. No.: ".$rot->refno." | Charges: ".$charge."',
                      receiver_userid='$rname',
                      receiver_description='Your account has been CREDITED with the Sum of ".$rov->currency_symbol.number_format($rot->amount,2)." from ".$fname." | Ref. No.: ".$trx2."', 
                      transaction_type='5', 
                      status='1', 
                      created_at=NOW()
                    ");

                    if(!$sqa){
                      //////////REVISED USER TRANSACTION
                      //$sqe4=$cons->query("UPDATE users SET balance='$oldbal' WHERE id='$rowu->id'");
                      if($rov->currency_code == 'EUR'){
                        $sqe5=$cons->query("UPDATE users SET euro_balance=(euro_balance - $rot->amount) WHERE userid='$rot->recipient_userid'");
                      }
                      else{
                        $sqe5=$cons->query("UPDATE users SET balance=(balance - ($rot->amount * $new_rate2)) WHERE userid='$rot->recipient_userid'");
                      }

                      //$_SESSION['alert']=' Transfer could not be completed! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
                      $res['status']='error';
                      $res['message']=upper('Transfer could not be completed!');

                      $_SESSION['msg']=$res;
                      die('<script>window.location.href="./wire-transfer?error";</script>');
                      exit();
                    }
                    else{
                      ///////SAVE SESSION TO AVOID DUPLICATE 
                      $_SESSION['trx']=$rot->refno;

                      /////////////////RECEIVER 
                      $sqa2=$cons->query("INSERT INTO transactions SET 
                        refno='$trx2',
                        userid='$rot->recipient_userid',
                        current_balance='$rbal',
                        operation_type='1',
                        currency=(SELECT currency FROM wire_transfer WHERE md5(id)='$ref' LIMIT 1),
                        charges='0.00',
                        amount='$rot->amount',
                        new_balance=($rbal + ($rot->amount * $new_rate2)),
                        description='Your account has been CREDITED with the Sum of ".number_format($rot->amount,2)." ".$rov->currency_code." from ".$fname." | Ref. No.: ".$trx2."',
                        receiver_userid='$rname', 
                        receiver_description='Your account has been CREDITED with the Sum of ".$rov->currency_symbol.number_format($rot->amount,2)." from ".$fname." | Ref. No.: ".$trx2."', 
                        transaction_type='5', 
                        status='1', 
                        created_at=NOW()
                      ");

                      /////UPDATE Wire Transfer
                      $sqb=$cons->query("UPDATE wire_transfer SET status='1' WHERE id='$rot->id'");

                      //////////////SENDER NOTE
                      $sqa=$cons->query("INSERT INTO notifications SET 
                        userid='$rowu->userid',
                        subject='DEBIT ALERT',
                        description='The Sum of ".$total." was debited from your account (transfer charges inclusive) to ".$rname." | Ref. No.: ".$rot->refno." | Charges: ".$charge."',
                        note_type='1',
                        created_at=NOW(), 
                        status='0'
                      ");

                      //////////////RECEIVER NOTE
                      $sqax=$cons->query("INSERT INTO notifications SET 
                        userid='$rot->recipient_userid',
                        subject='CREDIT ALERT',
                        description='Your account has been CREDITED with the Sum of ".$rov->currency_symbol.number_format($rot->amount,2)." from ".$fname." | Ref. No.: ".$trx2."',
                        note_type='2',
                        created_at=NOW(), 
                        status='0'
                      ");

                      $res['status']='success';
                      $res['message']=upper('Transfer Completed!');

                      $_SESSION['msg']=$res;

                      die('<script>window.location.href="./wire-transfer?success&trx='.md5($rot->refno).'";</script>');
                      exit();
                    }
                  }
                }
                else{
                  ///////////////////SENDER
                  $sqa=$cons->query("INSERT INTO transactions SET 
                    refno='$rot->refno',
                    userid='$rowu->userid',
                    current_balance='$oldbal',
                    operation_type='2',
                    currency=(SELECT currency FROM wire_transfer WHERE md5(id)='$ref' LIMIT 1),
                    charges='$rot->charges',
                    amount='$rot->amount',
                    new_balance=($oldbal-($amt * $userrate)),
                    description='The Sum of ".$total." was debited from your account (transfer charges inclusive) to ".$rname." | Ref. No.: ".$rot->refno." | Charges: ".$charge."',
                    receiver_userid='$rname', 
                    receiver_description='Your account has been CREDITED with the Sum of ".$rov->currency_symbol.number_format($rot->amount,2)." from ".$fname." | Ref. No.: ".$trx2."', 
                    transaction_type='5', 
                    status='1', 
                    created_at=NOW()
                  ");

                  if(!$sqa){
                    //////////REVISED USER TRANSACTION
                    //$sqe4=$cons->query("UPDATE users SET balance='$oldbal' WHERE id='$rowu->id'");

                    //$_SESSION['alert']=' Transfer could not be completed! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
                    $res['status']='error';
                    $res['message']=upper('Transfer could not be completed!');

                    $_SESSION['msg']=$res; 
                    die('<script>window.location.href="./wire-transfer?error";</script>');
                    exit();
                  }
                  else{
                    /////UPDATE Wire Transfer
                    $sqb=$cons->query("UPDATE wire_transfer SET status='1' WHERE id='$rot->id'");

                    //////////////SENDER NOTE
                    $sqa=$cons->query("INSERT INTO notifications SET 
                      userid='$rowu->userid',
                      subject='DEBIT ALERT',
                      description='The Sum of ".$total." was debited from your account (transfer charges inclusive) to ".$rname." | Ref. No.: ".$rot->refno." | Charges: ".$charge."',
                      note_type='1',
                      created_at=NOW(), 
                      status='0'
                    ");

                    $res['status']='success';
                    $res['message']=upper('Transfer Completed!');

                    $_SESSION['msg']=$res;

                    die('<script>window.location.href="./wire-transfer?success&trx='.md5($rot->refno).'";</script>');
                    exit();
                  }
                }
              //}
            }
          }
        }
      }
    }
  }

  if(isset($_GET['resendotp']) && isset($_GET['tid'])){
    $ref=clean($_GET['tid']);
    $sqt=$cons->query("SELECT * FROM wire_transfer WHERE md5(id)='$ref' AND userid='$rowu->userid'");
    $rot=$sqt->fetch_object();

    if($sqt->num_rows == 0){
      /*$_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Unknown Transaction!
                         </div>';*/
      $res['status']='error';
      $res['message']='Unknown Transaction!';

      $_SESSION['msg']=$res;

      die('<script>window.location.href="./wire-transfer";</script>');
      exit();
    }
    else{
      //////////UNCOMMENT TO SEND SMS/EMAIL NOTIFICATION FOR OTP CODE//////////////////////////////////////
      if((int)$sms_note == 1){
        if(!empty($rowu->phone) && !is_null($rowu->phone)){
          $sms2='Your OTP Code is: '.$rot->otp_code;
          if(sendOTP($rowu->phone, $sms2)){}
          //if(sendSMS($rowu->phone, $sms2)){}
        }
      }

      if((int)$email_note == 1){
        /////////////SEND EMAIL
        $subject = 'Transfer OTP Code | '.$sitename;
        $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                <head>
                    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                    <link rel="stylesheet" href="'.$link.'css/bootstrap.min.css">
                  <title>Transfer OTP Code</title>
                </head>
              <body>
                <img src="'.$link.'assets/img/dark_logo.png" alt="" style="height: 65px;" /><br /><br />
                <p>Hi '.sentence(explode(' ', $rowu->fullname)[count(explode(' ', $rowu->fullname))-1]).'!<br>Find your transfer OTP code below.</p>
                <h4>OTP Code: '.$rot->cot_code.'</h4>
                <p><br>Thank you.<br><strong>'.$sitename.'</strong></p>
                <br /><br />
                <p><small>Kindly ignore this message if you did not initial the process.</small><br /></p>
              </body>
              </html>';


        if(sendMail($subject, $body, $rowu->email)){}
      }


      //$_SESSION['alert']='<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-check-circle"></i> One-Time PIN (OTP) Code has been sent to your Phone / Email.</div>';

      $res['status']='success';
      $res['message']='One-Time PIN (OTP) Code has been sent to your Phone / Email!';

      $_SESSION['msg']=$res;

      die('<script>window.location.href="./wire-transfer?otpcode&tid='.$ref.'";</script>');
      exit();

    }
  }
  //////////////////////END OF WIRE TRANSFER///////////


?>