<?php 
  	require_once('../admin/conf/config.inc.php');
  	$result2=array(); $result2['success']=false; 
  

    $id=clean($_POST['refid']);

	$sql = "SELECT crypto_withdrawals.*, (SELECT id FROM users WHERE userid=crypto_withdrawals.userid) AS uid, (SELECT fullname FROM users WHERE userid=crypto_withdrawals.userid) AS fullname, (SELECT email FROM users WHERE userid=crypto_withdrawals.userid) AS email, (SELECT currency_symbol FROM currencies WHERE id=(SELECT currency FROM users WHERE userid=crypto_withdrawals.userid)) AS curr, (SELECT crypto_name FROM crypto_currency WHERE id=crypto_withdrawals.withdraw_method) AS crypto_name FROM crypto_withdrawals WHERE MD5(id)='$id'";

	$data = $cons->query($sql);

	$result = $data->fetch_object();
	$id1 = $result->id;
	$currency = $result->curr;
	$fullName = $result->fullname;



	if((int)$result->status === 0){
	    $tran_status = '<span class="text-success">Processing</span>';
	}else if((int)$result->status === 1){
	    $tran_status = '<span class="text-success">Approved</span>';
	}else if((int)$result->status === 3){
	    $tran_status = '<span class="text-danger">Declined</span>';
	}else if((int)$result->status === 2) {
	    $tran_status = '<span class="text-danger">On Hold</span>';
	}else if((int)$result->status === 10) {
	    $tran_status = '<span class="text-danger">Unfinished</span>';
	}


    $sql = "UPDATE crypto_withdrawals SET status='1' WHERE MD5(id)='$id'";
    $stmt = $cons->query($sql);

    if($stmt) {
        $sqe=$cons->query("SELECT * FROM users WHERE userid='$result->userid'");
        $roe=$sqe->fetch_object();

        if($sqe->num_rows > 0){
            $sql2 = "UPDATE users SET balance=($roe->balance - $result->amount) WHERE userid='$result->userid'";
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
                  operation_type='2',
                  currency=(SELECT currency FROM users WHERE userid='$result->userid'),
                  charges='0.00',
                  amount='$amount',
                  new_balance=($roe->balance - $amount),
                  description='The Sum of ".$result->curr.number_format($amount, 2)." has been debited from your account through ".$result->crypto_name.". | Ref. No.: ".$reference_id."',
                  receiver_userid='',
                  transaction_type='12',
                  status='1',
                  created_at=NOW()
                ");

                if(!$sqa){
                    $sql5 = "UPDATE crypto_withdrawals SET status='$result->status' WHERE MD5(id)='$id'";

                    $stmt5 = $cons->query($sql5);
                    $result2['success']=false; 
                }
                else{
                	$trx = md5($cons->insert_id); 

                      $subject = "CRYPTO TRANSFER APPROVED - $sitetitle";
                      $message = depositMessage($result->curr, $amount, $result->crypto_name, $fullName, $reference_id, $sitetitle, $tran_status);

                      if((int)$email_note == 1){
                          sendMail($subject, $message, lower($result->email));
                      }

                      $result2['refno']=md5($reference_id); 
                      $result2['usr']=md5($result->uid); 

                      $result2['success']=true; 
                      //toast_alert_transfer('success', 'Transaction Approve Successfully', 'Approved');
                }
            }
            else{
                $sql5 = "UPDATE crypto_withdrawals SET status='$result->status' WHERE MD5(id)='$id'";

                $stmt5 = $cons->query($sql5);

                $result2['success']=false; 

                //toast_alert('error', 'Sorry Something Went Wrong');
            }
        }
        else{
            $sql5 = "UPDATE crypto_withdrawals SET status='$result->status' WHERE MD5(id)='$id'";
            $stmt5 = $cons->query($sql5);

            $result2['success']=false; 
            //toast_alert('error', 'Sorry Something Went Wrong');
        }
    }
    else {
    	$result2['success']=false; 
        //toast_alert('error', 'Sorry Something Went Wrong');
    }

    echo json_encode($result2);
?>