<?php 
  if(isset($_POST['btnRemoveCurrency'])){
    $ref=clean($_POST['ref2']);
    $sq=$cons->query("DELETE FROM currencies WHERE id='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> Currency has been removed successfully!
                         </div>';
      die('<script>window.location.href="./currency";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Currency could not be removed!
                         </div>';
      die('<script>window.location.href="./currency";</script>');
    }
  }


  if(isset($_POST['btnCurrency'])){
    $country=clean($_POST['country']);
    $ccode=clean($_POST['ccode']);
    $csymbol=clean($_POST['csymbol']);
    $ctype=clean($_POST['ctype']);
    $crate=str_replace(',', '', clean($_POST['crate']));

    if(isset($_POST['isactive'])){
      $isactive=1;
    }
    else{
      $isactive=0;
    }

    if(isset($_POST['isdefault'])){
      $isdefault=1;
    }
    else{
      $isdefault=0;
    }
    //echo $_POST['isactive']; exit();
    $ref=clean($_POST['ref']);

    if(empty($ref)){
      $sq=$cons->query("SELECT * FROM currencies WHERE currency_country='$country'");
      if($sq->num_rows > 0){
          $_SESSION['alert']='<div class="alert alert-info">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Currency already exists!
                             </div>';
          die('<script>window.location.href="./currency";</script>');
      }
      else{
        $sqw=$cons->query("INSERT INTO currencies SET 
          currency_country='$country', 
          currency_code='$ccode', 
          currency_symbol='$csymbol', 
          currency_type='$ctype', 
          rate='$crate', 
          active='$isactive', 
          is_default='$isdefault', 
          created_at=NOW()
        ");

        if($sqw){
          $newid=$cons->insert_id;
          /////////////////NOTIFICATION MESSAGE
          $subject='New Currency Added';
          $msgbox='<strong><h2><u>New Currency</u></h2></strong><br />
                      <small style="font-size: 16px;">New Currency ($country : $ccode) has been added successfully by $username</small>';

          $sqa=$cons->query("INSERT INTO notifications SET 
            userid='1',
            subject='$subject',
            description='$msgbox',
            note_type='4',
            created_at=NOW(), 
            status='0'
          ");



          if((int)$isdefault === 1){
            $sqo=$cons->query("UPDATE currencies SET is_default='0'");
            $sqf=$cons->query("UPDATE currencies SET is_default='1' WHERE id='$newid'");

            //////////UPDATE GENERAL SETTINGS 
            $sqg=$cons->query("UPDATE general_settings SET currency='$newid'");
          }

          $_SESSION['alert']='<div class="alert alert-success">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-check mr-3 mb-1"></i> Currency has been added successfully!
                             </div>';
          die('<script>window.location.href="./currency";</script>');
        }
        else{
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> Currency could not be added!
                             </div>';
          die('<script>window.location.href="./currency";</script>');
        }
      }
    }
    else{
      $sqw=$cons->query("UPDATE currencies SET 
        currency_country='$country', 
        currency_code='$ccode', 
        currency_symbol='$csymbol', 
        currency_type='$ctype', 
        rate='$crate', 
        active='$isactive', 
        is_default='$isdefault', 
        updated_at=NOW() 
        WHERE id='$ref'
      ");

      if($sqw){
        /////////////////NOTIFICATION MESSAGE
        $subject='Currency Updated';
        $msgbox='<strong><h2><u>Currency Updated</u></h2></strong><br />
                    <small style="font-size: 16px;">New Currency ($country : $ccode) has been modified successfully by $username</small>';

        $sqa=$cons->query("INSERT INTO notifications SET 
          userid='1',
          subject='$subject',
          description='$msgbox',
          note_type='4',
          created_at=NOW(), 
          status='0'
        ");


        if((int)$isdefault === 1){
          $sqo=$cons->query("UPDATE currencies SET is_default='0'");
          $sqf=$cons->query("UPDATE currencies SET is_default='1' WHERE id='$ref'");

          //////////UPDATE GENERAL SETTINGS 
          $sqg=$cons->query("UPDATE general_settings SET currency='$ref'");
        }

        $_SESSION['alert']='<div class="alert alert-success">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-check mr-3 mb-1"></i> Currency has been updated successfully!
                           </div>';
        die('<script>window.location.href="./currency";</script>');
      }
      else{
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Currency could not be updated!
                           </div>';
        die('<script>window.location.href="./currency";</script>');
      }
    }
  }
?>

      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Currency</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">currency</li>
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
              <div class="w-100 text-right mb-3">
                <button type="button" class="btn btn-primary rounded-0" data-toggle="modal" data-target="#modal-add" onclick="javascript: 
                  document.getElementById('form-add').reset(); 
                  document.getElementById('ref').value=''; 
                  document.getElementById('isactive').removeAttribute('checked'); 
                  document.getElementById('isdefault').removeAttribute('checked');
                  document.getElementById('modal-title').innerHTML='Add Currency';">
                  <i class="fas fa-plus"></i> Add New
                </button>
              </div>

              <div class="card">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">Currency</h3>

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
                            <th>COUNTRY/CODE</th>
                            <th class="text-left">SYMBOL</th>
                            <th class="text-left">TYPE</th>
                            <th class="text-left">RATE</th>
                            <th class="text-left">DEFAULT</th>
                            <th class="text-left">ACTIVE</th>
                            <th>&emsp;</th>
                          </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $j=($offset+1);
                            $sqln=$cons->query("SELECT * FROM currencies ORDER BY id ASC");
                            $totrec=$sqln->num_rows;


                            $sqlt=$cons->query("SELECT currencies.*, (SELECT country FROM countries WHERE id=currencies.currency_country) AS country FROM currencies ORDER BY country ASC LIMIT $offset, $reclimit");
                            while($rot=$sqlt->fetch_object()){
                            ?>
                            <tr class="">
                              <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                              <td><?=$rot->country.' ('.$rot->currency_code.')'?></td>
                              <td class="text-left"><?=$rot->currency_symbol?></td>
                              <td class="text-left"><?=((int)$rot->currency_type === 1?'FIAT':'CRYPTO')?></td>
                              <td class="text-left"><?=$rot->currency_code.number_format($rot->rate,4).' = 1USD'?></td>
                              <td class="text-left"><?=((int)$rot->is_default === 1?'<span class="badge badge-success w-75 font-weight-normal text-sm">Default</span>':'<span class="badge badge-danger font-weight-normal text-sm w-75">Unused</span>')?></td>
                              <td class="text-left"><?=((int)$rot->active === 1?'<span class="text-sm badge font-weight-normal badge-success w-75">Active</span>':'<span class="badge badge-danger font-weight-normal text-sm w-75">Inactive</span>')?></td>
                              <td nowrap="nowrap" class="d-flex text-right justify-content-end">
                                <button type="button" class="btn btn-primary btn-sm rounded-0 mr-2" data-toggle="modal" data-target="#modal-add" onclick="javascript: 
                                  document.getElementById('ctype').value='<?=$rot->currency_type?>'; 
                                  document.getElementById('crate').value='<?=$rot->rate?>'; 
                                  document.getElementById('country').value='<?=$rot->currency_country?>'; 
                                  document.getElementById('ccode').value='<?=$rot->currency_code?>'; 
                                  document.getElementById('csymbol').value='<?=$rot->currency_symbol?>'; 
                                  <?php if((int)$rot->active===1){?>
                                    document.getElementById('isactive').setAttribute('checked', true);
                                  <?php }else{?>
                                    document.getElementById('isactive').removeAttribute('checked');
                                  <?php }if((int)$rot->is_default===1){?>
                                    document.getElementById('isdefault').setAttribute('checked', true);
                                  <?php }else{?>
                                    document.getElementById('isdefault').removeAttribute('checked');
                                  <?php }?>
                                  document.getElementById('modal-title').innerHTML='Update Currency';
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
                        <a class="page-link" href="./currency?pg=<?=($pg-2)?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./currency?pg=<?=$pg?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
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
                <h4 class="modal-title" id="modal-title">Add Currency</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="row">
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

                  <div class="form-group col-md-6 col-6">
                    <label>Currency Code</label>
                    <div class="input-group">
                      <input type="text" name="ccode" id="ccode" class="form-control rounded-0" placeholder="USD" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-code"></i>
                      </span>
                    </div>
                  </div>

                  <div class="form-group col-md-6 col-6">
                    <label>Currency Symbol</label>
                    <div class="input-group">
                      <input type="text" name="csymbol" id="csymbol" class="form-control rounded-0" placeholder="$" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-dollar-sign"></i>
                      </span>
                    </div>
                  </div>
                  
                  <div class="form-group col-md-6 col-6">
                    <label>Currency Type</label>
                    <div class="input-group">
                      <select name="ctype" id="ctype" class="custom-select rounded-0" required="required">
                        <option value="" selected="selected">Select</option>
                        <option value="1">FIAT</option>
                        <option value="2">CRYPTO</option>
                      </select>
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fab fa-btc"></i>
                      </span>
                    </div>
                  </div>
                  
                  <div class="form-group col-md-6 col-6">
                    <label>Cuurency Rate to 1USD</label>
                    <div class="input-group">
                      <input type="text" name="crate" id="crate" class="form-control rounded-0" placeholder="0.00000000" required="required">
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-dollar-sign"></i>
                      </span>
                    </div>
                  </div>
                  
                  <!-- <div class="form-group col-md-3 col-3">
                    <label>Set as Active</label>
                    <div class="input-group">
                      <select name="isactive" id="isactive" class="custom-select rounded-0" required="required">
                        <option value="" selected="selected">Select</option>
                        <option value="0">NO</option>
                        <option value="1">YES</option>
                      </select>
                      <span class="input-group-append input-group-text bg-light">
                        <i class="fas fa-clock"></i>
                      </span>
                    </div>
                  </div> -->

                  <div class="form-group col-md-3 col-6 text-center">
                    <label class="mt-2">&emsp;</label>
                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                      <input type="checkbox" class="custom-control-input" id="isactive" name="isactive">
                      <label class="custom-control-label font-weight-normal text-uppercase" for="isactive">Set as Active</label>
                    </div>
                  </div>
                  
                  <div class="form-group col-md-3 col-6 text-center text-md-right">
                    <label class="mt-2">&emsp;</label>
                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                      <input type="checkbox" class="custom-control-input" id="isdefault" name="isdefault">
                      <label class="custom-control-label font-weight-normal text-uppercase" for="isdefault">Set as Default</label>
                    </div>
                  </div>
                  
                </div>
              </div>
              <div class="modal-footer justify-content-end">
                <input type="hidden" name="ref" id="ref">
                <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnCurrency">Save</button>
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
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemoveCurrency">YES</button>
              </div>
            </form>
          </div>
        </div>
      </div>
