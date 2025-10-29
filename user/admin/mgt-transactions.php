<?php
// ============================================================================
// HANDLE APPROVE/DECLINE TRANSACTIONS
// ============================================================================
if(isset($_GET['approve']) && isset($_GET['refno'])){
  $refno = clean($_GET['refno']);
  
  // Find transaction
  $sq_trans = $cons->query("SELECT * FROM transactions WHERE refno='$refno' AND status='0'");
  if($sq_trans->num_rows > 0){
    $trans = $sq_trans->fetch_object();
    
    // Get user balance - check currency for wire transfers
    $sq_user = $cons->query("SELECT balance, euro_balance FROM users WHERE userid='$trans->userid'");
    $user = $sq_user->fetch_object();
    
    // Determine which balance to use based on transaction currency
    $currency_id = (int)$trans->currency;
    if($currency_id == 2 || $currency_id == 3){ // EUR or other currency
      $current_balance = isset($user->euro_balance) ? (float)$user->euro_balance : 0;
      $balance_field = 'euro_balance';
    }
    else{ // Default to USD (currency_id = 1)
      $current_balance = (float)$user->balance;
      $balance_field = 'balance';
    }
    
    $total_amount = (float)$trans->amount + (float)$trans->charges;
    $new_balance = $current_balance - $total_amount;
    
    if($new_balance < 0){
      $_SESSION['alert'] = 'Insufficient balance in user account. Cannot approve transaction.';
      $_SESSION['msg'] = array('status' => 'error', 'message' => 'INSUFFICIENT BALANCE');
    }
    else{
      // Deduct balance from user (from appropriate currency field)
      $cons->query("UPDATE users SET $balance_field='$new_balance' WHERE userid='$trans->userid'");
      
      // Update transaction status to completed
      $cons->query("UPDATE transactions SET status='1', new_balance='$new_balance' WHERE refno='$refno' AND id='$trans->id'");
      
      $_SESSION['alert'] = 'Transaction approved successfully. Balance has been deducted.';
      $_SESSION['msg'] = array('status' => 'success', 'message' => 'TRANSACTION APPROVED');
    }
  }
  else{
    $_SESSION['alert'] = 'Transaction not found or already processed.';
    $_SESSION['msg'] = array('status' => 'error', 'message' => 'TRANSACTION NOT FOUND');
  }
  header('Location: ./mgt-transactions');
  exit;
}

if(isset($_GET['decline']) && isset($_GET['refno'])){
  $refno = clean($_GET['refno']);
  
  // Find transaction
  $sq_trans = $cons->query("SELECT * FROM transactions WHERE refno='$refno' AND status='0'");
  if($sq_trans->num_rows > 0){
    $trans = $sq_trans->fetch_object();
    
    // Update transaction status to declined (do NOT deduct balance)
    $cons->query("UPDATE transactions SET status='2' WHERE refno='$refno' AND id='$trans->id'");
    
    $_SESSION['alert'] = 'Transaction declined successfully.';
    $_SESSION['msg'] = array('status' => 'success', 'message' => 'TRANSACTION DECLINED');
  }
  else{
    $_SESSION['alert'] = 'Transaction not found or already processed.';
    $_SESSION['msg'] = array('status' => 'error', 'message' => 'TRANSACTION NOT FOUND');
  }
  header('Location: ./mgt-transactions');
  exit;
}
?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3 class="m-0">Approve Transactions</h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Approve Transactions</li>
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
              
              <?php 
              if(isset($_SESSION['alert'])){
                $alert_class = (isset($_SESSION['msg']['status']) && $_SESSION['msg']['status']=='success') ? 'alert-success' : 'alert-danger';
                echo '<div class="alert '.$alert_class.' alert-dismissible">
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

              <div class="w-100 text-right mb-3">
                <form method="post">
                  <div class="input-group">
                    <span class="input-group-prepend input-group-text bg-secondary" id="btn-pdate">
                      <i class="fas fa-calendar-alt"></i>
                    </span>
                    <input type="text" name="pdate" id="pdate" class="form-control rounded-0" value="<?=(isset($_REQUEST['pdate'])?clean($_REQUEST['pdate']):'')?>" placeholder="YYYY/MM/DD " required="required">

                    <span class="input-group-append">
                      <button type="submit" class="btn btn-primary rounded-0 input-group-text">
                         SHOW <i class="fas fa-search ml-3"></i>
                      </button>

                      <?php if(isset($_POST['pdate'])){?>
                        <button type="button" class="btn btn-default rounded-0" onclick="javascript: document.getElementById('refresh-tab').classList.add('fa-spin'); window.location.href='./mgt-transaction';">
                          REFRESH <i class="fas fa-circle-notch ml-3" id="refresh-tab"></i>
                        </button>
                      <?php }?>
                    </span>
                  </div>
                </form>
              </div>


              <div class="card">
                <!-- <div class="card-header">
                  <h3 class="card-title font-weight-bold">History</h3>

                  <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                      <i class="fas fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="maximize" data-role="button">
                      <i class="fas fa-expand"></i>
                    </button>
                  </div>
                </div> -->

                <div class="card-body p-0">
                  <div class="col-12" style="max-height: 425px; overflow: auto;">
                    <div class="card-body">

                      <table id="tTable2" class="table table-sm table-hover table-striped tTable2">
                      <thead>
                      <tr>
                        <th width="2%">
                          <div class="icheck-primary">
                            <input type="checkbox" name="tchkAll" id="tchkAll">
                            <label for="tchkAll">&emsp;</label>
                          </div>
                        </th>
                        <th width="10%">ACCOUNT HOLDER</th>
                        <th class="text-left" width="10%">TRX NO.</th>
                        <th class="text-left" width="15%">AMOUNT</th>
                        <th class="text-left" width="5%">TYPE</th>
                        <th class="text-left">DESCRIPTION</th>
                        <th class="text-left" width="8%">STATUS</th>
                        <th class="text-left" width="10%">ACTION</th>
                      </tr>
                      </thead>
                      <tbody>
                        <?php 
                        $j=($offset+1); $profits=0; $credit=0; $debit=0;


                        ////////////////////CREDITS
                        $sqlr=$cons->query("SELECT SUM(charges) AS charge, SUM(amount) AS credit 
                          FROM transactions 
                          WHERE operation_type='1' AND transaction_type != '12' 
                          ORDER BY created_at DESC");
                        $cre=$sqlr->fetch_object();

                        ////////////////////DEBITS
                        $sqlr2=$cons->query("SELECT SUM(charges) AS charge, SUM(amount) AS debit 
                          FROM transactions 
                          WHERE operation_type='2' AND transaction_type != '12'  
                          ORDER BY created_at DESC");
                        $deb=$sqlr2->fetch_object();
                        /////////////////////////////////////////////////////////////////////

                        if(isset($_REQUEST['pdate'])){
                          if(!empty($_REQUEST['pdate']) && !is_null($_REQUEST['pdate'])){
                            $pdate=explode(' - ',clean($_REQUEST['pdate']));

                            $sqlt=$cons->query("SELECT transactions.*, 
                                (SELECT fullname FROM users WHERE userid=transactions.userid) AS sender, 
                                (SELECT fullname FROM users WHERE userid=transactions.receiver_userid) AS receiver, 
                                (SELECT phone FROM users WHERE userid=transactions.userid LIMIT 1) AS phone, 
                                (SELECT phone FROM users WHERE userid=transactions.receiver_userid LIMIT 1) AS phone2, 
                                (SELECT currency_code FROM currencies WHERE id=transactions.currency) AS curcode, 
                                (SELECT currency_symbol FROM currencies WHERE id=transactions.currency) AS cursymbol 
                              FROM transactions 
                              WHERE (DATE(created_at) >= '$pdate[0]' AND DATE(created_at) <= '$pdate[1]') AND transaction_type != '12' 
                              ORDER BY created_at DESC
                            ");

                            //$sqln=$cons->query("SELECT * FROM transactions WHERE (DATE(created_at) >= '$pdate[0]' AND DATE(created_at) <= '$pdate[1]') ORDER BY created_at DESC");
                          }
                          else{
                            $sqlt=$cons->query("SELECT transactions.*, 
                                (SELECT fullname FROM users WHERE userid=transactions.userid) AS sender, 
                                (SELECT fullname FROM users WHERE userid=transactions.receiver_userid) AS receiver, 
                                (SELECT phone FROM users WHERE userid=transactions.userid LIMIT 1) AS phone, 
                                (SELECT phone FROM users WHERE userid=transactions.receiver_userid LIMIT 1) AS phone2, 
                                (SELECT currency_code FROM currencies WHERE id=transactions.currency) AS curcode, 
                                (SELECT currency_symbol FROM currencies WHERE id=transactions.currency) AS cursymbol, 
                                (SELECT slug FROM transaction_charges WHERE id=transactions.operation_type) AS operation 
                              FROM transactions WHERE transaction_type != '12' 
                              ORDER BY created_at DESC
                            ");

                            //LIMIT $offset, $reclimit
                            //$sqln=$cons->query("SELECT * FROM transactions ORDER BY created_at DESC");
                          }
                          //$totrec=$sqln->num_rows;
                        }
                        else{
                          $sqlt=$cons->query("SELECT transactions.*, 
                              (SELECT fullname FROM users WHERE userid=transactions.userid LIMIT 1) AS sender, 
                              (SELECT fullname FROM users WHERE userid=transactions.receiver_userid LIMIT 1) AS receiver, 
                              (SELECT phone FROM users WHERE userid=transactions.userid LIMIT 1) AS phone, 
                              (SELECT phone FROM users WHERE userid=transactions.receiver_userid LIMIT 1) AS phone2, 
                              (SELECT currency_code FROM currencies WHERE id=transactions.currency) AS curcode, 
                              (SELECT currency_symbol FROM currencies WHERE id=transactions.currency) AS cursymbol, 
                              (SELECT slug FROM transaction_charges WHERE id=transactions.operation_type) AS operation 
                            FROM transactions WHERE transaction_type != '12' 
                            ORDER BY created_at DESC
                          ");


                          //$sqln=$cons->query("SELECT * FROM transactions ORDER BY id DESC");
                          //$totrec=$sqln->num_rows;
                        }

                        while($rot=$sqlt->fetch_object()){
                          $chargef=0;
                          
                          if((int)$rot->transaction_type == 1 && (int)$rot->operation_type == 2){ ////DEBITS
                            $color="text-danger";
                            $sign='-';
                            $icon='bg-danger';
                            $sta='<span class="ion ion-arrow-swap text-lg"></span>';
                            $title='Transfer of funds';
                            $heading='FUND TRANSFER';
                            $receipt=true;
                          }
                          elseif((int)$rot->transaction_type == 1 && (int)$rot->operation_type == 1){ ////CREDIT
                            $color="text-success";
                            $sign='+';
                            $icon='bg-success';
                            $sta='<span class="ion ion-arrow-swap text-lg"></span>';
                            $title='Credit of funds';
                            $heading='FUND DEPOSIT';
                            //$credit += (float)$rot->amount;
                          }
                          //////////////////////DEPOSITS
                          elseif((int)$rot->transaction_type == 2 && (int)$rot->operation_type == 1){
                            $color="text-success";
                            $sign='+';
                            $icon='bg-success';
                            $sta='<span class="ion ion-arrow-graph-down-right text-lg"></span>';
                            $title='Deposit of funds';
                            $heading='FUND DEPOSIT';
                          }
                          elseif((int)$rot->transaction_type == 2 && (int)$rot->operation_type == 3){
                            $color="text-danger";
                            $sign='-';
                            $icon='bg-danger';
                            $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                            $title='Deposit of funds';
                            $heading='FUND REQUEST';
                          }
                          ///////////////////FUND REQUESTS
                          elseif((int)$rot->transaction_type == 3 && (int)$rot->operation_type == 1){ /////APPROVAL
                              $color="text-success";
                              $sign='+';
                              $icon='bg-success';
                              $sta='<span class="ion ion-arrow-graph-up-left text-lg"></span>';
                              $title='Deposit of funds from Request';
                              $heading='REQUEST DEPOSIT';
                          }
                          elseif((int)$rot->transaction_type == 3 && (int)$rot->operation_type == 2){////////SENTS/REQUEST
                            $color="text-danger";
                            $sign='-';
                            $icon='bg-danger';
                            $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                            $title='Request of funds';
                            $heading='FUND REQUEST';
                          }
                          elseif((int)$rot->transaction_type == 3 && (int)$rot->operation_type == 3){////////SENTS/REQUEST
                            $color="text-danger";
                            $sign='';
                            $icon='bg-danger';
                            $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                            $title='Request of funds';
                            $heading='FUND REQUEST';
                          }
                          elseif((int)$rot->transaction_type == 4 && (int)$rot->operation_type == 2){////////SENTS/REQUEST
                            $color="text-danger";
                            $sign='-';
                            $icon='bg-danger';
                            $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                            $title='Request of funds';
                            $heading='BILL PAYMENT';
                          }
                          elseif((int)$rot->transaction_type == 5 && (int)$rot->operation_type == 1){////////SENTS/REQUEST
                            $color="text-success";
                            $sign='+';
                            $icon='bg-success';
                            $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                            $title='International Transfer of funds';
                            $heading='INTERNATIONAL TRANSFER';
                          }
                          elseif((int)$rot->transaction_type == 5 && (int)$rot->operation_type == 2){////////SENTS/REQUEST
                            $color="text-danger";
                            $sign='-';
                            $icon='bg-danger';
                            $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                            $title='International Transfer of funds';
                            $heading='INTERNATIONAL TRANSFER';
                          }
                          elseif((int)$rot->transaction_type == 5 && (int)$rot->operation_type == 3){////////SENTS/REQUEST
                            $color="text-danger";
                            $sign='';
                            $icon='bg-danger';
                            $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                            $title='International Transfer of funds';
                            $heading='INTERNATIONAL TRANSFER';
                          }
                          elseif((int)$rot->transaction_type == 7 && (int)$rot->operation_type == 1){////////SENTS/MOBILE MONEY
                            $color="text-success";
                            $sign='+';
                            $icon='bg-success';
                            $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                            $title='Mobile Transfer of funds';
                            $heading='MOBILE PAYMENT';
                          }
                          elseif((int)$rot->transaction_type == 7 && (int)$rot->operation_type == 2){////////SENTS/REQUEST
                            $color="text-danger";
                            $sign='-';
                            $icon='bg-danger';
                            $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                            $title='Mobile Transfer of funds';
                            $heading='MOBILE PAYMENT';
                          }
                          elseif((int)$rot->transaction_type == 7 && (int)$rot->operation_type == 3){////////SENTS/REQUEST
                            $color="text-danger";
                            $sign='';
                            $icon='bg-danger';
                            $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                            $title='Mobile Transfer of funds';
                            $heading='MOBILE PAYMENT';
                          }
                          elseif((int)$rot->transaction_type == 8 && (int)$rot->operation_type == 1){////////SENTS/MOBILE MONEY
                            $color="text-success";
                            $sign='+';
                            $icon='bg-success';
                            $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                            $title='Qrcode Credit of funds';
                            $heading='QRCODE PAYMENT';
                          }
                          elseif((int)$rot->transaction_type == 8 && (int)$rot->operation_type == 2){////////SENTS/REQUEST
                            $color="text-danger";
                            $sign='-';
                            $icon='bg-danger';
                            $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                            $title='Qrcode Transfer of funds';
                            $heading='QRCODE TRANSFER';
                          }
                          elseif((int)$rot->transaction_type == 8 && (int)$rot->operation_type == 3){////////SENTS/REQUEST
                            $color="text-danger";
                            $sign='';
                            $icon='bg-danger';
                            $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                            $title='Qrcode Declined of funds';
                            $heading='QRCODE PAYMENT';
                          }
                          else{
                              $color="text-secondary";
                              $sign='';
                              $icon='bg-secondary';
                              $sta='<span class="ion ion-contrast text-lg"></span>';
                              $title='Other Transactions';
                              $heading='';
                              //$debit += 0;
                          }

                          $type="";  $log='';
                          if((int)$rot->operation_type == 1){
                            $type="CR";
                            $log='<div class="bg-success lead font-weight-bold text-center p-2" style="border-radius: 45%;">CR</div>';
                          }
                          elseif((int)$rot->operation_type == 2){
                            $type="DR";
                            $log='<div class="bg-danger lead font-weight-bold text-center p-2" style="border-radius: 45%;">DR</div>';
                          }
                          elseif((int)$rot->operation_type == 3){
                            $type="Decline";
                            $log='<div class="bg-danger lead font-weight-bold justify-content-between align-items-center p-2" style="border-radius: 50%;">DL</div>';
                          }

                          if((int)$rot->status == 1){
                            $status='Completed';
                            $color1="text-success";
                          }
                          elseif((int)$rot->status == 2){
                            $status='Declined';
                            $color1="text-danger";
                          }
                          else{
                            $color="text-dark";
                            $color1="text-primary";
                            $status='Pending';
                          }

                        ?>
                        <tr class="">
                          <td width="2%">
                            <div class="icheck-primary">
                              <input type="checkbox" class="tchk" name="tchk[]" id="tchk<?=md5($rot->id)?>" value="<?=md5($rot->id)?>">
                              <label for="tchk<?=md5($rot->id)?>">&emsp;</label>
                            </div>
                          </td>
                          <td class="text-left" nowrap="nowrap">
                            <span class="d-block text-secondary" style="font-size: 18px;"><?=$rot->sender?></span>
                            <span class="d-block text-secondary" style="font-size: 14px;"><?=$rot->userid?></span>
                          </td>
                          <td nowrap="nowrap">
                            <!-- <span class="float-right"><?=$sta?></span> -->
                            <span class="d-block lead desc-heading text-secondary" style="letter-spacing: -1.1px; font-weight: 500; font-family: sans-serif; font-size: 20px;"><?=$rot->refno?></span>
                            <span class="d-block text-muted"><?=date('d M Y h:i a', strtotime($rot->created_at))?></span>
                            <span class="d-block text-secondary" style="font-size: 14px;"><?=$heading?></span>
                          </td>

                          <td class="text-left" nowrap="nowrap">
                             <span class="d-block lead desc-heading <?=$color?>" style="letter-spacing: -1.1px; font-weight: 500;"><?=$sign.' '.number_format($rot->amount,2).' '.$rot->curcode?></span>
                          </td>

                          <td class="text-left" nowrap="nowrap">
                            <span class="d-block lead text-secondary" style="letter-spacing: -1.1px; font-weight: 500;"><?=$type?></span>
                          </td>
                          <td class="text-left text-secondary">
                            <?=$rot->description?>
                          </td>
                          <td class="text-left" nowrap="nowrap">
                            <span class="badge badge-<?=($status=='Completed'?'success':($status=='Declined'?'danger':'warning'))?> badge-lg">
                              <?=$status?>
                            </span>
                          </td>
                          <td class="text-left" nowrap="nowrap">
                            <?php if((int)$rot->status == 0 && ((int)$rot->transaction_type == 1 || (int)$rot->transaction_type == 5) && (int)$rot->operation_type == 2){ ?>
                              <!-- Pending Transfer or Wire Transfer - Show Approve/Decline buttons -->
                              <div class="btn-group-vertical w-100" style="gap: 5px;">
                                <a href="./mgt-transactions?approve=1&refno=<?=$rot->refno?>" 
                                   class="btn btn-success btn-sm" 
                                   onclick="return confirm('Are you sure you want to approve this transaction? Balance will be deducted from user account.');">
                                  <i class="fas fa-check mr-1"></i>Approve
                                </a>
                                <a href="./mgt-transactions?decline=1&refno=<?=$rot->refno?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Are you sure you want to decline this transaction?');">
                                  <i class="fas fa-times mr-1"></i>Decline
                                </a>
                              </div>
                            <?php } else { ?>
                              <!-- Other transactions - Show EDIT button -->
                              <button type="button" class="btn btn-primary btn-block h-45 btn-edit" name="btn-edit" id="btn-edit" value="<?=md5($rot->refno)?>"
                                data-refno="<?=$rot->refno?>" 
                                data-transdate="<?=$rot->created_at?>" 
                                data-amount="<?=$rot->amount?>" 
                                data-currency="<?=$rot->currency?>" 
                                data-description="<?=htmlspecialchars($rot->description)?>" 
                                data-transtype="<?=$heading?>"
                                >
                                EDIT<i class="fas fa-edit ml-2"></i>
                              </button>
                            <?php } ?>
                          </td>
                        </tr>
                        <?php $j++; }?>

                        
                      </tbody>
                      </table>
                    </div>

                  </div>

                  <div class="row">
                    <div class="col-6 col-md-6 w-100 pt-4 pr-3">
                      <ul class="pagination justify-content-start margin-auto pr-3 pl-3 btn-group">
                        <li class="page-item">
                          <button class="page-link bg-danger" type="button" id="removeTransaction" title="Delete">DELETE <i class="fas fa-trash ml-2"></i> </button>
                        </li>
                      </ul>
                    </div>
            
                    <!-- <div class="col-6 col-md-6 text-right w-100 pt-4 pr-3">
                      <ul class="pagination justify-content-end margin-auto pl-3 pr-3 btn-group">
                        <li class="page-item <?=(($pg > 1)?'':'d-none')?>">
                          <a class="page-link" href="./mgt-transactions?pg=<?=($pg-2)?>&pdate=<?=(isset($_REQUEST['pdate'])?$_REQUEST['pdate']:'')?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                        </li>
                        <li class="page-item">
                          <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                        </li>
                        <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                          <a class="page-link" href="./mgt-transactions?pg=<?=$pg?>&pdate=<?=(isset($_REQUEST['pdate'])?$_REQUEST['pdate']:'')?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
                        </li>
                      </ul>
                    </div> -->
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </section>


      <div class="modal fade" id="modal-edit" data-backdrop="static" data-keyboard="true" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
              <div class="modal-header">
                <h4 class="modal-title">EDIT TRANSACTION</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true"><i class="fas fa-times"></i></span>
                </button>
              </div>

              <div class="modal-body">

                <div class="row">
                  <div class="col-md-12">
                    <form method="post" name="formedit" id="formedit">
                      <div class="row">

                        <div class="col-md-12 col-12 form-group">
                          <label class="text-uppercase font-weight-bold mb-2 text-dark">TRANSACTION TYPE</label>
                          <input type="text" name="transtype" id="transtype" class="form-control" placeholder="Type" required readonly="readonly">
                        </div>

                        <div class="col-md-6 col-6 form-group">
                          <label class="text-uppercase font-weight-bold mb-2 text-dark">REF. NO.</label>
                          <input type="text" name="refid" id="refid" class="form-control" placeholder="Ref. No." required>
                        </div>

                        <div class="col-md-6 col-6 form-group">
                          <label class="text-uppercase font-weight-bold mb-2 text-dark">AMOUNT</label>
                          <input type="number" name="amt" id="amt" class="form-control" placeholder="0.00" required>
                        </div>

                        <div class="col-md-6 col-6 form-group text-dark">
                          <label class="text-uppercase font-weight-bold mb-2 text-dark">CURRENCY </label>
                          <select class="custom-select select2bs4 w-100" id="currency" name="currency" required>
                            <option value="" selected="selected">Select</option>
                            <?php 
                            $sqr=$cons->query("SELECT * FROM currencies ORDER BY id ASC");
                            while($ror=$sqr->fetch_object()){
                              ?>
                              <option value="<?=$ror->id?>">
                                <?=upper($ror->currency_symbol.' ('.$ror->currency_code.')')?>
                              </option>
                              <?php 
                            }
                            ?>
                          </select>
                        </div>

                        <div class="col-md-6 col-6 form-group text-dark">
                          <label class="text-uppercase font-weight-bold mb-2">TRANS. DATE</label>
                          <div class="input-group">
                            <input type="text" name="trans_date" id="trans_date" class="form-control" placeholder="DD/MM/YYYY" required="required" readonly="readonly">
                            <span class="input-group-append">
                              <button type="button" id="btn-trans_date" class="input-group-text">
                                <i class="fas fa-calendar-check"></i>
                              </button>
                            </span>
                          </div>
                        </div>

                        <div class="col-md-12 form-group text-dark">
                          <label class="text-uppercase font-weight-bold mb-2">DESCRIPTION</label>
                          <textarea rows="4" name="descr" id="descr" class="form-control" placeholder="Description of transaction here..."></textarea>
                        </div>

                        <div class="col-md-12 mt-3 text-right">
                          <input type="hidden" name="trans_edit" id="trans_edit" value="">
                          <button type="submit" id="btnUpdateTrans" name="btnUpdateTrans" class="btn btn-primary btn-block h-54 text-uppercase">
                            SUBMIT <i class="fas fa-edit ml-3"></i>
                          </button>
                        </div>
                      </div>  
                    </form>
                  </div>
                </div>

              </div>
          </div>
        </div>
      </div>



      <script type="text/javascript">
        $(document).on('click', '#tchkAll', function(){
          if(this.checked){
            $('.tchk').prop('checked', true);
          }
          else{
            $('.tchk').prop('checked', false);
          }
        });


        $(document).on('click', '.tchk', function(){
          var totbox = $('.tchk:checkbox').length;
          var totchked = $('.tchk:checkbox:checked').length;

          if(totbox === totchked){
            $('#tchkAll').prop('checked', true);
          }
          else{
            $('#tchkAll').prop('checked', false);
          }
        });

        $('.btn-edit').on('click', function(){
          $('#modal-edit #trans_edit').val($(this).val());
          $('#modal-edit #transtype').val($(this).data('transtype'));
          $('#modal-edit #refid').val($(this).data('refno'));
          $('#modal-edit #amt').val($(this).data('amount'));
          $('#modal-edit #currency').val($(this).data('currency')).change();
          $('#modal-edit #trans_date').val($(this).data('transdate'));
          $('#modal-edit #descr').val($(this).data('description'));

          $('#modal-edit').modal('toggle');
        });

        $('#modal-edit').on('hidden.modal', function() {
          $('#modal-edit #trans_edit').val('');
        });

        $(document).on('click', '#removeTransaction', function(){
          var totchked = $('.tchk:checkbox:checked').length;
          if(totchked <= 0){
            notify('info', 'NO RECORD WAS SELECTED!');
          }
          else{
            var ids='';

            $('.tchk:checkbox:checked').each(function(){
              if(ids.length === 0){
                ids = $(this).val();
              }
              else{
                ids += '~' + $(this).val();
              }
            });

            if(ids.length > 0){
              $('#transref2').val(ids);
              $('#modal-remove-transaction').modal('toggle');
            }
            else{
              notify('info', 'NO RECORD WAS SELECTED!');
            }
          }
        });
      </script>