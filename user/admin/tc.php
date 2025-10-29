<?php 

  if(isset($_POST['btnSaveTc'])){
    $terms=addslashes($_POST['terms']);
    $policy=addslashes($_POST['policy']);


    $sq=$cons->query("SELECT * FROM t_c");
    if($sq->num_rows == 0){
      $sqw=$cons->query("INSERT INTO t_c SET 
        id='1', 
        terms_conditions='$terms', 
        privacy_policy='$policy', 
        created_at=NOW()
      ");

      if($sqw){
        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> Terms & Policy has been saved successfully!
                           </div>';
        $res['status']='success';
        $res['message']='TERMS & POLICY HAS BEEN SAVED SUCCESSFULLY!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./tc";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Terms & Policy could not be saved!
                           </div>';
        $res['status']='error';
        $res['message']='TERMS & POLICY COULD NOT BE SAVED!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./tc";</script>');
      }
    }
    else{
      $sqw=$cons->query("UPDATE t_c SET 
        terms_conditions='$terms', 
        privacy_policy='$policy', 
        created_at=NOW() 
        WHERE id='1'
      ");

      if($sqw){
        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> Terms & Policy has been updated successfully!
                           </div>';
        $res['status']='success';
        $res['message']='TERMS & POLICY HAS BEEN UPDATED SUCCESSFULLY!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./tc";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Terms & Policy could not be updated!
                           </div>';
        $res['status']='error';
        $res['message']='TERMS & POLICY COULD NOT BE UPDATED!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./tc";</script>');
      }
    }
  }
?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Terms & Policy Page</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Terms & Policy</li>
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

              $sqls=$cons->query("SELECT * FROM t_c LIMIT 1");
              $rows=$sqls->fetch_object();

              if($sqls->num_rows > 0){
                $exists=true;
              }
              ?>
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">Terms & Policy Page</h3>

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
                  <form method="post">
                    <div class="row">
                      <div class="col-12 col-md-12">
                        <div class="row">
                          <div class="form-group col-12 col-md-12">
                            <label>Terms & Conditions</label>
                            <textarea name="terms" id="terms" class="form-control rounded-0 textarea" placeholder="We're expert in this field whole over the world" required><?=(($exists)?$rows->terms_conditions:'We\'re expert in this field whole over the world')?></textarea>
                          </div>

                          <div class="form-group col-12 col-md-12">
                            <label>Security & Policy</label>
                            <textarea name="policy" id="policy" class="form-control rounded-0 textarea" placeholder="We're expert in this field whole over the world" required><?=(($exists)?$rows->privacy_policy:'We\'re expert in this field whole over the world')?></textarea>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-12 mt-4 pt-3 border-top text-right justify-content-end">
                        <button type="submit" name="btnSaveTc" id="btnSaveTc" class="btn btn-primary rounded-0 pl-5 pr-5">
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


