    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Sent Mail</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active">Sent Mail</li>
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
                <h3 class="card-title">Sent Mail</h3>

                <div class="card-tools">
                  <div class="input-group input-group-sm">
                    <input type="text" class="form-control" placeholder="Search Mail" id="sFind">
                  </div>
                </div>
              </div>

              <div class="card-body p-0">
                <?php 
                  $rec_limitm=50;
                
                  if(isset($_REQUEST['mpg'])){
                    $mpg=$_REQUEST['mpg'];
                    $offsetm=$rec_limitm*$mpg;
                    $snr=(($offsetm)+1);
                  }
                  else{
                    $mpg=0;
                    $offsetm=0;
                    $snr=0;
                  }
                
                  $mpg++; $snr++;
                  /////////////////////////////////////////////////////////
                  $sqmx=$cons->query("SELECT * FROM mailbox WHERE email_from='$sitemail' ORDER BY id DESC") or die($cons->error);
                  $num=$sqmx->num_rows;
                ?>
                <div class="mailbox-controls">
                  <!-- Check all button -->
                  <!-- <button type="button" class="btn btn-default btn-sm checkbox-toggle"><i class="fa fa-square-o"></i>
                  </button>
                  <div class="btn-group">
                    <button type="button" class="btn btn-default btn-sm btnDelSelm"><i class="fa fa-trash"></i></button>
                  </div> -->
                  <!-- /.btn-group -->
                  <button type="button" class="btn btn-default btn-sm" onclick="javascript: document.getElementById('spin1').classList.add('fa-spin'); window.location.href=window.location;"><i class="ion ion-ios-refresh-empty" id="spin1"></i></button>
                  <div class="float-right">
                    <?=$snr.'-'.(($snr-1) + $rec_limitm).'/'.$num?>
                    <div class="btn-group">
                      <button type="button" class="btn btn-default btn-sm" onclick="javascript: window.location.href='./mailbox?sent&mpg=<?=($mpg - 2)?>';" <?php if($mpg <= 1){echo 'disabled';}?>><i class="fas fa-chevron-left"></i></button>
                      <button type="button" class="btn btn-default btn-sm" onclick="javascript: window.location.href='./mailbox?sent&mpg=<?=$mpg?>';" <?php if($mpg >= ($num / $rec_limitm)){echo 'disabled';}?>><i class="fas fa-chevron-right"></i></button>
                    </div>
                  </div>
                </div>

                <div class="table-responsive mailbox-messages">
                  <table class="table table-hover table-striped table-mail">
                    <thead>
                      <tr>
                        <th>SUBJECT</th>
                        <th>&emsp;</th>
                        <th>DATE/TIME</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php
                      $sqm=$cons->query("SELECT * FROM mailbox WHERE email_from='$sitemail' ORDER BY id DESC LIMIT $offsetm, $rec_limitm") or die($cons->error);
                      while($rom=$sqm->fetch_assoc()){
                    ?>
                    <tr class="mailrow<?=$rom['id']?>">
                      <!-- <td class="mailbox-star"><a href="#"><i class="fa fa-star text-warning"></i></a></td> -->
                      <td class="mailbox-subject">
                        <a href="./mailbox?readmail&ref=<?=$rom['id']?>"><?=$rom['subject']?></a>
                      </td>
                      <td class="mailbox-attachment"><?php if(!empty($rom['fpath'])){echo '<i class="fa fa-paperclip"></i>';}?></td>
                      <td class="mailbox-date">
                        <?=formatOutput($rom['mdatetime'])?>
                      </td>
                    </tr>
                    <?php 
                      //$snr++;
                      }
                    ?>
                    </tbody>
                  </table>
                  <!-- /.table -->
                </div>
                <!-- /.mail-box-messages -->
              </div>
              <!-- /.card-body -->
              <div class="card-footer p-0">
                <div class="mailbox-controls">
                  <!-- Check all button -->
                  <!-- <button type="button" class="btn btn-default btn-sm checkbox-toggle"><i class="fa fa-square-o"></i>
                  </button>
                  <div class="btn-group">
                    <button type="button" class="btn btn-default btn-sm btnDelSelm"><i class="fa fa-trash"></i></button>
                    <button type="button" class="btn btn-default btn-sm"><i class="fa fa-reply"></i></button>
                    <button type="button" class="btn btn-default btn-sm"><i class="fa fa-share"></i></button>
                  </div> -->
                  <!-- /.btn-group -->
                  <button type="button" class="btn btn-default btn-sm" onclick="javascript: document.getElementById('spin').classList.add('fa-spin'); window.location.href=window.location;"><i class="ion ion-ios-refresh-empty" id="spin"></i></button>
                  <div class="float-right">
                    <?php echo $snr.'-'.(($snr-1) + $rec_limitm).'/'.$num;?>
                    <div class="btn-group">
                      <button type="button" class="btn btn-default btn-sm" onclick="javascript: window.location.href='./mailbox?sent&mpg=<?=($mpg - 2)?>';" <?php if($mpg <= 1){echo 'disabled';}?>><i class="fa fa-chevron-left"></i></button>
                      <button type="button" class="btn btn-default btn-sm" onclick="javascript: window.location.href='./mailbox?sent&mpg=<?=$mpg?>';" <?php if($mpg >= ($num / $rec_limitm)){echo 'disabled';}?>><i class="fa fa-chevron-right"></i></button>
                    </div>
                    <!-- /.btn-group -->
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
    <!-- /.content -->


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
