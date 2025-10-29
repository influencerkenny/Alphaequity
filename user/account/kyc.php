<?php 
$res=array();
  if(isset($_POST['btnKYC'])){
    ////////////////SEND OTP CODE TO EMAIL ADDRESS 
    $others='';
    $means = clean($_POST['means']);
    $idno = clean($_POST['idno']);
    if(isset($_POST['others']) && $_POST['means'] == 'OTHERS'){
      $others = upper(clean($_POST['others']));
      $means=$others;
    }

    $datetime=date('Y-m-d H:i:s');
    $front=clean($_FILES['frontview']['name']);
    $back=clean($_FILES['backview']['name']);

    if(!empty($front) && !empty($back)){
      $ext1=pathinfo(clean($_FILES['frontview']['name']), PATHINFO_EXTENSION);
      $ext2=pathinfo(clean($_FILES['backview']['name']), PATHINFO_EXTENSION);

      if(lower($ext1) != 'jpg' && lower($ext1) != 'png' && lower($ext2) != 'jpg' && lower($ext2) != 'png'){
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fas fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Invalid IDCard Front View / Back View!
                           </div>';
        $res['status']='error';
        $res['message']='Invalid IDCard Front View / Back View';
        $_SESSION['msg']=$res;
        ?>
        <form method="post" id="step3form">
          <input type="hidden" name="means"  value="<?=$means?>">
          <input type="hidden" name="others"  value="<?=$others?>">
          <input type="hidden" name="idno"  value="<?=$idno?>">
        </form>
        <script>
          document.getElementById("step3form").submit();
        </script>
        <?php
        die();
      }
      else{
        $fpath1 = $rowu->id.'_frontview.'.$ext1;
        $fpath2 = $rowu->id.'_backview.'.$ext2;

        if(!move_uploaded_file($_FILES['frontview']['tmp_name'], '../assets/img/kyc/'.$fpath1)){
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fas fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Front-View of Identity Card Image could not be uploaded!
                             </div>';
          $res['status']='error';
          $res['message']='Front-View of Identity Card Image could not be uploaded!';

          $_SESSION['msg']=$res;
          ?>
          <form method="post" id="step3form">
            <input type="hidden" name="means"  value="<?=$means?>">
            <input type="hidden" name="others"  value="<?=$others?>">
            <input type="hidden" name="idno"  value="<?=$idno?>">
          </form>
          <script>
            document.getElementById("step3form").submit();
          </script>
          <?php
          die();
        }
        elseif(!move_uploaded_file($_FILES['backview']['tmp_name'], '../assets/img/kyc/'.$fpath2)){
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fas fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Back-View of Identity Card Image could not be uploaded!
                             </div>';
          $res['status']='error';
          $res['message']='Back-View of Identity Card Image could not be uploaded!';

          $_SESSION['msg']=$res;
          ?>
          <form method="post" id="step3form">
            <input type="hidden" name="means"  value="<?=$means?>">
            <input type="hidden" name="others"  value="<?=$others?>">
            <input type="hidden" name="idno"  value="<?=$idno?>">
          </form>
          <script>
            document.getElementById("step3form").submit();
          </script>
          <?php
          die();
        }
        else{
          $sw=$cons->query("SELECT * FROM kyc WHERE userid='$rowu->userid'");
          $ros=$sw->fetch_object();
          if($sw->num_rows > 0){
            $_SESSION['alert']='<div class="alert alert-info">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fas fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> You have already uploaded your KYC!
                               </div>';
            $res['status']='info';
            $res['message']='You have already uploaded your KYC!';

            $_SESSION['msg']=$res;
            ?>
            <script>
              window.location.href='./kyc';
            </script>
            <?php
            die();
          }
          else{
            $sqw=$cons->query("INSERT INTO kyc SET 
              userid='$rowu->userid', 
              identity_means='$means', 
              identity_no='$idno', 
              front_card='$fpath1', 
              back_card='$fpath2', 
              created_at=NOW() 
            ");

            if($sqw){
              ///////////////////USER LOGS
              $browse=$browser['name'].' Version: '.$browser['version'];
              $os=upper($browser['platform'].' OS');

              $ip=$_SERVER['REMOTE_ADDR'];
              if(!empty($geoplugin)){
                $city=$geoplugin['geoplugin_city'];
                $country=$geoplugin['geoplugin_countryName'];
                $countrycode=$geoplugin['geoplugin_countryCode'];
                $lat=$geoplugin['geoplugin_latitude'];
                $long=$geoplugin['geoplugin_longitude'];
              }
              else{
                $city='';
                $country='';
                $countrycode='';
                $lat='';
                $long='';
              }


              $sqa=$cons->query("INSERT INTO users_logs SET 
                userid='$rowu->userid',
                user_ip='$ip',
                city='$city',
                country='$country',
                country_code='$countrycode',
                latitude='$lat',
                longitude='$long',
                browser_agent='$browse',
                os='$os',
                activity_description='UPLOADED KYC',
                created_at=NOW()
              ");


              $subject = 'KYC Submitted';
              $detail = 'Hi '.explode(' ', sentence($rowu->fullname))[1].', 
                        <p>
                          Your KYC has been received successfully and undergoing validation. You will be notify upon completion.
                        </p>
                        <p>
                          NOTE: If you did NOT perform this action, we strongly advised that you reachout to our customercare at '.$sitemail.' immediately.
                        </p>
                        Thank you for using '.$sitetitle.'!';

              $sqa=$cons->query("INSERT INTO notifications SET 
                userid='$rowu->userid',
                subject='$subject',
                description='$detail',
                note_type='4',
                created_at=NOW(), 
                status='0'
              ");



              //////SEND EMAIL/SMS ALERT//////////////////////////////////////////////
              if((int)$email_note == 1){
                ////////////send email to reciever
                  
                $subject = "KYC Uploaded | ".$sitetitle;
                $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                            <head>
                                <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                                <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                                <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                            </head>

                            <body>
                            <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                            <strong><h2><u>KYC Uploaded</u></h2></strong><br />
                            <small style="font-size: 16px;">Hi '.abbr($rowu->fullname).', <br><br>Your KYC has been received successfully and undergoing validation. You will be notify upon completion. </small><br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';


                if(!empty($rof->email) && !is_null($rowu->email)){
                  if(sendMail($subject, $body, $rowu->email)){}
                }
              }

              //////////////END OF EMAIL NOTIFICATION/////////////////////////////

              //////////SMS NOTIFICATION HERE//////////////////////////////////////
              if((int)$sms_note == 1){


              }
              //////////////////////////////////////////////////////////////////////

              $_SESSION['alert']='<div class="alert alert-success">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fas fa-times"></i></button>
                                    <i class="fas fa-check mr-3 mb-1"></i> Your KYC has been uploaded successfully and awaiting approval!
                                 </div>';
              $res['status']='success';
              $res['message']='Your KYC has been uploaded successfully and awaiting approval!';

              $_SESSION['msg']=$res;

              ?>
              <script>
                window.location.href='./kyc?success';
              </script>
              <?php
              die();
            }
            else{
              $_SESSION['alert']='<div class="alert alert-danger">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fas fa-times"></i></button>
                                    <i class="fas fa-info-circle mr-3 mb-1"></i> Your KYC could not be uploaded!
                                 </div>';
              $res['status']='error';
              $res['message']='Your KYC could not be uploaded';

              $_SESSION['msg']=$res;
              ?>
              <script>
                window.location.href='./kyc';
              </script>
              <?php
              die();
            }
          }
        }
      }
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fas fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Front-View or/and Back-View of Identity Card could not be uploaded!
                         </div>';
      $res['status']='error';
      $res['message']='Front-View or/and Back-View of Identity Card could not be uploaded!';

      $_SESSION['msg']=$res;
      ?>
      <form method="post" id="step3form">
        <input type="hidden" name="means"  value="<?=$means?>">
        <input type="hidden" name="others"  value="<?=$others?>">
        <input type="hidden" name="idno"  value="<?=$idno?>">
      </form>
      <script>
        document.getElementById("step3form").submit();
      </script>
      <?php
      die();
    }
  }





  if(isset($_REQUEST['success'])){
      $table='<div class="text-center pb-3 pt-3 text-success h4">
                <i class="ion ion-ios-checkmark-outline text-success" style="font-size: 65px;"></i><br>
                Your KYC Uploaded Successful!
              </div>
              <div class="text-secondary border-bottom pb-3 text-center">
                Your KYC has been received and it is undergoing verification and validation. You will be notify upon completion. 
              </div>';
      ?>
        <div class="content-header">
          <div class="container-fluid">
            <div class="row mb-2">
              <div class="col-sm-6">
                <h1 class="m-0">KYC Uploaded Successfully</h1>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item"><a href="./">Home</a></li>
                  <li class="breadcrumb-item active">KYC</li>
                </ol>
              </div>
            </div>
          </div>
        </div>

        <section class="content">
          <div class="container-fluid">

            <div class="row">
              <div class="col-md-12">
                <?php if(isset($_SESSION['alert'])){
                  echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
                  unset($_SESSION['alert']); 
                  unset($_SESSION['msg']); 
                }
                ?>

                <div class="card">
                  <div class="col-12 col-md-4 offset-md-4">
                    <div class="form-group">
                      <div class="row">
                        <div class="col-12 col-md-12">

                          <?=$table?>

                          <div class="row mt-3">
                            <div class="col-md-12 col-12 mb-3">
                              <a href="./" class="btn btn-danger w-100 rounded-0">Close</a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
      <?php
  }
  else{
    ?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3 class="m-0">Know Your Customer (KYC) </h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">KYC</li>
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
                <div class="card">
                  <!-- <div class="card-header">
                    <h3 class="card-title font-weight-bold"><i class="ion ion-checkmark-circled nav-icon"></i> KYC</h3>

                    <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                      </button>
                      <button type="button" class="btn btn-tool" data-card-widget="maximize" data-role="button">
                        <i class="fas fa-expand"></i>
                      </button>
                    </div>
                  </div> -->

                  <div class="card-body">
                    <div class="col-12 col-md-6 offset-md-3">
                      <div class="card-body">
                        <?php if(isset($_SESSION['alert'])){
                          echo upper($_SESSION['alert']);  
                          echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
                          unset($_SESSION['alert']); 
                          unset($_SESSION['msg']); 
                        }

                        if((int)$rowu->kyc_status > 0){
                          ?>
                          <div class="text-center pb-3 pt-3 text-success h3">
                            <i class="fa fa-check-circle text-success mb-4" style="font-size: 65px;"></i><br>
                            You have already completed your <br><strong>Know Your Customer (KYC)</strong>!
                          </div>
                          <?php
                        }
                        else{
                          ?>
                          <form method="post" enctype="multipart/form-data">
                            <div class="row">
                              <div class="form-group col-md-6">
                                <label class="text-uppercase">Means of Identity</label>
                                <select name="means" id="means" class="custom-select rounded-0" required="required" onchange="javascript: 
                                    if(this.value === 'OTHERS'){
                                      document.getElementById('others').value=''; 
                                      document.getElementById('othersDiv').classList.remove('d-none');
                                      document.getElementById('others').setAttribute('required', true); 
                                      document.getElementById('others').focus();
                                    }else{
                                      document.getElementById('others').value=''; 
                                      document.getElementById('othersDiv').classList.add('d-none');
                                      document.getElementById('others').removeAttribute('required');
                                    }">
                                  <option value="" selected="selected">Select</option>
                                  <option value="INTERNATIONAL PASSPORT" <?=((isset($_POST['means']) && $_POST['means']=='INTERNATIONAL PASSPORT')?'selected="selected"':'')?>>INTERNATIONAL PASSPORT</option>
                                  <option value="NATIONAL IDENTITY CARD" <?=((isset($_POST['means']) && $_POST['means']=='NATIONAL IDENTITY CARD')?'selected="selected"':'')?>>NATIONAL IDENTITY CARD</option>
                                  <option value="DRIVER LICENSE" <?=((isset($_POST['means']) && $_POST['means']=='DRIVER LICENSE')?'selected="selected"':'')?>>DRIVER LICENSE</option>
                                  <option value="PERMANENT VOTER CARD" <?=((isset($_POST['means']) && $_POST['means']=='PERMANENT VOTER CARD')?'selected="selected"':'')?>>PERMANENT VOTER CARD</option>
                                  <option value="GOVERNMENT APPROVED IDCARD" <?=((isset($_POST['means']) && $_POST['means']=='GOVERNMENT APPROVED IDCARD')?'selected="selected"':'')?>>GOVERNMENT APPROVED IDCARD</option>
                                  <option value="APPROVED STAFF IDCARD" <?=((isset($_POST['means']) && $_POST['means']=='APPROVED STAFF IDCARD')?'selected="selected"':'')?>>APPROVED STAFF IDCARD</option>
                                  <option value="OTHERS" <?=((isset($_POST['means']) && $_POST['means']=='OTHERS')?'selected="selected"':'')?>>OTHERS</option>
                                </select>

                              </div>

                              <div class="form-group col-md-6">
                                <label>IDENTITY NUMBER</label>
                                <input type="text" name="idno" id="idno" class="form-control rounded-0" value="<?=(isset($_POST['idno'])?$_POST['idno']:'')?>" placeholder="IDENTITY NUMBER" required="required">
                              </div>

                              <div class="form-group col-md-12 mb-3 d-none" id="othersDiv">
                                <label>SPECIFY</label>
                                <input type="text" name="others" id="others" class="form-control rounded-0" value="<?=(isset($_POST['others'])?$_POST['others']:'')?>" placeholder="SPECIFY MEANS OF IDCARD">
                              </div>

                              <div class="form-group col-md-6">
                                <label>FRONT VIEW OF YOUR CARD</label>
                                <input type="file" name="frontview" id="frontview" class="form-control rounded-0" placeholder="SELECT" required="required">
                                <div class="w-100 justify-content-center align-items-center mt-2 d-none" id="frontend">
                                  <canvas id="frontcard" class="w-100 card-img shadow-sm rounded bg-transparent h-100"></canvas>
                                </div>
                              </div>

                              <div class="form-group col-md-6">
                                <label>BACK VIEW OF YOUR CARD</label>
                                <input type="file" name="backview" id="backview" class="form-control rounded-0" placeholder="SELECT" required="required">
                                <div class="w-100 justify-content-center align-items-center mt-2 d-none" id="backend">
                                  <canvas id="backcard" class="w-100 card-img shadow-sm rounded bg-transparent h-100"></canvas>
                                </div>
                              </div>

                              <div class="form-group col-12 mt-3 pt-3 border-top d-flex d-flex-column">
                                  <button onclick="javascript: window.location.href='./';" class="btn btn-danger rounded-0 w-100 text-lg">
                                    Close
                                  </button>
                                <button type="submit" class="btn btn-info w-100 rounded-0" name="btnKYC">
                                  SUBMIT KYC <i class="ion ion-person-stalker ml-4"></i>
                                </button>

                                
                              </div>
                            </div>
                          </form>
                          <?php 
                        }
                        ?>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

        </div>
      </section>



      <script type="text/javascript">
        //////////FRONT VIEW
        $('#frontview').change(function(){
          $('#frontend').removeClass('d-none');
          
          var canvas = document.getElementById("frontcard");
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
            };
        
            reader.readAsDataURL(this.files[0]);
          }
        });


        //////////BACK VIEW
        $('#backview').change(function(){
          $('#backend').removeClass('d-none');
          
          var canvas = document.getElementById("backcard");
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
            };
        
            reader.readAsDataURL(this.files[0]);
          }
        });
      </script>

    <?php 
  }
?>

