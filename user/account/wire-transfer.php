<?php 
// ============================================================================
// WIRE TRANSFER SYSTEM - MULTI-STEP CODE VERIFICATION
// ============================================================================
// Flow: PIN → Create wire_transfer entry → OTP → COT → TAX → ANT → Create transaction (pending)
// ============================================================================

if((int)$rowu->status === 2){
  echo '<div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h3 class="m-0">Wire Transfer</h3></div>
      </div>
    </div>
  </div>
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="alert alert-danger">
            <div class="row">
              <div class="col-md-1 text-center mb-3">
                <span class="fa fa-info-circle fa-5x"></span>
              </div>
              <div class="col-md-10 pl-md-4">
                Sorry, you cannot carry out wire transfers due to suspicious cybercrime activities in your account.<br />
                Please contact our customer care online for assistance.<br /><br />Thank you.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>';
}
else{
  // ============================================================================
  // STEP 1: HANDLE PIN VERIFICATION & CREATE WIRE_TRANSFER ENTRY
  // ============================================================================
  if(isset($_POST['submit_wire_transfer']) && isset($_POST['pin']) && !empty($_POST['pin'])){
    $pin = md5($_POST['pin']);
    
    if($pin !== $rowu->transfer_pin){
      $_SESSION['alert'] = 'Incorrect Transfer PIN!';
      $_SESSION['msg'] = array('status' => 'error', 'message' => 'INCORRECT TRANSFER PIN');
      header('Location: ./wire-transfer');
      exit;
    }
    
    // Get form data
    $accname = upper(clean($_POST['accname']));
    $iban = clean($_POST['iban']);
    $bic_swift = clean($_POST['bic_swift']);
    $bank_name = clean($_POST['bank_name']);
    $bank_address = clean($_POST['bank_address']);
    $amt = (float)$_POST['amt'];
    $currency_id = (int)$_POST['currency'];
    $purpose = clean($_POST['purpose']);
    $reference = clean($_POST['reference']);
    
    if($amt < 500){
      $_SESSION['alert'] = 'Minimum wire transfer amount is 500';
      $_SESSION['msg'] = array('status' => 'error', 'message' => 'MINIMUM AMOUNT IS 500');
      header('Location: ./wire-transfer');
      exit;
    }
    
    // Get charges
    $charges = 0.00;
    $ctype = 2;
    if(!empty($ctype)){
      $sqc = $cons->query("SELECT * FROM transfer_charges WHERE id='$ctype'");
      if($sqc->num_rows > 0){
        $roc = $sqc->fetch_object();
        $charges = (float)$amt * ((float)$roc->charges/100);
      }
    }
    
    $total = $amt + $charges;
    
    // Check balance
    $user_balance = 0;
    if($currency_id == 1){
      $user_balance = $rowu->balance;
    }
    elseif($currency_id == 2){
      $user_balance = isset($rowu->euro_balance) ? $rowu->euro_balance : 0;
    }
    else{
      $user_balance = $rowu->balance;
    }
    
    if($total > $user_balance){
      $_SESSION['alert'] = 'Insufficient funds!';
      $_SESSION['msg'] = array('status' => 'error', 'message' => 'INSUFFICIENT FUNDS');
      header('Location: ./wire-transfer');
      exit;
    }
    
    $datetime = date('Y-m-d H:i:s');
    $refno = 'WTR/'.$rowu->id.date('diHs-my', strtotime($datetime));
    
    // Check if COT/TAX/ANT codes are required
    $codes_required = (int)$rowu->wire_transfer_codes == 1;
    
    if($codes_required){
      // COT/TAX/ANT codes are enabled - create wire_transfer entry and proceed to code verification
      $sql = "INSERT INTO wire_transfer SET 
        refno='".addslashes($refno)."',
        userid='".addslashes($rowu->userid)."',
        recipient_acctname='".addslashes($accname)."',
        recipient_acctno='".addslashes($iban)."',
        recipient_bank='".addslashes($bank_name)."',
        amount='$amt',
        charges='$charges',
        description='".addslashes($reference ? $reference : $purpose)."',
        currency='$currency_id',
        swift_bic_code='".addslashes($bic_swift)."',
        routing_sort_code='".addslashes($bank_address)."',
        status='0',
        created_at='$datetime'
      ";
      
      $result = $cons->query($sql);
      
      if($result){
        $wire_id = $cons->insert_id;
        // Check if COT code has been sent by admin (first code)
        $sq_check = $cons->query("SELECT cot_code FROM wire_transfer WHERE id='$wire_id'");
        $check_row = $sq_check->fetch_object();
        
        if(!empty($check_row->cot_code)){
          // Codes have been sent - redirect to COT code entry screen (first code)
          header('Location: ./wire-transfer?cotcode&tid='.md5($wire_id));
        }
        else{
          // Codes not sent yet - show waiting screen
          header('Location: ./wire-transfer?waiting&tid='.md5($wire_id));
        }
        exit;
      }
      else{
        $_SESSION['alert'] = 'Wire transfer could not be created. Please try again.';
        $_SESSION['msg'] = array('status' => 'error', 'message' => 'CREATION FAILED');
        header('Location: ./wire-transfer');
        exit;
      }
    }
    else{
      // COT/TAX/ANT codes NOT required - create transaction directly (pending)
      $receiver_info = json_encode(array(
        'name' => $accname,
        'iban' => $iban,
        'bic_swift' => $bic_swift,
        'bank_name' => $bank_name,
        'bank_address' => $bank_address,
        'purpose' => $purpose,
        'reference' => $reference
      ));
      
      // Get currency info
      $sq_cur = $cons->query("SELECT * FROM currencies WHERE id='$currency_id'");
      $cur_info = $sq_cur->fetch_object();
      $currency_symbol = $cur_info ? $cur_info->currency_symbol : '€';
      
      // Prepare description
      $amtx = $currency_symbol.number_format($amt, 2);
      $charge = $currency_symbol.number_format($charges, 2);
      $description = 'Pending Wire Transfer: The Sum of '.$amtx.' will be debited from your account to '.$accname.' - IBAN: '.$iban.', BIC/SWIFT: '.$bic_swift.' | Bank: '.$bank_name.' | Ref. No.: '.$refno.' | Charges: '.$charge;
      
      // Create transaction (status=0 pending)
      $sql = "INSERT INTO transactions SET 
        refno='".addslashes($refno)."',
        userid='".addslashes($rowu->userid)."',
        current_balance='$user_balance',
        operation_type='2',
        currency='$currency_id',
        charges='$charges',
        amount='$amt',
        new_balance='$user_balance',
        description='".addslashes($description)."',
        receiver_userid='".addslashes($receiver_info)."',
        transaction_type='5',
        status='0',
        created_at='$datetime'
      ";
      
      $result = $cons->query($sql);
      
      if($result){
        $_SESSION['alert'] = 'Wire transfer completed successfully! Transaction is pending admin approval.';
        $_SESSION['msg'] = array('status' => 'success', 'message' => 'WIRE TRANSFER PENDING APPROVAL');
        header('Location: ./wire-transfer?success&trx='.md5($refno));
        exit;
      }
      else{
        $_SESSION['alert'] = 'Transaction could not be created. Please contact support.';
        $_SESSION['msg'] = array('status' => 'error', 'message' => 'TRANSACTION CREATION FAILED');
        header('Location: ./wire-transfer');
        exit;
      }
    }
  }
  
  // ============================================================================
  // STEP 2: HANDLE CODE VERIFICATIONS (COT → TAX → ANT)
  // ============================================================================
  
  // Handle COT verification (FIRST CODE)
  if(isset($_POST['verify_cot'])){
    $tid = clean(isset($_GET['tid']) ? $_GET['tid'] : (isset($_POST['tid']) ? $_POST['tid'] : ''));
    $cot = clean($_POST['cot']);
    
    $sq_wt = $cons->query("SELECT * FROM wire_transfer WHERE md5(id)='$tid' AND userid='$rowu->userid'");
    if($sq_wt->num_rows > 0){
      $wt = $sq_wt->fetch_object();
      
      // Check if COT code has been sent
      if(empty($wt->cot_code)){
        $_SESSION['alert'] = 'COT code has not been sent yet. Please wait for the admin to send your verification codes.';
        $_SESSION['msg'] = array('status' => 'error', 'message' => 'WAITING FOR CODES');
        header('Location: ./wire-transfer?cotcode&tid='.$tid);
        exit;
      }
      
      if($wt->cot_code == $cot){
        // COT verified (first code) - redirect to TAX (second code)
        header('Location: ./wire-transfer?taxcode&tid='.$tid);
        exit;
      }
      else{
        $_SESSION['alert'] = 'Incorrect COT code!';
        header('Location: ./wire-transfer?cotcode&tid='.$tid);
        exit;
      }
    }
    else{
      $_SESSION['alert'] = 'Transaction not found!';
      header('Location: ./wire-transfer');
      exit;
    }
  }
  
  // Handle TAX verification
  if(isset($_POST['verify_tax']) && isset($_POST['tid'])){
    $tid = clean($_POST['tid']);
    $tax = clean($_POST['tax']);
    
    if(empty($tid)){
      $_SESSION['alert'] = 'Transaction ID missing!';
      header('Location: ./wire-transfer');
      exit;
    }
    
    $sq_wt = $cons->query("SELECT * FROM wire_transfer WHERE md5(id)='$tid' AND userid='$rowu->userid'");
    if($sq_wt && $sq_wt->num_rows > 0){
      $wt = $sq_wt->fetch_object();
      
      // Check if TAX code has been sent
      if(empty($wt->tax_code)){
        $_SESSION['alert'] = 'TAX code has not been sent yet. Please wait for the admin to send your verification codes.';
        $_SESSION['msg'] = array('status' => 'error', 'message' => 'WAITING FOR CODES');
        header('Location: ./wire-transfer?taxcode&tid='.$tid);
        exit;
      }
      
      // Trim and compare codes
      $entered_code = trim($tax);
      $stored_code = trim($wt->tax_code);
      
      if($stored_code == $entered_code){
        // Tax Code verified (second code) - redirect to ANT (third/final code)
        header('Location: ./wire-transfer?antcode&tid='.$tid);
        exit;
      }
      else{
        $_SESSION['alert'] = 'Incorrect TAX code! Please check and try again.';
        header('Location: ./wire-transfer?taxcode&tid='.$tid);
        exit;
      }
    }
    else{
      $_SESSION['alert'] = 'Transaction not found!';
      header('Location: ./wire-transfer');
      exit;
    }
  }
  
  // Handle ANT verification (FINAL - Create transaction)
  if(isset($_POST['verify_ant'])){
    $tid = clean(isset($_GET['tid']) ? $_GET['tid'] : (isset($_POST['tid']) ? $_POST['tid'] : ''));
    $ant = clean($_POST['ant']);
    
    $sq_wt = $cons->query("SELECT * FROM wire_transfer WHERE md5(id)='$tid' AND userid='$rowu->userid'");
    if($sq_wt->num_rows > 0){
      $wt = $sq_wt->fetch_object();
      
      // Check if ANT code has been sent
      if(empty($wt->ant_code)){
        $_SESSION['alert'] = 'ANT code has not been sent yet. Please wait for the admin to send your verification codes.';
        $_SESSION['msg'] = array('status' => 'error', 'message' => 'WAITING FOR CODES');
        header('Location: ./wire-transfer?antcode&tid='.$tid);
        exit;
      }
      
      if($wt->ant_code == $ant){
        // All codes verified - Create transaction (pending)
        $datetime = date('Y-m-d H:i:s');
        
        // Get currency info
        $sq_cur = $cons->query("SELECT * FROM currencies WHERE id='$wt->currency'");
        $cur_info = $sq_cur->fetch_object();
        $currency_code = $cur_info ? $cur_info->currency_code : 'EUR';
        $currency_symbol = $cur_info ? $cur_info->currency_symbol : '€';
        
        // Get user balance
        $user_balance = 0;
        if($wt->currency == 1){
          $user_balance = $rowu->balance;
        }
        elseif($wt->currency == 2){
          $user_balance = isset($rowu->euro_balance) ? $rowu->euro_balance : 0;
        }
        else{
          $user_balance = $rowu->balance;
        }
        
        // Prepare description
        $amtx = $currency_symbol.number_format($wt->amount, 2);
        $charge = $currency_symbol.number_format($wt->charges, 2);
        $description = 'Pending Wire Transfer: The Sum of '.$amtx.' will be debited from your account to '.$wt->recipient_acctname.' - IBAN: '.$wt->recipient_acctno.', BIC/SWIFT: '.$wt->swift_bic_code.' | Bank: '.$wt->recipient_bank.' | Ref. No.: '.$wt->refno.' | Charges: '.$charge;
        
        $receiver_info = json_encode(array(
          'name' => $wt->recipient_acctname,
          'iban' => $wt->recipient_acctno,
          'bic_swift' => $wt->swift_bic_code,
          'bank_name' => $wt->recipient_bank,
          'bank_address' => $wt->routing_sort_code,
          'reference' => $wt->description
        ));
        
        // Create transaction (status=0 pending)
        $sql = "INSERT INTO transactions SET 
          refno='".addslashes($wt->refno)."',
          userid='".addslashes($rowu->userid)."',
          current_balance='$user_balance',
          operation_type='2',
          currency='$wt->currency',
          charges='$wt->charges',
          amount='$wt->amount',
          new_balance='$user_balance',
          description='".addslashes($description)."',
          receiver_userid='".addslashes($receiver_info)."',
          transaction_type='5',
          status='0',
          created_at='$datetime'
        ";
        
        $result = $cons->query($sql);
        
        if($result){
          // Update wire_transfer status
          $cons->query("UPDATE wire_transfer SET status='1' WHERE id='$wt->id'");
          $_SESSION['alert'] = 'Wire transfer completed successfully! Transaction is pending admin approval.';
          $_SESSION['msg'] = array('status' => 'success', 'message' => 'WIRE TRANSFER PENDING APPROVAL');
          header('Location: ./wire-transfer?success&trx='.md5($wt->refno));
          exit;
        }
        else{
          $_SESSION['alert'] = 'Transaction could not be created. Please contact support.';
          $_SESSION['msg'] = array('status' => 'error', 'message' => 'TRANSACTION CREATION FAILED');
          header('Location: ./wire-transfer');
          exit;
        }
      }
      else{
        $_SESSION['alert'] = 'Incorrect ANT code!';
        header('Location: ./wire-transfer?antcode&tid='.$tid);
        exit;
      }
    }
    else{
      $_SESSION['alert'] = 'Transaction not found!';
      header('Location: ./wire-transfer');
      exit;
    }
  }
  
  // ============================================================================
  // STEP 3: DISPLAY APPROPRIATE SCREEN
  // ============================================================================
  
  // Show waiting screen (when codes are required but not yet sent)
  if(isset($_GET['waiting']) && isset($_GET['tid'])){
    $tid = clean($_GET['tid']);
    $sq_wt = $cons->query("SELECT * FROM wire_transfer WHERE md5(id)='$tid' AND userid='$rowu->userid'");
    if($sq_wt->num_rows > 0){
      $wt = $sq_wt->fetch_object();
      ?>
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6"><h3 class="m-0">Wire Transfer</h3></div>
          </div>
        </div>
      </div>
      <section class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-body text-center p-5">
                  <i class="fas fa-hourglass-half fa-5x text-primary mb-4"></i>
                  <h3>Waiting for Verification Codes</h3>
                  <p class="lead">Your wire transfer request has been submitted successfully.</p>
                  <p class="text-muted">Please wait for the administrator to generate and send your verification codes (COT, Tax Code, Ant Code). You will receive these codes via email. Once you receive them, you can proceed with the verification process.</p>
                  <p class="text-muted"><strong>Reference:</strong> <?=$wt->refno?></p>
                  <div class="mt-4">
                    <a href="./wire-transfer?cotcode&tid=<?=$tid?>" class="btn btn-primary btn-lg">
                      <i class="fas fa-check-circle mr-2"></i>I Have Received My Codes - Continue
                    </a>
                    <a href="./wire-transfer" class="btn btn-secondary mt-2 d-block">
                      <i class="fas fa-arrow-left mr-2"></i>Back to Wire Transfer
                    </a>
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
      header('Location: ./wire-transfer');
      exit;
    }
    exit;
  }
  
  // Show COT code entry screen (FIRST CODE)
  if(isset($_GET['cotcode']) && isset($_GET['tid'])){
    $tid = clean($_GET['tid']);
    $sq_wt = $cons->query("SELECT * FROM wire_transfer WHERE md5(id)='$tid' AND userid='$rowu->userid'");
    if($sq_wt->num_rows > 0){
      $wt = $sq_wt->fetch_object();
      
      // Allow user to see the form - verification happens on submit
      ?>
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6"><h3 class="m-0">Wire Transfer - Verification</h3></div>
          </div>
        </div>
      </div>
      <section class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-body p-5">
                  <div class="row">
                    <div class="col-12 col-md-6 offset-md-3">
                      <h3 class="lead font-weight-bold text-uppercase mb-4">Transfer Verification - Step 1 of 3</h3>
                      
                      <!-- Progress Bar -->
                      <div class="mb-4" id="progress-container" style="display: none;">
                        <div class="progress" style="height: 25px;">
                          <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" id="progressBar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                            <span id="progressText">0% Complete</span>
                          </div>
                        </div>
                      </div>
                      
                      <p class="lead mt-3 text-secondary">Enter the COT Code sent to your email below to begin the verification process</p>
                      
                      <?php if(isset($_SESSION['alert'])){
                        echo '<div class="alert alert-danger">'.$_SESSION['alert'].'</div>';
                        unset($_SESSION['alert']);
                      } ?>
                      
                      <form method="post" action="./wire-transfer?cotcode&tid=<?=$tid?>" id="cot-form">
                        <input type="hidden" name="tid" value="<?=$tid?>">
                        <div class="form-group">
                          <label class="lead font-weight-normal">Enter COT Code</label>
                          <div class="input-group">
                            <input type="text" name="cot" id="cot-input" class="form-control text-center" placeholder="000000" maxlength="6" pattern="[0-9]{6}" style="font-size: 24px; letter-spacing: 4px; font-weight: bold;" required autocomplete="off">
                          </div>
                          <small class="form-text text-muted">Check your email for the 6-digit COT code</small>
                        </div>
                        <input type="hidden" name="verify_cot" value="1">
                        <div class="form-group mt-4">
                          <button type="button" class="btn btn-primary btn-lg w-100" id="btnCOT">
                            <i class="fas fa-arrow-right mr-2"></i>Continue
                          </button>
                          <button type="button" class="btn btn-danger w-100 mt-2" onclick="window.location.href='./wire-transfer'">
                            <i class="fas fa-ban mr-2"></i>Cancel Transfer
                          </button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <script>
      $('#btnCOT').click(function(e){
        e.preventDefault();
        
        if(!$('#cot-input').val() || $('#cot-input').val().length !== 6){
          alert('Please enter a valid 6-digit COT code');
          return;
        }
        
        // Show progress bar
        $('#progress-container').show();
        $('#cot-form .form-group').first().hide();
        $('#btnCOT').html('<i class="fas fa-spinner fa-spin mr-2"></i>Verifying...').attr('disabled', true);
        
        // Start progress bar animation from 0% to 33%
        var progress = 0;
        var interval = setInterval(function(){
          progress += 1.5;
          if(progress >= 33){
            progress = 33;
            clearInterval(interval);
            $('#progressBar').css('width', '33%').attr('aria-valuenow', 33);
            $('#progressText').text('33% Complete');
            // Submit form after reaching 33%
            setTimeout(function(){
              document.getElementById('cot-form').submit();
            }, 300);
          }
          else{
            $('#progressBar').css('width', progress + '%').attr('aria-valuenow', progress);
            $('#progressText').text(Math.round(progress) + '% Complete');
          }
        }, 50);
      });
      
      // Restrict to numbers only
      $('#cot-input').on('input', function(){
        this.value = this.value.replace(/[^0-9]/g, '');
      });
      </script>
      <?php
    }
    else{
      header('Location: ./wire-transfer');
      exit;
    }
    exit;
  }
  
  // Show TAX code entry screen (at 50% progress)
  if(isset($_GET['taxcode']) && isset($_GET['tid'])){
    $tid = clean($_GET['tid']);
    $sq_wt = $cons->query("SELECT * FROM wire_transfer WHERE md5(id)='$tid' AND userid='$rowu->userid'");
    if($sq_wt->num_rows > 0){
      $wt = $sq_wt->fetch_object();
      
      // Allow user to see the form - verification happens on submit
      ?>
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6"><h3 class="m-0">Wire Transfer - Verification</h3></div>
          </div>
        </div>
      </div>
      <section class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-body p-5">
                  <div class="row">
                    <div class="col-12 col-md-6 offset-md-3">
                      <h3 class="lead font-weight-bold text-uppercase mb-4">Transfer Verification - Step 2 of 3</h3>
                      
                      <!-- Progress Bar -->
                      <div class="mb-4">
                        <div class="progress" style="height: 25px;">
                          <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" id="progressBar" style="width: 33%;" aria-valuenow="33" aria-valuemin="0" aria-valuemax="100">
                            <span id="progressText">33% Complete</span>
                          </div>
                        </div>
                      </div>
                      
                      <p class="lead mt-3 text-secondary">Enter the Tax Code to continue</p>
                      
                      <?php if(isset($_SESSION['alert'])){
                        echo '<div class="alert alert-danger">'.$_SESSION['alert'].'</div>';
                        unset($_SESSION['alert']);
                      } ?>
                      
                      <form method="post" action="./wire-transfer" id="tax-form">
                        <input type="hidden" name="tid" value="<?=$tid?>">
                        <input type="hidden" name="verify_tax" value="1">
                        <div class="form-group">
                          <label class="lead font-weight-normal">Enter Tax Code</label>
                          <div class="input-group">
                            <input type="text" name="tax" id="tax-input" class="form-control text-center" placeholder="000000" maxlength="6" pattern="[0-9]{6}" style="font-size: 24px; letter-spacing: 4px; font-weight: bold;" required autocomplete="off">
                          </div>
                          <small class="form-text text-muted">Check your email for the 6-digit Tax code</small>
                        </div>
                        <div class="form-group mt-4">
                          <button type="button" class="btn btn-primary btn-lg w-100" id="btnTAX">
                            <i class="fas fa-arrow-right mr-2"></i>Continue
                          </button>
                          <button type="button" class="btn btn-danger w-100 mt-2" onclick="window.location.href='./wire-transfer'">
                            <i class="fas fa-ban mr-2"></i>Cancel Transfer
                          </button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <script>
      $('#btnTAX').click(function(e){
        e.preventDefault();
        
        var taxValue = $('#tax-input').val().trim();
        if(!taxValue || taxValue.length !== 6){
          alert('Please enter a valid 6-digit Tax code');
          return;
        }
        
        $('#tax-form .form-group').first().hide();
        $('#btnTAX').html('<i class="fas fa-spinner fa-spin mr-2"></i>Processing...').attr('disabled', true);
        
        // Continue progress from 33% to 66%
        var progress = 33;
        var interval = setInterval(function(){
          progress += 1.5;
          if(progress >= 66){
            progress = 66;
            clearInterval(interval);
            $('#progressBar').css('width', '66%').attr('aria-valuenow', 66);
            $('#progressText').text('66% Complete');
            // Submit form after reaching 66%
            setTimeout(function(){
              $('#tax-form').submit();
            }, 300);
          }
          else{
            $('#progressBar').css('width', progress + '%').attr('aria-valuenow', progress);
            $('#progressText').text(Math.round(progress) + '% Complete');
          }
        }, 40);
      });
      
      // Restrict to numbers only
      $('#tax-input').on('input', function(){
        this.value = this.value.replace(/[^0-9]/g, '');
      });
      </script>
      <?php
    }
    else{
      header('Location: ./wire-transfer');
      exit;
    }
    exit;
  }
  
  // Show ANT code entry screen (FINAL STEP at 80% progress)
  if(isset($_GET['antcode']) && isset($_GET['tid'])){
    $tid = clean($_GET['tid']);
    $sq_wt = $cons->query("SELECT * FROM wire_transfer WHERE md5(id)='$tid' AND userid='$rowu->userid'");
    if($sq_wt->num_rows > 0){
      $wt = $sq_wt->fetch_object();
      
      // Allow user to see the form - verification happens on submit
      ?>
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6"><h3 class="m-0">Wire Transfer - Final Verification</h3></div>
          </div>
        </div>
      </div>
      <section class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-body p-5">
                  <div class="row">
                    <div class="col-12 col-md-6 offset-md-3">
                      <h3 class="lead font-weight-bold text-uppercase mb-4">Transfer Verification - Step 3 of 3 (Final Step)</h3>
                      
                      <!-- Progress Bar -->
                      <div class="mb-4">
                        <div class="progress" style="height: 25px;">
                          <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" id="progressBar" style="width: 66%;" aria-valuenow="66" aria-valuemin="0" aria-valuemax="100">
                            <span id="progressText">66% Complete</span>
                          </div>
                        </div>
                      </div>
                      
                      <p class="lead mt-3 text-secondary">Enter the Ant Code to complete the transaction</p>
                      
                      <?php if(isset($_SESSION['alert'])){
                        echo '<div class="alert alert-danger">'.$_SESSION['alert'].'</div>';
                        unset($_SESSION['alert']);
                      } ?>
                      
                      <form method="post" action="./wire-transfer?antcode&tid=<?=$tid?>" id="ant-form">
                        <input type="hidden" name="tid" value="<?=$tid?>">
                        <div class="form-group">
                          <label class="lead font-weight-normal">Enter Ant Code</label>
                          <div class="input-group">
                            <input type="text" name="ant" id="ant-input" class="form-control text-center" placeholder="000000" maxlength="6" pattern="[0-9]{6}" style="font-size: 24px; letter-spacing: 4px; font-weight: bold;" required autocomplete="off">
                          </div>
                          <small class="form-text text-muted">Check your email for the 6-digit Ant code</small>
                        </div>
                        <input type="hidden" name="verify_ant" value="1">
                        <div class="form-group mt-4">
                          <button type="button" class="btn btn-success btn-lg w-100" id="btnANT">
                            <i class="fas fa-check-circle mr-2"></i>Complete Transfer
                          </button>
                          <button type="button" class="btn btn-danger w-100 mt-2" onclick="window.location.href='./wire-transfer'">
                            <i class="fas fa-ban mr-2"></i>Cancel Transfer
                          </button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <script>
      $('#btnANT').click(function(e){
        e.preventDefault();
        
        if(!$('#ant-input').val() || $('#ant-input').val().length !== 6){
          alert('Please enter a valid 6-digit Ant code');
          return;
        }
        
        $('#ant-form .form-group').first().hide();
        $('#btnANT').html('<i class="fas fa-spinner fa-spin mr-2"></i>Completing...').attr('disabled', true);
        
        // Complete progress from 66% to 100%
        var progress = 66;
        var interval = setInterval(function(){
          progress += 2;
          if(progress >= 100){
            progress = 100;
            clearInterval(interval);
            $('#progressBar').css('width', '100%').attr('aria-valuenow', 100);
            $('#progressText').text('100% Complete');
            // Submit form after reaching 100%
            setTimeout(function(){
              document.getElementById('ant-form').submit();
            }, 500);
          }
          else{
            $('#progressBar').css('width', progress + '%').attr('aria-valuenow', progress);
            $('#progressText').text(Math.round(progress) + '% Complete');
          }
        }, 50);
      });
      
      // Restrict to numbers only
      $('#ant-input').on('input', function(){
        this.value = this.value.replace(/[^0-9]/g, '');
      });
      </script>
      <?php
    }
    else{
      header('Location: ./wire-transfer');
      exit;
    }
    exit;
  }
  
  // Show success screen
  if(isset($_GET['success']) && isset($_GET['trx'])){
    $ref = clean($_GET['trx']);
    $sqi = $cons->query("SELECT transactions.*, (SELECT currency_symbol FROM currencies WHERE id=transactions.currency LIMIT 1) AS cur, (SELECT currency_code FROM currencies WHERE id=transactions.currency LIMIT 1) AS ccode FROM transactions WHERE md5(refno)='$ref' AND userid='$rowu->userid'");
    if($sqi->num_rows > 0){
      $roi = $sqi->fetch_object();
      ?>
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6"><h3 class="m-0">Wire Transfer Successful</h3></div>
          </div>
        </div>
      </div>
      <section class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-body text-center p-5">
                  <i class="fas fa-check-circle fa-5x text-success mb-4"></i>
                  <h3 class="text-success">Wire Transfer Completed!</h3>
                  <p class="lead">Transaction Reference: <strong><?=$roi->refno?></strong></p>
                  <p class="lead">Amount: <strong><?=$roi->cur.number_format($roi->amount, 2)?></strong></p>
                  <p class="text-muted">Your transaction is now pending admin approval. The balance will be deducted once approved.</p>
                  <a href="./transaction-logs" class="btn btn-primary mt-3">View Transaction History</a>
                  <a href="./wire-transfer" class="btn btn-secondary mt-3">New Wire Transfer</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <?php
      exit;
    }
  }
  
  // ============================================================================
  // STEP 4: DISPLAY MAIN WIRE TRANSFER FORM
  // ============================================================================
  
  $sq_currencies = $cons->query("SELECT * FROM currencies ORDER BY id ASC");
  ?>

  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h3 class="m-0">Wire Transfer</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Wire Transfer</li>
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
            <div class="card-header">
              <h3 class="card-title font-weight-bold">Wire Transfer Requirements (International Transfer)</h3>
            </div>
            <div class="card-body">
              <?php 
              if(isset($_SESSION['alert'])){
                echo '<div class="alert alert-'.(isset($_SESSION['msg']['status']) && $_SESSION['msg']['status']=='success'?'success':'danger').' alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert">&times;</button>
                  '.$_SESSION['alert'].'
                </div>';
                if(isset($_SESSION['msg']) && is_array($_SESSION['msg'])){
                  echo '<script>notify("'.$_SESSION['msg']['status'].'", "'.upper($_SESSION['msg']['message']).'");</script>';
                }
                unset($_SESSION['alert']);
                unset($_SESSION['msg']);
              }
              ?>
              
              <!-- Wire Transfer Form -->
              <form method="post" id="wireTransferForm">
                
                <!-- Recipient's Full Name -->
                <div class="form-group">
                  <label class="font-weight-bold">
                    Recipient's Full Name <span class="text-danger">*</span>
                  </label>
                  <small class="form-text text-muted mb-2">Must match the name registered with their bank account</small>
                  <input type="text" name="accname" class="form-control" 
                         placeholder="Enter full name as registered with bank" 
                         value="<?=isset($_POST['accname'])?htmlspecialchars($_POST['accname']):''?>" 
                         required>
                </div>
                
                <!-- IBAN -->
                <div class="form-group">
                  <label class="font-weight-bold">
                    IBAN (International Bank Account Number) <span class="text-danger">*</span>
                  </label>
                  <small class="form-text text-muted mb-2">German IBANs are 22 characters long and start with "DE"</small>
                  <input type="text" name="iban" id="wire_iban" class="form-control text-uppercase" 
                         placeholder="DE89 3704 0044 0532 0130 00" 
                         value="<?=isset($_POST['iban'])?htmlspecialchars($_POST['iban']):''?>" 
                         maxlength="34" required>
                </div>
                
                <!-- BIC/SWIFT Code -->
                <div class="form-group">
                  <label class="font-weight-bold">
                    BIC/SWIFT Code <span class="text-danger">*</span>
                  </label>
                  <small class="form-text text-muted mb-2">Identifies the recipient's bank globally. Example: DEUTDEFFXXX for Deutsche Bank</small>
                  <input type="text" name="bic_swift" class="form-control text-uppercase" 
                         placeholder="DEUTDEFFXXX" 
                         value="<?=isset($_POST['bic_swift'])?htmlspecialchars($_POST['bic_swift']):''?>" 
                         maxlength="11" required>
                </div>
                
                <!-- Bank Name -->
                <div class="form-group">
                  <label class="font-weight-bold">
                    Bank Name <span class="text-danger">*</span>
                  </label>
                  <input type="text" name="bank_name" class="form-control" 
                         placeholder="Enter bank name" 
                         value="<?=isset($_POST['bank_name'])?htmlspecialchars($_POST['bank_name']):''?>" 
                         required>
                </div>
                
                <!-- Bank Address -->
                <div class="form-group">
                  <label class="font-weight-bold">
                    Bank Address
                  </label>
                  <small class="form-text text-muted mb-2">Sometimes required for international transfers, especially outside the EU</small>
                  <textarea name="bank_address" class="form-control" rows="3" 
                            placeholder="Enter bank address (Street, City, Country)"><?=isset($_POST['bank_address'])?htmlspecialchars($_POST['bank_address']):''?></textarea>
                </div>
                
                <!-- Transfer Amount and Currency -->
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="font-weight-bold">
                        Transfer Amount <span class="text-danger">*</span>
                      </label>
                      <input type="number" name="amt" id="wire_amt" class="form-control" 
                             placeholder="500.00" 
                             value="<?=isset($_POST['amt'])?htmlspecialchars($_POST['amt']):''?>" 
                             min="500" step="0.01" required>
                      <small class="form-text text-muted">Minimum: 500.00</small>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="font-weight-bold">
                        Currency <span class="text-danger">*</span>
                      </label>
                      <select name="currency" class="form-control" required>
                        <?php 
                        while($cur = $sq_currencies->fetch_object()){
                          $sel = (isset($_POST['currency']) && $_POST['currency']==$cur->id) ? 'selected' : '';
                          echo '<option value="'.$cur->id.'" '.$sel.'>'.$cur->currency_code.' - '.$cur->currency_symbol.'</option>';
                        }
                        ?>
                      </select>
                    </div>
                  </div>
                </div>
                
                <!-- Purpose of Payment -->
                <div class="form-group">
                  <label class="font-weight-bold">
                    Purpose of Payment
                  </label>
                  <small class="form-text text-muted mb-2">Optional for domestic transfers, but often required for international ones. Helps with compliance and tracking.</small>
                  <input type="text" name="purpose" class="form-control" 
                         placeholder="e.g., Invoice payment, Salary, etc." 
                         value="<?=isset($_POST['purpose'])?htmlspecialchars($_POST['purpose']):''?>">
                </div>
                
                <!-- Reference or Message -->
                <div class="form-group">
                  <label class="font-weight-bold">
                    Reference or Message
                  </label>
                  <small class="form-text text-muted mb-2">Optional field to include invoice numbers, account references, or notes for the recipient</small>
                  <textarea name="reference" class="form-control" rows="2" 
                            placeholder="Enter reference number, invoice number, or message for recipient"><?=isset($_POST['reference'])?htmlspecialchars($_POST['reference']):''?></textarea>
                </div>
                
                <!-- Submit Button -->
                <div class="form-group text-center mt-4">
                  <button type="button" class="btn btn-primary btn-lg px-5" onclick="showWirePinModal()">
                    <i class="fas fa-paper-plane mr-2"></i>Continue to Wire Transfer
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  
  <!-- PIN Verification Modal -->
  <div class="modal fade" id="wirePinModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fas fa-shield-alt mr-2"></i>PIN Verification Required</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <form method="post" id="wirePinForm">
          <div class="modal-body">
            <div class="alert alert-info">
              <i class="fas fa-info-circle mr-2"></i>
              Please enter your 4-digit transfer PIN to proceed with this wire transfer.
            </div>
            <div class="form-group">
              <label class="font-weight-bold">Enter Your 4-Digit Transfer PIN</label>
              <input type="password" name="pin" id="wire_transfer_pin" class="form-control text-center" 
                     placeholder="0000" maxlength="4" pattern="[0-9]{4}" 
                     style="font-size: 24px; letter-spacing: 8px; font-weight: bold;" 
                     required autocomplete="off">
              <?php if(isset($_SESSION['alert2p'])){
                echo '<div class="text-danger mt-2">'.$_SESSION['alert2p'].'</div>';
                unset($_SESSION['alert2p']);
              } ?>
            </div>
            <!-- Hidden fields from main form -->
            <input type="hidden" name="accname" id="wire_pin_accname">
            <input type="hidden" name="iban" id="wire_pin_iban">
            <input type="hidden" name="bic_swift" id="wire_pin_bic_swift">
            <input type="hidden" name="bank_name" id="wire_pin_bank_name">
            <input type="hidden" name="bank_address" id="wire_pin_bank_address">
            <input type="hidden" name="amt" id="wire_pin_amt">
            <input type="hidden" name="currency" id="wire_pin_currency">
            <input type="hidden" name="purpose" id="wire_pin_purpose">
            <input type="hidden" name="reference" id="wire_pin_reference">
            <input type="hidden" name="submit_wire_transfer" value="1">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary btn-lg">
              <i class="fas fa-check mr-2"></i>Confirm & Submit
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
  
  <script>
  function showWirePinModal(){
    var form = document.getElementById('wireTransferForm');
    if(!form.checkValidity()){
      form.reportValidity();
      return;
    }
    
    var accname = document.querySelector('[name="accname"]').value;
    var iban = document.getElementById('wire_iban').value.replace(/\s/g, '').toUpperCase();
    var bic_swift = document.querySelector('[name="bic_swift"]').value.toUpperCase();
    var bank_name = document.querySelector('[name="bank_name"]').value;
    var bank_address = document.querySelector('[name="bank_address"]').value || '';
    var amt = document.getElementById('wire_amt').value;
    var currency = document.querySelector('[name="currency"]').value;
    var purpose = document.querySelector('[name="purpose"]').value || '';
    var reference = document.querySelector('[name="reference"]').value || '';
    
    if(parseFloat(amt) < 500){
      alert('Minimum wire transfer amount is 500');
      document.getElementById('wire_amt').focus();
      return;
    }
    
    document.getElementById('wire_pin_accname').value = accname;
    document.getElementById('wire_pin_iban').value = iban;
    document.getElementById('wire_pin_bic_swift').value = bic_swift;
    document.getElementById('wire_pin_bank_name').value = bank_name;
    document.getElementById('wire_pin_bank_address').value = bank_address;
    document.getElementById('wire_pin_amt').value = amt;
    document.getElementById('wire_pin_currency').value = currency;
    document.getElementById('wire_pin_purpose').value = purpose;
    document.getElementById('wire_pin_reference').value = reference;
    
    $('#wirePinModal').modal('show');
    $('#wirePinModal').on('shown.bs.modal', function(){
      document.getElementById('wire_transfer_pin').focus();
    });
  }
  
  document.addEventListener('DOMContentLoaded', function(){
    var pinField = document.getElementById('wire_transfer_pin');
    if(pinField){
      pinField.addEventListener('input', function(e){
        this.value = this.value.replace(/[^0-9]/g, '');
      });
    }
  });
  </script>
  
<?php } ?>
