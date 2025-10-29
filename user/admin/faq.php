<?php 
$res=array();
  if(isset($_POST['btnCategory'])){
    $catn=upper(clean($_POST['catn']));
    $sqd=$cons->query("SELECT * FROM faq_category WHERE title='$catn'");
    
    if($sqd->num_rows > 0){
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Category Already Exist!
                         </div>';
      $res['status']='error';
      $res['message']=upper('Category Already Exist!');

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./faq";</script>');
    }
    else{
      $sqw=$cons->query("INSERT INTO faq_category SET 
        title='$catn'
      ");

      if($sqw){
        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> Category has been created successfully!
                           </div>';
        $res['status']='success';
        $res['message']=upper('Category has been created successfully');

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./faq";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Category could not be created!
                           </div>';
        $res['status']='error';
        $res['message']=upper('Category could not be created');

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./faq";</script>');
      }
    }
  }


  if(isset($_POST['btnRemoveFAQ'])){
    $ref=clean($_POST['ref2']);

    if(!empty($paging)){
      $pgg='?pg='.explode('=', explode('&',clean($paging))[0])[1].'&';
    }
    else{
      $pgg='';
    }

    $sq=$cons->query("DELETE FROM faqs WHERE id='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> FAQ has been removed successfully!
                         </div>';
      $res['status']='success';
      $res['message']='FAQ has been removed successfully';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./faq'.$pgg.'";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> FAQ could not be removed!
                         </div>';
                         
      $res['status']='error';
      $res['message']='FAQ could not be removed';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./faq'.$pgg.'";</script>');
    }
  }


  if(isset($_POST['btnFAQ'])){
    $cat=clean($_POST['cat']);
    $qst=addslashes(trim($_POST['qst']));
    $ans=addslashes(trim($_POST['ans']));

    $ref=clean($_POST['ref']);

    if(empty($ref)){
      $sqw=$cons->query("INSERT INTO faqs SET 
        question='$qst', 
        answer='$ans', 
        category='$cat', 
        created_at=NOW()
      ");

      if(!$sqw){
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> FAQ could not be posted!
                           </div>';
        $res['status']='error';
        $res['message']='FAQ could not be posted!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./faq";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> FAQ has been posted successfully!
                           </div>';
        $res['status']='success';
        $res['message']=upper('FAQ has been posted successfully');

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./faq";</script>');
      }
    }
    else{
      $sqw=$cons->query("UPDATE faqs SET 
        question='$qst', 
        answer='$ans', 
        category='$cat', 
        updated_at=NOW() 
        WHERE id='$ref'
      ");

      if(!$sqw){
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> FAQ could not be posted!
                           </div>';
        $res['status']='error';
        $res['message']='FAQ could not be posted!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./faq";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> FAQ has been posted successfully!
                           </div>';
        $res['status']='success';
        $res['message']=upper('FAQ has been posted successfully');

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./faq";</script>');
      }
    }
  }



  if(isset($_POST['btnSaveFAQ'])){
    $title=clean($_POST['atitle']);
    $heading=addslashes($_POST['aheading']);
    $subheading=addslashes($_POST['subheading']);

    $sq=$cons->query("SELECT * FROM faq_section");
    if($sq->num_rows == 0){
      $sqw=$cons->query("INSERT INTO faq_section SET 
        id='1', 
        title='$title', 
        heading='$heading', 
        subheading='$subheading', 
        created_at=NOW()
      ");

      if($sqw){
        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> FAQ Section has been saved successfully!
                           </div>';
        $res['status']='success';
        $res['message']='FAQ SECTION HAS BEEN SAVED SUCCESSFULLY!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./faq";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> FAQ Section could not be saved!
                           </div>';
        $res['status']='error';
        $res['message']='FAQ SECTION COULD NOT BE SAVED!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./faq";</script>');
      }
    }
    else{
      $sqw=$cons->query("UPDATE faq_section SET 
        title='$title', 
        heading='$heading', 
        subheading='$subheading', 
        updated_at=NOW() 
        WHERE id='1'
      ");

      if($sqw){
        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> FAQ Section has been updated successfully!
                           </div>';
        $res['status']='success';
        $res['message']='FAQ SECTION HAS BEEN UPDATED SUCCESSFULLY!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./faq";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> FAQ Section could not be updated!
                           </div>';
        $res['status']='error';
        $res['message']='FAQ SECTION COULD NOT BE UPDATED!';

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./faq";</script>');
      }
    }
  }

?>

    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">FAQ Section</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active">FAQ</li>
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

              $sqnn=$cons->query("SELECT * FROM faq_section LIMIT 1");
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
                <form method="post" onsubmit="javascript: document.getElementById('btnSaveFAQ').innerHTML='SAVING... <i class=\'fa fa-spinner fa-spin\'></i>'; document.getElementById('btnSaveFAQ').setAttribute('readonly', true);">
                  <div class="card-header">
                    <h3 class="card-title font-weight-bold">FAQ Section</h3>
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
                            <input type="text" name="atitle" id="atitle" class="form-control rounded-0" value="<?=(($exists)?$ron->title:'FAQ')?>" placeholder="BLOG" required>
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
                    <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnSaveFAQ" id="btnSaveFAQ">
                      SAVE
                    </button>
                  </div>
                </form>
              </div>

              <div class="card">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">FAQs</h3>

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
                            <th class="text-left">CATEGORY</th>
                            <th class="text-left">QUESTION</th>
                            <th class="text-left">ANSWER</th>
                            <th class="text-left">DATE/TIME</th>
                            <th nowrap="nowrap" width="5%">ACTION</th>
                          </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $j=($offset+1);
                            $sqln=$cons->query("SELECT * FROM faqs ORDER BY id ASC");
                            $totrec=$sqln->num_rows;


                            $sqlt=$cons->query("SELECT faqs.*, (SELECT title FROM faq_category WHERE id=faqs.category) AS cat FROM faqs ORDER BY id DESC LIMIT $offset, $reclimit");
                            while($rot=$sqlt->fetch_object()){
                            ?>
                            <tr class="">
                              <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                              <td class="text-left"><?=truncateText(htmlspecialchars_decode($rot->cat),140)?></td>
                              <td class="text-left"><?=truncateText(htmlspecialchars_decode($rot->question),140)?></td>
                              <td class="text-left"><?=truncateText(htmlspecialchars_decode($rot->answer),140)?></td>
                              <td class="text-left" nowrap=""><?=date('jS M, Y H:i:s', strtotime($rot->created_at))?></td>
                              <td nowrap="nowrap" class="d-flex text-left justify-content-start">
                                <button type="button" class="btn btn-primary btn-sm rounded-0 mr-2" title="Edit" onclick="javascript: 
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
                        <a class="page-link" href="./faq?pg=<?=($pg-2)?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./faq?pg=<?=$pg?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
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
              <div class="modal-header">
                <h4 class="modal-title">FAQs</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <?php 
                $found = false;
                if(isset($_POST['refEdit'])){
                  $refID=clean($_POST['refEdit']);

                  $sqy=$cons->query("SELECT * FROM faqs WHERE id='$refID'");
                  $roy=$sqy->fetch_object();

                  if($sqy->num_rows > 0){
                    $found = true;
                  }
                }
                ?>
                <div class="row">
                  <div class="card card-body mb-5">
                    <form method="post">
                      <label class="text-uppercase">New Category</label>
                      <div class="input-group justify-content-start">
                        <input type="text" name="catn" id="catn" class="form-control rounded-0" placeholder="Ex: Deposit, Transfer, Request, etc" required="required">
                        <span class="input-group-append">
                          <button type="submit" class="input-group-text bg-info" name="btnCategory">
                            CREATE <i class="fas fa-external-link-alt ml-3"></i>
                          </button>
                        </span>
                      </div>

                      <?php if(isset($_POST['refAdd'])){?>
                        <input type="hidden" name="refAdd" id="refAdd" value="<?=(isset($_POST['refAdd'])?$_POST['refAdd']:'')?>">
                      <?php }elseif(isset($_POST['refEdit'])){?>
                        <input type="hidden" name="refEdit" id="refEdit" value="<?=(isset($_POST['refEdit'])?$_POST['refEdit']:'')?>">
                      <?php }?>
                    </form>
                  </div>

                  <div class="card card-body">
                    <h5 class="font-weight-bold mb-4">ADD/EDIT FAQ</h5>
                    <form method="post" id="form-add" enctype="multipart/form-data">
                      <div class="form-group col-md-12">
                        <label class="text-uppercase">Category</label>
                        <select name="cat" class="custom-select rounded-0">
                          <option value="" selected="selected">Select</option>
                          <?php 
                          $sqv=$cons->query("SELECT * FROM faq_category ORDER BY title ASC");
                          while($rov=$sqv->fetch_object()){
                          ?>
                            <option value="<?=$rov->id?>" <?=(($found && $rov->id==$roy->category)?'selected="selected"':'')?>><?=$rov->title?></option>
                          <?php 
                          }
                          ?>
                        </select>
                      </div>

                      <div class="form-group col-md-12">
                        <label class="text-uppercase">Question</label>
                        <input type="text" name="qst" id="qst" class="form-control rounded-0" value="<?=(($found)?$roy->question:'')?>" placeholder="Enter your question here..." required="required">
                      </div>

                      <div class="form-group col-md-12">
                        <label class="text-uppercase">Answer</label>
                        <textarea name="ans" id="ans" class="form-control rounded-0 textarea" placeholder="Your answer here..." required="required"><?=(($found)?$roy->answer:'')?></textarea>
                      </div>

                      <div class="modal-footer justify-content-end">
                        <input type="hidden" name="ref" id="ref" value="<?=(($found)?$roy->id:'')?>">
                        <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnFAQ">POST</button>
                        <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal">Close</button>
                      </div>
                    </form>
                  </div>

                </div>
              </div>
          </div>
        </div>
      </div>




      <div class="modal fade" id="modal-remove">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post">
              <div class="modal-header">
                <h4 class="modal-title">DELETE FAQ</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-xl">
                  ARE YOU SURE YOU WANT TO REMOVE FAQ?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref2" id="ref2">
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemoveFAQ">YES</button>
              </div>
            </form>
          </div>
        </div>
      </div>



<script type="text/javascript">
  $(document).ready(function(e){
    'use strict';

    <?php if(isset($_POST['refEdit']) || isset($_POST['refAdd'])){?>
      $('#modal-add').modal('toggle');
    <?php }?>
  });
</script>