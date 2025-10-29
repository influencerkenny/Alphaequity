<?php

$id = clean($_GET['id']);
$sql = "SELECT crypto_deposits.*, (SELECT fullname FROM users WHERE userid=crypto_deposits.userid) AS fullname, (SELECT email FROM users WHERE userid=crypto_deposits.userid) AS email, (SELECT currency_symbol FROM currencies WHERE id=(SELECT currency FROM users WHERE userid=crypto_deposits.userid)) AS curr, (SELECT crypto_name FROM crypto_currency WHERE id=crypto_deposits.crypto_id) AS crypto_name FROM crypto_deposits WHERE MD5(refno)='$id'";

$data = $cons->query($sql);

$result = $data->fetch_object();
$id1 = $result->id;
$currency = $result->curr;
$fullName = $result->fullname;



//$email = $result['acct_email'];

/*if((int)$result->crypto_status === 1){
    $trans_type = '<span class="text-success">Credit</span>';
}else if((int)$result->crypto_status === 2){
    $trans_type = '<span class="text-danger">Debit</span>';
}else*/
if((int)$result->crypto_status === 0){
    $tran_status = '<span class="text-success">Processing</span>';
}else if((int)$result->crypto_status === 1){
    $tran_status = '<span class="text-success">Approved</span>';
}else if((int)$result->crypto_status === 3){
    $tran_status = '<span class="text-danger">Declined</span>';
}else if((int)$result->crypto_status === 2) {
    $tran_status = '<span class="text-danger">On Hold</span>';
}

if(isset($_POST['trans_delete'])){
    $trans_delete = $_POST['trans_delete'];

   // $sql = "DELETE FROM transactions WHERE id =$id";
   $sql = "DELETE FROM crypto_deposits WHERE MD5(refno)='$id'";
   $sql2 = "DELETE FROM transactions WHERE MD5(refno)='$id'";
    
    $stmt = $cons->query($sql);
    $stmt2 = $cons->query($sql2);


    if($stmt){
        toast_alert_deposit('success','Transaction Deleted Successfully', 'Deleted');
    }else{
        toast_alert('error', 'Sorry Something Went Wrong');
    }
}



if(isset($_POST['accept'])){
    $sql = "UPDATE crypto_deposits SET crypto_status='1' WHERE MD5(refno)='$id'";
    $stmt = $cons->query($sql);

    if($stmt) {
        $sqe=$cons->query("SELECT * FROM users WHERE userid='$result->userid'");
        $roe=$sqe->fetch_object();

        if($sqe->num_rows > 0){
            $sql2 = "UPDATE users SET balance=($roe->balance + $result->amount) WHERE userid='$result->userid'";
            $stmt2 = $cons->query($sql2);

            if ($stmt2) {
                $amount = $result->amount;
                $crypto_name = $result->crypto_name;
                $APP_NAME = $sitetitle;
                $tran_status = "APPROVED";
                $reference_id = $result->refno;

                ///////////ADD TO TRANSACTION TABLE
                $sqa=$cons->query("INSERT INTO transactions SET 
                  refno='$reference_id',
                  userid='$result->userid',
                  current_balance='$roe->balance',
                  operation_type='1',
                  currency=(SELECT currency FROM users WHERE userid='$result->userid'),
                  charges='0.00',
                  amount='$amount',
                  new_balance=($roe->balance + $amount),
                  description='The Sum of ".$result->curr.number_format($amount, 2)." has been credited into your account through ".$result->crypto_name.". | Ref. No.: ".$reference_id."',
                  receiver_userid='$result->userid',
                  transaction_type='12',
                  status='1',
                  created_at=NOW()
                ");

                if(!$sqa){
                    $sql5 = "UPDATE crypto_deposits SET crypto_status='$result->crypto_status' WHERE MD5(refno)='$id'";

                    $sql4 = "UPDATE users SET balance='$roe->balance' WHERE userid='$result->userid'";

                    $stmt4 = $cons->query($sql4);
                    $stmt5 = $cons->query($sql5);
                }
                else{
                      $subject = "CRYPTO DEPOSIT APPROVED - $sitetitle";
                      $message = depositMessage($result->curr, $amount, $result->crypto_name, $fullName, $reference_id, $sitetitle, $tran_status);

                      if((int)$email_note == 1){
                          sendMail($subject, $message, lower($result->email));
                      }


                      toast_alert_deposit('success', 'Transaction Approve Successfully', 'Approved');
                }
            }
            else{
                $sql5 = "UPDATE crypto_deposits SET crypto_status='$result->crypto_status' WHERE MD5(refno)='$id'";

                $sql4 = "UPDATE users SET balance='$roe->balance' WHERE userid='$result->userid'";

                $stmt4 = $cons->query($sql4);
                $stmt5 = $cons->query($sql5);

                toast_alert('error', 'Sorry Something Went Wrong');
            }
        }
        else{
            $sql5 = "UPDATE crypto_deposits SET crypto_status='$result->crypto_status' WHERE MD5(refno)='$id'";
            $stmt5 = $cons->query($sql5);
            toast_alert('error', 'Sorry Something Went Wrong');
        }
    }
    else {
        toast_alert('error', 'Sorry Something Went Wrong');
    }
}

if(isset($_POST['decline'])){
    $sql = "UPDATE crypto_deposits SET crypto_status='3' WHERE MD5(refno)='$id'";
    $stmt = $cons->query($sql);

    if($stmt) {
        $sqe=$cons->query("SELECT * FROM users WHERE userid='$result->userid'");
        $roe=$sqe->fetch_object();

        if($sqe->num_rows > 0){
            $amount = $result->amount;
            $crypto_name = $result->crypto_name;
            $APP_NAME = $sitetitle;
            $tran_status = "DECLINED";
            $reference_id = $result->refno;

            ///////////ADD TO TRANSACTION TABLE
            $sqa=$cons->query("INSERT INTO transactions SET 
              refno='$reference_id',
              userid='$result->userid',
              current_balance='$roe->balance',
              operation_type='1',
              currency=(SELECT currency FROM users WHERE userid='$result->userid'),
              charges='0.00',
              amount='$amount',
              new_balance='$roe->balance',
              description='Your deposit for the sum of ".$result->curr.number_format($amount, 2)." through ".$result->crypto_name." has been declined. | Ref. No.: ".$reference_id."',
              receiver_userid='$result->userid',
              transaction_type='12',
              status='2',
              created_at=NOW()
            ");

            if(!$sqa){
                $sql5 = "UPDATE crypto_deposits SET crypto_status='$result->crypto_status' WHERE MD5(refno)='$id'";

                $stmt5 = $cons->query($sql5);
            }
            else{
                $subject = "CRYPTO DEPOSIT DECLINED - $sitetitle";
                $message = depositMessage($result->curr, $amount, $result->crypto_name, $fullName, $reference_id, $sitetitle, $tran_status);

                if((int)$email_note == 1){
                    sendMail($subject, $message, lower($result->email));
                }


                toast_alert_deposit('success', 'Transaction Declined Successfully', 'Declined');
            }
        }
        else{
            $sql5 = "UPDATE crypto_deposits SET crypto_status='$result->crypto_status' WHERE MD5(refno)='$id'";
            $stmt5 = $cons->query($sql5);
            toast_alert('error', 'Sorry Something Went Wrong');
        }
    }
    else {
        toast_alert('error', 'Sorry Something Went Wrong');
    }
}

if(isset($_POST['hold'])){
    $sql = "UPDATE crypto_deposits SET crypto_status='2' WHERE MD5(refno)='$id'";
    $stmt = $cons->query($sql);

    if($stmt) {
        $sqe=$cons->query("SELECT * FROM users WHERE userid='$result->userid'");
        $roe=$sqe->fetch_object();

        if($sqe->num_rows > 0){
            $amount = $result->amount;
            $crypto_name = $result->crypto_name;
            $APP_NAME = $sitetitle;
            $tran_status = "ON HOLD";
            $reference_id = $result->refno;

            ///////////ADD TO TRANSACTION TABLE
            $sqa=$cons->query("INSERT INTO transactions SET 
              refno='$reference_id',
              userid='$result->userid',
              current_balance='$roe->balance',
              operation_type='1',
              currency=(SELECT currency FROM users WHERE userid='$result->userid'),
              charges='0.00',
              amount='$amount',
              new_balance='$roe->balance',
              description='Your deposit for the sum of ".$result->curr.number_format($amount, 2)." through ".$result->crypto_name." has been put on hold. | Ref. No.: ".$reference_id."',
              receiver_userid='$result->userid',
              transaction_type='12',
              status='3',
              created_at=NOW()
            ");

            if(!$sqa){
                $sql5 = "UPDATE crypto_deposits SET crypto_status='$result->crypto_status' WHERE MD5(refno)='$id'";

                $stmt5 = $cons->query($sql5);
            }
            else{
                $subject = "CRYPTO DEPOSIT ON HOLD - $sitetitle";
                $message = depositMessage($result->curr, $amount, $crypto_name, $fullName, $reference_id, $sitetitle, $tran_status);

                if((int)$email_note == 1){
                    sendMail($subject, $message, lower($result->email));
                }


                toast_alert_deposit('success', 'Transaction Hold Successfully', 'Hold');
            }
        }
        else{
            $sql5 = "UPDATE crypto_deposits SET crypto_status='$result->crypto_status' WHERE MD5(refno)='$id'";
            $stmt5 = $cons->query($sql5);
            toast_alert('error', 'Sorry Something Went Wrong');
        }
    }
    else {
        toast_alert('error', 'Sorry Something Went Wrong');
    }
}

?>
<!--  BEGIN CONTENT AREA  -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h4 class="m-0 page-title">View Crypto Transaction</h4>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">View Crypto</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid mb-5">
            <div class="card mb-5">

                <div class="card-body">
                    <div class="scrollspy-example" data-spy="scroll" data-target="#account-settings-scroll" data-offset="-100">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 layout-spacing">
                                

                                    <div class="info">
                                        <div class="row">
                                            <div class="col-md-12 table-responsive">
                                                <table class="table table-bordered mb-4">
                                                    <tbody>
                                                    <tr>
                                                        <th>Name</th>
                                                        <th><?= ucwords($fullName) ?></th>
                                                    </tr>
                                                    <tr>
                                                        <th>Amount</th>
                                                        <th><?=$currency. $result->amount ?></th>
                                                    </tr>

                                                    <tr>
                                                        <th>Transaction ID</th>
                                                        <th><?= $result->refno ?></th>
                                                    </tr>

                                                    <tr>
                                                        <th>Wallet Address</th>
                                                        <th><?= $result->wallet_address ?></th>
                                                    </tr>
                                                    <tr>
                                                        <th>Crypto Name</th>
                                                        <th><?= $result->crypto_name ?></th>
                                                    </tr>
                                                    <tr>
                                                        <th>Receipt</th>
                                                        <th><?php
                                                            if(empty($result->image)) {
                                                                echo "<p>No Receipt Submitted</p>";
                                                            }
                                                            else{
                                                                ?>

                                                                <a href="../assets/img/crypto/<?=$result->image?>" target="_blank"><img src="../assets/img/crypto/<?=$result->image?>" width="20%" alt=""></a>
                                                                <?php 
                                                            }
                                                            ?>
                                                        </th>

                                                    </tr>
                                                    <tr>
                                                        <th>Created At</th>
                                                        <th><?= $result->created_at ?></th>
                                                    </tr>
                                                    <tr>
                                                        <th>Status</th>
                                                        <th><?= $tran_status ?></th>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-8 offset-md-2">
                                                <div class="row">
                                                  <?php if((int)$result->crypto_status == 0){?>
                                                   <div class="col-md-2">
                                                        <form id="general-info" class="section general-info" method="POST">
                                                            <button type="submit" class="btn btn-success col-md-12 mb-2" name="accept" >Accept</button>
                                                        </form>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <form id="general-info" class="section general-info" method="POST">
                                                            <button type="submit" class="btn btn-primary col-md-12 mb-2" name="hold" >Hold</button>
                                                        </form>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <form id="general-info" class="section general-info" method="POST">
                                                            <button type="submit" class="btn btn-warning col-md-12 mb-2" name="decline" >Decline</button>
                                                        </form>
                                                    </div>
                                                  <?php }?>
                                                    
                                                    <div class="col-md-2">
                                                        <form id="general-info" class="section general-info" method="POST">
                                                            <button type="submit" class="btn btn-danger col-md-12 mb-2" name="trans_delete">Delete</button>
                                                        </form>
                                                    </div>

                                                    <div class="col-md-2">
                                                        <form method="POST" action="./crypto-deposit">
                                                            <button type="submit" class="btn btn-default col-md-12 mb-2" name="btnback">Back</button>
                                                        </form>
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

