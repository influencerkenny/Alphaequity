<?php 
$res=array();
?>
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3 class="m-0">Frequently Ask Questions (FAQ) </h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active">FAQ</li>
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
                  <!-- <div class="card-header">
                    <h3 class="card-title font-weight-bold">Frequently Ask Questions (FAQ)</h3>

                    <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                      </button>
                      <button type="button" class="btn btn-tool" data-card-widget="maximize" data-role="button">
                        <i class="fas fa-expand"></i>
                      </button>
                    </div>
                  </div> -->

                  <div class="card-body">
                    <div class="col-12 p-0">



                      <div id="accordion">
                        <?php 
                        $r=0;
                        $sqf=$cons->query("SELECT DISTINCT(category) AS cat, (SELECT title FROM faq_category WHERE id=faqs.category) AS catname FROM faqs ORDER BY catname ASC");
                        while($rof=$sqf->fetch_object()){
                        ?>
                        <div class="card card-primary">
                          <div class="card-header">
                            <h4 class="card-title w-100">
                              <a class="d-block w-100" data-toggle="collapse" href="#faq<?=$r?>">
                                <?=$rof->catname?>
                              </a>
                            </h4>
                          </div>
                          <div id="faq<?=$r?>" class="collapse show" data-parent="#accordion">
                            <div class="card-body">
                              <?php 
                              $sqfx=$cons->query("SELECT * FROM faqs WHERE category='$rof->cat' ORDER BY id ASC");
                              while($rofx=$sqfx->fetch_object()){
                              ?>
                                <div class="callout callout-danger rounded-0 border-right-0 shadow-none mb-3">
                                  <h5><?=$rofx->question?><hr></h5>

                                  <?=$rofx->answer?>
                                </div>                              
                              <?php
                              }
                              ?>
                            </div>
                          </div>
                        </div>
                        <?php 
                          $r++;
                        }
                        ?>
                      </div>


                    </div>
                  </div>
                </div>
              </div>
            </div>

        </div>
      </section>
