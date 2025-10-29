<?php 
if(isset($_REQUEST['sent'])){
  require_once('sent-mail.php');
}
elseif(isset($_REQUEST['compose'])){
  require_once('compose.php');
}
elseif(isset($_REQUEST['readmail'])){
  require_once('read-mail.php');
}
else{
?>
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Inbox</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active">Inbox</li>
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
                <h3 class="card-title">Inbox</h3>

                <div class="card-tools">
                  <div class="input-group input-group-sm">
                    <input type="text" class="form-control" placeholder="Search Mail" id="sFind">
                  </div>
                </div>
              </div>

              <div class="card-body p-0">
                <?php 
                  $mrec_limit=50;
                
                  if(isset($_REQUEST['mpg'])){
                    $mpg=$_REQUEST['mpg'];
                    $moffset=$mrec_limit*$mpg;
                    $snr=(($moffset)+1);
                  }
                  else{
                    $mpg=0;
                    $moffset=0;
                    $snr=0;
                  }
                
                  $mpg++; $snr++;
                  /////////////////////////////////////////////////////////
                  $sqmx=$cons->query("SELECT * FROM mailbox WHERE email='$sitemail' ORDER BY id DESC") or die($cons->error);
                  $num=$sqmx->num_rows;
                ?>
                <div class="mailbox-controls">
                  <!-- Check all button -->
                  <button type="button" class="btn btn-default btn-sm checkbox-toggle"><i class="ion ion-android-checkbox-outline-blank"></i>
                  </button>
                  <div class="btn-group">
                    <button type="button" class="btn btn-default btn-sm btnDelSelm"><i class="fas fa-trash"></i></button>
                  </div>
                  <!-- /.btn-group -->
                  <button type="button" class="btn btn-default btn-sm" onclick="javascript: document.getElementById('spin1').classList.add('fa-spin'); window.location.href=window.location;"><i class="ion ion-ios-refresh-empty" id="spin1"></i></button>
                  <div class="float-right">
                    <?php echo $snr.'-'.(($snr-1) + $mrec_limit).'/'.$num;?>
                    <div class="btn-group">
                      <button type="button" class="btn btn-default btn-sm" onclick="javascript: window.location.href='./mailbox?mpg=<?=($mpg - 2)?>';" <?php if($mpg <= 1){echo 'disabled';}?>><i class="fa fa-chevron-left"></i></button>
                      <button type="button" class="btn btn-default btn-sm" onclick="javascript: window.location.href='./mailbox?mpg=<?=$mpg?>';" <?php if($mpg >= ($num / $mrec_limit)){echo 'disabled';}?>><i class="fa fa-chevron-right"></i></button>
                    </div>
                  </div>
                </div>

                <div class="table-responsive mailbox-messages">
                  <table class="table table-hover table-striped table-mail">
                    <thead>
                      <tr>
                        <th>&emsp;</th>
                        <th>SENDER</th>
                        <th>SUBJECT</th>
                        <th>&emsp;</th>
                        <th>DATE/TIME</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php
                      $sqm=$cons->query("SELECT * FROM mailbox WHERE email='$sitemail' ORDER BY id DESC LIMIT $moffset, $mrec_limit") or die($cons->error);
                      while($rom=$sqm->fetch_assoc()){
                    ?>
                    <tr class="mailrow<?=$rom['id']?>">
                      <td>
                        <div class="icheck-primary">
                          <input type="checkbox" class="chkm" value="<?=$rom['id']?>" id="check<?=$rom['id']?>">
                          <label for="check<?=$rom['id']?>"></label>
                        </div>
                      </td>
                      <!-- <td class="mailbox-star"><a href="#"><i class="fa fa-star text-warning"></i></a></td> -->
                      <td class="mailbox-name"><a href="./mailbox?readmail&ref=<?=$rom['id']?>"><?=sentence($rom['fullname'])?></a></td>
                      <td class="mailbox-subject">
                        <?php if($rom['mread'] == 0){echo '<b>'.$rom['subject'].'</b>';}else{echo $rom['subject'];}?>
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
                  <button type="button" class="btn btn-default btn-sm checkbox-toggle"><i class="ion ion-android-checkbox-outline-blank"></i>
                  </button>
                  <div class="btn-group">
                    <button type="button" class="btn btn-default btn-sm btnDelSelm"><i class="fa fa-trash"></i></button>
                  </div>
                  <!-- /.btn-group -->
                  <button type="button" class="btn btn-default btn-sm" onclick="javascript: document.getElementById('spin').classList.add('fa-spin'); window.location.href=window.location;"><i class="ion ion-ios-refresh-empty" id="spin"></i></button>
                  <div class="float-right">
                    <?php echo $snr.'-'.(($snr-1) + $mrec_limit).'/'.$num;?>
                    <div class="btn-group">
                      <button type="button" class="btn btn-default btn-sm" onclick="javascript: window.location.href='./mailbox?mpg=<?=($mpg - 2)?>';" <?php if($mpg <= 1){echo 'disabled';}?>><i class="fa fa-chevron-left"></i></button>
                      <button type="button" class="btn btn-default btn-sm" onclick="javascript: window.location.href='./mailbox?mpg=<?=$mpg?>';" <?php if($mpg >= ($num / $mrec_limit)){echo 'disabled';}?>><i class="fa fa-chevron-right"></i></button>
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
<?php 
}
?>

<script type="text/javascript">
  $(document).ready(function(){
      //Enable check and uncheck all functionality
    $('.checkbox-toggle').click(function () {
        var clicks = $(this).data('clicks');
        if (clicks) {
          //Uncheck all checkboxes
          $('.mailbox-messages input[type=\'checkbox\']').prop('checked', false);
          $('.checkbox-toggle .ion.ion-ios-checkmark-empty').removeClass('ion-ios-checkmark-empty').addClass('ion-android-checkbox-outline-blank');
        } else {
          //Check all checkboxes
          $('.mailbox-messages input[type=\'checkbox\']').prop('checked', true);
          $('.checkbox-toggle .ion.ion-android-checkbox-outline-blank').removeClass('ion-android-checkbox-outline-blank').addClass('ion-ios-checkmark-empty');
        }
        $(this).data('clicks', !clicks);
    });

      //Handle starring for glyphicon and font awesome
    $('.mailbox-star').click(function (e) {
        e.preventDefault();
        //detect type
        var $this = $(this).find('a > i');
        var glyph = $this.hasClass('glyphicon');
        var fa    = $this.hasClass('fa');

        //Switch states
        if (glyph) {
          $this.toggleClass('glyphicon-star');
          $this.toggleClass('glyphicon-star-empty');
        }

        if (fa) {
          $this.toggleClass('fa-star');
          $this.toggleClass('fa-star-o');
        }
    });



    $('.btnDelSelm').click(function(){
        var cnt=0;
        $('.chkm').each(function(){
          if($(this).is(':checked')){
            cnt++;
          }
        });
        
        setTimeout(function(){
          if(cnt > 0){
            $('#confirmDelete').modal('toggle');
          }
          else{
            toastr.info('No Mail was selected!')
          }
        }, 500);
    });

    $('.btnDelSelx').click(function(){
        var htm = $('.btnDelSelx').html();
        var id=$(this).attr('id');
        if(confirm("Are you sure you want to DELETE Mail?")){
          $.ajax({
            url     : 'process.php',
            type    : 'POST',
            dataType : 'json',
            cache    : false,
            data     : {'id' : id, 'type' : 'deleteMail'},
            beforeSend: function(){
              $('.btnDelSelx').html('<i class="fa fa-spinner fa-spin"></i> Deleting...').attr('disabled', true);
            },
            success: function(result){  //alert(result);
              $('.btnDelSelx').html(htm);
              if(result.success){
                toastr.success('Mail has been Deleted successfully!');
                setTimeout(function (){window.location.href='./mailbox';},1500);
              }
              else{
                toastr.error(result.error);
              }
            }
          });
        }
    });



    $('#btnConfirmDelete').click(function(){
        var htm = $('#btnConfirmDelete').html();
        var cnt=0; var tot=0;
        $('.chkm').each(function(){
          if($(this).is(':checked')){
            var id=$(this).val();
            $.ajax({
              url     : 'process.php',
              type    : 'POST',
              dataType : 'json',
              cache    : false,
              data     : {'id' : id, 'type' : 'deleteMail'},
              beforeSend: function(){
                $('#btnConfirmDelete').html('<i class="fa fa-spinner fa-spin"></i> Deleting...').attr('disabled', true);
                $('.btnDelClose').attr('disabled', true);
              },
              success: function(result){
                if(result.success){
                  $('tr.mailrow'+id).remove();
                  cnt++;
                }
              }
            });
            tot++;
          }
        });

        $('#btnConfirmDelete').html('<i class="fa fa-spinner fa-spin"></i> Deleting...').attr('disabled', false);
        $('.btnDelClose').attr('disabled', false);
        $('#confirmDelete').modal('toggle');

        setTimeout(function (){
          if(cnt === tot-1){
            toastr.success('Mail(s) has been Deleted!');
            window.location.href='./mailbox';
          }
          else if(cnt === 0){
            toastr.error('Unable to Delete Mail!')
          }
          else{
            toastr.warning('Some Mails could not be deleted!')
          }  
        }, 300);    
    });




    $('#attachment').change(function(){
        var files=$('#attachment').prop('files');
        var names=$.map(files, function(val){return val.name;});
        var size=$.map(files, function(val){return val.size;});
        var sn=$('#attachedfiles .attach').length;

        $.each(names, function(i, name){//1048576
          if(size[i]/1024 < 1028){
            var fsize=(size[i]/1024).toFixed(2);
            fsize += 'KB';
          }
          else{
            var fsize=(size[i]/1048576).toFixed(2);
            fsize += 'MB';
          }
          $('#attachedfiles').append('<div class="col-12 col-md-12 font-11 mb-1 pl-0 attach attach'+(sn + i)+'" id="'+(sn + i)+'"><button class="btn btn-tool" id="'+(sn+i)+'" onclick="javascript: removeFile(this.id,\''+name+'\');" title="Remove File"><i class="fa fa-times"></i></button><i class="fa fa-paperclip"></i> '+name+' ('+fsize+')</div>');
        });
    });



    $('#btnSend').click(function(evt){

        var htm=$('#btnSend').html();
        var formData = new FormData($('#fmsg')[0]);
        formData.append('type', 'sendCompose');
        $.ajax({
          url: 'process.php',
          type: 'POST',
          //dataType: 'json',
          processData: false,
          contentType: false,
          data: formData,
          beforeSend: function(){
            $('#btnSend').html('<i class="fa fa-spinner fa-spin"></i> Sending...').attr('disabled', true);
          },
          success: function(result){ alert(result);
            $('#btnSend').html(htm).attr('disabled', false);
            if(result.success){
              toastr.success('Sent successfully!');
              $('#subject').val('');
              $('#to').val('');
              $('#attachedfiles').html('');
              $('#compose-textarea').summernote('reset');
              setTimeout(function(){window.location.href='./mailbox';}, 1500);
            }
            else{
              if(result.error){
                toastr.error(result.error);
              }
              if(result.errors.to){
                toastr.error(result.errors.to);
              }
              if(result.errors.subject){
                toastr.error(result.errors.subject);
              }
              if(result.errors.msg){
                toastr.error(result.errors.msg);
              }
            }
          },
          error: function(){
            $('#btnSend').html(htm).attr('disabled', false);
            toastr.error('Unable to send message!');
          }
        });

        evt.preventDefault();
    });




    $("#sFind").keyup(function () {
        var value = this.value.toLowerCase().trim();
        
        $("table.table-mail tr").each(function (index) {
          if (!index || index===0 || index === -1){ return;}
          $(this).find("td").each(function () {
            var id = $(this).text().toLowerCase().trim();
            var not_found = (id.indexOf(value) === -1);
            $(this).closest('tr').toggle(!not_found);
            return not_found;
          });
        });
    });






  });
</script>