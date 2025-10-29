<?php 
      if(isset($_POST['loanmnth']) && isset($_POST['loanyear'])){
        $mnth=clean($_POST['loanmnth']);
        $yr=clean($_POST['loanyear']);
        $lid=clean($_POST['refidx']);

        $sqe=$cons->query("SELECT *, (SELECT id FROM users WHERE userid=loans.userid) AS uid FROM loans WHERE md5(id)='$lid'");
        $roe=$sqe->fetch_object();

        if($sqe->num_rows == 0){
          $result['error']='UNABLED TO APPROVE LOAN';
          $result['success']=false;
        }
        else{
          $releaseddate=date('Y-m', strtotime('+'.$roe->term.' month', strtotime($yr.'-'.str_pad($mnth,2,'0',STR_PAD_LEFT))));
          $rmnth=explode('-', $releaseddate)[1];
          $ryr=explode('-', $releaseddate)[0];

          $mnthyr=$mnth."-".$yr;

          $date=$yr.'-'.$mnth;


          $sqk=$cons->query("UPDATE loans SET 
            start_month='$mnth', 
            start_year='$yr', 
            release_month='$rmnth', 
            release_year='$ryr', 
            month_year='$mnthyr', 
            app_status='1', 
            updated_at=NOW() 
            WHERE md5(id)='$lid'
          ");

          if($sqk){
            $sqr=$cons->query("SELECT * FROM loan_schedules WHERE md5(loan_id)='$lid' ORDER BY id ASC");

            while($ror=$sqr->fetch_object()){
              $newmnth=explode('-', $date)[1];
              $newyear=explode('-', $date)[0];

              $sqr2=$cons->query("UPDATE loan_schedules SET 
                cmonth='$newmnth', 
                cyear='$newyear' 
                WHERE id='$ror->id'
              ");

              $date = date("Y-m", strtotime('+1 month', strtotime($date)));
            }

            ////////////////UPDATE USER BALANCE
            $sqr3=$cons->query("UPDATE users SET 
              balance=($rowu->balance + $roe->principal) 
              WHERE userid='$roe->userid'
            ");

            $trx = 'LOAN/'.$roe->uid.date('dHis-my');
            ///////////////////SENDER
            $sqa=$cons->query("INSERT INTO transactions SET 
              refno='$trx',
              userid='$roe->userid',
              current_balance=(SELECT balance FROM users WHERE userid='$roe->uid'),
              operation_type='1',
              currency=(SELECT id FROM currencies WHERE currency_code='$currency_code' LIMIT 1),
              charges='0.00',
              amount='$roe->principal',
              new_balance=($rowu->balance + $roe->principal),
              description='The Sum of ".number_format($roe->principal,2)." ".$currency_code." was credited into your Account | Ref. No.: ".$trx." | Charges: 0.00 ".$currency_code."',
              receiver_userid='$roe->userid',
              transaction_type='11', 
              status='1', 
              created_at=NOW()
            ");

            /////USER LOG
            userLogs($rowu->userid, $descr='APPROVED CLIENT LOAN', $geoplugin, $browser, $cons);

            $_SESSION['alert']='<div class="alert alert-success text-lg"><button type="button" class="close" data-dismiss="alert"><i class="fa fa-check-circle"></i></button>Loan has been Approved! <i class="ion ion-ios-information-outline ml-1 mb-1"></i></div>';
            $res['status']='success';
            $res['message']=upper('Loan has been Approved!');

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./new-loan";</script>');
            exit();
          }
          else{
            $_SESSION['alert']='<div class="alert alert-danger text-lg"><button type="button" class="close" data-dismiss="alert"><i class="fa fa-times"></i></button>Unable to Approved Loan! <i class="ion ion-ios-information-outline ml-1 mb-1"></i></div>';
            $res['status']='error';
            $res['message']=upper('Unable to Approved Loan!');

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./new-loan";</script>');
            exit();
          }
        }
      }


      if(isset($_POST['ref2'])){
        $lid=clean($_POST['ref2']);

        $sqe=$cons->query("SELECT *, (SELECT id FROM users WHERE userid=loans.userid) AS uid FROM loans WHERE md5(id)='$lid'");
        $roe=$sqe->fetch_object();

        if($sqe->num_rows == 0){
          $_SESSION['alert']='<div class="alert alert-danger text-lg"><button type="button" class="close" data-dismiss="alert"><i class="fa fa-times"></i></button>Unable to Reject Loan! <i class="ion ion-ios-information-outline ml-1 mb-1"></i></div>';
          $res['status']='error';
          $res['message']=upper('Unable to Reject Loan!');

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./new-loan";</script>');
          exit();
        }
        else{
          $sqk=$cons->query("UPDATE loans SET 
            app_status='2', 
            updated_at=NOW() 
            WHERE md5(id)='$lid'
          ");

          if($sqk){
            $sqr=$cons->query("SELECT * FROM loan_schedules WHERE md5(loan_id)='$lid' ORDER BY id ASC");

            while($ror=$sqr->fetch_object()){
              $sqr2=$cons->query("UPDATE loan_schedules SET 
                status='1' 
                WHERE md5(loan_id)='$lid'
              ");
            }

            $trx = 'LOAN/'.$roe->uid.date('dHis-my');
            ///////////////////SENDER
            $sqa=$cons->query("INSERT INTO transactions SET 
              refno='$trx', 
              userid='$roe->userid', 
              current_balance=(SELECT balance FROM users WHERE userid='$roe->uid'), 
              operation_type='3', 
              currency=(SELECT id FROM currencies WHERE currency_code='$currency_code' LIMIT 1), 
              charges='0.00', 
              amount='$roe->principal', 
              new_balance=(SELECT balance FROM users WHERE userid='$roe->uid'), 
              description='The Sum of ".number_format($roe->principal,2)." ".$currency_code." Loan was rejected | Ref. No.: ".$trx." | Charges: 0.00 ".$currency_code."', 
              receiver_userid='$roe->userid', 
              transaction_type='11', 
              status='1', 
              created_at=NOW()
            ");

            /////USER LOG
            userLogs($rowu->userid, $descr='CLIENT LOAN REJECT', $geoplugin, $browser, $cons);

            $_SESSION['alert']='<div class="alert alert-success text-lg"><button type="button" class="close" data-dismiss="alert"><i class="fa fa-check-circle"></i></button>Loan has been Reject! <i class="ion ion-ios-information-outline ml-1 mb-1"></i></div>';
            $res['status']='success';
            $res['message']=upper('Loan has been Reject!');

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./new-loan";</script>');
            exit();
          }
          else{
            $_SESSION['alert']='<div class="alert alert-danger text-lg"><button type="button" class="close" data-dismiss="alert"><i class="fa fa-times"></i></button>Unable to Reject Loan! <i class="ion ion-ios-information-outline ml-1 mb-1"></i></div>';
            $res['status']='error';
            $res['message']=upper('Unable to Reject Loan!');

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./new-loan";</script>');
            exit();
          }
        }
      }




      if(isset($_SESSION['msg'])){
        echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
        unset($_SESSION['msg']); 
      }

      if(isset($_SESSION['alert'])){
        echo $_SESSION['alert']; 
        unset($_SESSION['alert']);
      }

      ?>

        <div class="content-header">
          <div class="container-fluid">
            <div class="row mb-2">
              <div class="col-sm-6">
                <h3 class="m-0 text-shadow">Pending Loan</h3>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item"><a href="./">Home</a></li>
                  <li class="breadcrumb-item active">Pending Loan</li>
                </ol>
              </div>
            </div>
          </div>
        </div>

        <!-- Main content -->
        <section class="content">
          <div class="container-fluid">
                <div class="row mt-4">
                  <div class="col-12">
                    <div class="card">
                      <div class="card-body">
                        <?php 
                          $sqm2=$cons->query("SELECT * FROM loans WHERE status='0' AND app_status='0' ORDER BY id ASC");
                          ?>

                          <div class="mt-5">
                            <div class="table-responsive overflow-auto pl-md-4 pr-md-4" style="max-height: 400px;">
                              <table class="table table-sm table-striped table-bordered w-100">
                                <thead>
                                  <tr>
                                    <th>S/N</th>
                                    <th>CLIENT</th>
                                    <th>DATE/TIME</th>
                                    <th nowrap="nowrap">LOAN ID</th>
                                    <th class="text-right">PRINCIPAL</th>
                                    <th class="text-right">INTEREST</th>
                                    <th class="text-right">PAYABLE</th>
                                    <th class="text-right">REPAYMENT</th>
                                    <th class="text-right" nowrap="nowrap">TERM</th>
                                    <th>ACTION</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php 
                                  $sn=1;
                                  while($row=$sqm2->fetch_object()){
                                  ?>
                                  <tr>
                                    <td><?=$sn?></td>
                                    <td class="text-left">
                                      <?=$row->fullname?><br>
                                      A/C No.: <?=$row->userid?>
                                    </td>
                                    <td>
                                      <?=date('d/m/Y', strtotime($row->created_at))?><br>
                                      <?=date('h:i:s', strtotime($row->created_at))?>
                                    </td>
                                    <td class="text-right"><?=$row->id?></td>
                                    <td class="text-right"><?=$currency_symbol.number_format($row->principal,2)?></td>
                                    <td class="text-right"><?=$currency_symbol.number_format($row->interest,2)?></td>
                                    <td class="text-right"><?=$currency_symbol.number_format($row->total_payable,2)?></td>
                                    <td class="text-right"><?=$currency_symbol.number_format($row->monthly_repayment,2)?></td>
                                    <td class="text-right"><?=$row->term?> (MNTH)</td>
                                    <td nowrap="nowrap">
                                      <button type="button" class="btn btn-primary btnApprove" id="btnApprove<?=md5($row->id)?>" value="<?=md5($row->id)?>" title="APPROVE">
                                        <i class="fas fa-check mr-2"></i>APPROVE
                                      </button>
                                      <button type="button" class="btn btn-danger btnReject" id="btnReject<?=md5($row->id)?>" value="<?=md5($row->id)?>" title="REJECT">
                                        <i class="fas fa-ban mr-2"></i>REJECT
                                      </button>
                                    </td>
                                  </tr>
                                  <?php 
                                    $sn++;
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



          </div>
        </section>





      <div class="modal fade" id="modal-approve" data-backdrop="static" data-keyboard="true" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post" onsubmit="javascript: document.getElementById('btnConfirm').innerHTML='PLEASE WAIT...<i class=\'fas fa-spinner fa-spin\'></i>'; document.getElementById('btnConfirm').setAttribute('disabled', true);  document.getElementById('btnCloseConfirm').setAttribute('disabled', true);">
              <div class="modal-header">
                <h4 class="modal-title">APPROVE LOAN</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body pl-md-5 pr-md-5">
                <div class="form-group text-left">
                  <label class="lead text-uppercase font-weight-normal">Deduction Startup Date</label>
                  <div class="input-group text-left justify-content-start">
                    <select name="loanmnth" id="loanmnth" class="custom-select rounded-0" required="required">
                      <option value="">Select Month</option>
                      <?php $r=1;
                        while($r < 13){
                          if($r == (int)date('m')){
                            $sel='selected';
                          }
                          else{
                            $sel='';
                          }
                          echo '<option value="'.$r.'" '.$sel.'>'.upper(date('F', mktime(0, 0, 0, $r, 10))).'</option>';
                          $r++;
                        }
                      ?>
                    </select>
                    <input type="text" name="loanyear" id="loanyear" class="form-control rounded-0 numonly-2" placeholder="YYYY" value="<?=date('Y')?>" minlength="4" maxlength="4" required="required">
                  </div>
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="refidx" id="refidx">
                <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5 h-45" name="btnConfirm" id="btnConfirm">SUBMIT</button>
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5 h-45" data-dismiss="modal" id="btnCloseConfirm">CANCEL</button>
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
    $('.numonly-2').ForceNumericOnly();

    $('.btnApprove').click(function(){
      var id=this.value;
      var htm=$('#btnApprove' + id).html();
      
      $('#refidx').val(id);
      $('#modal-approve').modal('toggle');
    });
  </script>

