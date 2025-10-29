<?php 

  if(isset($_POST['btnSaveCookie'])){
    $title=clean($_POST['atitle']);
    $detail=addslashes($_POST['detail']);


    if(isset($_POST['status'])){
      $status=1;
    }
    else{
      $status=0;
    }


    $sq=$cons->query("SELECT * FROM cookie");
    if($sq->num_rows == 0){
      $sqw=$cons->query("INSERT INTO cookie SET 
        id='1', 
        policy_link='$title', 
        cookie_text='$detail', 
        status='$status'
      ");

      if($sqw){
        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> GDPR Cookie has been saved successfully!
                           </div>';
        $res['status']='success';
        $res['message']='GDPR COOKIE HAS BEEN SAVED SUCCESSFULLY!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./cookie-mgt";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> GDPR Cookie could not be saved!
                           </div>';
        $res['status']='error';
        $res['message']='GDPR COOKIE COULD NOT BE SAVED!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./cookie-mgt";</script>');
      }
    }
    else{
      $sqw=$cons->query("UPDATE cookie SET 
        policy_link='$title', 
        cookie_text='$detail', 
        status='$status'
        WHERE id='1'
      ");

      if($sqw){
        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> GDPR Cookie has been updated successfully!
                           </div>';
        $res['status']='success';
        $res['message']='GDPR COOKIE HAS BEEN UPDATED SUCCESSFULLY!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./cookie-mgt";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> GDPR Cookie could not be updated!
                           </div>';
        $res['status']='error';
        $res['message']='GDPR COOKIE COULD NOT BE UPDATED!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./cookie-mgt-mgt";</script>');
      }
    }
  }
?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">GDPR Cookie</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Cookie</li>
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

              $exists=false;

              $sqls=$cons->query("SELECT * FROM cookie LIMIT 1");
              $rows=$sqls->fetch_object();

              if($sqls->num_rows > 0){
                $exists=true;
              }
              ?>
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">GDPR Cookie</h3>

                  <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                      <i class="fas fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="maximize" data-role="button">
                      <i class="fas fa-expand"></i>
                    </button>
                  </div>
                </div>

                <div class="card-body">
                  <form method="post" onsubmit="javascript: document.getElementById('btnSaveCookie').setAttribute('readonly', true); document.getElementById('btnSaveCookie').innerHTML='SAVING... <i class=\'fa fa-spinner fa-spin\'></i>';">
                    <div class="row">
                      <div class="col-12 col-md-12">
                        <div class="row">
                          <div class="form-group col-12 col-md-12">
                            <label>Policy Link</label>
                            <input type="text" name="atitle" id="atitle" class="form-control rounded-0" value="<?=(($exists)?$rows->policy_link:'')?>" placeholder="./policy" required>
                          </div>

                          <div class="form-group col-12 col-md-12">
                            <label>Description (Cookie Text)</label>
                            <textarea name="detail" id="detail" class="form-control rounded-0 textarea" placeholder="Type Cookie Text Here..." required><?=(($exists)?$rows->cookie_text:'')?></textarea>
                          </div>

                          <div class="form-group col-md-12 text-left mt-4">
                            <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                              <input type="checkbox" class="custom-control-input" id="status" name="status" <?=($exists && (int)$rows->status === 0)?'':'checked="checked"'?>>
                              <label class="custom-control-label font-weight-normal text-uppercase" for="status" id="lblstatus"> 
                                <?=($exists && (int)$rows->status === 0)?'ACTIVATE COOKIE':'DEACTIVATE COOKIE'?>
                              </label>
                            </div>
                          </div>

                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-12 mt-4 pt-3 border-top text-right justify-content-end">
                        <button type="submit" name="btnSaveCookie" id="btnSaveCookie" class="btn btn-primary rounded-0 pl-5 pr-5">
                          SAVE
                        </button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>

        </div>
      </section>


<script type="text/javascript">
  $('#status').change(function(){
    if(this.checked){
      $('#lblstatus').html('DEACTIVATE COOKIE');
    }
    else{
      $('#lblstatus').html('ACTIVATE COOKIE');
    }
  });
</script>