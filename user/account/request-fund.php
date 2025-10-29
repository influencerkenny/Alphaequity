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
            <h1 class="m-0">Important Info</h1>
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
  $sqm=$cons->query("SELECT * FROM request_limit LIMIT 1");
  $rom=$sqm->fetch_object();

  if($sqm->num_rows == 0){
    $min=0;
    $max=0;
    $charges=0;
    $daily=0;
    $monthly=0;
  }
  else{
    $min=$rom->min_amount;
    $max=$rom->max_amount;
    $charges=0;//($rom->charges/100);
    $daily=$rom->daily_amount;
    $monthly=$rom->monthly_amount;
  }



  if(isset($_POST['btnNext3'])){
    $account=clean($_POST['account']);
    $sqk=$cons->query("SELECT beneficiaries.*, (SELECT email FROM users WHERE userid=beneficiaries.userid LIMIT 1) AS email FROM beneficiaries WHERE id='$account'");
    $rok=$sqk->fetch_object();
    if($sqk->num_rows == 0){
      $bname = 'UNKNOWN';
      $ac='';
      $email='';
    }
    else{
      $bname=upper($rok->beneficiary);
      $ac=$rok->beneficiary_userid;
      $email=lower($rok->email);
    }

    $amt=(float)$_POST['amt'];
    $chargeamt=(float)$amt * (float)$charges;
    $totamt=(float)$amt + (float)$chargeamt;

    if((float)$rowu->balance < (float)$chargeamt){
      $_SESSION['alert']=' Insufficient fund! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
      $res['status']='error';
      $res['message']='INSUFFICIENT FUND!';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./request-fund?error";</script>');
    }
    else{
      $detail='<strong>Sender A/C:</strong> '.$rowu->userid.'<br/>
              <strong>Sender Name:</strong> '.upper($rowu->fullname).'<br/>
              <strong>Phone No.:</strong> '.$rowu->phone.'<br/>
              <strong>Requested Amount:</strong> '.number_format($amt,2);

      $datetime=date('Y-m-d H:i:s');
      $trx = 'REQ/'.$rowu->id.date('dHis-my',strtotime($datetime));
      //////////INSERT INTO DEPOSIT TABLE
      $amtx=$rowu->currencycode.number_format($amt,2);
      $fname=abbr($rowu->fullname);
      $phone=trim($rowu->phone);

      $sqa=$cons->query("INSERT INTO requests SET 
        refno='$trx',
        userid='$ac',
        user_phone=(SELECT phone FROM users WHERE userid='$ac' LIMIT 1),
        amount='$amt',
        currency='$rowu->currency',
        description='$detail',
        sender_userid='$rowu->userid',
        status='0',
        created_at='$datetime'
      ");

      if(!$sqa){
        $_SESSION['alert']=' Request could not be completed! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
        $res['status']='error';
        $res['message']=upper('Request could not be completed!');

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./request-fund?error";</script>');
      }
      else{
        $update=$cons->query("UPDATE users SET balance=($rowu->balance - $chargeamt) WHERE id='$rowu->id'");

        $_SESSION['alert']=' Request Pending! <i class="ion ion-clock mr-1 mb-1"></i>';
        $res['status']='success';
        $res['message']=upper('Request Pending!');

        $_SESSION['msg']=$res;

        //////////INSERT INTO TRANSACTION TABLE
        $amtx=$rowu->currencycode.number_format($amt,2);
        $fname=abbr($rowu->fullname);

        ////////////send email to company
        $message='Dear '.abbr(sentence($bname)).', 
                  <p>The following User/Client has REQUESTED for the sum of '.$amtx.' from you..</p>
                  <p>See User/Client details below for further confirmation.</p>
                  <table id="tabx" class="table table-bordered table-hover table-striped table-sm">
                    <tr>
                      <td width="15%" nowrap="nowrap"><strong>Account Holder</strong></td>
                      <td>'.upper($rowu->fullname).'</td>
                    </tr>
                    <tr>
                      <td width="15%" nowrap="nowrap"><strong>Account Number</strong></td>
                      <td>'.$rowu->userid.'</td>
                    </tr>
                    <tr>
                      <td width="15%" nowrap="nowrap"><strong>Amount Requested</strong></td>
                      <td>'.$amtx.'</td>
                    </tr>
                    <tr>
                      <td width="15%" nowrap="nowrap"><strong>Charges</strong></td>
                      <td>'.$rowu->currencycode.number_format($chargeamt,2).'</td>
                    </tr>
                    <tr>
                      <td width="15%" nowrap="nowrap"><strong>Reference No.</strong></td>
                      <td>'.$trx.'</td>
                    </tr>
                    <tr>
                      <td width="15%" nowrap="nowrap"><strong>Date / Time</strong></td>
                      <td>'.date('d-m-Y H:i:s', strtotime($datetime)).'</td>
                    </tr>
                  </table><br /><br />';
          
        $subject = "Fund Request Alert | ".$sitetitle;
        $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                    <head>
                        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                        <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                    </head>

                    <body>
                    <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                    <strong><h2><u>Fund Request Alert</u></h2></strong><br />
                    <small style="font-size: 16px;">'.nl2br($message).'<br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';

        ////////////send email to sender
        $message2='Dear '.abbr(sentence($rowu->fullname)).', 
                  <p>Your REQUEST for the sum of '.$amtx.' to '.$bname.' | '.$ac.' has been received and currently undergoing verification.</p>
                  <p>You will be notify upon confirmation and also, your account will be credited with the above sum automatically once the recipient authorized it.</p>
                  <p>See details below as received.</p>
                  <table id="tabx" class="table table-bordered table-hover table-striped table-sm">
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
                      <td>The sum of '.$amtx.' was requested from '.$bname.', '.$ac.' | Charges: '.$rowu->currencycode.number_format($chargeamt,2).' | Ref. No.: '.$trx.'</td>
                    </tr>
                    <tr>
                      <td width="15%" nowrap="nowrap"><strong>Date / Time</strong></td>
                      <td>'.date('d-m-Y H:i:s', strtotime($datetime)).'</td>
                    </tr>
                  </table><br /><br />';
          
        $subject2 = "Fund Request - ".$sitetitle;
        $body2    = '<html xmlns="http://www.w3.org/1999/xhtml">
                    <head>
                        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                        <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                    </head>

                    <body>
                    <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                    <strong><h2><u>Fund Request</u></h2></strong><br />
                    <small style="font-size: 16px;">'.nl2br($message2).'<br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';
        

        /////SENDER            
        $sqa=$cons->query("INSERT INTO notifications SET 
          userid='$rowu->userid',
          subject='$subject2',
          description='$message2',
          note_type='3',
          created_at=NOW(), 
          status='0'
        ");


        /////RECEIVER            
        $sqa=$cons->query("INSERT INTO notifications SET 
          userid='$ac',
          subject='$subject',
          description='$message',
          note_type='3',
          created_at=NOW(), 
          status='0'
        ");



        //////SEND EMAIL/SMS ALERT//////////////////////////////////////////////
        if((int)$email_note == 1){
          if(!empty($email)){
            if(sendMail($subject, $body, $email)){}
          }

          sleep(1);

          if(!empty($rowu->email) && !is_null($rowu->email)){
            if(sendMail($subject2, $body2, $rowu->email)){}
          }
        }
        //////////////END OF EMAIL NOTIFICATION/////////////////////////////





        //////////SMS NOTIFICATION HERE//////////////////////////////////////
        if((int)$sms_note == 1){


        }
        //////////////////////////////////////////////////////////////////////
        die('<script>window.location.href="./request-fund?success&trx='.$trx.'";</script>');
      }
    }
  }


  if(isset($_REQUEST['success'])){
    $ref=clean($_REQUEST['trx']);

    $sqi=$cons->query("SELECT requests.*, (SELECT currency_symbol FROM currencies WHERE id=requests.currency LIMIT 1) AS cur, (SELECT currency_code FROM currencies WHERE id=requests.currency LIMIT 1) AS ccode, (SELECT fullname FROM users WHERE userid=requests.userid) AS beneficiary FROM requests WHERE refno='$ref'");
    $roi=$sqi->fetch_object();
    if($sqi->num_rows > 0){
      $table='<div class="text-center border-bottom pb-3 pt-3 text-success h4">
                <i class="ion ion-ios-checkmark-outline text-success" style="font-size: 65px;"></i><br>
                Fund Request Successful!
              </div>
              <div class="">
                <div class="text-center h4 mb-3 font-weight-bold">'.$rowu->currencycode.number_format($roi->amount,2).'<br><div class="h6 text-center">Amount Sent</div></div>
                <table class="table table-borderless table-sm text-sm w-100" style="font-size: 12px;">
                  <tr>
                    <td width="5%" nowrap="nowrap">
                      <strong>Account Name</strong></td>
                    <td class="text-right">'.upper($rowu->fullname).'</td>
                  </tr>
                  <tr>
                    <td width="5%" nowrap="nowrap">
                      <strong>Account Number</strong></td>
                    <td class="text-right">'.$roi->userid.'</td>
                  </tr>
                  <tr>
                    <td width="5%" nowrap="nowrap">
                      <strong>Date/Time</strong></td>
                    <td class="text-right">'.date('d M Y, H:i G', strtotime($roi->created_at)).'</td>
                  </tr>
                  <tr>
                    <td width="5%" nowrap="nowrap">
                      <strong>Amount</strong></td>
                    <td class="text-right">'.number_format($roi->amount,2).' '.$rowu->currencycode.'</td>
                  </tr>
                  <tr>
                    <td nowrap="nowrap" colspan="2">
                      <strong>Description</strong>
                      <p class="text-left mt-1">
                        Sent To: '.upper($roi->beneficiary).'<br>
                        Account Number: '.$roi->userid.'<br>
                        Requested Amount: '.$rowu->currencycode.number_format($roi->amount,2).'
                      </p>
                    </td>
                  </tr>
                </table>
                <div class="text-center mt-3 text-sm"><i>NOTE: '.$rowu->currencycode.number_format((float)$roi->amount,2).' will be credited into your account upon authorization!</i></div><hr />
              </div>';
    ?>
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Request Successful</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Request Successful</li>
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
                            <a href="./request" class="btn btn-primary w-100 rounded-0">Share</a>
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
        Request Unsuccessful!
      </div>

      <div class="alert text-secondary border-bottom pb-4">
        Oops!, Your Request could not be submitted at this time. Kindly try again later.
      </div>';
    ?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Request Failed</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Request</li>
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
                            <a href="./request" class="btn btn-primary w-100 rounded-0">Try Again</a>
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
    //////////DAILY LIMIT
    $sqm2=$cons->query("SELECT SUM(amount) AS daily FROM requests WHERE sender_userid='$rowu->userid' AND DATE_FORMAT(created_at, 'Y%-m%-d%')=DATE(NOW())");
    $rom2=$sqm2->fetch_object();
    $dailyamt = $rom2->daily;


    //////////MONTHLY LIMIT
    $sqm3=$cons->query("SELECT SUM(amount) AS monthly FROM requests WHERE sender_userid='$rowu->userid' AND DATE_FORMAT(created_at, 'Y%-m%')=DATE_FORMAT(DATE(NOW()), 'Y%-m%')");
    $rom3=$sqm3->fetch_object();
    $monthlyamt = $rom3->monthly;

    ?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3 class="m-0">Request Fund </h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Request Fund</li>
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
                  <h3 class="card-title font-weight-bold">Request Fund</h3>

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
                  <div class="col-12 col-md-6 offset-md-3">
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
                    </div>

                      <div class="card-body">
                        <div class="tab-content" id="custom-content-below-tabContent">
                          <div class="tab-pane fade show active" id="custom-content-existing" role="tabpanel" aria-labelledby="custom-content-existing-tab">
                            <?php if(isset($_SESSION['alert2'])){
                              echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
                              unset($_SESSION['msg']); 
                            }
                            ?>
                  
                            <div class="card-body p-0 text-dark">
                              <div class="bs-stepper p-0">
                                <div class="bs-stepper-header mb-4" role="tablist">
                                  <div class="step <?=((isset($_POST['__step1']) && (int)$_POST['__step1'] == 1)?'active':'')?>" data-target="#transfer-part">
                                    <button type="button" class="step-trigger pl-0 pt-0 pb-0 pr-1 bg-transparent" role="tab" aria-controls="transfer-part" id="transfer-part-trigger" <?=((isset($_POST['__step1']) && $_POST['__step1'] === '1')?'aria-selected="true"':'aria-selected="false" disabled="disabled"')?> aria-selected="true">
                                      <span class="bs-stepper-circle">1</span>
                                      <span class="bs-stepper-label">Amount</span>
                                    </bytton>
                                  </div>
                                  <div class="line"></div>
                                  <div class="step <?=((isset($_POST['__step1']) && (int)$_POST['__step1'] == 2)?'active':'')?>" data-target="#pin-part">
                                    <button type="button" class="step-trigger pl-1 pt-0 pb-0 pr-1 bg-transparent" role="tab" aria-controls="pin-part" id="pin-part-trigger" <?=((isset($_POST['__step1']) && $_POST['__step1'] === '2')?'aria-selected="true"':'aria-selected="false" disabled="disabled"')?>>
                                      <span class="bs-stepper-circle">2</span>
                                      <span class="bs-stepper-label">Recipient</span>
                                    </button>
                                  </div>
                                  <div class="line"></div>
                                  <div class="step <?=((isset($_POST['__step1']) && (int)$_POST['__step1'] == 3)?'active':'')?>" data-target="#summary-part">
                                    <button type="button" class="step-trigger pl-1 pt-0 pb-0 pr-1 bg-transparent" role="tab" aria-controls="summary-part" id="summary-part-trigger" <?=((isset($_POST['__step1']) && $_POST['__step1'] === '3')?'aria-selected="true"':'aria-selected="false" disabled="disabled"')?>>
                                      <span class="bs-stepper-circle">3</span>
                                      <span class="bs-stepper-label">Summary</span>
                                    </button>
                                  </div>
                                </div>

                                <div class="bs-stepper-content p-0">
                                  <div id="transfer-part" class="content <?=(!isset($_POST['__step1']) || (isset($_POST['__step1']) && (int)$_POST['__step1'] == 1)?'active':'')?>" role="tabpanel" aria-labelledby="transfer-part-trigger">

                                    <form method="post" onsubmit="javascript: if(parseFloat(document.getElementById('amt').value) <=0){document.getElementById('amt').classList.add('is-invalid'); return false;}">
                                      <div class="row">
                                        <div class="form-group col-md-12">
                                          <label class="w-100 lead font-weight-normal">Requesting Amount <span class="float-right text-danger font-weight-normal"><?php if(isset($_SESSION['alert2'])){echo $_SESSION['alert2']; unset($_SESSION['alert2']);}?></span></label>
                                          <input type="text" name="amt" id="amt" class="form-control rounded-0 amt h-54 text-dark" value="<?=(isset($_POST['amt'])?$_POST['amt']:'')?>" placeholder="0.00" min="<?=$min?>" max="<?=$max?>" required="required">
                                        </div>
                                      </div>
                                              
                                      <div class="mt-3 pt-3 text-right justify-content-end">
                                        <input type="hidden" name="__step1" id="step_11" value="2">
                                        <input type="hidden" name="__step2" value="1">
                                        <input type="hidden" name="ctype" id="ctype" value="<?=(isset($_POST['ctype'])?$_POST['ctype']:'')?>">
                                        <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnNext">Next <i class="fas fa-chevron-right ml-3"></i></button>
                                      </div>
                                    </form>
                                  </div>

                                  <div id="pin-part" class="content <?=((isset($_POST['__step1']) && (int)$_POST['__step1'] == 2)?'active':'')?>" role="tabpanel" aria-labelledby="pin-part-trigger">

                                    <?php 
                                      if(isset($_POST['amt'])){
                                        $amt=str_replace(array(', ', ' '), '', $_POST['amt']);
                                        $tot=((float)$dailyamt + (float)$amt);
                                        $totm=((float)$monthlyamt + (float)$amt);

                                        if((float)$tot > (float)$daily){
                                        ?>
                                          <div class="row">
                                            <div class="col-12">
                                              <div class="alert alert-danger text-center">
                                                <i class="ion-ios-information-outline fa-3x"></i><br>
                                                YOU HAVE EXCEEDED YOUR REQUEST LIMIT FOR THE DAY!
                                              </div>

                                              <form method="post" id="step3form">
                                                <div class="text-right justify-content-end">
                                                  <input type="hidden" name="__step1" id="step_11x" value="1">
                                                  <input type="hidden" name="__step2" value="1">
                                                  <input type="hidden" name="account" id="account" value="<?=(isset($_POST['account'])?$_POST['account']:'')?>">
                                                  <input type="hidden" name="amt" id="amt" value="<?=(isset($_POST['amt'])?$_POST['amt']:'')?>">
                                                  <button type="submit" class="btn btn-default rounded-0 pl-4 pr-4" name="btnPrev"><i class="fas fa-chevron-left mr-3"></i>Back</button>
                                                </div>
                                              </form>
                                            </div>
                                          </div>
                                        <?php
                                        }
                                        elseif((float)$totm > (float)$monthly){
                                        ?>
                                          <div class="row">
                                            <div class="col-12">
                                              <div class="alert alert-danger text-center">
                                                <i class="ion-ios-information-outline fa-3x"></i><br>
                                                YOU HAVE EXCEEDED YOUR REQUEST LIMIT FOR THE MONTH!
                                              </div>

                                              <form method="post" id="step3form">
                                                <div class="text-right justify-content-end">
                                                  <input type="hidden" name="__step1" id="step_11x" value="1">
                                                  <input type="hidden" name="__step2" value="1">
                                                  <input type="hidden" name="account" id="account" value="<?=(isset($_POST['account'])?$_POST['account']:'')?>">
                                                  <input type="hidden" name="amt" id="amt" value="<?=(isset($_POST['amt'])?$_POST['amt']:'')?>">
                                                  <button type="submit" class="btn btn-default rounded-0 pl-4 pr-4" name="btnPrev"><i class="fas fa-chevron-left mr-3"></i>Back</button>
                                                </div>
                                              </form>
                                            </div>
                                          </div>
                                        <?php
                                        }
                                        else{
                                        ?>
                                          <div class="row">
                                            <div class="form-group col-md-12">
                                              <label class="w-100 lead font-weight-normal">
                                                Recipient (Choose from list) 
                                              </label>
                                              <form method="post" id="form_acc">
                                                <select name="account" id="account" class="custom-select rounded-0 h-54 text-dark" onchange="javascript: document.getElementById('form_acc').submit();">
                                                  <option value="" selected="selected">Select</option>
                                                  <?php 
                                                  $sqz=$cons->query("SELECT * FROM beneficiaries WHERE userid='$rowu->userid' AND beneficiary_type='0' ORDER BY beneficiary ASC");
                                                  while($roz=$sqz->fetch_object()){
                                                  ?>
                                                    <option value="<?=$roz->id?>" <?=((isset($_POST['account']) && $_POST['account']==$roz->id)?'selected="selected"':'')?>><?=upper($roz->beneficiary)?></option>
                                                  <?php
                                                  }
                                                  ?>
                                                </select>
                                                <input type="hidden" name="__step1" id="step_11w" value="2">
                                                <input type="hidden" name="__step2" value="1">
                                                <input type="hidden" name="amt" id="amt" value="<?=(isset($_POST['amt'])?$_POST['amt']:'')?>">

                                              <div class="mt-3 pt-3 border-top text-right justify-content-end <?=((isset($_POST['account']) && !empty($_POST['account']))?'d-none':'')?>">
                                                <button type="submit" class="btn btn-default rounded-0 pl-5 pr-5" name="btnPrev" onclick="javascript: document.getElementById('step_11w').value='1';"><i class="fas fa-chevron-left mr-3"></i>Back</button>
                                              </div>
                                              </form>
                                            </div>
                                          </div>

                                          <?php if(isset($_POST['account']) && !empty($_POST['account'])){?>
                                            <form method="post" id="step2form" onsubmit="javascript: document.getElementById('btnNext2').setAttribute('disabled', true);">
                                              <div class="row">
                                                <div class="form-group col-12 w-100">
                                                  <div class="row">
                                                    <?php 
                                                    $j=1;
                                                    $acc = clean($_POST['account']);

                                                    $sqr=$cons->query("SELECT * FROM beneficiaries WHERE id='$acc'");
                                                    while($ror=$sqr->fetch_object()){
                                                    ?>
                                                      <div class="col-12 mb-3">
                                                        <div class="card card-body">
                                                          <ul class="nav flex-column">
                                                            <li class="pt-2 pb-2 lead">
                                                              Recipient Name 
                                                              <span class="float-right text-muted font-weight-normal">
                                                                <?=upper($ror->beneficiary)?>
                                                              </span>
                                                            </li>
                                                            <li class="pt-2 pb-2 lead">
                                                              Account Number
                                                              <span class="float-right text-muted font-weight-normal">
                                                                <?=trim($ror->beneficiary_userid)?>
                                                              </span>
                                                            </li>
                                                            <!-- <li class="pt-2 pb-2">
                                                              A/C Name 
                                                              <span class="float-right text-dark font-weight-bold">
                                                                <?=upper($ror->account_name)?>
                                                              </span>
                                                            </li> -->
                                                          </ul>
                                                        </div>

                                                        <div class="card card-body pl-3 pr-3 pt-2 pb-2 bg-light">
                                                          <div class="text-lg">
                                                            Amount
                                                            <span class="float-right" style="letter-spacing: -1.1px; font-weight: 500; font-size: 24px;">
                                                              <?=(isset($_POST['amt'])?number_format($_POST['amt'],2):'0.00').' '.$rowu->currencycode?>
                                                            </span> 
                                                          </div>
                                                        </div>                                                
                                                      </div>
                                                    <?php
                                                      $j++;
                                                    }
                                                    ?>
                                                  </div>
                                                </div>
                                              </div>
                                                    
                                              <div class="text-right justify-content-end">
                                                <input type="hidden" name="__step1" id="step_11x" value="3">
                                                <input type="hidden" name="__step2" value="1">
                                                <input type="hidden" name="account" id="account" value="<?=(isset($_POST['account'])?$_POST['account']:'')?>">
                                                <input type="hidden" name="amt" id="amt" value="<?=(isset($_POST['amt'])?$_POST['amt']:'')?>">
                                                <input type="hidden" name="btnNext2" value="btnNext2">
                                                <button type="submit" class="btn btn-default rounded-0 pl-4 pr-4" name="btnPrev" onclick="javascript: document.getElementById('step_11x').value='1';"><i class="fas fa-chevron-left mr-3"></i>Back</button>
                                                <button type="submit" class="btn btn-primary rounded-0 pl-3 pr-3 text-uppercase" id="btnNext2" onclick="javascript: document.getElementById('step_11x').value='3';">Proceed <i class="fas fa-chevron-right ml-3"></i></button>
                                              </div>
                                            </form>
                                          <?php }?>

                                        <?php 
                                        }
                                      }
                                    ?>
                                  </div>


                                  <div id="summary-part" class="content <?=((isset($_POST['__step1']) && (int)$_POST['__step1'] == 3)?'active':'')?>" role="tabpanel" aria-labelledby="summary-part-trigger">

                                    <?php 
                                    if(isset($_POST['__step1']) && (int)$_POST['__step1']==3 && isset($_POST['account'])){
                                      $account=clean($_POST['account']);
                                      $amt=(float)$_POST['amt'];

                                      $sqr=$cons->query("SELECT * FROM beneficiaries WHERE id='$account'");
                                      $ror=$sqr->fetch_object();

                                      if($sqr->num_rows == 0){
                                        $_SESSION['alert2']=' Invalid User Account! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
                                        $res['status']='error';
                                        $res['message']='INCORRECT BENEFICIARY ACCOUNT';

                                        $_SESSION['msg']=$res;
                                        ?>
                                        <form method="post" id="step3form">
                                          <input type="hidden" name="__step1" id="step_11" value="2">
                                          <input type="hidden" name="__step2" value="1">
                                          <input type="hidden" name="account" id="account" value="<?=(isset($_POST['account'])?$_POST['account']:'')?>">
                                          <input type="hidden" name="amt" id="amt" value="<?=(isset($_POST['amt'])?$_POST['amt']:'')?>">
                                        </form>
                                        <?php
                                        die('<script>javascript: document.getElementById("step3form").submit();</script>');
                                      }
                                      else{
                                    ?>
                                      <form method="post" id="step3form" onsubmit="javascript: document.getElementById('btnNext3').setAttribute('disabled', true);">
                                        <div class="row">
                                          <div class="form-group col-md-12 mt-4">
                                            <h6><label>REQUEST SUMMARY</label></h6>
                                            <div class="w-100">
                                              <ul class="nav flex-column text-lg">
                                                <li class="nav-item ">
                                                  <span class="nav-link pl-0 pr-0">
                                                    <span class="float-right text-secondary"><i class="ion ion-person"></i></span>
                                                    <strong class="text-sm">Recipient Name </strong>
                                                    <br><?=upper($ror->beneficiary)?>
                                                  </span>
                                                </li>
                                                <li class="nav-item">
                                                  <span class="nav-link pl-0 pr-0">
                                                    <span class="float-right text-secondary"><i class="ion ion-ios-filing-outline"></i></span>
                                                    <strong class="text-sm">Account Number </strong>
                                                    <br><?=$ror->beneficiary_userid?>
                                                  </span>
                                                </li>
                                                <li class="nav-item">
                                                  <span class="nav-link pl-0 pr-0">
                                                    <span class="float-right text-secondary"><?=$rowu->currencycode?></span>
                                                    <strong class="text-sm">Amount (Requested)</strong>
                                                    <br><span class="h3"><?=number_format($amt,2)?></span>
                                                  </span>
                                                </li>
                                              </ul>
                                            </div>
                                          </div>
                                        </div>
                                                
                                        <div class="mt-3 pt-3 border-top text-right justify-content-end">
                                          <input type="hidden" name="__step1" id="step_11k" value="4">
                                          <input type="hidden" name="__step2" value="1">
                                          <input type="hidden" name="account" id="account" value="<?=(isset($_POST['account'])?$_POST['account']:'')?>">
                                          <input type="hidden" name="amt" id="amt" value="<?=(isset($_POST['amt'])?$_POST['amt']:'')?>">
                                          <button type="submit" class="btn btn-default rounded-0 pl-4 pr-4" name="btnPrev" onclick="javascript: document.getElementById('acc_name').removeAttribute('required'); document.getElementById('step_11k').value='2';"><i class="fas fa-chevron-left mr-3"></i>Back</button>
                                          <input type="hidden" name="btnNext3" value="btnNext3">
                                          <button type="submit" class="btn btn-primary rounded-0 pl-3 pr-3 text-uppercase" id="btnNext3" onclick="javascript: document.getElementById('acc_name').setAttribute('required', true); document.getElementById('step_11k').value='4';">Submit Request</button>
                                        </div>
                                      </form>
                                    <?php 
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
                  </div>













                </div>
              </div>
            </div>
          </div>

        </div>
      </section>
    <?php 
  }
//}
?>

