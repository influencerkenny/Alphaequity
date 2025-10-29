<?php 
$res=array();
  if(isset($_POST['btnRemoveTransfer'])){
    $ref=clean($_POST['ref2']);

    if(!empty($paging)){
      $pgg='?pg='.explode('=', explode('&',clean($paging))[0])[1].'&';
    }
    else{
      $pgg='';
    }

    $sq=$cons->query("DELETE FROM mobile_banking WHERE id='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> Pending Transfer has been removed successfully!
                         </div>';
      $res['status']='success';
      $res['message']='Pending Transfer has been removed successfully';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./mobile-banking'.$pgg.'";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Pending Transfer could not be removed!
                         </div>';
                         
      $res['status']='error';
      $res['message']='Pending Transfer could not be removed';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./mobile-banking'.$pgg.'";</script>');
    }
  }


  if(isset($_POST['useridx'])){
    $ref=clean($_POST['refidx']);
    $userid=addslashes(trim($_POST['useridx']));
    /*$acctno=addslashes(trim($_POST['acct']));
    $bank=addslashes(trim($_POST['bank']));
    $acctname=addslashes(upper(trim($_POST['acname'])));*/
    $amount=(float)str_replace(array(' ', ','), '', trim($_POST['amount']));
    $narrate=addslashes(trim($_POST['narrate']));

    $pin = (string)(clean($_POST['transpin1']).clean($_POST['transpin2']).clean($_POST['transpin3']).clean($_POST['transpin4']));

    $pin = md5($pin);
    
    if($pin != $rowu->transfer_pin){
      ?>
      <form method="post" id="form-err" name="form-err">
        <input type="hidden" name="useridx" id="useridx" value="<?=$_POST['useridx']?>">
        <!-- <input type="hidden" name="acctno" id="acctno" value="<?=$_POST['acct']?>">
        <input type="hidden" name="acctname" id="acctname" value="<?=$_POST['acname']?>">
        <input type="hidden" name="bkname" id="bkname" value="<?=$_POST['bank']?>"> -->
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
          <input type="hidden" name="useridx" id="useridx" value="<?=$_POST['useridx']?>">
          <!-- <input type="hidden" name="acctno" id="acctno" value="<?=$_POST['acct']?>">
          <input type="hidden" name="acctname" id="acctname" value="<?=$_POST['acname']?>">
          <input type="hidden" name="bkname" id="bkname" value="<?=$_POST['bank']?>"> -->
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

        shuffle($pin2);
        $cot = $pin2[0].$pin2[1].$pin2[2].$pin2[3].$pin2[4].$pin2[5];

        shuffle($pin2);
        $tax = $pin2[0].$pin2[1].$pin2[2].$pin2[3].$pin2[4].$pin2[5];

        shuffle($pin2);
        $ant = $pin2[0].$pin2[1].$pin2[2].$pin2[3].$pin2[4].$pin2[5];

        if(empty($ref)){
          $refno=str_pad(date('YdiHms').$rowu->id, 24, '0', STR_PAD_LEFT);

          //recipient_bank='$bank', recipient_acctno='$acctno', recipient_acctname='$acctname',
          $sqla=$cons->query("INSERT INTO mobile_banking SET refno='$refno', userid='$rowu->userid', recipient_id='$userid', amount='$amount', description='$narrate', otp_code='$otp', cot_code='$cot', tax_code='$tax', ant_code='$ant', status='0', charges='$charges', created_at=NOW()");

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

            die('<script>window.location.href="./mobile-banking?otpcode&tid='.md5($tid).'";</script>');
          }
          else{              
            $_SESSION['alert']='<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-times-circle"></i> OTP Code could NOT be sent to your Phone / Email! Try again later.</div>';

            $res['status']='error';
            $res['message']='OTP Code could NOT be sent to your Phone / Email!';

            $_SESSION['msg']=$res;
            ?>
            <form method="post" id="form-err" name="form-err">
              <input type="hidden" name="useridx" id="useridx" value="<?=$_POST['useridx']?>">
              <!-- <input type="hidden" name="acctno" id="acctno" value="<?=$_POST['acct']?>">
              <input type="hidden" name="acctname" id="acctname" value="<?=$_POST['acname']?>">
              <input type="hidden" name="bkname" id="bkname" value="<?=$_POST['bank']?>"> -->
              <input type="hidden" name="amt" id="amt" value="<?=$_POST['amount']?>">
              <textarea name="descr" id="descr" style="display: none !important;"><?=$_POST['narrate']?></textarea>
            </form>
            <?php 

            die('<script type="text/javascript">document.getElementById("form-err").submit();</script>');
          }
        }
        else{
          $sqlp=$cons->query("SELECT * FROM mobile_banking WHERE id='$ref' AND userid='$rowu->userid'");
          if($sqlp->num_rows === 0){
            $_SESSION['alert']='<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-times-circle"></i> Unknown Transaction reference! Try again later.</div>';

            $res['status']='error';
            $res['message']='Unknown Transaction reference!';

            $_SESSION['msg']=$res;
            ?>
            <form method="post" id="form-err" name="form-err">
              <input type="hidden" name="useridx" id="useridx" value="<?=$_POST['useridx']?>">
              <!-- <input type="hidden" name="acctno" id="acctno" value="<?=$_POST['acct']?>">
              <input type="hidden" name="acctname" id="acctname" value="<?=$_POST['acname']?>">
              <input type="hidden" name="bkname" id="bkname" value="<?=$_POST['bank']?>"> -->
              <input type="hidden" name="amt" id="amt" value="<?=$_POST['amount']?>">
              <textarea name="descr" id="descr" style="display: none !important;"><?=$_POST['narrate']?></textarea>
            </form>
            <?php 

            die('<script type="text/javascript">document.getElementById("form-err").submit();</script>');
          }
          else{
            $sqla=$cons->query("UPDATE mobile_banking SET otp_code='$otp', cot_code='$cot', tax_code='$tax', ant_code='$ant', status='0', charges='$charges', description='$narrate', updated_at=NOW() WHERE id='$ref' AND userid='$rowu->userid'");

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

              die('<script>window.location.href="./mobile-banking?otpcode&tid='.md5($ref).'";</script>');
            }
            else{              
              $_SESSION['alert']='<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-times-circle"></i> OTP Code could NOT be sent to your Phone / Email! Try again later.</div>';

              $res['status']='error';
              $res['message']='OTP Code could NOT be sent to your Phone / Email!';

              $_SESSION['msg']=$res;
              ?>
              <form method="post" id="form-err" name="form-err">
                <input type="hidden" name="useridx" id="useridx" value="<?=$_POST['useridx']?>">
                <!-- <input type="hidden" name="acctno" id="acctno" value="<?=$_POST['acct']?>">
                <input type="hidden" name="acctname" id="acctname" value="<?=$_POST['acname']?>">
                <input type="hidden" name="bkname" id="bkname" value="<?=$_POST['bank']?>"> -->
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

    $sqt=$cons->query("SELECT * FROM mobile_banking WHERE md5(id)='$ref' AND userid='$rowu->userid'");
    $rot=$sqt->fetch_object();

    if($sqt->num_rows == 0){
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Unknown Transaction!
                         </div>';
      $res['status']='error';
      $res['message']='Unknown Transaction!';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./mobile-banking";</script>');
    }
    else{

      if($otp != $rot->otp_code){
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Incorrect OTP Code!
                           </div>';
        $res['status']='error';
        $res['message']='Incorrect OTP Code!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./mobile-banking?otpcode&tid='.$ref.'";</script>');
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
          die('<script>window.location.href="./mobile-banking?otpcode&tid='.$ref.'";</script>');
        }
        else{

          //////////UNCOMMENT TO SEND SMS/EMAIL NOTIFICATION FOR COT CODE//////////////////////////////////////
          /*if((int)$sms_note == 1){
            if(!empty($rowu->phone) && !is_null($rowu->phone)){
              $sms2='Your COT Code is: '.$rot->cot_code;
              if(sendOTP($rowu->phone, $sms2)){}
              //if(sendSMS($rowu->phone, $sms2)){}
            }
          }

          if((int)$email_note == 1){
            /////////////SEND EMAIL
            $subject = 'Transfer COT Code | '.$sitename;
            $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                    <head>
                        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                        <link rel="stylesheet" href="'.$link.'css/bootstrap.min.css">
                      <title>Transfer COT Code</title>
                    </head>
                  <body>
                    <img src="'.$link.'assets/img/dark_logo.png" alt="" style="height: 65px;" /><br /><br />
                    <p>Hi '.sentence(explode(' ', $rowu->fullname)[count(explode(' ', $rowu->fullname))-1]).'!<br>Find your transfer COT code below.</p>
                    <h4>COT Code: '.$rot->cot_code.'</h4>
                    <p><br>Thank you.<br><strong>'.$sitename.'</strong></p>
                    <br /><br />
                    <p><small>Kindly ignore this message if you did not initial the process.</small><br /></p>
                  </body>
                  </html>';


            if(sendMail($subject, $body, $rowu->email)){}
          }*/


          $_SESSION['alert']='<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-check-circle"></i> Cost of Transfer (CoT) Code has been sent to your Phone / Email.</div>';

          $res['status']='success';
          $res['message']='Cost of Transfer (CoT) Code has been sent to your Phone / Email!';

          $_SESSION['msg']=$res;

          die('<script>window.location.href="./mobile-banking?cotcode&tid='.$ref.'";</script>');
        }
      }
    }
  }



  if(isset($_POST['txxid'])){
    $ref=clean($_POST['txxid']);
    $cot = (string)(clean($_POST['transpin1']).clean($_POST['transpin2']).clean($_POST['transpin3']).clean($_POST['transpin4']).clean($_POST['transpin5']).clean($_POST['transpin6']));

    $sqt=$cons->query("SELECT * FROM mobile_banking WHERE md5(id)='$ref' AND userid='$rowu->userid'");
    $rot=$sqt->fetch_object();

    if($sqt->num_rows == 0){
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Unknown Transaction!
                         </div>';
      $res['status']='error';
      $res['message']='Unknown Transaction!';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./mobile-banking";</script>');
    }
    else{
      if($cot != $rot->cot_code){
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Incorrect CoT Code!
                           </div>';
        $res['status']='error';
        $res['message']='Incorrect CoT Code!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./mobile-banking?cotcode&tid='.$ref.'";</script>');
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
          die('<script>window.location.href="./mobile-banking";</script>');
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


          $_SESSION['alert']='<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-check-circle"></i> Tax Code has been sent to your Phone / Email.</div>';

          $res['status']='success';
          $res['message']='Tax Code has been sent to your Phone / Email!';

          $_SESSION['msg']=$res;

          die('<script>window.location.href="./mobile-banking?taxcode&tid='.$ref.'";</script>');
        }
      }
    }
  }


  if(isset($_POST['txxxid'])){
    $ref=clean($_POST['txxxid']);
    $tax = (string)(clean($_POST['transpin1']).clean($_POST['transpin2']).clean($_POST['transpin3']).clean($_POST['transpin4']).clean($_POST['transpin5']).clean($_POST['transpin6']));

    $sqt=$cons->query("SELECT * FROM mobile_banking WHERE md5(id)='$ref' AND userid='$rowu->userid'");
    $rot=$sqt->fetch_object();

    if($sqt->num_rows == 0){
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Unknown Transaction!
                         </div>';
      $res['status']='error';
      $res['message']='Unknown Transaction!';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./mobile-banking";</script>');
    }
    else{
      if($tax != $rot->tax_code){
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Incorrect Tax Code!
                           </div>';
        $res['status']='error';
        $res['message']='Incorrect Tax Code!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./mobile-banking?taxcode&tid='.$ref.'";</script>');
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
          die('<script>window.location.href="./mobile-banking";</script>');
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


          $_SESSION['alert']='<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><i class="fa fa-check-circle"></i> Anti-Terrorism/Money Laundering Charge (ANT) has been sent to your Phone / Email.</div>';

          $res['status']='success';
          $res['message']='Anti-Terrorism/Money Laundering Charge (ANT) Code has been sent to your Phone / Email!';

          $_SESSION['msg']=$res;

          die('<script>window.location.href="./mobile-banking?antcode&tid='.$ref.'";</script>');
        }
      }
    }
  }


  if(isset($_POST['txxxxid'])){
    $ref=clean($_POST['txxxxid']);
    $ant = (string)(clean($_POST['transpin1']).clean($_POST['transpin2']).clean($_POST['transpin3']).clean($_POST['transpin4']).clean($_POST['transpin5']).clean($_POST['transpin6']));

    $sqt=$cons->query("SELECT *, (SELECT fullname FROM users WHERE (userid=mobile_banking.recipient_id OR email=mobile_banking.recipient_id OR phone=mobile_banking.recipient_id) LIMIT 1) AS recipient, (SELECT userid FROM users WHERE (userid=mobile_banking.recipient_id OR email=mobile_banking.recipient_id OR phone=mobile_banking.recipient_id) LIMIT 1) AS recipient_userid, (SELECT id FROM users WHERE (userid=mobile_banking.recipient_id OR email=mobile_banking.recipient_id OR phone=mobile_banking.recipient_id) LIMIT 1) AS recipient_sn, (SELECT email FROM users WHERE (userid=mobile_banking.recipient_id OR email=mobile_banking.recipient_id OR phone=mobile_banking.recipient_id) LIMIT 1) AS recipient_email, (SELECT phone FROM users WHERE (userid=mobile_banking.recipient_id OR email=mobile_banking.recipient_id OR phone=mobile_banking.recipient_id) LIMIT 1) AS recipient_phone, (SELECT balance FROM users WHERE (userid=mobile_banking.recipient_id OR email=mobile_banking.recipient_id OR phone=mobile_banking.recipient_id) LIMIT 1) AS recipient_balance FROM mobile_banking WHERE md5(id)='$ref' AND userid='$rowu->userid'");
    $rot=$sqt->fetch_object();

    if($sqt->num_rows == 0){
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Unknown Transaction!
                         </div>';
      $res['status']='error';
      $res['message']='Unknown Transaction!';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./mobile-banking?error";</script>');
    }
    else{
      if((int)$rot->status > 0){
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Transfer already completed!
                           </div>';
        $res['status']='error';
        $res['message']='Transfer already completed!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./mobile-banking?error";</script>');
      }
      else{
        if($ant != $rot->ant_code){
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Incorrect Anti-Terrorism/Money Laundering Charge (ANT) Code!
                             </div>';
          $res['status']='error';
          $res['message']='Incorrect Anti-Terrorism/Money Laundering Charge (ANT) Code!';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./mobile-banking?antcode&tid='.$ref.'";</script>');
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
            die('<script>window.location.href="./mobile-banking?error";</script>');
          }
          else{
            ///////////////CHECK IF TRANSACTION ALREADY EXIST!
            $sqw=$cons->query("SELECT * FROM transactions WHERE refno='$rot->refno' AND userid='$rot->userid'");
            if($sqw->num_rows > 0){
              $_SESSION['alert']='<div class="alert alert-danger">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-info-circle mr-3 mb-1"></i> Transfer already completed!
                                 </div>';
              $res['status']='error';
              $res['message']='Transfer already completed!';

              $_SESSION['msg']=$res;

              /////UPDATE MOBILE BANKING
              $sqb=$cons->query("UPDATE mobile_banking SET status='1' WHERE id='$rot->id'");

              die('<script>window.location.href="./mobile-banking?error";</script>');
            }
            else{
              //////////INSERT INTO TRANSACTION TABLE
              $amtx=$currency_code.number_format($rot->amount,2);
              $fname=abbr($rowu->fullname);
              $charge=$currency_code.number_format($rot->charges,2);
              $rname=abbr($rot->recipient);

              $amt=((float)$rot->amount + (float)$rot->charges);
              $oldbal=$rowu->balance;

              $total=$currency_code.number_format($amt,2);

              ///////////UPDATE USER ACCOUNT
              $sqe=$cons->query("UPDATE users SET balance=($rowu->balance - $amt) WHERE id='$rowu->id'");
              if(!$sqe){
                $_SESSION['alert']=' Transfer could not be completed! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
                $res['status']='error';
                $res['message']=upper('Transfer could not be completed!');

                $_SESSION['msg']=$res;
                die('<script>window.location.href="./mobile-banking?error";</script>');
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
                  die('<script>window.location.href="./mobile-banking?error";</script>');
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
                    transaction_type='1',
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
                    die('<script>window.location.href="./mobile-banking?error";</script>');
                  }
                  else{
                    ///////SAVE SESSION TO AVOID DUPLICATE 
                    $_SESSION['trx']=$rot->refno;

                    $trx2 = str_pad(date('YdiHms').$rot->recipient_sn, 24, '0', STR_PAD_LEFT);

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
                      transaction_type='1',
                      created_at=NOW()
                    ");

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
                      activity_description='MOBILE PAYMENT TRANSFER',
                      created_at=NOW()
                    ");


                    ////////////send email to sender
                    $message2='<table id="tabx" class="table table-bordered table-hover table-striped table-sm">
                          <tr>
                            <td width="15%" nowrap="nowrap"><strong>Wallet Holder</strong></td>
                            <td>'.upper($rowu->fullname).'</td>
                          </tr>
                          <tr>
                            <td width="15%" nowrap="nowrap"><strong>Wallet Address</strong></td>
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
                                <small style="font-size: 16px;">Your account has been debited with the sum '.$currency_symbol.number_format($amt,2).' to $rot->recipient - $recipient_id | '.$sitetitle.'. </small>'.
                                nl2br($message2).'<br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';





                    ////////////send email to reciever
                    $message='<table id="tabx" class="table table-bordered table-hover table-striped table-sm">
                          <tr>
                            <td width="15%" nowrap="nowrap"><strong>Wallet Holder</strong></td>
                            <td>'.upper($rot->recipient).'</td>
                          </tr>
                          <tr>
                            <td width="15%" nowrap="nowrap"><strong>Wallet Address</strong></td>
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
                                <small style="font-size: 16px;">Your account has been credited with the sum '.number_format($amt,2).' to '.$rot->recipient.' | '.$sitetitle.'. </small>'.number_format($amt,2).' by '.$rowu->fullname.' | '.$sitetitle.'. </small>'.
                                nl2br($message).'<br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';

                    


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



                    //////SEND EMAIL/SMS ALERT//////////////////////////////////////////////
                    if((int)$email_note == 1){
                      if(!empty($rot->recipient_email) && !is_null($rot->recipient_email)){
                        if(sendMail($subject, $body, $rot->recipient_email)){}
                      }

                      if(!empty($rowu->email) && !is_null($rowu->email)){
                        if(sendMail($subject2, $body2, $rowu->email)){}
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

                    /////UPDATE MOBILE BANKING
                    $sqb=$cons->query("UPDATE mobile_banking SET status='1' WHERE id='$rot->id'");

                    die('<script>window.location.href="./mobile-banking?success&trx='.$rot->refno.'";</script>');
                  }
                }
              }
            }
          }
        }
      }
    }
  }

  if(isset($_GET['resendotp']) && isset($_GET['tid'])){
    $ref=clean($_GET['tid']);
    $sqt=$cons->query("SELECT * FROM mobile_banking WHERE md5(id)='$ref' AND userid='$rowu->userid'");
    $rot=$sqt->fetch_object();

    if($sqt->num_rows == 0){
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Unknown Transaction!
                         </div>';
      $res['status']='error';
      $res['message']='Unknown Transaction!';

      $_SESSION['msg']=$res;

      die('<script>window.location.href="./mobile-banking";</script>');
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

      die('<script>window.location.href="./mobile-banking?otpcode&tid='.$ref.'";</script>');

    }
  }

  if(isset($_POST['btnSaveBlog'])){
    $title=clean($_POST['atitle']);
    $heading=addslashes($_POST['aheading']);
    $subheading=addslashes($_POST['subheading']);

    $sq=$cons->query("SELECT * FROM blog_section");
    if($sq->num_rows == 0){
      $sqw=$cons->query("INSERT INTO blog_section SET 
        id='1', 
        title='$title', 
        heading='$heading', 
        subheading='$subheading', 
        created_at=NOW()
      ");

      if($sqw){
        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> Blog Section has been saved successfully!
                           </div>';
        $res['status']='success';
        $res['message']='BLOG SECTION HAS BEEN SAVED SUCCESSFULLY!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./blog";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Blog Section could not be saved!
                           </div>';
        $res['status']='error';
        $res['message']='BLOG SECTION COULD NOT BE SAVED!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./blog";</script>');
      }
    }
    else{
      $sqw=$cons->query("UPDATE blog_section SET 
        title='$title', 
        heading='$heading', 
        subheading='$subheading', 
        updated_at=NOW() 
        WHERE id='1'
      ");

      if($sqw){
        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> Blog Section has been updated successfully!
                           </div>';
        $res['status']='success';
        $res['message']='BLOG SECTION HAS BEEN UPDATED SUCCESSFULLY!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./blog";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Blog Section could not be updated!
                           </div>';
        $res['status']='error';
        $res['message']='BLOG SECTION COULD NOT BE UPDATED!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./blog";</script>');
      }
    }
  }

?>

    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Mobile Banking</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active">Mobile Banking</li>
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
              <?php if(isset($_SESSION['alert']) && !isset($_GET['success'])){
                echo $_SESSION['alert'];  
                echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
                unset($_SESSION['alert']); 
                unset($_SESSION['msg']); 
              }
              elseif(isset($_GET['success'])){
                echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
                unset($_SESSION['msg']); 
              }

              if(isset($_GET['otpcode']) && isset($_GET['tid'])){
                ?>
                  <div class="card mb-5">
                    <form method="post" action="./mobile-banking" id="otpcode-form" name="otpcode-form">
                      <div class="card-header">
                        <h3 class="card-title font-weight-bold">Mobile Banking Step 2 of 5</h3>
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
                        <div class="row">
                          <div class="col-12 col-md-4 offset-md-4">
                            <div class="row" id="otpcode-div">
                              <h3 class="lead pl-1 mb-4">
                                Transfer in progress...
                                <p class="text-sm mt-3 text-secondary font-weight-bold">
                                  Enter the OTP Code sent to your Phone / Email below to proceed to the next stage of the transaction
                                </p>
                              </h3>
                              <div class="form-group col-12 col-md-12">
                                <label>Enter One-Time PIN (OTP) Code</label>
                                <div class="input-group text-left justify-content-start">
                                  <input type="password" name="transpin1" id="transpin1" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin2" id="transpin2" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin3" id="transpin3" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin4" id="transpin4" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin5" id="transpin5" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin6" id="transpin6" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                </div>
                              </div>

                              <div class="form-group col-12 mt-4">
                                <button type="button" name="btnResendOTP" id="btnResendOTP" class="btn btn-info rounded-0" onclick="javascript: document.getElementById('sync').classList.add('fa-spin'); this.disabled=true; document.getElementById('btnTransfer2').setAttribute('disabled', true); document.getElementById('btnTransfer2Stop').setAttribute('disabled', true); window.location.href='./mobile-banking?resendotp&tid=<?=clean($_GET['tid'])?>';">
                                  Did'nt Received OTP Code? Resend<i class="fas fa-sync-alt ml-2" id="sync"></i>
                                </button>
                              </div>

                            </div>


                            <div class="row mt-4 d-none" id="progbar1">
                              <div class="col-12">
                                <h3 class="lead pl-1 mb-4">
                                  Transfer in progress...
                                  <p class="text-sm mt-3 text-dark font-weight-bold">
                                    Please wait while One-Time PIN (OTP) Code is been validated... 
                                    <div class="mt-3 text-sm text-dark"><i class="fas fa-info-circle mr-2"></i>NOTE: Do NOT refresh your browser!!!</div>
                                  </p>
                                </h3>

                                <div class="text-right">
                                  <span id="progg1" class="text-primary font-weight-bold">0% Complete <i class="fas fa-sync-alt fa-spin ml-2"></i></span>
                                </div>
                                <div class="progress-lg border" style="width: 100% !important;">
                                  <div class="progress-bar bg-primary progress-bar-striped" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%" id="prog1">
                                    <span id="progg12">0% Complete...</span>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="card-footer" id="otpcode-footer">
                        <div class="col-12 col-md-4 offset-md-4 justify-content-start text-left">
                          <input type="hidden" name="txid" id="txid" value="<?=(isset($_GET['tid'])?$_GET['tid']:'')?>">
                          <button type="button" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnTransfer2" id="btnTransfer2">
                            NEXT <i class="fas fa-arrow-right ml-2"></i>
                          </button>
                          <button type="button" class="btn btn-danger rounded-0" name="btnTransfer2Stop" id="btnTransfer2Stop" onclick="javascript: window.location.href='./mobile-banking';">
                            STOP TRANSFER <i class="fas fa-ban ml-2"></i>
                          </button>
                        </div>
                      </div>
                    </form>
                  </div>
                <?php
              }
              elseif(isset($_GET['cotcode']) && isset($_GET['tid'])){
                ?>
                  <div class="card mb-5">
                    <form method="post" action="./mobile-banking" id="cotcode-form" name="cotcode-form">
                      <div class="card-header">
                        <h3 class="card-title font-weight-bold">Mobile Banking Step 3 of 5</h3>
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
                        <div class="row">
                          <div class="col-12 col-md-4 offset-md-4">
                            <div class="row" id="cotcode-div">
                              <h3 class="lead pl-1 mb-4">
                                Transfer in progress...
                                <p class="text-sm mt-3 text-muted font-weight-bold">
                                  Enter the Cost Of Transfer (COT) Code sent to your Phone / Email below to proceed to the next stage of the transaction
                                </p>
                              </h3>
                              <div class="form-group col-12 col-md-12">
                                <label>Enter Cost Of Transfer (COT) Code</label>
                                <div class="input-group text-left justify-content-start">
                                  <input type="password" name="transpin1" id="transpin1" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin2" id="transpin2" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin3" id="transpin3" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin4" id="transpin4" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin5" id="transpin5" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin6" id="transpin6" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                </div>
                              </div>

                              <!-- <div class="form-group col-12 mt-4">
                                <button type="button" name="btnResendOTP" id="btnResendOTP" class="btn btn-info rounded-0" onclick="javascript: document.getElementById('sync').classList.add('fa-spin'); this.disabled=true; document.getElementById('btnTransfer2').setAttribute('disabled', true); document.getElementById('btnTransfer2Stop').setAttribute('disabled', true); window.location.href='./mobile-banking?resendotp&tid=<?=clean($_GET['tid'])?>';">
                                  Did'nt Received OTP Code? Resend<i class="fas fa-sync-alt ml-2" id="sync"></i>
                                </button>
                              </div> -->

                            </div>



                            <div class="row mt-4 d-none" id="progbar2">
                              <div class="col-12">
                                <h3 class="lead pl-1 mb-4">
                                  Transfer in progress...
                                  <p class="text-sm mt-3 text-dark font-weight-bold">
                                    Please wait while Cost of Transfer (CoT) Code is been validated... 
                                    <div class="mt-3 text-sm text-dark"><i class="fas fa-info-circle mr-2"></i>NOTE: Do NOT refresh your browser!!!</div>
                                  </p>
                                </h3>

                                <div class="text-right">
                                  <span id="progg2" class="text-primary font-weight-bold">0% Complete <i class="fas fa-sync-alt fa-spin ml-2"></i></span>
                                </div>
                                <div class="progress-lg border" style="width: 100% !important;">
                                  <div class="progress-bar bg-primary progress-bar-striped" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%" id="prog2">
                                    <span id="progg22">0% Complete...</span>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="card-footer" id="cotcode-footer">
                        <div class="col-12 col-md-4 offset-md-4 justify-content-start text-left">
                          <input type="hidden" name="txxid" id="txxid" value="<?=(isset($_GET['tid'])?$_GET['tid']:'')?>">
                          <button type="button" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnTransfer3" id="btnTransfer3">
                            NEXT <i class="fas fa-arrow-right ml-2"></i>
                          </button>
                          <button type="button" class="btn btn-danger rounded-0" name="btnTransfer3Stop" id="btnTransfer3Stop" onclick="javascript: window.location.href='./mobile-banking';">
                            STOP TRANSFER <i class="fas fa-ban ml-2"></i>
                          </button>
                        </div>
                      </div>
                    </form>
                  </div>
                <?php
              }
              elseif(isset($_GET['taxcode']) && isset($_GET['tid'])){
                ?>
                  <div class="card mb-5">
                    <form method="post" action="./mobile-banking" id="taxcode-form" name="taxcode-form">
                      <div class="card-header">
                        <h3 class="card-title font-weight-bold">Mobile Banking Step 4 of 5</h3>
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
                        <div class="row">
                          <div class="col-12 col-md-4 offset-md-4">
                            <div class="row" id="taxcode-div">
                              <h3 class="lead pl-1 mb-4">
                                Transfer in progress...
                                <p class="text-sm mt-3 text-muted font-weight-bold">
                                  Enter the Tax Code sent to your Phone / Email below to proceed to the next stage of the transaction
                                </p>
                              </h3>
                              <div class="form-group col-12 col-md-12">
                                <label>Enter Tax Code</label>
                                <div class="input-group text-left justify-content-start">
                                  <input type="password" name="transpin1" id="transpin1" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin2" id="transpin2" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin3" id="transpin3" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin4" id="transpin4" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin5" id="transpin5" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin6" id="transpin6" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                </div>
                              </div>

                              <!-- <div class="form-group col-12 mt-4">
                                <button type="button" name="btnResendOTP" id="btnResendOTP" class="btn btn-info rounded-0" onclick="javascript: document.getElementById('sync').classList.add('fa-spin'); this.disabled=true; document.getElementById('btnTransfer2').setAttribute('disabled', true); document.getElementById('btnTransfer2Stop').setAttribute('disabled', true); window.location.href='./mobile-banking?resendotp&tid=<?=clean($_GET['tid'])?>';">
                                  Did'nt Received OTP Code? Resend<i class="fas fa-sync-alt ml-2" id="sync"></i>
                                </button>
                              </div> -->

                            </div>


                            <div class="row mt-4 d-none" id="progbar3">
                              <div class="col-12">
                                <h3 class="lead pl-1 mb-4">
                                  Transfer in progress...
                                  <p class="text-sm mt-3 text-dark font-weight-bold">
                                    Please wait while Tax Code is been validated... 
                                    <div class="mt-3 text-sm text-dark"><i class="fas fa-info-circle mr-2"></i>NOTE: Do NOT refresh your browser!!!</div>
                                  </p>
                                </h3>

                                <div class="text-right">
                                  <span id="progg3" class="text-primary font-weight-bold">0% Complete <i class="fas fa-sync-alt fa-spin ml-2"></i></span>
                                </div>
                                <div class="progress-lg border" style="width: 100% !important;">
                                  <div class="progress-bar bg-primary progress-bar-striped" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%" id="prog3">
                                    <span id="progg32">0% Complete...</span>
                                  </div>
                                </div>
                              </div>
                            </div>

                          </div>
                        </div>
                      </div>
                      <div class="card-footer" id="taxcode-footer">
                        <div class="col-12 col-md-4 offset-md-4 justify-content-start text-left">
                          <input type="hidden" name="txxxid" id="txxxid" value="<?=(isset($_GET['tid'])?$_GET['tid']:'')?>">
                          <button type="button" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnTransfer4" id="btnTransfer4">
                            NEXT <i class="fas fa-arrow-right ml-2"></i>
                          </button>
                          <button type="button" class="btn btn-danger rounded-0" name="btnTransfer4Stop" id="btnTransfer4Stop" onclick="javascript: window.location.href='./mobile-banking';">
                            STOP TRANSFER <i class="fas fa-ban ml-2"></i>
                          </button>
                        </div>
                      </div>
                    </form>
                  </div>
                <?php
              }
              elseif(isset($_GET['antcode']) && isset($_GET['tid'])){
                ?>
                  <div class="card mb-5">
                    <form method="post" action="./mobile-banking" id="antcode-form" name="antcode-form">
                      <div class="card-header">
                        <h3 class="card-title font-weight-bold">Mobile Banking Step 5 of 5</h3>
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
                        <div class="row">
                          <div class="col-12 col-md-4 offset-md-4">
                            <div class="row" id="antcode-div">
                              <h3 class="lead pl-1 mb-4">
                                Transfer in progress...
                                <p class="text-sm mt-3 text-muted font-weight-bold">
                                  Enter the Anti-Terrorism/Money Laundering Charge (ANT) Code sent to your Phone / Email below to proceed to the next stage of the transaction
                                </p>
                              </h3>
                              <div class="form-group col-12 col-md-12">
                                <label>Enter Anti-Terrorism/Money Laundering <br>Charge (ANT) Code</label>
                                <div class="input-group text-left justify-content-start">
                                  <input type="password" name="transpin1" id="transpin1" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin2" id="transpin2" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin3" id="transpin3" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin4" id="transpin4" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin5" id="transpin5" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin6" id="transpin6" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                </div>
                              </div>

                              <!-- <div class="form-group col-12 mt-4">
                                <button type="button" name="btnResendOTP" id="btnResendOTP" class="btn btn-info rounded-0" onclick="javascript: document.getElementById('sync').classList.add('fa-spin'); this.disabled=true; document.getElementById('btnTransfer2').setAttribute('disabled', true); document.getElementById('btnTransfer2Stop').setAttribute('disabled', true); window.location.href='./mobile-banking?resendotp&tid=<?=clean($_GET['tid'])?>';">
                                  Did'nt Received OTP Code? Resend<i class="fas fa-sync-alt ml-2" id="sync"></i>
                                </button>
                              </div> -->

                            </div>



                            <div class="row mt-4 d-none" id="progbar4">
                              <div class="col-12">
                                <h3 class="lead pl-1 mb-4">
                                  Transfer in progress...
                                  <p class="text-sm mt-3 text-dark font-weight-bold">
                                    Please wait while Anti-Terrorism/Money Laundering Charge (ANT) Code is been validated... 
                                    <div class="mt-3 text-sm text-dark"><i class="fas fa-info-circle mr-2"></i>NOTE: Do NOT refresh your browser!!!</div>
                                  </p>
                                </h3>

                                <div class="text-right">
                                  <span id="progg4" class="text-primary font-weight-bold">0% Complete <i class="fas fa-sync-alt fa-spin ml-2"></i></span>
                                </div>
                                <div class="progress-lg border" style="width: 100% !important;">
                                  <div class="progress-bar bg-primary progress-bar-striped" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%" id="prog4">
                                    <span id="progg42">0% Complete...</span>
                                  </div>
                                </div>
                              </div>
                            </div>

                          </div>
                        </div>
                      </div>
                      <div class="card-footer" id="antcode-footer">
                        <div class="col-12 col-md-4 offset-md-4 justify-content-start text-left">
                          <input type="hidden" name="txxxxid" id="txxxxid" value="<?=(isset($_GET['tid'])?$_GET['tid']:'')?>">
                          <button type="button" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnTransfer5" id="btnTransfer5">
                            NEXT <i class="fas fa-arrow-right ml-2"></i>
                          </button>
                          <button type="button" class="btn btn-danger rounded-0" name="btnTransfer5Stop" id="btnTransfer5Stop" onclick="javascript: window.location.href='./mobile-banking';">
                            STOP TRANSFER <i class="fas fa-ban ml-2"></i>
                          </button>
                        </div>
                      </div>
                    </form>

                  </div>
                <?php
              }
              elseif(isset($_REQUEST['success'])){
                $ref=clean($_REQUEST['trx']);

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
                                        <a href="./mobile-banking" class="btn btn-primary w-100 rounded-0">Share</a>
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
                    Transfer Unsuccessful!
                  </div>

                  <div class="alert text-secondary border-bottom pb-4">
                    Oops!, Your transfer could not be completed at this time. Kindly try again later.
                  </div>';
                ?>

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
                                        <a href="./mobile-banking" class="btn btn-primary w-100 rounded-0">Try Again</a>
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
                $edit=false;
                if(isset($_REQUEST['ref'])){
                  $ref=addslashes(clean($_REQUEST['ref']));
                  $sqk=$cons->query("SELECT * FROM mobile_banking WHERE md5(id)='$ref'");
                  $rok=$sqk->fetch_object();

                  if($sqk->num_rows > 0){
                    $edit=true;
                  }
                }
                ?>


                  <div class="card mb-5">
                    <form method="post" action="./mobile-banking" onsubmit="javascript: document.getElementById('btnTransfer1').innerHTML='SAVING... <i class=\'fa fa-spinner fa-spin\'></i>'; document.getElementById('btnTransfer1').setAttribute('readonly', true);">
                      <div class="card-header">
                        <h3 class="card-title font-weight-bold">Mobile Banking</h3>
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
                        <div class="row">
                          <div class="col-12 col-md-4 offset-md-4">
                            <div class="row">
                              <h3 class="lead pl-2 mb-3">Recipient Details</h3>
                              <div class="form-group col-12 col-md-12">
                                <label>Email/Phone/User ID</label>
                                <input type="text" name="userid" id="userid" class="form-control rounded-0" value="<?=(isset($_POST['userid'])?$_POST['userid']:($edit?$rok->recipient_id:''))?>" placeholder="Email, Phone or User ID" required <?=($edit?'readonly':'')?>>
                              </div>

                              <!-- <div class="form-group col-12 col-md-12">
                                <label>Account Number</label>
                                <input type="text" name="acctno" id="acctno" class="form-control rounded-0" value="<?=(isset($_POST['acctno'])?$_POST['acctno']:($edit?$rok->recipient_acctno:''))?>" placeholder="A/C Number" required <?=($edit?'readonly':'')?>>
                              </div>

                              <div class="form-group col-12 col-md-12">
                                <label>Account Name</label>
                                <input type="text" name="acctname" id="acctname" class="form-control rounded-0" value="<?=(isset($_POST['acctname'])?$_POST['acctname']:($edit?$rok->recipient_acctname:''))?>" placeholder="A/C Name" required <?=($edit?'readonly':'')?>>
                              </div>

                              <div class="form-group col-12 col-md-12">
                                <label>Bank</label>
                                <select class="select2 custom-select rounded-0 select2bs4" name="bkname" id="bkname" required="required" <?=($edit?'disabled':'')?>>
                                  <option value="" selected="selected">Select Bank</option>
                                  <?php 
                                    $sqb=$cons->query("SELECT * FROM banks ORDER BY bkname ASC");
                                    while($rob=$sqb->fetch_object()){
                                      $sel='';
                                      if(isset($_REQUEST['bkname']) && (int)$_REQUEST['bkname'] == (int)$rob->id){
                                        $sel='selected="selected"';
                                      }
                                      elseif($edit && $rok->recipient_bank == $rob->id){
                                        $sel='selected="selected"';
                                      }
                                      echo '<option value="'.$rob->id.'" '.$sel.'>'.$rob->bkname.'</option>';
                                      $r++;
                                    }
                                  ?>
                                </select>
                              </div> -->


                              <div class="form-group col-md-12">
                                <label class="w-100">Amount <span class="float-right text-danger font-weight-normal"><?php if(isset($_SESSION['alert2'])){echo $_SESSION['alert2']; unset($_SESSION['alert2']);}?></span></label>
                                <input type="text" name="amt" id="amt" class="form-control rounded-0 numonly" value="<?=(isset($_POST['amt'])?$_POST['amt']:($edit?$rok->amount:''))?>" placeholder="0.00" required="required" <?=($edit?'readonly':'')?>>
                              </div>

                              <div class="form-group col-md-12">
                                <label class="w-100">Narration <span class="text-muted font-weight-normal">(Optional)</span></label>
                                <textarea name="descr" id="descr" class="form-control rounded-0" placeholder="Type your description here..." <?=($edit?'readonly':'')?>><?=(isset($_POST['descr'])?$_POST['descr']:($edit?$rok->description:''))?></textarea>
                              </div>

                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="card-footer">
                        <div class="col-12 col-md-4 offset-md-4 justify-content-end text-right">
                          <input type="hidden" name="refid" id="refid" value="<?=(isset($_REQUEST['refid'])?$_REQUEST['refid']:($edit?$rok->id:''))?>">
                          <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnTransfer1" id="btnTransfer1">
                            NEXT <i class="fas fa-arrow-right ml-2"></i>
                          </button>
                        </div>
                      </div>
                    </form>
                  </div>








                  <div class="card">
                    <div class="card-header">
                      <h3 class="card-title font-weight-bold">Pending Transfers</h3>

                      <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                          <i class="fas fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="maximize" data-role="button">
                          <i class="fas fa-expand"></i>
                        </button>
                      </div>
                    </div>

                    <div class="card-body p-0">
                      <div class="d-md-flex">
                        <div class="p-1 flex-fill" style="overflow: hidden">
                          <div style="height: 425px; overflow: auto;">
                            <div class="card-body">

                              <table id="tTable" class="table table-sm table-hover table-striped w-100">
                              <thead>
                              <tr>
                                <th width="2%">SN</th>
                                <th width="5%">REF. NO.</th>
                                <th class="text-left">RECIPIENT</th>
                                <!-- <th class="text-left">BANK</th> -->
                                <th class="text-left">AMOUNT</th>
                                <th class="text-left">CHARGES</th>
                                <th class="text-left">DESCRIPTION</th>
                                <th class="text-left">DATE/TIME</th>
                                <th nowrap="nowrap" width="5%" class="text-center">ACTION</th>
                              </tr>
                              </thead>
                              <tbody>
                                <?php 
                                $j=($offset+1);
                                $sqln=$cons->query("SELECT * FROM mobile_banking ORDER BY id DESC");
                                $totrec=$sqln->num_rows;


                                $sqlt=$cons->query("SELECT *, (SELECT bkname FROM banks WHERE id=mobile_banking.recipient_bank LIMIT 1) AS bank FROM mobile_banking WHERE status='0' AND userid='$rowu->userid' ORDER BY id DESC LIMIT $offset, $reclimit");
                                while($rot=$sqlt->fetch_object()){
                                ?>
                                <tr class="">
                                  <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                                  <td class="justify-content-center"><?=$rot->refno?></td>
                                  <td class="text-left"><?=$rot->recipient_id?></td>
                                  <!-- <td class="text-left"><?=$rot->bank?><br><?=$rot->recipient_acctno?></td> -->
                                  <td class="text-left"><?=$currency_symbol.number_format($rot->amount,2)?></td>
                                  <td class="text-left"><?=$currency_symbol.number_format($rot->charges,2)?></td>
                                  <td class="text-left"><?=$rot->description?></td>
                                  <td class="text-left" nowrap=""><?=date('jS M, Y H:i:s', strtotime($rot->created_at))?></td>
                                  <td nowrap="nowrap" class="d-flex text-center justify-content-center">
                                    <button type="button" class="btn btn-primary btn-sm rounded-0 mr-2" title="Edit" onclick="javascript: 
                                      window.location.href='./mobile-banking?ref=<?=md5($rot->id)?>';">
                                      Continue<i class="fa fa-edit ml-2"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm rounded-0" onclick="javascript: document.getElementById('ref2').value='<?=$rot->id?>';" data-toggle="modal" data-target="#modal-remove">
                                      Delete<i class="fa fa-times ml-2"></i>
                                    </button>
                                  </td>
                                </tr>
                                <?php $j++; }?>
                              </tbody>
                              </table>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="col-12 col-md-12 w-100 pt-4 pr-3">
                        <ul class="pagination justify-content-end margin-auto pl-3 pr-3 btn-group">
                          <li class="page-item <?=(($pg > 1)?'':'d-none')?>">
                            <a class="page-link" href="./blog?pg=<?=($pg-2)?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                          </li>
                          <li class="page-item">
                            <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                          </li>
                          <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                            <a class="page-link" href="./blog?pg=<?=$pg?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
                          </li>
                        </ul>
                      </div>

                    </div>
                  </div>

                <?php 
              }
              ?>
            </div>
          </div>

        </div>
      </section>



      <div class="modal fade" id="modal-pin" data-backdrop="static" data-keyboard="true" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post" onsubmit="javascript: document.getElementById('btnConfirmPIN').innerHTML='PLEASE WAIT...<i class=\'fas fa-spinner fa-spin\'></i>'; document.getElementById('btnConfirmPIN').setAttribute('disabled', true);  document.getElementById('btnCloseConfirmPIN').setAttribute('disabled', true);">
              <div class="modal-header">
                <h4 class="modal-title">TRANSFER PIN</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="form-group text-center">
                  <label>Enter Transfer PIN</label>
                  <div class="input-group text-center justify-content-center">
                    <input type="password" name="transpin1" id="transpin1" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                    <input type="password" name="transpin2" id="transpin2" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                    <input type="password" name="transpin3" id="transpin3" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                    <input type="password" name="transpin4" id="transpin4" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                  </div>
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="refidx" id="refidx" value="<?=(isset($_REQUEST['refid'])?$_REQUEST['refid']:'')?>">
                <input type="hidden" name="useridx" id="useridx" value="<?=(isset($_POST['userid'])?$_POST['userid']:'')?>">
                <!-- <input type="hidden" name="acct" id="acct" value="<?=(isset($_POST['acctno'])?$_POST['acctno']:'')?>">
                <input type="hidden" name="acname" id="acname" value="<?=(isset($_POST['acctname'])?$_POST['acctname']:'')?>">
                <input type="hidden" name="bank" id="bank" value="<?=(isset($_POST['bkname'])?$_POST['bkname']:'')?>"> -->
                <input type="hidden" name="amount" id="amount" value="<?=(isset($_POST['amt'])?$_POST['amt']:'')?>">
                <textarea name="narrate" id="narrate" style="display: none !important;"><?=(isset($_POST['descr'])?$_POST['descr']:'')?></textarea>

                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal" id="btnCloseConfirmPIN">CANCEL</button>
                <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnConfirmPIN" id="btnConfirmPIN">SUBMIT</button>
              </div>
            </form>
          </div>
        </div>
      </div>





      <div class="modal fade" id="modal-remove">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post">
              <div class="modal-header">
                <h4 class="modal-title">DELETE TRANSFER</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-xl">
                  ARE YOU SURE YOU WANT TO REMOVE PENDING TRANSFER?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref2" id="ref2">
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemoveTransfer">YES</button>
              </div>
            </form>
          </div>
        </div>
      </div>

<script type="text/javascript">
  $('.numonly').ForceNumericOnly();

  <?php if(isset($_POST['btnTransfer1'])){?>
    $('#modal-pin').modal('toggle');

    $('#transpin1').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin1').val())){
        if(ev.which === 13){
          $('#transpin2').focus().select();
        }
        else if($(this).length > 0){
          $('#transpin2').focus().select();
        }
        else{
          $('#transpin1').focus();
        }
      }
    });


    $('#transpin2').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin2').val())){
        if(ev.which === 13){
          $('#transpin3').focus().select();
        }
        else if($(this).length > 0){
          $('#transpin3').focus().select();
        }
        else{
          $('#transpin2').focus();
        }
      }
      else{
        $('#transpin1').focus().select();
      }
    });

    $('#transpin3').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin3').val())){
        if(ev.which === 13){
          $('#transpin4').focus().select();
        }
        else if($(this).length > 0){
          $('#transpin4').focus().select();
        }
        else{
          $('#transpin3').focus();
        }
      }
      else{
        $('#transpin2').focus().select();
      }
    });

    $('#transpin4').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin4').val())){
        if(ev.which === 13){
          $('#btnConfirmPIN').focus();
        }
        else if($(this).length > 0){
          $('#btnConfirmPIN').focus();
        }
        else{
          $('#transpin4').focus();
        }
      }
      else{
        $('#transpin3').focus().select();
      }
    });
  <?php }elseif(isset($_GET['otpcode']) || isset($_GET['cotcode']) || isset($_GET['taxcode']) || isset($_GET['antcode'])){?>
    $('#transpin1').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin1').val())){
        if(ev.which === 13){
          $('#transpin2').focus().select();
        }
        else if($(this).length > 0){
          $('#transpin2').focus().select();
        }
        else{
          $('#transpin1').focus();
        }
      }
    });


    $('#transpin2').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin2').val())){
        if(ev.which === 13){
          $('#transpin3').focus().select();
        }
        else if($(this).length > 0){
          $('#transpin3').focus().select();
        }
        else{
          $('#transpin2').focus();
        }
      }
      else{
        $('#transpin1').focus().select();
      }
    });

    $('#transpin3').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin3').val())){
        if(ev.which === 13){
          $('#transpin4').focus().select();
        }
        else if($(this).length > 0){
          $('#transpin4').focus().select();
        }
        else{
          $('#transpin3').focus();
        }
      }
      else{
        $('#transpin2').focus().select();
      }
    });

    $('#transpin4').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin4').val())){
        if(ev.which === 13){
          $('#transpin5').focus().select();
        }
        else if($(this).length > 0){
          $('#transpin5').focus().select();
        }
        else{
          $('#transpin4').focus();
        }
      }
      else{
        $('#transpin3').focus().select();
      }
    });

    $('#transpin5').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin5').val())){
        if(ev.which === 13){
          $('#transpin6').focus().select();
        }
        else if($(this).length > 0){
          $('#transpin6').focus().select();
        }
        else{
          $('#transpin5').focus();
        }
      }
      else{
        $('#transpin4').focus().select();
      }
    });

    $('#transpin6').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin6').val())){
        if(ev.which === 13){
          $('#btnTransfer2').focus();
        }
        else if($(this).length > 0){
          $('#btnTransfer2').focus();
        }
        else{
          $('#transpin6').focus();
        }
      }
      else{
        $('#transpin5').focus().select();
      }
    });
  <?php }?>

  <?php if(isset($_GET['otpcode'])){?>
    $('#btnTransfer2').click(function(){
      document.getElementById('otpcode-div').classList.add('d-none'); 
      document.getElementById('otpcode-footer').classList.add('d-none'); 

      document.getElementById('progbar1').classList.remove('d-none');


      document.getElementById('btnTransfer2').innerHTML='PROCESSING... <i class=\'fa fa-spinner fa-spin\'></i>'; 
      document.getElementById('btnTransfer2').setAttribute('readonly', true); 
      document.getElementById('btnTransfer2Stop').setAttribute('readonly', true); 

      var j=0; 
      setInterval(function(){
        document.getElementById('prog1').style.width=(j) + '%'; 
        if(j < 100){
          document.getElementById('progg1').innerHTML=(j) + '% Complete... <i class="fas fa-sync-alt fa-spin ml-2"></i>'; 
          document.getElementById('progg12').innerHTML=(j) + '% Complete'; 
        }
        else if(j >= 90){
          document.getElementById('progg1').innerHTML='100% Completed'; 
          document.getElementById('progg12').innerHTML='100% Completed'; 
          j=100;
          $('#otpcode-form').submit();
          return false;
        }

        j=(j+10);
      }, 500);
    });
  <?php } if(isset($_GET['cotcode'])){?>
    $('#btnTransfer3').click(function(){
      document.getElementById('cotcode-div').classList.add('d-none'); 
      document.getElementById('cotcode-footer').classList.add('d-none'); 

      document.getElementById('progbar2').classList.remove('d-none');


      document.getElementById('btnTransfer3').innerHTML='PROCESSING... <i class=\'fa fa-spinner fa-spin\'></i>'; 
      document.getElementById('btnTransfer3').setAttribute('readonly', true); 
      document.getElementById('btnTransfer3Stop').setAttribute('readonly', true); 

      var j=0; 
      setInterval(function(){
        document.getElementById('prog2').style.width=(j) + '%'; 
        if(j < 100){
          document.getElementById('progg2').innerHTML=(j) + '% Complete... <i class="fas fa-sync-alt fa-spin ml-2"></i>'; 
          document.getElementById('progg22').innerHTML=(j) + '% Complete'; 
        }
        else if(j >= 90){
          document.getElementById('progg2').innerHTML='100% Completed'; 
          document.getElementById('progg22').innerHTML='100% Completed'; 
          j=100;
          $('#cotcode-form').submit();
          return false;
        }

        j=(j+10);
      }, 500);
    });
  <?php } if(isset($_GET['taxcode'])){?>
    $('#btnTransfer4').click(function(){
      document.getElementById('taxcode-div').classList.add('d-none'); 
      document.getElementById('taxcode-footer').classList.add('d-none'); 

      document.getElementById('progbar3').classList.remove('d-none');


      document.getElementById('btnTransfer4').innerHTML='PROCESSING... <i class=\'fa fa-spinner fa-spin\'></i>'; 
      document.getElementById('btnTransfer4').setAttribute('readonly', true); 
      document.getElementById('btnTransfer4Stop').setAttribute('readonly', true); 

      var j=0; 
      setInterval(function(){
        document.getElementById('prog3').style.width=(j) + '%'; 
        if(j < 100){
          document.getElementById('progg3').innerHTML=(j) + '% Complete... <i class="fas fa-sync-alt fa-spin ml-2"></i>'; 
          document.getElementById('progg32').innerHTML=(j) + '% Complete'; 
        }
        else if(j >= 90){
          document.getElementById('progg3').innerHTML='100% Completed'; 
          document.getElementById('progg32').innerHTML='100% Completed'; 
          j=100;
          $('#taxcode-form').submit();
          return false;
        }

        j=(j+10);
      }, 500);
    });
  <?php } if(isset($_GET['antcode'])){?>
    $('#btnTransfer5').click(function(){
      document.getElementById('antcode-div').classList.add('d-none'); 
      document.getElementById('antcode-footer').classList.add('d-none'); 

      document.getElementById('progbar4').classList.remove('d-none');


      document.getElementById('btnTransfer5').innerHTML='PROCESSING... <i class=\'fa fa-spinner fa-spin\'></i>'; 
      document.getElementById('btnTransfer5').setAttribute('readonly', true); 
      document.getElementById('btnTransfer5Stop').setAttribute('readonly', true); 

      var j=0; 
      setInterval(function(){
        document.getElementById('prog4').style.width=(j) + '%'; 
        if(j < 100){
          document.getElementById('progg4').innerHTML=(j) + '% Complete... <i class="fas fa-sync-alt fa-spin ml-2"></i>'; 
          document.getElementById('progg42').innerHTML=(j) + '% Complete'; 
        }
        else if(j >= 90){
          document.getElementById('progg4').innerHTML='100% Completed'; 
          document.getElementById('progg42').innerHTML='100% Completed'; 
          j=100;
          $('#antcode-form').submit();
          return false;
        }

        j=(j+10);
      }, 500);
    });
  <?php } if(isset($_GET['final'])){?>
    $('#btnTransfer6').click(function(){
      document.getElementById('antcode-div').classList.add('d-none'); 
      document.getElementById('antcode-footer').classList.add('d-none'); 

      document.getElementById('progbar').classList.remove('d-none');


      document.getElementById('btnTransfer5').innerHTML='PROCESSING... <i class=\'fa fa-spinner fa-spin\'></i>'; 
      document.getElementById('btnTransfer5').setAttribute('readonly', true); 
      document.getElementById('btnTransfer5Stop').setAttribute('readonly', true); 

      var j=0; 
      setInterval(function(){
        document.getElementById('prog').style.width=(j) + '%'; 
        if(j < 100){
          document.getElementById('progg').innerHTML=(j) + '% Complete... <i class="fas fa-sync-alt fa-spin ml-2"></i>'; 
          document.getElementById('progg2').innerHTML=(j) + '% Complete'; 
        }
        else if(j >= 90){
          document.getElementById('progg').innerHTML='100% Completed'; 
          document.getElementById('progg2').innerHTML='100% Completed'; 
          j=100;
          $('#antcode-form').submit();
          return false;
        }

        j=(j+10);
      }, 500);
    });
  <?php }?>
</script>