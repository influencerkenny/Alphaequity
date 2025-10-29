<?php 
  $res=array();
  if(isset($_POST['btnRemoveState'])){
    $ref=clean($_POST['ref2']);
    $sq=$cons->query("DELETE FROM states WHERE id='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> State has been removed successfully!
                         </div>';
      $res['status']='success';
      $res['message']='State has been removed successfully';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./province";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> State could not be removed!
                         </div>';
                         
      $res['status']='error';
      $res['message']='State could not be removed';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./province";</script>');
    }
  }


  if(isset($_POST['btnState'])){
    $country=clean($_POST['country']);
    $state=upper(addslashes($_POST['state']));
    $ref=clean($_POST['ref']);

    if(!empty($paging)){
      $pgg='pg='.explode('=', explode('&',clean($paging))[0])[1].'&';
    }
    else{
      $pgg='';
    }

    if(empty($country)){
      $_SESSION['alert']='<div class="alert alert-info">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Country was NOT loaded!
                         </div>';
      $res['status']='error';
      $res['message']='COUNTRY NOT LOADED';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./province?'.$pgg.'country='.$country.'";</script>');
    }
    else{
      if(empty($ref)){
        $sq=$cons->query("SELECT * FROM states WHERE UCASE(state)='$state' AND country='$country'");
        if($sq->num_rows > 0){
          $_SESSION['alert']='<div class="alert alert-info">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> State already exists!
                             </div>';
          $res['status']='error';
          $res['message']='State already exists';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./province?'.$pgg.'country='.$country.'";</script>');
        }
        else{
          $sqw=$cons->query("INSERT INTO states SET 
            country='$country', 
            state='$state'
          ");

          if($sqw){
            $_SESSION['alert']='<div class="alert alert-success">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-check mr-3 mb-1"></i> State has been added successfully!
                               </div>';
            $res['status']='success';
            $res['message']='State has been added successfully';

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./province?'.$pgg.'country='.$country.'";</script>');
          }
          else{
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> State could not be added!
                               </div>';
            $res['status']='error';
            $res['message']='State could not be added';

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./province?'.$pgg.'country='.$country.'";</script>');
          }
        }
      }
      else{
        $sqw=$cons->query("UPDATE states SET 
          state='$state' 
          WHERE id='$ref'
        ");

        if($sqw){
          $_SESSION['alert']='<div class="alert alert-success">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-check mr-3 mb-1"></i> State has been updated successfully!
                             </div>';
          $res['status']='success';
          $res['message']='State has been updated successfully';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./province?'.$pgg.'country='.$country.'";</script>');
        }
        else{
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> State could not be updated!
                             </div>';
          $res['status']='error';
          $res['message']='State could not be updated';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./province?'.$pgg.'country='.$country.'";</script>');
        }
      }
    }
  }
?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Manage State/Province</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">State/Province</li>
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

              <div class="w-100 mb-3">
                <form action="./province" method="post" onsubmit="javascript: document.getElementById('loading').classList.add('fa-spin'); document.getElementById('btnLoad').setAttribute('disabled',true);">
                  <div class="input-group">
                    <select name="country" id="country" class="custom-select rounded-0 select2bs4" onchange="javascript: document.getElementById('county').value=''; var btnLoad = document.getElementById('btnLoad'); btnLoad.click();">
                      <option value="" selected="selected">COUNTRIES</option>
                      <?php 
                      $sqc=$cons->query("SELECt * FROM countries ORDER BY country ASC");
                      while($roc=$sqc->fetch_object()){
                      ?>
                        <option value="<?=$roc->id?>" <?=((isset($_REQUEST['country']) && (int)$_REQUEST['country']==(int)$roc->id)?'selected="selected"':'')?>><?=upper($roc->country)?></option>
                      <?php }?>
                    </select>

                    <span class="input-group-append">
                      <button type="submit" class="btn btn-primary rounded-0 input-group-text" id="btnLoad">
                         LOAD... <i class="fa fa-sync-alt ml-3" id="loading"></i>
                      </button>
                    </span>
                  </div>
                </form>
              </div>


              <div class="card">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">State/Province</h3>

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
                            <th>STATE/PROVINCE</th>
                            <th>&emsp;</th>
                          </tr>
                          </thead>
                          <tbody id="table-body">
                            <?php 
                            if(isset($_REQUEST['country'])){
                              $county=clean($_REQUEST['country']);

                              $j=($offset+1);
                              $sqln=$cons->query("SELECT * FROM states WHERE country='$county' ORDER BY id ASC");
                              $totrec=$sqln->num_rows;


                              $sqlt=$cons->query("SELECT * FROM states WHERE country='$county' ORDER BY state ASC LIMIT $offset, $reclimit");
                              while($rot=$sqlt->fetch_object()){
                              ?>
                              <tr class="">
                                <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                                <td><?=$rot->state?></td>
                                <td nowrap="nowrap" class="d-flex text-right justify-content-end">
                                  <button type="button" class="btn btn-primary btn-sm rounded-0 mr-2" data-toggle="modal" data-target="#modal-add" onclick="javascript: document.getElementById('state').value='<?=$rot->state?>'; document.getElementById('ref').value='<?=$rot->id?>';">
                                    <i class="fa fa-edit"></i>
                                  </button>
                                  <button type="button" class="btn btn-danger btn-sm rounded-0" onclick="javascript: document.getElementById('ref2').value='<?=$rot->id?>';" data-toggle="modal" data-target="#modal-remove">
                                    <i class="fa fa-times"></i>
                                  </button>
                                </td>
                              </tr>
                            <?php 
                                $j++; 
                              }
                            }
                            ?>
                          </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
          
                  <div class="col-12 col-md-12 w-100 pt-4 pr-3">
                    <ul class="pagination justify-content-end margin-auto pl-3 pr-3 btn-group">
                      <li class="page-item <?=(($pg > 1)?'':'d-none')?>">
                        <a class="page-link" href="./province?pg=<?=($pg-2)?>&country=<?=(isset($_REQUEST['country'])?$_REQUEST['country']:'')?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./province?pg=<?=$pg?>&country=<?=(isset($_REQUEST['country'])?$_REQUEST['country']:'')?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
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
            <form method="post" id="form-add">
              <div class="modal-header">
                <h4 class="modal-title text-uppercase">State/Province</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="form-group col-md-12">
                    <label>State/Province</label>
                    <div class="input-group">
                      <input type="text" name="state" id="state" class="form-control rounded-0" placeholder="State/Province" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fa fa-map-marker"></i>
                      </span>
                    </div>
                  </div>                  
                </div>
              </div>
              <div class="modal-footer justify-content-end">
                <input type="hidden" name="country" id="county" value="<?=(isset($_REQUEST['country'])?$_REQUEST['country']:'')?>">
                <input type="hidden" name="ref" id="ref">
                <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnState">Save</button>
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
                <h4 class="modal-title text-uppercase">Remove State/Province</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-xl">
                  ARE YOU SURE YOU WANT TO REMOVE/DELETE STATE/PROVINCE?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref2" id="ref2">
                <button type="button" class="btn btn-primary rounded-0 pl-5 pr-5" data-dismiss="modal">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemoveState">YES</button>
              </div>
            </form>
          </div>
        </div>
      </div>
