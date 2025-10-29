<?php 
  if(isset($_POST['btnRemoveUser'])){
    $ref=clean($_POST['ref2']);
    $sq=$cons->query("DELETE FROM users WHERE id='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> User Account has been removed successfully!
                         </div>';
      die('<script>window.location.href="./users";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> User Account could not be removed!
                         </div>';
      die('<script>window.location.href="./users";</script>');
    }
  }

  // Handle wire transfer transaction deletion
  if(isset($_POST['btnRemoveWireTransfer'])){
    $ref=clean($_POST['ref5']);
    
    // Get wire transfer details
    $sq_wt = $cons->query("SELECT * FROM wire_transfer WHERE md5(id)='$ref'");
    
    if($sq_wt && $sq_wt->num_rows > 0){
      $wt = $sq_wt->fetch_object();
      
      // Delete related transaction if exists (from transactions table)
      $sq_trans = $cons->query("SELECT * FROM transactions WHERE refno='$wt->refno' AND transaction_type='5'");
      if($sq_trans && $sq_trans->num_rows > 0){
        $cons->query("DELETE FROM transactions WHERE refno='$wt->refno' AND transaction_type='5'");
      }
      
      // Delete wire transfer record
      $sq=$cons->query("DELETE FROM wire_transfer WHERE md5(id)='$ref'");

      if($sq){
        $_SESSION['alert']='<div class="alert alert-success text-lg">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> Wire Transfer Transaction has been deleted successfully!
                           </div>';
        die('<script>window.location.href="./users";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Wire Transfer Transaction could not be deleted!
                           </div>';
        die('<script>window.location.href="./users";</script>');
      }
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Wire Transfer Transaction not found!
                         </div>';
      die('<script>window.location.href="./users";</script>');
    }
  }

  // Handle bulk email sending
  if(isset($_POST['btnBulkEmail'])){
    $selected_users = $_POST['selected_users'] ?? [];
    $subject = clean($_POST['bulk_email_subject']);
    $message = clean($_POST['bulk_email_message']);
    
    if(empty($selected_users)) {
      $_SESSION['alert'] = '<div class="alert alert-warning text-lg">
        <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
        <i class="fas fa-exclamation-triangle mr-3 mb-1"></i> Please select at least one user to send email to.
      </div>';
      die('<script>window.location.href="./users";</script>');
    }
    
    $success_count = 0;
    $fail_count = 0;
    
    foreach($selected_users as $user_id) {
      $user_id = clean($user_id);
      $user_query = $cons->query("SELECT * FROM users WHERE id='$user_id'");
      $user_data = $user_query->fetch_object();
      
      if($user_data && !empty($user_data->email)) {
        $email_body = '<html>
          <head>
            <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
          </head>
          <body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
            <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
              <div style="background-color: #f8f9fa; padding: 20px; border-radius: 5px; margin-bottom: 20px;">
                <h2 style="color: #007bff; margin: 0;">Message from ' . $sitetitle . '</h2>
              </div>
              <div style="background-color: #fff; padding: 20px; border: 1px solid #dee2e6; border-radius: 5px;">
                <p>Dear ' . htmlspecialchars($user_data->fullname) . ',</p>
                <div style="white-space: pre-wrap;">' . nl2br(htmlspecialchars($message)) . '</div>
                <br>
                <p>Best regards,<br>' . $sitetitle . ' Team</p>
              </div>
            </div>
          </body>
        </html>';
        
        if(sendMail($subject, $email_body, $user_data->email)) {
          $success_count++;
        } else {
          $fail_count++;
        }
      } else {
        $fail_count++;
      }
    }
    
    $_SESSION['alert'] = '<div class="alert alert-info text-lg">
      <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
      <i class="fas fa-info-circle mr-3 mb-1"></i> Bulk email sent: ' . $success_count . ' successful, ' . $fail_count . ' failed.
    </div>';
    
    die('<script>window.location.href="./users";</script>');
  }

  // Handle email sending
  if(isset($_POST['btnSendEmail'])){
    $user_id = clean($_POST['email_user_id']);
    $subject = clean($_POST['email_subject']);
    $message = clean($_POST['email_message']);
    
    // Get user details
    $user_query = $cons->query("SELECT * FROM users WHERE id='$user_id'");
    $user_data = $user_query->fetch_object();
    
    if($user_data && !empty($user_data->email)) {
      // Create email body
      $email_body = '<html>
        <head>
          <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
          <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        </head>
        <body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
          <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
            <div style="background-color: #f8f9fa; padding: 20px; border-radius: 5px; margin-bottom: 20px;">
              <h2 style="color: #007bff; margin: 0;">Message from ' . $sitetitle . '</h2>
            </div>
            <div style="background-color: #fff; padding: 20px; border: 1px solid #dee2e6; border-radius: 5px;">
              <p>Dear ' . htmlspecialchars($user_data->fullname) . ',</p>
              <div style="white-space: pre-wrap;">' . nl2br(htmlspecialchars($message)) . '</div>
              <br>
              <p>Best regards,<br>' . $sitetitle . ' Team</p>
            </div>
          </div>
        </body>
      </html>';
      
      // Send email
      if(sendMail($subject, $email_body, $user_data->email)) {
        $_SESSION['alert'] = '<div class="alert alert-success text-lg">
          <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
          <i class="fas fa-check mr-3 mb-1"></i> Email sent successfully to ' . htmlspecialchars($user_data->fullname) . '!
        </div>';
      } else {
        $_SESSION['alert'] = '<div class="alert alert-danger text-lg">
          <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
          <i class="fas fa-exclamation-triangle mr-3 mb-1"></i> Failed to send email. Please try again.
        </div>';
      }
    } else {
      $_SESSION['alert'] = '<div class="alert alert-danger text-lg">
        <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
        <i class="fas fa-exclamation-triangle mr-3 mb-1"></i> User email not found or invalid.
      </div>';
    }
    
    die('<script>window.location.href="./users";</script>');
  }


  if(isset($_POST['btnUserUpdate'])){
    $id = clean($_POST['ref']);
    $userid = clean($_POST['userid']);
    $fname=upper(clean($_POST['fname']));
    $gender=clean($_POST['gender']);
    $mstatus=clean($_POST['mstatus']);
    $dob=date('Y-m-d', strtotime(clean($_POST['dob'])));
    $phone=clean($_POST['phone']);
    $email=lower(clean($_POST['email']));
    $country=clean($_POST['country']);
    $state=clean($_POST['state']);
    $city=clean($_POST['city']);
    $street=clean($_POST['caddress']);

    $actype=clean($_POST['actype']);
    $swift=clean($_POST['swiftcode']);
    //$routine=clean($_POST['routine']);
    $ccur=addslashes($_POST['currency']);

    $bal=str_replace(',', '', str_replace(' ', '', clean($_POST['bal'])));

    if(isset($_POST['isactive'])){
      $isactive=$_POST['isactive'];
    }
    else{
      $isactive=0;
    }

    /*if(isset($_POST['isban'])){
      $isactive=2;
    }
    else{
      $isban=0;
    }*/

    $ref=clean($_POST['ref']);

    if(empty($ref)){
      $_SESSION['alert']='<div class="alert alert-info">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Record does not exists!
                         </div>';
      die('<script>window.location.href="./users";</script>');
    }
    else{
      if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $_SESSION['alert']='<div class="alert alert-info">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Invalid Email Address!
                           </div>';
        die('<script>window.location.href="./users";</script>');
      }
      else{
        $sqw=$cons->query("UPDATE users SET 
          userid='$userid', 
          fullname='$fname', 
          gender='$gender', 
          marital_status='$mstatus', 
          birthdate='$dob', 
          phone='$phone', 
          email='$email', 
          country='$country', 
          state='$state', 
          city='$city', 
          contact_address='$street', 
          balance='$bal', 
          swift_code='$swift', 
          currency='$ccur', 
          status='$isactive', 
          account_type='$actype', 
          updated_at=NOW() 
          WHERE md5(id)='$id'
        ");

        if($sqw){
          $_SESSION['alert']='<div class="alert alert-success">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-check mr-3 mb-1"></i> User Profile has been updated successfully!
                             </div>';
          die('<script>window.location.href="./users";</script>');
        }
        else{
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> User Profile could not be updated!
                             </div>';
          die('<script>window.location.href="./users";</script>');
        }
      }
    }
  }

  if(isset($_POST['btnUserAdd'])){
    $user = clean($_POST['txtacct']);
    $fname=upper(clean($_POST['txtname']));
    $gender = clean($_POST['gender']);
    $dob = date('Y-m-d', strtotime($_POST['dob']));
    $mstatus = clean($_POST['mstatus']);
    $phone=clean($_POST['txtphone']);
    $fphone=clean($_POST['full_number']);
    $zip = clean($_POST['txtzip']);
    $email=lower(clean($_POST['txtemail']));
    $country = clean($_POST['country']);
    $state = clean($_POST['state']);
    $city = clean($_POST['city']);
    $street = sentence(clean($_POST['caddress']));
    $pin = md5($_POST['txtpin']);
    $bal = (float)str_replace(array(' ', ','), '', clean($_POST['txtbal']));
    $pass=hash_hmac('sha256', $_POST['txtpass'], $salt);
    $cpass=hash_hmac('sha256', $_POST['txtcpass'], $salt);

    $actype=clean($_POST['actype']);
    $swift=clean($_POST['swiftcode']);
    //$routine=clean($_POST['routine']);
    $ccur=addslashes($_POST['currency']);

    $vcode=mt_rand(000000, 999999);
    $token=hash('sha256', $vcode);
    //$user=(int)filter_var(clean($_POST['txtphone']), FILTER_SANITIZE_NUMBER_INT);

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
      $_SESSION['alert']='<div class="alert alert-info">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Invalid Email Address!
                         </div>';
      die('<script>window.location.href="./users";</script>');
    }
    elseif($pass !== $cpass){
      $_SESSION['alert']='<div class="alert alert-info">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Confirm Password!
                         </div>';
      die('<script>window.location.href="./users";</script>');
    }
    else{
      $sqw=$cons->query("INSERT INTO users SET 
        userid='$user', 
        fullname='$fname', 
        gender='$gender', 
        marital_status='$mstatus', 
        birthdate='$dob', 
        zipcode='$zip', 
        phone='$phone', 
        full_phone='$fphone', 
        email='$email', 
        swift_code='$swift', 
        currency='$ccur', 
        country='$country', 
        state='$state', 
        city='$city', 
        contact_address='$street', 
        hide_balance='1', 
        balance='$bal',
        password='$pass', 
        transfer_pin='$pin', 
        email_verified='1', 
        sms_verified='1', 
        user_role='10', 
        account_type='$actype', 
        status='1', 
        created_at=NOW() 
      ");

      if($sqw){
        ////////////INSERT INTO email auth
        $sqx=$cons->query("INSERT INTO email_auth SET 
          fullname='$fname', 
          email='$email', 
          zipcode='$zip', 
          phone='$phone', 
          full_phone='$fphone', 
          password='$pass', 
          vcode='$vcode', 
          created_at=NOW(), 
          expired_at=NOW(), 
          token='$token', 
          status='1'
        ");

        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> User Profile has been created successfully!
                           </div>';
        die('<script>window.location.href="./users";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> User Profile could not be created!
                           </div>';
        die('<script>window.location.href="./users";</script>');
      }
    }
  }

?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Manage Users</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Users</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Main content -->
      <section class="content">
        <div class="container-fluid">

          <?php 
          if(isset($_POST['edit']) && isset($_POST['btnEditUser'])){

            $ref=clean($_POST['edit']);

            $sql=$cons->query("SELECT users.*, (SELECT currency_symbol FROM currencies WHERE currency_country=users.country) AS symbol FROM users WHERE md5(id)='$ref'");
            $row=$sql->fetch_object();
            if($sql->num_rows == 0){
              echo 'No Record';
            }
            else{
              ?>
              <style type="text/css">
                span.input-group-text{
                  width: 40px;
                }
              </style>
              <div class="row">
                <div class="col-12">
                  <div class="card">
                    <form method="post">
                      <div class="card-header">
                        <h3 class="card-title font-weight-bold">Edit User's Profile</h3>

                        <div class="card-tools">
                          <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                          </button>
                          <button type="button" class="btn btn-tool" data-card-widget="maximize" data-role="button">
                            <i class="fas fa-expand"></i>
                          </button>
                        </div>
                      </div>

                      <div class="card-body pl-md-5 pr-md-5">
                        <div class="row">
                          <div class="form-group col-md-6 col-12">
                            <label>Account No.</label>
                            <div class="input-group">
                              <input type="text" name="userid" id="userid" class="form-control rounded-0" value="<?=$row->userid?>" placeholder="User ID" required="required">
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fas fa-user"></i>
                              </span>
                            </div>
                          </div>
                          
                          <div class="form-group col-md-6 col-12">
                            <label>Full Name</label>
                            <div class="input-group">
                              <input type="text" name="fname" id="fname" class="form-control rounded-0" value="<?=$row->fullname?>" placeholder="Surname First" required="required">
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fas fa-user"></i>
                              </span>
                            </div>
                          </div>

                          <div class="form-group col-md-6 col-6">
                            <label>Gender</label>
                            <div class="input-group">
                              <select name="gender" id="gender" class="custom-select rounded-0" required="required">
                                <option value="" selected="selected">Select</option>
                                <option value="1" <?=((int)$row->gender == 1?'selected="selected"':'')?>>MALE</option>
                                <option value="2" <?=((int)$row->gender == 2?'selected="selected"':'')?>>FEMALE</option>
                              </select>
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fas fa-transgender"></i>
                              </span>
                            </div>
                          </div>
                          
                          <div class="form-group col-md-6 col-6">
                            <label>Marital Status</label>
                            <div class="input-group">
                              <select name="mstatus" id="mstatus" class="custom-select rounded-0" required="required">
                                <option value="" selected="selected">Select</option>
                                <option value="1" <?=((int)$row->marital_status == 1?'selected="selected"':'')?>>SINGLE</option>
                                <option value="2" <?=((int)$row->marital_status == 2?'selected="selected"':'')?>>MARRIED</option>
                              </select>
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fas fa-ring"></i>
                              </span>
                            </div>
                          </div>
                          
                          <div class="form-group col-md-6 col-6">
                            <label>Date of Birth</label>
                            <div class="input-group">
                              <input type="date" name="dob" id="dob" class="form-control rounded-0" value="<?=$row->birthdate?>" placeholder="YYYY-MM-DD" required="required" data-inputmask-alias="datetime" data-inputmask-inputformat="yyy-mm-dd" data-mask="" inputmode="numeric">
                              <span class="input-group-append input-group-text bg-light" id="btn-dob">
                                <i class="fas fa-calendar"></i>
                              </span>
                            </div>
                          </div>
                          
                          <div class="form-group col-md-6 col-6">
                            <label>Phone Number</label>
                            <div class="input-group">
                              <input type="phone" name="phone" id="phone" class="form-control rounded-0" value="<?=$row->phone?>" placeholder="+234 8033455666" required="required">
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fas fa-phone"></i>
                              </span>
                            </div>
                          </div>
                          
                          <div class="form-group col-md-6 col-12">
                            <label>Email Address</label>
                            <div class="input-group">
                              <input type="email" name="email" id="email" class="form-control rounded-0" value="<?=$row->email?>" placeholder="user@example.com" required="required">
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fas fa-envelope"></i>
                              </span>
                            </div>
                          </div>
                          
                          <div class="form-group col-md-6">
                            <label>Country</label>
                            <div class="input-group">
                              <select name="country" id="countryy" class="custom-select rounded-0" required="required">
                                <option value="" selected="selected">Select</option>
                                <?php 
                                $sqa=$cons->query("SELECT * FROM countries ORDER BY country ASC");
                                while($roa=$sqa->fetch_object()){
                                ?>
                                  <option value="<?=$roa->id?>" <?=((int)$row->country == $roa->id?'selected="selected"':'')?>><?=upper($roa->country)?></option>
                                <?php }?>
                              </select>
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fa fa-flag"></i>
                              </span>
                            </div>
                          </div>

                          <div class="form-group col-md-6 col-6">
                            <label class="w-100">State<span class="text-danger right" id="errstate"></span></label>
                            <div class="input-group">
                              <!-- <select name="state" id="stateg" class="custom-select rounded-0 stateg" required="required">
                                <option value="" selected="selected">Select</option>
                                <?php 
                                $sqa=$cons->query("SELECT * FROM states WHERE country='$row->country' ORDER BY state ASC");
                                while($roa=$sqa->fetch_object()){
                                ?>
                                  <option value="<?=$roa->id?>" <?=(($row->state == $roa->id)?'selected="selected"':'')?>><?=upper($roa->state)?></option>
                                <?php }?>
                              </select> -->
                              <input type="text" name="state" id="statex" class="form-control rounded-0" value="<?=$row->state?>" placeholder="State" required="required">
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fa fa-map-marker"></i>
                              </span>
                            </div>
                          </div>

                          <div class="form-group col-md-6 col-6">
                            <label class="w-100">City/Town<span class="text-danger float-right" id="errcity"></span></label>
                            <div class="input-group">
                              <!-- <select name="city" id="cityg" class="custom-select rounded-0" required="required">
                                <option value="" selected="selected">Select</option>
                                <?php 
                                $sqa=$cons->query("SELECT * FROM cities WHERE country='$row->country' AND state='$row->state' ORDER BY city ASC");
                                while($roa=$sqa->fetch_object()){
                                ?>
                                  <option value="<?=$roa->id?>" <?=(($row->city == $roa->id)?'selected="selected"':'')?>><?=upper($roa->city)?></option>
                                <?php }?>
                              </select> -->
                              <input type="text" name="city" id="cityx" class="form-control rounded-0" value="<?=$row->city?>" placeholder="City" required="required">
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fa fa-building"></i>
                              </span>
                            </div>
                          </div>
                          
                          <div class="form-group col-md-6 col-12">
                            <label>Street Address</label>
                            <div class="input-group">
                              <input type="text" name="caddress" id="caddress" class="form-control rounded-0" value="<?=$row->contact_address?>" placeholder="Street Address" required="required">
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fa fa-car"></i>
                              </span>
                            </div>
                          </div>

                          <div class="form-group col-md-6 col-6">
                            <label class="w-100">Account Type<span class="text-danger float-right" id="errcity"></span></label>
                            <div class="input-group">
                              <select name="actype" id="actype" class="custom-select rounded-0" required="required">
                                <option value="" selected="selected">Select</option>
                                <?php 
                                $sqa=$cons->query("SELECT * FROM account_types ORDER BY account_type ASC");
                                while($roa=$sqa->fetch_object()){
                                  if((int)$rowu->account_type == (int)$roa->id){
                                    $sel='selected="selected"';
                                  }
                                  else{
                                    $sel='';
                                  }
                                ?>
                                  <option value="<?=$roa->id?>" <?=$sel?>><?=upper($roa->account_type)?></option>
                                <?php }?>
                              </select>
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fa fa-building"></i>
                              </span>
                            </div>
                          </div>


                          <div class="form-group col-md-6 col-6">
                            <label class="w-100">Currency<span class="text-danger float-right" id="errcity"></span></label>
                            <div class="input-group">
                              <select name="currency" id="currency" class="custom-select rounded-0" required="required">
                                <option value="" selected="selected">Select</option>
                                <?php 
                                $sqa=$cons->query("SELECT * FROM currencies ORDER BY currency_code ASC");
                                while($roa=$sqa->fetch_object()){
                                ?>
                                  <option value="<?=$roa->id?>" <?=(($row->currency == $roa->id)?'selected="selected"':'')?>><?=upper($roa->currency_code)?></option>
                                <?php }?>
                              </select>
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fa fa-dollar-sign"></i>
                              </span>
                            </div>
                          </div>
                          
                          <div class="form-group col-md-6 col-6">
                            <label>Balance</label>
                            <div class="input-group">
                              <input type="text" name="bal" id="bal" class="form-control rounded-0" value="<?=number_format($row->balance,2)?>" placeholder="0.00" required="required">
                              <span class="input-group-append input-group-text bg-light">
                                <?=$row->symbol?>
                              </span>
                            </div>
                          </div>

                          <div class="form-group col-md-6 col-6">
                            <label>BIS/Swift Code</label>
                            <div class="input-group">
                              <input type="text" name="swiftcode" id="swiftcode" class="form-control rounded-0" value="<?=$row->swift_code?>" placeholder="BIS/Swift Code" required="required">
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fa fa-code"></i>
                              </span>
                            </div>
                          </div>

                          <!--<div class="form-group col-md-6 col-6">
                            <label>Routing Code</label>
                            <div class="input-group">
                              <input type="text" name="routine" id="routine" class="form-control rounded-0" value="<?=$row->routine_code?>" placeholder="Routing Code" required="required">
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fa fa-code"></i>
                              </span>
                            </div>
                          </div>-->


                          <div class="form-group col-md-3 col-6 mt-4">
                            <!-- <label class="mt-2">&emsp;</label> -->
                            <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                              <input type="radio" class="custom-control-input" id="isactive" name="isactive" value="1" <?=((int)$row->status==1?'checked':'')?>>
                              <label class="custom-control-label font-weight-normal text-uppercase" for="isactive">ACTIVATE ACCOUNT</label>
                            </div>
                          </div>
                          
                          <div class="form-group col-md-3 col-6 mt-4">
                            <!-- <label class="mt-2">&emsp;</label> -->
                            <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                              <input type="radio" class="custom-control-input" id="isban" name="isactive" value="2" <?=((int)$row->status==2?'checked':'')?>>
                              <label class="custom-control-label font-weight-normal text-uppercase" for="isban">BAN ACCOUNT</label>
                            </div>
                          </div>
                          <input type="hidden" name="ref" id="ref" value="<?=$ref?>">
                        </div>
                      </div>

                      <div class="modal-footer justify-content-end pl-md-5 pr-md-5">
                        <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5 text-uppercase" name="btnUserUpdate" id="btnUserUpdate">Update</button>
                        <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" onclick="javascript: window.location.href='./users';">Close</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
              <?php
            }
          }elseif(isset($_POST['addnew']) && $_POST['addnew']=='ok'){
            ?>
            <style type="text/css">
              span.input-group-text{
                width: 40px;
              }
            </style>
            <div class="row">
              <div class="col-12">
                <form method="post">
                  <div class="card">
                    <div class="card-header">
                      <h3 class="card-title font-weight-bold">Create Account</h3>

                      <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                          <i class="fas fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="maximize" data-role="button">
                          <i class="fas fa-expand"></i>
                        </button>
                      </div>
                    </div>

                    <div class="card-body pl-md-5 pr-md-5">
                      <div class="col-12 col-md-6 offset-md-3">
                        <label>Account Number</label>
                        <div class="input-group mb-3">
                          <input type="text" class="form-control rounded-0" name="txtacct" placeholder="Account Number" required="required">
                          <div class="input-group-append">
                            <div class="input-group-text">
                              <span class="fas fa-user-lock"></span>
                            </div>
                          </div>
                        </div>
                        
                        <div class="form-group">
                          <label>Account Name</label>
                          <div class="input-group mb-3">
                            <input type="text" class="form-control rounded-0" name="txtname" placeholder="Full Name (Surname First)" required="required">
                            <div class="input-group-append">
                              <div class="input-group-text">
                                <span class="fas fa-user"></span>
                              </div>
                            </div>
                          </div>
                        </div>

                        <div class="row">
                          <div class="form-group col-md-6 col-6">
                            <label>Gender</label>
                            <div class="input-group">
                              <select name="gender" id="gender" class="custom-select rounded-0" required="required">
                                <option value="" selected="selected">Select</option>
                                <option value="1">MALE</option>
                                <option value="2">FEMALE</option>
                              </select>
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fas fa-transgender"></i>
                              </span>
                            </div>
                          </div>
                          
                          <div class="form-group col-md-6 col-6">
                            <label>Date of Birth</label>
                            <div class="input-group">
                              <input type="date" name="dob" id="dob" class="form-control rounded-0" placeholder="YYYY-MM-DD" required="required" data-inputmask-alias="datetime" data-inputmask-inputformat="yyy-mm-dd" data-mask="" inputmode="numeric">
                              <span class="input-group-append input-group-text bg-light" id="btn-dob">
                                <i class="fas fa-calendar"></i>
                              </span>
                            </div>
                          </div>
                          
                          <div class="form-group col-md-6 col-6">
                            <label>Marital Status</label>
                            <div class="input-group">
                              <select name="mstatus" id="mstatus" class="custom-select rounded-0" required="required">
                                <option value="" selected="selected">Select</option>
                                <option value="1">SINGLE</option>
                                <option value="2">MARRIED</option>
                              </select>
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fas fa-ring"></i>
                              </span>
                            </div>
                          </div>

                          <div class="col-12 col-md-6 mb-3">
                            <label>
                              Phone No. <span id="error-msg" class="d-none text-danger text-right text-sm float-right"></span>
                            </label>
                            <input type="hidden" name="txtzip" id="txtzip" class="d-none">
                            <input type="text" class="form-control w-100 rounded-0" name="txtphone" id="txtphone" required="required" style="min-width: 100% !important;">
                          </div>

                          <div class="col-12 col-md-12 mb-3">
                            <label>Email Address <span class="text-muted">(Must be valid)</span></label>
                            <div class="input-group mb-3">
                              <input type="email" class="form-control rounded-0" name="txtemail" placeholder="Email" required="required">
                              <div class="input-group-append">
                                <div class="input-group-text">
                                  <span class="fas fa-envelope"></span>
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="form-group col-md-6 col-6">
                            <label>BIS/Swift Code</label>
                            <div class="input-group">
                              <input type="text" name="swiftcode" id="swiftcode" class="form-control rounded-0" placeholder="BIS/Swift Code" required="required">
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fa fa-code"></i>
                              </span>
                            </div>
                          </div>

                          <!--<div class="form-group col-md-6 col-6">
                            <label>Routing Code</label>
                            <div class="input-group">
                              <input type="text" name="routine" id="routine" class="form-control rounded-0"  placeholder="Routing Code" required="required">
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fa fa-code"></i>
                              </span>
                            </div>
                          </div>-->

                          <div class="form-group col-md-6">
                            <label>Country</label>
                            <div class="input-group">
                              <select name="country" id="country" class="custom-select rounded-0" required="required">
                                <option value="" selected="selected">Select</option>
                                <?php 
                                $sqa=$cons->query("SELECT * FROM countries ORDER BY country ASC");
                                while($roa=$sqa->fetch_object()){
                                ?>
                                  <option value="<?=$roa->id?>"><?=upper($roa->country)?></option>
                                <?php }?>
                              </select>
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fa fa-flag"></i>
                              </span>
                            </div>
                          </div>

                          <div class="form-group col-md-6 col-12">
                            <label class="w-100">State / Province<span class="text-danger right" id="errstate"></span></label>
                            <div class="input-group">
                              <select name="state" id="stateg" class="custom-select rounded-0 stateg" required="required">
                                <option value="" selected="selected">Select</option>
                                <?php 
                                $sqa=$cons->query("SELECT * FROM states WHERE country='$row->country' ORDER BY state ASC");
                                while($roa=$sqa->fetch_object()){
                                ?>
                                  <option value="<?=$roa->id?>"><?=upper($roa->state)?></option>
                                <?php }?>
                              </select>
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fa fa-map-marker"></i>
                              </span>
                            </div>
                          </div>

                          <div class="form-group col-md-6 col-12">
                            <label class="w-100">City/Town<span class="text-danger float-right" id="errcity"></span></label>
                            <div class="input-group">
                              <select name="city" id="cityg" class="custom-select rounded-0" required="required">
                                <option value="" selected="selected">Select</option>
                                <?php 
                                $sqa=$cons->query("SELECT * FROM cities WHERE country='$row->country' AND state='$row->state' ORDER BY city ASC");
                                while($roa=$sqa->fetch_object()){
                                ?>
                                  <option value="<?=$roa->id?>"><?=upper($roa->city)?></option>
                                <?php }?>
                              </select>
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fa fa-building"></i>
                              </span>
                            </div>
                          </div>
                          
                          <div class="form-group col-md-12 col-12">
                            <label>Street Address</label>
                            <div class="input-group">
                              <input type="text" name="caddress" id="caddress" class="form-control rounded-0" placeholder="Street Address" required="required">
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fa fa-car"></i>
                              </span>
                            </div>
                          </div>

                        </div>

                        <div class="row">
                          <div class="form-group col-md-12 col-12">
                            <label class="w-100">Account Type<span class="text-danger float-right" id="errcity"></span></label>
                            <div class="input-group">
                              <select name="actype" id="actype" class="custom-select rounded-0" required="required">
                                <option value="" selected="selected">Select</option>
                                <?php 
                                $sqa=$cons->query("SELECT * FROM account_types ORDER BY account_type ASC");
                                while($roa=$sqa->fetch_object()){
                                ?>
                                  <option value="<?=$roa->id?>"><?=upper($roa->account_type)?></option>
                                <?php }?>
                              </select>
                              <span class="input-group-append input-group-text bg-light">
                                <i class="fa fa-building"></i>
                              </span>
                            </div>
                          </div>

                          <div class="col-12 col-md-6">
                            <label>Password</label>
                            <div class="input-group mb-3">
                              <input type="password" class="form-control rounded-0" name="txtpass" placeholder="Password" required="required">
                              <div class="input-group-append">
                                <div class="input-group-text">
                                  <span class="fas fa-lock"></span>
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="col-12 col-md-6">
                            <label>Confirm Password</label>
                            <div class="input-group mb-3">
                              <input type="password" class="form-control rounded-0" name="txtcpass" placeholder="Confirm Password" required="required">
                              <div class="input-group-append">
                                <div class="input-group-text">
                                  <span class="fas fa-lock"></span>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>

                        <div class="row">
                          <div class="col-6 col-md-3">
                            <label>Trasfer PIN</label>
                            <div class="input-group mb-3">
                              <input type="password" class="form-control rounded-0" name="txtpin" placeholder="0000" required="required">
                              <div class="input-group-append">
                                <div class="input-group-text">
                                  <span class="fas fa-map-pin"></span>
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="form-group col-md-3 col-6">
                            <label class="w-100">Currency<span class="text-danger float-right" id="errcity"></span></label>
                            <select name="currency" id="currency" class="custom-select rounded-0" required="required">
                              <option value="" selected="selected">Select</option>
                              <?php 
                              $sqa=$cons->query("SELECT * FROM currencies ORDER BY currency_code ASC");
                              while($roa=$sqa->fetch_object()){
                              ?>
                                <option value="<?=$roa->id?>"><?=upper($roa->currency_code)?></option>
                              <?php }?>
                            </select>
                          </div>
                          
                          <div class="col-12 col-md-6">
                            <label>Balance</label>
                            <div class="input-group mb-3">
                              <input type="number" class="form-control rounded-0" name="txtbal" placeholder="0.00" min="0" data-decimals="2" required="required">
                              <div class="input-group-append">
                                <div class="input-group-text">
                                  <span class="fas fa-hashtag"></span>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>

                        <div class="row mb-3">
                          <div class="col-12 text-left">
                            <div class="icheck-primary">
                              <input type="checkbox" id="agreeTerms" name="terms" value="agree" required="required" <?=(isset($_POST['terms'])?'checked':'')?>>
                              <label for="agreeTerms" class="font-weight-normal">
                               I agree to the Terms & Conditions
                              </label>
                            </div>
                          </div>
                        </div>

                      </div>

                      <div class="modal-footer justify-content-end pl-md-5 pr-md-5">
                        <div class="col-12 col-md-6 offset-md-3">
                          <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnUserAdd">Create <i class="fas fa-external-link-alt ml-2"></i></button>
                          <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" onclick="javascript: window.location.href='./users';">Close</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
            <?php
          }else{
          ?>
            <div class="row mb-4">
              <div class="col-md-12">
                <?php if(isset($_SESSION['alert'])){echo $_SESSION['alert']; unset($_SESSION['alert']);}?>

                <div class="col-12 text-right mb-3 pr-0">
                  <form method="post" onsubmit="javascript: document.getElementById('loadx').classList.remove('fa-user-plus'); document.getElementById('loadx').classList.add('fa-spinner'); document.getElementById('loadx').classList.add('fa-spin'); document.getElementById('btnAddUser').setAttribute('disabled', true);">
                    <input type="hidden" name="addnew" id="addnew" value="ok">
                    <button type="submit" class="btn btn-primary rounded-0 h-45" name="btnAddUser" id="btnAddUser">
                      Create Account <i class="fas fa-user-plus ml-2" id="loadx"></i>
                    </button>
                  </form>
                </div>

                <div class="w-100 text-right mb-3">
                  <form method="post">
                    <div class="input-group">
                      <select name="status" id="status" class="custom-select rounded-0" required="required">
                        <option value="all" selected="selected">ALL USERS</option>
                        <option value="0" <?=((isset($_POST['status']) && (int)$_POST['status']==0)?'selected="selected"':'')?>>INACTIVE</option>
                        <option value="1" <?=((isset($_POST['status']) && (int)$_POST['status']==1)?'selected="selected"':'')?>>ACTIVE</option>
                        <option value="2" <?=((isset($_POST['status']) && (int)$_POST['status']==2)?'selected="selected"':'')?>>BANNED</option>
                        <option value="3" <?=((isset($_POST['status']) && (int)$_POST['status']==3)?'selected="selected"':'')?>>UNVERIFIED EMAIL</option>
                        <option value="4" <?=((isset($_POST['status']) && (int)$_POST['status']==4)?'selected="selected"':'')?>>UNVERIFIED SMS</option>
                        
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
                    <h3 class="card-title font-weight-bold">Clients Account</h3>

                    <div class="card-tools">
                      <button type="button" class="btn btn-info btn-sm mr-2" data-toggle="modal" data-target="#modal-bulk-email">
                        <i class="fa fa-envelope mr-1"></i>Bulk Email
                      </button>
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
                              <th width="2%">
                                <input type="checkbox" id="selectAll" onchange="toggleAllCheckboxes()">
                              </th>
                              <th>SN</th>
                              <th>USER</th>
                              <th class="text-left">EMAIL/PHONE</th>
                              <th class="text-left">COUNTRY</th>
                              <th class="text-right">BALANCE</th>
                              <!-- <th class="text-left">WALLET ID</th> -->
                              <th class="text-left">JOINED AT</th>
                              <th class="text-center">USE COT/TAX/ANT</th>
                              <th class="text-center">LOCK CRYPTO TRANSFER</th>
                              <th class="text-left">STATUS</th>
                              <th>&emsp;</th>
                            </tr>
                            </thead>
                            <tbody>
                              <?php 
                              $j=($offset+1);
                              if(isset($_POST['status']) && $_POST['status'] != 'all'){
                                $status=clean($_POST['status']);

                                if((int)$status === 3 ){
                                  $sqlt=$cons->query("SELECT users.*, (SELECT country FROM countries WHERE id=users.country) AS country, (SELECT rate FROM currencies WHERE currency_country=users.country) AS currate, (SELECT currency_code FROM currencies WHERE currency_country=users.country) AS curcode, (SELECT currency_symbol FROM currencies WHERE currency_country=users.country) AS cursymbol FROM users WHERE email_verified='0' ORDER BY fullname ASC LIMIT $offset, $reclimit");

                                  $sqln=$cons->query("SELECT * FROM users WHERE email_verified='0' ORDER BY id ASC");
                                  $totrec=$sqln->num_rows;
                                }
                                if((int)$status === 4 ){
                                  $sqlt=$cons->query("SELECT users.*, (SELECT country FROM countries WHERE id=users.country) AS country, (SELECT rate FROM currencies WHERE currency_country=users.country) AS currate, (SELECT currency_code FROM currencies WHERE currency_country=users.country) AS curcode, (SELECT currency_symbol FROM currencies WHERE currency_country=users.country) AS cursymbol FROM users WHERE sms_verified='0' ORDER BY fullname ASC LIMIT $offset, $reclimit");

                                  $sqln=$cons->query("SELECT * FROM users WHERE sms_verified='0' ORDER BY id ASC");
                                  $totrec=$sqln->num_rows;
                                }
                                else{
                                  $sqlt=$cons->query("SELECT users.*, (SELECT country FROM countries WHERE id=users.country) AS country, (SELECT rate FROM currencies WHERE currency_country=users.country) AS currate, (SELECT currency_code FROM currencies WHERE currency_country=users.country) AS curcode, (SELECT currency_symbol FROM currencies WHERE currency_country=users.country) AS cursymbol FROM users WHERE status='$status' ORDER BY fullname ASC LIMIT $offset, $reclimit");

                                  $sqln=$cons->query("SELECT * FROM users WHERE status='$status' ORDER BY id ASC");
                                  $totrec=$sqln->num_rows;
                                }
                              }
                              else{
                                $sqlt=$cons->query("SELECT users.*, (SELECT country FROM countries WHERE id=users.country) AS country, (SELECT rate FROM currencies WHERE currency_country=users.country) AS currate, (SELECT currency_code FROM currencies WHERE currency_country=users.country) AS curcode, (SELECT currency_symbol FROM currencies WHERE currency_country=users.country) AS cursymbol FROM users ORDER BY fullname ASC LIMIT $offset, $reclimit");

                                  $sqln=$cons->query("SELECT * FROM users ORDER BY id ASC");
                                  $totrec=$sqln->num_rows;
                              }
                              while($rot=$sqlt->fetch_object()){
                                $chked=''; $chkede='';

                                if((int)$rot->wire_transfer_codes == 1){
                                  $chked='checked';
                                }

                                if((int)$rot->crypto_transfer == 0){
                                  $chkede='checked';
                                }
                              ?>
                              <tr class="">
                                <td class="text-center" width="2%">
                                  <input type="checkbox" name="selected_users[]" value="<?=$rot->id?>" class="user-checkbox">
                                </td>
                                <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                                <td nowrap="nowrap">
                                  <strong>A/c Name:</strong> <?=upper(abbr($rot->fullname))?><br>
                                  <strong>A/c No.:</strong> <?=$rot->userid?>
                                </td>
                                <td class="text-left"><?=lower($rot->email).'<br><strong>Tel:</strong> '.$rot->phone?></td>
                                <td class="text-left"><?=upper($rot->country)?></td>
                                <td class="text-right"><?=number_format((float)$rot->balance,2).$rot->curcode?></td>
                                
                                <td class="text-left" nowrap="nowrap"><?=date('jS M, Y H:i:s', strtotime($rot->created_at))?></td>
                                <td class="text-center">
                                  <div class="icheck-primary">
                                    <input type="checkbox" name="ccodes[]" id="ccodes<?=$rot->id?>" <?=$chked?> onclick="javascript: useCodes('<?=md5($rot->id)?>', this.checked);">
                                    <label for="ccodes<?=$rot->id?>" class="font-weight-normal"></label>
                                  </div>
                                </td>
                                <td class="text-center">
                                  <div class="icheck-primary">
                                    <input type="checkbox" name="cyrptlock[]" id="cyrptlock<?=$rot->id?>" <?=$chkede?> onclick="javascript: lockCryptTransfer('<?=md5($rot->id)?>', this.checked);">
                                    <label for="cyrptlock<?=$rot->id?>" class="font-weight-normal"></label>
                                  </div>
                                </td>
                                <td class="text-left"><?php if((int)$rot->status === 1){echo '<span class="text-sm badge font-weight-normal badge-success">Active</span>';}elseif((int)$rot->status === 2){echo '<span class="badge badge-danger font-weight-normal text-sm">Banned</span>';}else{echo '<span class="badge badge-danger font-weight-normal text-sm">Inactive</span>';}?></td>


                                <td nowrap="nowrap" class="d-flex text-right justify-content-end">
                                  <form method="post">
                                    <input type="hidden" name="edit" id="edit" value="<?=md5($rot->id)?>">
                                    <button type="submit" class="btn btn-primary btn-sm rounded-0 mr-2 btnGetUserz" name="btnEditUser" id="btnGetUserz<?=$rot->id?>" value="<?=$rot->id?>">
                                      <i class="fa fa-edit"></i>
                                    </button>
                                  </form>

                                  <button type="button" class="btn btn-info btn-sm rounded-0 mr-2" onclick="javascript: document.getElementById('email_user_id').value='<?=$rot->id?>'; document.getElementById('email_user_name').value='<?=htmlspecialchars($rot->fullname)?>'; document.getElementById('email_user_email').value='<?=htmlspecialchars($rot->email)?>';" data-toggle="modal" data-target="#modal-email">
                                    <i class="fa fa-envelope"></i>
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
                          <a class="page-link" href="./users?pg=<?=($pg-2)?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                        </li>
                        <li class="page-item">
                          <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                        </li>
                        <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                          <a class="page-link" href="./users?pg=<?=$pg?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
                        </li>
                      </ul>
                    </div>

                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title font-weight-bold">Pending Transfers (International)</h3>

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
                    <div style="height: 425px; overflow: auto;">
                      <table id="tabxTable" class="table table-sm table-hover table-striped">
                      <thead>
                      <tr>
                        <th width="2%">SN</th>
                        <th>SENDER (USER)</th>
                        <th class="text-left">AMOUNT</th>
                        <th class="text-left">BENEFICIARY</th>
                        <th class="text-right">OTP CODE</th>
                        <th class="text-left">COT CODE</th>
                        <th class="text-center">TAX CODE</th>
                        <th class="text-left">ANT CODE</th>
                        <th>ACTION</th>
                      </tr>
                      </thead>
                      <tbody>
                        <?php
                          $sqlt2=$cons->query("SELECT wire_transfer.*, (SELECT fullname FROM users WHERE userid=wire_transfer.userid) AS fname, (SELECT currency_code FROM currencies WHERE id=wire_transfer.currency) AS curcode, (SELECT currency_symbol FROM currencies WHERE id=wire_transfer.currency) AS cursymbol FROM wire_transfer WHERE status='0' ORDER BY id DESC LIMIT $offset, $reclimit");

                            $sqln2=$cons->query("SELECT * FROM wire_transfer WHERE status='0' ORDER BY id ASC");
                            $totrec2=$sqln2->num_rows;
                            $jn=($offset + 1);

                            while($rot2=$sqlt2->fetch_object()){
                              $chked='';

                              ?>
                              <tr class="">
                                <td class="text-right" width="2%" nowrap="nowrap"><?=$jn?>.</td>
                                <td nowrap="nowrap">
                                  <strong>Name:</strong> <?=upper(abbr($rot2->fname))?><br>
                                  <strong>A/c No.:</strong> <?=$rot2->userid?>
                                </td>
                                <td class="text-right"><?=number_format((float)$rot2->amount,2).$rot2->curcode?></td>
                                <td nowrap="nowrap">
                                  <strong>Name:</strong> <?=upper(abbr($rot2->recipient_acctname))?><br>
                                  <strong>Bank:</strong> <?=upper($rot2->recipient_bank)?><br>
                                  <strong>A/c No.:</strong> <?=$rot2->recipient_acctno?>
                                </td>
                                <td class="text-center"><?=$rot2->otp_code?></td>
                                <td class="text-center"><?=$rot2->cot_code?></td>
                                <td class="text-center"><?=$rot2->tax_code?></td>
                                <td class="text-center"><?=$rot2->ant_code?></td>

                                <td nowrap="nowrap" class="d-flex text-right justify-content-end">
                                  <button type="submit" class="btn btn-primary btn-sm rounded-0 mr-2 btnSendCode" name="btnSendCode[]" id="btnSendCode<?=md5($rot2->id)?>" value="<?=md5($rot2->id)?>" data-otp="<?=$rot2->otp_code?>" data-cot="<?=$rot2->cot_code?>" data-tax="<?=$rot2->tax_code?>" data-ant="<?=$rot2->ant_code?>">
                                    <i class="fa fa-envelope"></i>
                                  </button>

                                  <button type="button" class="btn btn-danger btn-sm rounded-0" onclick="javascript: document.getElementById('ref5').value='<?=md5($rot2->id)?>';" data-toggle="modal" data-target="#modal-remove-wire">
                                    <i class="fa fa-times"></i>
                                  </button>
                                </td>
                              </tr>
                              <?php 
                              $jn++; 
                            }?>
                      </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          <?php 
          }
          ?>
        </div>
      </section>



      <div class="modal fade" id="modal-remove">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post">
              <div class="modal-header">
                <h4 class="modal-title">Remove Account</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-xl">
                  ARE YOU SURE YOU WANT TO REMOVE USER ACCOUNT?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref2" id="ref2">
                <button type="button" class="btn btn-primary rounded-0 pl-5 pr-5" data-dismiss="modal">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemoveUser">YES</button>
              </div>
            </form>
          </div>
        </div>
      </div>


      <div class="modal fade" id="modal-remove-wire">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post">
              <div class="modal-header">
                <h4 class="modal-title">Delete Wire Transfer Transaction</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-xl">
                  ARE YOU SURE YOU WANT TO DELETE THIS WIRE TRANSFER TRANSACTION?<br>
                  <small class="text-muted">This action cannot be undone.</small>
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref5" id="ref5">
                <button type="button" class="btn btn-primary rounded-0 pl-5 pr-5" data-dismiss="modal">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemoveWireTransfer">YES, DELETE</button>
              </div>
            </form>
          </div>
        </div>
      </div>


      <div class="modal fade" id="modal-sendcode" data-backdrop="static" data-keyboard="true" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <!-- <form method="post"> -->
              <div class="modal-header">
                <h4 class="modal-title">Transfer Codes</h4>
                <button type="button" class="close btnCloseSend" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="col-12">
                    <!-- <form method="post" action="./users" id="form-otp" name="form-otp"> -->
                      <div class="form-group">
                        <label>OTP Code</label>
                        <div class="input-group">
                          <input type="text" name="sendotp" id="sendotp" class="form-control rounded-0 h-45">
                          <span class="input-group-append">
                            <button type="submit" name="btnSendOtp" id="btnSendOtp" class="btn btn-primary rounded-0 h-45">
                              Send OTP
                            </button>
                          </span>
                        </div>
                      </div>
                    <!-- </form> -->
                  </div>
                </div>

                <div class="row">
                  <div class="col-12">
                    <!-- <form method="post" action="./users" id="form-cot" name="form-cot"> -->
                      <div class="form-group">
                        <label>CoT Code</label>
                        <div class="input-group">
                          <input type="text" name="sendcot" id="sendcot" class="form-control rounded-0 h-45">
                          <span class="input-group-append">
                            <button type="submit" name="btnSendCot" id="btnSendCot" class="btn btn-primary rounded-0 h-45">
                              Send CoT
                            </button>
                          </span>
                        </div>
                      </div>
                    <!-- </form> -->
                  </div>
                </div>

                <div class="row">
                  <div class="col-12">
                    <!-- <form method="post" action="./users" id="form-tax" name="form-tax"> -->
                      <div class="form-group">
                        <label>Tax Code</label>
                        <div class="input-group">
                          <input type="text" name="sendtax" id="sendtax" class="form-control rounded-0 h-45">
                          <span class="input-group-append">
                            <button type="submit" name="btnSendTax" id="btnSendTax" class="btn btn-primary rounded-0 h-45">
                              Send Tax
                            </button>
                          </span>
                        </div>
                      </div>
                    <!-- </form> -->
                  </div>
                </div>

                <div class="row">
                  <div class="col-12">
                    <!-- <form method="post" action="./users" id="form-ant" name="form-ant"> -->
                      <div class="form-group">
                        <label>Ant Code</label>
                        <div class="input-group">
                          <input type="text" name="sendant" id="sendant" class="form-control rounded-0 h-45">
                          <span class="input-group-append">
                            <button type="submit" name="btnSendAnt" id="btnSendAnt" class="btn btn-primary rounded-0 h-45">
                              Send Ant
                            </button>
                          </span>
                        </div>
                      </div>
                    <!-- </form> -->
                  </div>
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="refu" id="refu">
                <button type="button" class="btn btn-success rounded-0 pl-5 pr-5 h-45" id="btnGenerateAll">
                  <i class="fas fa-key mr-2"></i>Generate All Codes
                </button>
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5 h-45 btnCloseSend">CLOSE</button>
              </div>
            <!-- </form> -->
          </div>
        </div>
      </div>


<script type="text/javascript">

  // Function to generate a 6-digit random code
  function generateCode(){
    return Math.floor(100000 + Math.random() * 900000).toString();
  }

  $(document).on('click', 'button.btnSendCode', function(evt){
    evt.preventDefault();
    $('#refu').val($(this).val());
    // Auto-generate codes if not provided in data attributes
    var otp = $(this).data('otp') || generateCode();
    var cot = $(this).data('cot') || generateCode();
    var tax = $(this).data('tax') || generateCode();
    var ant = $(this).data('ant') || generateCode();
    
    $('#sendotp').val(otp);
    $('#sendcot').val(cot);
    $('#sendtax').val(tax);
    $('#sendant').val(ant);

    $('#modal-sendcode').modal('toggle');
  });

  $(document).on('click', 'button.btnCloseSend', function(){
    $('#refu').val('');
    $('#sendotp').val('');
    $('#sendcot').val('');
    $('#sendtax').val('');
    $('#sendant').val('');

    $('#btnSendOtp').attr('disabled', false);
    $('#btnSendCot').attr('disabled', false);
    $('#btnSendTax').attr('disabled', false);
    $('#btnSendAnt').attr('disabled', false);

    $('#modal-sendcode').modal('toggle');
  });

  // Generate all codes button
  $('#btnGenerateAll').click(function(){
    $('#sendotp').val(generateCode());
    $('#sendcot').val(generateCode());
    $('#sendtax').val(generateCode());
    $('#sendant').val(generateCode());
  });

  $('#btnSendOtp').click(function(){
    var htm=$('#btnSendOtp').html();
    var uid=$('#refu').val();
    var otp=$('#sendotp').val();
    
    // Auto-generate if empty
    if(!otp || otp.trim() === ''){
      otp = generateCode();
      $('#sendotp').val(otp);
    }

    $.ajax({
      url: 'send-codes.php',
      type: 'POST', 
      dataType: 'json',
      data: {'uid': uid, 'otp': otp, 'type': 'sendOtp'},
      beforeSend: function(){
        $('#btnSendOtp').html('Sending...<i class="fas fa-spinner fa-spin"></i>').attr('disabled', true);
      },
      success: function(res){ 
        if(res.success){
          $('#btnSendOtp').html(htm).attr('disabled', false);
          alert('OTP Code sent successfully! Code: ' + otp);
          //toastr.success('OTP Code sent successfully!');
        }
        else{
          $('#btnSendOtp').html(htm).attr('disabled', false);
          alert('Unable to send OTP Code!');
          //toastr.error('Unable to send OTP Code!');
        }
      }
    });

  });

  $('#btnSendCot').click(function(){
    var htm=$('#btnSendCot').html();
    var uid=$('#refu').val();
    var cot=$('#sendcot').val();
    
    // Auto-generate if empty
    if(!cot || cot.trim() === ''){
      cot = generateCode();
      $('#sendcot').val(cot);
    }

    $.ajax({
      url: 'send-codes.php',
      type: 'POST', 
      dataType: 'json',
      data: {'uid': uid, 'cot': cot, 'type': 'sendCot'},
      beforeSend: function(){
        $('#btnSendCot').html('Sending...<i class="fas fa-spinner fa-spin"></i>').attr('disabled', true);
      },
      success: function(res){ 
        $('#btnSendCot').html(htm).attr('disabled', false);

        if(res.success){
          $('#btnSendCot').html(htm).attr('disabled', false);
          alert('COT Code sent successfully! Code: ' + cot);
        }
        else{
          $('#btnSendCot').html(htm).attr('disabled', false);
          alert('Unable to send COT Code!');
        }
      }
    });

  });


  $('#btnSendTax').click(function(){
    var htm=$('#btnSendTax').html();
    var uid=$('#refu').val();
    var tax=$('#sendtax').val();
    
    // Auto-generate if empty
    if(!tax || tax.trim() === ''){
      tax = generateCode();
      $('#sendtax').val(tax);
    }

    $.ajax({
      url: 'send-codes.php',
      type: 'POST', 
      dataType: 'json',
      data: {'uid': uid, 'tax': tax, 'type': 'sendTax'},
      beforeSend: function(){
        $('#btnSendTax').html('Sending...<i class="fas fa-spinner fa-spin"></i>').attr('disabled', true);
      },
      success: function(res){
        if(res.success){
          $('#btnSendTax').html(htm).attr('disabled', false);
          alert('Tax Code sent successfully! Code: ' + tax);
        }
        else{
          $('#btnSendTax').html(htm).attr('disabled', false);
          alert('Unable to send Tax Code!');
        }
      }
    });

  });


  $('#btnSendAnt').click(function(){
    var htm=$('#btnSendAnt').html();
    var uid=$('#refu').val();
    var ant=$('#sendant').val();
    
    // Auto-generate if empty
    if(!ant || ant.trim() === ''){
      ant = generateCode();
      $('#sendant').val(ant);
    }

    $.ajax({
      url: 'send-codes.php',
      type: 'POST', 
      dataType: 'json',
      data: {'uid': uid, 'ant': ant, 'type': 'sendAnt'},
      beforeSend: function(){
        $('#btnSendAnt').html('Sending...<i class="fas fa-spinner fa-spin"></i>').attr('disabled', true);
      },
      success: function(res){
        if(res.success){
          $('#btnSendAnt').html(htm).attr('disabled', false);
          alert('Ant Code sent successfully! Code: ' + ant);
        }
        else{
          $('#btnSendAnt').html(htm).attr('disabled', false);
          alert('Unable to send Ant Code!');
        }
      }
    });
  });




    $('#country').change(function(evt){
      $('#errstate').html('');
      $('#stateg').empty();
      var country = $('#country').val();

      $.ajax({
        url: 'get-state-cities.php?ref='+country+'&type=getStates',
        type: 'GET',
        dataType: 'html',
        beforeSend: function(){
          $('#errstate').html('Loading...<i class="fas fa-spinner fa-spin"></i>');
        },
        success: function(res){ 
          $('#errstate').html('');
          $(res).appendTo('#stateg');
        }
      });
    });

    $('#stateg').change(function(evt){
      $('#errcity').html('');
      $('#cityg').empty();
      var country = $('#country').val();
      var statex = $('#stateg').val();

      $.ajax({
        url: 'get-state-cities.php?ref='+country+'&state='+statex+'&type=getCities',
        type: 'GET',
        dataType: 'html',
        beforeSend: function(){
          $('#errcity').html('Loading...<i class="fas fa-spinner fa-spin"></i>');
        },
        success: function(res){ 
          $('#errcity').html('');
          $(res).appendTo('#cityg');
        }
      });
    });


    function useCodes(user, valx){
      if(valx){
        var vax = '1';
      }
      else{
        var vax = '0';
      }

      $.ajax({
        url: 'use-codes.php?ref='+user+'&ccode='+vax,
        type: 'GET',
        dataType: 'html',
        success: function(res){ 
          notify('success', 'UPDATE SUCCESSFULLY!');
        }
      });
    }

    

    function lockCryptTransfer(user, valx){
      if(valx){
        var vax = '0';
      }
      else{
        var vax = '1';
      }

      $.ajax({
        url: 'cryptTransferStatus.php?ref='+user+'&ccode='+vax,
        type: 'GET',
        dataType: 'html',
        success: function(res){ 
          notify('success', 'UPDATE SUCCESSFULLY!');
        }
      });
    }

    // Toggle all checkboxes
    function toggleAllCheckboxes() {
      var selectAll = document.getElementById('selectAll');
      var checkboxes = document.querySelectorAll('.user-checkbox');
      
      for (var i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = selectAll.checked;
      }
      updateSelectedCount();
    }

    // Update selected count
    function updateSelectedCount() {
      var checkboxes = document.querySelectorAll('.user-checkbox');
      var selectedCount = 0;
      
      for (var i = 0; i < checkboxes.length; i++) {
        if (checkboxes[i].checked) {
          selectedCount++;
        }
      }
      
      var countElement = document.getElementById('selectedCount');
      if (countElement) {
        countElement.textContent = selectedCount;
      }
    }

    // Update select all checkbox when individual checkboxes change
    document.addEventListener('DOMContentLoaded', function() {
      var selectAll = document.getElementById('selectAll');
      var checkboxes = document.querySelectorAll('.user-checkbox');
      
      for (var i = 0; i < checkboxes.length; i++) {
        checkboxes[i].addEventListener('change', function() {
          var allChecked = true;
          for (var j = 0; j < checkboxes.length; j++) {
            if (!checkboxes[j].checked) {
              allChecked = false;
              break;
            }
          }
          selectAll.checked = allChecked;
          updateSelectedCount();
        });
      }
    });
</script>

<!-- Email Modal -->
<div class="modal fade" id="modal-email">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">
          <i class="fa fa-envelope mr-2"></i>Send Email to User
        </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST">
        <div class="modal-body">
          <input type="hidden" id="email_user_id" name="email_user_id" value="">
          
          <div class="form-group">
            <label for="email_user_name">Recipient Name:</label>
            <input type="text" class="form-control" id="email_user_name" name="email_user_name" readonly>
          </div>
          
          <div class="form-group">
            <label for="email_user_email">Recipient Email:</label>
            <input type="email" class="form-control" id="email_user_email" name="email_user_email" readonly>
          </div>
          
          <div class="form-group">
            <label for="email_subject">Subject:</label>
            <input type="text" class="form-control" id="email_subject" name="email_subject" placeholder="Enter email subject" required>
          </div>
          
          <div class="form-group">
            <label for="email_message">Message:</label>
            <textarea class="form-control" id="email_message" name="email_message" rows="8" placeholder="Enter your message here..." required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">
            <i class="fa fa-times mr-1"></i>Cancel
          </button>
          <button type="submit" class="btn btn-primary" name="btnSendEmail">
            <i class="fa fa-paper-plane mr-1"></i>Send Email
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Bulk Email Modal -->
<div class="modal fade" id="modal-bulk-email">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">
          <i class="fa fa-envelope mr-2"></i>Send Bulk Email to Users
        </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST" id="bulkEmailForm">
        <div class="modal-body">
          <div class="alert alert-info">
            <i class="fa fa-info-circle mr-2"></i>
            Select users from the table below and compose your message. The email will be sent to all selected users.
            <br><strong>Selected users: <span id="selectedCount">0</span></strong>
          </div>
          
          <div class="form-group">
            <label for="bulk_email_subject">Subject:</label>
            <input type="text" class="form-control" id="bulk_email_subject" name="bulk_email_subject" placeholder="Enter email subject" required>
          </div>
          
          <div class="form-group">
            <label for="bulk_email_message">Message:</label>
            <textarea class="form-control" id="bulk_email_message" name="bulk_email_message" rows="8" placeholder="Enter your message here..." required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">
            <i class="fa fa-times mr-1"></i>Cancel
          </button>
          <button type="submit" class="btn btn-primary" name="btnBulkEmail">
            <i class="fa fa-paper-plane mr-1"></i>Send Bulk Email
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
