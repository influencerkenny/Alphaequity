<?php 
require_once('conf/config.inc.php');

// ============================================================================
// HANDLE CREDIT/DEBIT OPERATIONS
// ============================================================================
if(isset($_POST['processCreditDebit'])){
  $userid = clean($_POST['selected_user']);
  $operation = clean($_POST['operation']); // 'credit' or 'debit'
  $amount = (float)$_POST['amount'];
  $currency_id = (int)$_POST['currency'];
  $description = clean($_POST['description']);
  
  if(empty($userid) || $amount <= 0){
    $_SESSION['alert'] = '<div class="alert alert-danger">
      <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
      <i class="fas fa-exclamation-triangle mr-3 mb-1"></i> Invalid user or amount provided!
    </div>';
    header('Location: ./transfer');
    exit;
  }
  
  // Get user details
  $sq_user = $cons->query("SELECT * FROM users WHERE userid='$userid'");
  if($sq_user && $sq_user->num_rows > 0){
    $user = $sq_user->fetch_object();
    
    // Determine which balance field to use
    $balance_field = 'balance';
    $current_balance = (float)$user->balance;
    
    if($currency_id == 2 || $currency_id == 3){
      $balance_field = 'euro_balance';
      $current_balance = isset($user->euro_balance) ? (float)$user->euro_balance : 0;
    }
    
    // Get currency info
    $sq_cur = $cons->query("SELECT * FROM currencies WHERE id='$currency_id'");
    $cur_info = $sq_cur->fetch_object();
    $currency_symbol = $cur_info ? $cur_info->currency_symbol : '$';
    $currency_code = $cur_info ? $cur_info->currency_code : 'USD';
    
    $datetime = date('Y-m-d H:i:s');
    $refno = ($operation == 'credit' ? 'CRD/' : 'DEB/') . $user->id . date('diHs-my', strtotime($datetime));
    
    // Calculate new balance
    if($operation == 'credit'){
      $new_balance = $current_balance + $amount;
      $operation_type = 1; // Credit
      $trans_desc = 'Account credited with '.$currency_symbol.number_format($amount, 2).'. ' . ($description ? $description : 'Admin credit transaction');
    }
    else{
      // Debit - check if user has sufficient balance
      if($current_balance < $amount){
        $_SESSION['alert'] = '<div class="alert alert-danger">
          <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
          <i class="fas fa-exclamation-triangle mr-3 mb-1"></i> Insufficient balance! User has '.$currency_symbol.number_format($current_balance, 2).' but trying to debit '.$currency_symbol.number_format($amount, 2).'
        </div>';
        header('Location: ./transfer');
        exit;
      }
      $new_balance = $current_balance - $amount;
      $operation_type = 2; // Debit
      $trans_desc = 'Account debited with '.$currency_symbol.number_format($amount, 2).'. ' . ($description ? $description : 'Admin debit transaction');
    }
    
    // Update user balance
    $sq_update = $cons->query("UPDATE users SET $balance_field='$new_balance' WHERE userid='$userid'");
    
    if($sq_update){
      // Create transaction record
      $sql_trans = "INSERT INTO transactions SET 
        refno='".addslashes($refno)."',
        userid='".addslashes($userid)."',
        current_balance='$current_balance',
        operation_type='$operation_type',
        currency='$currency_id',
        charges='0.00',
        amount='$amount',
        new_balance='$new_balance',
        description='".addslashes($trans_desc)."',
        transaction_type='3',
        status='1',
        created_at='$datetime'
      ";
      
      $sq_insert = $cons->query($sql_trans);
      
      if($sq_insert){
        $op_text = $operation == 'credit' ? 'Credited' : 'Debited';
        $_SESSION['alert'] = '<div class="alert alert-success">
          <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
          <i class="fas fa-check-circle mr-3 mb-1"></i> Account successfully '.strtolower($op_text).'! New balance: '.$currency_symbol.number_format($new_balance, 2).'
        </div>';
      }
      else{
        // Balance updated but transaction not recorded - rollback balance
        $cons->query("UPDATE users SET $balance_field='$current_balance' WHERE userid='$userid'");
        $_SESSION['alert'] = '<div class="alert alert-danger">
          <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
          <i class="fas fa-exclamation-triangle mr-3 mb-1"></i> Balance updated but transaction record failed. Changes have been reverted.
        </div>';
      }
    }
    else{
      $_SESSION['alert'] = '<div class="alert alert-danger">
        <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
        <i class="fas fa-exclamation-triangle mr-3 mb-1"></i> Failed to update user balance!
      </div>';
    }
  }
  else{
    $_SESSION['alert'] = '<div class="alert alert-danger">
      <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
      <i class="fas fa-exclamation-triangle mr-3 mb-1"></i> User not found!
    </div>';
  }
  
  header('Location: ./transfer');
  exit;
}
?>

<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Credit/Debit Users</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="./">Home</a></li>
          <li class="breadcrumb-item active">Credit/Debit Users</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<section class="content">
  <div class="container-fluid">
    <?php if(isset($_SESSION['alert'])){
      echo $_SESSION['alert'];
      unset($_SESSION['alert']);
    } ?>
    
    <div class="row">
      <div class="col-md-12">
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-user-plus mr-2"></i>Credit / Debit User Account
            </h3>
          </div>
          <form method="post" id="creditDebitForm">
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="selected_user">Select User <span class="text-danger">*</span></label>
                    <select class="form-control select2" id="selected_user" name="selected_user" required style="width: 100%;">
                      <option value="">-- Select User --</option>
                      <?php
                      $sq_users = $cons->query("SELECT userid, fullname, email, balance, euro_balance, currency FROM users ORDER BY fullname ASC");
                      while($user = $sq_users->fetch_object()){
                        $sq_cur = $cons->query("SELECT currency_code, currency_symbol FROM currencies WHERE id='$user->currency'");
                        $cur_info = $sq_cur->fetch_object();
                        $symbol = $cur_info ? $cur_info->currency_symbol : '$';
                        $code = $cur_info ? $cur_info->currency_code : 'USD';
                        $balance = $user->currency == 2 ? (isset($user->euro_balance) ? $user->euro_balance : 0) : $user->balance;
                        echo '<option value="'.$user->userid.'" data-currency="'.$user->currency.'" data-balance="'.$balance.'">'.htmlspecialchars($user->fullname).' ('.$user->userid.') - Balance: '.$symbol.number_format($balance, 2).'</option>';
                      }
                      ?>
                    </select>
                  </div>
                </div>
                
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="operation">Operation Type <span class="text-danger">*</span></label>
                    <select class="form-control" id="operation" name="operation" required>
                      <option value="credit">Credit (Add to Balance)</option>
                      <option value="debit">Debit (Deduct from Balance)</option>
                    </select>
                  </div>
                </div>
              </div>
              
              <div class="row">
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="currency">Currency <span class="text-danger">*</span></label>
                    <select class="form-control" id="currency" name="currency" required>
                      <?php
                      $sq_currencies = $cons->query("SELECT * FROM currencies ORDER BY currency_code ASC");
                      while($cur = $sq_currencies->fetch_object()){
                        echo '<option value="'.$cur->id.'" data-symbol="'.$cur->currency_symbol.'">'.$cur->currency_code.' ('.$cur->currency_symbol.')</option>';
                      }
                      ?>
                    </select>
                  </div>
                </div>
                
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="amount">Amount <span class="text-danger">*</span></label>
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text" id="currency_symbol">$</span>
                      </div>
                      <input type="number" class="form-control" id="amount" name="amount" step="0.01" min="0.01" placeholder="0.00" required>
                    </div>
                  </div>
                </div>
                
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Current Balance</label>
                    <input type="text" class="form-control" id="current_balance_display" readonly placeholder="Select user to view balance">
                  </div>
                </div>
              </div>
              
              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label for="description">Description / Notes</label>
                    <textarea class="form-control" id="description" name="description" rows="3" placeholder="Optional: Add a note about this credit/debit transaction"></textarea>
                  </div>
                </div>
              </div>
              
              <div class="row">
                <div class="col-md-12">
                  <div class="alert alert-info">
                    <i class="fas fa-info-circle mr-2"></i>
                    <strong>Credit:</strong> Adds the specified amount to the user's balance.<br>
                    <strong>Debit:</strong> Deducts the specified amount from the user's balance (only if sufficient balance exists).
                  </div>
                </div>
              </div>
            </div>
            
            <div class="card-footer">
              <button type="submit" name="processCreditDebit" class="btn btn-primary">
                <i class="fas fa-check-circle mr-2"></i>Process Transaction
              </button>
              <button type="reset" class="btn btn-secondary">
                <i class="fas fa-redo mr-2"></i>Reset
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
    
    <!-- Recent Credit/Debit Transactions -->
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-history mr-2"></i>Recent Credit/Debit Transactions
            </h3>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-striped table-hover">
                <thead>
                  <tr>
                    <th>SN</th>
                    <th>User</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Currency</th>
                    <th>Previous Balance</th>
                    <th>New Balance</th>
                    <th>Description</th>
                    <th>Date</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $j = 1;
                  $sq_trans = $cons->query("SELECT transactions.*, 
                    (SELECT fullname FROM users WHERE userid=transactions.userid LIMIT 1) AS user_name,
                    (SELECT currency_code FROM currencies WHERE id=transactions.currency LIMIT 1) AS cur_code,
                    (SELECT currency_symbol FROM currencies WHERE id=transactions.currency LIMIT 1) AS cur_symbol
                    FROM transactions 
                    WHERE transaction_type='3' 
                    ORDER BY transactions.id DESC 
                    LIMIT 50");
                  
                  if($sq_trans && $sq_trans->num_rows > 0){
                    while($trans = $sq_trans->fetch_object()){
                      $type = (int)$trans->operation_type == 1 ? '<span class="badge badge-success">Credit</span>' : '<span class="badge badge-danger">Debit</span>';
                      echo '<tr>';
                      echo '<td>'.$j.'</td>';
                      echo '<td>'.htmlspecialchars($trans->user_name ? $trans->user_name : $trans->userid).'<br><small class="text-muted">'.$trans->userid.'</small></td>';
                      echo '<td>'.$type.'</td>';
                      echo '<td>'.($trans->cur_symbol ? $trans->cur_symbol : '$').number_format($trans->amount, 2).'</td>';
                      echo '<td>'.($trans->cur_code ? $trans->cur_code : 'USD').'</td>';
                      echo '<td>'.($trans->cur_symbol ? $trans->cur_symbol : '$').number_format($trans->current_balance, 2).'</td>';
                      echo '<td>'.($trans->cur_symbol ? $trans->cur_symbol : '$').number_format($trans->new_balance, 2).'</td>';
                      echo '<td>'.htmlspecialchars($trans->description).'</td>';
                      echo '<td>'.date('Y-m-d H:i', strtotime($trans->created_at)).'</td>';
                      echo '</tr>';
                      $j++;
                    }
                  }
                  else{
                    echo '<tr><td colspan="9" class="text-center text-muted py-4">No credit/debit transactions found</td></tr>';
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script src="../assets/js/select2.full.min.js"></script>
<script>
$(document).ready(function(){
  // Initialize Select2
  $('.select2').select2({
    theme: 'bootstrap4',
    placeholder: 'Select User',
    allowClear: true
  });
  
  // Update currency symbol when currency changes
  $('#currency').change(function(){
    var symbol = $(this).find('option:selected').data('symbol') || '$';
    $('#currency_symbol').text(symbol);
  });
  
  // Update balance display when user is selected
  $('#selected_user').change(function(){
    var $option = $(this).find('option:selected');
    var balance = parseFloat($option.data('balance')) || 0;
    var currency = parseInt($option.data('currency')) || 1;
    var symbol = '$';
    
    // Get currency symbol based on selected currency dropdown
    var selectedCurrency = $('#currency option:selected').data('symbol');
    symbol = selectedCurrency || '$';
    
    if(!isNaN(balance)){
      $('#current_balance_display').val(symbol + balance.toFixed(2));
      
      // Auto-select matching currency if user has a specific currency
      if(currency > 0){
        $('#currency').val(currency).trigger('change');
      }
    }
    else{
      $('#current_balance_display').val('');
    }
  });
  
  // Update currency symbol when currency changes and user is selected
  $('#currency').change(function(){
    var symbol = $(this).find('option:selected').data('symbol') || '$';
    $('#currency_symbol').text(symbol);
    
    // Update balance display with new symbol if user is selected
    var $selectedUser = $('#selected_user option:selected');
    if($selectedUser.val()){
      var balance = parseFloat($selectedUser.data('balance')) || 0;
      if(!isNaN(balance)){
        $('#current_balance_display').val(symbol + balance.toFixed(2));
      }
    }
  });
  
  // Form submission validation
  $('#creditDebitForm').submit(function(e){
    var operation = $('#operation').val();
    var amount = parseFloat($('#amount').val());
    var userBalance = parseFloat($('#selected_user option:selected').data('balance')) || 0;
    var selectedCurrency = $('#currency').val();
    var userCurrency = $('#selected_user option:selected').data('currency');
    
    if(!$('#selected_user').val()){
      alert('Please select a user');
      e.preventDefault();
      return false;
    }
    
    if(operation == 'debit'){
      // Check if user has sufficient balance (if same currency)
      if(userCurrency == selectedCurrency && userBalance < amount){
        if(!confirm('Insufficient balance! User has ' + $('#current_balance_display').val() + ' but trying to debit. Do you want to proceed anyway?')){
          e.preventDefault();
          return false;
        }
      }
    }
    
    var confirmText = operation == 'credit' ? 
      'Are you sure you want to CREDIT this account with ' + $('#currency_symbol').text() + amount.toFixed(2) + '?' : 
      'Are you sure you want to DEBIT ' + $('#currency_symbol').text() + amount.toFixed(2) + ' from this account?';
    
    if(!confirm(confirmText)){
      e.preventDefault();
      return false;
    }
  });
});
</script>
