<?php 

  if(isset($_POST['btnSaveContact'])){
    $title=clean($_POST['atitle']);
    $heading=addslashes($_POST['aheading']);
    $address=addslashes($_POST['address']);
    $email=clean($_POST['email']);
    $phone=addslashes($_POST['phone']);
    $hours=addslashes($_POST['hours']);


    $sq=$cons->query("SELECT * FROM contact_us");
    if($sq->num_rows == 0){
      $sqw=$cons->query("INSERT INTO contact_us SET 
        id='1', 
        title='$title', 
        heading='$heading', 
        address='$address', 
        email='$email', 
        phone='$phone', 
        office_hours='$hours', 
        created_at=NOW()
      ");

      if($sqw){
        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> Contact Us has been saved successfully!
                           </div>';
        $res['status']='success';
        $res['message']='CONTACT US HAS BEEN SAVED SUCCESSFULLY!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./contactus";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Contact Us could not be saved!
                           </div>';
        $res['status']='error';
        $res['message']='CONTACT US COULD NOT BE SAVED!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./contactus";</script>');
      }
    }
    else{
      $sqw=$cons->query("UPDATE contact_us SET 
        title='$title', 
        heading='$heading', 
        address='$address', 
        email='$email', 
        phone='$phone', 
        office_hours='$hours', 
        updated_at=NOW() 
        WHERE id='1'
      ");

      if($sqw){
        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> Contact Us has been updated successfully!
                           </div>';
        $res['status']='success';
        $res['message']='CONTACT US HAS BEEN UPDATED SUCCESSFULLY!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./contactus";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Contact Us could not be updated!
                           </div>';
        $res['status']='error';
        $res['message']='CONTACT US COULD NOT BE UPDATED!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./contactus";</script>');
      }
    }
  }
?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Contact Us Page</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Contact Us</li>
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

              $sqls=$cons->query("SELECT * FROM contact_us LIMIT 1");
              $rows=$sqls->fetch_object();

              if($sqls->num_rows > 0){
                $exists=true;
              }
              ?>
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">Contact Us Page</h3>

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
                      <div class="form-group col-12 col-md-12">
                        <label>Title</label>
                        <input type="text" name="atitle" id="atitle" class="form-control rounded-0" value="<?=(($exists)?$rows->title:'CONTACT US')?>" placeholder="CONTACT US" required>
                      </div>

                      <div class="form-group col-12 col-md-12">
                        <label>Heading</label>
                        <input type="text" name="aheading" id="aheading" class="form-control rounded-0" value="<?=(($exists)?$rows->heading:'Get in touch for any kind of help and informations')?>" placeholder="Get in touch for any kind of help and informations" required>
                      </div>

                      <div class="form-group col-12 col-md-12">
                        <label>Address</label>
                        <input type="text" name="address" id="address" class="form-control rounded-0" value="<?=(($exists)?$rows->address:'')?>" placeholder="22 bekar streat, London, England" required>
                      </div>

                      <div class="form-group col-12 col-md-12">
                        <label>Email</label>
                        <input type="email" name="email" id="email" class="form-control rounded-0" value="<?=(($exists)?$rows->email:'')?>" placeholder="Ex: example@domain.com" required>
                      </div>

                      <div class="form-group col-12 col-md-6">
                        <label>Phone</label>
                        <input type="text" name="phone" id="phone" class="form-control rounded-0" value="<?=(($exists)?$rows->phone:'')?>" placeholder="Ex: +2348000000000" required>
                      </div>

                      <div class="form-group col-12 col-md-6">
                        <label>Work Hours</label>
                        <input type="text" name="hours" id="hours" class="form-control rounded-0" value="<?=(($exists)?$rows->office_hours:'')?>" placeholder="Mon - Fri: 08:00 - 17:00" required>
                      </div>

                    </div>

                    <div class="row">
                      <div class="col-12 mt-4 pt-3 border-top text-right justify-content-end">
                        <button type="submit" name="btnSaveContact" id="btnSaveContact" class="btn btn-primary rounded-0 pl-5 pr-5">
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


