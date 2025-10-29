<?php 
if(isset($_POST['btnSignup2'])){
  //include_once('admin/conf/config.inc.php');

  $gender=upper(clean($_POST['txtgender']));
  $mstatus=clean($_POST['txtstatus']);
  $dob=clean($_POST['txtdob']);
  $country = clean($_POST['txtcountry']);
  $state=clean($_POST['txtstate']);
  $city=clean($_POST['txtcity']);
  $street=$_POST['txtstreet'];
  
  $datetime=date('Y-m-d H:i:s');

  if(empty($gender)){
    $err = "Gender is required"; 
  }
  elseif(empty($dob)){
    $err = "Date of Birth is required"; 
  }
  elseif(empty($mstatus)){
    $err = "Marital Status is required"; 
  }
  elseif(empty($country)){
    $err = "Country of Resident is required"; 
  }
  elseif(empty($state)){
    $err = "State/Province of Resident is required"; 
  }
  elseif(empty($city)){
    $err = "City of Resident is required"; 
  }
  elseif(empty($street)){
    $err = "House No/Street is required"; 
  }
  else{
    $sqa=$cons->query("SELECT * FROM users WHERE id='$userid'");
    if($sqa->num_rows == 0){
      $err = "Session has expired! Sign-in again."; 
    }
    else{
      ////GENERATE USER ID
      /*$sqi=$cons->query("SELECT * FROM users ORDER BY id DESC");
      $roi=$sqi->fetch_object();
      if($sqi->num_rows == 0){
        $id = 101;
      }
      else{
        $sqii=$cons->query("SELECT MAX(id) AS idx FROM users ORDER BY id DESC");
        $roii=$sqii->fetch_object();
        if($sqii->num_rows == 0){
          $id = 101;
        }
        else{
          $id = $roii->idx;
        }
      }

      $id++;

      if($id >= 999999){
        $id = 102;
      }

      $user=date('ym').str_pad($id, 6, '0', STR_PAD_LEFT);*/

      $user=(int)filter_var($rowu->phone, FILTER_SANITIZE_NUMBER_INT);

      //////RESEND VERIFICATION CODE
      if(empty($rowu->userid)){
        $squ=$cons->query("UPDATE users SET 
          userid='$user', 
          gender='$gender', 
          marital_status='$mstatus', 
          birthdate='$dob', 
          country='$country', 
          state='$state', 
          city='$city', 
          contact_address='$street', 
          transfer_pin=md5('1234'), 
          updated_at='$datetime', 
          status='1' 
          WHERE id='$userid'
        ");
      }
      else{
        $squ=$cons->query("UPDATE users SET 
          gender='$gender', 
          marital_status='$mstatus', 
          birthdate='$dob', 
          country='$country', 
          state='$state', 
          city='$city', 
          contact_address='$street', 
          transfer_pin=md5('1234'), 
          updated_at='$datetime', 
          status='1' 
          WHERE id='$userid'
        ");
      }

      if(!$squ){
        $err = "Your sign up could not be completed at this time! Try again later."; 
      }
      else{
        //////////SEND EMAIL / SMS
        $subject = "Signup Completed | ".$sitetitle;
        $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                    <head>
                        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                        <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                    </head>

                    <body>
                      <strong><img src="'.$link.'../assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                      <strong><h2><u>Signup Completed</u></h2></strong><br />
                      <small style="font-size: 16px;">
                        Hi '.sentence(explode(' ', $rowu->fullname)[1]).', <br><br>We are glad to inform you that your signup with our organization, '.$sitetitle.' has been successful.
                      </small>
                      <br />
                      <p>
                        Find your sign-in details below: 
                        <br>
                        <b>Email:</b> '.lower($rowu->email).'
                        <br>
                        <b>User ID:</b> '.sentence($rowu->fullname).'
                        <br>
                        <b>Password:</b> ***********
                        <br>
                        <b>Default PIN:</b> 1234
                        <br>(<i>NOTE: We advise you to CHANGE your PIN on first sign-in</i>)
                      </p>
                      <p>
                        Use this link to Signin ro your account: <a href="'.$link.'signin" class="btn btn-info btn-lg d-block">Sign in</a>
                      </p>
                      <br>Thank you for using <strong>'.$sitetitle.'</strong>
                    </body>
                    </html>';

        //$header = 'MIME-Version: 1.0' . "\r\n";
        //$header = 'From: '.$sitetitle;
        //$header .= 'Content-Type: text/html; charset=ISO-8859-1';



        if(!empty($rowu->email) && !is_null($rowu->email)){
          //mail($email, $subject, $body, $header);
          if(sendMail($subject, $body, $rowu->email)){}
        }


        $msg = "Your Signup has been Completed! Check your email for more details.";
        $_SESSION['alert']=$msg; 
        ?>
        <script type="text/javascript">
          window.location.href='./';
        </script>
        <?php
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Complete your Sign up | <?=$sitetitle?></title>

  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../assets/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/animate.css">
 <!-- Select2 -->
  <link rel="stylesheet" href="../assets/css/select2.min.css">
  <link rel="stylesheet" href="../assets/css/select2-bootstrap4.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="../assets/css/icheck-bootstrap.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="../assets/css/daterangepicker.css">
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
    <a href="./"><b>User</b> Signup</a>
  </div>

  <div class="card mb-5">
    <div class="card-body register-card-body">
      <p class="login-box-msg">
        <span class="text-lg font-weight-bold mb-3">Hi <?=sentence(explode(' ',$rowu->fullname)[1])?>, Welcome Back!!</span>
        <br>Kindly Complete your Sign Up
      </p>
      <?php if(!empty($err)){?>
          <div class="alert alert-danger animated bounceIn">
            <button type="button" class="close" data-dismiss="alert"><i class="fas fa-times"></i></button>
            <i class="ion ion-information-circled"></i> <?=$err?>
          </div>
      <?php }?>

      <form method="post" id="signup-form">
        <div class="row">
          <div class="col-md-6">
            <div class="input-group mb-3">
              <select class="custom-select rounded-0" name="txtgender" required="required">
                <option value="" selected="selected">Gender</option>
                <option value="1" <?=((isset($_POST['txtgender']) && (int)$_POST['txtgender'] == 1)?'selected="selected"':'')?>>MALE</option>
                <option value="2" <?=((isset($_POST['txtgender']) && (int)$_POST['txtgender'] == 2)?'selected="selected"':'')?>>FEMALE</option>
              </select>
              <div class="input-group-append">
                <div class="input-group-text">
                  <span class="fas fa-male"></span>
                </div>
              </div>
            </div>
          </div>
          
          <div class="col-md-6">
            <div class="input-group mb-3">
              <input type="text" class="form-control rounded-0" name="txtdob" id="txtdob" placeholder="Date of Birth" required="required" value="<?=(isset($_POST['txtdob'])?$_POST['txtdob']:'')?>" readonly>
              <div class="input-group-append" id="btndob">
                <div class="input-group-text">
                  <span class="fas fa-calendar"></span>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="input-group mb-3">
          <select class="custom-select rounded-0" name="txtstatus" required="required">
            <option value="" selected="selected">Status</option>
            <option value="1" <?=((isset($_POST['txtstatus']) && (int)$_POST['txtstatus'] == 1)?'selected="selected"':'')?>>SINGLE</option>
            <option value="2" <?=((isset($_POST['txtstatus']) && (int)$_POST['txtstatus'] == 2)?'selected="selected"':'')?>>MARRIED</option>
          </select>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-female text-lg"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3">
          <select class="custom-select rounded-0" name="txtcountry" id="txtcountry" required="required">
            <option value="" selected="selected">Country</option>
            <?php 
            $sqc=$cons->query("SELECT * FROM countries ORDER BY country ASC");
            while($roc=$sqc->fetch_object()){
            ?>
              <option value="<?=$roc->id?>" <?=((isset($_POST['txtcountry']) && $_POST['txtcountry'] == $roc->id)?'selected="selected"':'')?>><?=upper($roc->country)?></option>
            <?php
            }
            ?>
          </select>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-flag text-sm"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3">
          <select class="custom-select rounded-0" name="txtstate" id="txtstate" required="required">
            <option value="" selected="selected">State/Province</option>
            <?php 
            if(isset($_POST['txtcountry'])){
              $country=clean($_POST['txtcountry']);
              $sqc=$cons->query("SELECT * FROM states WHERE country='$country' ORDER BY state ASC");
              while($roc=$sqc->fetch_object()){
              ?>
                <option value="<?=$roc->id?>" <?=((isset($_POST['txtstate']) && $_POST['txtstate'] == $roc->id)?'selected="selected"':'')?>><?=upper($roc->state)?></option>
              <?php
              }
            }
            ?>
          </select>
          <div class="input-group-append">
            <div class="input-group-text" id="txticon">
              <span class="fas fa-map-marker"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3">
          <select class="custom-select rounded-0" name="txtcity" id="txtcity" required="required">
            <option value="" selected="selected">City/Town</option>
            <?php 
            if(isset($_POST['txtcountry']) && isset($_POST['txtstate'])){
              $country=clean($_POST['txtcountry']);
              $state=clean($_POST['txtstate']);
              $sqc=$cons->query("SELECT * FROM cities WHERE country='$country' AND state='$state' ORDER BY city ASC");
              while($roc=$sqc->fetch_object()){
              ?>
                <option value="<?=$roc->id?>" <?=((isset($_POST['txtcity']) && $_POST['txtcity'] == $roc->id)?'selected="selected"':'')?>><?=upper($roc->city)?></option>
              <?php
              }
            }
            ?>
          </select>
          <div class="input-group-append">
            <div class="input-group-text" id="txticon2">
              <span class="fas fa-car text-sm"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="text" class="form-control rounded-0" name="txtstreet" placeholder="House Number/Street" required="required" value="<?=(isset($_POST['txtstreet'])?$_POST['txtstreet']:'')?>" mazlength="50">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-bicycle text-sm"></span>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-12 mt-3">
            <button type="submit" class="btn btn-info btn-block" name="btnSignup2">Submit <i class="fas fa-external-link-alt ml-2"></i></button>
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
<!-- Bootstrap 4
<script src="../assets/js/bootstrap.bundle.min.js"></script> -->
<!-- Select2 -->
<script src="../assets/js/select2.full.min.js"></script>

<!-- daterangepicker -->
<script src="../assets/js/moment.min.js"></script>
<script src="../assets/js/jquery.inputmask.min.js"></script>
<script src="../assets/js/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="../assets/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- AdminLTE App -->
<script src="../assets/js/adminlte.min.js"></script>

<script type="text/javascript">

  $('#txtdob').click(function(){
    $('#btndob').trigger('click');
  });

  $('#btndob').daterangepicker(
    {
      singleDatePicker: true,
      showDropdowns: true,
      drops: 'auto',
      opens: 'left',
      minYear: 1900,
      maxYear: <?=date('Y')?>
    },
    function (start, end) {
      $('#txtdob').val(start.format('YYYY-MM-DD'));
    }
  );

    $('#txtcountry, #txtstate, #txtcity').select2();



    $('#txtcountry').change(function(evt){
      var htm=$('#txticon').html();
      $('#txtstate').empty();
      var country = $('#txtcountry').val();

      $.ajax({
        url: 'get-state-cities.php?ref='+country+'&type=getStates',
        type: 'GET',
        dataType: 'html',
        beforeSend: function(){
          $('#txticon').html('<i class="fas fa-spinner fa-spin"></i>');
        },
        success: function(res){
          $('#txticon').html(htm);
          $(res).appendTo('#txtstate');
        }
      });
    });

    $('#txtstate').change(function(evt){
      var htm=$('#txticon2').html();
      $('#txtcity').empty();
      var country = $('#txtcountry').val();
      var statex = $('#txtstate').val();

      $.ajax({
        url: 'get-state-cities.php?ref='+country+'&state='+statex+'&type=getCities',
        type: 'GET',
        dataType: 'html',
        beforeSend: function(){
          $('#txticon2').html('<i class="fas fa-spinner fa-spin"></i>');
        },
        success: function(res){ 
          $('#txticon2').html(htm);
          $(res).appendTo('#txtcity');
        }
      });
    });
</script>
</body>
</html>
