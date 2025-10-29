<?php 
$res=array();

  if(isset($_POST['btnSavechange'])){
    echo $amt=clean($_POST['amtx']);
    $trax_type=clean($_POST['trxtype']);
    $sender=clean($_POST['senda']);
    $receiver=clean($_POST['reciva']);
   $ddate=clean($_POST['dealdate']);
    $ref=clean($_POST['ref']);

   
  
      $sqw=$cons->query("UPDATE transactions SET 
        amount='$amt', 
        operation_type='$trax_type', 
        userid='$sender', 
        receiver_userid='$receiver', 
        created_at='$ddate'  
        WHERE refno='$ref'
      ");

      if($sqw){
        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> Transaction Has Been Updated Successfully!
                           </div>';
        $res['status']='success';
        $res['message']='Transaction Has Been Updated Successfully';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./edit-transactions";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Transaction Could Not Be Updated!
                           </div>';
        $res['status']='error';
        $res['message']='Transaction Could Not Be Updated';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./edit-transactions";</script>');
       exit();
      }
    }

?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Edit Transactions</h1>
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

      <!-- Main content -->
      <section class="content">
        <div class="container-fluid">

          <div class="row">
            <div class="col-md-12">
              <?php if(isset($_SESSION['alert'])){
                echo $_SESSION['alert'];  
                echo '<script> notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
                unset($_SESSION['alert']); 
                unset($_SESSION['msg']); 
              }
              ?>
           

              <div class="card">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">Transaction Editing</h3>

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

                          <table id="tabxTable" class="table table-sm table-hover table-striped">
                          <thead>
                          <tr>
                            <th width="2%">SN</th>
                            <th>TRX NO</th>
                            <th class="text-right">AMOUNT</th>
                            <th class="text-right">TRX TYPE</th>
                            <th class="text-right">SENDER</th>
                            <th class="text-right">RECIEVER</th>
                            <th class="text-right">DATE</th>
                            <th>&emsp;</th>
                          </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $j=($offset+1);
                            $sqln=$cons->query("SELECT * FROM transactions ORDER BY created_at DESC");
                            $totrec=$sqln->num_rows;


                            $sqlt=$cons->query("SELECT * FROM transactions ORDER BY created_at DESC LIMIT $offset, $reclimit");
                            while($rot=$sqlt->fetch_object()){
                            ?>
                            <tr class="">
                              <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                              <td><?=$rot->refno?></td>
                              <td class="text-right"><?=number_format($rot->amount,2).$currency_code?></td>
                              <td class="text-right"><?=$rot->operation_type?></td>
                              <td class="text-right"><?=$rot->userid?></td>
                              <td class="text-right"><?=$rot->receiver_userid?></td>
                              <td class="text-right"><?=$rot->created_at?></td>
                              <td nowrap="nowrap" class="d-flex text-right justify-content-end">
                                <button type="button" class="btn btn-primary btn-sm rounded-0 mr-2" data-toggle="modal" data-target="#modal-add" onclick="javascript: document.getElementById('amtx').value='<?=number_format($rot->amount,2)?>'; document.getElementById('trxtype').value='<?=$rot->operation_type?>'; document.getElementById('senda').value='<?=$rot->userid?>'; document.getElementById('reciva').value='<?=$rot->receiver_userid?>'; document.getElementById('dealdate').value='<?=$rot->created_at?>'; document.getElementById('ref').value='<?=$rot->refno?>';">
                                  <i class="fa fa-edit"></i>

                                </button>
                             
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
                        <a class="page-link" href="./edit-transactions?pg=<?=($pg-2)?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./edit-transactions?pg=<?=$pg?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
                      </li>
                    </ul>
                  </div>

                </div>
              </div>
            </div>
          </div>

        </div>
      </section>

<!-- EDIT TRX DETAILS START HERE -->

      <div class="modal fade" id="modal-add">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <form method="post" id="form-add">
              <div class="modal-header">
                <h4 class="modal-title">Edit Transaction </h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="form-group col-md-6">
                    <label>Trx. Reference No</label>
                    <div class="input-group">
                      <input type="text" name="ref" id="ref" class="form-control rounded-0" value="" placeholder="Reference No" required="required" readonly>
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-tag"></i>
                      </span>
                    </div>
                  </div>
                  <div class="form-group col-md-6">
                    <label>Amount</label>
                    <div class="input-group">
                      <input type="text" name="amtx" id="amtx" class="form-control rounded-0" value="0.00" placeholder="0.00" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-tag"></i>
                      </span>
                    </div>
                  </div>

                  <div class="form-group col-md-6">
                    <label>Transaction Type</label>
                    <div class="input-group">
                        <select name="trxtype" id="trxtype" class="form-control rounded-0">
                            <option value="1">CREDIT</option>
                            <option value="2">DEBIT</option>
                        </select>
                      <!--<input type="text" name="trxtype" id="trxtype" class="form-control rounded-0" value="1" placeholder="Transaction Type" required="required" readonly>-->
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fa fa-tag"></i>
                      </span>
                    </div>
                  </div>

                  <div class="form-group col-md-6">
                    <label>Sender</label>
                    <div class="input-group">
                      <input type="text" name="senda" id="senda" class="form-control rounded-0" value="" placeholder="Sender" required="required" readonly>
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-tag"></i>
                      </span>
                    </div>
                  </div>
                  
                  <div class="form-group col-md-6">
                    <label>Receiver</label>
                    <div class="input-group">
                      <input type="text" name="reciva" id="reciva" class="form-control rounded-0" value="0.00" placeholder="0.00" required="required" readonly>
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-tag"></i>
                      </span>
                    </div>
                  </div>
                  
                  <div class="form-group col-md-6">
                    <label>Transaction Date E.g (YYYY/MM/DD) </label>
                    <div class="input-group">
                      <input type="text" name="dealdate" id="dealdate" class="form-control rounded-0" value="<?=date('Y-m-d')?>" placeholder="YYYY/MM/DD" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-tag"></i>
                      </span>
                    </div>
                  </div>
                </div>
              </div>


              <div class="modal-footer justify-content-end">
                <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnSavechange">Save Change</button>
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal">Close</button>
              </div>
            </form>
          </div>
        </div>
      </div>

<!-- EDIT TRX DETAILS HERE -->

      <!-- <div class="modal fade" id="modal-remove">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post">
              <div class="modal-header">
                <h4 class="modal-title">Remove Charges</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-xl">
                  ARE YOU SURE YOU WANT TO REMOVE CHARGES?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref2" id="ref2">
                <button type="button" class="btn btn-primary rounded-0 pl-5 pr-5" data-dismiss="modal">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemoveCharges">YES</button>
              </div>
            </form>
          </div>
        </div>
      </div>
 -->