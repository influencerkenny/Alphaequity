<?php 
$err='';
  if(isset($_POST['btnUpload'])){
    $logo=clean($_FILES['tlogo']['name']);
    if(!empty($logo)){
      $ext=pathinfo(clean($_FILES['tlogo']['name']), PATHINFO_EXTENSION);
      if(lower($ext) != 'jpg' && lower($ext) != 'png' && lower($ext) != 'gif'){
          $err = 'Invalid Passport Format!';
      }
      else{
        $fpath = str_replace('/', '', str_replace(' ','_', str_replace('@','',$rowu->userid))).'_'.$userid.'.'.$ext;
        if(!move_uploaded_file($_FILES['tlogo']['tmp_name'], '../assets/img/users/'.$fpath)){
          $err='Passport could not be uploaded!';
        }
        else{
          $sqw=$cons->query("UPDATE users SET 
            passport='$fpath', 
            updated_at=NOW() 
            WHERE md5(id)='$userid'
          ");

          if($sqw){
            $_SESSION['alert']='Your Signup has been Completed! Check your email for more details.';
            ?>
            <script type="text/javascript">
              window.location.href='./';
            </script>
            <?php
          }
          else{
            $err='Passport could not be updated!';
          }
        }
      }
    }
    else{
      $err='Passport is required!';
    }
  }

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Upload Photo | <?=$sitetitle?></title>

  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../assets/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/animate.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="../assets/css/icheck-bootstrap.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="../assets/css/tempusdominus-bootstrap-4.min.css">
 
  <!-- Theme style -->
  <link rel="stylesheet" href="../assets/css/adminlte.min.css">
</head>
<body class="hold-transition register-page">

<div class="bgimg" style="background: url(../assets/img/21.png); background-size: cover; background-repeat: no-repeat; background-position: center; filter: blur(5px);
  -webkit-filter: blur(5px); height: 100vh; width: 100vw;"></div>

<div class="register-box" style="position: absolute; z-index: 33;">
  <div class="register-logo">
    <a href="./"><b>User</b> Photo</a>
  </div>

  <div class="card mb-5">
    <div class="card-body register-card-body">
      <p class="login-box-msg">
        <span class="text-lg font-weight-bold mb-3">Hi <?=sentence(explode(' ',$rowu->fullname)[1])?>, Upload your Photo!!</span>
        <br>Kindly select your photo below
      </p>
      <?php if(!empty($err)){?>
          <div class="alert alert-danger animated bounceIn">
            <button type="button" class="close" data-dismiss="alert"><i class="fas fa-times"></i></button>
            <i class="ion ion-information-circled"></i> <?=$err?>
          </div>
      <?php }?>

      <form method="post" enctype="multipart/form-data">
        <div class="row">   

          <div class="form-group col-md-12 mb-5 text-center">
            <div class="input-group justify-content-center">
              <canvas id="logo-canvas" class="border shadow-sm card-img" style="width: 240px; height: 240px;"></canvas>

              <button type="button" class="input-group-append input-group-text bg-info position-absolute img-circle justify-content-center" style="height: 50px; width: 50px; bottom: -20px; left: 46%; cursor: pointer;" id="imgIconx" onclick="javascript: document.getElementById('tlogo').click();">
                <i class="fas fa-camera"></i>
              </button>
            </div>
            <input type="file" name="tlogo" id="tlogo" class="form-control rounded-0 d-none" required="required" placeholder="Photo">
          </div>
        </div>

        <div class="row">
          <div class="col-12 mt-3">
            <button type="submit" class="btn btn-primary btn-block" name="btnUpload" id="btnUpload" disabled="disabled">UPLOAD <i class="fas fa-cloud-upload-alt ml-2"></i></button>
          </div>
        </div>
      </form>

      <div class="mt-3 text-center">
        <a href="../" class="text-center">Return Home <i class="fas fa-home ml-2"></i></a>
      </div>
    </div>
    <!-- /.form-box -->
  </div><!-- /.card -->
</div>
<!-- /.register-box -->

<!-- jQuery -->
<script src="../assets/js/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../assets/js/bootstrap.bundle.min.js"></script>

<!-- AdminLTE App -->
<script src="../assets/js/adminlte.min.js"></script>

<script type="text/javascript">
    $('#tlogo').change(function(){
        $('#logo-canvas').removeClass('d-none');
        var canvas = document.getElementById("logo-canvas");
        var ctx = canvas.getContext("2d");
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        
        if (this.files && this.files[0]) {
          var reader = new FileReader();
      
          reader.onload = function (e) {
            var img = new Image();
            img.src = e.target.result;
              img.onload = function() {
              ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
              };

            $('#btnUpload').attr('disabled', false);
          };
      
          reader.readAsDataURL(this.files[0]);
        }
    });
</script>
</body>
</html>
