      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3 class="m-0">Account History</h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Account History</li>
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
                        <button type="button" class="btn btn-default rounded-0" onclick="javascript: document.getElementById('refresh-tab').classList.add('fa-spin'); window.location.href='./transaction-logs';">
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
                  <div class="d-md-flex">
                    <div class="p-1 flex-fill" style="overflow: hidden">
                      <div style="height: 425px; overflow: auto;">
                        <div class="card-body">

                          <table id="tabxTable" class="table table-sm table-hover table-striped">
                          <thead>
                          <tr>
                            <th width="2%">SN</th>
                            <th class="text-left" width="10%">TRX NO.</th>
                            <th class="text-left" width="15%">AMOUNT</th>
                            <th class="text-left" width="5%">TYPE</th>
                            <th class="text-left">DESCRIPTION</th>
                          </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $j=($offset+1); $profits=0; $credit=0; $debit=0;


                            ////////////////////CREDITS
                            $sqlr=$cons->query("SELECT SUM(charges) AS charge, SUM(amount) AS credit 
                              FROM transactions 
                              WHERE (userid='$rowu->userid' AND operation_type='1') 
                              ORDER BY id DESC");
                            $cre=$sqlr->fetch_object();

                            ////////////////////DEBITS
                            $sqlr2=$cons->query("SELECT SUM(charges) AS charge, SUM(amount) AS debit 
                              FROM transactions 
                              WHERE (userid='$rowu->userid' AND operation_type='2') 
                              ORDER BY id DESC");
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
                                  WHERE (DATE(created_at) >= '$pdate[0]' AND DATE(created_at) <= '$pdate[1]') 
                                  AND userid='$rowu->userid' 
                                  ORDER BY id DESC LIMIT $offset, $reclimit
                                ");

                                $sqln=$cons->query("SELECT * FROM transactions WHERE (DATE(created_at) >= '$pdate[0]' AND DATE(created_at) <= '$pdate[1]') AND userid='$rowu->userid' ORDER BY id DESC");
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
                                  FROM transactions WHERE userid='$rowu->userid' 
                                  ORDER BY id DESC LIMIT $offset, $reclimit
                                ");


                                $sqln=$cons->query("SELECT * FROM transactions WHERE userid='$rowu->userid' ORDER BY id DESC");
                              }
                              $totrec=$sqln->num_rows;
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
                                FROM transactions WHERE userid='$rowu->userid' 
                                ORDER BY id DESC LIMIT $offset, $reclimit
                              ");


                              $sqln=$cons->query("SELECT * FROM transactions WHERE userid=transactions.userid ORDER BY id DESC");
                              $totrec=$sqln->num_rows;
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
                              elseif((int)$rot->transaction_type == 9 && (int)$rot->operation_type == 1){////////SENTS/MOBILE MONEY
                                $color="text-success";
                                $sign='+';
                                $icon='bg-success';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Money Exchange Credit';
                                $heading='MONEY EXCHANGE';
                              }
                              elseif((int)$rot->transaction_type == 9 && (int)$rot->operation_type == 2){////////SENTS/REQUEST
                                $color="text-danger";
                                $sign='-';
                                $icon='bg-danger';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Money Exchange Debit';
                                $heading='MONEY EXCHANGE';
                              }
                              elseif((int)$rot->transaction_type == 9 && (int)$rot->operation_type == 3){////////SENTS/REQUEST
                                $color="text-danger";
                                $sign='';
                                $icon='bg-danger';
                                $sta='<span class="ion ion-arrow-graph-up-right text-lg"></span>';
                                $title='Money Exchange Declined';
                                $heading='MONEY EXCHANGE';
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
                              <td class="text-left" width="1%" nowrap="nowrap">
                                <?=$log?>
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
                            </tr>
                            <?php $j++; }?>

                            
                          </tbody>
                          </table>
                        </div>

                      </div>
                    </div>
                  </div>


                  <div class="col-12 col-md-12 w-100 pt-4 pr-3">
                    <!-- <div class="col-12 col-md-12 w-100 pt-3 pb-3 mb-3 border-top border-bottom bg-light">
                      <div class="row text-center font-weight-bold">
                        <div class="col-12 col-md-4">
                          CREDITS: <?=$currency_symbol.number_format($credit,2)?>
                        </div>
                        <div class="col-12 col-md-4">
                          CHARGES: <?=$currency_symbol.number_format($profits,2)?>
                        </div>
                        <div class="col-12 col-md-4">
                          DEBITS: <?=$currency_symbol.number_format($debit,2)?>
                        </div>
                      </div>
                    </div> -->

                    <ul class="pagination justify-content-end margin-auto pl-3 pr-3 btn-group">
                      <li class="page-item <?=(($pg > 1)?'':'d-none')?>">
                        <a class="page-link" href="./transaction-logs?pg=<?=($pg-2)?>&pdate=<?=(isset($_REQUEST['pdate'])?$_REQUEST['pdate']:'')?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./transaction-logs?pg=<?=$pg?>&pdate=<?=(isset($_REQUEST['pdate'])?$_REQUEST['pdate']:'')?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
                      </li>
                    </ul>
                  </div>


                  <!-- <div class="col-12 col-md-12 w-100 pr-3 pl-4 pt-3 border-top border-bottom">
                    <div class="row text-md-center font-weight-bold text-lg">
                      <div class="col-md-4 col-12 form-group">
                        CHARGES<br><?=$currency_symbol.number_format(($cre->charge + $deb->charge),2)?>
                      </div>

                      <div class="col-md-4 col-12 form-group">
                        CREDITS<br><?=$currency_symbol.number_format($cre->credit,2)?>
                      </div>

                      <div class="col-md-4 col-12 form-group">
                        DEBITS<br><?=$currency_symbol.number_format($deb->debit,2)?>
                      </div>
                    </div>
                  </div> -->
          
                </div>
              </div>
            </div>
          </div>

        </div>
      </section>




