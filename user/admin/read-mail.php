
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Read Mail</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active">Read Mail</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">

        <div class="row">
          <div class="col-md-3">
            <a href="./mailbox?compose" class="btn btn-primary btn-block mb-3">Compose</a>

            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Folders</h3>

                <div class="card-tools mt-2">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <div class="card-body p-0">
                <ul class="nav nav-pills flex-column">
                  <li class="nav-item active">
                    <a href="./mailbox" class="nav-link">
                      <i class="fas fa-envelope"></i> Inbox
                      <span class="badge bg-primary float-right">
                        <?php  
                            $sqmx=$cons->query("SELECT * FROM mailbox WHERE email='$sitemail' AND mread='0' ORDER BY id DESC") or die($cons->error);
                            $num=$sqmx->num_rows;
                            if($num > 99){
                              echo '99+';
                            }
                            else{
                              echo $num;
                            }
                        ?>
                      </span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./mailbox?sent" class="nav-link">
                      <i class="fa fa-envelope"></i> Sent
                      <span class="badge bg-success float-right">
                        <?php  
                            $sqmx=$cons->query("SELECT * FROM mailbox WHERE email_from='$sitemail' ORDER BY id DESC") or die($cons->error);
                            $num=$sqmx->num_rows;
                            if($num > 99){
                              echo '99+';
                            }
                            else{
                              echo $num;
                            }
                        ?>
                      </span>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </div>


          <div class="col-md-9">
            <div class="card card-primary card-outline">
              <div class="card-header">
                <h3 class="card-title font-weight-bold">Read Mail</h3>

                <div class="card-tools">
                  <?php
                    $ref=clean($_REQUEST['ref']);
                    if(!isset($_GET['sent'])){
                      $sqw=$cons->query("UPDATE mailbox SET mread='1' WHERE id='$ref'") or die($cons->error);
                    }

                    $sqmx=$cons->query("SELECT MAX(id) AS highest, MIN(id) AS lowest FROM mailbox WHERE email='$sitemail' ORDER BY id DESC") or die($cons->error);
                    $rox=$sqmx->fetch_assoc();
                  ?>
                  <button type="button" class="btn btn-tool btn-sm" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
                    <i class="fa fa-minus"></i></button>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <?php 
                  $sqm=$cons->query("SELECT * FROM mailbox WHERE id='$ref'") or die($cons->error);
                  $rom=$sqm->fetch_assoc();
                ?>

                <div class="mailbox-read-info">
                  <h5 class="font-weight-bold mb-2"><?=sentence($rom['subject'])?></h5>
                  <h6><b>To:</b> <a href="./mailbox?compose&m=<?=$rom['id']?>&ref=<?=$rom['email_from']?>"><?=$rom['email_from']?></a>
                    <span class="mailbox-read-time float-right">
                      <?=formatOutput($rom['mdatetime'])?>
                    </span>
                  </h6>
                </div>

                <div class="mailbox-read-message">
                  <?=stripslashes($rom['message'])?>
                </div>

                <?php
                if(!empty($rom['fpath'])){
                  $fpath = explode(';', $rom['fpath']);
                ?>
                <div class="mt-5 row">
                  <div class="col-md-12">
                    <?php $j=0;
                    while($j < count($fpath)){
                    ?>
                      <div class="mailbox-attachment-info col-2 font-10 mb-3 mr-1 border">
                        <span class="mailbox-attachment-size clearfix">
                          <a href="../assets/img/mailbox/<?=$fpath[$j]?>" class="btn btn-tool mt-0 pt-0 float-right">
                            <i class="fa fa-download"></i>
                          </a>
                          <a href="../assets/img/mailbox/<?=$fpath[$j]?>" class="mailbox-attachment-name">
                            <i class="fas fa-paperclip"></i> Attachment
                          </a>
                        </span>
                      </div>
                    <?php 
                      $j++;
                    }
                    ?>
                  </div>
                </div>
                <?php }?>
                <!-- /.mailbox-read-message -->

              </div>
              <!-- /.card-body -->
              <div class="card-footer">
                <div class="mailbox-controls">
                  <!-- Check all button -->
                  <div class="btn-group">
                    <button type="button" class="btn btn-default btn-sm" onclick="javascript: window.location.href='./mailbox';"><i class="fa fa-times-circle"></i> Back</button>
                    <?php if(!isset($_GET['sent'])){?>
                      <button type="button" class="btn btn-default btn-sm btnDelSelx" id="<?=clean($_REQUEST['ref'])?>"><i class="fa fa-trash"></i> Delete</button>
                      <button type="button" class="btn btn-default btn-sm" onclick="javascript: window.location.href='./mailbox?compose&m=<?=$rom['id']?>&ref=<?=$rom['email_from']?>';"><i class="fa fa-reply"></i> Reply</button>
                    <?php }?>
                    <!-- <button type="button" class="btn btn-default btn-sm" id=""><i class="fa fa-share"></i> Forward</button> -->
                    <button type="button" class="btn btn-default" onclick="javascript: window.open('print-mail.php?ref=<?=$rom['id']?>','Print Mail','width=600;height=500');"><i class="fa fa-print"></i> Print</button>
                  </div>
                  <!-- /.float-right -->
                </div>
              </div>
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        
      </div>
    </section>



  <!-- Modal New Order -->
  <div class="modal fade print-hidden" id="confirmDelete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header text-left">
            <div class="modal-title font-weight-bold float-left" id="myModalLabel">Confirm Delete</div>
            <button type="button" class="close btnDelClose" data-dismiss="modal" aria-hidden="true">×</button>
        </div>
        <div class="modal-body p-0">
          <div class="alert alert-danger mb-0 w-100 rounded-0 text-center text-light text-lg">
            <label><i class="fa fa-question-circle"></i> Are you sure you want to Delete?</label>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-danger btn-sm fa fa-times" id="btnConfirmDelete">
            Delete
          </button>
          <button class="btn btn-default btn-sm btnDelClose" data-dismiss="modal">
            Close
          </button>
        </div>
      </div>
    </div>
  </div>
  <!-- /.modal -->
