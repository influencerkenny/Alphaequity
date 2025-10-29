<?php 
  if(isset($_POST['btnRemoveUserLog']) || isset($_POST['ref2'])){
    $ref=clean($_POST['ref2']);
    $sq=$cons->query("DELETE FROM users_logs WHERE userid='$ref'");

    if($sq){
      $squ=$cons->query("UPDATE users SET kyc_status='0' WHERE id='$ref'");

      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> User Log has been removed successfully!
                         </div>';
      die('<script>window.location.href="./login-history";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> User Log could not be removed!
                         </div>';
      die('<script>window.location.href="./login-history";</script>');
    }
  }


?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Manage Users' Logs</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Logs</li>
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
                            <th class="text-left" nowrap="nowrap">IP ADDRESS</th>
                            <th class="text-left" nowrap="nowrap">LOCATION</th>
                            <th class="text-left" nowrap="nowrap">BROWSER|OS</th>
                            <th class="text-left" nowrap="nowrap">ACTIVITY/DESCRIPTION</th>
                            <th class="text-left" nowrap="nowrap">LOGIN AT</th>
                            <th>&emsp;</th>
                          </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $j=($offset+1);
                            $sqlt=$cons->query("SELECT users_logs.*, (SELECT fullname FROM users WHERE id=users_logs.userid) AS fullname FROM users_logs ORDER BY id DESC LIMIT $offset, $reclimit");

                            $sqln=$cons->query("SELECT * FROM users_logs ORDER BY id ASC");
                            $totrec=$sqln->num_rows;

                            while($rot=$sqlt->fetch_object()){
                            ?>
                            <tr class="">
                              <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                              <td nowrap="nowrap"><?=upper(abbr($rot->fullname)).'<br>(USER ID: '.$rot->userid.')'?></td>
                              <td class="text-left"><?=upper($rot->user_ip)?></td>
                              <td class="text-left"><?=upper($rot->city, ", ".$rot->country." (".$rot->country_code.")")?></td>
                              <td class="text-left">
                                <?=upper($rot->browser_agent.' | '.$rot->os)?>
                              </td>
                              <td class="text-left"><?=upper($rot->activity_description)?></td>
                              <td class="text-left" nowrap="nowrap"><?=date('jS M, Y H:i:s', strtotime($rot->created_at))?></td>
                              <td nowrap="nowrap" class="d-flex text-right justify-content-end">
                                <button type="button" class="btn btn-danger btn-sm rounded-0" onclick="javascript: document.getElementById('ref2').value='<?=$rot->id?>';" data-toggle="modal" data-target="#modal-remove" title="Delete Log">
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
                        <a class="page-link" href="./login-history?pg=<?=($pg-2)?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./login-history?pg=<?=$pg?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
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
            <form method="post" onsubmit="javascript: document.getElementById('btnRemoveUserLog').setAttribute('disabled', true); document.getElementById('btnNo2').setAttribute('disabled', true); document.getElementById('icon2').classList.add('fa-spinner'); document.getElementById('icon2').classList.add('fa-spin');">
              <div class="modal-header">
                <h4 class="modal-title">DELETE USER'S LOG</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-xl">
                  ARE YOU SURE YOU WANT TO REMOVE USER'S LOG?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref2" id="ref2">
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal" id="btnNo2">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemoveUserLog" id="btnRemoveUserLog">YES<i class="fas ml-2" id="icon2"></i></button>
              </div>
            </form>
          </div>
        </div>
      </div>

