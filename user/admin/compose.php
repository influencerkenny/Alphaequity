
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Compose</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active">Compose</li>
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
          <a href="./mailbox" class="btn btn-primary btn-block mb-3">Back to Inbox</a>

          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Folders</h3>

              <div class="card-tools">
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
                  <a href="./?mailbox&sent" class="nav-link">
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



        <div class="col-md-9 mb-5">
          <form method="post" enctype="multipart/form-data" id="fmsg" class="fmsg">
          <div class="card card-primary card-outline">
            <div class="card-header">
              <h3 class="card-title font-weight-bold">Compose Message</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool btn-sm" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
                  <i class="fa fa-minus"></i></button>
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <?php 
                $msg=''; $to=''; $subject='';
                if(isset($_REQUEST['ref']) && isset($_REQUEST['m'])){
                  $ref=clean($_REQUEST['ref']);
                  $m=clean($_REQUEST['m']);
                  $sqw=$cons->query("SELECT * FROM mailbox WHERE id='$m'") or die($cons->error);
                  $roww=$sqw->fetch_assoc();
                  if($sqw->num_rows == 0){
                    goto contx;
                  }
                  else{
                    $subject='Re: '.str_replace('Re: ','',$roww['subject']);
                    $msg=$roww['message'];
                    $to=lower($roww['email_from']);
                  }
                }
contx:
                ?>

                <div class="form-group">
                  <label>To </label>
                  <input type="text" class="form-control" id="to" name="to" placeholder="To:" value="<?=(isset($_REQUEST['ref'])?$_REQUEST['ref']:'')?>" <?=(isset($_REQUEST['ref'])?'readonly':'')?>>
                </div>
                <div class="form-group">
                  <label>Subject</label>
                  <input class="form-control" id="subject" name="subject" placeholder="Subject:" value="<?=$subject?>">
                </div>

                <div class="form-group">
                  <p><label>Message</label></p>
                    <textarea id="compose-textarea" name="msg" class="form-control textarea" style="height: 400px;" placeholder="Type here..."> <?php if(!empty($msg)){echo '<p><br /><br /></p><div class="font-11 text-secondary mb-4"><hr /><b>From:</b> '.$ref.' <br /><b>Subject:</b> '.$subject.'<br /> <br />'.$msg.'</div>';}?></textarea>
                </div>

                <div class="form-group" id="attachedfiles">
                </div>
              </div>
              <!-- /.card-body -->
              <div class="card-footer">
                <div class="btn btn-default btn-file">
                  <i class="fa fa-paperclip"></i> Attach File(s)
                  <input type="file" multiple="multiple" name="attachment[]" id="attachment" accept=".pdf,.doc,.docx,.txt,.jpg,.png,.gif,image/jpg,image/png,image/gif, application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/pdf,text/plain">
                </div>
                <div class="float-right">
                  <?php if(!empty($ref)){$link='./mailbox?read-mail&ref='.$m;}else{$link= $tx;}?>
                  <button type="button" class="btn btn-default" onclick="javascript: window.location.href='<?php echo $link;?>';"><i class="fa fa-times"></i> Discard</button>
                  <button type="button" class="btn btn-primary" id="btnSend"><i class="fa fa-envelope"></i> Send</button>
                  <input type="hidden" name="userid" value="<?=$sitemail?>">
                </div>
              </div>
            </div>
            </form>
          </div>
        </div>
      
      </div>
    </section>


