<?php 
// ============================================================================
// TRANSFER SYSTEM - CLEAN REBUILD
// ============================================================================
// 1. User fills form -> 2. PIN verification -> 3. Create pending transaction
// ============================================================================

if((int)$rowu->kyc_status < 0){
  echo '<div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1 class="m-0">Important Info</h1></div>
      </div>
    </div>
  </div>
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="col-12 col-md-4 offset-md-4">
              <div class="text-center pb-3 pt-3 text-danger h4">
                <i class="fa fa-info-circle text-warning mb-4" style="font-size: 65px;"></i><br>
                Complete your "Know Your Customer (KYC)" Form to activate Transfer feature!
              </div>
              <div class="alert text-secondary border-bottom pb-4">
                Oops!, Your transfer has NOT been activated. Kindly complete your KYC to get started.
              </div>
              <div class="row mt-4">
                <div class="col-md-6 col-12 mb-3">
                  <a href="./kyc" class="btn btn-info w-100 rounded-0">Complete KYC</a>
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
  </section>';
}
else{
  // ============================================================================
  // STEP 1: HANDLE PIN VERIFICATION & CREATE PENDING TRANSACTION
  // Execute BEFORE any HTML output
  // ============================================================================
  if(isset($_POST['submit_transfer']) && isset($_POST['pin']) && !empty($_POST['pin'])){
    $pin = md5($_POST['pin']);
    
    // Verify PIN
    if($pin !== $rowu->transfer_pin){
      $_SESSION['alert'] = 'Incorrect Transfer PIN!';
      $_SESSION['msg'] = array('status' => 'error', 'message' => 'INCORRECT TRANSFER PIN');
      header('Location: ./transfer');
      exit;
    }
    
    // PIN verified - Get form data
    $accname = upper(clean($_POST['accname']));
    $iban = clean($_POST['iban']);
    $amt = (float)$_POST['amt'];
    $bkname_id = clean($_POST['bkname']);
    $descr = clean($_POST['descr']);
    $ctype = (int)$_POST['ctype'];
    
    // Validate amount (minimum 500)
    if($amt < 500){
      $_SESSION['alert'] = 'Minimum transfer amount is 500 EUR';
      $_SESSION['msg'] = array('status' => 'error', 'message' => 'MINIMUM AMOUNT IS 500 EUR');
      header('Location: ./transfer');
      exit;
    }
    
    // Get charges
    $charges = 0.00;
    if(!empty($ctype)){
      $sqc = $cons->query("SELECT * FROM transfer_charges WHERE id='$ctype'");
      if($sqc->num_rows > 0){
        $roc = $sqc->fetch_object();
        $charges = (float)$amt * ((float)$roc->charges/100);
      }
    }
    
    $total = $amt + $charges;
    
    // Check balance
    if($total > $rowu->balance){
      $_SESSION['alert'] = 'Insufficient funds!';
      $_SESSION['msg'] = array('status' => 'error', 'message' => 'INSUFFICIENT FUNDS');
      header('Location: ./transfer');
      exit;
    }
    
    // Get bank name
    $bank = '';
    if(!empty($bkname_id)){
      $sqr2 = $cons->query("SELECT * FROM banks WHERE id='$bkname_id'");
      if($sqr2->num_rows > 0){
        $ror2 = $sqr2->fetch_object();
        $bank = sentence($ror2->bkname);
      }
    }
    
    // Create transaction reference
    $datetime = date('Y-m-d H:i:s');
    $trx = 'TRX/'.$rowu->id.date('diHs-my', strtotime($datetime));
    $bal = $rowu->balance; // Current balance - NOT deducted yet
    
    // Prepare description
    $amtx = $rowu->currencycode.number_format($amt, 2);
    $charge = $rowu->currencycode.number_format($charges, 2);
    $description = 'Pending Transfer: The Sum of '.$amtx.' will be debited from your account to '.$accname.' - '.$iban.($bank ? ' : '.$bank : '').' | Ref. No.: '.$trx.' | Charges: '.$charge;
    $receiver_info = $accname.' - '.$iban.($bank ? ' | '.$bank : '');
    
    // INSERT PENDING TRANSACTION (status=0, no balance deduction)
    $sql = "INSERT INTO transactions SET 
      refno='".addslashes($trx)."',
      userid='".addslashes($rowu->userid)."',
      current_balance='$bal',
      operation_type='2',
      currency='$rowu->currency',
      charges='$charges',
      amount='$amt',
      new_balance='$bal',
      description='".addslashes($description)."',
      receiver_userid='".addslashes($receiver_info)."',
      transaction_type='1',
      status='0',
      created_at='$datetime'
    ";
    
    $result = $cons->query($sql);
    
    if($result){
      $_SESSION['alert'] = 'Transfer initiated successfully! Transaction is now pending approval.';
      $_SESSION['msg'] = array('status' => 'success', 'message' => 'TRANSFER PENDING APPROVAL');
      header('Location: ./transfer?success');
      exit;
    }
    else{
      $_SESSION['alert'] = 'Transaction could not be created. Please try again.';
      $_SESSION['msg'] = array('status' => 'error', 'message' => 'TRANSACTION CREATION FAILED');
      header('Location: ./transfer');
      exit;
    }
  }
  
  // ============================================================================
  // STEP 2: DISPLAY TRANSFER FORM
  // ============================================================================
  
  // Get default transfer type and charges
  $default_ctype = 2; // OTHER BANK
  $ctype = isset($_POST['ctype']) ? (int)$_POST['ctype'] : $default_ctype;
  
  $charge_data = null;
  if(!empty($ctype)){
    $sqc = $cons->query("SELECT * FROM transfer_charges WHERE id='$ctype'");
    if($sqc->num_rows > 0){
      $charge_data = $sqc->fetch_object();
    }
  }
  
  $min_amount = $charge_data ? (float)$charge_data->min_amount : 500;
  $max_amount = $charge_data ? (float)$charge_data->max_amount : 15000;
  if($max_amount > $rowu->balance){
    $max_amount = $rowu->balance;
  }
  ?>

  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h3 class="m-0">Transfer/Send</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Transfer/Send</li>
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
              <h3 class="card-title font-weight-bold">Local Transfer Requirements (SEPA)</h3>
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
              
              <?php if(isset($_GET['success'])){ ?>
                <div class="alert alert-success">
                  <i class="fas fa-check-circle mr-2"></i>
                  <strong>Success!</strong> Your transfer has been initiated and is pending admin approval. 
                  You can check the status in your <a href="./transaction-logs" class="alert-link">Transaction History</a>.
                </div>
              <?php } ?>
              
              <!-- Transfer Form -->
              <form method="post" id="transferForm">
                <input type="hidden" name="ctype" value="<?=$ctype?>">
                
                <!-- Recipient's Full Name -->
                <div class="form-group">
                  <label class="font-weight-bold">
                    Recipient's Full Name <span class="text-danger">*</span>
                  </label>
                  <input type="text" name="accname" class="form-control" 
                         placeholder="Enter full name as it appears on bank account" 
                         value="<?=isset($_POST['accname'])?htmlspecialchars($_POST['accname']):''?>" 
                         required>
                </div>
                
                <!-- IBAN -->
                <div class="form-group">
                  <label class="font-weight-bold">
                    IBAN (International Bank Account Number) <span class="text-danger">*</span>
                  </label>
                  <input type="text" name="iban" id="iban" class="form-control text-uppercase" 
                         placeholder="DE89 3704 0044 0532 0130 00" 
                         value="<?=isset($_POST['iban'])?htmlspecialchars($_POST['iban']):''?>" 
                         maxlength="34" required>
                  <small class="form-text text-muted">German IBANs start with "DE" and are 22 characters long</small>
                </div>
                
                <!-- Bank Name -->
                <div class="form-group">
                  <label class="font-weight-bold">
                    Bank Name <span class="text-danger">*</span>
                  </label>
                  <select name="bkname" class="form-control" required>
                    <option value="">Select Bank</option>
                    <?php 
                    $sqb = $cons->query("SELECT * FROM banks WHERE country='DE' OR country='Germany' ORDER BY bkname ASC");
                    while($rob = $sqb->fetch_object()){
                      $sel = (isset($_POST['bkname']) && $_POST['bkname']==$rob->id) ? 'selected' : '';
                      echo '<option value="'.$rob->id.'" '.$sel.'>'.$rob->bkname.'</option>';
                    }
                    ?>
                  </select>
                </div>
                
                <!-- Transfer Amount -->
                <div class="form-group">
                  <label class="font-weight-bold">
                    Transfer Amount (EUR) <span class="text-danger">*</span>
                  </label>
                  <input type="number" name="amt" id="amt" class="form-control" 
                         placeholder="500.00" 
                         value="<?=isset($_POST['amt'])?htmlspecialchars($_POST['amt']):''?>" 
                         min="<?=$min_amount?>" max="<?=$max_amount?>" 
                         step="0.01" required>
                  <small class="form-text text-muted">Minimum: <?=number_format($min_amount,2)?> EUR</small>
                </div>
                
                <!-- Payment Reference -->
                <div class="form-group">
                  <label class="font-weight-bold">
                    Payment Reference (Optional)
                  </label>
                  <input type="text" name="descr" class="form-control" 
                         placeholder="e.g., Invoice number, Rent, Salary, etc." 
                         value="<?=isset($_POST['descr'])?htmlspecialchars($_POST['descr']):''?>">
                </div>
                
                <!-- Submit Button -->
                <div class="form-group text-center mt-4">
                  <button type="button" class="btn btn-primary btn-lg px-5" onclick="showPinModal()">
                    <i class="fas fa-paper-plane mr-2"></i>Continue to Transfer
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
  <div class="modal fade" id="pinModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fas fa-shield-alt mr-2"></i>PIN Verification Required</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <form method="post" id="pinForm">
          <div class="modal-body">
            <div class="alert alert-info">
              <i class="fas fa-info-circle mr-2"></i>
              Please enter your 4-digit transfer PIN to proceed with this transaction.
            </div>
            <div class="form-group">
              <label class="font-weight-bold">Enter Your 4-Digit Transfer PIN</label>
              <input type="password" name="pin" id="transfer_pin" class="form-control text-center" 
                     placeholder="0000" maxlength="4" pattern="[0-9]{4}" 
                     style="font-size: 24px; letter-spacing: 8px; font-weight: bold;" 
                     required autocomplete="off">
              <?php if(isset($_SESSION['alert2p'])){
                echo '<div class="text-danger mt-2">'.$_SESSION['alert2p'].'</div>';
                unset($_SESSION['alert2p']);
              } ?>
            </div>
            <!-- Hidden fields from main form -->
            <input type="hidden" name="accname" id="pin_accname">
            <input type="hidden" name="iban" id="pin_iban">
            <input type="hidden" name="bkname" id="pin_bkname">
            <input type="hidden" name="amt" id="pin_amt">
            <input type="hidden" name="descr" id="pin_descr">
            <input type="hidden" name="ctype" value="<?=$ctype?>">
            <input type="hidden" name="submit_transfer" value="1">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary btn-lg">
              <i class="fas fa-check mr-2"></i>Confirm & Submit Transfer
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
  
  <script>
  function showPinModal(){
    // Validate form first
    var form = document.getElementById('transferForm');
    if(!form.checkValidity()){
      form.reportValidity();
      return;
    }
    
    // Get form values
    var accname = document.querySelector('[name="accname"]').value;
    var iban = document.getElementById('iban').value.replace(/\s/g, '').toUpperCase();
    var bkname = document.querySelector('[name="bkname"]').value;
    var amt = document.getElementById('amt').value;
    var descr = document.querySelector('[name="descr"]').value || '';
    
    // Validate amount minimum
    if(parseFloat(amt) < 500){
      alert('Minimum transfer amount is 500 EUR');
      document.getElementById('amt').focus();
      return;
    }
    
    // Populate hidden fields in PIN form
    document.getElementById('pin_accname').value = accname;
    document.getElementById('pin_iban').value = iban;
    document.getElementById('pin_bkname').value = bkname;
    document.getElementById('pin_amt').value = amt;
    document.getElementById('pin_descr').value = descr;
    
    // Show modal
    $('#pinModal').modal('show');
    
    // Focus PIN field after modal is shown
    $('#pinModal').on('shown.bs.modal', function(){
      document.getElementById('transfer_pin').focus();
    });
  }
  
  // Restrict PIN to numbers only
  document.addEventListener('DOMContentLoaded', function(){
    var pinField = document.getElementById('transfer_pin');
    if(pinField){
      pinField.addEventListener('input', function(e){
        this.value = this.value.replace(/[^0-9]/g, '');
      });
    }
  });
  </script>
  
<?php } ?>
