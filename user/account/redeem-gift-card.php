<?php 

  if(isset($_POST['giftcard'])){
    $giftcard=clean($_POST['giftcard']);

    $sqg=$cons->query("SELECT *, (SELECT currency_code FROM currencies WHERE id=giftcard.currency LIMIT 1) AS cur FROM giftcard WHERE code='$giftcard'");
    $rog=$sqg->fetch_object();

    if($sqg->num_rows == 0){
      $_SESSION['alert']='<div class="alert alert-danger text-lg"><button type="button" class="close" data-dismiss="alert"><i class="fa fa-times"></i></button>Incorrect Gift Card Code! <i class="ion ion-ios-information-outline ml-1 mb-1"></i></div>';
      $res['status']='error';
      $res['message']=upper('Incorrect Gift Card Code!');

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./redeem-gift-card?error";</script>');
    }
    elseif((int)$rog->status > 0){
      $_SESSION['alert']='<div class="alert alert-danger text-lg"><button type="button" class="close" data-dismiss="alert"><i class="fa fa-times"></i></button>Gift Card already Redeemed! <i class="ion ion-ios-information-outline ml-1 mb-1"></i></div>';
      $res['status']='error';
      $res['message']=upper('Gift Card already Redeemed!');

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./redeem-gift-card?error";</script>');
    }
    else{
      $trx = 'GFC/'.$rowu->id.date('dHis-my');

      ////////////UPDATE USERR BALANCE
      if(substr($rog->cur,0,3) == 'EUR'){
        $oldbal=$rowu->euro_balance;
        $ccode='EUR';
        $squ=$cons->query("UPDATE users SET euro_balance=($rowu->euro_balance + $rog->amount) WHERE userid='$rowu->userid'");
      }
      else{
        $oldbal=$rowu->balance;
        $ccode='USD';
        $squ=$cons->query("UPDATE users SET balance=($rowu->balance + $rog->amount) WHERE userid='$rowu->userid'");
      }

      if($squ){
        $sqe=$cons->query("UPDATE giftcard SET status='1', used_by='$rowu->userid', used_at=NOW() WHERE id='$rog->id'");
        ///////////////////SENDER
        $sqa=$cons->query("INSERT INTO transactions SET 
          refno='$trx',
          userid='$rowu->userid',
          current_balance='$oldbal',
          operation_type='1',
          currency=(SELECT currency FROM giftcard WHERE id='$rog->id' LIMIT 1),
          charges='0.00',
          amount='$rog->amount',
          new_balance=($oldbal + $rog->amount),
          description='The Sum of ".number_format($rog->amount,2)." ".$ccode." was credited into your ".$ccode." Account | Ref. No.: ".$trx." | Charges: 0.00 ".$ccode."',
          receiver_userid='$rowu->userid',
          transaction_type='10', 
          status='1', 
          created_at=NOW()
        ");

        if(!$sqa){
          //////////REVISED USER TRANSACTION
          if(substr($rog->cur,0,3)=='EUR'){
            $sqe4=$cons->query("UPDATE users SET euro_balance='$oldbal' WHERE id='$rowu->id'");
          }
          else{
            $sqe4=$cons->query("UPDATE users SET balance='$oldbal' WHERE id='$rowu->id'");
          }

          $_SESSION['alert']='<div class="alert alert-danger text-lg"><button type="button" class="close" data-dismiss="alert"><i class="fa fa-times"></i></button>Gift Card could not be redeemed! <i class="ion ion-ios-information-outline mr-1 mb-1"></i></div>';
          $res['status']='error';
          $res['message']=upper('Gift Card could not be redeemed!');

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./redeem-gift-card?error";</script>');
        }
        else{
          ///////SAVE SESSION TO AVOID DUPLICATE 
          $_SESSION['trx']=$trx;
          $descr='REDEEM GIFT CARD';

          ///////////////////USER LOGS
          userLogs($rowu->userid, $descr, $geoplugin, $browser, $cons);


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
                  <td>Your account has been CREDITED with the Sum of '.$rog->amount.' '.$ccode.' into your '.$ccode.' Account | Ref. No.: '.$trx.'</td>
                </tr>
                <tr>
                  <td width="15%" nowrap="nowrap"><strong>Current Balance</strong></td>
                  <td>'.number_format(((float)$oldbal + (float)$rog->amount),2).' '.$ccode.'</td>
                </tr>
                <tr>
                  <td width="15%" nowrap="nowrap"><strong>Date / Time</strong></td>
                  <td>'.date('d-m-Y H:i:s').'</td>
                </tr>
              </table>';
            
          $subject2 = "Gift Card Redemption | ".$sitetitle;
          $body2    = '<html xmlns="http://www.w3.org/1999/xhtml">
                      <head>
                          <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                          <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                          <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                      </head>

                      <body>
                      <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                      <h5><u><strong>Gift Card</strong></u></h5>
                      <small style="font-size: 16px;">Your '.$ccode.' account has been credited with the sum '.$rog->amount.' | '.$sitetitle.'. </small>'.
                      nl2br($message2).'<br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';

          //////////////SENDER NOTE
          $sqa=$cons->query("INSERT INTO notifications SET 
            userid='$rowu->userid',
            subject='$subject2',
            description='$message2',
            note_type='2',
            created_at=NOW(), 
            status='0'
          ");


          //////SEND EMAIL/SMS ALERT//////////////////////////////////////////////
          if((int)$email_note == 1){
            if(!empty($rowu->email) && !is_null($rowu->email)){
              if(sendMail($subject2, $body2, $rowu->email)){}
            }
          }
          //////////////END OF EMAIL NOTIFICATION/////////////////////////////


          //////////SMS NOTIFICATION HERE//////////////////////////////////////
          if((int)$sms_note == 1){
            if(!empty($rowu->phone) && !is_null($rowu->phone)){
              $sms2='Your Account has been credited with the sum '.number_format($rog->amount,2).' '.$ccode.' | Ref. No.: '.$trx;
              if(sendSMS($rowu->phone, $sms2)){}
            }
          }
          //////////////////////////////////////////////////////////////////////



          //$_SESSION['alert']=' Transfer Completed! <i class="ion ion-checkmark-circled mr-1 mb-1"></i>';
          $res['status']='success';
          $res['message']=upper('Your Gift Card has been Redeemed successfully!');

          $_SESSION['msg']=$res;

          die('<script>window.location.href="./redeem-gift-card?success&trx='.md5($trx).'";</script>');
        }
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger text-lg"><button type="button" class="close" data-dismiss="alert"><i class="fa fa-times"></i></button>Gift Card could not be redeemed! <i class="ion ion-ios-information-outline mr-1 mb-1"></i></div>';
        $res['status']='error';
        $res['message']=upper('Gift Card could not be redeemed!');

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./redeem-gift-card?error";</script>');
      }
    }
  }

?>
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3 class="m-0">Redeem Gift Card</h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Redeem Gift Card</li>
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

                if(isset($_REQUEST['success'])){
                  $ref=clean($_REQUEST['trx']);

                  $sqi=$cons->query("SELECT transactions.*, (SELECT currency_symbol FROM currencies WHERE id=transactions.currency LIMIT 1) AS cur, (SELECT currency_code FROM currencies WHERE id=transactions.currency LIMIT 1) AS ccode, (SELECT fullname FROM users WHERE userid=transactions.receiver_userid) AS beneficiary FROM transactions WHERE md5(refno)='$ref'");
                  $roi=$sqi->fetch_object();
                  if($sqi->num_rows > 0){
                    $table='<div class="text-center border-bottom pb-3 pt-3 text-success h4">
                              <i class="ion ion-ios-checkmark-outline text-success" style="font-size: 65px;"></i><br>
                              Gift Card Successfully Used!
                            </div>
                            <div class="">
                              <div class="text-center h4 mb-3 font-weight-bold">'.$roi->cur.number_format($roi->amount,2).'<br><div class="h6 text-center">Amount Credited</div></div>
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
                                    <strong>Charges</strong></td>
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
                                        <!-- <div class="col-md-6 col-12 mb-3">
                                          <a href="javascript: void();" class="btn bg-info w-100 rounded-0 text-uppercase" onclick="javascript: return printReceipt('<?=$ref?>', '<?=md5($rowu->id)?>');">Print<i class="fas fa-print ml-3"></i></a> 
                                        </div> -->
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
                }
                elseif(isset($_REQUEST['error'])){
                  $table ='<div class="text-center pb-3 pt-3 text-danger h4">
                      <i class="fa fa-times-circle text-danger" style="font-size: 65px;"></i><br>
                      Gift Card was Unsuccessful!
                    </div>

                    <div class="alert text-secondary border-bottom pb-4">
                      Oops!, Your Gift Card could not be completed at this time. Kindly try again later.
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
                                          <a href="./" class="btn bg-info w-100 rounded-0">Go to Dashboard</a>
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
                  <div class="card">
                    <div class="card-body p-md-5">
                        <!-- <h3 class="lead font-weight-bold text-uppercase mb-4">Exchange Money</h3> -->
                        <div class="col-12 col-md-6 offset-md-3">
                          <?php if(isset($_SESSION['alert'])){
                            echo upper($_SESSION['alert']);  
                            echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
                            unset($_SESSION['alert']); 
                            unset($_SESSION['msg']); 
                          }
                          ?>

                          <form method="post" onsubmit="javascript: document.getElementById('loading').classList.remove('fa-check-circle'); document.getElementById('loading').classList.add('fa-spinner'); document.getElementById('loading').classList.add('fa-spin'); document.getElementById('btnGiftCard').setAttribute('disabled', true);">
                            <div class="row">
                              <div class="form-group col-12 mb-3">
                                <label>GIFT CARD CODE <span class="text-danger">*</span></label>
                                <input type="text" name="giftcard" id="giftcard" class="form-control rounded-0 h-54" placeholder="XXXX-XXXX-XXXX-XXXX" required="required">
                              </div>

                              <div class="form-group col-md-12 mt-4">
                                <div class="row">
                                  <div class="form-group col-12">
                                    <div class="d-flex d-flex-column">
                                      <button type="submit" class="btn bg-info rounded-0 w-100 text-uppercase h-54" name="btnGiftCard" id="btnGiftCard">
                                        <i class="fas fa-check-circle mr-2" id="loading"></i>REDEEM 
                                      </button>
                                      <button type="button" class="btn btn-danger rounded-0 w-100 h-54" onclick="javascript: window.location.href='./';">
                                        Close
                                      </button>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </form>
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
      
