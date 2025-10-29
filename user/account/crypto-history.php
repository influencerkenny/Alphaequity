<style type="text/css">
.loader { 
  border: 12px solid #f3f3f3; /* Light grey */
  border-top: 12px solid #3498db; /* Blue */
  border-radius: 50%;
  width: 70px;
  height: 70px;
  animation: spin 2s linear infinite;
}

.loader-title{
    font-size: 72px;
    font-weight: 300;
    font-family: 'times';
    letter-spacing: -10px !important;
}

.loader-title .percent{
    font-size: 36px;
}

@keyframes spin {
  0% { transform: rotate(0deg); content: "90%";}
  100% { transform: rotate(360deg); }
}

</style>


  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h4 class="m-0">Crypto History</h4>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Transactions</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

      <section class="content">
        <div class="container-fluid">

            <div class="row mb-5">
                <div class="col-md-6">
                  <div class="card">
                    <div class="card-header">
                      <h3 class="card-title font-weight-bold">Transfer History</h3>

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

                              <table id="tTable" class="table table-hover table-striped w-100">
                              <thead>
                              <tr>
                                <th width="2%">SN</th>
                                <th width="5%" nowrap="nowrap">REF. ID</th>
                                <th class="text-left" nowrap="nowrap">WALLET ADDRESS</th>
                                <th class="text-left" nowrap="nowrap">AMOUNT (<?=upper($rowu->currencycode)?>)</th>
                                <th class="text-left" nowrap="nowrap">CRYPTO TYPE</th>
                                <th class="text-left" nowrap="nowrap">CONV. AMOUNT</th>
                                <th class="text-left" nowrap="nowrap">DATE/TIME</th>
                                <th nowrap="nowrap" width="5%">STATUS</th>
                              </tr>
                              </thead>
                              <tbody>
                                <?php 
                                $j=($offset+1);
                                $sqln=$cons->query("SELECT * FROM crypto_withdrawals WHERE userid='$rowu->userid' AND status!='10' ORDER BY id DESC");
                                $totrec=$sqln->num_rows;


                                $sqlt=$cons->query("SELECT crypto_withdrawals.*, (SELECT crypto_name FROM crypto_currency WHERE id=crypto_withdrawals.withdraw_method LIMIT 1) AS crypto_name, (SELECT short_code FROM crypto_currency WHERE id=crypto_withdrawals.withdraw_method LIMIT 1) AS short_code FROM crypto_withdrawals WHERE userid='$rowu->userid' AND status!='10' ORDER BY id DESC LIMIT $offset, $reclimit");
                                while($rot=$sqlt->fetch_object()){
                                ?>
                                <tr class="">
                                  <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                                  <td class="justify-content-center" nowrap="nowrap"><?=$rot->refno?></td>
                                  <td class="text-left"><?=$rot->wallet_address?></td>
                                  <td class="text-right pr-3" nowrap="nowrap"><?=number_format($rot->amount,2).' '.$rowu->currencycode?></td>
                                  <td class="text-left"><?=upper($rot->crypto_name)?></td>
                                  <td class="text-right pr-3" nowrap="nowrap"><?=$rot->crypto_amount.' '.upper($rot->short_code)?></td>
                                  <td class="text-left" nowrap=""><?=date('jS M, Y H:i:s', strtotime($rot->created_at))?></td>
                                  <td class="text-left" nowrap="nowrap">
                                    <?=depositStatus($rot->status)?>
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
                            <a class="page-link" href="./crypto-history?pg=<?=($pg-2)?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                          </li>
                          <li class="page-item">
                            <a class="page-link bg-info" href="#" title="Page Number"> <?=($pg)?> </a>
                          </li>
                          <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                            <a class="page-link" href="./crypto-history?pg=<?=$pg?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
                          </li>
                        </ul>
                      </div>

                    </div>
                  </div>
                </div>


                <div class="col-md-6">

                  <div class="card">
                    <div class="card-header">
                      <h3 class="card-title font-weight-bold">Deposit Transactions</h3>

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

                              <table id="tabTable" class="table table-hover table-striped w-100">
                              <thead>
                              <tr>
                                <th width="2%">SN</th>
                                <th width="5%" nowrap="nowrap">REF. ID</th>
                                <th class="text-left" nowrap="nowrap">WALLET ADDRESS</th>
                                <th class="text-left" nowrap="nowrap">AMOUNT (<?=upper($rowu->currencycode)?>)</th>
                                <th class="text-left" nowrap="nowrap">CRYPTO TYPE</th>
                                <th class="text-left" nowrap="nowrap">CONV. AMOUNT</th>
                                <th class="text-left" nowrap="nowrap">DATE/TIME</th>
                                <th nowrap="nowrap">STATUS</th>
                              </tr>
                              </thead>
                              <tbody>
                                <?php 
                                $j=($offsetr+1);
                                $sqln=$cons->query("SELECT * FROM crypto_deposits WHERE userid='$rowu->userid' ORDER BY id DESC");
                                $totrecr=$sqln->num_rows;


                                $sqlt=$cons->query("SELECT crypto_deposits.*, (SELECT crypto_name FROM crypto_currency WHERE id=crypto_deposits.crypto_id LIMIT 1) AS crypto_name, (SELECT short_code FROM crypto_currency WHERE id=crypto_deposits.crypto_id LIMIT 1) AS short_code FROM crypto_deposits WHERE userid='$rowu->userid' ORDER BY id DESC LIMIT $offsetr, $reclimit");
                                while($rot=$sqlt->fetch_object()){
                                ?>
                                <tr class="">
                                  <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                                  <td class="justify-content-center" nowrap="nowrap"><?=$rot->refno?></td>
                                  <td class="text-left"><?=$rot->wallet_address?></td>
                                  <td class="text-right pr-3" nowrap="nowrap"><?=number_format($rot->amount,2).' '.$rowu->currencycode?></td>
                                  <td class="text-left"><?=upper($rot->crypto_name)?></td>
                                  <td class="text-right pr-3" nowrap="nowrap"><?=$rot->crypto_amount.' '.upper($rot->short_code)?></td>
                                  <td class="text-left" nowrap=""><?=date('jS M, Y H:i:s', strtotime($rot->created_at))?></td>
                                  <td class="text-left" nowrap="nowrap">
                                    <?=depositStatus($rot->crypto_status)?>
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
                          <li class="page-item <?=(($pgr > 1)?'':'d-none')?>">
                            <a class="page-link" href="./crypto-history?pgr=<?=($pgr-2)?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                          </li>
                          <li class="page-item">
                            <a class="page-link bg-info" href="#" title="Page Number"> <?=($pgr)?> </a>
                          </li>
                          <li class="page-item <?=((($totrecr - ($offsetr + $reclimit)) > 0)?'':'d-none')?>">
                            <a class="page-link" href="./crypto-history?pgr=<?=$pgr?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
                          </li>
                        </ul>
                      </div>

                    </div>
                  </div>
                </div>
            </div>

        </div>
      </section>


<script>



</script>
