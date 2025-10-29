<?php 
$res=array();
  if(isset($_POST['btnNext3'])){
    $account=clean($_POST['account']);
    $sqk=$cons->query("SELECT * FROM company_accounts WHERE id='$account'");
    $rok=$sqk->fetch_object();
    if($sqk->num_rows == 0){
      $bank = 'UNKNOWN';
      $ac='';
    }
    else{
      $bank=upper($rok->bank_name);
      $ac=$rok->account_number;
    } 

    $amt=(float)$_POST['amt'];
    $detail='<strong>USER ID:</strong> '.$rowu->userid.'<br/>
            <strong>User Name:</strong> '.upper($rowu->fullname).'<br/>
            <strong>Phone No.:</strong> '.$rowu->full_phone.'<br/>
            <strong>Company A/C:</strong> '.$bank.' | '.$ac;

    $datetime=date('Y-m-d H:i:s');
    $trx = str_pad(date('YdiHms',strtotime($datetime)).$rowu->id, 24, '0', STR_PAD_LEFT);
    //$trx2 = str_pad(date('YdiHms',strtotime($datetime)).'0', 24, '0', STR_PAD_LEFT);

    //////////INSERT INTO DEPOSIT TABLE
    $amtx=$currency_code.number_format($amt,2);
    $fname=abbr($rowu->fullname);
    $phone=trim($rowu->phone);

    $sqa=$cons->query("INSERT INTO deposits SET 
      refno='$trx',
      user_phone='$rowu->phone',
      userid='$rowu->userid',
      amount='$amt',
      currency=(SELECT id FROM currencies WHERE currency_code='$currency_code' LIMIT 1),
      description='$detail',
      status='0',
      created_at='$datetime'
    ");

    if(!$sqa){
      $_SESSION['alert']=' Deposit could not be completed! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
      $res['status']='error';
      $res['message']=upper('Deposit could not be completed!');

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./deposit?error";</script>');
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
        activity_description='FUND DEPOSIT INITIATED',
        created_at=NOW()
      ");


      $_SESSION['alert']=' Deposit Pending! <i class="ion ion-clock mr-1 mb-1"></i>';
      $res['status']='success';
      $res['message']=upper('Deposit Pending!');

      $_SESSION['msg']=$res;

      //////////INSERT INTO TRANSACTION TABLE
      $amtx=$currency_code.number_format($amt,2);
      $fname=abbr($rowu->fullname);





      ////////////send email to company
      $message='Dear '.$sitetitle.',<br> 
                <p>The following User/Client has DEPOSITED the sum of '.$amtx.' to Company A/C: '.$bank.' | '.$ac.'.</p>
                <p>See User/Client details below for further confirmation.</p>
                <table id="tabx" class="table table-bordered table-hover table-striped table-sm">
                  <tr>
                    <td width="15%" nowrap="nowrap"><strong>Account Holder</strong></td>
                    <td>'.upper($rowu->fullname).'</td>
                  </tr>
                  <tr>
                    <td width="15%" nowrap="nowrap"><strong>User ID</strong></td>
                    <td>'.$rowu->userid.'</td>
                  </tr>
                  <tr>
                    <td width="15%" nowrap="nowrap"><strong>Amount Deposit</strong></td>
                    <td>'.$amtx.'</td>
                  </tr>
                  <tr>
                    <td width="15%" nowrap="nowrap"><strong>Reference No.</strong></td>
                    <td>'.$trx.'</td>
                  </tr>
                  <tr>
                    <td width="15%" nowrap="nowrap"><strong>Date / Time</strong></td>
                    <td>'.date('d-m-Y H:i:s', strtotime($datetime)).'</td>
                  </tr>
                </table>';
        
      $subject = "Deposit Request Alert | ".$sitetitle;
      $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                  <head>
                      <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                      <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                  </head>

                  <body>
                  <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                  <h5><u><strong>Deposit Request Alert</strong></u></h5>
                  <small style="font-size: 16px;">'.nl2br($message).'<br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';



      ////////////send email to sender
      $message2='Dear '.abbr(sentence($rowu->fullname)).', <br>
                <p>Your DEPOSITED REQUEST for the sum of '.$amtx.' to Company A/C: '.$bank.' | '.$ac.' has been received and currently undergoing verification.</p>
                <p>You will be notify upon confirmation and also, your account will be credited with the above sum automatically.</p>
                <p>See details below:</p>
                <table id="tabx" class="table table-bordered table-hover table-striped table-sm">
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
                    <td>The sum of '.$amtx.' was transferred to '.$bank.', '.$ac.' | Ref. No.: '.$trx.'</td>
                  </tr>
                  <tr>
                    <td width="15%" nowrap="nowrap"><strong>Date / Time</strong></td>
                    <td>'.date('d-m-Y H:i:s', strtotime($datetime)).'</td>
                  </tr>
                </table>';
        
      $subject2 = "Deposit Alert - ".$sitetitle;
      $body2    = '<html xmlns="http://www.w3.org/1999/xhtml">
                  <head>
                      <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                      <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                  </head>

                  <body>
                  <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                  <h5><u><strong>Deposit Alert</strong></u></h5>
                  <small style="font-size: 14px;">'.nl2br($message2).'<br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';



      //////////////SENDER NOTE
      $sqa=$cons->query("INSERT INTO notifications SET 
        userid='$rowu->userid',
        subject='$subject2',
        description='$message2',
        note_type='2',
        created_at=NOW(), 
        status='0'
      ");

      //////////////RECEIVER NOTE
      $sqa=$cons->query("INSERT INTO notifications SET 
        userid='1',
        subject='$subject',
        description='$message',
        note_type='2',
        created_at=NOW(), 
        status='0'
      ");


      //////SEND EMAIL/SMS ALERT//////////////////////////////////////////////
      if((int)$email_note == 1){
        
        if(sendMail($subject, $body, $sitemail)){}
        
        if(sendMail($subject2, $body2, $rowu->email)){}
      }

      //////////////END OF EMAIL NOTIFICATION/////////////////////////////





      //////////SMS NOTIFICATION HERE//////////////////////////////////////
      if((int)$sms_note == 1){


      }
      //////////////////////////////////////////////////////////////////////

      die('<script>window.location.href="./deposit?success&trx='.$trx.'";</script>');
    }
  }


  if(isset($_REQUEST['success'])){
    $ref=clean($_REQUEST['trx']);

    $sqi=$cons->query("SELECT deposits.*, (SELECT currency_symbol FROM currencies WHERE id=deposits.currency LIMIT 1) AS cur, (SELECT currency_code FROM currencies WHERE id=deposits.currency LIMIT 1) AS ccode, (SELECT fullname FROM users WHERE userid=deposits.userid) AS beneficiary FROM deposits WHERE refno='$ref'");
    $roi=$sqi->fetch_object();
    if($sqi->num_rows > 0){
      $table='<div class="text-center border-bottom pb-3 pt-3 text-success h4">
                <i class="ion ion-ios-checkmark-outline text-success" style="font-size: 65px;"></i><br>
                Deposit Successful!
              </div>
              <div class="">
                <div class="text-center h4 mb-3 font-weight-bold">'.$currency_symbol.number_format($roi->amount,2).'<br><div class="h6 text-center">Amount Sent</div></div>
                <table class="table table-borderless table-sm text-sm w-100" style="font-size: 12px;">
                  <tr>
                    <td width="5%" nowrap="nowrap">
                      <strong>Account Name</strong></td>
                    <td class="text-right">'.upper($rowu->fullname).'</td>
                  </tr>
                  <tr>
                    <td width="5%" nowrap="nowrap">
                      <strong>User ID</strong></td>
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
                    <td class="text-right">'.number_format($roi->amount,2).' '.$roi->ccode.'</td>
                  </tr>
                  <tr>
                    <td nowrap="nowrap" colspan="2">
                      <strong>Description</strong>
                      <p>'.$roi->description.'</p>
                    </td>
                  </tr>
                </table>
                <div class="text-center mt-3 text-sm"><i>NOTE: '.$roi->cur.number_format((float)$roi->amount,2).' will be credited into your account upon confirmation!</i></div><hr />
              </div>';
    ?>
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Deposit Successful</h1>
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
                            <a href="./deposit" class="btn btn-primary w-100 rounded-0">Share</a>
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
        Oops!, Your Deposit Request could not be submitted at this time. Kindly try again later.
      </div>';
?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Deposit Failed</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Deposit/Send</li>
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
                            <a href="./deposit" class="btn btn-primary w-100 rounded-0">Try Again</a>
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
              <h1 class="m-0">Deposit Fund </h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Fund Wallet</li>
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
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">Deposit Fund</h3>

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
                  
                            <div class="card-body p-0">
                              <div class="bs-stepper p-0">
                                <div class="bs-stepper-header mb-4" role="tablist">
                                  <div class="step <?=((isset($_POST['__step1']) && $_POST['__step1'] === '1')?'active':'')?>" data-target="#transfer-part">
                                    <button type="button" class="step-trigger pl-0 pt-0 pb-0 pr-1 bg-transparent" role="tab" aria-controls="transfer-part" id="transfer-part-trigger" <?=((isset($_POST['__step1']) && $_POST['__step1'] === '1')?'aria-selected="true"':'aria-selected="false" disabled="disabled"')?> aria-selected="true">
                                      <span class="bs-stepper-circle">1</span>
                                      <span class="bs-stepper-label">Amount</span>
                                    </bytton>
                                  </div>
                                  <div class="line"></div>
                                  <div class="step <?=((isset($_POST['__step1']) && $_POST['__step1'] === '2')?'active':'')?>" data-target="#pin-part">
                                    <button type="button" class="step-trigger pl-1 pt-0 pb-0 pr-1 bg-transparent" role="tab" aria-controls="pin-part" id="pin-part-trigger" <?=((isset($_POST['__step1']) && $_POST['__step1'] === '2')?'aria-selected="true"':'aria-selected="false" disabled="disabled"')?>>
                                      <span class="bs-stepper-circle">2</span>
                                      <span class="bs-stepper-label">Account Info</span>
                                    </button>
                                  </div>
                                  <div class="line"></div>
                                  <div class="step <?=((isset($_POST['__step1']) && $_POST['__step1'] === '3')?'active':'')?>" data-target="#summary-part">
                                    <button type="button" class="step-trigger pl-1 pt-0 pb-0 pr-1 bg-transparent" role="tab" aria-controls="summary-part" id="summary-part-trigger" <?=((isset($_POST['__step1']) && $_POST['__step1'] === '3')?'aria-selected="true"':'aria-selected="false" disabled="disabled"')?>>
                                      <span class="bs-stepper-circle">3</span>
                                      <span class="bs-stepper-label">Confirmation</span>
                                    </button>
                                  </div>
                                </div>

                                <div class="bs-stepper-content p-0">
                                  <div id="transfer-part" class="content <?=(!isset($_POST['__step1']) || (isset($_POST['__step1']) && $_POST['__step1'] === '1')?'active':'')?>" role="tabpanel" aria-labelledby="transfer-part-trigger">
                                    <form method="post" onsubmit="javascript: if(parseFloat(document.getElementById('amt').value) <=0){document.getElementById('amt').classList.add('is-invalid'); return false;}">
                                      <div class="row">
                                        <div class="form-group col-md-12">
                                          <label class="w-100">Depositing Amount <span class="float-right text-danger font-weight-normal"><?php if(isset($_SESSION['alert2'])){echo $_SESSION['alert2']; unset($_SESSION['alert2']);}?></span></label>
                                          <input type="text" name="amt" id="amt" class="form-control rounded-0 amt" value="<?=(isset($_POST['amt'])?$_POST['amt']:'')?>" placeholder="0.00" min="1000" max="50000" required="required">
                                        </div>
                                      </div>
                                              
                                      <div class="mt-3 pt-3 border-top text-right justify-content-end">
                                        <input type="hidden" name="__step1" id="step_11" value="2">
                                        <input type="hidden" name="__step2" value="1">
                                        <input type="hidden" name="ctype" id="ctype" value="<?=(isset($_POST['ctype'])?$_POST['ctype']:'')?>">
                                        <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnNext">Next</button>
                                      </div>
                                    </form>
                                  </div>

                                  <div id="pin-part" class="content <?=((isset($_POST['__step1']) && $_POST['__step1'] === '2')?'active':'')?>" role="tabpanel" aria-labelledby="pin-part-trigger">

                                    <div class="row">
                                      <div class="form-group col-md-12">
                                        <label class="w-100">
                                          Select Company Account to Make Payment 
                                        </label>
                                        <form method="post" id="form_acc">
                                          <select name="account" id="account" class="custom-select rounded-0" onchange="javascript: document.getElementById('form_acc').submit();">
                                            <option value="" selected="selected">Select</option>
                                            <?php 
                                            $sqz=$cons->query("SELECT * FROM company_accounts WHERE status='1' ORDER BY bank_name ASC");
                                            while($roz=$sqz->fetch_object()){
                                            ?>
                                              <option value="<?=$roz->id?>" <?=((isset($_POST['account']) && $_POST['account']==$roz->id)?'selected="selected"':'')?>><?=upper($roz->bank_name)?></option>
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
                                      <form method="post" id="step2form">
                                        <div class="row">
                                          <div class="form-group col-12 w-100">
                                            <div class="row">
                                              <?php 
                                              $j=1;
                                              $acc = clean($_POST['account']);

                                              $sqr=$cons->query("SELECT * FROM company_accounts WHERE id='$acc'");
                                              while($ror=$sqr->fetch_object()){
                                              ?>
                                                <div class="col-12 mb-3">
                                                  <div class="card card-body">
                                                    <ul class="nav flex-column">
                                                      <li class="pt-2 pb-2">
                                                        Bank 
                                                        <span class="float-right text-dark font-weight-bold">
                                                          <?=upper($ror->bank_name)?>
                                                        </span>
                                                      </li>
                                                      <li class="pt-2 pb-2">
                                                        A/C No.
                                                        <span class="float-right text-dark font-weight-bold">
                                                          <?=upper($ror->account_number)?>
                                                        </span>
                                                      </li>
                                                      <li class="pt-2 pb-2">
                                                        A/C Name 
                                                        <span class="float-right text-dark font-weight-bold">
                                                          <?=upper($ror->account_name)?>
                                                        </span>
                                                      </li>
                                                    </ul>
                                                  </div>

                                                  <div class="card card-body pl-3 pr-3 pt-2 pb-2 bg-info">
                                                    <div class="text-lg">
                                                      Amount
                                                      <span class="float-right font-weight-bold text-lg">
                                                        <?=(isset($_POST['amt'])?number_format($_POST['amt'],2):'0.00').' '.$currency_code?>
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
                                          <button type="submit" class="btn btn-default rounded-0 pl-4 pr-4" name="btnPrev" onclick="javascript: document.getElementById('step_11x').value='1';"><i class="fas fa-chevron-left mr-3"></i>Back</button>
                                          <button type="submit" class="btn btn-primary rounded-0 pl-3 pr-3 text-uppercase" name="btnNext2" onclick="javascript: document.getElementById('step_11x').value='3';">Proceed <i class="fas fa-chevron-right ml-3"></i></button>
                                        </div>
                                      </form>
                                    <?php }?>
                                  </div>


                                  <div id="summary-part" class="content <?=((isset($_POST['__step1']) && $_POST['__step1'] === '3')?'active':'')?>" role="tabpanel" aria-labelledby="summary-part-trigger">

                                    <?php 
                                    if(isset($_POST['__step1']) && $_POST['__step1']==='3' && isset($_POST['account'])){
                                      $account=clean($_POST['account']);
                                      $amt=(float)$_POST['amt'];

                                      $sqr=$cons->query("SELECT * FROM company_accounts WHERE id='$account'");
                                      $ror=$sqr->fetch_object();

                                      if($sqr->num_rows == 0){
                                        $_SESSION['alert2']=' Invalid Company Account! <i class="ion ion-ios-information-outline mr-1 mb-1"></i>';
                                        $res['status']='error';
                                        $res['message']='INCORRECT COMPANY ACCOUNT';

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
                                      <form method="post" id="step3form">
                                        <div class="row">
                                          <div class="form-group col-md-12 mt-4">
                                            <h6><label>DEPOSIT SUMMARY</label></h6>
                                            <div class="w-100">
                                              <ul class="nav flex-column text-lg">
                                                <li class="nav-item ">
                                                  <span class="nav-link pl-0 pr-0">
                                                    <span class="float-right text-secondary"><i class="ion ion-location"></i></span>
                                                    <strong class="text-sm">Bank Name </strong>
                                                    <br><?=upper($ror->bank_name)?>
                                                  </span>
                                                </li>
                                                <li class="nav-item">
                                                  <span class="nav-link pl-0 pr-0">
                                                    <span class="float-right text-secondary"><i class="ion ion-ios-filing-outline"></i></span>
                                                    <strong class="text-sm">Account Number </strong>
                                                    <br><?=$ror->account_number?>
                                                  </span>
                                                </li>
                                                <li class="nav-item">
                                                  <span class="nav-link pl-0 pr-0">
                                                    <span class="float-right text-secondary"><i class="ion ion-person"></i></span>
                                                    <strong class="text-sm">Account Name </strong>
                                                    <br><?=upper($ror->account_name)?>
                                                  </span>
                                                </li>
                                                <li class="nav-item">
                                                  <span class="nav-link pl-0 pr-0">
                                                    <span class="float-right text-secondary"><?=$currency_symbol?></span>
                                                    <strong class="text-sm">Amount </strong>
                                                    <br><?=number_format($amt,2).' '.$currency_code?>
                                                  </span>
                                                </li>
                                                <li class="nav-item">
                                                  <div class="nav-link pl-0 pr-0">
                                                    <span class="float-right text-secondary"><i class="ion ion-ios-information-outline text-primary"></i></span>
                                                    <strong class="text-sm">NOTE: </strong>
                                                    <br>
                                                    <span class="text-sm text-danger">
                                                      <address>
                                                      Make TRANSFER to the above bank and click the Confirm button below to CREDIT your account and use your <strong>USER ID</strong> in your description.<br>
                                                      Also note that your account will be automatically credited upon confirmation/success of your transfer. </address>
                                                    </span>
                                                  </div>
                                                </li>
                                                <!-- <li class="nav-item">
                                                  <span class="nav-link pl-0 pr-0">
                                                    <span class="float-right text-secondary"><i class="ion ion-person-stalker"></i></span>
                                                    <strong class="text-sm">Account Bearer </strong>
                                                    <br>
                                                    <input type="text" name="acc_name" id="acc_name" class="form-control rounded-0" placeholder="Sender Name on Account" required="required">
                                                    <div class="w-100 text-secondary">
                                                      Note: This is the NAME on the sender's Account. It must correspond to the Name on our bank statement. 
                                                    </div>
                                                  </span>
                                                </li> -->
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
                                          <button type="submit" class="btn btn-primary rounded-0 pl-3 pr-3 text-uppercase" name="btnNext3" onclick="javascript: document.getElementById('acc_name').setAttribute('required', true); document.getElementById('step_11k').value='4';">Confirm Deposit</button>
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
?>

