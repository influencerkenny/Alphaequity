<?php 
$res=array();
  if(isset($_POST['btnRemoveDeposit']) || isset($_POST['ref2'])){
    $ref=clean($_POST['ref2']);
    $sq=$cons->query("DELETE FROM deposits WHERE id='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> User Deposit has been removed successfully!
                         </div>';
      $res['status']='success';
      $res['message']='User Deposit has been REMOVED successfully';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./rejected-deposit";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> User Deposit could not be removed!
                         </div>';
      $res['status']='error';
      $res['message']='User Deposit could not be REMOVED';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./rejected-deposit";</script>');
    }
  }

  if(isset($_POST['btnApproveDeposit']) || isset($_POST['ref'])){
    $ref=clean($_POST['ref']);
    $sqr=$cons->query("SELECT deposits.*, (SELECT currency_code FROM currencies WHERE id=deposits.currency LIMIT 1) AS cur FROM deposits WHERE id='$ref'");
    $ror=$sqr->fetch_object();

    $sq=$cons->query("UPDATE deposits SET status='1' WHERE id='$ref'");

    if($sq){
      $squ=$cons->query("UPDATE users SET balance=(balance + (SELECT amount FROM deposits WHERE id='$ref')) WHERE id=(SELECT userid FROM deposits WHERE id='$ref')");

      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> User Deposit has been APPROVED successfully!
                         </div>';
      $res['status']='success';
      $res['message']='User Deposit has been APPROVED successfully';

      $_SESSION['msg']=$res;

      $amtx=$ror->cur.number_format($ror->amount,2);

      $sqa2=$cons->query("INSERT INTO transactions SET 
        refno=(SELECT refno FROM deposits WHERE id='$ref'),
        userid=(SELECT userid FROM deposits WHERE id='$ref'),
        current_balance=(SELECT balance FROM users WHERE userid=(SELECT userid FROM deposits WHERE id='$ref')),
        operation_type='1',
        transaction_type='2',
        currency=(SELECT currency FROM deposits WHERE id='$ref'),
        charges='0.00',
        amount=(SELECT amount FROM deposits WHERE id='$ref'),
        new_balance=((SELECT balance FROM users WHERE userid=(SELECT userid FROM deposits WHERE id='$ref')) + (SELECT amount FROM deposits WHERE id='$ref')),
        description='Your Account has been CREDITED successfully with the sum of $amtx',
        created_at=NOW()
      ");



      //////SEND EMAIL/SMS ALERT//////////////////////////////////////////////
      $sqlx=$cons->query("SELECT deposits.*, (SELECT fullname FROM users WHERE userid=deposits.userid LIMIT 1) AS fullname, (SELECT balance FROM users WHERE userid=deposits.userid LIMIT 1) AS bal, (SELECT email FROM users WHERE userid=deposits.userid LIMIT 1) AS email, (SELECT currency_code FROM currencies WHERE id=deposits.currency LIMIT 1) AS cur FROM deposits WHERE id='$ref'");
      $rowv=$sqlx->fetch_object();

      $message='<table id="tabx" class="table table-bordered table-hover table-striped table-sm">
            <tr>
              <td width="15%" nowrap="nowrap"><strong>Account Holder</strong></td>
              <td>'.upper($rowv->fullname).'</td>
            </tr>
            <tr>
              <td width="15%" nowrap="nowrap"><strong>User ID</strong></td>
              <td>***********'.substr($rowv->userid, strlen($rowv->userid)-4, 4).'</td>
            </tr>
            <tr>
              <td width="15%" nowrap="nowrap"><strong>Description</strong></td>
              <td>Your Account has been CREDITED with the Sum of '.$rowv->cur.number_format($rowv->amount,2).' from '.$sitetitle.' | Ref. No.: '.$rowv->refno.'</td>
            </tr>
            <tr>
              <td width="15%" nowrap="nowrap"><strong>Current Balance</strong></td>
              <td>'.number_format((float)$rowv->bal,2).$rowv->cur.'</td>
            </tr>
            <tr>
              <td width="15%" nowrap="nowrap"><strong>Date / Time</strong></td>
              <td>'.date('d-m-Y H:i:s').'</td>
            </tr>
          </table>';
        
      $subject = "Credit Alert - ".$sitetitle;
      $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                  <head>
                      <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                      <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                  </head>

                  <body>
                  <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                  <h5><u><strong>Credit Alert</strong></u></h5>
                  <small style="font-size: 16px;">Your account has been credited with the sum '.$rowv->cur.number_format($rowv->amount,2).' by '.$sitetitle.' | '.$sitetitle.'. </small>'.
                  $message.'<br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';
        
      /////////////////NOTIFICATION MESSAGE
      $msgbox='<h5><u><strong>Credit Alert</strong></u></h5>
                  <small style="font-size: 14px;">Your account has been credited with the sum '.$rowv->cur.number_format($rowv->amount,2).' by '.$sitetitle.' | '.$sitetitle.'. </small>'.
                  $message.'<br />Thank you for using <strong>'.$sitetitle.'</strong>';

      $sqa=$cons->query("INSERT INTO notifications SET 
        userid='$rowv->userid',
        subject='$subject',
        description='$msgbox',
        note_type='2',
        created_at=NOW(), 
        status='0'
      ");

      if((int)$email_note == 1){
        ////////////send email to receiver
        if(sendMail($subject, $body, $rowv->email)){}

      }
      //////////////END OF EMAIL NOTIFICATION/////////////////////////////


      die('<script>window.location.href="./rejected-deposit";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> User Deposit could not be approved!
                         </div>';
      $res['status']='error';
      $res['message']='User Deposit could not be APPROVED';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./rejected-deposit";</script>');
    }
  }


  if(isset($_POST['btnHoldDeposit']) || isset($_POST['ref4'])){
    $ref=clean($_POST['ref4']);
    $sq=$cons->query("UPDATE deposits SET status='0' WHERE id='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> User Deposit has been place on PENDING successfully!
                         </div>';
      $res['status']='success';
      $res['message']='User Deposit has been put on PENDING successfully';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./rejected-deposit";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> User Deposit could not be place on PENDING!
                         </div>';
      $res['status']='error';
      $res['message']='User Deposit could not be place on PENDING';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./rejected-deposit";</script>');
    }
  }

?>



      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Rejected Deposits</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Deposits</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Main content -->
      <section class="content">
        <div class="container-fluid">
          <?php 
            if(isset($_SESSION['alert'])){
              echo $_SESSION['alert']; 
              echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
              unset($_SESSION['alert']);
              unset($_SESSION['msg']);
            }
          ?>

          <div class="row">
            <div class="col-md-12">
              <div class="w-100 text-right mb-3">
                <form method="post">
                  <div class="input-group">
                    <span class="input-group-prepend input-group-text bg-secondary" id="btn-pdate">
                      <i class="fas fa-calendar-alt"></i>
                    </span>
                    <input type="text" name="pdate" id="pdate" class="form-control rounded-0" value="<?=(isset($_POST['pdate'])?clean($_POST['pdate']):'')?>" placeholder="YYYY/MM/DD " required="required">

                    <span class="input-group-append">
                      <button type="submit" class="btn btn-primary rounded-0 input-group-text">
                         SHOW <i class="fas fa-search ml-3"></i>
                      </button>

                      <?php if(isset($_POST['pdate'])){?>
                        <button type="button" class="btn btn-default rounded-0" onclick="javascript: document.getElementById('refresh-tab').classList.add('fa-spin'); window.location.href='./rejected-deposit';">
                          REFRESH <i class="fas fa-circle-notch ml-3" id="refresh-tab"></i>
                        </button>
                      <?php }?>
                    </span>
                  </div>
        
                </form>
              </div>


              <div class="card">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">Rejected Deposits</h3>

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
                            <th class="text-left">TRX NO.</th>
                            <th>USER</th>
                            <th class="text-right">AMOUNT</th>
                            <th class="text-left">DETAILS</th>
                            <th class="text-left">DATE/TIME</th>
                            <th class="text-left">&emsp;</th>
                          </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $j=($offset+1); $profits=0; $total=0; $amount=0;
                            if(isset($_REQUEST['pdate'])){ 
                              if(!empty($_REQUEST['pdate'])){
                                $pdate=explode(' - ',clean($_REQUEST['pdate']));

                                $sqlt=$cons->query("SELECT deposits.*, 
                                    (SELECT fullname FROM users WHERE userid=deposits.userid) AS sender, 
                                    (SELECT currency_code FROM currencies WHERE id=deposits.currency) AS curcode, 
                                    (SELECT currency_symbol FROM currencies WHERE id=deposits.currency) AS cursymbol 
                                  FROM deposits 
                                  WHERE (DATE(created_at) >= '$pdate[0]' AND DATE(created_at) <= '$pdate[1]') 
                                  AND status='2' 
                                  ORDER BY id ASC LIMIT $offset, $reclimit
                                ");

                                $sqln=$cons->query("SELECT * FROM deposits WHERE (DATE(created_at) >= '$pdate[0]' AND DATE(created_at) <= '$pdate[1]') AND status='2' ORDER BY id ASC");
                              }
                              else{
                                $sqlt=$cons->query("SELECT deposits.*, 
                                    (SELECT fullname FROM users WHERE userid=deposits.userid) AS sender, 
                                    (SELECT currency_code FROM currencies WHERE id=deposits.currency) AS curcode, 
                                    (SELECT currency_symbol FROM currencies WHERE id=deposits.currency) AS cursymbol 
                                  FROM deposits 
                                  WHERE status='2' 
                                  ORDER BY id ASC LIMIT $offset, $reclimit
                                ");


                                $sqln=$cons->query("SELECT * FROM deposits WHERE status='2' ORDER BY id ASC");
                              }
                              $totrec=$sqln->num_rows;
                            }
                            else{
                              $sqlt=$cons->query("SELECT deposits.*, 
                                  (SELECT fullname FROM users WHERE userid=deposits.userid) AS sender, 
                                  (SELECT currency_code FROM currencies WHERE id=deposits.currency) AS curcode, 
                                  (SELECT currency_symbol FROM currencies WHERE id=deposits.currency) AS cursymbol 
                                FROM deposits 
                                WHERE status='2' 
                                ORDER BY id ASC LIMIT $offset, $reclimit
                              ");


                              $sqln=$cons->query("SELECT * FROM deposits WHERE status='2' ORDER BY id ASC");
                              $totrec=$sqln->num_rows;
                            }

                            while($rot=$sqlt->fetch_object()){
                              $profits += (float)$rot->charges;
                              $amount += (float)$rot->amount;
                              $total += (float)$rot->total_amount;
                            ?>
                            <tr class="">
                              <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                              <td nowrap="nowrap"><?=$rot->refno?></td>
                              <td nowrap="nowrap"><?=upper(abbr($rot->sender)).'<br>USER ID: '.$rot->userid?></td>
                              <td class="text-right" nowrap="nowrap"><?=number_format($rot->amount,2).$rot->curcode?></td>
                              <td class="text-left"><?=$rot->description?></td>
                              <td class="text-left" nowrap="nowrap"><?=date('jS M, Y H:i:s', strtotime($rot->created_at))?></td>
                              <td nowrap="nowrap" class="d-flex text-right justify-content-end">
                                <div class="btn-group">
                                  <?php if((int)$rot->status === 2){?>
                                    <button type="button" class="btn btn-success btn-sm rounded-0 mr-2" onclick="javascript: document.getElementById('ref').value='<?=$rot->id?>';" data-toggle="modal" data-target="#modal-approve" title="Approve Deposit">
                                      <i class="fas fa-check"></i>
                                    </button>
                                    <button type="button" class="btn btn-info btn-sm rounded-0 mr-2" onclick="javascript: document.getElementById('ref4').value='<?=$rot->id?>';" data-toggle="modal" data-target="#modal-hold" title="Place On Pending">
                                      <i class="fa fa-clock"></i>
                                    </button>
                                  <?php }?>
                                </div>

                                <button type="button" class="btn btn-danger btn-sm rounded-0" onclick="javascript: document.getElementById('ref2').value='<?=$rot->id?>';" data-toggle="modal" data-target="#modal-remove" title="Delete Deposit">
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

                  <div class="col-12 col-md-12 w-100 pr-3 pl-4 pt-3 border-top border-bottom">
                    <div class="row text-md-center">
                      <div class="col-md-4 col-12 form-group h4">
                        CHARGES<br><?=number_format($profits,2)?>
                      </div>

                      <div class="col-md-4 col-12 form-group h4">
                        AMOUNT<br><?=number_format($amount,2)?>
                      </div>

                      <div class="col-md-4 col-12 form-group h4">
                        TOTAL<br><?=number_format($total,2)?>
                      </div>
                    </div>
                  </div>
          
                  <div class="col-12 col-md-12 w-100 pt-4 pr-3">
                    <ul class="pagination justify-content-end margin-auto pl-3 pr-3 btn-group">
                      <li class="page-item <?=(($pg > 1)?'':'d-none')?>">
                        <a class="page-link" href="./rejected-deposit?pg=<?=($pg-2)?>&pdate=<?=(isset($_REQUEST['pdate'])?$_REQUEST['pdate']:'')?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./rejected-deposit?pg=<?=$pg?>&pdate=<?=(isset($_REQUEST['pdate'])?$_REQUEST['pdate']:'')?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
                      </li>
                    </ul>
                  </div>

                </div>
              </div>
            </div>
          </div>

        </div>
      </section>






      <div class="modal fade" id="modal-approve">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post" onsubmit="javascript: document.getElementById('btnApproveDeposit').setAttribute('disabled', true); document.getElementById('btnNo').setAttribute('disabled', true); document.getElementById('icon1').classList.add('fa-spinner'); document.getElementById('icon1').classList.add('fa-spin');">
              <div class="modal-header">
                <h4 class="modal-title">APPROVE DEPOSIT</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-lg text-success">
                  ARE YOU SURE YOU WANT TO APPROVE DEPOSIT?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref" id="ref">
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal" id="btnNo">NO</button>
                <button type="submit" class="btn btn-success rounded-0 pl-5 pr-5" name="btnApproveDeposit" id="btnApproveDeposit">YES<i class="fas ml-2" id="icon1"></i></button>
              </div>
            </form>
          </div>
        </div>
      </div>


      <div class="modal fade" id="modal-remove">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post" onsubmit="javascript: document.getElementById('btnRemoveDeposit').setAttribute('disabled', true); document.getElementById('btnNo2').setAttribute('disabled', true); document.getElementById('icon2').classList.add('fa-spinner'); document.getElementById('icon2').classList.add('fa-spin');">
              <div class="modal-header">
                <h4 class="modal-title">DELETE DEPOSIT</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-lg">
                  ARE YOU SURE YOU WANT TO REMOVE DEPOSIT?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref2" id="ref2">
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal" id="btnNo2">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRemoveDeposit" id="btnRemoveDeposit">YES<i class="fas ml-2" id="icon2"></i></button>
              </div>
            </form>
          </div>
        </div>
      </div>


      <div class="modal fade" id="modal-hold">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post" onsubmit="javascript: document.getElementById('btnRejectDeposit').setAttribute('disabled', true); document.getElementById('btnNo3').setAttribute('disabled', true); document.getElementById('icon3').classList.add('fa-spinner'); document.getElementById('icon3').classList.add('fa-spin');">
              <div class="modal-header">
                <h4 class="modal-title">PEND DEPOSIT</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-lg text-warning">
                  ARE YOU SURE YOU WANT TO PLACE DEPOSIT ON PENDING?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref4" id="ref4">
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal" id="btnNo3">NO</button>
                <button type="submit" class="btn btn-primary rounded-0 pl-5 pr-5" name="btnHoldDeposit" id="btnRejectDeposit">YES<i class="fas ml-2" id="icon3"></i></button>
              </div>
            </form>
          </div>
        </div>
      </div>

