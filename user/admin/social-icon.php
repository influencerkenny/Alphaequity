<?php 
$res=array();
  if(isset($_POST['btnRemoveIcon'])){
    $ref=clean($_POST['ref2']);
    $sq=$cons->query("DELETE FROM social_media WHERE id='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> Social Icon has been removed successfully!
                         </div>';
      $res['status']='success';
      $res['message']='Social Icon has been removed successfully';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./social-icon";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Social Icon could not be removed!
                         </div>';
                         
      $res['status']='error';
      $res['message']='Social Icon could not be removed';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./social-icon";</script>');
    }
  }


  if(isset($_POST['btnSocialIcon'])){
    $title=sentence(clean($_POST['atitle']));
    $icon=addslashes($_POST['aicon']);
    $url=lower(clean($_POST['aurl']));

    $ref=clean($_POST['ref']);

    if(empty($ref)){
      $sq=$cons->query("SELECT * FROM social_media WHERE title='$title'");
      if($sq->num_rows > 0){
        $_SESSION['alert']='<div class="alert alert-info">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Social Icon already exists!
                           </div>';
        $res['status']='error';
        $res['message']='Social Icon already exists';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./social-icon";</script>');
      }
      else{
        $sqw=$cons->query("INSERT INTO social_media SET 
          title='$title', 
          icons='$icon', 
          url='$url', 
          created_at=NOW()
        ");

        if($sqw){
          $_SESSION['alert']='<div class="alert alert-success">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-check mr-3 mb-1"></i> Social Icon has been added successfully!
                             </div>';
          $res['status']='success';
          $res['message']='Social Icon has been added successfully';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./social-icon";</script>');
        }
        else{
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Social Icon could not be added!
                             </div>';
          $res['status']='error';
          $res['message']='Social Icon could not be added';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./social-icon";</script>');
        }
      }
    }
    else{
      $sqw=$cons->query("UPDATE social_media SET 
        title='$title', 
        icons='$icon', 
        url='$url', 
        updated_at=NOW()
        WHERE id='$ref'
      ");

      if($sqw){
        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> Social Icon has been updated successfully!
                           </div>';
        $res['status']='success';
        $res['message']='Social Icon has been updated successfully';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./social-icon";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Social Icon could not be updated!
                           </div>';
        $res['status']='error';
        $res['message']='Social Icon could not be updated';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./social-icon";</script>');
      }
    }
  }
?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Social Icon</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Social Icon</li>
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
                  <h3 class="card-title font-weight-bold">Social Icon</h3>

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
                            <th>TITLE</th>
                            <th class="text-center" width="auto">ICON</th>
                            <th class="text-left">URL</th>
                            <th nowrap="nowrap" width="5%">ACTION</th>
                          </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $j=($offset+1);
                            $sqln=$cons->query("SELECT * FROM social_media ORDER BY id ASC");
                            $totrec=$sqln->num_rows;


                            $sqlt=$cons->query("SELECT * FROM social_media ORDER BY title ASC LIMIT $offset, $reclimit");
                            while($rot=$sqlt->fetch_object()){
                            ?>
                            <tr class="">
                              <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                              <td><?=$rot->title?></td>
                              <td class="text-center"><?=html_entity_decode($rot->icons)?></td>
                              <td class="text-left"><?=$rot->url?></td>
                              <td nowrap="nowrap" class="d-flex text-left justify-content-start" style="@media print{display: none;}">
                                <button type="button" class="btn btn-primary btn-sm rounded-0 mr-2" data-toggle="modal" data-target="#modal-add" onclick="javascript: 
                                  document.getElementById('atitle').value='<?=$rot->title?>'; 
                                  document.getElementById('aicon').value='<?=htmlentities($rot->icons)?>'; 
                                  document.getElementById('aurl').value='<?=$rot->url?>'; 
                                  document.getElementById('ref').value='<?=$rot->id?>'; ">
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
                        <a class="page-link" href="./charges?pg=<?=($pg-2)?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./charges?pg=<?=$pg?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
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
            <form method="post" id="form-add">
              <div class="modal-header">
                <h4 class="modal-title">Social Icon</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="form-group col-md-12">
                    <label>Title</label>
                    <input type="text" name="atitle" id="atitle" class="form-control rounded-0" placeholder="Title" required="required">
                  </div>

                  <div class="form-group col-md-12">
                    <label>Icon</label>
                    <div class="input-group has_append">
                      <input type="text" name="aicon" id="aicon" class="form-control rounded-0 icon" placeholder="Social Media Icon" required="required">
                      <span class="input-group-append">
                        <button class="btn btn-outline-secondary input-group-text bg-light iconPicker" data-icon="fas fa-home" role="iconpicker"></button>
                      </span>
                    </div>
                  </div>

                  <div class="form-group col-md-12">
                    <label>URL/Link</label>
                    <input type="text" name="aurl" id="aurl" class="form-control rounded-0" placeholder="https://facebook.com/" required="required">
                  </div>
                 
                </div>
              </div>
              <div class="modal-footer justify-content-end">
                <input type="hidden" name="ref" id="ref">
                <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnSocialIcon">Save</button>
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
                <h4 class="modal-title">Remove Social Icon</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-xl">
                  ARE YOU SURE YOU WANT TO REMOVE SOCIAL ICON?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref2" id="ref2">
                <button type="button" class="btn btn-primary rounded-0 pl-5 pr-5" data-dismiss="modal">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemoveIcon">YES</button>
              </div>
            </form>
          </div>
        </div>
      </div>
