<?php 
$res=array();
  if(isset($_POST['btnRemoveBen'])){
    $ref=clean($_POST['ref2']);
    $sq=$cons->query("DELETE FROM beneficiaries WHERE id='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> Beneficiary has been removed successfully!
                         </div>';
      $res['status']='success';
      $res['message']='Beneficiary has been REMOVED successfully';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./beneficiaries";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Beneficiary could not be removed!
                         </div>';
      $res['status']='error';
      $res['message']='Beneficiary could not be REMOVED';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./beneficiaries";</script>');
    }
  }

?>


      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3 class="m-0">Beneficiary</h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Beneficiary</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Main content -->
      <section class="content">
        <div class="container-fluid">

          <?php 
            if(isset($_SESSION['alert'])){
              echo $_SESSION['alert']; 
              echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
              unset($_SESSION['alert']);
              unset($_SESSION['msg']);
            }
          ?>


          <div class="row">
            <div class="col-md-12">
                <div class="text-right mb-3">
                  <button type="button" class="btn btn-primary rounded-0 h-45" id="btnAddBen">
                      <i class="fas fa-plus"></i> Add New
                  </button>
                </div>
                
              <div class="card">
                <!-- <div class="card-header">
                  <h3 class="card-title font-weight-bold">Beneficiary</h3>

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

                          <table id="tabxTable" class="table table-sm table-hover table-striped table-bordered">
                          <thead>
                          <tr>
                            <th width="2%">SN</th>
                            <th class="text-left" width="30%">NAME</th>
                            <th class="text-left">ACCOUNT / BANK</th>
                            <th class="text-left" width="15%">PHONE</th>
                            <th class="text-left" width="15%">DATE/TIME</th>
                            <th width="5%" nowrap="nowrap">&emsp;</th>
                          </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $j=($offset+1); $profits=0; $trans=0;
                            echo '<script>notify("success", "SAVED BENEFICIARIES");</script>';

                            $sqlt=$cons->query("SELECT beneficiaries.*, 
                                (SELECT phone FROM users WHERE userid=beneficiaries.beneficiary_userid) AS phone, 
                                (SELECT bkname FROM banks WHERE id=beneficiaries.beneficiary_bank) AS bank 
                              FROM beneficiaries 
                              WHERE userid='$rowu->userid' 
                              ORDER BY beneficiary ASC LIMIT $offset, $reclimit
                            ");

                            $sqln=$cons->query("SELECT * FROM beneficiaries WHERE userid='$rowu->userid' ORDER BY id ASC");
                            $totrec=$sqln->num_rows;

                            while($rot=$sqlt->fetch_object()){
                            ?>
                            <tr class="<?=$color?>">
                              <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                              <td nowrap="nowrap">
                                <?=upper($rot->beneficiary)?>
                              </td>
                              <td nowrap="nowrap">
                                A/C No.: <?=$rot->beneficiary_userid?> <?=(!empty($rot->bank)?'| Bank: '.upper($rot->bank):'')?>
                              </td>
                              <td nowrap="nowrap"><?=(!empty($rot->phone)?$rot->phone: '')?></td>
                              <td class="text-left" nowrap="nowrap"><?=date('jS M, Y H:i:s', strtotime($rot->created_at))?></td>
                              <td class="text-right">
                                <button type="button" class="btn btn-tool text-danger" name="btnRemove" onclick="javascript: document.getElementById('ref2').value='<?=$rot->id?>';" value="<?=$rot->id?>" data-toggle="modal" data-target="#modal-remove" title="REMOVE">
                                  <i class="ion ion-ios-trash fa-2x"></i>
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
                        <a class="page-link" href="./beneficiaries?pg=<?=($pg-2)?>&pdate=<?=(isset($_REQUEST['pdate'])?$_REQUEST['pdate']:'')?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./beneficiaries?pg=<?=$pg?>&pdate=<?=(isset($_REQUEST['pdate'])?$_REQUEST['pdate']:'')?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
                      </li>
                    </ul>
                  </div>

                </div>
              </div>
            </div>
          </div>

        </div>
      </section>





      <div class="modal fade" id="modal-remove">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post">
              <div class="modal-header">
                <h4 class="modal-title">DELETE BENEFICIARY</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-lg font-weight-bold text-danger">
                  ARE YOU SURE YOU WANT TO REMOVE BENEFICIARY?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref2" id="ref2">
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemoveBen">YES</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      




      <div class="modal fade" id="modal-addnew" data-backdrop="static" data-keyboard="true" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post">
              <div class="modal-header">
                <h4 class="modal-title">ADD BENEFICIARY</h4>
                <button type="button" class="close btnCloseAdd" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                  <div class="row">
                    <div class="form-group col-12">
                      <label>BENEFICIARY A/C NO.</label>
                      <div class="input-group">
                        <input type="text" name="userid" id="userid" class="form-control rounded-0" value="<?=(isset($_POST['userid'])?$_POST['userid']:'')?>" placeholder="Account Number" required="required" oninput="javascript: document.getElementById('amt').value=''; document.getElementById('pin').value=''; document.getElementById('amt').setAttribute('readonly', true); document.getElementById('pin').setAttribute('readonly', true); document.getElementById('user-name').innerHTML=''; document.getElementById('user-name2').value='';">
                        <span class="input-group-append">
                          <button type="button" class="btn btn-primary rounded-0" id="btnCheck">
                            Check <i class="fas fa-search ml-2"></i>
                          </button>
                        </span>
                      </div>
                      <div id="user-name" class="mt-2"><?=(isset($_POST['user-name'])?$_POST['user-name']:'')?></div>
                      <input type="hidden" name="user-name" id="user-name2">
                      <input type="hidden" name="newbeneficiary" id="newbeneficiary" value="new beneficiary">
                    </div>
                  </div>
              </div>
              <div class="modal-footer justify-content-center">
                <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5 h-45" name="btnAddNew" id="btnAddNew" disabled>SAVE</button>
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5 h-45 btnCloseAdd">NO</button>
              </div>
            </form>
          </div>
        </div>
      </div>


      
      <script type="text/javascript">
        $('#btnAddBen').click(function(){
            $('#btnAddNew').attr('disabled', true);
            $('#modal-addnew').modal('toggle');
        });
        
        $('.btnCloseAdd').click(function(){
            $('#userid').val('');
            $('#user-name2').val('');
            $('#user-name').html('');
            $('#btnAddNew').attr('disabled', true);
            $('#modal-addnew').modal('toggle');
        });
        
        $('#btnCheck').click(function(){
          var htm=$('#btnCheck').html();
          var userid=$.trim($('#userid').val());
          $.ajax({
            url: 'get-recipient.php',
            type: 'POST',
            dataType: 'json',
            data: {'userid': userid},
            beforeSend: function(){
              $('#btnAddNew').attr('disabled', true);
              $('#btnCheck').html('Loading ... <i class="fas fa-spinner fa-spin"></i>').attr('disabled', true);
            },
            success: function(res){ //alert(res);
              $('#btnCheck').html(htm).attr('disabled', false);
              $('#user-name2').val(res.data);
              $('#user-name').html(res.data);
              if(res.success){
                  $('#btnAddNew').attr('disabled', false);
              }
              else{
                  $('#btnAddNew').attr('disabled', true);
              }
            },
            error: function(err, txtype, txtr){
              $('#btnCheck').html(htm).attr('disabled', false);
              $('#btnAddNew').attr('disabled', true);
              $('#user-name').html('<span class="text-danger font-weight-bold fas fa-exclamation-triangle"> ERROR: Unable to retrieve beneficiary info.!</span>');
            }
          });
        });
      </script>

