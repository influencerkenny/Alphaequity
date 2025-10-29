

    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h3 class="m-0">Mobile Payment</h3>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active">Mobile Payment</li>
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

              if(isset($_GET['otpcode']) && isset($_GET['mobiletxid'])){
                ?>
                  <div class="card mb-5">
                    <form method="post" action="./mobile-payment" id="otpcode-form" name="otpcode-form">
                      <!-- <div class="card-header">
                        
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
                        <div class="row">
                          <div class="col-12 col-md-6 offset-md-3">
                            <h3 class="lead font-weight-bold text-uppercase mb-4">Mobile Payment Step 2 of 2</h3>

                            <div class="row text-secondary" id="otpcode-div">
                              <h3 class="lead pl-1 mb-4">
                                <!-- Transfer in progress... -->
                                <p class="lead mt-3 text-secondary" style="font-size: 16px; line-height: 24px;">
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
                                <button type="button" name="btnResendOTP" id="btnResendOTP" class="btn btn-info rounded-0" onclick="javascript: document.getElementById('sync').classList.add('fa-spin'); this.disabled=true; document.getElementById('btnTransfer2').setAttribute('disabled', true); document.getElementById('btnTransfer2Stop').setAttribute('disabled', true); window.location.href='./mobile-payment?mresendotp&mobiletxid=<?=clean($_GET['mobiletxid'])?>';">
                                  Did'nt Received OTP Code? Resend<i class="fas fa-sync-alt ml-2" id="sync"></i>
                                </button>
                              </div>

                            </div>


                            <div class="row mt-4 d-none" id="progbar1">
                              <div class="col-12 text-secondary">
                                <h3 class="lead pl-1 mb-4">
                                  Transfer in progress...
                                  <p class="text-sm mt-3 text-dark font-weight-bold">
                                    Please wait while One-Time PIN (OTP) Code is been validated... 
                                    <div class="mt-3 text-sm text-dark"><i class="fas fa-info-circle mr-2"></i>NOTE: Do NOT refresh your browser!!!</div>
                                  </p>
                                </h3>

                                <div class="text-right">
                                  <span id="progg1" class="text-info font-weight-bold">0% Complete <i class="fas fa-sync-alt fa-spin ml-2"></i></span>
                                </div>
                                <div class="progress-lg border" style="width: 100% !important;">
                                  <div class="progress-bar bg-info progress-bar-striped" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%" id="prog1">
                                    <span id="progg12">0% Complete...</span>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="card-footer pl-md-4 pr-md-4" id="otpcode-footer">
                        <div class="col-12 col-md-6 offset-md-3 pl-2 justify-content-start text-left">
                          <input type="hidden" name="mobiletxid" id="mobiletxid" value="<?=(isset($_GET['mobiletxid'])?$_GET['mobiletxid']:'')?>">
                          <button type="button" class="btn btn-info rounded-0 pl-5 pr-5" name="btnTransfer2" id="btnTransfer2">
                            SUBMIT <i class="fas fa-arrow-right ml-2"></i>
                          </button>
                          <button type="button" class="btn btn-danger rounded-0" name="btnTransfer2Stop" id="btnTransfer2Stop" onclick="javascript: window.location.href='./mobile-payment';">
                            STOP TRANSFER <i class="fas fa-ban ml-2"></i>
                          </button>
                        </div>
                      </div>
                    </form>
                  </div>
                <?php
              }
              elseif(isset($_GET['success'])){
                if(isset($_SESSION['msg'])){
                  echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';

                  if(isset($_SESSION['alert'])){
                    echo $_SESSION['alert']; 
                    unset($_SESSION['alert']); 
                  }
                  unset($_SESSION['msg']); 
                }

                $ref=clean($_GET['trx']);

                $sqi=$cons->query("SELECT transactions.*, (SELECT currency_symbol FROM currencies WHERE id=transactions.currency LIMIT 1) AS cur, (SELECT currency_code FROM currencies WHERE id=transactions.currency LIMIT 1) AS ccode, (SELECT fullname FROM users WHERE userid=transactions.receiver_userid) AS beneficiary FROM transactions WHERE md5(refno)='$ref'");
                $roi=$sqi->fetch_object();
                if($sqi->num_rows > 0){
                  $table='<div class="text-center border-bottom pb-3 pt-3 text-success h4">
                            <i class="ion ion-ios-checkmark-outline text-success" style="font-size: 65px;"></i><br>
                            Transfer Successful!
                          </div>
                          <div class="">
                            <div class="text-center h4 mb-3 font-weight-bold text-dark">'.$currency_symbol.number_format($roi->amount,2).'<br><div class="h6 text-center">Amount Sent</div></div>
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

                      <div class="row" id="printDiv">
                        <div class="col-md-12">
                          <div class="card">
                            <div class="col-12 col-md-4 offset-md-4">
                              <div class="form-group">
                                <div class="row">
                                  <div class="col-12 col-md-12">

                                    <?=$table?>

                                    <div class="row mt-3">
                                      <div class="col-md-6 col-6 mb-3">
                                        <a href="javascript: void();" class="btn btn-info w-100 rounded-0 text-uppercase" onclick="javascript: return printReceipt('<?=$ref?>', '<?=md5($rowu->id)?>');">Print<i class="fas fa-print ml-3"></i></a>
                                      </div>
                                      <div class="col-md-6 col-6 mb-3">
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
                                        <a href="./mobile-payment" class="btn btn-info w-100 rounded-0">Try Again</a>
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
                  $sqk=$cons->query("SELECT * FROM mobile_transfer WHERE md5(id)='$ref'");
                  $rok=$sqk->fetch_object();

                  if($sqk->num_rows > 0){
                    $edit=true;
                  }
                }
                ?>


                  <div class="card mb-5">
                    <form method="post" action="./mobile-payment" onsubmit="javascript: document.getElementById('btnTransfer1').innerHTML='SAVING... <i class=\'fa fa-spinner fa-spin\'></i>'; document.getElementById('btnTransfer1').setAttribute('readonly', true);">
                      <!-- <div class="card-header">
                        <h3 class="card-title font-weight-bold">Mobile Payment Step 1 of 2</h3>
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
                        <div class="row">
                          <div class="col-12 col-md-6 offset-md-3">
                            <h3 class="lead font-weight-bold text-uppercase mb-4">Mobile Payment Step 1 of 2</h3>

                            <div class="row">
                              <h3 class="lead pl-2 mb-3 text-info">Recipient Details</h3>
                              <div class="form-group col-12 col-md-12">
                                <label class="lead font-weight-normal">Email/Phone/User ID</label>
                                <input type="text" name="muserid" id="muserid" class="form-control rounded-0" value="<?=(isset($_POST['muserid'])?$_POST['muserid']:($edit?$rok->recipient_id:''))?>" placeholder="Email, Phone or User ID" required <?=($edit?'readonly':'')?>>
                              </div>

                              <div class="form-group col-md-12">
                                <label class="lead font-weight-normal w-100">Amount <span class="float-right text-danger font-weight-normal"><?php if(isset($_SESSION['alert2'])){echo $_SESSION['alert2']; unset($_SESSION['alert2']);}?></span></label>
                                <input type="text" name="amt" id="amt" class="form-control rounded-0 numonly" value="<?=(isset($_POST['amt'])?$_POST['amt']:($edit?$rok->amount:''))?>" placeholder="0.00" required="required" <?=($edit?'readonly':'')?>>
                              </div>

                              <div class="form-group col-md-12">
                                <label class="lead font-weight-normal w-100">Narration <span class="text-muted font-weight-normal">(Optional)</span></label>
                                <textarea name="descr" id="descr" class="form-control rounded-0" placeholder="Type your description here..."><?=(isset($_POST['descr'])?$_POST['descr']:($edit?$rok->description:''))?></textarea>
                              </div>

                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="card-footer pl-md-4 pr-md-4">
                        <div class="col-12 col-md-6 offset-md-3 justify-content-end text-right">
                          <input type="hidden" name="mrefid" id="mrefid" value="<?=(isset($_REQUEST['mrefid'])?$_REQUEST['mrefid']:($edit?$rok->id:''))?>">
                          <button type="submit" class="btn btn-info rounded-0 pl-5 pr-5" name="btnTransfer1" id="btnTransfer1">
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
                                $sqln=$cons->query("SELECT * FROM mobile_transfer ORDER BY id DESC");
                                $totrec=$sqln->num_rows;


                                $sqlt=$cons->query("SELECT *, (SELECT bkname FROM banks WHERE id=mobile_transfer.recipient_bank LIMIT 1) AS bank FROM mobile_transfer WHERE status='0' AND userid='$rowu->userid' ORDER BY id DESC LIMIT $offset, $reclimit");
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
                                    <button type="button" class="btn btn-info btn-sm rounded-0 mr-2" title="Edit" onclick="javascript: 
                                      window.location.href='./mobile-payment?ref=<?=md5($rot->id)?>';">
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
                            <a class="page-link" href="./mobile-payment?pg=<?=($pg-2)?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                          </li>
                          <li class="page-item">
                            <a class="page-link bg-info" href="#" title="Page Number"> <?=($pg)?> </a>
                          </li>
                          <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                            <a class="page-link" href="./mobile-payment?pg=<?=$pg?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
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
                <input type="hidden" name="mrefidx" id="mrefidx" value="<?=(isset($_REQUEST['mrefid'])?$_REQUEST['mrefid']:'')?>">
                <input type="hidden" name="mobileuseridx" id="mobileuseridx" value="<?=(isset($_POST['muserid'])?$_POST['muserid']:'')?>">
                <input type="hidden" name="amount" id="amount" value="<?=(isset($_POST['amt'])?$_POST['amt']:'')?>">
                <textarea name="narrate" id="narrate" style="display: none !important;"><?=(isset($_POST['descr'])?$_POST['descr']:'')?></textarea>

                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal" id="btnCloseConfirmPIN">CANCEL</button>
                <button type="submit" class="btn btn-info rounded-0 pl-5 pr-5" name="btnConfirmPIN" id="btnConfirmPIN">SUBMIT</button>
              </div>
            </form>
          </div>
        </div>
      </div>





      <div class="modal fade" id="modal-remove">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post" onsubmit="javascript: document.getElementById('btnRemoveTransfer').innerHTML='DELETING...<i class=\'fas fa-spinner fa-spin\'></i>'; document.getElementById('btnRemoveTransfer').setAttribute('disabled', true); document.getElementById('closeMobileModal2').setAttribute('disabled', true); document.getElementById('closeMobileModal').setAttribute('disabled', true);">
              <div class="modal-header">
                <h4 class="modal-title">DELETE TRANSFER</h4>
                <button type="button" class="close" onclick="javascript: document.getElementById('ref2').value='';" data-dismiss="modal" id="closeMobileModal" aria-label="Close">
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
                <input type="hidden" name="mobileRemoveTransfer" value="mobileRemoveTransfer">
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" onclick="javascript: document.getElementById('ref2').value='';" data-dismiss="modal" id="closeMobileModal2">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemoveTransfer" id="btnRemoveTransfer">YES</button>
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
  <?php }elseif(isset($_GET['otpcode'])){?>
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
        if(j < 99){
          document.getElementById('progg1').innerHTML=(j) + '% Complete... <i class="fas fa-sync-alt fa-spin ml-2"></i>'; 
          document.getElementById('progg12').innerHTML=(j) + '% Complete...'; 
        }
        else if(j >= 90){
          document.getElementById('progg1').innerHTML='99% Completed...<i class="fas fa-sync-alt fa-spin ml-2"></i>'; 
          document.getElementById('progg12').innerHTML='99% Complete...'; 
          j=99;
          $('#otpcode-form').submit();
          return false;
        }


        var k=Math.floor(Math.random() * (9 - 1) + 1);
        j=(j+k);
        
      }, 10);
    });
  <?php }?>




  function printReceipt(trx, token){
    window.open('./print-receipt.php?trx=' + trx + '&token=' + token, 'Transfer Receipt', 'width=500;height=500;screenY=100;screenX=50;resizable=no;menubar=no');
  }
</script>