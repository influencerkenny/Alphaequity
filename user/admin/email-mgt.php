<?php 
$res=array();
  if(isset($_POST['btnRemoveEmailConf'])){
    $ref=clean($_POST['ref2']);
    $sq=$cons->query("DELETE FROM email_config WHERE id='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> Email Configuration has been removed successfully!
                         </div>';
      $res['status']='success';
      $res['message']='Email Configuration has been removed successfully';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./email-mgt";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Email Configuration could not be removed!
                         </div>';
                         
      $res['status']='error';
      $res['message']='Email Configuration could not be removed';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./email-mgt";</script>');
    }
  }


  if(isset($_POST['btnEmailConf'])){
    $title=upper(clean($_POST['title']));
    $host=lower(clean($_POST['host']));
    $port=lower(clean($_POST['port']));
    $encrypt=lower(clean($_POST['encrypt']));
    $usernn=clean($_POST['usernn']);
    $passnn=$_POST['passnn'];
    $replyto=lower(clean($_POST['replyto']));
    $ref=clean($_POST['ref']);

    if(isset($_POST['status'])){
      $status=1;
    }
    else{
      $status=0;
    }

    if(empty($ref)){
      $sq=$cons->query("SELECT * FROM email_config WHERE title='$title'");
      if($sq->num_rows > 0){
        $_SESSION['alert']='<div class="alert alert-info">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Email Configuration already exists!
                           </div>';
        $res['status']='error';
        $res['message']='Email Configuration already exists';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./email-mgt";</script>');
      }
      else{
        $sqw=$cons->query("INSERT INTO email_config SET 
          title='$title', 
          host='$host', 
          port='$port', 
          encryption='$encrypt', 
          username='$usernn', 
          password='$passnn', 
          reply_to_email='$replyto', 
          status='$status', 
          created_at=NOW()
        ");

        if($sqw){
          $refid=$cons->insert_id;

          if((int)$status == 1){
            $squ=$cons->query("UPDATE email_config SET status='0' WHERE id != '$refid'");
          }

          $_SESSION['alert']='<div class="alert alert-success">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-check mr-3 mb-1"></i> Email Configuration has been added successfully!
                             </div>';
          $res['status']='success';
          $res['message']='Email Configuration has been added successfully';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./email-mgt";</script>');
        }
        else{
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Email Configuration could not be added!
                             </div>';
          $res['status']='error';
          $res['message']='Email Configuration could not be added';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./email-mgt";</script>');
        }
      }
    }
    else{
      $sqw=$cons->query("UPDATE email_config SET 
        title='$title', 
        host='$host', 
        port='$port', 
        encryption='$encrypt', 
        username='$usernn', 
        password='$passnn', 
        reply_to_email='$replyto', 
        status='$status', 
        updated_at=NOW() 
        WHERE id='$ref'
      ");

      if($sqw){
        if((int)$status == 1){
          $squ=$cons->query("UPDATE email_config SET status='0' WHERE id != '$ref'");
        }

        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> Email Configuration has been updated successfully!
                           </div>';
        $res['status']='success';
        $res['message']='Email Configuration has been updated successfully';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./email-mgt";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Email Configuration could not be updated!
                           </div>';
        $res['status']='error';
        $res['message']='Email Configuration could not be updated';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./email-mgt";</script>');
      }
    }
  }
?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Email Manager</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Email Manager</li>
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
                <button type="button" class="btn btn-primary rounded-0" data-toggle="modal" data-target="#modal-add" onclick="javascript:  document.getElementById('form-add').reset(); document.getElementById('ref').value=''; document.getElementById('status').removeAttribute('checked'); document.getElementById('lblstatus').innerHTML='ACTIVATE / USE THIS AS DEFAULT SMTP';">
                  <i class="fas fa-plus"></i> Add New
                </button>
              </div>

              <div class="card">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">Email Configuration (SMTP)</h3>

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

                          <table id="tTable" class="table table-sm table-hover table-striped dt-responsive nowrap">
                          <thead>
                          <tr>
                            <th width="4%">SN</th>
                            <th>TITLE</th>
                            <th class="text-left">HOST</th>
                            <th class="text-left">PORT</th>
                            <th class="text-left">ENCRYPTION</th>
                            <th class="text-left">REPLY TO</th>
                            <th class="text-left">IN USE</th>
                            <th width="7%" nowrap="nowrap">ACTION</th>
                          </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $j=($offset+1);
                            $sqln=$cons->query("SELECT * FROM email_config ORDER BY id ASC");
                            $totrec=$sqln->num_rows;


                            $sqlt=$cons->query("SELECT * FROM email_config ORDER BY id ASC LIMIT $offset, $reclimit");
                            while($rot=$sqlt->fetch_object()){
                            ?>
                            <tr class="">
                              <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                              <td><?=upper($rot->title)?></td>
                              <td class="text-left"><?=$rot->host?></td>
                              <td class="text-left"><?=$rot->port?></td>
                              <td class="text-left"><?=upper($rot->encryption)?></td>
                              <td class="text-left"><?=lower($rot->reply_to_email)?></td>
                              <td class="text-left">
                                <?=((int)$rot->status === 1?'<span class="pl-2 pr-2 bg-success">ACTIVE</span>':'<span class="pl-2 pr-2 bg-danger">INACTIVE</span>')?>
                              </td>
                              <td nowrap="nowrap" class="d-flex text-right justify-content-end">
                                <button type="button" class="btn btn-primary btn-sm rounded-0 mr-2" data-toggle="modal" data-target="#modal-add" onclick="javascript: 
                                  document.getElementById('title').value='<?=$rot->title?>'; 
                                  document.getElementById('host').value='<?=$rot->host?>'; 
                                  document.getElementById('port').value='<?=$rot->port?>'; 
                                  document.getElementById('encrypt').value='<?=$rot->encryption?>'; 
                                  document.getElementById('replyto').value='<?=$rot->reply_to_email?>'; 
                                  document.getElementById('usernn').value='<?=$rot->username?>'; 
                                  document.getElementById('passnn').value='<?=$rot->password?>'; 
                                  <?=(int)$rot->status === 1?'document.getElementById(\'status\').setAttribute(\'checked\',true); document.getElementById(\'lblstatus\').innerHTML=\'DEACTIVATE / DO NOT USE AS DEFAULT SMTP\';':'document.getElementById(\'status\').removeAttribute(\'checked\'); document.getElementById(\'lblstatus\').innerHTML=\'ACTIVATE / USE THIS AS DEFAULT SMTP\';'?>
                                  document.getElementById('ref').value='<?=$rot->id?>';">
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
                        <a class="page-link" href="./email-mgt?pg=<?=($pg-2)?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./email-mgt?pg=<?=$pg?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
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
                <h4 class="modal-title">EMAIL CONFIGURATION (SMTP)</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="form-group col-md-12">
                    <label>Host Name</label>
                    <div class="input-group">
                      <input type="text" name="title" id="title" class="form-control rounded-0" placeholder="GOOGLE MAIL" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-building"></i>
                      </span>
                    </div>
                  </div>

                  <div class="form-group col-md-12">
                    <label>Host</label>
                    <div class="input-group">
                      <input type="text" name="host" id="host" class="form-control rounded-0" placeholder="smtp.google.com" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-envelope"></i>
                      </span>
                    </div>
                  </div>

                  <div class="form-group col-6">
                    <label>Port</label>
                    <div class="input-group">
                      <input type="text" name="port" id="port" class="form-control rounded-0" placeholder="465 or 587" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-plug"></i>
                      </span>
                    </div>
                  </div>
                  
                  <div class="form-group col-6">
                    <label>Encryption</label>
                    <div class="input-group">
                      <select name="encrypt" id="encrypt" class="custom-select rounded-0" required="required">
                        <option value="" selected="selected">Select</option>
                        <option value="ssl">SSL</option>
                        <option value="tls">TLS</option>
                      </select>
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-lock"></i>
                      </span>
                    </div>
                  </div>
                  
                  <div class="form-group col-md-12">
                    <label>Reply To</label>
                    <div class="input-group">
                      <input type="text" name="replyto" id="replyto" class="form-control rounded-0" placeholder="do-not-reply@example.com" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-reply"></i>
                      </span>
                    </div>
                  </div>
                  
                  <div class="form-group col-md-12">
                    <label>Username</label>
                    <div class="input-group">
                      <input type="text" name="usernn" id="usernn" class="form-control rounded-0" placeholder="Username" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-user"></i>
                      </span>
                    </div>
                  </div>
                  
                  <div class="form-group col-md-12">
                    <label>Password</label>
                    <div class="input-group">
                      <input type="password" name="passnn" id="passnn" class="form-control rounded-0" placeholder="Password" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-key"></i>
                      </span>
                    </div>
                  </div>

                  <div class="form-group col-md-12 text-center">
                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                      <input type="checkbox" class="custom-control-input" id="status" name="status" value="1">
                      <label class="custom-control-label font-weight-normal text-uppercase" for="status" id="lblstatus">ACTIVATE / USE THIS AS DEFAULT SMTP</label>
                    </div>
                  </div>

                </div>
              </div>
              <div class="modal-footer justify-content-end">
                <input type="hidden" name="ref" id="ref">
                <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnEmailConf">Save</button>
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
                <h4 class="modal-title">DELETE CONFIGURATION</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-lg">
                  ARE YOU SURE YOU WANT TO REMOVE SMTP CONFIGURATION?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref2" id="ref2">
                <button type="button" class="btn btn-primary rounded-0 pl-5 pr-5" data-dismiss="modal">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemoveEmailConf">YES</button>
              </div>
            </form>
          </div>
        </div>
      </div>
