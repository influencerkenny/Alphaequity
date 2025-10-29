
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Module Settings</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Settings</li>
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
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">Module Settings (Client)</h3>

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
                  <ul class="nav flex-column">
                    <?php 
                      $sqls=$cons->query("SELECT * FROM module_settings ORDER BY module_code ASC");
                      while($rows=$sqls->fetch_object()){
                    ?>
                      <li class="nav-item mt-2">
                        <label class="font-weight-normal text-uppercase" for="mod<?=$rows->module_code?>">
                          <?=upper($rows->module_alias)?> 
                        </label>

                        <div class="float-right">
                          <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input custom-control-input-primary custom-control-input-outline btnModule" id="mod<?=$rows->module_code?>" name="mod<?=$rows->module_code?>" value="<?=$rows->module_code?>" <?=((int)$rows->status==1?'checked':'')?>>
                            <label class="custom-control-label font-weight-normal text-uppercase" for="mod<?=$rows->module_code?>"></label>
                          </div>
                        </div>
                      </li>
                    <?php }?>

                  </ul>
                </div>
              </div>
            </div>
          </div>

        </div>
      </section>


