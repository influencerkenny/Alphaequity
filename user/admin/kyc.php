<?php 
  if(isset($_POST['ref2'])){
    $ref=clean($_POST['ref2']);

    $sq=$cons->query("DELETE FROM kyc WHERE userid='$ref'");

    if($sq){
      $squ=$cons->query("UPDATE users SET kyc_status='0' WHERE userid='$ref'");

      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fas fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> User KYC has been removed successfully!
                         </div>';
      die('<script>window.location.href="./kyc";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fas fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> User KYC could not be removed!
                         </div>';
      die('<script>window.location.href="./kyc";</script>');
    }
  }

  if(isset($_POST['ref'])){
    $ref=clean($_POST['ref']);
    $sq=$cons->query("UPDATE kyc SET status='1' WHERE userid='$ref'");

    if($sq){
      $squ=$cons->query("UPDATE users SET kyc_status='1' WHERE userid='$ref'");

      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fas fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> User KYC has been APPROVED successfully!
                         </div>';
      die('<script>window.location.href="./kyc";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fas fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> User KYC could not be approved!
                         </div>';
      die('<script>window.location.href="./kyc";</script>');
    }
  }

  if(isset($_POST['ref3'])){
    $ref=clean($_POST['ref3']);
    $sq=$cons->query("UPDATE kyc SET status='2' WHERE userid='$ref'");

    if($sq){
      $squ=$cons->query("UPDATE users SET kyc_status='2' WHERE userid='$ref'");

      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fas fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> User KYC has been REJECTED successfully!
                         </div>';
      die('<script>window.location.href="./kyc";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fas fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> User KYC could not be rejected!
                         </div>';
      die('<script>window.location.href="./kyc";</script>');
    }
  }


  if(isset($_POST['ref4'])){
    $ref=clean($_POST['ref4']);
    $sq=$cons->query("UPDATE kyc SET status='3' WHERE userid='$ref'");

    if($sq){
      $squ=$cons->query("UPDATE users SET kyc_status='3' WHERE userid='$ref'");

      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fas fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> User KYC has been place ON-HOLD successfully!
                         </div>';
      die('<script>window.location.href="./kyc";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fas fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> User KYC could not be place ON HOLD!
                         </div>';
      die('<script>window.location.href="./kyc";</script>');
    }
  }

?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Manage Users' KYC</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">KYC</li>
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

              <div class="w-100 mb-3">
                <form method="post">
                  <div class="input-group">
                    <select name="status" id="status" class="custom-select rounded-0" required="required">
                      <option value="all" selected="selected">ALL USERS</option>
                      <option value="0" <?=((isset($_REQUEST['status']) && (int)$_REQUEST['status']==0)?'selected="selected"':'')?>>PENDING</option>
                      <option value="1" <?=((isset($_REQUEST['status']) && (int)$_REQUEST['status']==1)?'selected="selected"':'')?>>APPROVED</option>
                      <option value="2" <?=((isset($_REQUEST['status']) && (int)$_REQUEST['status']==2)?'selected="selected"':'')?>>REJECTED</option>
                      <option value="3" <?=((isset($_REQUEST['status']) && (int)$_REQUEST['status']==3)?'selected="selected"':'')?>>ON HOLD</option>
                    </select>

                    <span class="input-group-append">
                      <button type="submit" class="btn btn-primary rounded-0 input-group-text">
                         SHOW <i class="fas fa-search ml-3"></i>
                      </button>
                    </span>
                  </div>
                </form>
              </div>


              <div class="card">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">Users</h3>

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
                            <th>USER</th>
                            <th class="text-left" nowrap="nowrap">MEANS OF IDENTITY</th>
                            <th class="text-left" nowrap="nowrap">IDENTITY NUMBER</th>
                            <th class="text-left">FRONT CARD</th>
                            <th class="text-left">BACK CARD</th>
                            <th class="text-left">CREATED AT</th>
                            <th class="text-left">STATUS</th>
                            <th>&emsp;</th>
                          </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $j=($offset+1);
                            if(isset($_REQUEST['status']) && $_REQUEST['status'] != 'all'){
                              $status=clean($_REQUEST['status']);

                              $sqlt=$cons->query("SELECT kyc.*, (SELECT fullname FROM users WHERE userid=kyc.userid) AS fullname FROM kyc WHERE status='$status' ORDER BY created_at ASC LIMIT $offset, $reclimit");

                              $sqln=$cons->query("SELECT * FROM kyc WHERE status='$status'");
                              $totrec=$sqln->num_rows;
                            }
                            else{
                              $sqlt=$cons->query("SELECT kyc.*, (SELECT fullname FROM users WHERE userid=kyc.userid) AS fullname FROM kyc ORDER BY fullname ASC LIMIT $offset, $reclimit");

                              $sqln=$cons->query("SELECT * FROM kyc");
                              $totrec=$sqln->num_rows;
                            }
                            while($rot=$sqlt->fetch_object()){
                            ?>
                            <tr class="">
                              <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                              <td nowrap="nowrap"><?=upper(abbr($rot->fullname))?></td>
                              <td class="text-left"><?=upper($rot->identity_means)?></td>
                              <td class="text-left"><?=upper($rot->identity_no)?></td>
                              <td class="text-left">
                                <button type="button" class="btn btn-primary rounded-0" value="../assets/img/kyc/<?=$rot->front_card?>" onclick="javascript: document.getElementById('imgview').setAttribute('src', this.value);" data-toggle="modal" data-target="#modal-view">View <i class="fa fa-eye ml-3"></i></button>
                              </td>
                              <td class="text-left">
                                <button type="button" class="btn btn-primary rounded-0" value="../assets/img/kyc/<?=$rot->back_card?>" onclick="javascript: document.getElementById('imgview').setAttribute('src', this.value);" data-toggle="modal" data-target="#modal-view">View <i class="fa fa-eye ml-3"></i></button>
                              </td>
                              <td class="text-left" nowrap="nowrap"><?=date('jS M, Y H:i:s', strtotime($rot->created_at))?></td>
                              <td class="text-left">
                                <?php if((int)$rot->status === 1){echo '<span class="text-sm badge font-weight-normal badge-success">APPROVED</span>';}elseif((int)$rot->status === 2){echo '<span class="badge badge-danger font-weight-normal text-sm">REJECTED</span>';}elseif((int)$rot->status === 3){echo '<span class="badge badge-info font-weight-normal text-sm">ON HOLD</span>';}else{echo '<span class="badge badge-info font-weight-normal text-sm">PENDING <i class="fa fa-spinner fa-spin"></i></span>';}?>
                              </td>


                              <td nowrap="nowrap" class="d-flex text-right justify-content-end">
                                <div class="btn-group">
                                  <?php if((int)$rot->status === 1){?>
                                    <button type="button" class="btn btn-danger btn-sm rounded-0 mr-2" onclick="javascript: document.getElementById('ref3').value='<?=$rot->userid?>';" data-toggle="modal" data-target="#modal-reject" title="Reject KYC">
                                      <i class="fa fa-ban"></i>
                                    </button>
                                    <button type="button" class="btn btn-info btn-sm rounded-0 mr-2" onclick="javascript: document.getElementById('ref4').value='<?=$rot->userid?>';" data-toggle="modal" data-target="#modal-hold" title="Place On Hold">
                                      <i class="fa fa-clock"></i>
                                    </button>
                                  <?php }elseif((int)$rot->status === 2){?>
                                    <button type="button" class="btn btn-success btn-sm rounded-0 mr-2" onclick="javascript: document.getElementById('ref').value='<?=$rot->userid?>';" data-toggle="modal" data-target="#modal-approve" title="Approve KYC">
                                      <i class="fas fa-check"></i>
                                    </button>
                                    <button type="button" class="btn btn-info btn-sm rounded-0 mr-2" onclick="javascript: document.getElementById('ref4').value='<?=$rot->userid?>';" data-toggle="modal" data-target="#modal-hold" title="Place On Hold">
                                      <i class="fa fa-clock"></i>
                                    </button>
                                  <?php }elseif((int)$rot->status === 3){?>
                                    <button type="button" class="btn btn-success btn-sm rounded-0 mr-2" onclick="javascript: document.getElementById('ref').value='<?=$rot->userid?>';" data-toggle="modal" data-target="#modal-approve" title="Approve KYC">
                                      <i class="fas fa-check"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm rounded-0 mr-2" onclick="javascript: document.getElementById('ref3').value='<?=$rot->userid?>';" data-toggle="modal" data-target="#modal-reject" title="Reject KYC">
                                      <i class="fa fa-ban"></i>
                                    </button>
                                  <?php }else{?>
                                    <button type="button" class="btn btn-success btn-sm rounded-0 mr-2" onclick="javascript: document.getElementById('ref').value='<?=$rot->userid?>';" data-toggle="modal" data-target="#modal-approve" title="Approve KYC">
                                      <i class="fas fa-check"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm rounded-0 mr-2" onclick="javascript: document.getElementById('ref3').value='<?=$rot->userid?>';" data-toggle="modal" data-target="#modal-reject" title="Reject KYC">
                                      <i class="fa fa-ban"></i>
                                    </button>
                                    <!-- <button type="button" class="btn btn-info btn-sm rounded-0 mr-2" onclick="javascript: document.getElementById('ref4').value='<?=$rot->userid?>';" data-toggle="modal" data-target="#modal-hold" title="Place On Hold">
                                      <i class="fa fa-clock"></i>
                                    </button> -->
                                  <?php }?>
                                </div>

                                <button type="button" class="btn btn-danger btn-sm rounded-0" onclick="javascript: document.getElementById('ref2').value='<?=$rot->userid?>';" data-toggle="modal" data-target="#modal-remove" title="Delete KYC">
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
                        <a class="page-link" href="./kyc?pg=<?=($pg-2)?>&status=<?=(isset($_REQUEST['status'])?$_REQUEST['status']:'')?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./kyc?pg=<?=$pg?>&status=<?=(isset($_REQUEST['status'])?$_REQUEST['status']:'')?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
                      </li>
                    </ul>
                  </div>

                </div>
              </div>
            </div>
          </div>

        </div>
      </section>



      <div class="modal fade" id="modal-view">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <form method="post" id="form-add">
              <div class="modal-header">
                <h4 class="modal-title" id="modal-title">PREVIEW</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body" id="cbody">
                <img src="" class="img-card card-img w-100" id="imgview">
              </div>
              <div class="modal-footer justify-content-end">
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal" onclick="javascript: document.getElementById('imgview').removeAttribute('src');">Close</button>
              </div>
            </form>
          </div>
        </div>
      </div>


      <div class="modal fade" id="modal-approve">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post" onsubmit="javascript: document.getElementById('btnApproveKYC').setAttribute('disabled', true); document.getElementById('btnNo').setAttribute('disabled', true); document.getElementById('icon1').classList.add('fa-spinner'); document.getElementById('icon1').classList.add('fa-spin');">
              <div class="modal-header">
                <h4 class="modal-title">APPROVE USER KYC</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-xl text-success">
                  ARE YOU SURE YOU WANT TO APPROVE USER'S KYC?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref" id="ref">
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal" id="btnNo">NO</button>
                <button type="submit" class="btn btn-success rounded-0 pl-5 pr-5" name="btnApproveKYC" id="btnApproveKYC">YES<i class="fas ml-2" id="icon1"></i></button>
              </div>
            </form>
          </div>
        </div>
      </div>


      <div class="modal fade" id="modal-remove">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post" onsubmit="javascript: document.getElementById('btnRemoveKYC').setAttribute('disabled', true); document.getElementById('btnNo2').setAttribute('disabled', true); document.getElementById('icon2').classList.add('fa-spinner'); document.getElementById('icon2').classList.add('fa-spin');">
              <div class="modal-header">
                <h4 class="modal-title">DELETE USER'S KYC</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-xl">
                  ARE YOU SURE YOU WANT TO REMOVE USER'S KYC?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref2" id="ref2">
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal" id="btnNo2">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemoveKYC" id="btnRemoveKYC">YES<i class="fas ml-2" id="icon2"></i></button>
              </div>
            </form>
          </div>
        </div>
      </div>


      <div class="modal fade" id="modal-reject">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post" onsubmit="javascript: document.getElementById('btnRejectKYC').setAttribute('disabled', true); document.getElementById('btnNo3').setAttribute('disabled', true); document.getElementById('icon3').classList.add('fa-spinner'); document.getElementById('icon3').classList.add('fa-spin');">
              <div class="modal-header">
                <h4 class="modal-title">REJECT USER KYC</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-xl text-danger">
                  ARE YOU SURE YOU WANT TO REJECT USER'S KYC?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref3" id="ref3">
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal" id="btnNo3">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRejectKYC" id="btnRejectKYC">YES<i class="fas ml-2" id="icon3"></i></button>
              </div>
            </form>
          </div>
        </div>
      </div>


      <div class="modal fade" id="modal-hold">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post" onsubmit="javascript: document.getElementById('btnHoldKYC').setAttribute('disabled', true); document.getElementById('btnNo4').setAttribute('disabled', true); document.getElementById('icon4').classList.add('fa-spinner'); document.getElementById('icon4').classList.add('fa-spin');">
              <div class="modal-header">
                <h4 class="modal-title">HOLD USER KYC</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-xl text-warning">
                  ARE YOU SURE YOU WANT TO PLACE USER'S KYC ON HOLD?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref4" id="ref4">
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal" id="btnNo4">NO</button>
                <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnHoldKYC" id="btnHoldKYC">YES<i class="fas ml-2" id="icon4"></i></button>
              </div>
            </form>
          </div>
        </div>
      </div>



