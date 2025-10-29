
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">View Fund Deposit</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">View Deposit</li>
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
                  <h3 class="card-title font-weight-bold">View Fund Deposit</h3>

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
                            <th class="text-left" width="20%">TRX NO.</th>
                            <th class="text-left" width="20%">AMOUNT</th>
                            <th class="text-left">DATE/TIME</th>
                            <th class="text-left" width="8%" nowrap="nowrap">STATUS</th>
                          </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $j=($offset+1); $amount=0;
                            if(isset($_REQUEST['pdate'])){ 
                              if(!empty($_REQUEST['pdate'])){
                                $pdate=explode(' - ',clean($_REQUEST['pdate']));

                                $sqlt=$cons->query("SELECT deposits.*, 
                                    (SELECT fullname FROM users WHERE userid=deposits.userid) AS sender, 
                                    (SELECT currency_code FROM currencies WHERE id=deposits.currency) AS curcode, 
                                    (SELECT currency_symbol FROM currencies WHERE id=deposits.currency) AS cursymbol 
                                  FROM deposits 
                                  WHERE (DATE(created_at) >= '$pdate[0]' AND DATE(created_at) <= '$pdate[1]') 
                                  AND userid='$rowu->userid' 
                                  ORDER BY id DESC LIMIT $offset, $reclimit
                                ");

                                $sqln=$cons->query("SELECT * FROM deposits WHERE (DATE(created_at) >= '$pdate[0]' AND DATE(created_at) <= '$pdate[1]') AND userid='$rowu->userid' ORDER BY id DESC");
                              }
                              else{
                                $sqlt=$cons->query("SELECT deposits.*, 
                                    (SELECT fullname FROM users WHERE userid=deposits.userid) AS sender, 
                                    (SELECT currency_code FROM currencies WHERE id=deposits.currency) AS curcode, 
                                    (SELECT currency_symbol FROM currencies WHERE id=deposits.currency) AS cursymbol 
                                  FROM deposits 
                                  WHERE userid='$rowu->userid' 
                                  ORDER BY id DESC LIMIT $offset, $reclimit
                                ");


                                $sqln=$cons->query("SELECT * FROM deposits WHERE userid='$rowu->userid' ORDER BY id DESC");
                              }
                              $totrec=$sqln->num_rows;
                            }
                            else{
                              $sqlt=$cons->query("SELECT deposits.*, 
                                  (SELECT fullname FROM users WHERE userid=deposits.userid) AS sender, 
                                  (SELECT currency_code FROM currencies WHERE id=deposits.currency) AS curcode, 
                                  (SELECT currency_symbol FROM currencies WHERE id=deposits.currency) AS cursymbol 
                                FROM deposits 
                                WHERE userid='$rowu->userid' 
                                ORDER BY id DESC LIMIT $offset, $reclimit
                              ");


                              $sqln=$cons->query("SELECT * FROM deposits WHERE userid='$rowu->userid' ORDER BY id DESC");
                              $totrec=$sqln->num_rows;
                            }

                            while($rot=$sqlt->fetch_object()){
                              $amount += (float)$rot->amount;
                            ?>
                            <tr class="">
                              <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                              <td nowrap="nowrap"><?=$rot->refno?></td>
                              <td class="text-left" nowrap="nowrap"><?=number_format($rot->amount,2).$rot->curcode?></td>
                              <td class="text-left" nowrap="nowrap"><?=date('jS M, Y H:i:s', strtotime($rot->created_at))?></td>
                              <td class="text-center" nowrap="nowrap">
                                <div class="btn-group">
                                  <?php if((int)$rot->status == 0){?>
                                    <i class="fas fa-circle-notch fa-spin text-lg text-primary mr-2"></i><br>
                                    <span class="text-uppercase text-info">
                                      PENDING...
                                    </span>
                                  <?php }elseif((int)$rot->status == 1){?>
                                    <i class="ion ion-ios-checkmark-outline text-success text-lg mr-2"></i><br>
                                    <span class="text-uppercase text-success">
                                      Approved
                                    </span>
                                  <?php }elseif((int)$rot->status == 2){?>
                                    <i class="fas fa-ban text-danger text-lg mr-2"></i><br>
                                    <span class="text-uppercase text-danger">
                                      Rejected
                                    </span>
                                  <?php }?>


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
                        <a class="page-link" href="./view-deposit?pg=<?=($pg-2)?>&pdate=<?=(isset($_REQUEST['pdate'])?$_REQUEST['pdate']:'')?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./view-deposit?pg=<?=$pg?>&pdate=<?=(isset($_REQUEST['pdate'])?$_REQUEST['pdate']:'')?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
                      </li>
                    </ul>
                  </div>

                </div>
              </div>
            </div>
          </div>

        </div>
      </section>

