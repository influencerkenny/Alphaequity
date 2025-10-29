
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h4 class="m-0">Deposit from Cryptocurrency</h4>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Deposit</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

      <section class="content">
        <div class="container-fluid">

            <div class="row mb-5">
                <div class="col-md-12">
                    <div class="card component-card">
                        <div class="card-body">
                            <div class="user-profile">
                                <div class="row">
                                    <div class="col-md-8 offset-md-2">
                                        <?php 
                                        if(isset($_SESSION['alert'])){
                                            toast_alert("success", "Your Deposit is been Process", "Thanks!");
                                            unset($_SESSION['alert']); 
                                        }
                                        elseif(isset($_GET['success']) && isset($_SESSION["msg"])){
                                            echo '<script>notify("'.$_SESSION["msg"]["status"].'", "'.upper($_SESSION["msg"]["message"]).'");</script>';
                                            unset($_SESSION['msg']); 
                                        }


                                        if((int)$rowu->status === 1){
                                            ?>
                                            <form method="POST" id="form-deposit" name="form-deposit" enctype="multipart/form-data" onsubmit="javascript: document.getElementById('btnDeposit').innerHTML='Processing...<i class=\'fas fa-spinner fa-spin\'></i>'; document.getElementById('btnDeposit').setAttribute('disabled', true);">

                                                <div class="row mt-4">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="" class="lead font-weight-normal">Crypto Type</label>
                                                            <div class="input-group">
                                                               <select name="crypto_name" id="crypto_name" class="form-control custom-select" onchange="crypto_type(this.value, this.options[this.selectedIndex].text);">
                                                                   <option value="" selected="selected">Select</option>
                                                                   <?php
                                                                    $sql = $cons->query("SELECT * FROM crypto_currency ORDER BY crypto_name");
                                                                    while($rs = $sql->fetch_object()){
                                                                        $data[] = array(
                                                                                'id'=>$rs->id,
                                                                                'wallet_address'=>$rs->wallet_address
                                                                        );
                                                                        ?>
                                                                        <option value="<?= $rs->id ?>" data-shortcode="<?= $rs->short_code ?>" data-title="<?= $rs->crypto_name ?>"><?= ucwords($rs->crypto_name).' ('.$rs->short_code.')' ?></option>
                                                                        <?php
                                                                    }
                                                                   ?>
                                                               </select>

                                                               <input type="hidden" name="cprice" id="cprice">


                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="" class="lead font-weight-normal">Wallet Address</label>
                                                            <div class="input-group ">
                                                                <input type="text" class="form-control" name="wallet_address" id="wallet_address" placeholder="Wallet Address"
                                                                       aria-label="notification" aria-describedby="basic-addon1"
                                                                       readonly>
                                                                <a class="btn btn-primary sm-2" id="btncopy" href="javascript: void(0);" data-clipboard-action="copy" data-clipboard-target="#wallet_address"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-copy"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg> Copy</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="" class="lead font-weight-normal">Amount (USD)</label>
                                                            <div class="input-group ">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text" id="basic-addon1">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                                height="24" viewBox="0 0 24 24" fill="none"
                                                                                stroke="currentColor" stroke-width="2"
                                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                                class="feather feather">
                                                                                <line x1="12" y1="1" x2="12" y2="23"></line>
                                                                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                                                        </svg>
                                                                    </span>
                                                                </div>

                                                                <input type="number" class="form-control" name="amount" id="amount" placeholder="Amount"
                                                                       aria-label="notification" aria-describedby="basic-addon1" min="1">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="" class="lead font-weight-normal">Amount <span id="lblamt"></span></label>
                                                            <div class="input-group ">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text" id="basic-addon2">
                                                                        <i class="fas fa-expand"></i>
                                                                    </span>
                                                                </div>

                                                                <input type="number" class="form-control" name="camount" id="camount" placeholder="0.00000000"
                                                                       aria-label="notification" aria-describedby="basic-addon2" min="1" readonly="readonly">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="widget-content widget-content-area">
                                                            <div class="custom-file-container" data-upload-id="myFirstImage">
                                                                <label class="lead font-weight-normal">Upload (Screenshoot) <a href="javascript:void(0)" class="custom-file-container__image-clear" title="Clear Image">x</a></label>
                                                                <label class="custom-file-container__custom-file" >
                                                                    <input type="file" class="custom-file-container__custom-file__custom-file-input" name="image" accept="image/*">
                                                                    <input type="hidden" name="MAX_FILE_SIZE" value="10485760" />
                                                                    <span class="custom-file-container__custom-file__custom-file-control"></span>
                                                                </label>
                                                                <div class="custom-file-container__image-preview"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12 text-center">
                                                        <input type="hidden" name="cryptodeposit" id="cryptodeposit" value="1">
                                                        
                                                        <button type="button" class="btn btn-primary mb-2 mr-2" name="deposit" id="btnDeposit" >
                                                            <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                                              <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12H4m12 0-4 4m4-4-4-4m3-4h2a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3h-2"/>
                                                            </svg>

                                                             Deposit
                                                         </button>
                                                    </div>
                                                </div>
                                            </form>
                                            <?php
                                        }else{
                                            ?>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div  class="alert custom-alert-1 mb-4 bg-danger border-danger" role="alert">

                                                        <div class="media">
                                                            <div class="alert-icon mr-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-alert-circle"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12" y2="16"></line></svg>
                                                            </div>
                                                            <div class="media-body">
                                                                <div class="d-flex flex-row align-items-center">
                                                                    <div class="alert-text">
                                                                        <strong class="text-uppercase">Warning! </strong><span class="d-block"> Account on <span class="text-uppercase "><b>hold</b></span> contact support.</span>
                                                                    </div>
                                                                    <div class="alert-btn ml-2 ml-md-4">
                                                                        <a class="btn btn-default btn-dismiss text-dark" href="mailto:<?=$contact_email?>">Contact Us</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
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

                </div>
            </div>

            <div class="row mb-5">
                <div class="col-12">



                  <div class="card">
                    <div class="card-header">
                      <h3 class="card-title font-weight-bold">Transactions</h3>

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

                              <table id="tTable" class="table table-hover table-striped w-100">
                              <thead>
                              <tr>
                                <th width="2%">SN</th>
                                <th width="5%" nowrap="nowrap">REF. ID</th>
                                <th class="text-left" nowrap="nowrap">WALLET ADDRESS</th>
                                <th class="text-left" nowrap="nowrap">AMOUNT (<?=upper($rowu->currencycode)?>)</th>
                                <th class="text-left" nowrap="nowrap">CRYPTO TYPE</th>
                                <th class="text-left" nowrap="nowrap">CONV. AMOUNT</th>
                                <th class="text-left" nowrap="nowrap">DATE/TIME</th>
                                <th nowrap="nowrap">STATUS</th>
                              </tr>
                              </thead>
                              <tbody>
                                <?php 
                                $j=($offset+1);
                                $sqln=$cons->query("SELECT * FROM crypto_deposits WHERE userid='$rowu->userid' ORDER BY id DESC");
                                $totrec=$sqln->num_rows;


                                $sqlt=$cons->query("SELECT crypto_deposits.*, (SELECT crypto_name FROM crypto_currency WHERE id=crypto_deposits.crypto_id LIMIT 1) AS crypto_name, (SELECT short_code FROM crypto_currency WHERE id=crypto_deposits.crypto_id LIMIT 1) AS short_code FROM crypto_deposits WHERE userid='$rowu->userid' ORDER BY id DESC LIMIT $offset, $reclimit");
                                while($rot=$sqlt->fetch_object()){
                                ?>
                                <tr class="">
                                  <td class="text-right" width="2%" nowrap="nowrap"><?=$j?>.</td>
                                  <td class="justify-content-center" nowrap="nowrap"><?=$rot->refno?></td>
                                  <td class="text-left"><?=$rot->wallet_address?></td>
                                  <td class="text-right pr-3" nowrap="nowrap"><?=number_format($rot->amount,2).' '.$rowu->currencycode?></td>
                                  <td class="text-left"><?=upper($rot->crypto_name)?></td>
                                  <td class="text-right pr-3" nowrap="nowrap"><?=$rot->crypto_amount.' '.upper($rot->short_code)?></td>
                                  <td class="text-left" nowrap=""><?=date('jS M, Y H:i:s', strtotime($rot->created_at))?></td>
                                  <td class="text-left" nowrap="nowrap"><?=depositStatus($rot->crypto_status)?></td>
                                </tr>
                                <?php $j++; }?>
                              </tbody>
                              </table>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="col-12 col-md-12 w-100 pt-4 pr-3">
                        <ul class="pagination justify-content-end margin-auto pl-3 pr-3 btn-group">
                          <li class="page-item <?=(($pg > 1)?'':'d-none')?>">
                            <a class="page-link" href="./crypto-deposit?pg=<?=($pg-2)?>" title="Previous"> <i class="fa fa-chevron-left"></i> </a>
                          </li>
                          <li class="page-item">
                            <a class="page-link bg-info" href="#" title="Page Number"> <?=($pg)?> </a>
                          </li>
                          <li class="page-item <?=((($totrec - ($offset + $reclimit)) > 0)?'':'d-none')?>">
                            <a class="page-link" href="./crypto-deposit?pg=<?=$pg?>" title="Next">  <i class="fa fa-chevron-right"></i></a>
                          </li>
                        </ul>
                      </div>

                    </div>
                  </div>
                </div>
            </div>

        </div>
      </section>




      <div class="modal fade" id="modal-pin" data-backdrop="static" data-keyboard="true" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm">
          <div class="modal-content">
            <form method="post" id="form-pin" name="form-pin">
              <div class="modal-header">
                <h4 class="modal-title">YOUR PIN</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="form-group text-center">
                  <label class="w-75 text-left lead font-weight-light pl-1">Enter Your PIN</label>
                  <div class="input-group text-center justify-content-center">
                    <input type="password" name="transpin1" id="transpin1" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                    <input type="password" name="transpin2" id="transpin2" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                    <input type="password" name="transpin3" id="transpin3" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                    <input type="password" name="transpin4" id="transpin4" class="form-control rounded-0 h-45 numonly mr-2 text-center" placeholder="0" required="required" minlength="1" maxlength="1" style="max-width: 40px !important;">
                  </div>
                </div>
              </div>
              <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-default rounded-0 pl-5 pr-5 d-none" data-dismiss="modal" id="btnCloseConfirmPIN">CANCEL</button>
                <button type="button" class="btn btn-info rounded-0 pl-5 pr-5 btn-block" name="btnConfirmPIN" id="btnConfirmPIN">CONFIRM PIN</button>
              </div>
            </form>
          </div>
        </div>
      </div>




<script src="../assets/js/file-upload/file-upload-with-preview.min.js"></script>
<script src="../assets/js/dropify/dropify.min.js"></script>
<script src="../assets/js/clipboard/clipboard.min.js"></script>
<script src="../assets/js/forms/custom-clipboard.js"></script>
<script src="../assets/js/md5.js"></script>
<script>
  $('.numonly').ForceNumericOnly();
    var data = <?= @json_encode($data); ?>;

    function crypto_type(id, txt){
        var curr = $('select[name="crypto_name"] option:selected').data('title').toLowerCase();

        for(var i = 0; i < data.length; i++){
            if(id == data[i].id){
                var lbl = txt.split('(');
                lbl = lbl[1].replace(')', '');

                $("#wallet_address").val(data[i].wallet_address);
                $("#lblamt").html('in ' + lbl);
                $('#basic-addon2').html(lbl);
                $('#camount').val('0.00000000');
            }
        }

        if(document.getElementById('crypto_name').value.length === 0){
            $("#wallet_address").val('');
            $("#lblamt").html('');
            $('#basic-addon2').html('<i class="fas fa-expand"></i>');
        }
        else{
            ////https://blockchain.info/ticker FROM BTC ONLY
            $.getJSON("https://api.coingecko.com/api/v3/coins/markets?vs_currency=usd&ids=" + curr, function(btcJsonData) { //alert(JSON.parse(JSON.stringify(btcJsonData[0])));
                var price = btcJsonData[0]['current_price'];

                $('#cprice').val(toCryptoCurrencyFormat('' + price));
            })
            .fail(function() {
                notify('error', 'Error while fetching current price!');
                $('#camount').val('0.00000000');
            });

        }
    }
    var firstUpload = new FileUploadWithPreview('myFirstImage');

    document.getElementById('btncopy').addEventListener('click', function(){
        if(document.getElementById('wallet_address').value.length > 0){
            notify('success', 'COPIED SUCCESSFULLY!');
        }
    });

    $(document).on('input', 'input#amount', function(){
        var amt = $(this).val().replace(/ /g,'').replace(/,/g,'');
        var sym = $('select[name="crypto_name"] option:selected').data('shortcode');
        var cprice = $('input[name="cprice"]').val();

        $('#camount').val(parseFloat(amt) / parseFloat(cprice));
    });



    function toCurrencyFormat(stringValue) {
        var value = parseFloat(stringValue.replace(/[^\d.]/g, '')).toFixed(2);
        return $.isNumeric(value) ? value : 0;
    }

    function toCryptoCurrencyFormat(stringValue) {
        var value = stringValue.replace(/[^\d.]/g, '');
        return $.isNumeric(value) ? value : 0;
    }


    $('#btnDeposit').click(function(){
        var amt=$.trim($('input[name="amount"]').val().replace(/,/g,'').replace(/ /g,''));
        var ctype=$.trim($('select[name="crypto_name"]').val());
        var waddress=$.trim($('input[name="wallet_address"]').val());
        var img=$.trim($('input[name="image"]').val());

        if(isNaN(amt) || amt.length === 0 || parseFloat(amt) <= 0){
            notify('error', 'Invalid amount entered!');
            $('input[name="amount"]').focus();
            return false;
        }
        else if(ctype.length === 0){
            notify('error', 'Select Crypto Type!');
            $('select[name="crypto_name"]').focus();
            return false;
        }
        else if(waddress.length === 0){
            notify('error', 'Wallet Address is required!');
            $('input[name="wallet_address"]').focus();
            return false;
        }
        else if(img.length === 0){
            notify('error', 'Payment Screenshot is required!');
            $('input[name="image"]').focus();
            return false;
        }
        else{
            $('#modal-pin').modal('toggle');
        }
    })

    $('#btnConfirmPIN').click(function(){
        var htm=document.getElementById('btnConfirmPIN').innerHTML;
        var p1=$('#transpin1').val();
        var p2=$('#transpin2').val();
        var p3=$('#transpin3').val();
        var p4=$('#transpin4').val();

        var pin = p1.toString() + p2.toString() + p3.toString() + p4.toString();
        var upin = '<?=$rowu->transfer_pin?>';

        if(upin === md5(pin)){
            document.getElementById('btnConfirmPIN').innerHTML='VERIFYING...<i class=\'fas fa-spinner fa-spin\'></i>'; 
            document.getElementById('btnConfirmPIN').setAttribute('disabled', true);  
            document.getElementById('btnCloseConfirmPIN').setAttribute('disabled', true);

            $('#form-deposit').submit();
            return;
        }
        else{
            notify('error', 'INCORRECT PIN!');
            $('#transpin1').val('');
            $('#transpin2').val('');
            $('#transpin3').val('');
            $('#transpin4').val('');

            $('#transpin1').focus();
            return false;
        }

        /*$.ajax({
            url: 'verify-pin.php',
            type: 'POST', 
            dataType: 'json', 
            data: {'userid': '<?=md5($rowu->id)?>', 'pin': pin},
            beforeSend: function(){
                document.getElementById('btnConfirmPIN').innerHTML='VERIFYING...<i class=\'fas fa-spinner fa-spin\'></i>'; 
                document.getElementById('btnConfirmPIN').setAttribute('disabled', true);  
                document.getElementById('btnCloseConfirmPIN').setAttribute('disabled', true);
            }, 
            success: function(res){
                //if(<?=$rowu->transfer_pin?> === )
            }
        });*/
    });


    $('#transpin1').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin1').val())){
        if(ev.which === 13){
          $('#transpin2').focus().select();
        }
        else if($(this).length > 0){
          $('#transpin2').focus().select();
        }
        else{
          $('#transpin1').focus();
        }
      }
    });

    $('#transpin2').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin2').val())){
        if(ev.which === 13){
          $('#transpin3').focus().select();
        }
        else if($(this).length > 0){
          $('#transpin3').focus().select();
        }
        else{
          $('#transpin2').focus();
        }
      }
      else{
        $('#transpin1').focus().select();
      }
    });

    $('#transpin3').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin3').val())){
        if(ev.which === 13){
          $('#transpin4').focus().select();
        }
        else if($(this).length > 0){
          $('#transpin4').focus().select();
        }
        else{
          $('#transpin3').focus();
        }
      }
      else{
        $('#transpin2').focus().select();
      }
    });

    $('#transpin4').keyup(function(ev){
      if((ev.which !== 8 || (ev.keyCode !== 8 && ev.keyCode !== 46)) && !isNaN($('#transpin4').val())){
        if(ev.which === 13){
          $('#btnConfirmPIN').focus();
        }
        else if($(this).length > 0){
          $('#btnConfirmPIN').focus();
        }
        else{
          $('#transpin4').focus();
        }
      }
      else{
        $('#transpin3').focus().select();
      }
    });





</script>
