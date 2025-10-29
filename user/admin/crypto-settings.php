<?php

if(isset($_POST['delete_crypto_currency'])){
    require_once('conf/config.inc.php');
    $crypto_id = $_POST['crypto_currency_id'];
    
    $del = $cons->query("DELETE FROM crypto_currency WHERE MD5(id) = '$crypto_id'");

    if($del){
        echo json_encode(['error'=>'1','msg'=>'Delete successfully']);
    }else{
        echo json_encode(['error'=>'0','msg'=>'Cant delete']);
    }
    exit();
}

if(isset($_POST['crypto_save'])){

    $crypto_name = clean($_POST['crypto_name']);
    $crypto_code = upper(clean($_POST['crypto_code']));
    $wallet_address = clean($_POST['wallet_address']);
    $mindepo = str_replace(array(' ',','),'', clean($_POST['mindepo']));
    $maxdepo = str_replace(array(' ',','),'', clean($_POST['maxdepo']));
    $mintrans = str_replace(array(' ',','),'', clean($_POST['mintrans']));
    $maxtrans = str_replace(array(' ',','),'', clean($_POST['maxtrans']));

    $sqe=$cons->query("SELECT * FROM crypto_currency WHERE LCASE(crypto_name)=LCASE('$crypto_name')");
    if($sqe->num_rows === 0){

        $sql = "INSERT INTO crypto_currency SET 
                                    crypto_name='$crypto_name', 
                                    short_code='$crypto_code', 
                                    wallet_address='$wallet_address', 
                                    trans_limit_min='$mindepo', 
                                    trans_limit_max='$maxdepo', 
                                    with_limit_min='$mintrans', 
                                    with_limit_max='$maxtrans'";

        $stmt = $cons->query($sql);

        if($stmt){
            toast_alert('success','Wallet Add Successfully','Success');
        }else{
            toast_alert('error','Something Went Wrong');
        }
    }
    else{
        toast_alert('error','Wallet Address Already Exists');
    }

}

if(isset($_POST['crypto_edit'])){

    $crypto_name = clean($_POST['crypto_name']);
    $crypto_code = upper(clean($_POST['crypto_code']));
    $wallet_address = clean($_POST['wallet_address']);
    $mindepo = str_replace(array(' ',','),'', clean($_POST['mindepo']));
    $maxdepo = str_replace(array(' ',','),'', clean($_POST['maxdepo']));
    $mintrans = str_replace(array(' ',','),'', clean($_POST['mintrans']));
    $maxtrans = str_replace(array(' ',','),'', clean($_POST['maxtrans']));
    $crypto_id = clean($_POST['crypto_id']);

    $sql = "UPDATE crypto_currency SET 
                                crypto_name='$crypto_name', 
                                short_code='$crypto_code', 
                                wallet_address='$wallet_address', 
                                trans_limit_min='$mindepo', 
                                trans_limit_max='$maxdepo', 
                                with_limit_min='$mintrans', 
                                with_limit_max='$maxtrans' 
                            WHERE MD5(id)='$crypto_id'";

    $stmt = $cons->query($sql);

    if($stmt){
        toast_alert('success','Crypto Saved Successfully','Saved');
    }else{
        toast_alert('error','Sorry something went wrong');
    }
}

?>


  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h4 class="m-0">Cryptocurrency Settings</h4>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Settings</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

      <section class="content">
        <div class="container-fluid mb-5">


            <a href="" data-target="#editModal" data-toggle="modal" class="show-modal"></a>

            <!--  BEGIN CONTENT AREA  -->
            <div id="content" class="card">
                <div class="card-body">

                    <div class="row">
                        <div class="col-md-12 mt-3">
                            <button type="button" class="btn btn-primary mb-2 mr-2" data-toggle="modal" data-target="#exampleModal" style="float:right">
                                Add Crypto
                            </button>
                        </div>
                    </div>

                    <div class="row" id="cancel-row">

                        <div class="col-xl-12 col-lg-12 col-sm-12 ">
                            <div class="widget-content widget-content-area br-6">
                                <div class="table-responsive mb-4 mt-4">
                                    <table id="default-ordering" class="table table-hover" style="width:100%">
                                        <thead>
                                        <tr>
                                            <th>S/N</th>
                                            <th>Crypto Name</th>
                                            <th>Wallet Address</th>
                                            <th>Deposit Info</th>
                                            <th>Transfer Info</th>
                                            <th>Date</th>
                                            <th colspan="2" class="text-center dt-no-sorting">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        $sql = "SELECT * FROM crypto_currency ORDER BY crypto_name ";
                                        $stmt = $cons->query($sql);
                                        $sn=1;
                                        while ($row = $stmt->fetch_assoc()){
                                            $id = $row['id'];
                                            ?>

                                            <tr>
                                                <td><?= $sn++ ?></td>
                                                <td><?= $row['crypto_name'] ?></td>
                                                <td><?= $row['wallet_address'] ?></td>
                                                <td>
                                                    MIN: <?= $row['trans_limit_min'] ?> USD
                                                    <span class="d-block">
                                                        MAX: <?= $row['trans_limit_max'] ?> USD
                                                    </span>
                                                </td>
                                                <td>
                                                    MIN: <?= $row['with_limit_min'] ?> USD
                                                    <span class="d-block">
                                                        MAX: <?= $row['with_limit_max'] ?> USD
                                                    </span>
                                                </td>
                                                <td><?= $row['created_at'] ?></td>
                                                <td class="text-center">
                                                    <a  class="btn btn-primary edit-crypto" data-name="<?= $row['crypto_name'] ?>" data-wallet-address="<?= $row['wallet_address'] ?>" data-id="<?= md5($row['id'])?>" data-code="<?= $row['short_code']?>" data-mindepo="<?= $row['trans_limit_min']?>" data-maxdepo="<?= $row['trans_limit_max']?>" data-mintrans="<?= $row['with_limit_min']?>" data-maxtrans="<?= $row['with_limit_max']?>">Edit</a> 
                                                </td>
                                                <td>
                                                    <form action="./crypto-currrency" method="post" >
                                                        <input type="text" hidden name="crypto_id" value="<?=md5($row['id'])?>">
                                                        <button class="btn btn-danger delete-crypto-currency"  data-id="<?= md5($row['id']) ?>" name="delete" ><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x-circle text-white"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg></button>
                                                    </form>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Add Crypto</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>                            
                                        </button>
                                    </div>
                                    <form action="" method="post">
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-11 mx-auto">
                                                    <div class="row">
                                                        <div class="form-group col-8">
                                                            <label>Crypto Name</label>
                                                            <input type="text" class="form-control mb-4" name="crypto_name"  placeholder="Crypto Name" value="" required>
                                                        </div>
                                                        <div class="form-group col-4">
                                                            <label>Crypto Code</label>
                                                            <input type="text" class="form-control mb-4" name="crypto_code" placeholder="BTC" value="" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Wallet Address</label>
                                                        <input type="text" class="form-control mb-4" name="wallet_address" placeholder="Wallet Address" value="" required>
                                                    </div>
                                                    <div class="row">
                                                        <div class="form-group col-6">
                                                            <label>Min. Deposit Limit (USD)</label>
                                                            <input type="text" class="form-control mb-4" name="mindepo" placeholder="0.00" value="" required>
                                                        </div>
                                                        <div class="form-group col-6">
                                                            <label>Max. Deposit Limit (USD)</label>
                                                            <input type="text" class="form-control mb-4" name="maxdepo" placeholder="0.00" value="" required>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="form-group col-6">
                                                            <label>Min. Transfer Limit (USD)</label>
                                                            <input type="text" class="form-control mb-4" name="mintrans" placeholder="0.00" value="" required>
                                                        </div>
                                                        <div class="form-group col-6">
                                                            <label>Max. Transfer Limit (USD)</label>
                                                            <input type="text" class="form-control mb-4" name="maxtrans" placeholder="0.00" value="" required>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                            <button type="submit" name="crypto_save" class="btn btn-primary">Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            

                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Edit Crypto Currency</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>                            </button>
                                    </div>
                                    <form action="" method="post">
                                        <div class="modal-body">

                                            <div class="row">
                                                <div class="col-md-11 mx-auto">
                                                    <div class="row">
                                                        <div class="form-group col-8">
                                                            <label>Crypto Name</label>
                                                            <input type="text" class="form-control mb-4" name="crypto_name" id="crypto_name" placeholder="Crypto Name" required>
                                                        </div>
                                                        <div class="form-group col-4">
                                                            <label>Crypto Code</label>
                                                            <input type="text" class="form-control mb-4" name="crypto_code" id="crypto_code" placeholder="BTC" value="" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Wallet Address</label>
                                                        <input type="text" class="form-control mb-4" name="wallet_address" placeholder="Wallet Address" id="wallet_address" value="" required>
                                                    </div>
                                                    <div class="row">
                                                        <div class="form-group col-6">
                                                            <label>Min. Deposit Limit (USD)</label>
                                                            <input type="text" class="form-control mb-4" name="mindepo" id="mindepo" placeholder="0.00" value="" required>
                                                        </div>
                                                        <div class="form-group col-6">
                                                            <label>Max. Deposit Limit (USD)</label>
                                                            <input type="text" class="form-control mb-4" name="maxdepo" id="maxdepo" placeholder="0.00" value="" required>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="form-group col-6">
                                                            <label>Min. Transfer Limit (USD)</label>
                                                            <input type="text" class="form-control mb-4" name="mintrans" id="mintrans" placeholder="0.00" value="" required>
                                                        </div>
                                                        <div class="form-group col-6">
                                                            <label>Max. Transfer Limit (USD)</label>
                                                            <input type="text" class="form-control mb-4" name="maxtrans" id="maxtrans" placeholder="0.00" value="" required>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="crypto_id" id="crypto_id">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                            <button type="sumbit" name="crypto_edit" class="btn btn-primary">Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

<script>

    $(".edit-crypto").click(function (e){
        e.preventDefault();
        $("#crypto_name").val($(this).data('name'));
        $("#crypto_code").val($(this).data('code'));
        $("#wallet_address").val($(this).data('wallet-address'));
        $("#crypto_id").val($(this).data('id'));
        $("#mindepo").val($(this).data('mindepo'));
        $("#maxdepo").val($(this).data('maxdepo'));
        $("#mintrans").val($(this).data('mintrans'));
        $("#maxtrans").val($(this).data('maxtrans'));
        $(".show-modal").click();
    });


    $(".delete-crypto-currency").on('click',function(e){
       e.preventDefault();
       let crypto_id = $(this).data('id');

        swal({
             title: 'Are you sure?',
             text: "You won't be able to revert this!",
             type: 'warning',
             showCancelButton: true,
             confirmButtonText: 'Delete',
             padding: '2em'
         }).then(function(result) {
             if (result.value) {

                  $.ajax({
                        url : './crypto-settings.php',
                        type : 'post',
                        dataType : 'json',
                        data : {
                            'delete_crypto_currency' : '',
                            'crypto_currency_id' : crypto_id
                        },
                        timeout : 45000,
                        success : function(data){
                            //console.log(data);


                            if(data.error == 1){
                                toast(data.msg,'success');
                            }else{
                                toast(data.msg,'error');
                            }

                            setTimeout(function(){
                                window.location.href='./crypto-settings';
                            },1000)
                        },
                        error : function(er){
                            //alert(er.responseText);
                            toast('error network','error');
                        }
                    });

             }
         })

    });


    function toast(msg,type){
        return swal({
            type: type,
            title: type,
            text: msg,
            padding: "2em"
        });
    }
</script>
