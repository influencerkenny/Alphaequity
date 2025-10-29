<?php 
$res=array();

  if(isset($_POST['btnSaveSettings'])){
    $sitename=clean($_POST['sitetitle']);
    $currency=clean($_POST['sitecurrency']);
    $keywords=clean($_POST['metakeyword']);
    $metadesc=clean($_POST['metadesc']);

    if(isset($_POST['issms'])){
      $issms=1;
    }
    else{
      $issms=0;
    }

    if(isset($_POST['isemail'])){
      $isemail=1;
    }
    else{
      $isemail=0;
    }

    $sq=$cons->query("SELECT * FROM general_settings");
    if($sq->num_rows == 0){
      if(empty($_FILES['dark-logo']['name']) || empty($_FILES['light-logo']['name']) || empty($_FILES['favicon-logo']['name'])){
        $_SESSION['alert']='<div class="alert alert-info">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> All Logos are required!
                           </div>';
        $res['status']='error';
        $res['message']='ALL LOGOS ARE REQUIRED!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./general-settings";</script>');
      }
      else{
        $ext1=pathinfo(clean($_FILES['dark-logo']['name']), PATHINFO_EXTENSION);
        $ext2=pathinfo(clean($_FILES['light-logo']['name']), PATHINFO_EXTENSION);
        $ext3=pathinfo(clean($_FILES['favicon-logo']['name']), PATHINFO_EXTENSION);

        if(lower($ext1) != 'jpg' && lower($ext1) != 'png'){
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Invalid Dark Logo Image!
                             </div>';
          $res['status']='error';
          $res['message']='INVALID DARK LOGO IMAGE!';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./general-settings";</script>');
        }
        elseif(lower($ext2) != 'jpg' && lower($ext2) != 'png'){
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Invalid Light Logo Image!
                             </div>';
          $res['status']='error';
          $res['message']='INVALID LIGHT LOGO IMAGE!';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./general-settings";</script>');
        }
        elseif(lower($ext3) != 'jpg' && lower($ext3) != 'png'){
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Invalid Favicon Image!
                             </div>';
          $res['status']='error';
          $res['message']='INVALID FAVICON IMAGE!';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./general-settings";</script>');
        }
        else{
          $fpath1 = 'dark_logo.'.$ext1;
          $fpath2 = 'light_logo.'.$ext2;
          $fpath3 = 'favicon.'.$ext3;

          if(!move_uploaded_file($_FILES['dark-logo']['tmp_name'], '../assets/img/'.$fpath1)){
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> Dark Logo could not be uploaded!
                               </div>';
            $res['status']='error';
            $res['message']='DARK LOGO COULD NOT BE UPLOADED!';

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./general-settings";</script>');
          }
          elseif(!move_uploaded_file($_FILES['light-logo']['tmp_name'], '../assets/img/'.$fpath2)){
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> Light Logo could not be uploaded!
                               </div>';
            $res['status']='error';
            $res['message']='LIGHT LOGO COULD NOT BE UPLOADED!';

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./general-settings";</script>');
          }
          elseif(!move_uploaded_file($_FILES['favicon-logo']['tmp_name'], '../assets/img/'.$fpath3)){
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> Favicon Logo could not be uploaded!
                               </div>';
            $res['status']='error';
            $res['message']='FAVICON COULD NOT BE UPLOADED!';

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./general-settings";</script>');
          }
          else{
            $sqw=$cons->query("INSERT INTO general_settings SET 
              id='1', 
              sitename='$sitename', 
              currency='$currency', 
              sms_notification='$issms', 
              email_notification='$isemail', 
              dark_logo='$fpath1', 
              light_logo='$fpath2', 
              favicon='$fpath3', 
              meta_keywords='$keywords', 
              meta_description='$metadesc', 
              created_at=NOW()
            ");

            if($sqw){
              /////////////////NOTIFICATION MESSAGE
              $subject='Site Settings';
              $msgbox='<strong><h2><u>Site Settings</u></h2></strong><br />
                          <small style="font-size: 16px;">Site Settings has been modified successfully by $username</small>';

              $sqa=$cons->query("INSERT INTO notifications SET 
                userid='1',
                subject='$subject',
                description='$msgbox',
                note_type='4',
                created_at=NOW(), 
                status='0'
              ");


              $_SESSION['alert']='<div class="alert alert-success">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-check mr-3 mb-1"></i> Site Settings has been saved successfully!
                                 </div>';
              $res['status']='success';
              $res['message']='SITE SETTINGS HAS BEEN SAVED SUCCESSFULLY!';

              $_SESSION['msg']=$res;
              die('<script>window.location.href="./general-settings";</script>');
            }
            else{
              $_SESSION['alert']='<div class="alert alert-danger">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-info-circle mr-3 mb-1"></i> Site Settings could not be saved!
                                 </div>';
              $res['status']='error';
              $res['message']='SITE SETTINGS COULD NOT BE SAVED!';

              $_SESSION['msg']=$res;
              die('<script>window.location.href="./general-settings";</script>');
            }
          }
        }
      }
    }
    else{
      $dark=false;
      $light=false;
      $fav=false;

      if(!empty($_FILES['dark-logo']['name'])){
        $ext1=pathinfo(clean($_FILES['dark-logo']['name']), PATHINFO_EXTENSION);

        if(lower($ext1) != 'jpg' && lower($ext1) != 'png'){
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Invalid Dark Logo Image!
                             </div>';
          $res['status']='error';
          $res['message']='INVALID DARK LOGO IMAGE!';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./general-settings";</script>');
        }
        else{
          $fpath1 = 'dark_logo.'.$ext1;

          if(!move_uploaded_file($_FILES['dark-logo']['tmp_name'], '../assets/img/'.$fpath1)){
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> Dark Logo could not be uploaded!
                               </div>';
            $res['status']='error';
            $res['message']='DARK LOGO COULD NOT BE UPLOADED!';

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./general-settings";</script>');
          }
          else{
           $dark=true;
          }
        }
      }

      if(!empty($_FILES['light-logo']['name'])){
        $ext2=pathinfo(clean($_FILES['light-logo']['name']), PATHINFO_EXTENSION);

        if(lower($ext2) != 'jpg' && lower($ext2) != 'png'){
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Invalid Light Logo Image!
                             </div>';
          $res['status']='error';
          $res['message']='INVALID LIGHT LOGO IMAGE!';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./general-settings";</script>');
        }
        else{
          $fpath2 = 'light_logo.'.$ext2;

          if(!move_uploaded_file($_FILES['light-logo']['tmp_name'], '../assets/img/'.$fpath2)){
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> Light Logo could not be uploaded!
                               </div>';
            $res['status']='error';
            $res['message']='LIGHT LOGO COULD NOT BE UPLOADED!';

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./general-settings";</script>');
          }
          else{
           $light=true;
          }
        }
      }

      if(!empty($_FILES['favicon-logo']['name'])){
        $ext3=pathinfo(clean($_FILES['favicon-logo']['name']), PATHINFO_EXTENSION);

        if(lower($ext3) != 'jpg' && lower($ext3) != 'png'){
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Invalid Favicon Logo Image!
                             </div>';
          $res['status']='error';
          $res['message']='INVALID FAVICON LOGO IMAGE!';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./general-settings";</script>');
        }
        else{
          $fpath3 = 'favicon.'.$ext3;

          if(!move_uploaded_file($_FILES['favicon-logo']['tmp_name'], '../assets/img/'.$fpath3)){
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> Favicon could not be uploaded!
                               </div>';
            $res['status']='error';
            $res['message']='FAVICON COULD NOT BE UPLOADED!';

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./general-settings";</script>');
          }
          else{
           $fav=true;
          }
        }
      }

      if($dark && $light && $fav){
        $sqw=$cons->query("UPDATE general_settings SET 
          sitename='$sitename', 
          currency='$currency', 
          sms_notification='$issms', 
          email_notification='$isemail', 
          dark_logo='$fpath1', 
          light_logo='$fpath2', 
          favicon='$fpath3', 
          meta_keywords='$keywords', 
          meta_description='$metadesc', 
          updated_at=NOW() 
          WHERE id='1'
        ");
      }
      elseif(!$dark && $light && $fav){
        $sqw=$cons->query("UPDATE general_settings SET 
          sitename='$sitename', 
          currency='$currency', 
          sms_notification='$issms', 
          email_notification='$isemail', 
          light_logo='$fpath2', 
          favicon='$fpath3', 
          meta_keywords='$keywords', 
          meta_description='$metadesc', 
          updated_at=NOW() 
          WHERE id='1'
        ");
      }
      elseif(!$dark && !$light && $fav){
        $sqw=$cons->query("UPDATE general_settings SET 
          sitename='$sitename', 
          currency='$currency', 
          sms_notification='$issms', 
          email_notification='$isemail', 
          favicon='$fpath3', 
          meta_keywords='$keywords', 
          meta_description='$metadesc', 
          updated_at=NOW() 
          WHERE id='1'
        ");
      }
      elseif(!$dark && !$light && !$fav){
        $sqw=$cons->query("UPDATE general_settings SET 
          sitename='$sitename', 
          currency='$currency', 
          sms_notification='$issms', 
          email_notification='$isemail', 
          meta_keywords='$keywords', 
          meta_description='$metadesc', 
          updated_at=NOW() 
          WHERE id='1'
        ");
      }
      elseif($dark && !$light && !$fav){
        $sqw=$cons->query("UPDATE general_settings SET 
          sitename='$sitename', 
          currency='$currency', 
          sms_notification='$issms', 
          email_notification='$isemail', 
          dark_logo='$fpath1', 
          meta_keywords='$keywords', 
          meta_description='$metadesc', 
          updated_at=NOW() 
          WHERE id='1'
        ");
      }
      elseif($dark && $light && !$fav){
        $sqw=$cons->query("UPDATE general_settings SET 
          sitename='$sitename', 
          currency='$currency', 
          sms_notification='$issms', 
          email_notification='$isemail', 
          dark_logo='$fpath1', 
          light_logo='$fpath2', 
          meta_keywords='$keywords', 
          meta_description='$metadesc', 
          updated_at=NOW() 
          WHERE id='1'
        ");
      }
      elseif($dark && !$light && $fav){
        $sqw=$cons->query("UPDATE general_settings SET 
          sitename='$sitename', 
          currency='$currency', 
          sms_notification='$issms', 
          email_notification='$isemail', 
          dark_logo='$fpath1', 
          favicon='$fpath3', 
          meta_keywords='$keywords', 
          meta_description='$metadesc', 
          updated_at=NOW() 
          WHERE id='1'
        ");
      }
      else{
        $sqw=$cons->query("UPDATE general_settings SET 
          sitename='$sitename', 
          currency='$currency', 
          sms_notification='$issms', 
          email_notification='$isemail', 
          meta_keywords='$keywords', 
          meta_description='$metadesc', 
          updated_at=NOW() 
          WHERE id='1'
        ");
      }

      if($sqw){
        /////////////////NOTIFICATION MESSAGE
        $subject='Site Settings';
        $msgbox='<strong><h2><u>Site Settings</u></h2></strong><br />
                    <small style="font-size: 16px;">Site Settings has been modified successfully by $username</small>';

        $sqa=$cons->query("INSERT INTO notifications SET 
          userid='1',
          subject='$subject',
          description='$msgbox',
          note_type='4',
          created_at=NOW(), 
          status='0'
        ");

        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> Site Settings has been updated successfully!
                           </div>';
        $res['status']='success';
        $res['message']='SITE SETTINGS HAS BEEN UPDATED SUCCESSFULLY!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./general-settings";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Site Settings could not be updated!
                           </div>';
        $res['status']='error';
        $res['message']='SITE SETTINGS COULD NOT BE UPDATED!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./general-settings";</script>');
      }
    }
  }
?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3 class="m-0">General Settings</h3>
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

              $exists=false;

              $sqls=$cons->query("SELECT * FROM general_settings LIMIT 1");
              $rows=$sqls->fetch_object();

              if($sqls->num_rows > 0){
                $exists=true;
              }
              ?>
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">Site Settings</h3>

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
                      <div class="form-group col-md-6">
                        <div class="row">
                          <div class="form-group col-12">
                            <label>Site Title</label>
                            <input type="text" name="sitetitle" id="sitetitle" class="form-control rounded-0" placeholder="Site Title" required="required" value="<?=(($exists)?$rows->sitename:'')?>">
                          </div>
                      
                          <div class="form-group col-12">
                            <label>Currency</label>
                            <select name="sitecurrency" id="sitecurrency" class="form-control rounded-0" required="required">
                              <option value="" selected="selected">Select</option>
                              <?php 
                              $sqa=$cons->query("SELECT currencies.*, (SELECT country FROM countries WHERE id=currencies.currency_country) AS country FROM currencies ORDER BY country ASC");
                              while($roa=$sqa->fetch_object()){
                              ?>
                                <option value="<?=$roa->id?>" <?=((($exists) && $rows->currency == $roa->id)?'selected="selected"':'')?>><?=upper($roa->currency_code.' - '.$roa->country)?></option>
                              <?php 
                              }
                              ?>
                            </select>
                          </div>
                        </div>

                        <div class="row">
                          <div class="col-12">
                            <div class="form-group">
                              <label>SEO Meta Keyworks (Use comma(,) as separator)</label>
                              <input type="text" name="metakeyword" id="metakeyword" class="form-control rounded-0" placeholder="Ex: Mobile, Wallet, etc" required="required" value="<?=(($exists)?$rows->meta_keywords:'')?>">
                            </div>
                          </div>

                          <div class="col-12">
                            <div class="form-group">
                              <label>Meta Description (Description of your company)</label>
                              <textarea name="metadesc" id="metadesc" class="form-control rounded-0" placeholder="Mobile Money Wallet is a new company that allows you to deposit and make transfers..." required="required"><?=(($exists)?$rows->meta_description:'')?></textarea>
                            </div>
                          </div>
                        </div>
                      </div>
                      
                      <div class="form-group col-md-6 pl-md-4">
                        <h5 class="font-weight-bold">NOTIFICATION SYSTEM</h5>
                        <div class="row mt-4 mb-4">
                          <div class="form-group col-12 d-flex">
                            <div class="mr-4">
                              <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                <input type="checkbox" class="custom-control-input" id="issms" name="issms" value="1" <?=($exists && (int)$rows->sms_notification==1?'checked':'')?>>
                                <label class="custom-control-label font-weight-normal text-uppercase" for="issms">SMS</label>
                              </div>
                            </div>

                            <div class="ml-4">
                              <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                <input type="checkbox" class="custom-control-input" id="isemail" name="isemail" value="2" <?=($exists && (int)$rows->email_notification==1?'checked':'')?>>
                                <label class="custom-control-label font-weight-normal text-uppercase" for="isemail">EMAIL</label>
                              </div>
                            </div>
                          </div>
                        </div>

                        <div class="row">
                          <div class="col-md-4 col-12 text-center mb-5 mt-4">
                            <canvas id="dark-logo-canvas" class="border rounded shadow-lg <?=(($exists)?'d-none':'')?>" style="width: 100%; height: 100%;"></canvas>
                            <img src="../assets/img/<?=(($exists)?$rows->dark_logo:'')?>" class="border rounded shadow-lg <?=(($exists)?'':'d-none')?>" id="dark-logo-img" style="width: 100%; height: 100%;">
                            <input type="file" name="dark-logo" id="dark-logo" class="d-none" style="display: none !important;">
                            <button type="button" class="btn btn-primary rounded-0 d-block w-100" id="btnDarkLogo">
                              Select Dark Logo <i class="fa fa-camera ml-3"></i>
                            </button>
                          </div>

                          <div class="col-md-4 col-12 text-center mb-5 mt-4">
                            <canvas id="light-logo-canvas" class="border rounded shadow-lg <?=(($exists)?'d-none':'')?>" style="width: 100%; height: 100%;"></canvas>
                            <img src="../assets/img/<?=(($exists)?$rows->light_logo:'')?>" class="border rounded shadow-lg <?=(($exists)?'':'d-none')?>" id="light-logo-img" style="width: 100%; height: 100%;">
                            <input type="file" name="light-logo" id="light-logo" class="d-none" style="display: none !important;">
                            <button type="button" class="btn btn-primary rounded-0 d-block w-100" id="btnLightLogo">
                              Select Light Logo <i class="fa fa-camera ml-3"></i>
                            </button>
                          </div>

                          <div class="col-md-4 col-12 text-center mb-5 mt-4">
                            <canvas id="favicon-logo-canvas" class="border rounded shadow-lg <?=(($exists)?'d-none':'')?>" style="width: 100%; height: 100%;"></canvas>
                            <img src="../assets/img/<?=(($exists)?$rows->favicon:'')?>" class="border rounded shadow-lg <?=(($exists)?'':'d-none')?>" id="favicon-logo-img" style="width: 100%; height: 100%;">
                            <input type="file" name="favicon-logo" id="favicon-logo" class="d-none" style="display: none !important;">
                            <button type="button" class="btn btn-primary rounded-0 d-block w-100" id="btnFaviconLogo">
                              Select Favicon <i class="fa fa-camera ml-3"></i>
                            </button>
                          </div>
                        </div>

                      </div>
                    </div>

                    <div class="row mt-4 border-top pt-4">
                      <div class="col-12 text-right justify-content-end">
                        <button type="submit" class="btn btn-primary rounded-0" name="btnSaveSettings" id="btnSaveSettings">
                          SAVE SETTINGS <i class="fa fa-cogs"></i>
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




      <div class="modal fade" id="modal-remove">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post">
              <div class="modal-header">
                <h4 class="modal-title">Remove Charges</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-xl">
                  ARE YOU SURE YOU WANT TO REMOVE CHARGES?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref2" id="ref2">
                <button type="button" class="btn btn-primary rounded-0 pl-5 pr-5" data-dismiss="modal">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemoveCharges">YES</button>
              </div>
            </form>
          </div>
        </div>
      </div>
