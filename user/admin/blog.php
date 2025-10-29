<?php 
$res=array();
  if(isset($_POST['btnRemoveBlog'])){
    $ref=clean($_POST['ref2']);

    if(!empty($paging)){
      $pgg='?pg='.explode('=', explode('&',clean($paging))[0])[1].'&';
    }
    else{
      $pgg='';
    }

    $sq=$cons->query("DELETE FROM blog WHERE id='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> Blog has been removed successfully!
                         </div>';
      $res['status']='success';
      $res['message']='Blog has been removed successfully';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./blog'.$pgg.'";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Blog could not be removed!
                         </div>';
                         
      $res['status']='error';
      $res['message']='Blog could not be removed';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./blog'.$pgg.'";</script>');
    }
  }


  if(isset($_POST['btnBlog'])){
    $headline=addslashes(trim($_POST['headline']));
    $descr=addslashes(trim($_POST['descr']));
    $detail=addslashes(trim($_POST['detail']));
    $category=addslashes(trim($_POST['category']));
    $logo=clean($_FILES['tlogo']['name']);

    $ref=clean($_POST['ref']);

    if(!empty($logo)){
      $ext=pathinfo(clean($_FILES['tlogo']['name']), PATHINFO_EXTENSION);
      if(lower($ext) != 'jpg' && lower($ext) != 'png' && lower($ext) != 'gif'){
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Invalid Cover Image!
                             </div>';
          $res['status']='error';
          $res['message']='Invalid Cover Image!';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./blog";</script>');
      }
      else{
        if(!empty($ref)){
          $fpath = $ref.'_blog.'.$ext;
          if(!move_uploaded_file($_FILES['tlogo']['tmp_name'], '../assets/img/blog/'.$fpath)){
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> Cover Image could not be uploaded!
                               </div>';
            $res['status']='error';
            $res['message']='Cover Image not be uploaded!';

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./blog";</script>');
          }
          else{
            $sqw=$cons->query("UPDATE blog SET 
              headline='$headline', 
              description='$descr', 
              details='$detail', 
              category='$category', 
              coverimage='$fpath', 
              updated_at=NOW() 
              WHERE id='$ref'
            ");

            if($sqw){
              $_SESSION['alert']='<div class="alert alert-success">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-check mr-3 mb-1"></i> Blog has been updated successfully!
                                 </div>';
              $res['status']='success';
              $res['message']='Blog has been updated successfully';

              $_SESSION['msg']=$res;
              die('<script>window.location.href="./blog";</script>');
            }
            else{
              $_SESSION['alert']='<div class="alert alert-danger">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-info-circle mr-3 mb-1"></i> Blog could not be updated!
                                 </div>';
              $res['status']='error';
              $res['message']='Blog could not be updated';

              $_SESSION['msg']=$res;
              die('<script>window.location.href="./blog";</script>');
            }
          }
        }
        else{
          $sqw=$cons->query("INSERT INTO blog SET 
            headline='$headline', 
            description='$descr', 
            details='$detail', 
            category='$category', 
            created_at=NOW()
          ");


          if($sqw){
            $refid=$cons->insert_id;
            $fpath = $refid.'_blog.'.$ext;

            if(!move_uploaded_file($_FILES['tlogo']['tmp_name'], '../assets/img/blog/'.$fpath)){
              //////////REMOVE INSERT
              $sqw2=$cons->query("DELETE FROM blog WHERE id='$refid'");

              $_SESSION['alert']='<div class="alert alert-danger">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-info-circle mr-3 mb-1"></i> Cover Image could not be uploaded!
                                 </div>';
              $res['status']='error';
              $res['message']='Cover Image not be uploaded!';

              $_SESSION['msg']=$res;
              die('<script>window.location.href="./blog";</script>');
            }
            else{
              //////////UPDATE PHOTO
              $sqw2=$cons->query("UPDATE blog SET 
                coverimage='$fpath'
                WHERE id='$refid'
              ");

              $_SESSION['alert']='<div class="alert alert-success">
                                    <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                    <i class="fas fa-check mr-3 mb-1"></i> Blog has been added successfully!
                                 </div>';
              $res['status']='success';
              $res['message']='Blog has been added successfully';

              $_SESSION['msg']=$res;
              die('<script>window.location.href="./blog";</script>');
            }
          }
          else{
            $_SESSION['alert']='<div class="alert alert-danger">
                                  <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                  <i class="fas fa-info-circle mr-3 mb-1"></i> Blog could not be added!
                               </div>';
            $res['status']='error';
            $res['message']='Blog could not be added';

            $_SESSION['msg']=$res;
            die('<script>window.location.href="./blog";</script>');
          }
        }
      }
    }
    else{
      if(!empty($ref)){
        $sqw=$cons->query("UPDATE blog SET 
          headline='$headline', 
          description='$descr', 
          details='$detail', 
          category='$category', 
          updated_at=NOW() 
          WHERE id='$ref'
        ");

        if($sqw){
          $_SESSION['alert']='<div class="alert alert-success">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-check mr-3 mb-1"></i> Blog has been updated successfully!
                             </div>';
          $res['status']='success';
          $res['message']='Blog has been updated successfully';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./blog";</script>');
        }
        else{
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Blog could not be updated!
                             </div>';
          $res['status']='error';
          $res['message']='Blog could not be updated';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./blog";</script>');
        }
      }
      else{
        /*$sqw=$cons->query("INSERT INTO blog SET 
          headline='$headline', 
          description='$descr', 
          details='$detail', 
          category='$category', 
          created_at=NOW()
        ");*/


        /*if($sqw){
          $_SESSION['alert']='<div class="alert alert-success">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-check mr-3 mb-1"></i> Blog has been added successfully!
                             </div>';
          $res['status']='success';
          $res['message']='Blog has been added successfully';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./blog";</script>');
        }
        else{*/
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Blog cover image is required!
                             </div>';
          $res['status']='error';
          $res['message']='Blog cover image is required';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./blog";</script>');
        //}
      }
    }
  }



  if(isset($_POST['btnSaveBlog'])){
    $title=clean($_POST['atitle']);
    $heading=addslashes($_POST['aheading']);
    $subheading=addslashes($_POST['subheading']);

    $sq=$cons->query("SELECT * FROM blog_section");
    if($sq->num_rows == 0){
      $sqw=$cons->query("INSERT INTO blog_section SET 
        id='1', 
        title='$title', 
        heading='$heading', 
        subheading='$subheading', 
        created_at=NOW()
      ");

      if($sqw){
        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> Blog Section has been saved successfully!
                           </div>';
        $res['status']='success';
        $res['message']='BLOG SECTION HAS BEEN SAVED SUCCESSFULLY!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./blog";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Blog Section could not be saved!
                           </div>';
        $res['status']='error';
        $res['message']='BLOG SECTION COULD NOT BE SAVED!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./blog";</script>');
      }
    }
    else{
      $sqw=$cons->query("UPDATE blog_section SET 
        title='$title', 
        heading='$heading', 
        subheading='$subheading', 
        updated_at=NOW() 
        WHERE id='1'
      ");

      if($sqw){
        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> Blog Section has been updated successfully!
                           </div>';
        $res['status']='success';
        $res['message']='BLOG SECTION HAS BEEN UPDATED SUCCESSFULLY!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./blog";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Blog Section could not be updated!
                           </div>';
        $res['status']='error';
        $res['message']='BLOG SECTION COULD NOT BE UPDATED!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./blog";</script>');
      }
    }
  }

?>

    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Blog Section</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active">Blog</li>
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

              $sqnn=$cons->query("SELECT * FROM blog_section LIMIT 1");
              $ron=$sqnn->fetch_object();
              if($sqnn->num_rows > 0){
                $exists=true;
              }
              ?>
              <div class="w-100 text-right mb-3">
                <button type="button" class="btn btn-primary rounded-0" data-toggle="modal" data-target="#modal-add" onclick="javascript:  document.getElementById('form-add').reset(); document.getElementById('ref').value=''; document.getElementById('refAdd').value='new'; document.getElementById('formAdd').submit();">
                  <i class="fas fa-plus"></i> Add New
                </button>
              </div>


              <div class="card mb-5">
                <form method="post" onsubmit="javascript: document.getElementById('btnSaveBlog').innerHTML='SAVING... <i class=\'fa fa-spinner fa-spin\'></i>'; document.getElementById('btnSaveBlog').setAttribute('readonly', true);">
                  <div class="card-header">
                    <h3 class="card-title font-weight-bold">Blog Section</h3>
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
                            <input type="text" name="atitle" id="atitle" class="form-control rounded-0" value="<?=(($exists)?$ron->title:'BLOG')?>" placeholder="BLOG" required>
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
                    <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnSaveBlog" id="btnSaveBlog">
                      SAVE
                    </button>
                  </div>
                </form>
              </div>

              <div class="card">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">Blog News</h3>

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
                            <th class="text-left">AUTHOR</th>
                            <th class="text-left">DATE/TIME</th>
                            <th nowrap="nowrap" width="5%">ACTION</th>
                          </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $j=($offset+1);
                            $sqln=$cons->query("SELECT * FROM blog ORDER BY id ASC");
                            $totrec=$sqln->num_rows;


                            $sqlt=$cons->query("SELECT * FROM blog ORDER BY id DESC LIMIT $offset, $reclimit");
                            while($rot=$sqlt->fetch_object()){
                            ?>
                            <tr class="">
                              <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                              <td class="justify-content-center"><img src="../assets/img/blog/<?=$rot->coverimage?>" class="img-circle shadow-sm" style="height: 50px; width: 50px;"></td>
                              <td class="text-left"><?=truncateText(htmlspecialchars_decode($rot->headline),140)?></td>
                              <td class="text-left"><?=truncateText(htmlspecialchars_decode($rot->description),140)?></td>
                              <td class="text-left"><?=abbr($rot->postedby)?></td>
                              <td class="text-left" nowrap=""><?=date('jS M, Y H:i:s', strtotime($rot->created_at))?></td>
                              <td nowrap="nowrap" class="d-flex text-left justify-content-start">
                                <button type="button" class="btn btn-primary btn-sm rounded-0 mr-2" data-toggle="modal" data-target="#modal-add" title="Edit" onclick="javascript: 
                                  document.getElementById('refEdit').value='<?=$rot->id?>'; 
                                  document.getElementById('formEdit').submit(); 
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
                        <a class="page-link" href="./blog?pg=<?=($pg-2)?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./blog?pg=<?=$pg?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
                      </li>
                    </ul>
                  </div>

                </div>
              </div>
            </div>
          </div>

        </div>
      </section>

      <form method="post" id="formEdit">
        <input type="hidden" name="refEdit" id="refEdit">
      </form>

      <form method="post" id="formAdd">
        <input type="hidden" name="refAdd" id="refAdd">
      </form>


      <div class="modal fade" id="modal-add">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <form method="post" id="form-add" enctype="multipart/form-data">
              <div class="modal-header">
                <h4 class="modal-title">BLOG</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <?php 
                $found = false;
                if(isset($_POST['refEdit'])){
                  $refID=clean($_POST['refEdit']);

                  $sqy=$cons->query("SELECT * FROM blog WHERE id='$refID'");
                  $roy=$sqy->fetch_object();

                  if($sqy->num_rows > 0){
                    $found = true;
                  }
                }
                ?>
                <div class="row">
                  <div class="form-group col-md-12 mb-5 text-center">
                    <div class="input-group justify-content-center">
                      <canvas id="logo-canvas" class="border rounded shadow card-img <?=(($found)?'d-none':'')?>" style="width: 100%; height: 420px;"></canvas>
                      <img src="<?=(($found)?'../assets/img/blog/'.$roy->coverimage:'')?>" style="width: 100%; height: 420px;" class="card-img rounded border <?=(($found)?'':'d-none')?>" id="logo-img-x"> 
                      <button type="button" class="input-group-append input-group-text bg-info position-absolute img-circle justify-content-center" style="height: 60px; width: 60px; bottom: -20px; left: 46%; cursor: pointer;" id="imgIconx" onclick="javascript: document.getElementById('tlogo').click();">
                        <i class="fa fa-camera"></i>
                      </button>
                    </div>
                    <input type="file" name="tlogo" id="tlogo" class="form-control rounded-0 d-none" placeholder="Photo">
                    <label class="mt-4">Cover Image</label>
                  </div>

                  <div class="form-group col-md-12">
                    <label>Headline</label>
                    <input type="text" name="headline" id="headline" class="form-control rounded-0" value="<?=(($found)?$roy->headline:'')?>" placeholder="Headline" required="required">
                  </div>

                  <div class="form-group col-md-12">
                    <label>Short Description</label>
                    <input type="text" name="descr" id="descr" class="form-control rounded-0" value="<?=(($found)?$roy->description:'')?>" placeholder="Short Description" required="required">
                  </div>

                  <div class="form-group col-md-12">
                    <label>Category</label>
                    <input type="text" name="category" id="category" class="form-control rounded-0" placeholder="Sport, Education, Technology, etc" required="required" value="<?=(($found)?$roy->category:'')?>">
                  </div>

                  <div class="form-group col-md-12">
                    <label>Details</label>
                    <textarea name="detail" id="detail" class="form-control rounded-0 textarea" placeholder="Your detail here..." required="required"><?=(($found)?$roy->details:'')?></textarea>
                  </div>
                 
                </div>
              </div>
              <div class="modal-footer justify-content-end">
                <input type="hidden" name="ref" id="ref" value="<?=(($found)?$roy->id:'')?>">
                <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnBlog">Save</button>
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
                <h4 class="modal-title">DELETE BLOG</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-xl">
                  ARE YOU SURE YOU WANT TO REMOVE BLOG?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref2" id="ref2">
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemoveBlog">YES</button>
              </div>
            </form>
          </div>
        </div>
      </div>



<script type="text/javascript">
  <?php if(isset($_POST['refEdit']) || isset($_POST['refAdd'])){?>
    $('#modal-add').modal('toggle');
  <?php }?>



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