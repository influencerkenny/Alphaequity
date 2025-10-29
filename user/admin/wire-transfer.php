<?php
// Handle Approve Transaction
if(isset($_GET['approve']) && isset($_GET['refno'])){
  $ref_hash = clean($_GET['approve']);
  $refno = clean($_GET['refno']);
  
  // Find the transaction
  $sq_check = $cons->query("SELECT * FROM transactions WHERE md5(id)='$ref_hash' AND refno='$refno' AND status='0' AND transaction_type='1'");
  if($sq_check && $sq_check->num_rows > 0){
    $trans = $sq_check->fetch_object();
    
    // Get user's current balance
    $sq_user = $cons->query("SELECT * FROM users WHERE userid='$trans->userid'");
    if($sq_user && $sq_user->num_rows > 0){
      $user = $sq_user->fetch_object();
      $current_balance = (float)$user->balance;
      $total_deduct = (float)$trans->amount + (float)$trans->charges;
      $new_balance = $current_balance - $total_deduct;
      
      // Check if user has sufficient balance
      if($new_balance >= 0){
        // Update user balance
        $sq_update_balance = $cons->query("UPDATE users SET balance='$new_balance' WHERE userid='$trans->userid'");
        
        if($sq_update_balance){
          // Update transaction status to approved (1) and new_balance
          $sq_update_trans = $cons->query("UPDATE transactions SET 
            status='1',
            new_balance='$new_balance'
            WHERE id='$trans->id' AND refno='$refno'");
          
          if($sq_update_trans){
            $_SESSION['alert']='<div class="alert alert-success">
              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
              <i class="fas fa-check-circle mr-3 mb-1"></i> Transfer approved successfully! Balance deducted.
            </div>';
            $res['status']='success';
            $res['message']='Transfer approved successfully';
            $_SESSION['msg']=$res;
          } else {
            $_SESSION['alert']='<div class="alert alert-danger">
              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
              <i class="fas fa-exclamation-triangle mr-3 mb-1"></i> Failed to update transaction status. Balance was updated.
            </div>';
            $res['status']='error';
            $res['message']='Failed to update transaction status';
            $_SESSION['msg']=$res;
          }
        } else {
          $_SESSION['alert']='<div class="alert alert-danger">
            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
            <i class="fas fa-exclamation-triangle mr-3 mb-1"></i> Failed to deduct balance from user account.
          </div>';
          $res['status']='error';
          $res['message']='Failed to deduct balance';
          $_SESSION['msg']=$res;
        }
      } else {
        $_SESSION['alert']='<div class="alert alert-danger">
          <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
          <i class="fas fa-exclamation-triangle mr-3 mb-1"></i> Insufficient balance! Cannot approve this transfer.
        </div>';
        $res['status']='error';
        $res['message']='Insufficient balance';
        $_SESSION['msg']=$res;
      }
    } else {
      $_SESSION['alert']='<div class="alert alert-danger">
        <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
        <i class="fas fa-exclamation-triangle mr-3 mb-1"></i> User not found.
      </div>';
      $res['status']='error';
      $res['message']='User not found';
      $_SESSION['msg']=$res;
    }
  } else {
    $_SESSION['alert']='<div class="alert alert-danger">
      <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
      <i class="fas fa-exclamation-triangle mr-3 mb-1"></i> Transaction not found or already processed.
    </div>';
    $res['status']='error';
    $res['message']='Transaction not found';
    $_SESSION['msg']=$res;
  }
  
  echo '<script>window.location.href="./wire-transfer";</script>';
  die();
}

// Handle Decline Transaction
if(isset($_GET['decline']) && isset($_GET['refno'])){
  $ref_hash = clean($_GET['decline']);
  $refno = clean($_GET['refno']);
  
  // Find the transaction
  $sq_check = $cons->query("SELECT * FROM transactions WHERE md5(id)='$ref_hash' AND refno='$refno' AND status='0' AND transaction_type='1'");
  if($sq_check && $sq_check->num_rows > 0){
    $trans = $sq_check->fetch_object();
    
    // Update transaction status to declined (2)
    $sq_decline = $cons->query("UPDATE transactions SET status='2' WHERE id='$trans->id' AND refno='$refno'");
    
    if($sq_decline){
      $_SESSION['alert']='<div class="alert alert-warning">
        <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
        <i class="fas fa-times-circle mr-3 mb-1"></i> Transfer declined successfully. No balance was deducted.
      </div>';
      $res['status']='success';
      $res['message']='Transfer declined successfully';
      $_SESSION['msg']=$res;
    } else {
      $_SESSION['alert']='<div class="alert alert-danger">
        <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
        <i class="fas fa-exclamation-triangle mr-3 mb-1"></i> Failed to decline transaction.
      </div>';
      $res['status']='error';
      $res['message']='Failed to decline transaction';
      $_SESSION['msg']=$res;
    }
  } else {
    $_SESSION['alert']='<div class="alert alert-danger">
      <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
      <i class="fas fa-exclamation-triangle mr-3 mb-1"></i> Transaction not found or already processed.
    </div>';
    $res['status']='error';
    $res['message']='Transaction not found';
    $_SESSION['msg']=$res;
  }
  
  echo '<script>window.location.href="./wire-transfer";</script>';
  die();
}
?>

    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h3 class="m-0">International Transfer</h3>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active">Int'l Transfer</li>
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
            if((int)$rowu->status === 2){
                ?>
                <div class="row border-top pt-5">
                  <div class="container">
                    <div class="col-12">
                      <div class="alert alert-danger">
                        <div class="row">
                          <div class="col-md-1 text-center mb-3">
                            <span class="fa fa-info-circle fa-5x"></span>
                          </div>
                          <div class="col-md-10 pl-md-4">
                            Sorry, you can not carryout fund transfer due to suspicious cybercrime activities in your account.<br />Please contact our customercare online for assistance.<br /><br />Thank you.
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <?php
            }
            else{
              if(isset($_GET['otpcode']) && isset($_GET['tid'])){
                ?>
                  <div class="card mb-5">
                    <form method="post" action="./wire-transfer" id="otpcode-form" name="otpcode-form">

                      <div class="card-body p-5">
                        <div class="row text-secondary">
                          <div class="col-12 col-md-6 offset-md-3">
                            <h3 class="lead font-weight-bold text-uppercase mb-4">Transfer in progress</h3>

                            <div class="row" id="otpcode-div">
                              <h3 class="lead pl-1 mb-4">
                                <!-- Transfer in progress... -->
                                <p class="lead mt-3 text-secondary" style="font-size: 18px; line-height: 24px;">
                                  Enter the OTP Code sent to your Phone / Email below to proceed to the next stage of the transaction
                                </p>
                              </h3>
                              <div class="form-group col-12 col-md-12">
                                <label class="lead font-weight-normal">Enter One-Time Password (OTP)</label>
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
                                <button type="button" name="btnResendOTP" id="btnResendOTP" class="btn btn-info rounded-0" onclick="javascript: document.getElementById('sync').classList.add('fa-spin'); this.disabled=true; document.getElementById('btnTransfer2').setAttribute('disabled', true); document.getElementById('btnTransfer2Stop').setAttribute('disabled', true); window.location.href='./wire-transfer?resendotp&tid=<?=clean($_GET['tid'])?>';">
                                  Didn't Received OTP Code? Resend<i class="fas fa-sync-alt ml-2" id="sync"></i>
                                </button>
                              </div>

                            </div>


                            <div class="row mt-4 d-none" id="progbar1">
                              <div class="col-12 text-secondary">
                                <h3 class="lead pl-1 mb-4">
                                  Transfer in progress...
                                  <p class="text-sm mt-3 text-dark font-weight-bold">
                                    Please wait while One-Time Password (OTP) is been validated... 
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
                      <div class="card-footer" id="otpcode-footer">
                        <div class="col-12 col-md-6 offset-md-3 pl-3 justify-content-start text-left">
                          <input type="hidden" name="txid" id="txid" value="<?=(isset($_GET['tid'])?$_GET['tid']:'')?>">
                          <button type="button" class="btn btn-info rounded-0 pl-5 pr-5" name="btnTransfer2" id="btnTransfer2">
                            NEXT <i class="fas fa-arrow-right ml-2"></i>
                          </button>
                          <button type="button" class="btn btn-danger rounded-0" name="btnTransfer2Stop" id="btnTransfer2Stop" onclick="javascript: window.location.href='./wire-transfer';">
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
                    <form method="post" action="./wire-transfer" id="cotcode-form" name="cotcode-form">
                      <div class="card-body p-5">
                        <div class="row">
                          <div class="col-12 col-md-6 offset-md-3">
                            <h3 class="lead font-weight-bold text-uppercase mb-4">Transfer Step 1 of 3</h3>

                            <div class="row text-secondary" id="cotcode-div">
                              <h3 class="lead pl-1 mb-4">
                                <!-- Transfer in progress... -->
                                <p class="lead mt-3 text-secondary" style="font-size: 18px; line-height: 24px;">
                                  Enter the Cost Of Transfer (COT) Code below to proceed to the next stage of the transaction
                                </p>
                              </h3>
                              <div class="form-group col-12 col-md-12">
                                <label class="lead font-weight-normal">Enter Cost Of Transfer (COT) Code</label>
                                <div class="input-group text-left justify-content-start">
                                  <input type="password" name="transpin1" id="transpin1" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin2" id="transpin2" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin3" id="transpin3" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin4" id="transpin4" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin5" id="transpin5" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin6" id="transpin6" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                </div>
                              </div>

                            </div>



                            <div class="row mt-4 d-none" id="progbar2">
                              <div class="col-12 text-secondary">
                                <h3 class="lead pl-1 mb-4">
                                  Transfer in progress...
                                  <p class="text-sm mt-3 font-weight-bold">
                                    Please wait while Cost of Transfer (CoT) Code is been validated... 
                                    <div class="mt-3 text-sm text-dark"><i class="fas fa-info-circle mr-2"></i>NOTE: Do NOT refresh your browser!!!</div>
                                  </p>
                                </h3>

                                <div class="text-right">
                                  <span id="progg2" class="text-info font-weight-bold">0% Complete <i class="fas fa-sync-alt fa-spin ml-2"></i></span>
                                </div>
                                <div class="progress-lg border" style="width: 100% !important;">
                                  <div class="progress-bar bg-info progress-bar-striped" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%" id="prog2">
                                    <span id="progg22">0% Complete...</span>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="card-footer" id="cotcode-footer">
                        <div class="col-12 col-md-6 offset-md-3 pl-3 justify-content-start text-left">
                          <input type="hidden" name="txxid" id="txxid" value="<?=(isset($_GET['tid'])?$_GET['tid']:'')?>">
                          <button type="button" class="btn btn-info rounded-0 pl-5 pr-5" name="btnTransfer3" id="btnTransfer3">
                            NEXT <i class="fas fa-arrow-right ml-2"></i>
                          </button>
                          <button type="button" class="btn btn-danger rounded-0" name="btnTransfer3Stop" id="btnTransfer3Stop" onclick="javascript: window.location.href='./wire-transfer';">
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
                    <form method="post" action="./wire-transfer" id="taxcode-form" name="taxcode-form">

                      <div class="card-body p-md-5">
                        <div class="row">
                          <div class="col-12 col-md-6 offset-md-3">
                            <h3 class="lead font-weight-bold text-uppercase mb-4">Transfer Step 2 of 3</h3>

                            <div class="row text-secondary" id="taxcode-div">
                              <h3 class="lead pl-1 mb-4">
                                Transfer in progress...
                                <p class="lead mt-3 text-secondary" style="font-size: 18px; line-height: 24px;">
                                  Enter the Tax Code below to proceed to the next stage of the transaction
                                </p>
                              </h3>
                              <div class="form-group col-12 col-md-12">
                                <label class="lead font-weight-normal">Enter Tax Code</label>
                                <div class="input-group text-left justify-content-start">
                                  <input type="password" name="transpin1" id="transpin1" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin2" id="transpin2" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin3" id="transpin3" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin4" id="transpin4" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin5" id="transpin5" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin6" id="transpin6" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                </div>
                              </div>

                            </div>


                            <div class="row mt-4 d-none" id="progbar3">
                              <div class="col-12 text-secondary">
                                <h3 class="lead pl-1 mb-4">
                                  Transfer in progress...
                                  <p class="text-sm mt-3 text-dark font-weight-bold">
                                    Please wait while Tax Code is been validated... 
                                    <div class="mt-3 text-sm text-dark"><i class="fas fa-info-circle mr-2"></i>NOTE: Do NOT refresh your browser!!!</div>
                                  </p>
                                </h3>

                                <div class="text-right">
                                  <span id="progg3" class="text-info font-weight-bold">0% Complete <i class="fas fa-sync-alt fa-spin ml-2"></i></span>
                                </div>
                                <div class="progress-lg border" style="width: 100% !important;">
                                  <div class="progress-bar bg-info progress-bar-striped" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%" id="prog3">
                                    <span id="progg32">0% Complete...</span>
                                  </div>
                                </div>
                              </div>
                            </div>

                          </div>
                        </div>
                      </div>
                      <div class="card-footer" id="taxcode-footer">
                        <div class="col-12 col-md-6 offset-md-3 pl-3 justify-content-start text-left">
                          <input type="hidden" name="txxxid" id="txxxid" value="<?=(isset($_GET['tid'])?$_GET['tid']:'')?>">
                          <button type="button" class="btn btn-info rounded-0 pl-4 pr-4" name="btnTransfer4" id="btnTransfer4">
                            NEXT <i class="fas fa-arrow-right ml-2"></i>
                          </button>
                          <button type="button" class="btn btn-danger rounded-0" name="btnTransfer4Stop" id="btnTransfer4Stop" onclick="javascript: window.location.href='./wire-transfer';">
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
                    <form method="post" action="./wire-transfer" id="antcode-form" name="antcode-form">

                      <div class="card-body p-5">
                        <div class="row">
                          <div class="col-12 col-md-6 offset-md-3">
                            <h3 class="lead font-weight-bold text-uppercase mb-4">Transfer Step 3 of 3</h3>

                            <div class="row text-secondary" id="antcode-div">
                              <h3 class="lead pl-1 mb-4">
                                <!-- Transfer in progress... -->
                                <p class="lead mt-3 text-secondary" style="font-size: 18px; line-height: 24px;">
                                  Enter the Anti-Terrorism/Money Laundering Charge (ANT) Code below to proceed to the next stage of the transaction
                                </p>
                              </h3>
                              <div class="form-group col-12 col-md-12">
                                <label class="lead font-weight-normal">Enter Anti-Terrorism/Money Laundering <br>Charge (ANT) Code</label>
                                <div class="input-group text-left justify-content-start">
                                  <input type="password" name="transpin1" id="transpin1" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin2" id="transpin2" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin3" id="transpin3" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin4" id="transpin4" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin5" id="transpin5" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                  <input type="password" name="transpin6" id="transpin6" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                                </div>
                              </div>

                            </div>



                            <div class="row mt-4 d-none" id="progbar4">
                              <div class="col-12 text-secondary">
                                <h3 class="lead pl-1 mb-4">
                                  Transfer in progress...
                                  <p class="text-sm mt-3 text-dark font-weight-bold">
                                    Please wait while Anti-Terrorism/Money Laundering Charge (ANT) Code is been validated... 
                                    <div class="mt-3 text-sm text-dark"><i class="fas fa-info-circle mr-2"></i>NOTE: Do NOT refresh your browser!!!</div>
                                  </p>
                                </h3>

                                <div class="text-right">
                                  <span id="progg4" class="text-info font-weight-bold">0% Complete <i class="fas fa-sync-alt fa-spin ml-2"></i></span>
                                </div>
                                <div class="progress-lg border" style="width: 100% !important;">
                                  <div class="progress-bar bg-info progress-bar-striped" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%" id="prog4">
                                    <span id="progg42">0% Complete...</span>
                                  </div>
                                </div>
                              </div>
                            </div>

                          </div>
                        </div>
                      </div>
                      <div class="card-footer" id="antcode-footer">
                        <div class="col-12 col-md-6 offset-md-3 pl-3 justify-content-start text-left">
                          <input type="hidden" name="txxxxid" id="txxxxid" value="<?=(isset($_GET['tid'])?$_GET['tid']:'')?>">
                          <button type="button" class="btn btn-info rounded-0 pl-5 pr-5" name="btnTransfer5" id="btnTransfer5">
                            SUBMIT <i class="fas fa-arrow-right ml-2"></i>
                          </button>
                          <button type="button" class="btn btn-danger rounded-0" name="btnTransfer5Stop" id="btnTransfer5Stop" onclick="javascript: window.location.href='./wire-transfer';">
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

                $sqi=$cons->query("SELECT transactions.*, (SELECT currency_symbol FROM currencies WHERE id=transactions.currency LIMIT 1) AS cur, (SELECT currency_code FROM currencies WHERE id=transactions.currency LIMIT 1) AS ccode, (SELECT fullname FROM users WHERE userid=transactions.receiver_userid) AS beneficiary FROM transactions WHERE md5(refno)='$ref'");
                $roi=$sqi->fetch_object();

                if($sqi->num_rows > 0){
                  $table='<div class="text-center border-bottom pb-3 pt-3 text-success h4">
                            <i class="ion ion-ios-checkmark-outline text-success" style="font-size: 65px;"></i><br>
                            Transfer Successful!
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
                                <td class="text-right">'.number_format($roi->amount,2).' '.$rowu->currencycode.'</td>
                              </tr>
                              <tr>
                                <td width="5%" nowrap="nowrap">
                                  <strong>Fee</strong></td>
                                <td class="text-right">'.number_format($roi->charges,2).' '.$rowu->currencycode.'</td>
                              </tr>
                              <tr class="bg-light">
                                <td width="5%" nowrap="nowrap">
                                  <strong>Total Debit Amount</strong></td>
                                <td class="text-right font-weight-bold">'.number_format((float)$roi->amount + (float)$roi->charges,2).' '.$rowu->currencycode.'</td>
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

                  $total = ((float)$roi->charges + (float)$roi->amount);

                  if(!empty($roi->beneficiary)){
                    $sqlp=$cons->query("SELECT *, (SELECT currency_code FROM currencies WHERE id=users.currency LIMIT 1) AS ccode FROM users WHERE userid='$roi->receiver_userid'");
                    $rot=$sqlp->fetch_object();

                    if($sqlp->num_rows > 0){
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
                              <td>'.number_format((float)$roi->new_balance,2).$rowu->currencycode.'</td>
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
                                  <strong><img src="'.$link.'assets/img/'.$lightlogo.'" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                                  <h5><u><strong>Debit Alert</strong></u></h5>
                                  <small style="font-size: 16px;">Your account has been debited with the sum '.($roi->charges + $roi->amount).' to '.$roi->beneficiary.' - '.$roi->receiver_userid.' | '.$sitetitle.'. </small>'.
                                  nl2br($message2).'<br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';





                      ////////////send email to reciever
                      $message='<table id="tabx" class="table table-bordered table-hover table-striped table-sm">
                            <tr>
                              <td width="15%" nowrap="nowrap"><strong>Account Holder</strong></td>
                              <td>'.upper($roi->beneficiary).'</td>
                            </tr>
                            <tr>
                              <td width="15%" nowrap="nowrap"><strong>Account Number</strong></td>
                              <td>***********'.substr($roi->receiver_userid, strlen($roi->receiver_userid)-4, 4).'</td>
                            </tr>
                            <tr>
                              <td width="15%" nowrap="nowrap"><strong>Description</strong></td>
                              <td>'.$roi->receiver_description.'</td>
                            </tr>
                            <tr>
                              <td width="15%" nowrap="nowrap"><strong>Current Balance</strong></td>
                              <td>'.number_format((float)$rot->balance,2).$rowu->currencycode.'</td>
                            </tr>
                            <tr>
                              <td width="15%" nowrap="nowrap"><strong>Date / Time</strong></td>
                              <td>'.date('d-m-Y H:i:s', strtotime($roi->created_at)).'</td>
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
                                  <strong><img src="'.$link.'assets/img/'.$lightlogo.'" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                                  <h5><u><strong>Credit Alert</strong></u></h5>
                                  <small style="font-size: 16px;">'.$roi->receiver_description.'</small>'.
                                  nl2br($message).'<br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';


                      userLogs($rowu->userid, $descr="WIRE TRANSFER", $geoplugin, $browser, $cons);

                      //////SEND EMAIL/SMS ALERT//////////////////////////////////////////////
                      if((int)$email_note == 1){
                        if(!empty($rot->email) && !is_null($rot->email)){
                          if(sendMail($subject, $body, $rot->email)){}
                        }

                        if(!empty($rowu->email) && !is_null($rowu->email)){
                          if(sendMail($subject2, $body2, $rowu->email)){}
                        }
                      }
                      //////////////END OF EMAIL NOTIFICATION/////////////////////////////


                      //////////SMS NOTIFICATION HERE//////////////////////////////////////
                      if((int)$sms_note == 1){
                        if(!empty($rot->phone) && !is_null($rot->phone)){
                          $sms=$roi->receiver_description;
                          if(sendSMS($rot->phone, $sms)){}
                        }


                        if(!empty($rowu->phone) && !is_null($rowu->phone)){
                          $sms2=$roi->description;
                          if(sendSMS($rowu->phone, $sms2)){}
                        }
                      }
                      //////////////////////////////////////////////////////////////////////
                    }
                    else{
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
                                  <small style="font-size: 16px;">Your account has been debited with the sum '.($roi->charges + $roi->amount).' to '.$roi->beneficiary.' - '.$roi->receiver_userid.' | '.$sitetitle.'. </small>'.
                                  nl2br($message2).'<br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';



                      userLogs($rowu->userid, $descr="WIRE TRANSFER", $geoplugin, $browser, $cons);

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
                    }
                  }
                  else{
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
                                <small style="font-size: 16px;">Your account has been debited with the sum '.($roi->charges + $roi->amount).' to '.$roi->beneficiary.' - '.$roi->receiver_userid.' | '.$sitetitle.'. </small>'.
                                nl2br($message2).'<br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';



                    userLogs($rowu->userid, $descr="WIRE TRANSFER", $geoplugin, $browser, $cons);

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
                                        <a href="javascript: void();" class="btn btn-info w-100 rounded-0 text-uppercase" onclick="javascript: return printReceipt('<?=$ref?>', '<?=md5($rowu->id)?>');">Print<i class="fas fa-print ml-3"></i></a> 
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
                                        <a href="./wire-transfer" class="btn btn-info w-100 rounded-0">Try Again</a>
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
                    <form method="post" action="./wire-transfer" onsubmit="javascript: return validation();" id="wire-form" name="wire-form">

                      <div class="card-body">
                        <div class="row">
                          <div class="col-12 col-md-6 offset-md-3">
                            <div class="row">
                              <h3 class="lead pl-2 font-weight-bold text-uppercase mb-4">Beneficiary Details</h3>

                              <div class="form-group col-12 col-md-12">
                                <label class="lead font-weight-normal">Bank Name <span class="text-danger">*</span></label>
                                <select class="custom-select" name="bkname" id="bkname" required="required">
                                    <option value="" selected="selected">Select</option>
                                    <?php 
                                    $sqbnk=$cons->query("SELECT * FROM banks ORDER BY bkname ASC");
                                    while($robk=$sqbnk->fetch_object()){
                                      if(isset($_POST['bkname']) && $_POST['bkname']==upper($robk->bkname)){
                                        $sel='selected="selected"';
                                      }
                                      else{
                                        $sel='';
                                      }  
                                        echo '<option value="'.upper($robk->bkname).'" '.$sel.'>'.upper($robk->bkname).'</option>';
                                    }
                                    ?>
                                </select>
                              </div>

                              <div class="form-group col-12 col-md-6">
                                <label class="lead font-weight-normal">Account No. <span class="text-danger">*</span></label>
                                <input type="text" name="acctno" id="acctno" class="form-control rounded-0" value="<?=(isset($_POST['acctno'])?$_POST['acctno']:($edit?$rok->recipient_acctno:''))?>" placeholder="Account Number" required <?=($edit?'readonly':'')?>>
                              </div>

                              <div class="form-group col-12 col-md-6">
                                <label class="lead font-weight-normal">Account Name <span class="text-danger">*</span></label>
                                <input type="text" name="acctname" id="acctname" class="form-control rounded-0" value="<?=(isset($_POST['acctname'])?$_POST['acctname']:($edit?$rok->recipient_acctname:''))?>" placeholder="Account Name" required <?=($edit?'readonly':'')?>>
                              </div>

                              <div class="form-group col-md-6 col-12">
                                <label class="lead font-weight-normal w-100">Amount <span class="text-danger">*</span><span class="float-right text-danger font-weight-normal"><?php if(isset($_SESSION['alert2'])){echo $_SESSION['alert2']; unset($_SESSION['alert2']);}?></span></label>
                                <input type="text" name="amt" id="amt" class="form-control rounded-0 numonly" value="<?=(isset($_POST['amt'])?$_POST['amt']:($edit?$rok->amount:''))?>" placeholder="0.00" required="required" <?=($edit?'readonly':'')?>>
                              </div>
                              

                              <div class="form-group col-12 col-md-6">
                                <label class="lead font-weight-normal">BIC / Swift Code <span class="text-danger">*</span></label>
                                <input type="text" name="swiftcode" id="swiftcode" class="form-control rounded-0" value="<?=(isset($_POST['swiftcode'])?$_POST['swiftcode']:($edit?$rok->swift_bic_code:''))?>" placeholder="BIC / Swift Code" required>
                                <span class="text-danger" id="errswift"></span>
                              </div>

                              <div class="form-group col-md-12">
                                <label class="lead font-weight-normal w-100">Narration/Purpose <span class="text-muted font-weight-normal">(Optional)</span></label>
                                <textarea name="descr" id="descr" class="form-control rounded-0" placeholder="Type your description here..."><?=(isset($_POST['descr'])?$_POST['descr']:($edit?$rok->description:''))?></textarea>
                              </div>

                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="card-footer">
                        <div class="col-12 col-md-6 offset-md-3 justify-content-end text-right">
                          <input type="hidden" name="refid" id="refid" value="<?=(isset($_REQUEST['refid'])?$_REQUEST['refid']:($edit?$rok->id:''))?>">
                          <button type="submit" class="btn btn-info rounded-0 pl-5 pr-5" name="btnTransfer1" id="btnTransfer1">
                            NEXT <i class="fas fa-arrow-right ml-2"></i>
                          </button>
                        </div>
                      </div>
                    </form>
                  </div>








                  <div class="card">
                    <div class="card-header">
                      <h3 class="card-title font-weight-bold">Pending Transfers (SEPA Transfer System)</h3>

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
                                <th width="8%">REF. NO.</th>
                                <th class="text-left">SENDER</th>
                                <th class="text-left">RECIPIENT</th>
                                <th class="text-left">AMOUNT</th>
                                <th class="text-left">CHARGES</th>
                                <th class="text-left">DESCRIPTION</th>
                                <th class="text-left">DATE/TIME</th>
                                <th class="text-left">STATUS</th>
                                <th nowrap="nowrap" width="10%" class="text-center">ACTION</th>
                              </tr>
                              </thead>
                              <tbody>
                                <?php 
                                $j=($offset+1);
                                
                                // Get pending transfers from transactions table (transaction_type='1' = Transfer, status='0' = Pending)
                                // IMPORTANT: Query ALL pending transfers (not just current user) for admin approval
                                $sqlt_pending=$cons->query("SELECT transactions.*, 
                                  (SELECT fullname FROM users WHERE userid=transactions.userid LIMIT 1) AS sender_name,
                                  (SELECT currency_code FROM currencies WHERE id=transactions.currency LIMIT 1) AS curcode, 
                                  (SELECT currency_symbol FROM currencies WHERE id=transactions.currency LIMIT 1) AS cursymbol
                                  FROM transactions 
                                  WHERE transaction_type='1' AND status='0' AND operation_type='2' 
                                  ORDER BY transactions.id DESC 
                                  LIMIT $offset, $reclimit");
                                
                                $sqln_count=$cons->query("SELECT * FROM transactions WHERE transaction_type='1' AND status='0' AND operation_type='2'");
                                $totrec = $sqln_count ? $sqln_count->num_rows : 0;
                                
                                if($sqlt_pending && $sqlt_pending->num_rows > 0){
                                  while($rot=$sqlt_pending->fetch_object()){
                                    // Parse receiver info (may contain bank info)
                                    $receiver_display = $rot->receiver_userid;
                                    $bank_info = '';
                                    if(strpos($rot->receiver_userid, '|') !== false){
                                      $parts = explode('|', $rot->receiver_userid);
                                      $receiver_display = trim($parts[0]);
                                      if(isset($parts[1])){
                                        $bank_info = trim($parts[1]);
                                      }
                                    }
                                ?>
                                <tr class="">
                                  <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                                  <td class="justify-content-center"><small><?=$rot->refno?></small></td>
                                  <td class="text-left"><small><?=upper($rot->sender_name)?></small><br><small class="text-muted"><?=$rot->userid?></small></td>
                                  <td class="text-left">
                                    <small><?=upper($receiver_display)?></small>
                                    <?php if(!empty($bank_info)){ ?>
                                      <br><small class="text-info"><?=$bank_info?></small>
                                    <?php } ?>
                                  </td>
                                  <td class="text-left"><?=$rot->cursymbol.number_format($rot->amount,2)?></td>
                                  <td class="text-left"><?=$rot->cursymbol.number_format($rot->charges,2)?></td>
                                  <td class="text-left"><small><?=substr($rot->description, 0, 60)?><?=(strlen($rot->description) > 60 ? '...' : '')?></small></td>
                                  <td class="text-left" nowrap=""><small><?=date('jS M, Y H:i', strtotime($rot->created_at))?></small></td>
                                  <td class="text-left">
                                    <span class="badge badge-warning">Pending</span><br>
                                    <small class="text-muted">Awaiting Approval</small>
                                  </td>
                                  <td nowrap="nowrap" class="d-flex text-center justify-content-center">
                                    <button type="button" class="btn btn-success btn-sm rounded-0 mr-1" title="Approve" onclick="javascript: 
                                      if(confirm('Approve this transfer? This will deduct '.$rot->cursymbol.number_format($rot->amount + $rot->charges,2).' from the user\\'s account.')){
                                        window.location.href='./wire-transfer?approve=<?=md5($rot->id)?>&refno=<?=$rot->refno?>';
                                      }">
                                      <i class="fa fa-check"></i> Approve
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm rounded-0" title="Decline" onclick="javascript: 
                                      if(confirm('Decline this transfer request?')){
                                        window.location.href='./wire-transfer?decline=<?=md5($rot->id)?>&refno=<?=$rot->refno?>';
                                      }">
                                      <i class="fa fa-times"></i> Decline
                                    </button>
                                  </td>
                                </tr>
                                <?php $j++; }
                                } else { ?>
                                <tr>
                                  <td colspan="10" class="text-center text-muted py-4">
                                    <i class="fas fa-info-circle"></i> No pending transfers found
                                  </td>
                                </tr>
                                <?php } ?>
                              </tbody>
                              </table>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="col-12 col-md-12 w-100 pt-4 pr-3">
                        <ul class="pagination justify-content-end margin-auto pl-3 pr-3 btn-group">
                          <li class="page-item <?=(($pg > 1)?'':'d-none')?>">
                            <a class="page-link" href="./wire-transfer?pg=<?=($pg-2)?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                          </li>
                          <li class="page-item">
                            <a class="page-link bg-info" href="#" title="Page Number"> <?=($pg)?> </a>
                          </li>
                          <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                            <a class="page-link" href="./wire-transfer?pg=<?=$pg?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
                          </li>
                        </ul>
                      </div>

                    </div>
                  </div>

                <?php 
              }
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
                <input type="hidden" name="swiftcode2" id="swiftcode2" value="<?=(isset($_POST['swiftcode'])?$_POST['swiftcode']:'')?>">
                <input type="hidden" name="acct" id="acct" value="<?=(isset($_POST['acctno'])?$_POST['acctno']:'')?>">
                <input type="hidden" name="acname" id="acname" value="<?=(isset($_POST['acctname'])?$_POST['acctname']:'')?>">
                <input type="hidden" name="bank" id="bank" value="<?=(isset($_POST['bkname'])?$_POST['bkname']:'')?>">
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


<script src="../assets/js/select2.full.min.js"></script>
<script type="text/javascript">
  $('.numonly').ForceNumericOnly();

  $('.select2').select2({
      theme: 'bootstrap4'
  });



  <?php if(isset($_POST['btnTransfer1'])){?>

    $('#errswift').html('');
    var htm=$('form#wire-form #btnTransfer1').html();
    var acctno=$('form#wire-form #acctno').val();
    var swiftcode = $('form#wire-form #swiftcode').val();

    $.ajax({
      url: 'check-swiftcode.php',
      type: 'POST', 
      dataType: 'json',
      data: {'acctno': acctno, 'swiftcode': swiftcode},
      beforeSend: function(){
        $('form#wire-form #btnTransfer1').html('SAVING... <i class=\'fa fa-spinner fa-spin\'></i>').attr('readonly', true); 
      },
      success: function(res){ 
        $('form#wire-form #btnTransfer1').html(htm).attr('readonly', false);

        if(res.success){
          $('#modal-pin').modal('toggle');
          return true;
        }
        else{
          document.getElementById('errswift').innerHTML='Failed: Invalid Code';
          return false;
        }
      }
    });



    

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
      var lx = setInterval(function(){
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
          clearInterval(lx);
          return false;
        }


        var k=Math.floor(Math.random() * (9 - 1) + 1);
        j=(j+k);
        
      }, 10);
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
      var lx=setInterval(function(){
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
          clearInterval(lx);
          return false;
        }


        var k=Math.floor(Math.random() * (9 - 1) + 1);
        j=(j+k);
        
      }, 10);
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
      var lx=setInterval(function(){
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
          clearInterval(lx);
          return false;
        }


        var k=Math.floor(Math.random() * (9 - 1) + 1);
        j=(j+k);
        
      }, 10);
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
      var lx=setInterval(function(){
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
          clearInterval(lx);
          return false;
        }


        var k=Math.floor(Math.random() * (9 - 1) + 1);
        j=(j+k);
        
      }, 10);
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
      var lx=setInterval(function(){
        document.getElementById('prog').style.width=(j) + '%'; 
        if(j < 100){
          document.getElementById('progg').innerHTML=(j) + '% Complete... <i class="fas fa-sync-alt fa-spin ml-2"></i>'; 
          document.getElementById('progg2').innerHTML=(j) + '% Complete'; 
        }
        else if(j >= 96){
          document.getElementById('progg').innerHTML='99% Complete... <i class="fas fa-sync-alt fa-spin ml-2"></i>'; 
          document.getElementById('progg2').innerHTML='99% Complete...'; 
          j=100;
          $('#antcode-form').submit();
          clearInterval(lx);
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