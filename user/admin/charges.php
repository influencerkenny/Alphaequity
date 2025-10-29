<?php 
$res=array();
  if(isset($_POST['btnRemoveCharges'])){
    $ref=clean($_POST['ref2']);
    $sq=$cons->query("DELETE FROM transfer_charges WHERE id='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> Transfer Charges has been removed successfully!
                         </div>';
      $res['status']='success';
      $res['message']='Charges has been removed successfully';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./charges";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Transfer Charges could not be removed!
                         </div>';
                         
      $res['status']='error';
      $res['message']='Transfer Charges could not be removed';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./charges";</script>');
    }
  }


  if(isset($_POST['btnCharges'])){
    $ctype=clean($_POST['ctype']);
    $cper=clean($_POST['cper']);
    $min=str_replace(',', '', $_POST['min_amt']);
    $max=str_replace(',', '', $_POST['max_amt']);
    $dayl=str_replace(',', '', $_POST['day_limit']);
    $mnthl=str_replace(',', '', $_POST['mnth_limit']);
    $ref=clean($_POST['ref']);

    if(empty($ref)){
      $sq=$cons->query("SELECT * FROM transfer_charges WHERE title='$ctype'");
      if($sq->num_rows > 0){
        $_SESSION['alert']='<div class="alert alert-info">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Transfer Charges already exists!
                           </div>';
        $res['status']='error';
        $res['message']='Charges already exists';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./charges";</script>');
      }
      else{
        $sqw=$cons->query("INSERT INTO transfer_charges SET 
          title='$ctype', 
          charges='$cper', 
          min_amount='$min', 
          max_amount='$max', 
          daily_limit='$dayl', 
          monthly_limit='$mnthl', 
          created_at=NOW()
        ");

        if($sqw){
          /////////////////NOTIFICATION MESSAGE
          $subject='Transfer Charges';
          $msgbox='<strong><h2><u>Transfer Charges</u></h2></strong><br />
                      <small style="font-size: 16px;">Transfer Charges has been added successfully by $username</small>';

          $sqa=$cons->query("INSERT INTO notifications SET 
            userid='1',
            subject='$subject',
            description='$msgbox',
            note_type='4',
            created_at=NOW(), 
            status='0'
          ");


          $_SESSION['alert']='<div class="alert alert-success">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-check mr-3 mb-1"></i> Transfer Charges has been added successfully!
                             </div>';
          $res['status']='success';
          $res['message']='Transfer Charges has been added successfully';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./charges";</script>');
        }
        else{
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Transfer Charges could not be added!
                             </div>';
          $res['status']='error';
          $res['message']='Transfer Charges could not be added';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./charges";</script>');
        }
      }
    }
    else{
      $sqw=$cons->query("UPDATE transfer_charges SET 
        title='$ctype', 
        charges='$cper', 
        min_amount='$min', 
        max_amount='$max', 
        daily_limit='$dayl', 
        monthly_limit='$mnthl', 
        updated_at=NOW() 
        WHERE id='$ref'
      ");

      if($sqw){
          /////////////////NOTIFICATION MESSAGE
          $subject='Transfer Charges';
          $msgbox='<strong><h2><u>Transfer Charges</u></h2></strong><br />
                      <small style="font-size: 16px;">Transfer Charges has been modified by $username</small>';

          $sqa=$cons->query("INSERT INTO notifications SET 
            userid='1',
            subject='$subject',
            description='$msgbox',
            note_type='4',
            created_at=NOW(), 
            status='0'
          ");


        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> Transfer Charges has been updated successfully!
                           </div>';
        $res['status']='success';
        $res['message']='Transfer Charges has been updated successfully';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./charges";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Transfer Charges could not be updated!
                           </div>';
        $res['status']='error';
        $res['message']='Transfer Charges could not be updated';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./charges";</script>');
      }
    }
  }
?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Transfer/Send Charges</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Charges</li>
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
                echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
                unset($_SESSION['alert']); 
                unset($_SESSION['msg']); 
              }
              ?>
              <div class="w-100 text-right mb-3">
                <button type="button" class="btn btn-primary rounded-0" data-toggle="modal" data-target="#modal-add" onclick="javascript:  document.getElementById('form-add').reset(); document.getElementById('ref').value='';">
                  <i class="fas fa-plus"></i> Add New
                </button>
              </div>

              <div class="card">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">Transaction Charges</h3>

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
                            <th>TITLE</th>
                            <th class="text-right">CHARGES (%)</th>
                            <th class="text-right">MINIMUM AMOUNT</th>
                            <th class="text-right">MAXIMUM AMOUNT</th>
                            <th class="text-right">DAILY LIMIT</th>
                            <th class="text-right">MONTHLY LIMIT</th>
                            <th>&emsp;</th>
                          </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $j=($offset+1);
                            $sqln=$cons->query("SELECT * FROM transfer_charges ORDER BY id ASC");
                            $totrec=$sqln->num_rows;


                            $sqlt=$cons->query("SELECT * FROM transfer_charges ORDER BY id ASC LIMIT $offset, $reclimit");
                            while($rot=$sqlt->fetch_object()){
                            ?>
                            <tr class="">
                              <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                              <td><?=$rot->title?></td>
                              <td class="text-right"><?=$rot->charges?></td>
                              <td class="text-right"><?=number_format($rot->min_amount,2).$currency_code?></td>
                              <td class="text-right"><?=number_format($rot->max_amount,2).$currency_code?></td>
                              <td class="text-right"><?=number_format($rot->daily_limit,2).$currency_code?></td>
                              <td class="text-right"><?=number_format($rot->monthly_limit,2).$currency_code?></td>
                              <td nowrap="nowrap" class="d-flex text-right justify-content-end">
                                <button type="button" class="btn btn-primary btn-sm rounded-0 mr-2" data-toggle="modal" data-target="#modal-add" onclick="javascript: document.getElementById('ctype').value='<?=$rot->title?>'; document.getElementById('cper').value='<?=$rot->charges?>'; document.getElementById('min_amt').value='<?=$rot->min_amount?>'; document.getElementById('max_amt').value='<?=$rot->max_amount?>'; document.getElementById('day_limit').value='<?=$rot->daily_limit?>'; document.getElementById('mnth_limit').value='<?=$rot->monthly_limit?>'; document.getElementById('ref').value='<?=$rot->id?>';">
                                  <i class="fa fa-edit"></i>
                                </button>
                                <button type="button" class="btn btn-danger btn-sm rounded-0" onclick="javascript: document.getElementById('ref2').value='<?=$rot->id?>';" data-toggle="modal" data-target="#modal-remove">
                                  <i class="fa fa-times"></i>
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
                        <a class="page-link" href="./charges?pg=<?=($pg-2)?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./charges?pg=<?=$pg?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
                      </li>
                    </ul>
                  </div>

                </div>
              </div>
            </div>
          </div>

        </div>
      </section>



      <div class="modal fade" id="modal-add">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <form method="post" id="form-add">
              <div class="modal-header">
                <h4 class="modal-title">Transfer Charges</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="form-group col-md-6">
                    <label>Transfer Type</label>
                    <div class="input-group">
                      <select name="ctype" id="ctype" class="custom-select rounded-0" required="required">
                        <option value="" selected="selected">Select</option>
                        <option value="ACCOUNT">ACCOUNT</option>
                        <option value="OTHER BANK">OTHER BANK</option>
                        <option value="INTERNATIONAL">INTERNATIONAL/WIRE</option>
                        <option value="MOBILE">MOBILE PAYMENT</option>
                        <option value="QRCODE">QR CODE</option>
                      </select>
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fa fa-exchange-alt"></i>
                      </span>
                    </div>
                  </div>

                  <div class="form-group col-md-6">
                    <label>Charges Percentage (%)</label>
                    <div class="input-group">
                      <input type="text" name="cper" id="cper" class="form-control rounded-0" value="1" placeholder="0.0" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fa fa-percent"></i>
                      </span>
                    </div>
                  </div>

                  <div class="form-group col-md-6">
                    <label>Minimum Amount</label>
                    <div class="input-group">
                      <input type="text" name="min_amt" id="min_amt" class="form-control rounded-0" value="0.00" placeholder="0.00" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-tag"></i>
                      </span>
                    </div>
                  </div>
                  
                  <div class="form-group col-md-6">
                    <label>Maximum Amount</label>
                    <div class="input-group">
                      <input type="text" name="max_amt" id="max_amt" class="form-control rounded-0" value="0.00" placeholder="0.00" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-tag"></i>
                      </span>
                    </div>
                  </div>
                  
                  <div class="form-group col-md-6">
                    <label>Daily Limit</label>
                    <div class="input-group">
                      <input type="text" name="day_limit" id="day_limit" class="form-control rounded-0" value="0.00" placeholder="0.00" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-tag"></i>
                      </span>
                    </div>
                  </div>
                  
                  <div class="form-group col-md-6">
                    <label>Monthly Limit</label>
                    <div class="input-group">
                      <input type="text" name="mnth_limit" id="mnth_limit" class="form-control rounded-0" value="0.00" placeholder="0.00" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-tag"></i>
                      </span>
                    </div>
                  </div>
                  
                </div>
              </div>
              <div class="modal-footer justify-content-end">
                <input type="hidden" name="ref" id="ref">
                <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnCharges">Save</button>
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal">Close</button>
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
