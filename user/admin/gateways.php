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


  if(isset($_POST['btnGateway'])){
    $gateway=clean($_POST['gname']);
    $secretkey=clean($_POST['gskey']);
    $publickey=clean($_POST['gpkey']);
    $apikey=clean($_POST['gapi']);
    $salt=clean($_POST['gsalt']);
    $logo=clean($_FILES['glogo']['name']);
    $ref=clean($_POST['ref']);

    if(isset($_POST['isactive'])){
      $isactive=1;
    }
    else{
      $isactive=0;
    }

    if(!empty($logo)){
      $ext=pathinfo(clean($_FILES['glogo']['name']), PATHINFO_EXTENSION);
      if(lower($ext) != 'jpg' && lower($ext) != 'png'){
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Invalid Payment Gateway Logo!
                             </div>';
          die('<script>window.location.href="./gateways";</script>');
      }
      else{
        if(!empty($ref)){
          $fpath = $ref.'_'.lower(str_replace(' ','_',$gateway)).'.'.$ext;
          if(!move_uploaded_file($_FILES['glogo']['tmp_name'], '../assets/img/gateways/'.$fpath)){
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> Payment Gateway Logo could not be uploaded!
                               </div>';
            die('<script>window.location.href="./gateways";</script>');
          }
          else{
            $sqw=$cons->query("UPDATE gateways SET 
              alias='$gateway', 
              secretkey='$secretkey', 
              publickey='$publickey', 
              api_key='$apikey', 
              salt='$salt', 
              logo='$fpath',
              status='$isactive', 
              updated_at=NOW() 
              WHERE id='$ref'
            ");

            if($sqw){
              $_SESSION['alert']='<div class="alert alert-success">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-check mr-3 mb-1"></i> Payment Gateway has been updated successfully!
                                 </div>';
              die('<script>window.location.href="./gateways";</script>');
            }
            else{
              unlink('../assets/img/gateways/'.$fpath);

              $_SESSION['alert']='<div class="alert alert-danger">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-info-circle mr-3 mb-1"></i> Payment Gateway could not be updated!
                                 </div>';
              die('<script>window.location.href="./gateways";</script>');
            }
          }
        }
        else{
          $sqw=$cons->query("INSERT INTO gateways SET 
            alias='$gateway', 
            secretkey='$secretkey', 
            publickey='$publickey', 
            api_key='$apikey', 
            salt='$salt', 
            status='$isactive', 
            created_at=NOW()
          ");

          if($sqw){
            $refid=$cons->insert_id;
            $fpath = $refid.'_'.lower(str_replace(' ','_',$gateway)).'.'.$ext;

            if(!move_uploaded_file($_FILES['glogo']['tmp_name'], '../assets/img/gateways/'.$fpath)){
              /////////DELETE RECORD
              $sqr=$cons->query("DELETE FROM gateways WHERE id='$refid'");

              $_SESSION['alert']='<div class="alert alert-danger">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-info-circle mr-3 mb-1"></i> Payment Gateway Logo could not be uploaded!
                                 </div>';
              die('<script>window.location.href="./gateways";</script>');
            }
            else{
              ///////////UPDATE LOGO
              $sqlp=$cons->query("UPDATE gateways SET logo='$fpath' WHERE id='$refid'");

              $_SESSION['alert']='<div class="alert alert-success">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-check mr-3 mb-1"></i> Payment Gateway has been added successfully!
                                 </div>';
              die('<script>window.location.href="./gateways";</script>');
            }
          }
          else{
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> Payment Gateway could not be added!
                               </div>';
            die('<script>window.location.href="./gateways";</script>');
          }
        }
      }
    }
    else{
      if(!empty($ref)){
        $sqw=$cons->query("UPDATE gateways SET 
          alias='$gateway', 
          secretkey='$secretkey', 
          publickey='$publickey', 
          api_key='$apikey', 
          salt='$salt',
          status='$isactive', 
          updated_at=NOW() 
          WHERE id='$ref'
        ");

        if($sqw){
          $_SESSION['alert']='<div class="alert alert-success">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-check mr-3 mb-1"></i> Payment Gateway has been updated successfully!
                             </div>';
          die('<script>window.location.href="./gateways";</script>');
        }
        else{
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Payment Gateway could not be updated!
                             </div>';
          die('<script>window.location.href="./gateways";</script>');
        }
      }
      else{
        $sqw=$cons->query("INSERT INTO gateways SET 
          alias='$gateway', 
          secretkey='$secretkey', 
          publickey='$publickey', 
          api_key='$apikey', 
          salt='$salt',
          status='$isactive',  
          created_at=NOW()
        ");

        if($sqw){
          $_SESSION['alert']='<div class="alert alert-success">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-check mr-3 mb-1"></i> Payment Gateway has been added successfully!
                             </div>';
          die('<script>window.location.href="./gateways";</script>');
        }
        else{
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Payment Gateway could not be added!
                             </div>';
          die('<script>window.location.href="./gateways";</script>');
        }
      }
    }


  }
?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Payment Gateway</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Gateways</li>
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
                  <h3 class="card-title font-weight-bold">Payment Gateway</h3>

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
                            <th>GATEWAY</th>
                            <th class="text-left">STATUS</th>
                            <th>&emsp;</th>
                          </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $j=($offset+1);
                            $sqln=$cons->query("SELECT * FROM gateways ORDER BY id ASC");
                            $totrec=$sqln->num_rows;


                            $sqlt=$cons->query("SELECT * FROM gateways ORDER BY id ASC LIMIT $offset, $reclimit");
                            while($rot=$sqlt->fetch_object()){
                            ?>
                            <tr class="">
                              <td class="text-right align-items-center" width="2%" nowrap="nowrap"><?=$j?>.</td>
                              <td>
                                <div class="d-flex align-items-center">
                                  <img src="../assets/img/gateways/<?=$rot->logo?>" class="img-circle mr-3" style="width: 40px; height: 40px;"> 
                                  <?=upper($rot->alias)?> 
                                </div>
                              </td>
                              <td class="text-left align-items-center"><?=((int)$rot->status === 1?'<span class="badge badge-success font-weight-normal text-sm">Active</span>':'<span class="badge badge-danger font-weight-normal text-sm">Inactive</span>')?></td>
                              <td nowrap="nowrap" class="d-flex text-right justify-content-end align-items-center">
                                <button type="button" class="btn btn-primary btn-sm rounded-0 mr-2" data-toggle="modal" data-target="#modal-add" onclick="javascript: 
                                document.getElementById('logo-img').setAttribute('src', '../assets/img/gateways/<?=$rot->logo?>'); 
                                document.getElementById('gname').value='<?=$rot->alias?>'; 
                                document.getElementById('gskey').value='<?=$rot->secretkey?>'; 
                                document.getElementById('gpkey').value='<?=$rot->publickey?>'; 
                                document.getElementById('gapi').value='<?=$rot->api_key?>'; 
                                document.getElementById('gsalt').value='<?=$rot->salt?>'; 
                                document.getElementById('ref').value='<?=$rot->id?>';  
                                document.getElementById('logo-img').classList.remove('d-none'); 
                                document.getElementById('logo').classList.add('d-none'); 
                                <?php if((int)$rot->status == 1){?>
                                  document.getElementById('isactive').setAttribute('checked', true);
                                <?php }else{?>
                                  document.getElementById('isactive').removeAttribute('checked');
                                <?php }?> ">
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
                        <a class="page-link" href="./gateways?pg=<?=($pg-2)?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./gateways?pg=<?=$pg?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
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
                <h4 class="modal-title">Gateway</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="form-group col-md-12 mb-5 text-center">
                    <label>Gateway Logo</label>
                    <div class="input-group justify-content-center">
                      <canvas id="logo" class="border rounded shadow card-img" style="width: 150px; height: 150px;"></canvas>
                      <img src="" style="width: 150px; height: 150px;" class="card-img rounded border d-none" id="logo-img"> 
                      <span class="input-group-append input-group-text bg-info position-absolute img-circle justify-content-center" style="height: 40px; width: 40px; bottom: -15px; left: 60%; cursor: pointer;" id="imgIcon">
                        <i class="fa fa-camera"></i>
                      </span>
                    </div>
                    <input type="file" name="glogo" id="glogo" class="form-control rounded-0 d-none" placeholder="Gateway Logo">
                  </div>

                  <div class="form-group col-md-12">
                    <label>Gateway Name</label>
                    <div class="input-group">
                      <input type="text" name="gname" id="gname" class="form-control rounded-0" placeholder="Gateway Name" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fa fa-compass"></i>
                      </span>
                    </div>
                  </div>

                  <div class="form-group col-md-12">
                    <label>Secret Key</label>
                    <div class="input-group">
                      <input type="text" name="gskey" id="gskey" class="form-control rounded-0" placeholder="Secret Key" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fa fa-key"></i>
                      </span>
                    </div>
                  </div>

                  <div class="form-group col-md-12">
                    <label>Public Key</label>
                    <div class="input-group">
                      <input type="text" name="gpkey" id="gpkey" class="form-control rounded-0" placeholder="Public Key" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fa fa-key"></i>
                      </span>
                    </div>
                  </div>


                  <div class="form-group col-md-6">
                    <label>API Key (Optional)</label>
                    <div class="input-group">
                      <input type="text" name="gapi" id="gapi" class="form-control rounded-0" placeholder="API Key (Optional)">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fa fa-external-link-alt"></i>
                      </span>
                    </div>
                  </div>

                  <div class="form-group col-md-6">
                    <label>Salt (Optional)</label>
                    <div class="input-group">
                      <input type="text" name="gsalt" id="gsalt" class="form-control rounded-0" placeholder="Salt (Optional)">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fa fa-lock"></i>
                      </span>
                    </div>
                  </div>

                  <div class="form-group col-md-12 col-12 text-center mt-2">
                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                      <input type="checkbox" class="custom-control-input" id="isactive" name="isactive">
                      <label class="custom-control-label font-weight-normal text-uppercase" for="isactive">ACTIVATE/DEACTIVATE</label>
                    </div>
                  </div>
                  
                </div>
              </div>
              <div class="modal-footer justify-content-end">
                <input type="hidden" name="ref" id="ref">
                <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnGateway">Save</button>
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
