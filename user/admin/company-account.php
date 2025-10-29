<?php 
  if(isset($_POST['btnRemoveGateway'])){
    $ref=clean($_POST['ref2']);
    $sq=$cons->query("DELETE FROM gateways WHERE id='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> Payment Gateway has been removed successfully!
                         </div>';
      die('<script>window.location.href="./gateways";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Payment Gateway could not be removed!
                         </div>';
      die('<script>window.location.href="./gateways";</script>');
    }
  }


  if(isset($_POST['btnCompanyAccount'])){
    $bank=clean($_POST['bname']);
    $acctname=clean($_POST['aname']);
    $acctno=clean($_POST['anum']);
    $ref=clean($_POST['ref']);

    if(isset($_POST['isactive'])){
      $isactive=1;
    }
    else{
      $isactive=0;
    }



    if(!empty($ref)){
      $sqw=$cons->query("UPDATE company_accounts SET 
        bank_name='$bank', 
        account_name='$acctname', 
        account_number='$acctno', 
        status='$isactive' 
        WHERE MD5(id)='$ref'
      ");

      if($sqw){

        if(isset($_POST['setdefault'])){
          $sqw=$cons->query("UPDATE company_accounts SET default_account='0'");
          $sqw=$cons->query("UPDATE company_accounts SET default_account='1' WHERE MD5(id)='$ref'");
        }

        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> Company Account has been updated successfully!
                           </div>';
        die('<script>window.location.href="./company-account";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Company Account could not be updated!
                           </div>';
        die('<script>window.location.href="./company-account";</script>');
      }
    }
    else{
      $sqa=$cons->query("SELECT * FROM company_accounts WHERE account_number='$acctno'");
      if($sqa->num_rows > 0){
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Company Account Already Exists!
                           </div>';
        die('<script>window.location.href="./company-account";</script>');
      }
      else{
        $sqw=$cons->query("INSERT INTO company_accounts SET 
          bank_name='$bank', 
          account_name='$acctname', 
          account_number='$acctno', 
          status='$isactive'
        ");

        if($sqw){
          $lastid=$cons->insert_id;

          if(isset($_POST['setdefault'])){
            $sqw=$cons->query("UPDATE company_accounts SET default_account='0'");
            $sqw=$cons->query("UPDATE company_accounts SET default_account='1' WHERE id='$lastid'");
          }

          $_SESSION['alert']='<div class="alert alert-success">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-check mr-3 mb-1"></i> Company Account has been added successfully!
                             </div>';
          die('<script>window.location.href="./company-account";</script>');
        }
        else{
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Company Account could not be added!
                             </div>';
          die('<script>window.location.href="./company-account";</script>');
        }
      }
    }
  }
  ?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h4 class="m-0">Company Account</h4>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Company Account</li>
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
              <?php if(isset($_SESSION['alert'])){echo $_SESSION['alert']; unset($_SESSION['alert']);}?>
              <div class="w-100 text-right mb-3">
                <button type="button" class="btn btn-primary rounded-0" data-toggle="modal" data-target="#modal-add" onclick="javascript:  document.getElementById('form-add').reset(); document.getElementById('ref').value='';">
                  <i class="fas fa-plus"></i> Add New
                </button>
              </div>

              <div class="card">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">Company Account</h3>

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

                          <table id="tabxTable" class="table table-hover table-striped">
                          <thead>
                          <tr>
                            <th width="2%">SN</th>
                            <th>BANK NAME</th>
                            <th>ACCOUNT NAME</th>
                            <th>ACCOUNT NUMBER</th>
                            <th class="text-left">STATUS</th>
                            <th class="text-left">DEFAULT</th>
                            <th>&emsp;</th>
                          </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $j=($offset+1);
                            $sqln=$cons->query("SELECT * FROM company_accounts ORDER BY account_name ASC");
                            $totrec=$sqln->num_rows;


                            $sqlt=$cons->query("SELECT * FROM company_accounts ORDER BY account_name ASC LIMIT $offset, $reclimit");
                            while($rot=$sqlt->fetch_object()){
                            ?>
                            <tr class="">
                              <td class="text-right align-items-center" width="2%" nowrap="nowrap"><?=$j?>.</td>
                              <td>
                                <?=upper($rot->bank_name)?> 
                              </td>
                              <td>
                                <?=upper($rot->account_name)?> 
                              </td>
                              <td>
                                <?=upper($rot->account_number)?> 
                              </td>
                              <td class="text-left align-items-center">
                                <?=((int)$rot->status === 1?'<span class="badge badge-success font-weight-normal text-sm">Active</span>':'<span class="badge badge-danger font-weight-normal text-sm">Inactive</span>')?>
                              </td>
                              <td class="text-left align-items-center">
                                <?=((int)$rot->default_account === 1?'<span class="badge badge-success font-weight-normal text-sm">YES</span>':'<span class="badge badge-danger font-weight-normal text-sm">NO</span>')?>
                              </td>
                              <td nowrap="nowrap" class="d-flex text-right justify-content-end align-items-center">
                                <button type="button" class="btn btn-primary btn-sm rounded-0 mr-2" data-toggle="modal" data-target="#modal-add" onclick="javascript: 
                                document.getElementById('bname').value='<?=$rot->bank_name?>'; 
                                document.getElementById('aname').value='<?=$rot->account_name?>'; 
                                document.getElementById('anum').value='<?=$rot->account_number?>'; 
                                document.getElementById('ref').value='<?=md5($rot->id)?>';  
                                <?php if((int)$rot->status == 1){?>
                                  document.getElementById('isactive').setAttribute('checked', true);
                                <?php }else{?>
                                  document.getElementById('isactive').removeAttribute('checked');
                                <?php }

                                if((int)$rot->default_account == 1){?>
                                  document.getElementById('setdefault').setAttribute('checked', true);
                                <?php }else{?>
                                  document.getElementById('setdefault').removeAttribute('checked');
                                <?php }?> ">
                                  <i class="fa fa-edit"></i>
                                </button>
                                <button type="button" class="btn btn-danger btn-sm rounded-0" onclick="javascript: document.getElementById('ref2').value='<?=md5($rot->id)?>';" data-toggle="modal" data-target="#modal-remove">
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
                        <a class="page-link" href="./company-account?pg=<?=($pg-2)?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./company-account?pg=<?=$pg?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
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
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post" id="form-add" enctype="multipart/form-data">
              <div class="modal-header">
                <h4 class="modal-title">Depositing Account</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="form-group col-md-12">
                    <label>Bank Name</label>
                    <input type="text" name="bname" id="bname" class="form-control rounded-0" placeholder="Bank Name" required="required">
                  </div>

                  <div class="form-group col-md-12">
                    <label>Account Name</label>
                    <input type="text" name="aname" id="aname" class="form-control rounded-0" placeholder="Account Name" required="required">
                  </div>

                  <div class="form-group col-md-12">
                    <label>Account Number</label>
                    <input type="text" name="anum" id="anum" class="form-control rounded-0" placeholder="Account Number" required="required">
                  </div>

                  <div class="form-group col-md-6 col-6 text-center mt-2">
                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                      <input type="checkbox" class="custom-control-input" id="isactive" name="isactive">
                      <label class="custom-control-label font-weight-normal text-uppercase" for="isactive">ACTIVATE/DEACTIVATE</label>
                    </div>
                  </div>

                  <div class="form-group col-md-6 col-6 text-center mt-2">
                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                      <input type="checkbox" class="custom-control-input" id="setdefault" name="setdefault">
                      <label class="custom-control-label font-weight-normal text-uppercase" for="setdefault">SET AS DEFAULT</label>
                    </div>
                  </div>
                  
                </div>
              </div>
              <div class="modal-footer justify-content-end">
                <input type="hidden" name="ref" id="ref">
                <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnCompanyAccount">Save</button>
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
                <h4 class="modal-title">Remove Account</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-xl">
                  ARE YOU SURE YOU WANT TO REMOVE COMPANY ACCOUNT?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref2" id="ref2">
                <button type="button" class="btn btn-primary rounded-0 pl-5 pr-5" data-dismiss="modal">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemoveAccount">YES</button>
              </div>
            </form>
          </div>
        </div>
      </div>
