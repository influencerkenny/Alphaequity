      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Profits Logs</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">Profits</li>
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

                      <button type="button" class="btn btn-default rounded-0" onclick="javascript: document.getElementById('refresh-tab').classList.add('fa-spin'); window.location.href='./profits';">
                        REFRESH <i class="fas fa-circle-notch ml-3" id="refresh-tab"></i>
                      </button>
                    </span>
                  </div>
        
                </form>
              </div>


              <div class="card">
                <div class="card-header">
                  <h3 class="card-title font-weight-bold">Logs</h3>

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
                            <th class="text-right">CHARGES</th>
                            <th class="text-right">NEW BALANCE</th>
                            <th class="text-left">TYPE</th>
                            <th class="text-left">DETAILS</th>
                            <!-- <th class="text-left">RECEIVER</th> -->
                            <th class="text-left">DATE/TIME</th>
                          </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $j=($offset+1); $profits=0;
                            if(isset($_REQUEST['pdate'])){ /////operation type =3 => Money Transfer
                              $pdate=explode(' - ',clean($_REQUEST['pdate']));

                              $sqlt=$cons->query("SELECT profits.*, 
                                  (SELECT fullname FROM users WHERE userid=profits.userid) AS sender, 
                                  (SELECT currency_code FROM currencies WHERE id=profits.currency) AS curcode, 
                                  (SELECT currency_symbol FROM currencies WHERE id=profits.currency) AS cursymbol, 
                                  (SELECT slug FROM transaction_charges WHERE id=profits.operation_type) AS operation 
                                FROM profits 
                                WHERE (DATE(created_at) >= '$pdate[0]' AND DATE(created_at) <= '$pdate[1]') 
                                ORDER BY id ASC LIMIT $offset, $reclimit
                              ");

                              $sqln=$cons->query("SELECT * FROM profits WHERE (DATE(created_at) >= '$pdate[0]' AND DATE(created_at) <= '$pdate[1]') ORDER BY id ASC");
                              $totrec=$sqln->num_rows;
                            }
                            else{
                              $sqlt=$cons->query("SELECT profits.*, 
                                  (SELECT fullname FROM users WHERE userid=profits.userid) AS sender, 
                                  (SELECT currency_code FROM currencies WHERE id=profits.currency) AS curcode, 
                                  (SELECT currency_symbol FROM currencies WHERE id=profits.currency) AS cursymbol, 
                                  (SELECT slug FROM transaction_charges WHERE id=profits.operation_type) AS operation 
                                FROM profits 
                                ORDER BY id ASC LIMIT $offset, $reclimit
                              ");


                              $sqln=$cons->query("SELECT * FROM profits ORDER BY id ASC");
                              $totrec=$sqln->num_rows;
                            }

                            while($rot=$sqlt->fetch_object()){
                              $profits += (float)$rot->charges;
                            ?>
                            <tr class="">
                              <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                              <td nowrap="nowrap"><?=$rot->refno?></td>
                              <td nowrap="nowrap"><?=upper(abbr($rot->sender))?></td>
                              <td class="text-right" nowrap="nowrap"><?=number_format($rot->amount,2).$rot->curcode?></td>
                              <td class="text-right" nowrap="nowrap"><?=number_format($rot->charges,2).$rot->curcode?></td>
                              <td class="text-right" nowrap="nowrap"><?=number_format((float)$rot->new_balance,2).$rot->curcode?></td>
                              <td class="text-left" nowrap="nowrap"><?=$rot->operation?></td>
                              <td class="text-left"><?=$rot->details?></td>
                              <!-- <td nowrap="nowrap"><?=upper(abbr($rot->receiver))?></td> -->
                              <td class="text-left" nowrap="nowrap"><?=date('jS M, Y H:i:s', strtotime($rot->created_at))?></td>
                            </tr>
                            <?php $j++; }?>
                          </tbody>
                          </table>
                        </div>

                      </div>
                    </div>
                  </div>

                  <div class="col-12 col-md-12 w-100 pr-3 pl-4 pt-3 border-top border-bottom">
                    <div class="form-group h4">
                      Total Profits: <?=number_format($profits, 2)?>
                    </div>
                  </div>
          
                  <div class="col-12 col-md-12 w-100 pt-4 pr-3">
                    <ul class="pagination justify-content-end margin-auto pl-3 pr-3 btn-group">
                      <li class="page-item <?=(($pg > 1)?'':'d-none')?>">
                        <a class="page-link" href="./profits?pg=<?=($pg-2)?>&pdate=<?=(isset($_REQUEST['pdate'])?$_REQUEST['pdate']:'')?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link bg-primary" href="#" title="Page Number"> <?=($pg)?> </a>
                      </li>
                      <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                        <a class="page-link" href="./profits?pg=<?=$pg?>&pdate=<?=(isset($_REQUEST['pdate'])?$_REQUEST['pdate']:'')?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
                      </li>
                    </ul>
                  </div>

                </div>
              </div>
            </div>
          </div>

        </div>
      </section>




