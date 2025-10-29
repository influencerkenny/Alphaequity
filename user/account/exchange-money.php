<?php 
  /////get exchange rate
  $sqc=$cons->query("SELECT rate FROM currencies WHERE currency_code='EUR'");
  $roc=$sqc->fetch_object();
  if($sqc->num_rows == 0){
    $eur='1.08';
  }
  else{
    $eur=$roc->rate;
  }

  $sqc2=$cons->query("SELECT rate FROM currencies WHERE id='$rowu->currency'");
  $roc2=$sqc2->fetch_object();
  if($sqc2->num_rows == 0){
    $usd='1';
  }
  else{
    $usd=$roc2->rate;
  }


  $sqc3=$cons->query("SELECT *, (SELECT SUM(amount) FROM transactions WHERE userid='$rowu->userid' AND operation_type='2' AND transaction_type='9' AND status='1' AND DATE_FORMAT(created_at, '%Y-%m-%d')=DATE(NOW())) AS totdailyused, (SELECT SUM(amount) FROM transactions WHERE userid='$rowu->userid' AND operation_type='2' AND transaction_type='9' AND status='1' AND DATE_FORMAT(created_at, '%Y-%m')=MONTH(NOW())) AS totmnthlyused FROM transfer_charges WHERE title='EXCHANGE' LIMIT 1");

  $roc3=$sqc3->fetch_object();
  if($sqc3->num_rows == 0){
    $charges='0';
    $minamt=0;
    $maxamt=0;
    $dailylimit=0;
    $monthlylimit=0;
    $totdailyused=0;
    $totmonthlyused=0;

    $dailyremain=0;
    $totmonthlyremain=0;
  }
  else{
    $charges=$roc3->charges;
    $minamt=$roc3->min_amount;
    $maxamt=$roc3->max_amount;
    $dailylimit=$roc3->daily_limit;
    $monthlylimit=$roc3->monthly_limit;

    $totdailyused=$roc3->totdailyused;
    $totmonthlyused=$roc3->totmnthlyused;

    $dailyremain=($dailylimit - $roc3->totdailyused);
    $monthlyremain=($monthlylimit - $totmonthlyused);
  }


  if(isset($_POST['amteur'])){
    $ctype=clean($_POST['ctype']);
    $usdamt=str_replace(array(' ',','), '', clean($_POST['amtusd']));
    $euramt=str_replace(array(' ',','), '', clean($_POST['amteur']));

    $charged = ($usdamt * ($charges / 100));
    $totcharges=($usdamt + $charged);


    if((float)$dailyremain <= 0){
      $_SESSION['alert']='<div class="alert alert-danger text-lg"><button type="button" class="close" data-dismiss="alert"><i class="fa fa-times"></i></button>Your have reached your daily exchange limit! <i class="ion ion-ios-information-outline mr-1 mb-1"></i></div>';
      $res['status']='error';
      $res['message']=upper('Your have reached your daily exchange limit!');

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./exchange-money?error";</script>');
    }
    elseif((float)$monthlyremain <= 0){
      $_SESSION['alert']='<div class="alert alert-danger text-lg"><button type="button" class="close" data-dismiss="alert"><i class="fa fa-times"></i></button>Your have reached your monthly exchange limit! <i class="ion ion-ios-information-outline mr-1 mb-1"></i></div>';
      $res['status']='error';
      $res['message']=upper('Your have reached your monthly exchange limit!');

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./exchange-money?error";</script>');
    }
    else{
      $trx = 'EXG/'.$rowu->id.date('dHis-my');

      ////////////UPDATE USERR BALANCE
      if((int)$ctype == 2){
        $oldbal=$rowu->euro_balance;
        $ccode='EUR';
        $toccode=upper($rowu->currencycode);

        $squ=$cons->query("UPDATE users SET euro_balance=($rowu->euro_balance - $totcharges) WHERE userid='$rowu->userid'");

        $sqe=$cons->query("UPDATE users SET balance=($rowu->balance + $euramt) WHERE id='$rowu->id'");
      }
      else{
        $oldbal=$rowu->balance;
        $ccode=upper($rowu->currencycode);
        $toccode='EUR';
        $squ=$cons->query("UPDATE users SET balance=($rowu->balance - $totcharges) WHERE userid='$rowu->userid'");

        $sqe=$cons->query("UPDATE users SET euro_balance=($rowu->euro_balance + $euramt) WHERE id='$rowu->id'");
      }

      if($squ){
        ///////////////////SENDER
        $sqa=$cons->query("INSERT INTO transactions SET 
          refno='$trx',
          userid='$rowu->userid',
          current_balance='$oldbal',
          operation_type='2',
          currency='$rowu->currency',
          charges='$charged',
          amount='$usdamt',
          new_balance=($oldbal - $totcharges),
          description='The Sum of ".number_format($totcharges,2)." ".$ccode." was debited from your account (exchange charges inclusive) to ".$toccode." Account | Ref. No.: ".$trx." | Charges: ".$charged." ".$ccode."',
          receiver_userid='$rowu->userid',
          transaction_type='9', 
          status='1', 
          created_at=NOW()
        ");

        if(!$sqa){
          //////////REVISED USER TRANSACTION
          if((int)$ctype==2){
            $sqe4=$cons->query("UPDATE users SET euro_balance='$oldbal' WHERE id='$rowu->id'");
          }
          else{
            $sqe4=$cons->query("UPDATE users SET balance='$oldbal' WHERE id='$rowu->id'");
          }

          $_SESSION['alert']='<div class="alert alert-danger text-lg"><button type="button" class="close" data-dismiss="alert"><i class="fa fa-times"></i></button>Money Exchange could not be completed! <i class="ion ion-ios-information-outline mr-1 mb-1"></i></div>';
          $res['status']='error';
          $res['message']=upper('Money Exchange could not be completed!');

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./exchange-money?error";</script>');
        }
        else{
          ///////SAVE SESSION TO AVOID DUPLICATE 
          $_SESSION['trx']=$trx;

          $trx2 = 'EXG/'.$rowu->id.date('dHis-my');

          /////////////////RECEIVER 
          $sqa2=$cons->query("INSERT INTO transactions SET 
            refno='$trx2',
            userid='$rowu->userid',
            current_balance='$oldbal',
            operation_type='1',
            currency='$rowu->currency',
            charges='0',
            amount='$euramt',
            new_balance=($oldbal + $euramt),
            description='The Sum of ".number_format($euramt,2)." ".$toccode." was credited into ".$toccode." Account | Ref. No.: ".$trx2." | Charges: 0.00 ".$ccode."',
            receiver_userid='$rowu->userid',
            transaction_type='9', 
            status='1', 
            created_at=NOW()
          ");

          ///////////////////USER LOGS
          userLogs($rowu->userid, 'MONEY EXCHANGE', $geoplugin, $browser, $cons);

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
                  <td>Your account has been DEBITED with the Sum of '.$totcharges.' '.$ccode.' to your '.$toccode.' Account | Ref. No.: '.$trx.'</td>
                </tr>
                <tr>
                  <td width="15%" nowrap="nowrap"><strong>Current Balance</strong></td>
                  <td>'.number_format(((float)$rowu->balance - (float)$totcharges),2).' '.$ccode.'</td>
                </tr>
                <tr>
                  <td width="15%" nowrap="nowrap"><strong>Date / Time</strong></td>
                  <td>'.date('d-m-Y H:i:s').'</td>
                </tr>
              </table>';
            
          $subject2 = "Money Exchange | ".$sitetitle;
          $body2    = '<html xmlns="http://www.w3.org/1999/xhtml">
                      <head>
                          <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                          <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                          <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                      </head>

                      <body>
                      <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                      <h5><u><strong>Money Exchange</strong></u></h5>
                      <small style="font-size: 16px;">Your account has been debited with the sum '.$totcharges.' to your '.$toccode.'Account | '.$sitetitle.'. </small>'.
                      nl2br($message2).'<br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';





          ////////////send email to reciever
          $message='<table id="tabx" class="table table-bordered table-hover table-striped table-sm">
                <tr>
                  <td width="15%" nowrap="nowrap"><strong>Account Holder</strong></td>
                  <td>'.upper($rowu->userid).'</td>
                </tr>
                <tr>
                  <td width="15%" nowrap="nowrap"><strong>Account Number</strong></td>
                  <td>***********'.substr($rowu->userid, strlen($rowu->userid)-4, 4).'</td>
                </tr>
                <tr>
                  <td width="15%" nowrap="nowrap"><strong>Description</strong></td>
                  <td>Your '.$toccode.' Account has been CREDITED with the Sum of '.number_format($euramt,2).' '.$toccode.' from your '.$ccode.' Account | Ref. No.: '.$trx2.'</td>
                </tr>
                <tr>
                  <td width="15%" nowrap="nowrap"><strong>Current Balance</strong></td>
                  <td>'.number_format(((float)$oldbal + (float)$euramt),2).' '.$toccode.'</td>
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
                      <small style="font-size: 16px;">Your '.$toccode.' Account has been CREDITED with the Sum of '.number_format($euramt,2).' '.$toccode.' from your '.$ccode.' Account | Ref. No.: '.$trx2.' | '.$sitetitle.'. </small>'.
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
            userid='$rowu->userid',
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
            if(!empty($rowu->phone) && !is_null($rowu->phone)){
              $sms2='Your Account has been debited with the sum '.number_format($usdamt,2).' '.$ccode.' | Ref. No.: '.$trx;
              if(sendSMS($rowu->phone, $sms2)){}
            }
          }
          //////////////////////////////////////////////////////////////////////


          //$_SESSION['alert']=' Transfer Completed! <i class="ion ion-checkmark-circled mr-1 mb-1"></i>';
          $res['status']='success';
          $res['message']=upper('Money Exchange Completed!');

          $_SESSION['msg']=$res;

          die('<script>window.location.href="./exchange-money?success&trx='.md5($trx).'";</script>');
        }
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger text-lg"><button type="button" class="close" data-dismiss="alert"><i class="fa fa-times"></i></button>Money Exchange could not be completed! <i class="ion ion-ios-information-outline mr-1 mb-1"></i></div>';
        $res['status']='error';
        $res['message']=upper('Money Exchange could not be completed!');

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./exchange-money?error";</script>');
      }
    }
  }

?>
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3 class="m-0">Exchange Money </h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Exchange Money</li>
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
                              Money Exchange Successful!
                            </div>
                            <div class="text-dark">
                              <div class="text-center h4 mb-3 font-weight-bold">'.$roi->cur.number_format($roi->amount,2).'<br><div class="h6 text-center">Amount Sent</div></div>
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
                      Money Exchange Unsuccessful!
                    </div>

                    <div class="alert text-secondary border-bottom pb-4">
                      Oops!, Your Money Exchange could not be completed at this time. Kindly try again later.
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
                                          <a href="./exchange-money" class="btn bg-info w-100 rounded-0">Try Again</a>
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

                          <form method="post" onsubmit="javascript: document.getElementById('loading').classList.remove('fa-exchange-alt'); document.getElementById('loading').classList.add('fa-spinner'); document.getElementById('loading').classList.add('fa-spin'); document.getElementById('btnUSDExchange').setAttribute('disabled', true);">
                            <div class="row text-dark">
                              <div class="form-group col-md-12 <?=(!isset($_POST['ctype'])?'':'d-none')?>">
                                <h5  class="lead mb-3 text-uppercase">Exchange From</h5>
                                <select name="ctype" id="ctype" class="custom-select rounded-0 h-54 text-dark" required="required" onchange="javascript: 
                                    if(this.value === '1'){
                                      document.getElementById('amtusd').value=''; 
                                      document.getElementById('amteur').value=''; 
                                      document.getElementById('amtusd').removeAttribute('readonly');
                                      document.getElementById('amtusd').setAttribute('min', '<?=$minamt?>');
                                      document.getElementById('amtusd').setAttribute('max', '<?=$maxamt?>');
                                      document.getElementById('amtusd').focus(); 
                                      document.getElementById('curtype').innerHTML='EUR (&euro;)';
                                      document.getElementById('usd-exchange').classList.remove('d-none');
                                    }else if(this.value === '2'){
                                      document.getElementById('amtusd').value=''; 
                                      document.getElementById('amteur').value=''; 
                                      document.getElementById('amtusd').removeAttribute('readonly');
                                      document.getElementById('amtusd').setAttribute('min', '<?=$minamt?>');
                                      document.getElementById('amtusd').setAttribute('max', '<?=$maxamt?>');
                                      document.getElementById('amtusd').focus(); 
                                      document.getElementById('curtype').innerHTML='<?=upper($rowu->currencycode)?> (<?=$rowu->currencysymbol?>)';
                                      document.getElementById('usd-exchange').classList.remove('d-none');
                                    }else{
                                      document.getElementById('amtusd').value=''; 
                                      document.getElementById('amteur').value=''; 
                                      document.getElementById('amtusd').setAttribute('readonly', true); 
                                      document.getElementById('amtusd').setAttribute('max', '0'); 
                                      document.getElementById('curtype').innerHTML='';
                                      document.getElementById('usd-exchange').classList.add('d-none');
                                    }">
                                  <option value="" selected="selected">Select</option>
                                  <option value="1" <?=((isset($_POST['ctype']) && $_POST['ctype']=='1')?'selected="selected"':'')?>><?=upper($rowu->currencycode)?> BALANCE : <?=number_format($rowu->balance,2)?></option>
                                  <option value="2" <?=((isset($_POST['ctype']) && $_POST['ctype']=='2')?'selected="selected"':'')?>>EUR BALANCE : <?=number_format($rowu->euro_balance,2)?></option>
                                </select>
                              </div>

                              <div class="form-group col-12 mb-5">
                                <label>AMOUNT</label>
                                <input type="number" name="amtusd" id="amtusd" class="form-control rounded-0 h-54 amt" value="<?=(isset($_POST['amtusd'])?$_POST['amtusd']:'')?>" placeholder="0.00" required="required" readonly oninput="javascript: if(this.value.length > 0){ if(document.getElementById('ctype').value==='2'){var amt=this.value; document.getElementById('amteur').value=parseFloat(parseFloat(amt) * <?=$eur?>).toFixed(2);}else{var amt=this.value; document.getElementById('amteur').value=parseFloat(parseFloat(amt) / <?=$eur?>).toFixed(2);}}else{document.getElementById('amteur').value='';}">
                              </div>


                              <div class="form-group col-md-12 <?=(!isset($_POST['userid'])?'d-none':'')?>" id="usd-exchange">
                                <div class="row">
                                  <h5 class="lead mb-4 col-12">
                                    EXCHANGE TO <span id="curtype">EUR (&euro;)</span>
                                  </h5>

                                  <div class="form-group col-12">
                                    <label>AMOUNT (EUR)</label>
                                    <input type="text" name="amteur" id="amteur" class="form-control rounded-0 h-54 amt" placeholder="0.00" value="<?=(isset($_POST['amteur'])?$_POST['amteur']:'')?>" required="required" readonly>
                                  </div>
                                </div>

                                <div class="row mt-3">
                                  <div class="col-12">
                                    <h6 class="lead text-info">NOTE: <?=$charges?>%  will be charged for Money Exchange!</h6>
                                  </div>
                                </div>

                                <div class="row mt-3 pt-4 border-top">
                                  <div class="form-group col-12">
                                    <div class="d-flex d-flex-column">
                                      <button type="button" class="btn btn-danger rounded-0 w-100" onclick="javascript: window.location.href='./';">
                                        Close
                                      </button>
                                      <button type="submit" class="btn bg-info rounded-0 w-100 text-uppercase text-lg" name="btnUSDExchange" id="btnUSDExchange">
                                        EXCHANGE MONEY <i class="fas fa-exchange-alt ml-3" id="loading"></i>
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
      
