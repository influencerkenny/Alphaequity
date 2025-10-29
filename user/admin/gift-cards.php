<?php 
  function generateCode(){
    $let =array('0', '1', 'A', '2', 'B', '3', 'C', '4', 'D', '5', 'E', '6', 'F', '7', 'G', '8', 'H', '9', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z');
    $r=0;
    $x=0;
    $ccode='';
    while($x < 16){
      if($r == 4){
        $ccode .= '-';
        $r=0;
      }

      $ccode .= $let[array_rand($let)];

      $x++;
      $r++;
    }

    return $ccode;
  }

  if(isset($_POST['ref2'])){
    $ref=clean($_POST['ref2']);

    $sq=$cons->query("DELETE FROM giftcard WHERE md5(id)='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> Gift Card has been removed successfully!
                         </div>';
      $res['status']='success';
      $res['message']='Gift Card has been removed successfully';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./gift-cards";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Gift Card could not be removed!
                         </div>';
                         
      $res['status']='error';
      $res['message']='Gift Card could not be removed';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./gift-cards";</script>');
    }
  }


  if(isset($_POST['giftcode'])){
    $gcode=clean($_POST['giftcode']);
    $gcur=clean($_POST['currency_code']);
    $gamt=str_replace(array(' ',','), '', clean($_POST['amount']));

    $squu=$cons->query("INSERT INTO giftcard SET 
      code='$gcode', 
      currency='$gcur', 
      amount='$gamt', 
      created_at=NOW()
    ");

    if($squu){
      $_SESSION['alert']='<div class="alert alert-success">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fas fa-times"></i></button>
                            <i class="fas fa-check-circle mr-3 mb-1"></i> GIFT CARD HAS BEEN CREATED SUCCESSFULLY!
                         </div>';
      $res['status']='success';
      $res['message']='GIFT CARD HAS BEEN CREATED SUCCESSFULLY!';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./gift-cards";</script>');
      exit();
    }
    else{
      $_SESSION['alert']='<div class="alert alert-info">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> UNABLE TO CREATE GIFT CARD!
                         </div>';
      $res['status']='error';
      $res['message']='UNABLE TO CREATE GIFT CARD!';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./gift-cards";</script>');
      exit();
    }
  }


  $sqlr=$cons->query("SELECT * FROM giftcard");
  $ror=$sqlr->fetch_object();
  if($sqlr->num_rows == 0){
    ?>
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h3 class="m-0 text-shadow">Gift Card</h3>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active">Gift Card</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row mb-5 mt-5">
          <div class="col-12">
            <div class="col-12 text-right mb-3">
              <button type="button" class="btn btn-primary rounded-0 btnCreateCard" id="btnCreateCard">
                Create Card <i class="fas fa-plus ml-1"></i>
              </button>
            </div>

            <div class="alert alert-info text-center">
              <span class="fas fa-info-circle fa-4x"></span>
              <div class="mt-3 lead">
                YOU DO NOT HAVE GIFT CARD!
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <?php 
  }
  else{ 

    if(isset($_SESSION['msg'])){
      echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
      unset($_SESSION['msg']); 
    }
    ?>
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h3 class="m-0 text-shadow">Gift Card</h3>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active">Gift Card</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
          <div class="row mt-1">
            <div class="col-12">
              <div class="col-12 text-right">
                <button type="button" class="btn btn-primary rounded-0 btnCreateCard mb-3" id="btnCreateCard">
                  Create Card <i class="fas fa-plus ml-1"></i>
                </button>
              </div>

              <div class="card">
                <div class="card-body">

                  <?php 
                    ?>

                    <div class="mt-1">
                      <div class="table-responsive overflow-auto pl-md-4 pr-md-4" style="max-height: 400px;">
                        <table class="table table-sm table-striped table-bordered w-100 tabTable2">
                          <thead>
                                <tr>
                                  <th width="2%" nowrap="nowrap">S/N</th>
                                  <th>CODE</th>
                                  <th width="5%" nowrap="nowrap">CURRENCY</th>
                                  <th class="text-right" width="15%" nowrap="nowrap">AMOUNT</th>
                                  <th>STATUS</th>
                                  <th class="text-center" width="5%" nowrap="nowrap">ACTION</th>
                                </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $sn=1;

                            $sql2=$cons->query("SELECT *, (SELECT currency_code FROM currencies WHERE id=giftcard.currency) AS ccode FROM giftcard ORDER BY id DESC");
                            $sn=1;
                            while($row=$sql2->fetch_object()){
                              if((int)$row->status == 0){
                                $sta='VALID';
                              }
                              else{
                                $sta='<span class="badge badge-danger">INVALID</span>';
                              }
                              ?>
                              <tr>
                                <td><?=$sn?></td>
                                <td class="text-left"><?=$row->code?></td>
                                <td class="text-left"><?=$row->ccode?></td>
                                <td class="text-right"><?=number_format($row->amount,2)?></td>
                                <td><?=$sta?></td>
                                <td class="text-center">
                                  <button type="button" class="btn btn-danger btn-sm rounded-0 btnDel" id="btnDel<?=md5($row->id)?>" value="<?=md5($row->id)?>">
                                    <i class="fas fa-times"></i>
                                  </button>
                                </td>
                              </tr>
                              <?php 
                              $sn++;  
                            }
                            ?>
                          </tbody>
                        </table>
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
  ?>

    <div class="modal fade" id="modal-giftcard" data-backdrop="static" data-keyboard="true" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <form method="post" onsubmit="javascript: document.getElementById('loadingx').classList.remove('fa-gift'); document.getElementById('loadingx').classList.add('fa-spinner'); document.getElementById('loadingx').classList.remove('fa-spin'); document.getElementById('btnCreate').setAttribute('disabled', true); document.getElementById('btnCloseModal').setAttribute('disabled', true); document.getElementById('btnCloseModal2').setAttribute('disabled', true);">

            <div class="modal-header">
              <h6 class="modal-title">CREATE GIFT CARD</h6>
              <button type="button" class="close btnCloseModal" id="btnCloseModal2" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="pl-4 pr-4">
                <div class="row">
                  <div class="col-12">
                    
                    <div class="form-group col-12 col-md-12">
                      <label class="lead font-weight-normal">Code <span class="text-danger">*</span></label>
                      <input type="text" class="form-control rounded-0 h-45" name="giftcode" id="giftcode" required="required" value="<?=generateCode()?>" readonly>
                    </div>
                    
                    <div class="form-group col-12 col-md-12">
                      <label class="lead font-weight-normal">Currency <span class="text-danger">*</span></label>
                      <select class="custom-select rounded-0 h-45" name="currency_code" id="currency_code" required="required">
                        <option value="" selected="selected">Select</option>
                        <?php 
                          $sqb=$cons->query("SELECT * FROM currencies WHERE currency_code='USD' OR currency_code='EUR' ORDER BY currency_code ASC");
                          while($rob=$sqb->fetch_object()){
                            echo '<option value="'.$rob->id.'">'.$rob->currency_code.'</option>';
                            $r++;
                          }
                        ?>
                      </select>
                    </div>

                    <div class="form-group col-12 col-md-12">
                      <label class="lead font-weight-normal">Amount <span class="text-danger">*</span></label>
                      <input type="text" class="form-control rounded-0 numonly h-45" name="amount" id="amount" required="required" placeholder="0.00">
                    </div>
                    
                  </div>
                </div>

              </div>
            </div>
            <div class="modal-footer justify-content-center">
              <input type="hidden" name="refid" id="refid" value="">
              <button type="submit" class="btn btn-primary btn-lg rounded-0 pl-5 pr-5" name="btnCreate" id="btnCreate">CREATE CARD<i class="fas fa-gift ml-2" id="loadingx"></i></button>
              <button type="button" class="btn btn-default btn-lg rounded-0 pl-5 pr-5 btnCloseModal" data-dismiss="modal" id="btnCloseModal">CLOSE</button>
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
                <h4 class="modal-title">DELETE</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-lg">
                  ARE YOU SURE YOU WANT TO REMOVE GIFT CARD?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref2" id="ref2">
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemove">YES</button>
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal">NO</button>
              </div>
            </form>
          </div>
        </div>
      </div>

  <script type="text/javascript">
    $('.numonly').ForceNumericOnly();

    $('.btnCreateCard').click(function(){
      $('#modal-giftcard').modal('toggle');
    });

    $('.btnDel').click(function(){
      var id=this.value;
      $('#ref2').val(id);
      $('#modal-remove').modal('toggle');
    });

  </script>

