<?php 
$res=array();
  if(isset($_POST['btnRemoveSlider'])){
    $ref=clean($_POST['ref2']);

    if(!empty($paging)){
      $pgg='?pg='.explode('=', explode('&',clean($paging))[0])[1].'&';
    }
    else{
      $pgg='';
    }

    $sq=$cons->query("DELETE FROM sliders WHERE id='$ref'");

    if($sq){
      /////////////////NOTIFICATION MESSAGE
      $subject='Site Slider Removed';
      $msgbox='<strong><h2><u>Site Slider Removed</u></h2></strong><br />
                  <small style="font-size: 16px;">Site Slider has been removed successfully by $username</small>';

      $sqa=$cons->query("INSERT INTO notifications SET 
        userid='1',
        subject='$subject',
        description='$msgbox',
        note_type='4',
        created_at=NOW(), 
        status='0'
      ");

      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> Slider has been removed successfully!
                         </div>';
      $res['status']='success';
      $res['message']='Slider has been removed successfully';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./slider'.$pgg.'";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Slider could not be removed!
                         </div>';
                         
      $res['status']='error';
      $res['message']='Slider could not be removed';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./slider'.$pgg.'";</script>');
    }
  }


  if(isset($_POST['btnSlider'])){
    $heading=addslashes(trim($_POST['heading']));
    $subheading=addslashes(trim($_POST['subheading']));
    $logo=clean($_FILES['tlogo']['name']);

    $ref=clean($_POST['ref']);

    if(!empty($logo)){
      $ext=pathinfo(clean($_FILES['tlogo']['name']), PATHINFO_EXTENSION);
      if(lower($ext) != 'jpg' && lower($ext) != 'png' && lower($ext) != 'gif' && lower($ext) != 'JPEG' && lower($ext) != 'PNG' && lower($ext) != 'GIF' && lower($ext) != 'jpeg' && lower($ext) != 'JPEG'){
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Invalid Slider Image!
                             </div>';
          $res['status']='error';
          $res['message']='Invalid Slider Image!';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./slider";</script>');
      }
      else{
        if(!empty($ref)){
          $fpath = $ref.'_slider.'.$ext;
          if(!move_uploaded_file($_FILES['tlogo']['tmp_name'], '../assets/img/sliders/'.$fpath)){
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> Slider Image could not be uploaded!
                               </div>';
            $res['status']='error';
            $res['message']='Slider Image not be uploaded!';

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./slider";</script>');
          }
          else{
            $sqw=$cons->query("UPDATE sliders SET 
              slider_text='$heading', 
              slider_subtext='$subheading', 
              slider_image='$fpath', 
              updated_at=NOW() 
              WHERE id='$ref'
            ");

            if($sqw){
              /////////////////NOTIFICATION MESSAGE
              $subject='Site Slider Updated';
              $msgbox='<strong><h2><u>Site Slider Updated</u></h2></strong><br />
                          <small style="font-size: 16px;">Site Slider has been modified successfully by $username</small>';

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
                                    <i class="fas fa-check mr-3 mb-1"></i> Slider has been updated successfully!
                                 </div>';
              $res['status']='success';
              $res['message']='Slider has been updated successfully';

              $_SESSION['msg']=$res;
              die('<script>window.location.href="./slider";</script>');
            }
            else{
              $_SESSION['alert']='<div class="alert alert-danger">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-info-circle mr-3 mb-1"></i> Slider could not be updated!
                                 </div>';
              $res['status']='error';
              $res['message']='Slider could not be updated';

              $_SESSION['msg']=$res;
              die('<script>window.location.href="./slider";</script>');
            }
          }
        }
        else{
          $sqw=$cons->query("INSERT INTO sliders SET 
            slider_text='$heading', 
            slider_subtext='$subheading', 
            created_at=NOW()
          ");


          if($sqw){
            $refid=$cons->insert_id;
            
            /////////////////NOTIFICATION MESSAGE
            $subject='Site Slider Added';
            $msgbox='<strong><h2><u>Site Slider Added</u></h2></strong><br />
                        <small style="font-size: 16px;">Site Slider has been added successfully by $username</small>';

            $sqa=$cons->query("INSERT INTO notifications SET 
              userid='$rowu->userid',
              subject='$subject',
              description='$msgbox',
              note_type='4',
              created_at=NOW(), 
              status='0'
            ");

            $fpath = $refid.'_blog.'.$ext;

            if(!move_uploaded_file($_FILES['tlogo']['tmp_name'], '../assets/img/sliders/'.$fpath)){
              //////////REMOVE INSERT
              $sqw2=$cons->query("DELETE FROM sliders WHERE id='$refid'");

              $_SESSION['alert']='<div class="alert alert-danger">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-info-circle mr-3 mb-1"></i> Slider Image could not be uploaded!
                                 </div>';
              $res['status']='error';
              $res['message']='Slider Image not be uploaded!';

              $_SESSION['msg']=$res;
              die('<script>window.location.href="./slider";</script>');
            }
            else{
              //////////UPDATE PHOTO
              $sqw2=$cons->query("UPDATE sliders SET 
                slider_image='$fpath'
                WHERE id='$refid'
              ");

              $_SESSION['alert']='<div class="alert alert-success">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-check mr-3 mb-1"></i> Slider has been added successfully!
                                 </div>';
              $res['status']='success';
              $res['message']='Slider has been added successfully';

              $_SESSION['msg']=$res;
              die('<script>window.location.href="./slider";</script>');
            }
          }
          else{
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> Slider could not be added!
                               </div>';
            $res['status']='error';
            $res['message']='Slider could not be added';

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./slider";</script>');
          }
        }
      }
    }
    else{
      if(!empty($ref)){
        $sqw=$cons->query("UPDATE sliders SET 
          slider_text='$heading', 
          slider_subtext='$subheading', 
          updated_at=NOW() 
          WHERE id='$ref'
        ");

        if($sqw){
          /////////////////NOTIFICATION MESSAGE
          $subject='Site Slider Updated';
          $msgbox='<strong><h2><u>Site Slider Updated</u></h2></strong><br />
                      <small style="font-size: 16px;">Site Slider has been modified successfully by $username</small>';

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
                                <i class="fas fa-check mr-3 mb-1"></i> Slider has been updated successfully!
                             </div>';
          $res['status']='success';
          $res['message']='Slider has been updated successfully';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./slider";</script>');
        }
        else{
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Slider could not be updated!
                             </div>';
          $res['status']='error';
          $res['message']='Slider could not be updated';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./slider";</script>');
        }
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Slider image is required!
                           </div>';
        $res['status']='error';
        $res['message']='Slider image is required';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./slider";</script>');
      }
    }
  }


?>

    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Sliders</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active">Sliders</li>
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
              <div class="w-100 text-right mb-3">
                <button type="button" class="btn btn-primary rounded-0" data-toggle="modal" data-target="#modal-add" onclick="javascript:  document.getElementById('form-add').reset(); document.getElementById('ref').value='';">
                  <i class="fas fa-plus"></i> Add New
                </button>
              </div>

              <div class="card">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">Sliders</h3>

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
                  <div class="d-md-flex">
                    <div class="p-1 flex-fill" style="overflow: hidden">
                      <div style="height: 425px; overflow: auto;">
                        <div class="card-body">

                          <table id="tTable" class="table table-sm table-hover table-striped w-100">
                          <thead>
                          <tr>
                            <th width="2%">SN</th>
                            <th width="5%">IMAGE</th>
                            <th class="text-left">HEADLINE</th>
                            <th class="text-left">SUB-HEADLINE</th>
                            <th class="text-left">DATE/TIME</th>
                            <th nowrap="nowrap" width="5%">ACTION</th>
                          </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $j=($offset+1);
                            $sqln=$cons->query("SELECT * FROM sliders ORDER BY id ASC");
                            $totrec=$sqln->num_rows;


                            $sqlt=$cons->query("SELECT * FROM sliders ORDER BY id DESC LIMIT $offset, $reclimit");
                            while($rot=$sqlt->fetch_object()){
                            ?>
                            <tr class="">
                              <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                              <td class="justify-content-center"><img src="../assets/img/sliders/<?=$rot->slider_image?>" class="img-circle shadow-sm" style="height: 50px; width: 50px;"></td>
                              <td class="text-left"><?=truncateText(htmlspecialchars_decode($rot->slider_text),140)?></td>
                              <td class="text-left"><?=truncateText(htmlspecialchars_decode($rot->slider_subtext),140)?></td>
                              <td class="text-left" nowrap=""><?=date('jS M, Y H:i:s', strtotime($rot->created_at))?></td>
                              <td nowrap="nowrap" class="d-flex text-left justify-content-start">
                                <button type="button" class="btn btn-primary btn-sm rounded-0 mr-2" data-toggle="modal" data-target="#modal-add" title="Edit" onclick="javascript: 
                                  document.getElementById('heading').value='<?=htmlentities($rot->slider_text)?>'; 
                                  document.getElementById('subheading').value='<?=htmlentities($rot->slider_subtext)?>'; 
                                  document.getElementById('logo-img-x').setAttribute('src', '../assets/img/sliders/<?=$rot->slider_image?>'); 
                                  document.getElementById('logo-canvas').classList.add('d-none'); 
                                  document.getElementById('logo-img-x').classList.remove('d-none'); 
                                  document.getElementById('ref').value='<?=$rot->id?>'; 
                                  ">
                                  <i class="fa fa-edit"></i>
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
                        <a class="page-link" href="./slider?pg=<?=($pg-2)?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./slider?pg=<?=$pg?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
                      </li>
                    </ul>
                  </div>

                </div>
              </div>
            </div>
          </div>

        </div>
      </section>

      <div class="modal fade" id="modal-add">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <form method="post" id="form-add" enctype="multipart/form-data">
              <div class="modal-header">
                <h4 class="modal-title">SLIDER</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="form-group col-md-12 mb-5 text-center">
                    <div class="input-group justify-content-center">
                      <canvas id="logo-canvas" class="border rounded shadow card-img" style="width: 100%; height: 420px;"></canvas>
                      <img src="" style="width: 100%; height: 420px;" class="card-img rounded border d-none" id="logo-img-x"> 
                      <button type="button" class="input-group-append input-group-text bg-info position-absolute img-circle justify-content-center" style="height: 60px; width: 60px; bottom: -20px; left: 46%; cursor: pointer;" id="imgIconx" onclick="javascript: document.getElementById('tlogo').click();">
                        <i class="fa fa-camera"></i>
                      </button>
                    </div>
                    <input type="file" name="tlogo" id="tlogo" class="form-control rounded-0 d-none" placeholder="Photo">
                    <label class="mt-4">Display Image</label>
                  </div>

                  <div class="form-group col-md-12">
                    <label>Heading</label>
                    <input type="text" name="heading" id="heading" class="form-control rounded-0" placeholder="Heading" required="required">
                  </div>

                  <div class="form-group col-md-12">
                    <label>Sub Heading</label>
                    <input type="text" name="subheading" id="subheading" class="form-control rounded-0" placeholder="Sub heading here..." required="required">
                  </div>
                 
                </div>
              </div>
              <div class="modal-footer justify-content-end">
                <input type="hidden" name="ref" id="ref">
                <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnSlider">Save</button>
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal">Close</button>
              </div>
            </form>
          </div>
        </div>
      </div>




      <div class="modal fade" id="modal-remove">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post">
              <div class="modal-header">
                <h4 class="modal-title">DELETE SLIDER</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-lg">
                  ARE YOU SURE YOU WANT TO REMOVE SLIDER?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref2" id="ref2">
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemoveSlider">YES</button>
              </div>
            </form>
          </div>
        </div>
      </div>



<script type="text/javascript">

  $('#tlogo').change(function(){
    $('#logo-img-x').addClass('d-none');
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
      };
  
      reader.readAsDataURL(this.files[0]);
    }
  });

</script>