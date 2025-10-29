
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h3 class="m-0">Pay Bill</h3>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active">Pay Bill</li>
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
              elseif(isset($_GET['success']) && isset($_SESSION["msg"])){
                echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
                unset($_SESSION['msg']); 
              }

              if(isset($_REQUEST['success'])){
                $ref=clean($_REQUEST['trx']);

                $sqi=$cons->query("SELECT transactions.*, (SELECT currency_symbol FROM currencies WHERE id=transactions.currency LIMIT 1) AS cur, (SELECT currency_code FROM currencies WHERE id=transactions.currency LIMIT 1) AS ccode, (SELECT biller_name FROM bills WHERE id=transactions.receiver_userid) AS beneficiary FROM transactions WHERE md5(refno)='$ref'");
                $roi=$sqi->fetch_object();

                if($sqi->num_rows > 0){
                  $table='<div class="text-center border-bottom pb-3 pt-3 text-success h4">
                            <i class="ion ion-ios-checkmark-outline text-success" style="font-size: 65px;"></i><br>
                            Bill Payment Successful!
                          </div>
                          <div class="">
                            <div class="text-center h4 mb-3 font-weight-bold">'.$roi->cur.number_format($roi->amount,2).'<br><div class="h6 text-center">Amount Sent</div></div>
                            <table class="table table-borderless table-sm text-sm w-100" style="font-size: 12px;">
                              <tr>
                                <td width="5%" nowrap="nowrap">
                                  <strong>Payer</strong></td>
                                <td class="text-right">'.upper($rowu->fullname).'</td>
                              </tr>
                              <tr>
                                <td width="5%" nowrap="nowrap">
                                  <strong>Biller</strong></td>
                                <td class="text-right">'.(!empty($roi->beneficiary) && !is_null($roi->beneficiary)?upper($roi->beneficiary):$roi->receiver_userid).'</td>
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

                  $total = ((float)$roi->charges + (float)$roi->amount);

                  ////////////send email to sender
                  $message2='<table id="tabx" class="table table-bordered table-hover table-striped table-sm">
                        <tr>
                          <td width="15%" nowrap="nowrap"><strong>Account Holder</strong></td>
                          <td>'.upper($rowu->fullname).'</td>
                        </tr>
                        <tr>
                          <td width="15%" nowrap="nowrap"><strong>Account Number</strong></td>
                          <td>***********'.substr($roi->userid, strlen($roi->userid)-4, 4).'</td>
                        </tr>
                        <tr>
                          <td width="15%" nowrap="nowrap"><strong>Description</strong></td>
                          <td>'.$roi->description.'</td>
                        </tr>
                        <tr>
                          <td width="15%" nowrap="nowrap"><strong>Current Balance</strong></td>
                          <td>'.number_format((float)$roi->new_balance,2).$roi->ccode.'</td>
                        </tr>
                        <tr>
                          <td width="15%" nowrap="nowrap"><strong>Date / Time</strong></td>
                          <td>'.date('d-m-Y H:i:s', strtotime($roi->created_at)).'</td>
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
                              <small style="font-size: 16px;">Your account has been debited with the sum '.($roi->charges + $roi->amount).' to '.$roi->receiver_userid.' | '.$sitetitle.'. </small>'.
                              nl2br($message2).'<br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';


                  if((int)$roi->email_sms_status == 0){
                    userLogs($rowu->userid, $descr="BILL PAYMENT", $geoplugin, $browser, $cons);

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
                        $sms2=$roi->description;
                        if(sendSMS($rowu->phone, $sms2)){}
                      }
                    }
                    //////////////////////////////////////////////////////////////////////

                    $squ=$cons->query("UPDATE transactions SET email_sms_status='1' WHERE id='$roi->id'");
                  }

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
                                        <a href="javascript: void();" class="btn btn-primary w-100 rounded-0 text-uppercase" onclick="javascript: return printReceipt('<?=$ref?>', '<?=md5($rowu->id)?>');">Print<i class="fas fa-print ml-3"></i></a> 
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
                                        <a href="./" class="btn btn-primary w-100 rounded-0">Go to Dashboard</a>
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
                  $sqk=$cons->query("SELECT * FROM wire_transfer WHERE md5(id)='$ref'");
                  $rok=$sqk->fetch_object();

                  if($sqk->num_rows > 0){
                    $edit=true;
                  }
                }
                ?>


                  <div class="card mb-5">
                    <form method="post" action="./paybill" onsubmit="javascript: document.getElementById('btnPaybill').innerHTML='PROCESSING... <i class=\'fa fa-spinner fa-spin\'></i>'; document.getElementById('btnPaybill').setAttribute('readonly', true);">

                      <div class="card-body">
                        <div class="row">
                          <div class="col-12 col-md-6 offset-md-3">
                            <div class="row">
                              <h3 class="lead pl-2 font-weight-bold text-uppercase mb-4">Biller</h3>
                              <div class="form-group col-12 col-md-12">
                                <label class="lead font-weight-normal">Biller <span class="text-danger">*</span></label>
                                <select class="custom-select rounded-0 select2bs4" name="biller" id="biller" required="required" onchange="javascript: 
                                  if(this.value==='0'){
                                    document.getElementById('div-bill').classList.remove('d-none');
                                    document.getElementById('billername').value='';
                                    document.getElementById('billername').focus();
                                  }
                                  else if(this.value > 0){
                                    document.getElementById('div-bill').classList.add('d-none');
                                    document.getElementById('billername').value=this.value;
                                  }
                                  else{
                                    document.getElementById('div-bill').classList.add('d-none');
                                    document.getElementById('billername').value='';
                                  }">
                                  <option value="" selected="selected">Select</option>
                                  <option value="0">ADD NEW</option>
                                  <?php 
                                    $sqb=$cons->query("SELECT * FROM bills ORDER BY biller_name ASC");
                                    while($rob=$sqb->fetch_object()){
                                      $sel='';
                                      if(isset($_REQUEST['biller']) && (int)$_REQUEST['biller'] == (int)$rob->id){
                                        $sel='selected="selected"';
                                      }
                                      echo '<option value="'.$rob->id.'" '.$sel.'>'.upper($rob->biller_name).'</option>';
                                      $r++;
                                    }
                                  ?>
                                </select>
                              </div>

                              <div id="div-bill" class="form-group col-12 col-md-12 d-none">
                                <label class="lead font-weight-normal">Biller Name <span class="text-danger">*</span></label>
                                <input type="text" name="billername" id="billername" class="form-control rounded-0" value="<?=(isset($_REQUEST['biller'])?$_REQUEST['biller']:'')?>" placeholder="Biller Name" required>
                              </div>

                              <div class="form-group col-6 col-md-6">
                                <label class="lead font-weight-normal">Currency <span class="text-danger">*</span></label>
                                <select class="custom-select rounded-0 select2bs4" name="currency_code" id="currency_code" required="required" <?=($edit?'disabled':'')?>>
                                  <option value="" selected="selected">Select Bank</option>
                                  <?php 
                                    $sqb=$cons->query("SELECT * FROM currencies WHERE currency_code='EUR' OR currency_code='USD' ORDER BY currency_code ASC");
                                    while($rob=$sqb->fetch_object()){
                                      $sel='';
                                      if(isset($_REQUEST['currency_code']) && (int)$_REQUEST['currency_code'] == (int)$rob->id){
                                        $sel='selected="selected"';
                                      }

                                      echo '<option value="'.$rob->id.'" '.$sel.'>'.$rob->currency_code.'</option>';
                                      $r++;
                                    }
                                  ?>
                                </select>
                              </div>



                              <div class="form-group col-md-6 col-6">
                                <label class="lead font-weight-normal w-100">Amount <span class="text-danger">*</span></label>
                                <input type="text" name="amt" id="amt" class="form-control rounded-0 numonly" value="<?=(isset($_REQUEST['amt'])?$_REQUEST['amt']:'')?>" placeholder="0.00" required="required">
                              </div>

                              <div class="form-group col-md-12">
                                <label class="lead font-weight-normal w-100">Narration/Purpose <span class="text-muted font-weight-normal">(Optional)</span></label>
                                <textarea name="descr" id="descr" class="form-control rounded-0" placeholder="Type your description here..."><?=(isset($_REQUEST['descr'])?$_REQUEST['descr']:'')?></textarea>
                              </div>

                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="card-footer">
                        <div class="col-12 col-md-6 offset-md-3 justify-content-end text-right">
                          <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnPaybill" id="btnPaybill">
                            PAY BILL <i class="fas fa-arrow-right ml-2"></i>
                          </button>
                        </div>
                      </div>
                    </form>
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
                <input type="hidden" name="biller2" id="biller2" value="<?=(isset($_POST['biller'])?$_POST['biller']:'')?>">
                <input type="hidden" name="billername2" id="billername2" value="<?=(isset($_POST['billername'])?$_POST['billername']:'')?>">
                <input type="hidden" name="currency2" id="currency2" value="<?=(isset($_POST['currency_code'])?$_POST['currency_code']:'')?>">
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

  <?php if(isset($_POST['btnPaybill'])){?>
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
  <?php }?>


  function printReceipt(trx, token){
    window.open('./print-billpayment.php?trx=' + trx + '&token=' + token, 'Bill Payment Receipt', 'width=500;height=500;screenY=100;screenX=50;resizable=no;menubar=no');
  }
</script>