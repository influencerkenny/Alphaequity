<?php 
include_once('process-crypto.php');

?>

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
          <h4 class="m-0">Transfer to Wallet</h4>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Transfer</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">

        <div class="row mb-5">
            <div class="col-md-12">
                <div class="card component-card">
                    <div class="card-body">
                        <div class="user-profile">
                            <div class="row">
                                <div class="col-md-6 offset-md-3">
                                    <?php 
                                    if(isset($_SESSION['alert']) && (int)$_SESSION['alert']==1){
                                        toast_alert("success", "Your Deposit is been Process", "Thanks!");
                                        unset($_SESSION['alert']); 
                                    }
                                    elseif(isset($_GET['success']) && isset($_SESSION["msg"])){
                                        echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
                                        unset($_SESSION['msg']); 
                                    }

                                    /*if(isset($_SESSION['alert']) && (int)$_SESSION['alert'] == 2 || isset($_POST['ref_id'])){

                                    }
                                    else*/
                                    if(isset($_GET['alert']) && (int)$_GET['alert'] == 2 || isset($_POST['ref_id'])){
                                        $rid=(isset($_GET['ref_id'])?clean($_GET['ref_id']):clean($_POST['ref_id']));

                                        $sqe=$cons->query("SELECT crypto_withdrawals.*, (SELECT crypto_name FROM crypto_currency WHERE id=crypto_withdrawals.withdraw_method LIMIT 1) AS crypto_name, (SELECT short_code FROM crypto_currency WHERE id=crypto_withdrawals.withdraw_method LIMIT 1) AS short_code FROM crypto_withdrawals WHERE MD5(id)='$rid'");
                                        $roe=$sqe->fetch_object();

                                        if($sqe->num_rows == 0){
                                            ?>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div  class="alert custom-alert-1 mb-4 bg-danger border-danger" role="alert">

                                                        <div class="media">
                                                            <div class="alert-icon mr-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-alert-circle"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12" y2="16"></line></svg>
                                                            </div>
                                                            <div class="media-body">
                                                                <div class="d-flex flex-row align-items-center">
                                                                    <div class="alert-text">
                                                                        <strong class="text-uppercase">Warning! </strong><span class="d-block"> Account does NOT exists!
                                                                    </div>
                                                                    <div class="alert-btn ml-2 ml-md-4">
                                                                        <a class="btn btn-default btn-dismiss text-dark" href="mailto:<?=$contact_email?>">Contact Us</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                        else{
                                            if((int)$rowu->crypto_transfer === 1){
                                                ?>
                                                <form method="POST" id="form-edit-withdraw" name="form-edit-withdraw" enctype="multipart/form-data" onsubmit="javascript: document.getElementById('btnWithdrawal').innerHTML='Processing...<i class=\'fas fa-spinner fa-spin\'></i>'; document.getElementById('btnWithdrawal').setAttribute('disabled', true);">

                                                    <div class="row mt-4">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label for="" class="lead font-weight-normal">Wallet Type</label>
                                                                <div class="input-group">
                                                                   <select name="crypto_name" id="crypto_name" class="form-control custom-select" readonly>
                                                                    <option value="<?=$roe->withdraw_method?>" selected><?=$roe->crypto_name?></option>
                                                                   </select>

                                                                   <input type="hidden" name="cprice" id="cprice" value="<?=$roe->crypto_price?>" readonly>

                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label for="" class="lead font-weight-normal">Enter Wallet Address</label>
                                                                <input type="text" class="form-control" name="wallet_address" id="wallet_address" placeholder="Wallet Address" value="<?=$roe->wallet_address?>"
                                                                       aria-label="notification" aria-describedby="basic-addon1" required readonly="readonly">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label for="" class="lead font-weight-normal">Amount (USD)</label>
                                                                <div class="input-group ">
                                                                    <div class="input-group-prepend">
                                                                        <span class="input-group-text" id="basic-addon1">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                                    height="24" viewBox="0 0 24 24" fill="none"
                                                                                    stroke="currentColor" stroke-width="2"
                                                                                    stroke-linecap="round" stroke-linejoin="round"
                                                                                    class="feather feather">
                                                                                    <line x1="12" y1="1" x2="12" y2="23"></line>
                                                                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                                                            </svg>
                                                                        </span>
                                                                    </div>

                                                                    <input type="number" class="form-control numonly" name="amount" id="amount" placeholder="Amount" value="<?=$roe->amount?>"
                                                                           aria-label="notification" aria-describedby="basic-addon1" min="1" readonly>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label for="" class="lead font-weight-normal">Conversion Amount <span id="lblamt"></span></label>
                                                                <div class="input-group ">
                                                                    <div class="input-group-prepend">
                                                                        <span class="input-group-text" id="basic-addon2">
                                                                             <?=$roe->short_code?>
                                                                        </span>
                                                                    </div>

                                                                    <input type="number" class="form-control" name="camount" id="camount" placeholder="0.00000000" value="<?=$roe->crypto_amount?>"
                                                                           aria-label="notification" aria-describedby="basic-addon2" min="1" readonly="readonly">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-12">
                                                          <div class="form-group">
                                                            <label class="lead font-weight-normal w-100">Narration <span class="text-muted font-weight-normal">(Optional)</span></label>
                                                            <textarea name="descr" id="descr" class="form-control rounded-0" placeholder="Type your description here..." readonly="readonly"><?=$roe->description?></textarea>
                                                          </div>
                                                      </div>
                                                  </div>

                                                    <div class="row mt-4">
                                                        <div class="col-md-12 text-center">
                                                            <input type="hidden" name="cryptowithdrawal2" id="cryptowithdrawal2" value="1">
                                                            
                                                            <button type="button" class="btn btn-primary mb-2 mr-2" name="withdrawal2" id="btnWithdrawal2" >
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-log-out mr-2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                                                                 Transfer
                                                             </button>
                                                        </div>
                                                    </div>
                                                </form>
                                                <?php 

                                            }else{
                                                ?>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div  class="alert custom-alert-1 mb-4 bg-danger border-danger" role="alert">

                                                            <div class="media">
                                                                <div class="alert-icon mr-2">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-alert-circle"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12" y2="16"></line></svg>
                                                                </div>
                                                                <div class="media-body">
                                                                    <div class="">
                                                                        <div class="alert-text">
                                                                            <strong class="text-uppercase">Warning! </strong><span class="d-block"> Account on <span class="text-uppercase "><b>hold</b></span> contact support at: <?=$contact_email?>.</span>
                                                                        </div>
                                                                        <!-- <div class="alert-btn ml-2 ml-md-4">
                                                                            <a class="btn btn-default btn-dismiss text-dark" href="mailto:<?=$contact_email?>">Contact Us</a>
                                                                        </div> -->
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                        }
                                    }
                                    else{
                                        if((int)$rowu->crypto_transfer === 1){
                                            ?>
                                            <form method="POST" id="form-withdraw" name="form-withdraw" enctype="multipart/form-data" onsubmit="javascript: document.getElementById('btnWithdrawal').innerHTML='Processing...<i class=\'fas fa-spinner fa-spin\'></i>'; document.getElementById('btnWithdrawal').setAttribute('disabled', true);">

                                                <div class="row mt-4">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="" class="lead font-weight-normal">Wallet Type</label>
                                                            <div class="input-group">
                                                               <select name="crypto_name" id="crypto_name" class="form-control custom-select" onchange="crypto_type(this.options[this.selectedIndex].text);">
                                                                   <option value="" selected="selected">Select</option>
                                                                   <?php
                                                                    $sql = $cons->query("SELECT * FROM crypto_currency ORDER BY crypto_name");
                                                                    while($rs = $sql->fetch_object()){
                                                                        $data[] = array(
                                                                                'id'=>$rs->id,
                                                                                'wallet_address'=>$rs->wallet_address
                                                                        );
                                                                        ?>
                                                                        <option value="<?= $rs->id ?>" data-shortcode="<?= $rs->short_code ?>" data-title="<?= $rs->crypto_name ?>"><?= ucwords($rs->crypto_name).' ('.$rs->short_code.')' ?></option>
                                                                        <?php
                                                                    }
                                                                   ?>
                                                               </select>

                                                               <input type="hidden" name="cprice" id="cprice">


                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="" class="lead font-weight-normal">Enter Wallet Address</label>
                                                            <input type="text" class="form-control" name="wallet_address" id="wallet_address" placeholder="Wallet Address"
                                                                   aria-label="notification" aria-describedby="basic-addon1" required>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="" class="lead font-weight-normal">Amount (USD)</label>
                                                            <div class="input-group ">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text" id="basic-addon1">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                                height="24" viewBox="0 0 24 24" fill="none"
                                                                                stroke="currentColor" stroke-width="2"
                                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                                class="feather feather">
                                                                                <line x1="12" y1="1" x2="12" y2="23"></line>
                                                                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                                                        </svg>
                                                                    </span>
                                                                </div>

                                                                <input type="number" class="form-control numonly" name="amount" id="amount" placeholder="Amount"
                                                                       aria-label="notification" aria-describedby="basic-addon1" min="1">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="" class="lead font-weight-normal">Conversion Amount <span id="lblamt"></span></label>
                                                            <div class="input-group ">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text" id="basic-addon2">
                                                                        <i class="fas fa-expand"></i>
                                                                    </span>
                                                                </div>

                                                                <input type="number" class="form-control" name="camount" id="camount" placeholder="0.00000000"
                                                                       aria-label="notification" aria-describedby="basic-addon2" min="1" readonly="readonly">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-12">
                                                      <div class="form-group">
                                                        <label class="lead font-weight-normal w-100">Narration <span class="text-muted font-weight-normal">(Optional)</span></label>
                                                        <textarea name="descr" id="descr" class="form-control rounded-0" placeholder="Type your description here..."><?=(isset($_POST['descr'])?$_POST['descr']:'')?></textarea>
                                                      </div>
                                                  </div>
                                              </div>

                                                <div class="row mt-4">
                                                    <div class="col-md-12 text-center">
                                                        <input type="hidden" name="cryptowithdrawal" id="cryptowithdrawal" value="1">
                                                        
                                                        <button type="button" class="btn btn-primary mb-2 mr-2" name="withdrawal" id="btnWithdrawal" >
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-log-out mr-2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                                                             Transfer
                                                         </button>
                                                    </div>
                                                </div>
                                            </form>
                                            <?php
                                        }else{
                                            ?>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div  class="alert custom-alert-1 mb-4 bg-danger border-danger" role="alert">

                                                        <div class="media">
                                                            <div class="alert-icon mr-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-alert-circle"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12" y2="16"></line></svg>
                                                            </div>
                                                            <div class="media-body">
                                                                <div class="">
                                                                    <div class="alert-text">
                                                                        <strong class="text-uppercase">Warning! </strong><span class="d-block"> Account on <span class="text-uppercase "><b>hold</b></span> contact support at: <?=$contact_email?>.</span>
                                                                    </div>
                                                                    <!-- <div class="alert-btn ml-2 ml-md-4">
                                                                        <a class="btn btn-default btn-dismiss text-dark" href="mailto:<?=$contact_email?>">Contact Us</a>
                                                                    </div> -->
                                                                </div>
                                                            </div>
                                                        </div>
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
                    </div>
                </div>

            </div>
        </div>

        <div class="row mb-5 <?=(isset($_SESSION['alert']) && (int)$_SESSION['alert']==2?'d-none':'')?>">
            <div class="col-12">



              <div class="card <?=((int)$rowu->crypto_transfer === 0?'d-none':'')?>">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">Pending Transfer</h3>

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
                            <th nowrap="nowrap" width="5%">ACTION</th>
                          </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $j=($offset+1);
                            $sqln=$cons->query("SELECT * FROM crypto_withdrawals WHERE userid='$rowu->userid' AND status='10' ORDER BY id DESC");
                            $totrec=$sqln->num_rows;


                            $sqlt=$cons->query("SELECT crypto_withdrawals.*, (SELECT crypto_name FROM crypto_currency WHERE id=crypto_withdrawals.withdraw_method LIMIT 1) AS crypto_name, (SELECT short_code FROM crypto_currency WHERE id=crypto_withdrawals.withdraw_method LIMIT 1) AS short_code FROM crypto_withdrawals WHERE userid='$rowu->userid' AND status='10' ORDER BY id DESC LIMIT $offset, $reclimit");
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
                                <form method="post">
                                    <input type="hidden" name="ref_id" value="<?=md5($rot->id)?>">
                                    <button type="submit" class="btn btn-info btn-sm rounded-0 btnCont" title="Edit" value="<?=md5($rot->id)?>" data-value="<?=md5($rot->withdraw_code)?>">
                                      Go<i class="fa fa-arrow-right ml-2"></i>
                                    </button>
                                </form>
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
                        <a class="page-link" href="./crypto-widthrawal?pg=<?=($pg-2)?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-info" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./crypto-widthrawal?pg=<?=$pg?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
                      </li>
                    </ul>
                  </div>

                </div>
              </div>
            </div>
        </div>

    </div>
  </section>




  <div class="modal fade" id="modal-pin" data-backdrop="static" data-keyboard="true" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
      <div class="modal-content" id="form-form">
        <form method="post" id="form-pin" name="form-pin">
          <div class="modal-header">
            <h6 class="modal-title">YOUR PIN</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group text-center">
              <label class="w-75 text-left lead font-weight-light pl-1">Enter Your PIN</label>
              <div class="input-group text-center justify-content-center">
                <input type="password" name="transpin1" id="transpin1" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                <input type="password" name="transpin2" id="transpin2" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                <input type="password" name="transpin3" id="transpin3" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                <input type="password" name="transpin4" id="transpin4" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
              </div>
            </div>
          </div>
          <div class="modal-footer justify-content-center">
            <!-- <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal" id="btnCloseConfirmPIN">CANCEL</button> -->
            <button type="button" class="btn btn-info rounded-0 pl-5 pr-5" name="btnConfirmPIN" id="btnConfirmPIN">CONFIRM PIN</button>
          </div>
        </form>
      </div>

      <div class="modal-content d-none" id="progbar2">
          <div class="modal-body">
            <div class="form-group text-center">
                <div class="row mt-4">
                  <div class="col-12 text-secondary">
                    <h3 class="lead pl-1 mb-4">
                      Transfer in progress
                      <p class="text-sm mt-3 font-weight-bold">
                        Please wait while your PIN and Wallet is been validated... 
                      </p>
                    </h3>

                    <div class="text-center">
                        <div class="d-flex flex-row align-items-center justify-content-center">
                            <div class="loader-title mr-4">
                                <span id="progg2">0</span>
                                <sup class="percent">%</sup>
                            </div>
                            <div class="loader"></div> 
                        </div>
                    </div>

                    <div class="d-flex flex-row justify-content-center">
                        <div class="progress-lg border" style="width: 80% !important;">
                          <div class="progress-bar bg-info progress-bar-striped" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%; height: 3px;" id="prog2">
                          </div>
                        </div>
                    </div>

                    <div class="mt-2 text-sm text-danger">
                        <i class="fas fa-info-circle mr-1"></i>
                        <b>Warning:</b> Do not refresh !!!
                    </div>

                  </div>
                </div>
            </div>
          </div>
      </div>

    </div>
  </div>




  <div class="modal fade" id="modal-pin-2" data-backdrop="static" data-keyboard="true" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
      <div class="modal-content" id="form-form-1">
        <form method="post" id="form-pin-2" name="form-pin-2">
          <div class="modal-header">
            <h6 class="modal-title">YOUR PIN</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group text-center">
              <label class="w-75 text-left lead font-weight-light pl-1">Enter Your PIN</label>
              <div class="input-group text-center justify-content-center">
                <input type="password" name="transpin11" id="transpin11" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                <input type="password" name="transpin22" id="transpin22" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                <input type="password" name="transpin33" id="transpin33" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                <input type="password" name="transpin44" id="transpin44" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
              </div>
            </div>
          </div>
          <div class="modal-footer justify-content-center">
            <input type="hidden" name="ref_id" id="ref_id" value="<?=(isset($_POST['ref_id'])?md5($_POST['ref_id']):(isset($_GET['ref_id'])?md5($_GET['ref_id']):''))?>">
            <input type="hidden" name="p_id" id="p_id" value="<?=((isset($_POST['ref_id']) || isset($_GET['ref_id'])) && $sqe->num_rows > 0?md5($roe->withdraw_code):'')?>">
            <!-- <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal" id="btnCloseConfirmPIN2">CANCEL</button> -->
            <button type="button" class="btn btn-info rounded-0 pl-5 pr-5" name="btnConfirmPIN2" id="btnConfirmPIN2">CONFIRM PIN</button>
          </div>
        </form>
      </div>

      <div class="modal-content d-none" id="progbar2-1">
          <div class="modal-body">
            <div class="form-group text-center">
                <div class="row mt-4">
                  <div class="col-12 text-secondary">
                    <h3 class="lead pl-1 mb-3">
                      Transfer in progress
                      <p class="text-sm mt-3 font-weight-normal">
                        Please wait while your PIN and Wallet is been validated... 
                      </p>
                    </h3>

                    <div class="text-center">
                        <div class="d-flex flex-row align-items-center justify-content-center">
                            <div class="loader-title mr-4">
                                <span id="progg2-1">0</span>
                                <sup class="percent">%</sup>
                            </div>
                            <div class="loader"></div> 
                        </div>
                    </div>

                    <div class="d-flex flex-row justify-content-center">
                        <div class="progress-lg border" style="width: 80% !important;">
                          <div class="progress-bar bg-info progress-bar-striped" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%; height: 3px;" id="prog2-1">
                          </div>
                        </div>
                    </div>

                    <div class="mt-2 text-sm text-danger">
                        <i class="fas fa-info-circle mr-1"></i>
                        <b>Warning:</b> Do not refresh !!!
                    </div>

                  </div>
                </div>
            </div>
          </div>
      </div>
    </div>
  </div>



  <div class="modal fade" id="modal-otp" data-backdrop="static" data-keyboard="true" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
      <div class="modal-content" id="form-form-otp">
        <form method="post" id="form-otp" name="form-otp">
          <div class="modal-header">
            <h6 class="modal-title">WITHDRAWAL PIN</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group text-center">
              <!-- <label>Enter Withdrawal PIN</label> -->
              <label class="w-100 text-left lead font-weight-light">Enter Withdrawal PIN</label>
              <div class="input-group text-center justify-content-center">
                <input type="password" name="transpin1" id="transpin10" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                <input type="password" name="transpin2" id="transpin20" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                <input type="password" name="transpin3" id="transpin30" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                <input type="password" name="transpin4" id="transpin40" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                <input type="password" name="transpin5" id="transpin50" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                <input type="password" name="transpin6" id="transpin60" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
              </div>
            </div>
          </div>
          <div class="modal-footer justify-content-center">
            <input type="hidden" name="refid" id="refid">
            <input type="hidden" name="pid" id="pid">
            <!-- <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal" id="btnCloseConfirmOTP">CANCEL</button> -->
            <button type="button" class="btn btn-info rounded-0 pl-5 pr-5" name="btnConfirmOTP" id="btnConfirmOTP">CONFIRM PIN</button>
          </div>
        </form>
      </div>

      <div class="modal-content d-none" id="progbar2-2">
          <div class="modal-body">
            <div class="form-group text-center">
                <div class="row mt-4">
                  <div class="col-12 text-secondary">
                    <h3 class="lead pl-1 mb-3">
                      Transfer in progress
                      <p class="text-sm mt-3 font-weight-normal">
                        Please wait while your Withdrawal PIN is been validated... 
                      </p>
                    </h3>

                    <div class="text-center">
                        <div class="d-flex flex-row align-items-center justify-content-center">
                            <div class="loader-title mr-4">
                                <span id="progg2-2">47</span>
                                <sup class="percent">%</sup>
                            </div>
                            <div class="loader"></div> 
                        </div>
                    </div>

                    <div class="d-flex flex-row justify-content-center">
                        <div class="progress-lg border" style="width: 80% !important;">
                          <div class="progress-bar bg-info progress-bar-striped" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 47%; height: 3px;" id="prog2-2">
                          </div>
                        </div>
                    </div>

                    <div class="mt-2 text-sm text-danger">
                        <i class="fas fa-info-circle mr-1"></i>
                        <b>Warning:</b> Do not refresh !!!
                    </div>

                  </div>
                </div>
            </div>
          </div>
      </div>
    </div>
  </div>




<script src="../assets/js/md5.js"></script>
    <?php 
        if(isset($_GET['ref_id'])){
            ?>
            <script>
                $('#form-otp #refid').val('<?=($_GET['ref_id'])?>');
                $('#form-otp #pid').val('<?=($sqe->num_rows > 0?md5($roe->withdraw_code):'')?>');
                $('#modal-otp').modal('toggle');
            </script>
            <?php
        }
    ?>
<script>
    $('.numonly').ForceNumericOnly();
    var data = <?= @json_encode($data); ?>;


    function crypto_type(txt){
        var curr = $('select[name="crypto_name"] option:selected').data('shortcode').toUpperCase();
        var curr2 = $('select[name="crypto_name"] option:selected').data('title').toLowerCase();
        $("#lblamt").html('in ' + curr);
        $('#basic-addon2').html(curr);
        $('#camount').val('0.00000000');

        if(document.getElementById('crypto_name').value.length === 0){
            $("#wallet_address").val('');
            $("#lblamt").html('');
            $('#basic-addon2').html('<i class="fas fa-expand"></i>');
        }
        else{
            $.getJSON("https://api.coingecko.com/api/v3/coins/markets?vs_currency=usd&ids=" + curr2, function(btcJsonData) {
                var price = btcJsonData[0]['current_price'];

                $('#cprice').val(toCryptoCurrencyFormat('' + price));
            })
            .fail(function() {
                notify('error', 'Error while fetching current price!');
                $('#camount').val('0.00000000');
            });

        }
    }

    $(document).on('input', 'input#amount', function(){
        var amt = $(this).val().replace(/ /g,'').replace(/,/g,'');
        var sym = $('select[name="crypto_name"] option:selected').data('shortcode');
        var cprice = $('input[name="cprice"]').val();

        $('#camount').val(parseFloat(amt) / parseFloat(cprice));
    });



    function toCurrencyFormat(stringValue) {
        var value = parseFloat(stringValue.replace(/[^\d.]/g, '')).toFixed(2);
        return $.isNumeric(value) ? value : 0;
    }

    function toCryptoCurrencyFormat(stringValue) {
        var value = stringValue.replace(/[^\d.]/g, '');
        return $.isNumeric(value) ? value : 0;
    }


    $('#btnWithdrawal').click(function(){
        var amt=$.trim($('input[name="amount"]').val().replace(/,/g,'').replace(/ /g,''));
        var ctype=$.trim($('select[name="crypto_name"]').val());
        var waddress=$.trim($('input[name="wallet_address"]').val());

        if(isNaN(amt) || amt.length === 0 || parseFloat(amt) <= 0){
            notify('error', 'Invalid amount entered!');
            $('input[name="amount"]').focus();
            return false;
        }
        else if(ctype.length === 0){
            notify('error', 'Select Crypto Type!');
            $('select[name="crypto_name"]').focus();
            return false;
        }
        else if(waddress.length === 0){
            notify('error', 'Wallet Address is required!');
            $('input[name="wallet_address"]').focus();
            return false;
        }
        else{
            $('#modal-pin').modal('toggle');
        }
    })

    $('#btnWithdrawal2').click(function(){
        var amt=$.trim($('input[name="amount"]').val().replace(/,/g,'').replace(/ /g,''));
        var ctype=$.trim($('select[name="crypto_name"]').val());
        var waddress=$.trim($('input[name="wallet_address"]').val());

        if(isNaN(amt) || amt.length === 0 || parseFloat(amt) <= 0){
            notify('error', 'Invalid amount entered!');
            $('input[name="amount"]').focus();
            return false;
        }
        else if(ctype.length === 0){
            notify('error', 'Select Crypto Type!');
            $('select[name="crypto_name"]').focus();
            return false;
        }
        else if(waddress.length === 0){
            notify('error', 'Wallet Address is required!');
            $('input[name="wallet_address"]').focus();
            return false;
        }
        else{
            $('#modal-pin-2').modal('toggle');
        }
    })

    $('#btnConfirmPIN').click(function(){
        var htm=document.getElementById('btnConfirmPIN').innerHTML;
        var p1=$('#transpin1').val();
        var p2=$('#transpin2').val();
        var p3=$('#transpin3').val();
        var p4=$('#transpin4').val();

        var pin = p1.toString() + p2.toString() + p3.toString() + p4.toString();
        var upin = '<?=$rowu->transfer_pin?>';

        if(upin === md5(pin)){
            document.getElementById('btnConfirmPIN').innerHTML='VERIFYING...<i class=\'fas fa-spinner fa-spin\'></i>'; 
            document.getElementById('btnConfirmPIN').setAttribute('disabled', true);  
            //document.getElementById('btnCloseConfirmPIN').setAttribute('disabled', true);

            //$('#form-withdraw').submit();
            $('#form-form').addClass('d-none');
            $('#progbar2').removeClass('d-none');


              var j=0; 
              var tm=setInterval(function(){
                document.getElementById('prog2').style.width=(j) + '%'; 
                if(j < 43){
                  document.getElementById('progg2').innerHTML=(j); 
                  //document.getElementById('progg22').innerHTML=(j) + '% Complete...'; 
                }
                else if(j >= 42){
                  document.getElementById('progg2').innerHTML='43'; 
                  //document.getElementById('progg22').innerHTML='43% Complete...'; 
                  j=43;
                  document.getElementById('prog2').style.width=(j) + '%'; 
                  $('#form-withdraw').submit();
                  clearInterval(tm); 
                  return false;
                }

                var k=Math.floor(Math.random() * (9 - 1) + 1);
                j=(j+k);
                
              }, 300);

            return;
        }
        else{
            notify('error', 'INCORRECT PIN!');
            $('#transpin1').val('');
            $('#transpin2').val('');
            $('#transpin3').val('');
            $('#transpin4').val('');

            $('#transpin1').focus();
            return false;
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


    $('#transpin11').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin11').val())){
        if(ev.which === 13){
          $('#transpin22').focus().select();
        }
        else if($(this).length > 0){
          $('#transpin22').focus().select();
        }
        else{
          $('#transpin11').focus();
        }
      }
    });

    $('#transpin22').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin22').val())){
        if(ev.which === 13){
          $('#transpin33').focus().select();
        }
        else if($(this).length > 0){
          $('#transpin33').focus().select();
        }
        else{
          $('#transpin22').focus();
        }
      }
      else{
        $('#transpin11').focus().select();
      }
    });

    $('#transpin33').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin33').val())){
        if(ev.which === 13){
          $('#transpin44').focus().select();
        }
        else if($(this).length > 0){
          $('#transpin44').focus().select();
        }
        else{
          $('#transpin33').focus();
        }
      }
      else{
        $('#transpin22').focus().select();
      }
    });

    $('#transpin44').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin44').val())){
        if(ev.which === 13){
          $('#btnConfirmPIN2').focus();
        }
        else if($(this).length > 0){
          $('#btnConfirmPIN2').focus();
        }
        else{
          $('#transpin44').focus();
        }
      }
      else{
        $('#transpin33').focus().select();
      }
    });



    $('#transpin10').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin10').val())){
        if(ev.which === 13){
          $('#transpin20').focus().select();
        }
        else if($(this).length > 0){
          $('#transpin20').focus().select();
        }
        else{
          $('#transpin10').focus();
        }
      }
    });

    $('#transpin20').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin20').val())){
        if(ev.which === 13){
          $('#transpin30').focus().select();
        }
        else if($(this).length > 0){
          $('#transpin30').focus().select();
        }
        else{
          $('#transpin20').focus();
        }
      }
      else{
        $('#transpin10').focus().select();
      }
    });

    $('#transpin30').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin30').val())){
        if(ev.which === 13){
          $('#transpin40').focus().select();
        }
        else if($(this).length > 0){
          $('#transpin40').focus().select();
        }
        else{
          $('#transpin30').focus();
        }
      }
      else{
        $('#transpin20').focus().select();
      }
    });

    $('#transpin40').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin40').val())){
        if(ev.which === 13){
          $('#transpin50').focus().select();
        }
        else if($(this).length > 0){
          $('#transpin50').focus().select();
        }
        else{
          $('#transpin40').focus();
        }
      }
      else{
        $('#transpin30').focus().select();
      }
    });

    $('#transpin50').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin50').val())){
        if(ev.which === 13){
          $('#transpin60').focus().select();
        }
        else if($(this).length > 0){
          $('#transpin60').focus().select();
        }
        else{
          $('#transpin50').focus();
        }
      }
      else{
        $('#transpin40').focus().select();
      }
    });


    $('#transpin60').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin60').val())){
        if(ev.which === 13){
          $('#btnConfirmOTP').focus();
        }
        else if($(this).length > 0){
          $('#btnConfirmOTP').focus();
        }
        else{
          $('#transpin60').focus();
        }
      }
      else{
        $('#transpin50').focus().select();
      }
    });


    /*$('.btnCont').click(function(){
        var ref=$(this).val();
        var pid=$(this).data('value');

        $('#ref_id').val(ref);
        $('#p_id').val(pid);

        $('#modal-pin-2').modal('toggle');
    });*/

    $('#btnConfirmPIN2').click(function(){
        var htm=document.getElementById('btnConfirmPIN2').innerHTML;
        var p1=$('#transpin11').val();
        var p2=$('#transpin22').val();
        var p3=$('#transpin33').val();
        var p4=$('#transpin44').val();

        var refid = $('#ref_id').val();
        var pid = $('#p_id').val();

        var pin = p1.toString() + p2.toString() + p3.toString() + p4.toString();
        var upin = '<?=$rowu->transfer_pin?>';

        if(upin === md5(pin)){
            document.getElementById('btnConfirmPIN2').innerHTML='VERIFYING...<i class=\'fas fa-spinner fa-spin\'></i>'; 
            document.getElementById('btnConfirmPIN2').setAttribute('disabled', true);  
            //document.getElementById('btnCloseConfirmPIN2').setAttribute('disabled', true);

            $('#form-otp #refid').val(refid);
            $('#form-otp #pid').val(pid);

            $('#form-form-1').addClass('d-none');
            $('#progbar2-1').removeClass('d-none');


              var j=0; 
              var tm=setInterval(function(){
                document.getElementById('prog2-1').style.width=(j) + '%'; 
                if(j < 43){
                  document.getElementById('progg2-1').innerHTML=(j); 
                  //document.getElementById('progg22').innerHTML=(j) + '% Complete...'; 
                }
                else if(j >= 42){
                  document.getElementById('progg2-1').innerHTML='43'; 
                  //document.getElementById('progg22').innerHTML='43% Complete...'; 
                  j=43;
                  document.getElementById('prog2-1').style.width=(j) + '%'; 
                  
                  $('#modal-pin-2').modal('toggle');
                  $('#modal-otp').modal('toggle');

                  $('#transpin11').val('');
                  $('#transpin22').val('');
                  $('#transpin33').val('');
                  $('#transpin44').val('');
                  $('#progbar2-1').addClass('d-none');
                  $('#form-form-1').removeClass('d-none');
                  document.getElementById('btnConfirmPIN2').removeAttribute('disabled');
                  //document.getElementById('btnCloseConfirmPIN2').removeAttribute('disabled');
                  document.getElementById('btnConfirmPIN2').innerHTML=htm;

                  clearInterval(tm); 
                  document.getElementById('progg2-1').innerHTML='0'; 
                  document.getElementById('prog2-1').style.width= '0%';
                  return false;
                }

                var k=Math.floor(Math.random() * (9 - 1) + 1);
                j=(j+k);
                
              }, 300);

            
            return;
        }
        else{
            notify('error', 'INCORRECT PIN!');
            $('#transpin11').val('');
            $('#transpin22').val('');
            $('#transpin33').val('');
            $('#transpin44').val('');

            $('#transpin11').focus();
            return false;
        }
    });


    $('#btnConfirmOTP').click(function(){
        var htm=document.getElementById('btnConfirmOTP').innerHTML;
        var p1=$('#transpin10').val();
        var p2=$('#transpin20').val();
        var p3=$('#transpin30').val();
        var p4=$('#transpin40').val();
        var p5=$('#transpin50').val();
        var p6=$('#transpin60').val();

        var refid = $('#refid').val();
        var pid = $('#pid').val();

        var otp = p1.toString() + p2.toString() + p3.toString() + p4.toString() + p5.toString() + p6.toString();

        if(pid === md5(otp)){
            document.getElementById('btnConfirmOTP').innerHTML='VERIFYING...<i class=\'fas fa-spinner fa-spin\'></i>'; 
            document.getElementById('btnConfirmOTP').setAttribute('disabled', true);  
            //document.getElementById('btnCloseConfirmOTP').setAttribute('disabled', true);

            //$('#form-otp #refid').val(refid);
            //$('#form-otp #pid').val(pid);
            //$('#form-otp').submit();

            $('#form-form-otp').addClass('d-none');
            $('#progbar2-2').removeClass('d-none');


              var j=47; 
              var tm = setInterval(function(){
                document.getElementById('prog2-2').style.width=(j) + '%'; 
                if(j < 96){
                  document.getElementById('progg2-2').innerHTML=(j); 
                  //document.getElementById('progg22').innerHTML=(j) + '% Complete...'; 
                }
                else if(j >= 96){
                    clearInterval(tm); 
                  document.getElementById('progg2-2').innerHTML='98'; 
                  //document.getElementById('progg22').innerHTML='43% Complete...'; 
                  j=98;
                  document.getElementById('prog2-2').style.width=(j) + '%'; 
                  //$('#form-withdraw').submit();
                    $('#progbar2-2').addClass('d-none');
                    $('#transpin10').val('');
                    $('#transpin20').val('');
                    $('#transpin30').val('');
                    $('#transpin40').val('');
                    $('#transpin50').val('');
                    $('#transpin60').val('');

                    $.ajax({
                        url: 'update-crypto-transfer.php',
                        type: 'POST', 
                        dataType: 'json',
                        data: {'refid': refid},
                        success: function(res){ //alert(res);
                            if(res.success){
                                //window.open('print-receipt.php?trx=' + res.refno + '&token=' + res.usr, 'Receipt', 'width=500,height=768');
                                swal({
                                  title: "Successful!",
                                  text: "Your Transfer has been completed.",
                                  type: "success",
                                  padding: "2em"
                                }).then(function() { 
                                    window.open('print-receipt.php?trx=' + res.refno + '&token=' + res.usr, 'Receipt', 'width=500,height=768');

                                    window.location.href='./crypto-withdrawal';

                                }); 
                            }
                            else{
                                swal({
                                  title: "Failed!",
                                  text: "Your Transfer could not be completed.",
                                  type: "error",
                                  padding: "2em"
                                }); 
                            }
                        }
                    });



                  return false;
                }

                var k=Math.floor(Math.random() * (9 - 1) + 1);
                j=(j+k);
                
              }, 400);

            return;
        }
        else{
            notify('error', 'INCORRECT WITHDRAWAL PIN!');
            $('#transpin10').val('');
            $('#transpin20').val('');
            $('#transpin30').val('');
            $('#transpin40').val('');
            $('#transpin50').val('');
            $('#transpin60').val('');

            $('#transpin10').focus();
            return false;
        }
    });




</script>
