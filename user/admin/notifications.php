


        <div class="content-header">
          <div class="container-fluid">
            <div class="row mb-2">
              <div class="col-sm-6">
                <h1 class="m-0">Notice Board</h1>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item"><a href="./">Home</a></li>
                  <li class="breadcrumb-item active">Notice Board</li>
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
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title font-weight-bold">Notification(s)</h3>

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
                          <div class="card-body text-sm">

                            <!-- The time line -->
                            <div class="timeline">

                            <?php $j=1; 
                            if(isset($_GET['ref'])){
                              $ref=clean($_GET['ref']);
                              $sqln=$cons->query("SELECT DISTINCT(DATE(created_at)) AS cdate  FROM notifications WHERE userid='$rowu->userid' AND note_type='$ref' ORDER BY id DESC");

                              $sqlnx=$cons->query("UPDATE notifications SET status='1' WHERE userid='$rowu->userid' AND note_type='$ref' ORDER BY id DESC");
                            }
                            else{
                              $sqln=$cons->query("SELECT DISTINCT(DATE(created_at)) AS cdate  FROM notifications WHERE userid='$rowu->userid' ORDER BY id DESC");
                            }

                              $chargef=0;
                              while($ron=$sqln->fetch_object()){
                              ?>
                                <!-- timeline time label -->
                                <div class="time-label">
                                  <span class="bg-secondary">AS AT <?=date('F jS, Y', strtotime($ron->cdate))?></span>
                                </div>
                                <!-- /.timeline-label -->
                              <?php 
                                if(isset($_GET['ref'])){
                                  $ref=clean($_GET['ref']);
                                  $sqlt=$cons->query("SELECT * FROM notifications WHERE userid='$rowu->userid' AND note_type='$ref' ORDER BY id DESC");
                                }
                                else{
                                  $sqlt=$cons->query("SELECT * FROM notifications WHERE userid='$rowu->userid' ORDER BY id DESC");
                                }

                                while($rot=$sqlt->fetch_object()){
                                  ///////////TRANSFERS
                                  if((int)$rot->note_type == 1){ ////DEBITS
                                    $color="text-danger";
                                    $icon='bg-danger';
                                    $sta='<span class="ion ion-arrow-swap text-lg"></span>';
                                    $title='Transfer of funds';
                                  }
                                  //////////////////////DEPOSITS
                                  elseif((int)$rot->note_type == 2){
                                    $color="text-success";
                                    $icon='bg-success';
                                    $sta='<span class="ion ion-arrow-graph-down-right text-lg"></span>';
                                    $title='Deposit of funds';
                                  }
                                  ///////////////////FUND REQUESTS
                                  elseif((int)$rot->note_type == 3){ /////APPROVAL
                                      $color="text-dark";
                                      $icon='bg-success';
                                      $sta='<span class="ion ion-arrow-graph-up-left text-lg"></span>';
                                      $title='Funds from Request';
                                  }
                                  else{
                                      $color="text-secondary";
                                      $icon='bg-secondary';
                                      $sta='<span class="ion ion-contrast text-lg"></span>';
                                      $title='Others';
                                  }

                                ?>

                                  <div class="<?=$color?>">
                                    <i class="fas fa-clock <?=$icon?>"></i>
                                    <div class="timeline-item">
                                      <span class="time"><i class="fas fa-clock"></i> <?=date('h:i:sA', strtotime($rot->created_at))?></span>
                                      <h3 class="timeline-header <?=$color?> font-weight-bold">
                                        <?=$sta.' '.$rot->subject?>
                                      </h3>

                                      <div class="timeline-body">
                                        <?=$rot->description?>
                                      </div>
                                    </div>
                                  </div>
                                <?php 
                                  $j++; 
                                }
                              ?>
                              <?php 
                              }
                              ?>
                              <div>
                                <i class="fas fa-circle bg-gray"></i>
                              </div>
                            </div>
                                
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </section>