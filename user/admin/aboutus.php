<?php 

  if(isset($_POST['btnSaveAbout'])){
    $title=clean($_POST['atitle']);
    $heading=addslashes($_POST['aheading']);
    $detail=addslashes($_POST['detail']);
    $aboutimg=basename($_FILES['about-bg']['name']);


    $sq=$cons->query("SELECT * FROM about_us");
    if($sq->num_rows == 0){
      if(empty($_FILES['about-bg']['name'])){
        $_SESSION['alert']='<div class="alert alert-info">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> About Us Image is required!
                           </div>';
        $res['status']='error';
        $res['message']='ABOUT US IMAGE IS REQUIRED!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./aboutus";</script>');
      }
      else{
        $ext=pathinfo(clean($_FILES['about-bg']['name']), PATHINFO_EXTENSION);

        if(lower($ext) != 'jpg' && lower($ext) != 'png' && lower($ext) != 'gif'){
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Invalid About Us Image!
                             </div>';
          $res['status']='error';
          $res['message']='INVALID ABOUT US IMAGE!';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./aboutus";</script>');
        }
        else{
          $fpath = 'about_us.'.$ext;

          if(!move_uploaded_file($_FILES['about-bg']['tmp_name'], '../assets/img/'.$fpath)){
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> About Us Image could not be uploaded!
                               </div>';
            $res['status']='error';
            $res['message']='ABOUT US COULD NOT BE UPLOADED!';

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./aboutus";</script>');
          }
          else{
            $sqw=$cons->query("INSERT INTO about_us SET 
              id='1', 
              title='$title', 
              heading='$heading', 
              details='$detail', 
              image='$fpath', 
              created_at=NOW()
            ");

            if($sqw){
              $_SESSION['alert']='<div class="alert alert-success">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-check mr-3 mb-1"></i> About Us has been saved successfully!
                                 </div>';
              $res['status']='success';
              $res['message']='ABOUT US HAS BEEN SAVED SUCCESSFULLY!';

              $_SESSION['msg']=$res;
              die('<script>window.location.href="./aboutus";</script>');
            }
            else{
              $_SESSION['alert']='<div class="alert alert-danger">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-info-circle mr-3 mb-1"></i> About Us could not be saved!
                                 </div>';
              $res['status']='error';
              $res['message']='ABOUT US COULD NOT BE SAVED!';

              $_SESSION['msg']=$res;
              die('<script>window.location.href="./aboutus";</script>');
            }
          }
        }
      }
    }
    else{
      $img=false;

      if(!empty($_FILES['about-bg']['name'])){
        $ext=pathinfo(clean($_FILES['about-bg']['name']), PATHINFO_EXTENSION);

        if(lower($ext) != 'jpg' && lower($ext) != 'png'){
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Invalid About Us Image!
                             </div>';
          $res['status']='error';
          $res['message']='INVALID ABOUT US IMAGE!';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./aboutus";</script>');
        }
        else{
          $fpath = 'about_us.'.$ext;

          if(!move_uploaded_file($_FILES['about-bg']['tmp_name'], '../assets/img/'.$fpath)){
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> About Us image could not be uploaded!
                               </div>';
            $res['status']='error';
            $res['message']='ABOUT US IMAGE COULD NOT BE UPLOADED!';

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./aboutus";</script>');
          }
          else{
           $img=true;
          }
        }
      }

      if($img){
        $sqw=$cons->query("UPDATE about_us SET 
          title='$title', 
          heading='$heading', 
          details='$detail', 
          image='$fpath', 
          updated_at=NOW() 
          WHERE id='1'
        ");
      }
      else{
        $sqw=$cons->query("UPDATE about_us SET 
          title='$title', 
          heading='$heading', 
          details='$detail', 
          updated_at=NOW() 
          WHERE id='1'
        ");
      }

      if($sqw){
        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> About Us has been updated successfully!
                           </div>';
        $res['status']='success';
        $res['message']='ABOUT US HAS BEEN UPDATED SUCCESSFULLY!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./aboutus";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> About Us could not be updated!
                           </div>';
        $res['status']='error';
        $res['message']='ABOUT US COULD NOT BE UPDATED!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./aboutus";</script>');
      }
    }
  }
?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">About Us Page</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">About Us</li>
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

              $sqls=$cons->query("SELECT * FROM about_us LIMIT 1");
              $rows=$sqls->fetch_object();

              if($sqls->num_rows > 0){
                $exists=true;
              }
              ?>
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">About Us Page</h3>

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
                  <form method="post" enctype="multipart/form-data">
                    <div class="row">
                      <div class="col-12 col-md-4 mb-5">
                        <div class="card">
                          <div class="card-header">
                            About Us Image
                          </div>
                          <div class="card-body p-0">
                            <canvas id="about-canvas" class="border-0 rounded-0 <?=(($exists)?'d-none':'')?>" style="width: 100%; height: 220px;"></canvas>
                            <img src="<?=((($exists) && !empty($rows->image))?'../assets/img/'.$rows->image:'')?>" id="about-img" class="rounded-0 border-0 <?=(($exists)?'':'d-none')?>" style="width: 100%; height: 220px;">
                            <input type="file" name="about-bg" id="about-bg" class="d-none" style="display: none !important;">
                          </div>
                          <div class="card-footer p-0">
                            <button type="button" class="btn btn-info rounded-0 w-100" id="btnAboutImg">
                              SELECT ABOUT IMAGE <i class="fas fa-camera ml-3"></i>
                            </button>
                          </div>
                        </div>
                      </div>

                      <div class="col-12 col-md-8 pl-md-4 mt-4">
                        <div class="row">
                          <div class="form-group col-12 col-md-12">
                            <label>Title</label>
                            <input type="text" name="atitle" id="atitle" class="form-control rounded-0" value="<?=(($exists)?$rows->title:'ABOUT US')?>" placeholder="ABOUT US" required>
                          </div>

                          <div class="form-group col-12 col-md-12">
                            <label>Heading</label>
                            <input type="text" name="aheading" id="aheading" class="form-control rounded-0" value="<?=(($exists)?$rows->heading:'We\'re expert in this field whole over the world')?>" placeholder="We're expert in this field whole over the world" required>
                          </div>

                          <div class="form-group col-12 col-md-12">
                            <label>Details</label>
                            <textarea name="detail" id="detail" class="form-control rounded-0 textarea" placeholder="We're expert in this field whole over the world" required><?=(($exists)?$rows->details:'We\'re expert in this field whole over the world')?></textarea>
                          </div>

                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-12 mt-4 pt-3 border-top text-right justify-content-end">
                        <button type="submit" name="btnSaveAbout" id="btnSaveAbout" class="btn btn-primary rounded-0 pl-5 pr-5">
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


