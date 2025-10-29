<?php 
$res=array();
  if(isset($_POST['btnRemoveTestimonial'])){
    $ref=clean($_POST['ref2']);

    if(!empty($paging)){
      $pgg='?pg='.explode('=', explode('&',clean($paging))[0])[1].'&';
    }
    else{
      $pgg='';
    }

    $sq=$cons->query("DELETE FROM testimonial WHERE id='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> Testimonial has been removed successfully!
                         </div>';
      $res['status']='success';
      $res['message']='Testimonial has been removed successfully';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./testimonial'.$pgg.'";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Testimonial could not be removed!
                         </div>';
                         
      $res['status']='error';
      $res['message']='Testimonial could not be removed';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./testimonial'.$pgg.'";</script>');
    }
  }


  if(isset($_POST['btnTestimonial'])){
    $author=upper(clean($_POST['author']));
    $position=addslashes($_POST['position']);
    $quote=addslashes(trim($_POST['aquote']));
    $logo=clean($_FILES['tlogo']['name']);

    $ref=clean($_POST['ref']);

    if(!empty($logo)){
      $ext=pathinfo(clean($_FILES['tlogo']['name']), PATHINFO_EXTENSION);
      if(lower($ext) != 'jpg' && lower($ext) != 'png' && lower($ext) != 'gif'){
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Invalid Photo!
                             </div>';
          $res['status']='error';
          $res['message']='Invalid Photo!';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./testimonial";</script>');
      }
      else{
        if(!empty($ref)){
          $fpath = $ref.'_client.'.$ext;
          if(!move_uploaded_file($_FILES['tlogo']['tmp_name'], '../assets/img/testimonials/'.$fpath)){
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> Photo could not be uploaded!
                               </div>';
            $res['status']='error';
            $res['message']='Photo could not be uploaded!';

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./testimonial";</script>');
          }
          else{
            $sqw=$cons->query("UPDATE testimonial SET 
              client_name='$author', 
              client_designation='$position', 
              client_quote='$quote', 
              image='$fpath', 
              updated_at=NOW() 
              WHERE id='$ref'
            ");

            if($sqw){
              $_SESSION['alert']='<div class="alert alert-success">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-check mr-3 mb-1"></i> Testimonial has been updated successfully!
                                 </div>';
              $res['status']='success';
              $res['message']='Testimonial has been updated successfully';

              $_SESSION['msg']=$res;
              die('<script>window.location.href="./testimonial";</script>');
            }
            else{
              $_SESSION['alert']='<div class="alert alert-danger">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-info-circle mr-3 mb-1"></i> Testimonial could not be updated!
                                 </div>';
              $res['status']='error';
              $res['message']='Testimonial could not be updated';

              $_SESSION['msg']=$res;
              die('<script>window.location.href="./testimonial";</script>');
            }
          }
        }
        else{
          $sqw=$cons->query("INSERT INTO testimonial SET 
            client_name='$author', 
            client_designation='$position', 
            client_quote='$quote', 
            created_at=NOW()
          ");


          if($sqw){
            $refid=$cons->insert_id;
            $fpath = $refid.'_client.'.$ext;

            if(!move_uploaded_file($_FILES['tlogo']['tmp_name'], '../assets/img/testimonials/'.$fpath)){
              //////////REMOVE INSERT
              $sqw2=$cons->query("DELETE FROM testimonial WHERE id='$refid'");

              $_SESSION['alert']='<div class="alert alert-danger">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-info-circle mr-3 mb-1"></i> Photo could not be uploaded!
                                 </div>';
              $res['status']='error';
              $res['message']='Photo not be uploaded!';

              $_SESSION['msg']=$res;
              die('<script>window.location.href="./testimonial";</script>');
            }
            else{
              //////////UPDATE PHOTO
              $sqw2=$cons->query("UPDATE testimonial SET 
                image='$fpath'
                WHERE id='$refid'
              ");

              $_SESSION['alert']='<div class="alert alert-success">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-check mr-3 mb-1"></i> Testimonial has been added successfully!
                                 </div>';
              $res['status']='success';
              $res['message']='Testimonial has been added successfully';

              $_SESSION['msg']=$res;
              die('<script>window.location.href="./testimonial";</script>');
            }
          }
          else{
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> Testimonial could not be added!
                               </div>';
            $res['status']='error';
            $res['message']='Testimonial could not be added';

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./testimonial";</script>');
          }
        }
      }
    }
    else{
      if(!empty($ref)){
        $sqw=$cons->query("UPDATE testimonial SET 
          client_name='$author', 
          client_designation='$position', 
          client_quote='$quote', 
          updated_at=NOW() 
          WHERE id='$ref'
        ");

        if($sqw){
          $_SESSION['alert']='<div class="alert alert-success">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-check mr-3 mb-1"></i> Testimonial has been updated successfully!
                             </div>';
          $res['status']='success';
          $res['message']='Testimonial has been updated successfully';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./testimonial";</script>');
        }
        else{
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Testimonial could not be updated!
                             </div>';
          $res['status']='error';
          $res['message']='Testimonial could not be updated';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./testimonial";</script>');
        }
      }
      else{
        $sqw=$cons->query("INSERT INTO testimonial SET 
          client_name='$author', 
          client_designation='$position', 
          client_quote='$quote', 
          created_at=NOW()
        ");


        if($sqw){
          $_SESSION['alert']='<div class="alert alert-success">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-check mr-3 mb-1"></i> Testimonial has been added successfully!
                             </div>';
          $res['status']='success';
          $res['message']='Testimonial has been added successfully';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./testimonial";</script>');
        }
        else{
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Testimonial could not be added!
                             </div>';
          $res['status']='error';
          $res['message']='Testimonial could not be added';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./testimonial";</script>');
        }
      }
    }
  }




  if(isset($_POST['btnApproveTestimonial'])){
    $ref=clean($_POST['ref1']);

    if(!empty($paging)){
      $pgg='?pg='.explode('=', explode('&',clean($paging))[0])[1].'&';
    }
    else{
      $pgg='';
    }

    $sq=$cons->query("UPDATE testimonial SET status='1' WHERE id='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> Testimonial has been APPROVED successfully!
                         </div>';
      $res['status']='success';
      $res['message']='Testimonial has been APPROVED successfully';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./testimonial'.$pgg.'";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Testimonial could not be approved!
                         </div>';
      $res['status']='error';
      $res['message']='Testimonial could not be APPROVED';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./testimonial'.$pgg.'";</script>');
    }
  }



  if(isset($_POST['btnRejectTestimonial'])){
    $ref=clean($_POST['ref3']);

    if(!empty($paging)){
      $pgg='?pg='.explode('=', explode('&',clean($paging))[0])[1].'&';
    }
    else{
      $pgg='';
    }

    $sq=$cons->query("UPDATE testimonial SET status='0' WHERE id='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> Testimonial has been REJECTED successfully!
                         </div>';
      $res['status']='success';
      $res['message']='Testimonial has been REJECTED successfully';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./testimonial'.$pgg.'";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Testimonial could not be rejected!
                         </div>';
      $res['status']='error';
      $res['message']='Testimonial could not be REJECTED';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./testimonial'.$pgg.'";</script>');
    }
  }

  if(isset($_POST['btnSaveSection'])){
    $title=clean($_POST['atitle']);
    $heading=addslashes($_POST['aheading']);
    $subheading=addslashes($_POST['subheading']);

    $sq=$cons->query("SELECT * FROM testimonial_section");
    if($sq->num_rows == 0){
      $sqw=$cons->query("INSERT INTO testimonial_section SET 
        id='1', 
        title='$title', 
        heading='$heading', 
        subheading='$subheading', 
        created_at=NOW()
      ");

      if($sqw){
        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> Testimonial Section has been saved successfully!
                           </div>';
        $res['status']='success';
        $res['message']='TESTIMONY SECTION HAS BEEN SAVED SUCCESSFULLY!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./testimonial";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Testimonial Section could not be saved!
                           </div>';
        $res['status']='error';
        $res['message']='TESTIMONY SECTION COULD NOT BE SAVED!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./testimonial";</script>');
      }
    }
    else{
      $sqw=$cons->query("UPDATE testimonial_section SET 
        title='$title', 
        heading='$heading', 
        subheading='$subheading', 
        updated_at=NOW() 
        WHERE id='1'
      ");

      if($sqw){
        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> Testimonial Section has been updated successfully!
                           </div>';
        $res['status']='success';
        $res['message']='TESTIMONY SECTION HAS BEEN UPDATED SUCCESSFULLY!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./testimonial";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Testimonial Section could not be updated!
                           </div>';
        $res['status']='error';
        $res['message']='TESTIMONY SECTION COULD NOT BE UPDATED!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./testimonial";</script>');
      }
    }
  }

?>

    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Testimonial Section</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active">Testimonial</li>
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

              $sqnn=$cons->query("SELECT * FROM testimonial_section LIMIT 1");
              $ron=$sqnn->fetch_object();
              if($sqnn->num_rows > 0){
                $exists=true;
              }
              ?>
              <div class="w-100 text-right mb-3">
                <button type="button" class="btn btn-primary rounded-0" data-toggle="modal" data-target="#modal-add" onclick="javascript:  document.getElementById('form-add').reset(); document.getElementById('ref').value='';document.getElementById('logo-canvas').classList.remove('d-none'); document.getElementById('logo-img-x').classList.add('d-none'); document.getElementById('logo-img-x').removeAttribute('src');">
                  <i class="fas fa-plus"></i> Add New
                </button>
              </div>


              <div class="card mb-5">
                <form method="post" onsubmit="javascript: document.getElementById('btnSaveSection').innerHTML='SAVING... <i class=\'fa fa-spinner fa-spin\'></i>'; document.getElementById('btnSaveSection').setAttribute('readonly', true);">
                  <div class="card-header">
                    <h3 class="card-title font-weight-bold">Testimonial Section</h3>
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
                    <div class="row">
                      <div class="col-12 col-md-12">
                        <div class="row">
                          <div class="form-group col-12 col-md-12">
                            <label>Title</label>
                            <input type="text" name="atitle" id="atitle" class="form-control rounded-0" value="<?=(($exists)?$ron->title:'TESTIMONY')?>" placeholder="TESTIMONY" required>
                          </div>

                          <div class="form-group col-12 col-md-12">
                            <label>Heading</label>
                            <input type="text" name="aheading" id="aheading" class="form-control rounded-0" value="<?=(($exists)?$ron->heading:'')?>" placeholder="Section Heading Here..." required>
                          </div>

                          <div class="form-group col-12 col-md-12">
                            <label>Sub Heading</label>
                            <input type="text" name="subheading" id="subheading" class="form-control rounded-0" value="<?=(($exists)?$ron->subheading:'')?>" placeholder="Section Sub-heading here..." required>
                          </div>

                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card-footer justify-content-end text-right">
                    <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnSaveSection" id="btnSaveSection">
                      SAVE
                    </button>
                  </div>
                </form>
              </div>

              <div class="card">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">Testimonials</h3>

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
                            <th class="text-left">AUTHOR</th>
                            <th class="text-left">DESIGNATION</th>
                            <th class="text-left">QUOTE</th>
                            <th class="text-left">DATE/TIME</th>
                            <th nowrap="nowrap" width="5%">ACTION</th>
                          </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $j=($offset+1);
                            $sqln=$cons->query("SELECT * FROM testimonial ORDER BY id ASC");
                            $totrec=$sqln->num_rows;


                            $sqlt=$cons->query("SELECT * FROM testimonial ORDER BY id ASC LIMIT $offset, $reclimit");
                            while($rot=$sqlt->fetch_object()){
                            ?>
                            <tr class="">
                              <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                              <td class="justify-content-center"><img src="../assets/img/testimonials/<?=$rot->image?>" class="img-circle shadow-sm" style="height: 50px; width: 50px;"></td>
                              <td class="text-left" nowrap="nowrap"><?=sentence(abbr($rot->client_name))?></td>
                              <td class="text-left"><?=$rot->client_designation?></td>
                              <td class="text-left"><?=truncateText($rot->client_quote,140)?></td>
                              <td class="text-left" nowrap=""><?=date('jS M, Y H:i:s', strtotime($rot->created_at))?></td>
                              <td nowrap="nowrap" class="d-flex text-left justify-content-start">
                                <?php if((int)$rot->status == 1){?>
                                  <button type="button" class="btn btn-danger btn-sm rounded-0 mr-2" onclick="javascript: document.getElementById('ref3').value='<?=$rot->id?>';" data-toggle="modal" data-target="#modal-reject" title="Reject">
                                    <i class="fa fa-ban"></i>
                                  </button>
                                <?php }else{?>
                                  <!-- <button type="button" class="btn btn-danger btn-sm rounded-0 mr-2" onclick="javascript: document.getElementById('ref3').value='<?=$rot->id?>';" data-toggle="modal" data-target="#modal-reject" title="Reject">
                                    <i class="fa fa-ban"></i>
                                  </button> -->
                                  <button type="button" class="btn btn-success btn-sm rounded-0 mr-2" onclick="javascript: document.getElementById('ref1').value='<?=$rot->id?>';" data-toggle="modal" data-target="#modal-approve" title="Approve">
                                    <i class="fas fa-check"></i>
                                  </button>
                                <?php }?>

                                <button type="button" class="btn btn-primary btn-sm rounded-0 mr-2" data-toggle="modal" data-target="#modal-add" title="Edit" onclick="javascript: 
                                  document.getElementById('author').value='<?=$rot->client_name?>'; 
                                  document.getElementById('position').value='<?=htmlentities($rot->client_designation)?>'; 
                                  document.getElementById('aquote').value='<?=htmlentities($rot->client_quote)?>'; 
                                  document.getElementById('logo-img-x').setAttribute('src', '../assets/img/testimonials/<?=$rot->image?>'); 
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
                        <a class="page-link" href="./testimonial?pg=<?=($pg-2)?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./testimonial?pg=<?=$pg?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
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
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post" id="form-add" enctype="multipart/form-data">
              <div class="modal-header">
                <h4 class="modal-title">TESTIMONIAL</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="form-group col-md-12 mb-5 text-center">
                    <label>Photo</label>
                    <div class="input-group justify-content-center">
                      <canvas id="logo-canvas" class="border rounded shadow card-img" style="width: 150px; height: 150px;"></canvas>
                      <img src="" style="width: 150px; height: 150px;" class="card-img rounded border d-none" id="logo-img-x"> 
                      <button type="button" class="input-group-append input-group-text bg-info position-absolute img-circle justify-content-center" style="height: 40px; width: 40px; bottom: -15px; left: 60%; cursor: pointer;" id="imgIconx" onclick="javascript: document.getElementById('tlogo').click();">
                        <i class="fa fa-camera"></i>
                      </button>
                    </div>
                    <input type="file" name="tlogo" id="tlogo" class="form-control rounded-0 d-none" placeholder="Photo">
                  </div>

                  <div class="form-group col-md-12">
                    <label>Author Name</label>
                    <input type="text" name="author" id="author" class="form-control rounded-0" placeholder="Author Name" required="required">
                  </div>

                  <div class="form-group col-md-12">
                    <label>Designation</label>
                    <input type="text" name="position" id="position" class="form-control rounded-0" placeholder="Designation" required="required">
                  </div>

                  <div class="form-group col-md-12">
                    <label>Quote</label>
                    <textarea name="aquote" id="aquote" class="form-control rounded-0" placeholder="Your quote here..." required="required"></textarea>
                  </div>
                 
                </div>
              </div>
              <div class="modal-footer justify-content-end">
                <input type="hidden" name="ref" id="ref">
                <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnTestimonial">Save</button>
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal">Close</button>
              </div>
            </form>
          </div>
        </div>
      </div>



      <div class="modal fade" id="modal-approve">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post">
              <div class="modal-header">
                <h4 class="modal-title">APPROVE TESTIMONIAL</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-xl text-success">
                  ARE YOU SURE YOU WANT TO APPROVE TESTIMONIAL?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref1" id="ref1">
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal">NO</button>
                <button type="submit" class="btn btn-success rounded-0 pl-5 pr-5" name="btnApproveTestimonial">YES</button>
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
                <h4 class="modal-title">DELETE TESTIMONIAL</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-xl">
                  ARE YOU SURE YOU WANT TO REMOVE TESTIMONIAL?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref2" id="ref2">
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemoveTestimonial">YES</button>
              </div>
            </form>
          </div>
        </div>
      </div>


      <div class="modal fade" id="modal-reject">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post">
              <div class="modal-header">
                <h4 class="modal-title">REJECT TESTIMONIAL</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-xl text-danger">
                  ARE YOU SURE YOU WANT TO REJECT TESTIMONIAL?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref3" id="ref3">
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRejectTestimonial">YES</button>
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