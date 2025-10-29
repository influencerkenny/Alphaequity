<?php 
  $sqlr=$cons->query("SELECT SUM(principal) AS principalx, SUM(total_payable) AS payable, SUM(monthly_repayment) AS repayment FROM loans WHERE status='0' AND app_status='1'");
  $ror=$sqlr->fetch_object();
  if($sqlr->num_rows == 0){
    ?>
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h3 class="m-0 text-shadow">Loan Overview</h3>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active">Loan Overview</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row mb-5 mt-5">
          <div class="col-12">
            <div class="alert alert-info text-center">
              <span class="fas fa-info-circle fa-4x"></span>
              <div class="mt-3 lead">
                YOU DO NOT HAVE ACTIVE LOAN!
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <?php 
  }
  else{ 

    if(isset($_POST['loanid'])){
      $lid=clean($_POST['loanid']);
      $squu=$cons->query("UPDATE loan_schedules SET status='1' WHERE md5(loan_id)='$lid' AND status='0'");
      $squv=$cons->query("UPDATE loans SET status='1', total_paid=total_payable WHERE md5(id)='$lid'");
      if($squv){
        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fas fa-times"></i></button>
                              <i class="fas fa-check-circle mr-3 mb-1"></i> LOAN HAS BEEN LIQUIDATED!
                           </div>';
        $res['status']='success';
        $res['message']='LOAN HAS BEEN LIQUIDATED!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./view-loan";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-info">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> UNABLE TO lIQUIDATE LOAN!
                           </div>';
        $res['status']='error';
        $res['message']='UNABLE TO lIQUIDATE LOAN!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./view-loan";</script>');
      }
    }


    if(isset($_SESSION['msg'])){
      echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
      unset($_SESSION['msg']); 
    }
    ?>
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h3 class="m-0 text-shadow">Loan Overview</h3>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active">Loan Overview</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
          <div class="row">
            <div class="col-lg-4 col-12 mb-5">
              <div class="small-box bg-card-2 p-4">
                <div class="inner">
                  <div class="row">
                    <div class="col-12">

                      <div class="row">
                        <div class="col-12">
                          <div class="w-100 d-block text-white">
                            <span class="d-block" style="font-size: 18px;">Amount</span>
                            <div class="lead" style="letter-spacing: -1.5px; font-family: sans-serif; font-size: 24px;">
                              <span><?=$currency_code?> <?=number_format(round(((float)$ror->principalx * (float)$rate),2),2)?></span>
                            </div>
                          </div>
                        </div>
                      </div>

                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-12 mb-5">
              <div class="small-box bg-card-2 p-4">
                <div class="inner">
                  <div class="row">
                    <div class="col-12">
                      <div class="row">
                        <div class="col-12">
                          <div class="d-block text-white">
                            <span class="d-block" style="font-size: 18px;">Payable Amount</span>
                            <div class="lead" style="letter-spacing: -1.5px; font-family: sans-serif; font-size: 24px;">
                              <span><?=$currency_code?> <?=number_format(round(((float)$ror->payable * (float)$rate),2),2)?></span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>



            <div class="col-lg-4 col-12">
              <div class="small-box bg-card-1 p-4 text-white">
                <div class="inner">
                  <div class="row">
                    <div class="col-12">
                      <span class="d-block" style="font-size: 16px;">Monthly Repayment</span>
                      <div class="lead" style="letter-spacing: -1.5px; font-family: sans-serif; font-size: 24px;">
                        <span><?=$currency_code?> <?=number_format(round(((float)$ror->repayment * (float)$rate),2),2)?></span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>


          <div class="row mt-1">
            <div class="col-12">
              <div class="card">
                <div class="card-body">

                  <?php 
                    ?>

                    <div class="mt-1">
                      <div class="table-responsive overflow-auto pl-md-4 pr-md-4" style="max-height: 400px;">
                        <table class="table table-sm table-striped table-bordered w-100 tabTable2">
                          <thead>
                                <tr>
                                  <th>S/N</th>
                                  <th>CLIENT</th>
                                  <th>DATE/TIME</th>
                                  <th>LOAN ID</th>
                                  <th class="text-right">PRINCIPAL</th>
                                  <th class="text-right">INTEREST</th>
                                  <th class="text-right">PAYABLE</th>
                                  <th class="text-right">REPAYMENT</th>
                                  <th class="text-right">TERM (MONTHS)</th>
                                  <th>STATUS</th>
                                </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $sn=1;

                            $sql2=$cons->query("SELECT * FROM loans ORDER BY id ASC");
                            $sn=1;
                            while($row=$sql2->fetch_object()){
                              if((int)$row->status == 0 && (int)$row->app_status == 0){
                                $sta='PENDING';
                              }
                              elseif((int)$row->status == 0 && (int)$row->app_status == 1){
                                $sta='RUNNING';
                              }
                              elseif((int)$row->status == 1 && (int)$row->app_status == 1){
                                $sta='COMPLETED';
                              }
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
                                <td class="text-right"><?=$row->term?></td>
                                <td><?=$sta?></td>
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

    <div class="modal fade" id="modal-confirm-liguidation" data-backdrop="static" data-keyboard="true" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
              <h6 class="modal-title">CONFIRM</h6>
              <button type="button" class="close btnCloseModal" id="btnCloseModal2" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="pl-4 pr-4">
                <div class="row">
                  <div class="col-12">
                    <div class="alert alert-danger text-center">
                      <i class="fas fa-eraser fa-4x"></i>
                      <div class="mt-3 text-lg">
                        ARE YOU SURE YOU WANT TO LIQUIDATE LOAN?
                      </div>
                    </div>
                  </div>
                </div>

              </div>
            </div>
            <div class="modal-footer justify-content-center">
              <form method="post" onsubmit="javascript: document.getElementById('loadingx').classList.remove('fa-eraser'); document.getElementById('loadingx').classList.add('fa-spinner'); document.getElementById('loadingx').classList.remove('fa-spin'); document.getElementById('btnLiquidateLoan').setAttribute('disabled', true); document.getElementById('btnCloseModal').setAttribute('disabled', true); document.getElementById('btnCloseModal2').setAttribute('disabled', true);">
                <input type="hidden" name="loanid" id="loanid" value="">
                <button type="submit" class="btn btn-danger btn-lg rounded-0 pl-5 pr-5" name="btnLiquidateLoan" id="btnLiquidateLoan">YES, SUBMIT<i class="fas fa-eraser ml-2" id="loadingx"></i></button>
              </form>
              <button type="button" class="btn btn-default btn-lg rounded-0 pl-5 pr-5 btnCloseModal" data-dismiss="modal" id="btnCloseModal">CLOSE</button>
            </div>
        </div>
      </div>
    </div>

    <?php 
  }
  ?>

  <script type="text/javascript">

    $('#btnConfirmLiquidate').click(function(){
      var id=this.value;
      $('#loanid').val(id);

      $('#modal-confirm-liguidation').modal('toggle');
    });

    $('#btnCloseModal').click(function(){
      $('#loanid').val('');
    });


  </script>

