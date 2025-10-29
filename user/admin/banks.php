<?php 
  if(isset($_POST['__updateBanks'])){
    $banks=json_decode(getBanks(), true);
    $r=0; 

    while($r < count($banks['data'])){
      $id=$banks['data'][$r]['id'];
      $code=$banks['data'][$r]['code'];
      $bank=$banks['data'][$r]['name'];
      $country='NG';
      $digits='10';

      $sq=$cons->query("SELECT * FROM banks WHERE bkid='$id' AND bkcode='$code'");
      if($sq->num_rows == 0){
        $sql=$cons->query("INSERT INTO banks SET bkid='$id', bkcode='$code', bkname='$bank', country='$country', digit_length='$digits'");
      }
      $r++;
    }

    if($r > 0){
      $_SESSION['alert']='<div class="alert alert-success">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check-circle mr-3 mb-1"></i> Updated successfully!
                         </div>';
      die('<script>window.location.href="./banks";</script>');
    }
  }



  if(isset($_POST['btnRemoveBank'])){
    $ref=clean($_POST['ref2']);
    $sq=$cons->query("DELETE FROM banks WHERE id='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> Bank has been removed successfully!
                         </div>';
      die('<script>window.location.href="./banks";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Bank could not be removed!
                         </div>';
      die('<script>window.location.href="./banks";</script>');
    }
  }


  if(isset($_POST['btnBank'])){
    $country=upper(clean($_POST['country']));
    $ccode=clean($_POST['bkcode']);
    $id=clean($_POST['bkid']);
    $bank=sentence(clean($_POST['bkname']));
    $digits=clean($_POST['bkno']);

    //echo $_POST['isactive']; exit();
    $ref=clean($_POST['ref']);

    if(empty($ref)){
      $sq=$cons->query("SELECT * FROM banks WHERE (bkid='$id' AND bkcode='$ccode') OR bkname='$bkname'");
      if($sq->num_rows > 0){
          $_SESSION['alert']='<div class="alert alert-info">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Bank already exists!
                             </div>';
          die('<script>window.location.href="./banks";</script>');
      }
      else{
        $sqw=$cons->query("INSERT INTO banks SET 
          country='$country', 
          bkcode='$ccode', 
          bkid='$id', 
          bkname='$bank', 
          digit_length='$digits', 
          created_at=NOW()
        ");

        if($sqw){
          $newid=$cons->insert_id;
          /////////////////NOTIFICATION MESSAGE
          $subject='New Bank Added';
          $msgbox='<strong><h2><u>New Currency</u></h2></strong><br />
                      <small style="font-size: 16px;">New Bank ($bank) has been added successfully by $username</small>';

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
                                <i class="fas fa-check mr-3 mb-1"></i> Bank has been added successfully!
                             </div>';
          die('<script>window.location.href="./banks";</script>');
        }
        else{
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Bank could not be added!
                             </div>';
          die('<script>window.location.href="./banks";</script>');
        }
      }
    }
    else{
      $sqw=$cons->query("UPDATE banks SET 
        country='$country', 
        bkcode='$ccode', 
        bkid='$id', 
        bkname='$bank', 
        digit_length='$digits', 
        updated_at=NOW() 
        WHERE id='$ref'
      ");

      if($sqw){
        /////////////////NOTIFICATION MESSAGE
        $subject='Bank Updated';
        $msgbox='<strong><h2><u>Currency Updated</u></h2></strong><br />
                    <small style="font-size: 16px;">New Bank ($bank) has been modified successfully by $username</small>';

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
                              <i class="fas fa-check mr-3 mb-1"></i> Bank has been updated successfully!
                           </div>';
        die('<script>window.location.href="./banks";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Bank could not be updated!
                           </div>';
        die('<script>window.location.href="./banks";</script>');
      }
    }
  }
?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Banks</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Banks</li>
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
              <?php if(isset($_SESSION['alert'])){echo $_SESSION['alert']; unset($_SESSION['alert']);}?>
              <div class="text-right mb-3">
                <div class="w-100">
                  <form method="post" onsubmit="javascript: document.getElementById('loading').classList.add('fa-spin');  document.getElementById('btnAutoupdate').setAttribute('disabled', true); document.getElementById('btnNew').setAttribute('disabled', true);">
                    <button type="button" id="btnNew" class="btn btn-primary rounded-0" data-toggle="modal" data-target="#modal-add" onclick="javascript: 
                      document.getElementById('form-add').reset(); 
                      document.getElementById('ref').value=''; 
                      document.getElementById('modal-title').innerHTML='Add Bank';">
                      <i class="fas fa-plus"></i> Add New
                    </button>

                    <input type="hidden" name="__updateBanks" value="yes">
                    <button type="submit" id="btnAutoupdate" name="btnAutoupdate" class="btn btn-primary rounded-0">
                      Auto-Update <i class="fas fa-sync-alt" id="loading"></i>
                    </button>
                  </form>
                </div>
              </div>

              <div class="card">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">Banks</h3>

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

                          <table id="tabxTable" class="table table-sm table-hover table-striped">
                          <thead>
                          <tr>
                            <th width="2%">SN</th>
                            <th class="text-left">ID</th>
                            <th class="text-left">CODE</th>
                            <th class="text-left">NAME</th>
                            <th class="text-left">ACCOUNT NO. LENGTH</th>
                            <th>COUNTRY/CODE</th>
                            <th>&emsp;</th>
                          </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $j=($offset+1);
                            $sqln=$cons->query("SELECT * FROM banks ORDER BY bkname ASC");
                            $totrec=$sqln->num_rows;


                            $sqlt=$cons->query("SELECT * FROM banks ORDER BY bkname ASC LIMIT $offset, $reclimit");
                            while($rot=$sqlt->fetch_object()){
                            ?>
                            <tr class="">
                              <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                              <td class="text-left"><?=$rot->bkid?></td>
                              <td class="text-left"><?=$rot->bkcode?></td>
                              <td class="text-left"><?=$rot->bkname?></td>
                              <td class="text-left"><?=$rot->digit_length?></td>
                              <td><?=$rot->country?></td>
                              <td nowrap="nowrap" class="d-flex text-right justify-content-end">
                                <button type="button" class="btn btn-primary btn-sm rounded-0 mr-2" data-toggle="modal" data-target="#modal-add" onclick="javascript: 
                                  document.getElementById('country').value='<?=$rot->country?>'; 
                                  document.getElementById('bkid').value='<?=$rot->bkid?>'; 
                                  document.getElementById('bkcode').value='<?=$rot->bkcode?>'; 
                                  document.getElementById('bkname').value='<?=$rot->bkname?>'; 
                                  document.getElementById('bkno').value='<?=$rot->digit_length?>'; 
                                  document.getElementById('modal-title').innerHTML='Update Bank';
                                  document.getElementById('ref').value='<?=$rot->id?>';">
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
                        <a class="page-link" href="./banks?pg=<?=($pg-2)?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./banks?pg=<?=$pg?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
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
            <form method="post" id="form-add">
              <div class="modal-header">
                <h4 class="modal-title" id="modal-title">Add Bank</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="form-group col-md-6 col-6">
                    <label>Bank ID</label>
                    <div class="input-group">
                      <input type="text" name="bkid" id="bkid" class="form-control rounded-0" placeholder="Ex: 011" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-code"></i>
                      </span>
                    </div>
                  </div>

                  <div class="form-group col-md-6 col-6">
                    <label>Bank Code</label>
                    <div class="input-group">
                      <input type="text" name="bkcode" id="bkcode" class="form-control rounded-0" placeholder="Ex: 110" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-code"></i>
                      </span>
                    </div>
                  </div>

                  <div class="form-group col-md-12 col-12">
                    <label>Bank Name</label>
                    <div class="input-group">
                      <input type="text" name="bkname" id="bkname" class="form-control rounded-0" placeholder="Ex: Access Bank Plc" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-home"></i>
                      </span>
                    </div>
                  </div>

                  <div class="form-group col-md-6 col-6">
                    <label>Account No. Length</label>
                    <div class="input-group">
                      <input type="number" name="bkno" id="bkno" class="form-control rounded-0" placeholder="Ex: 10" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-number"></i>
                      </span>
                    </div>
                  </div>

                  <div class="form-group col-md-6 col-6">
                    <label>Country Code</label>
                    <div class="input-group">
                      <input type="text" name="country" id="country" class="form-control rounded-0" placeholder="Ex: NG" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fa fa-flag"></i>
                      </span>
                    </div>
                  </div>

                  
                </div>
              </div>
              <div class="modal-footer justify-content-end">
                <input type="hidden" name="ref" id="ref">
                <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnBank">Save</button>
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
                <h4 class="modal-title">Remove Bank</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-xl">
                  ARE YOU SURE YOU WANT TO REMOVE BANK?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref2" id="ref2">
                <button type="button" class="btn btn-primary rounded-0 pl-5 pr-5" data-dismiss="modal">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemoveBank">YES</button>
              </div>
            </form>
          </div>
        </div>
      </div>
