<?php 
$res=array();

  if(isset($_POST['btnApproveRequest'])){
    $ref=clean($_POST['ref']);
    $sqp=$cons->query("SELECT * FROM requests WHERE id='$ref'");
    $rop=$sqp->fetch_object();

    if($sqp->num_rows == 0){
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> User Request could not be approved!
                         </div>';
      $res['status']='error';
      $res['message']='User Request could not be APPROVED!';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./pending-request";</script>');
    }
    else{
      if((float)$rop->amount > (float)$rowu->balance){
        $_SESSION['alert']='<div class="alert alert-danger">
                              <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                              <i class="fas fa-info-circle mr-3 mb-1"></i> Insufficient Fund in your Account!
                           </div>';
        $res['status']='error';
        $res['message']=upper('Insufficient Fund in your balance!');

        $_SESSION['msg']=$res;
        die('<script>window.location.href="./pending-request";</script>');
      }
      else{
        $sq=$cons->query("UPDATE requests SET status='1' WHERE id='$ref'");

        if($sq){
          $squ=$cons->query("UPDATE users SET balance=(balance + (SELECT amount FROM requests WHERE id='$ref')) WHERE userid=(SELECT sender_userid FROM requests WHERE id='$ref')");

          $squ=$cons->query("UPDATE users SET balance=(balance - (SELECT amount FROM requests WHERE id='$ref')) WHERE userid=(SELECT userid FROM requests WHERE id='$ref')");

          $_SESSION['alert']='<div class="alert alert-success text-lg">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-check mr-3 mb-1"></i> User Request has been APPROVED successfully!
                             </div>';
          $res['status']='success';
          $res['message']='User Request has been APPROVED successfully';

          $_SESSION['msg']=$res;



          /////////////approval
          $sqa2=$cons->query("INSERT INTO transactions SET 
            refno=(SELECT refno FROM requests WHERE id='$ref'),
            userid=(SELECT userid FROM requests WHERE id='$ref'),
            current_balance=(SELECT balance FROM users WHERE userid=(SELECT userid FROM requests WHERE id='$ref')),
            operation_type='3',
            transaction_type='3',
            currency=(SELECT currency FROM requests WHERE id='$ref'),
            charges='0.00',
            amount=(SELECT amount FROM requests WHERE id='$ref'),
            new_balance=((SELECT balance FROM users WHERE userid=(SELECT userid FROM requests WHERE id='$ref')) - (SELECT amount FROM requests WHERE id='$ref')),
            description=(SELECT description FROM requests WHERE id='$ref'),
            receiver_userid=(SELECT sender_userid FROM requests WHERE id='$ref'),
            receiver_description='Your Account was DEBITED successfully ',
            created_at=NOW()
          ");


          /////////////requester
          $sqa2=$cons->query("INSERT INTO transactions SET 
            refno=(SELECT refno FROM requests WHERE id='$ref'),
            userid=(SELECT sender_userid FROM requests WHERE id='$ref'),
            current_balance=(SELECT balance FROM users WHERE userid=(SELECT sender_userid FROM requests WHERE id='$ref')),
            operation_type='3',
            transaction_type='3',
            currency=(SELECT currency FROM requests WHERE id='$ref'),
            charges='0.00',
            amount=(SELECT amount FROM requests WHERE id='$ref'),
            new_balance=((SELECT balance FROM users WHERE userid=(SELECT sender_userid FROM requests WHERE id='$ref')) + (SELECT amount FROM requests WHERE id='$ref')),
            description=(SELECT description FROM requests WHERE id='$ref'),
            receiver_userid=(SELECT sender_userid FROM requests WHERE id='$ref'),
            receiver_description='Your Account was CREDITED successfully ',
            created_at=NOW()
          ");



          //////SEND EMAIL/SMS ALERT//////////////////////////////////////////////
          $sqlx=$cons->query("SELECT requests.*, (SELECT fullname FROM users WHERE userid=requests.sender_userid LIMIT 1) AS fullname, (SELECT balance FROM users WHERE userid=requests.sender_userid LIMIT 1) AS bal, (SELECT email FROM users WHERE userid=requests.sender_userid LIMIT 1) AS email, (SELECT currency_code FROM currencies WHERE id=requests.currency LIMIT 1) AS cur FROM requests WHERE id='$ref'");
          $rowv=$sqlx->fetch_object();

          if($sqlx->num_rows > 0){
            if((int)$email_note == 1){
              ////////////send email to receiver
              $message='<table id="tabx" class="table table-bordered table-hover table-striped table-sm">
                    <tr>
                      <td width="15%" nowrap="nowrap"><strong>Account Holder</strong></td>
                      <td>'.upper($rowv->fullname).'</td>
                    </tr>
                    <tr>
                      <td width="15%" nowrap="nowrap"><strong>User ID</strong></td>
                      <td>***********'.substr($rowv->sender_userid, strlen($rowv->sender_userid)-4, 4).'</td>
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
                  </table><br /><br />';
                
              $subject = "Credit Alert - ".$sitetitle;
              $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
                          <head>
                              <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                              <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                              <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                          </head>

                          <body>
                          <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                          <strong><h2><u>Credit Alert</u></h2></strong><br />
                          <small style="font-size: 16px;">Your account has been credited with the sum '.$rowv->cur.number_format($rowv->bal,2).' by '.$sitetitle.' | '.$sitetitle.'. </small>'.
                          nl2br($message).'<br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';
              
              if(!empty($rowv->email) && !is_null($rowv->email)){
                if(sendMail($subject, $body, $rowv->email)){}
              }


              ////////////send email to approval
              $message2='<table id="tabx" class="table table-bordered table-hover table-striped table-sm">
                    <tr>
                      <td width="15%" nowrap="nowrap"><strong>Account Holder</strong></td>
                      <td>'.upper($rowu->fullname).'</td>
                    </tr>
                    <tr>
                      <td width="15%" nowrap="nowrap"><strong>User ID</strong></td>
                      <td>***********'.substr($rowu->wallet_address, strlen($rowu->wallet_address)-4, 4).'</td>
                    </tr>
                    <tr>
                      <td width="15%" nowrap="nowrap"><strong>Description</strong></td>
                      <td>Your Account has been DEBITED with the Sum of '.$rowv->cur.number_format($rowv->amount,2).' | Ref. No.: '.$rowv->refno.'</td>
                    </tr>
                    <tr>
                      <td width="15%" nowrap="nowrap"><strong>Current Balance</strong></td>
                      <td>'.number_format((float)$rowu->balance,2).$rowv->cur.'</td>
                    </tr>
                    <tr>
                      <td width="15%" nowrap="nowrap"><strong>Date / Time</strong></td>
                      <td>'.date('d-m-Y H:i:s').'</td>
                    </tr>
                  </table><br /><br />';
                
              $subject2 = "Debit Alert - ".$sitetitle;
              $body2    = '<html xmlns="http://www.w3.org/1999/xhtml">
                          <head>
                              <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                              <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                              <link rel="stylesheet" href="'.$link.'css/adminlte.min.css">
                          </head>

                          <body>
                          <strong><img src="'.$link.'assets/img/logo.jpg" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                          <strong><h2><u>Debit Alert</u></h2></strong><br />
                          <small style="font-size: 16px;">Your account has been debited with the sum '.$rowv->cur.number_format($rowu->balance,2).'. </small>'.
                          nl2br($message2).'<br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';
              
              if(!empty($rowu->email) && !is_null($rowu->email)){
                if(sendMail($subject2, $body2, $rowu->email)){}
              }

            }

            //////////////END OF EMAIL NOTIFICATION/////////////////////////////
          }

          die('<script>window.location.href="./pending-request";</script>');
        }
        else{
          $_SESSION['alert']='<div class="alert alert-danger">
                                <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                                <i class="fas fa-info-circle mr-3 mb-1"></i> User Request could not be approved!
                             </div>';
          $res['status']='error';
          $res['message']='User Request could not be APPROVED';

          $_SESSION['msg']=$res;
          die('<script>window.location.href="./pending-request";</script>');
        }
      }
    }
  }

  if(isset($_POST['btnRejectRequest'])){
    $ref=clean($_POST['ref3']);
    $sq=$cons->query("UPDATE requests SET status='2' WHERE id='$ref'");

    if($sq){
      $_SESSION['alert']='<div class="alert alert-success text-lg">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-check mr-3 mb-1"></i> User Request has been REJECTED successfully!
                         </div>';
      $res['status']='success';
      $res['message']='User Request has been REJECTED successfully';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./pending-request";</script>');
    }
    else{
      $_SESSION['alert']='<div class="alert alert-danger">
                            <button type="button" class="close text-danger" data-dismiss="alert"><i class="fa fa-times"></i></button>
                            <i class="fas fa-info-circle mr-3 mb-1"></i> User Request could not be rejected!
                         </div>';
      $res['status']='error';
      $res['message']='User Request could not be REJECTED!';

      $_SESSION['msg']=$res;
      die('<script>window.location.href="./pending-request";</script>');
    }
  }


?>




      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Pending Fund Request</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Request</li>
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
                    <input type="text" name="pdate" id="pdate" class="form-control rounded-0" value="<?=(isset($_REQUEST['pdate'])?clean($_REQUEST['pdate']):'')?>" placeholder="YYYY/MM/DD " required="required">

                    <span class="input-group-append">
                      <button type="submit" class="btn btn-info rounded-0 input-group-text">
                         SHOW <i class="fas fa-search ml-3"></i>
                      </button>

                      <?php if(isset($_POST['pdate'])){?>
                        <button type="button" class="btn btn-default rounded-0" onclick="javascript: document.getElementById('refresh-tab').classList.add('fa-spin'); window.location.href='./pending-deposit';">
                          REFRESH <i class="fas fa-circle-notch ml-3" id="refresh-tab"></i>
                        </button>
                      <?php }?>
                    </span>
                  </div>
        
                </form>
              </div>


              <div class="card">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">Pending Fund Request</h3>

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
                            <th class="text-left" width="8%" nowrap="nowrap">&emsp;</th>
                          </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $j=($offset+1); $amount=0;
                            if(isset($_REQUEST['pdate'])){ 
                              if(!empty($_REQUEST['pdate'])){
                                $pdate=explode(' - ',clean($_REQUEST['pdate']));

                                $sqlt=$cons->query("SELECT requests.*, 
                                    (SELECT fullname FROM users WHERE userid=requests.userid) AS sender, 
                                    (SELECT currency_code FROM currencies WHERE id=requests.currency) AS curcode, 
                                    (SELECT currency_symbol FROM currencies WHERE id=requests.currency) AS cursymbol 
                                  FROM requests 
                                  WHERE (DATE(created_at) >= '$pdate[0]' AND DATE(created_at) <= '$pdate[1]') 
                                  AND status='0' AND userid='$rowu->userid' 
                                  ORDER BY id ASC LIMIT $offset, $reclimit
                                ");

                                $sqln=$cons->query("SELECT * FROM requests WHERE (DATE(created_at) >= '$pdate[0]' AND DATE(created_at) <= '$pdate[1]') AND status='0' AND userid='$rowu->userid' ORDER BY id ASC");
                              }
                              else{
                                $sqlt=$cons->query("SELECT requests.*, 
                                    (SELECT fullname FROM users WHERE userid=requests.userid) AS sender, 
                                    (SELECT currency_code FROM currencies WHERE id=requests.currency) AS curcode, 
                                    (SELECT currency_symbol FROM currencies WHERE id=requests.currency) AS cursymbol 
                                  FROM requests 
                                  WHERE status='0' AND userid='$rowu->userid' 
                                  ORDER BY id ASC LIMIT $offset, $reclimit
                                ");


                                $sqln=$cons->query("SELECT * FROM requests WHERE status='0' AND userid='$rowu->userid' ORDER BY id ASC");
                              }
                              $totrec=$sqln->num_rows;
                            }
                            else{
                              $sqlt=$cons->query("SELECT requests.*, 
                                  (SELECT fullname FROM users WHERE userid=requests.userid) AS sender, 
                                  (SELECT currency_code FROM currencies WHERE id=requests.currency) AS curcode, 
                                  (SELECT currency_symbol FROM currencies WHERE id=requests.currency) AS cursymbol 
                                FROM requests 
                                WHERE status='0' AND userid='$rowu->userid' 
                                ORDER BY id ASC LIMIT $offset, $reclimit
                              ");


                              $sqln=$cons->query("SELECT * FROM requests WHERE status='0' AND userid='$rowu->userid' ORDER BY id ASC");
                              $totrec=$sqln->num_rows;
                            }

                            while($rot=$sqlt->fetch_object()){
                              $amount += (float)$rot->amount;
                            ?>
                            <tr class="">
                              <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                              <td nowrap="nowrap"><?=$rot->refno?></td>
                              <td nowrap="nowrap"><?=upper(abbr($rot->sender)).'<br>PHONE: '.$rot->user_phone?></td>
                              <td class="text-right" nowrap="nowrap"><?=number_format($rot->amount,2).$rot->curcode?></td>
                              <td class="text-left"><?=$rot->description?></td>
                              <td class="text-left" nowrap="nowrap"><?=date('jS M, Y H:i:s', strtotime($rot->created_at))?></td>
                              <td class="text-center" nowrap="nowrap">
                                <div class="btn-group">
                                  <button type="button" class="btn btn-success btn-sm rounded-0 mr-2" onclick="javascript: document.getElementById('ref').value='<?=$rot->id?>';" data-toggle="modal" data-target="#modal-approve" title="Approve Request">
                                    <i class="fas fa-check"></i>
                                  </button>
                                  <button type="button" class="btn btn-danger btn-sm rounded-0 mr-2" onclick="javascript: document.getElementById('ref3').value='<?=$rot->id?>';" data-toggle="modal" data-target="#modal-reject" title="Reject Request">
                                    <i class="fa fa-ban"></i>
                                  </button>
                                </div>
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
                      <div class="col-md-12 col-12 form-group h4">
                        TOTAL AMOUNT: <?=number_format($amount,2)?>
                      </div>
                    </div>
                  </div>
          
                  <div class="col-12 col-md-12 w-100 pt-4 pr-3">
                    <ul class="pagination justify-content-end margin-auto pl-3 pr-3 btn-group">
                      <li class="page-item <?=(($pg > 1)?'':'d-none')?>">
                        <a class="page-link" href="./pending-request?pg=<?=($pg-2)?>&pdate=<?=(isset($_REQUEST['pdate'])?$_REQUEST['pdate']:'')?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./pending-request?pg=<?=$pg?>&pdate=<?=(isset($_REQUEST['pdate'])?$_REQUEST['pdate']:'')?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
                      </li>
                    </ul>
                  </div>

                </div>
              </div>
            </div>
          </div>

        </div>
      </section>



      <div class="modal fade" id="modal-reject">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post">
              <div class="modal-header">
                <h4 class="modal-title">REJECT REQUEST</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-xl text-danger">
                  ARE YOU SURE YOU WANT TO REJECT REQUEST?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref3" id="ref3">
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal">NO</button>
                <button type="submit" class="btn btn-danger rounded-0 pl-5 pr-5" name="btnRejectRequest">YES</button>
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
                <h4 class="modal-title">APPROVE REQUEST</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="alert text-center text-xl text-success">
                  ARE YOU SURE YOU WANT TO APPROVE REQUEST?
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <input type="hidden" name="ref" id="ref">
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5" data-dismiss="modal">NO</button>
                <button type="submit" class="btn btn-success rounded-0 pl-5 pr-5" name="btnApproveRequest">YES</button>
              </div>
            </form>
          </div>
        </div>
      </div>


