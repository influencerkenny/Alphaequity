<?php 

      if(isset($_SESSION['msg'])){
        echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
        unset($_SESSION['msg']); 
      }
      ?>

        <div class="content-header">
          <div class="container-fluid">
            <div class="row mb-2">
              <div class="col-sm-6">
                <h3 class="m-0 text-shadow">Loan Calculator</h3>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item"><a href="./">Home</a></li>
                  <li class="breadcrumb-item active">Loan Calculator</li>
                </ol>
              </div>
            </div>
          </div>
        </div>

        <!-- Main content -->
        <section class="content">
          <div class="container-fluid">
                <div class="row mt-4">
                  <div class="col-12">
                    <div class="card">
                      <div class="card-body">

                        <div class="col-12 col-md-12">
                          <form method="post" id="loanform" name="loanform">
                            <div class="row mt-3">

                              <div class="form-group col-12 col-md-4">
                                <label class="font-weight-normal text-uppercase">Interest Type</label>
                                <select name="inttype" id="inttype" class="form-control rounded-0 lead" required="required">
                                  <?php 
                                  $sqm=$cons->query("SELECT * FROM loan_types ORDER BY title ASC");
                                  while($rom=$sqm->fetch_object()){
                                    ?>
                                    <option value="<?=$rom->id?>" <?=(isset($_POST['inttype']) && $_POST['inttype']==$rom->id?'selected':'')?>><?=upper($rom->title)?></option>
                                    <?php
                                  }
                                  ?>
                                </select>
                              </div>

                              <div class="form-group col-12 col-md-3">
                                <label class="font-weight-normal text-uppercase">Amount</label>
                                <input type="text" name="apamt" id="apamt" class="form-control rounded-0 numonly-2 lead" placeholder="0.00" value="<?=(isset($_POST['apamt'])?$_POST['apamt']:'')?>" required="required">
                              </div>

                              <div class="form-group col-12 col-md-3">
                                <label class="font-weight-normal text-uppercase">Term (Months)</label>
                                <input type="number" name="term" id="term" class="form-control rounded-0 numonly-2 lead" placeholder="0" value="<?=(isset($_POST['term'])?$_POST['term']:($edit?$ro->term:''))?>" required="required">
                              </div>

                              <div class="form-group col-12 col-md-2 text-right">
                                <label class="font-weight-normal d-block">&emsp;</label>
                                <button type="submit" class="btn btn-info rounded-0" id="btnCalculateLoan" name="btnCalculateLoan">
                                  <i class="ion ion-calculator mr-2"></i>
                                  CALCULATE
                                </button>
                              </div>
                             </div>
                          </form>
                        </div>

                        <?php 
                        if(isset($_POST['btnCalculateLoan'])){
                          $repayment=0; $data = array();

                          $inttype=clean($_POST['inttype']);
                          $principal=str_replace(array(' ', ','), '', clean($_POST['apamt']));
                          $term=clean($_POST['term']);

                          $sqm2=$cons->query("SELECT * FROM loan_types WHERE id='$inttype'");
                          $rom2=$sqm2->fetch_object();

                          if($sqm2->num_rows > 0){
                            $intrate=$rom2->rate;
                          }
                          else{
                            $rate=0;
                          }

                          $date = date('Y-m-d');

                          if((int)$inttype == 1){ /////////////FLAT RATE
                            $payable=round((((float)$intrate / 100) * (float)$principal) + (float)$principal,2, PHP_ROUND_HALF_DOWN);
                            $monthlyprincipal=round((float)$principal / (float)$term,2, PHP_ROUND_HALF_DOWN);
                            $repayment= round((float)$monthlyprincipal + ((float)$monthlyprincipal * ((float)$intrate / 100)),2, PHP_ROUND_HALF_DOWN);
                            $monthlyinterest=round((((float)$intrate / 100) * (float)$principal) / (float)$term,2, PHP_ROUND_HALF_DOWN);

                            $balance=$payable;
                            $mrepayment=$repayment;

                            for ($i = 0; $i < $term; $i++) {
                              if($i == ($term - 2)){
                                $balance = $repayment;
                              }
                              else{
                                $balance = $balance - $repayment;
                              }
                                $data[]  = array(
                                    'date'             => $date,
                                    'repayment'        => $repayment,
                                    'monthlyprincipal' => $monthlyprincipal,
                                    'monthlyinterest'  => $monthlyinterest,
                                    'balance'          => $balance,
                                );

                                $date = date("Y-m", strtotime('+1 month', strtotime($date)));
                            }

                          }
                          elseif((int)$inttype == 2){ /////////////FIXED RATE
                            $payable=round(((((float)$intrate / 100) * (float)$principal) * (float)$term) + (float)$principal,2, PHP_ROUND_HALF_DOWN);

                            $monthlyprincipal=round((float)$principal / (float)$term,2, PHP_ROUND_HALF_DOWN);
                            
                            $repayment= round((float)$monthlyprincipal + ((float)$principal * ((float)$intrate / 100)),2, PHP_ROUND_HALF_DOWN);
                            $monthlyinterest=round((((float)$intrate / 100) * (float)$principal),2, PHP_ROUND_HALF_DOWN);


                            $balance=$payable;
                            $mrepayment=$repayment;

                            for ($i = 0; $i < $term; $i++) {
                              if($i == ($term - 2)){
                                $balance = $repayment;
                              }
                              else{
                                $balance = $balance - $repayment;
                              }
                                $data[]  = array(
                                    'date'             => $date,
                                    'repayment'        => $repayment,
                                    'monthlyprincipal' => $monthlyprincipal,
                                    'monthlyinterest'  => $monthlyinterest,
                                    'balance'          => $balance,
                                );

                                $date = date("Y-m", strtotime('+1 month', strtotime($date)));
                            }
                          }
                          elseif((int)$inttype == 3){ /////////////FIXED RATE
                            $interestRate = ((float)$intrate / 100);
                            $monthlyRate = ((float)$interestRate / 12);

                            //Calculate the payment
                            $payment = $principal * ($monthlyRate / (1 - pow(1 + $monthlyRate, - $term)));

                            $payable=round(((float)$payment * (float)$term),2, PHP_ROUND_HALF_DOWN);

                            $balance=$principal;

                            $mrepayment=round($balance * $monthlyRate,2);

                            
                            for ($i = 0; $i < $term; $i++) {
                              $interest         = round($balance * $monthlyRate,2);
                              $monthlyPrincipal = round($payment - $interest,2);
                              $repayment        = round($interest + $monthlyPrincipal,2);

                              
                              $balance = round($balance - $monthlyPrincipal,2);

                              if($balance < 1){
                                //$interest += $balance;
                                $balance=0;
                              }

                              $data[]  = array(
                                  'date'             => $date,
                                  'repayment'        => $repayment,
                                  'monthlyprincipal' => $monthlyPrincipal,
                                  'monthlyinterest'  => $interest,
                                  'balance'          => $balance,
                              );

                              $date = date("Y-m", strtotime('+1 month', strtotime($date)));
                            }

                          }

                          ?>

                          <div class="mt-5">
                            <h2 class="lead font-weight-bold mb-4 pl-md-4">
                              PAYABLE AMOUNT: <?=$currency_symbol.number_format($payable,2)?>
                            </h2>

                            <div class="table-responsive overflow-auto pl-md-4 pr-md-4" style="max-height: 400px;">
                              <table class="table table-sm table-striped table-bordered w-100">
                                <thead>
                                  <tr>
                                    <th>S/N</th>
                                    <th>MONTH/YEAR</th>
                                    <th class="text-right">AMOUNT TO PAY</th>
                                    <th class="text-right">PRINCIPAL</th>
                                    <th class="text-right">INTEREST</th>
                                    <th class="text-right">BALANCE</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php 
                                  $sn=1;
                                  foreach($data as $row){
                                  ?>
                                  <tr>
                                    <td><?=$sn?></td>
                                    <td><?=upper(date('M/Y', strtotime($row['date'])))?></td>
                                    <td class="text-right"><?=$currency_symbol.number_format($row['repayment'],2)?></td>
                                    <td class="text-right"><?=$currency_symbol.number_format($row['monthlyprincipal'],2)?></td>
                                    <td class="text-right"><?=$currency_symbol.number_format($row['monthlyinterest'],2)?></td>
                                    <td class="text-right"><?=$currency_symbol.number_format($row['balance'],2)?></td>
                                  </tr>
                                  <?php 
                                    $sn++;
                                  }
                                  ?>
                                </tbody>
                              </table>
                            </div>

                            <div class="row mt-4">
                              <div class="col-12 col-md-12 text-right">
                                <button type="button" name="btnCancelLoan" id="btnCancelLoan" class="btn btn-danger rounded-0 pl-4 pr-4" style="height: 45px;" onclick="javascript: window.location.href='./';">
                                  CLOSE
                                </button>
                              </div>
                            </div>
                          </div>

                          <?php 
                        }
                        ?>
                      </div>
                    </div>
                  </div>
                </div>



          </div>
        </section>


  <script type="text/javascript">
    $('.numonly-2').ForceNumericOnly();
  </script>

