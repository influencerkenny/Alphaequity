<?php 

  if(isset($_POST['ref2'])){
    $ref=clean($_POST['ref2']);

    $sq=$cons->query("DELETE FROM creditcards WHERE md5(id)='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> Virtual Card has been removed successfully!
                         </div>';
      $res['status']='success';
      $res['message']='Virtual Card has been removed successfully';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./virtual-cards";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> Virtual Card could not be removed!
                         </div>';
                         
      $res['status']='error';
      $res['message']='Virtual Card could not be removed';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./virtual-cards";</script>');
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
?>

  <link rel="stylesheet" href="../assets/css/card.css">

    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h3 class="m-0 text-shadow">Virtual Card</h3>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active">Virtual Card</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <section class="content">
      <div class="container-fluid">
      <?php
        $sqlr=$cons->query("SELECT * FROM creditcards");
        if($sqlr->num_rows == 0){
          ?>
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
                  YOU DO NOT HAVE VIRTUAL CARD!
                </div>
              </div>
            </div>
          </div>
          <?php 
        }
        else{ 
          ?>
          <div class="row mt-1">
            <div class="col-12">
              <div class="col-12 text-right">
                <button type="button" class="btn btn-info btn-sm rounded-0 mb-3" onclick="javascript: window.location.href='./preview-card';">
                    <i class="fas fa-eye mr-2"></i> Preview Card
                </button>
                <button type="button" class="btn btn-primary rounded-0 btnCreateCard mb-3" id="btnCreateCard">
                  Virtual Card <i class="fas fa-credit-card ml-1"></i>
                </button>
              </div>

              <div class="card">
                <div class="card-body">
                    <div class="mt-1">
                      <div class="table-responsive overflow-auto pl-md-4 pr-md-4" style="max-height: 400px;">
                        <table class="table table-sm table-striped table-bordered w-100 tabTable2">
                          <thead>
                                <tr>
                                  <th width="2%" nowrap="nowrap">S/N</th>
                                  <th nowrap="nowrap">ACCOUNT HOLDER</th>
                                  <th width="5%" nowrap="nowrap">CARD TYPE</th>
                                  <th nowrap="nowrap">CARD NUMBER</th>
                                  <th width="15%" nowrap="nowrap">EXPIRATION</th>
                                  <th nowrap="nowrap">CVV</th>
                                  <th>STATUS</th>
                                  <th class="text-center" width="5%" nowrap="nowrap">ACTION</th>
                                </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $sn=1;

                            $sql2=$cons->query("SELECT * FROM creditcards ORDER BY status, id ASC");
                            $sn=1;
                            while($row=$sql2->fetch_object()){
                              $block="BLOCK";

                              if((int)$row->status == 1){
                                $sta='<span class="badge badge-success pl-2 pr-2" id="status'.md5($row->id).'">ACTIVE</span>';
                              }
                              elseif((int)$row->status == 2){
                                $sta='<span class="badge-danger pl-2 pr-2" id="status'.md5($row->id).'">REJECTED</span>';
                              }
                              elseif((int)$row->status == 3){
                                $sta='<span class="badge-danger pl-2 pr-2" id="status'.md5($row->id).'">BLOCKED</span>';

                                $block="UNBLOCK";
                              }
                              else{
                                $sta='<span class="badge pl-2 pr-2" id="status'.md5($row->id).'">PENDING</span>';
                              }


                              ?>
                              <tr>
                                <td><?=$sn?></td>
                                <td class="text-left">
                                  <?=$row->accountName?><br>
                                  <?=$row->accountNumber?>
                                </td>
                                <td class="text-left"><?=upper($row->cardType)?></td>
                                <td class="text-left"><?=$row->cardNumber?></td>
                                <td class="text-left"><?=$row->expiryDate?></td>
                                <td class="text-left"><?=$row->cvv?></td>
                                <td><?=$sta?></td>
                                <td class="text-center d-flex btn-group">
                                  <button type="button" class="btn btn-primary btn-sm rounded-0 btnView" id="btnView<?=md5($row->id)?>" value="<?=md5($row->id)?>">
                                    <i class="fas fa-eye"></i>
                                  </button>
                                  <button type="button" class="btn btn-info btn-sm rounded-0 btnBlockCard" id="btnBlockCard<?=md5($row->id)?>" value="<?=md5($row->id)?>" title="<?=$block?>">
                                    <?=((int)$row->status == 3?'<i class="fas fa-lock-open" id="block-icon'.md5($row->id).'"></i>':'<i class="fas fa-lock" id="block-icon'.md5($row->id).'"></i>')?>
                                  </button>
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
          <?php 
        }
        ?>

      </div>
    </section>


  <script type="text/javascript">
    $('.numonly').ForceNumericOnly();

    $('.btnCreateCard').click(function(){
      window.location.href='./virtual-card';
    });


    $('.btnView').click(function(){
      var id=this.value;
      $.ajax({
        url: 'get-virtual-card.php',
        type:'POST',
        dataType: 'html',
        data: 'userid=' + id,
        success: function(res){
          $('#vcbody').html(res);
          $('#modal-creditcard3').modal('toggle');
        }
      });
    });



    $('.btnBlockCard').click(function(){
      var id=this.value;
      var title=$(this).attr('title');

      $('#ref-cid').val(id);
      $('#ref-type').val(title);

      if(title === 'UNBLOCK'){
        $('#block-alert').html('ARE YOU SURE YOU WANT TO UNBLOCK VIRTUAL CARD?');
      }
      else{
        $('#block-alert').html('ARE YOU SURE YOU WANT TO BLOCK VIRTUAL CARD?');
      }

      document.getElementById('btnBlockCard').classList.remove('d-none');
      $('#modal-block-card').modal('toggle');
    });


    $('.btnDel').click(function(){
      var id=this.value;
      $('#ref2').val(id);
      $('#modal-remove-card').modal('toggle');
    });

  </script>

