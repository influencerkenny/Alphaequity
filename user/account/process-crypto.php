<?php 


  if(isset($_POST['cryptowithdrawal'])) {

      $amount = clean($_POST['amount']);
      $camount = clean($_POST['camount']);
      $cprice = clean($_POST['cprice']);

      $crypto_name = $_POST['crypto_name'];
      $wallet_address = clean($_POST['wallet_address']);
      $descr = addslashes($_POST['descr']);
      $acct_id = $rowu->userid;

      if (empty($amount) || empty($crypto_name) || empty($wallet_address) || empty($camount)) {
          toast_alert('error', 'Fill Required Form');

      } else{
          $sqc=$cons->query("SELECT * FROM crypto_currency WHERE id='$crypto_name'");
          $roc=$sqc->fetch_object();
          if($sqc->num_rows > 0){
              $with_limit_min=$roc->with_limit_min;
              $with_limit_max=$roc->with_limit_max;
              $shortcode=upper($roc->short_code);
          }
          else{
              $with_limit_min=10;
              $with_limit_max=10000;
              $shortcode=upper('CRY');
          }


          if ((int)$rowu->status === 2) {
              toast_alert('error', 'Account on Hold Contact Support for more info');
          } elseif ($amount < 0) {
              toast_alert('error', 'Invalid amount entered');
          } elseif ($amount < $with_limit_min) {
              toast_alert('error', 'Amount Less than Withdrawal Limit');
          } elseif ($amount > $with_limit_max) {
              toast_alert('error', 'Amount greater than than Withdrawal Limit');
          } else {
              $reference_id = $shortcode.'/'.$rowu->id.date('dHis-my');

              ////////generate token
              $pin=''; $r=0; $f=0;
              $pin2=array();
              while($r < 6){
                $pin .= mt_rand(0,9);
                $pin2[$r] = mt_rand(0,9);
                $r++;
              } 

              $otp=$pin;

              if(empty($descr)){
                  $descr = 'Cryptocurrency Transfer';
              }


              $sqw=$cons->query("SELECT * FROM crypto_withdrawals WHERE refno='$reference_id' AND userid='$acct_id'");
              if($sqw->num_rows > 0){
                  toast_alert("error", "Transaction Already Exists !");
              }
              else{
                  $deposited = $cons->query("INSERT INTO crypto_withdrawals SET 
                                              userid='$acct_id',
                                              amount='$amount', 
                                              crypto_price='$cprice', 
                                              crypto_amount='$camount', 
                                              wallet_address='$wallet_address',
                                              withdraw_method='$crypto_name',
                                              refno='$reference_id',
                                              withdraw_code='$otp', 
                                              description='$descr', 
                                              status='10', 
                                              created_at=NOW()");

                  if ($deposited) {
                      $tid = $cons->insert_id; 

                      //////////UPDATE USER ACCOUNT 
                      $squ=$cons->query("UPDATE users SET balance=($rowu->balance - $amount) WHERE userid='$rowu->userid'");

                      //depositMsg();
                      //$_SESSION['alert']='2';
                      //$_SESSION['ref_id']=md5($tid);
                      die('<script>window.location.href="./crypto-withdrawal?alert=2&ref_id='.md5($tid).'";</script>');
                      exit();
                  }
                  else{
                      //depositMsgError();
                      toast_alert("error", "Sorry Something Went Wrong !");
                  }
              }
          }
          
      }
  }


  if(isset($_POST['cryptodeposit'])) {

      $amount = clean($_POST['amount']);
      $camount = clean($_POST['camount']);
      $cprice = clean($_POST['cprice']);

      $crypto_name = $_POST['crypto_name'];
      $wallet_address = $_POST['wallet_address'];
      $acct_id = $rowu->userid;

      if (empty($amount) || empty($crypto_name) || empty($wallet_address) || empty($camount)) {
          toast_alert('error', 'Fill Required Form');

      } else if(isset($_FILES['image']) && empty($_FILES['image'])){
          toast_alert('error', 'Upload Payment Screenshot');

      }else{

          if (isset($_FILES['image'])) {
              $file = $_FILES['image'];
              $name = $file['name'];

              $path = pathinfo($name, PATHINFO_EXTENSION);

              $allowed = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG');


              $folder = "../assets/img/crypto/";
              $n = time() . $name;

              $destination = $folder . $n;

              if (move_uploaded_file($file['tmp_name'], $destination)) { 
                  $sqc=$cons->query("SELECT * FROM crypto_currency WHERE id='$crypto_name'");
                  $roc=$sqc->fetch_object();
                  if($sqc->num_rows > 0){
                      $trans_limit_min=$roc->trans_limit_min;
                      $trans_limit_max=$roc->trans_limit_max;
                      $shortcode=upper($roc->short_code);
                  }
                  else{
                      $trans_limit_min=10;
                      $trans_limit_max=10000;
                      $shortcode=upper('CRY');
                  }


                  if ((int)$rowu->status === 2) {
                      toast_alert('error', 'Account on Hold Contact Support for more info');
                  } elseif ($amount < 0) {
                      toast_alert('error', 'Invalid amount entered');
                  } elseif ($amount < $trans_limit_min) {
                      toast_alert('error', 'Amount Less than Deposit Limit');
                  } elseif ($amount > $trans_limit_max) {
                      toast_alert('error', 'Amount greater than than Deposit Limit');
                  } else {
                      $reference_id = $shortcode.'/'.$rowu->id.date('dHis-my');

                      $sqw=$cons->query("SELECT * FROM crypto_deposits WHERE refno='$reference_id' AND userid='$acct_id'");
                      if($sqw->num_rows > 0){
                          toast_alert("error", "Transaction Already Exists !");
                      }
                      else{
                          $deposited = $cons->query("INSERT INTO crypto_deposits SET 
                                                      userid='$acct_id',
                                                      amount='$amount', 
                                                      crypto_price='$cprice', 
                                                      crypto_amount='$camount', 
                                                      wallet_address='$wallet_address',
                                                      crypto_id='$crypto_name',
                                                      image='$n',
                                                      refno='$reference_id', 
                                                      crypto_status='0', 
                                                      created_at=NOW()");

                          if ($deposited) {
                              $tid = $cons->insert_id;

                              ///////////ADD TO TRANSACTION TABLE
                              $sqa=$cons->query("INSERT INTO transactions SET 
                                  refno='$reference_id',
                                  userid='$acct_id',
                                  current_balance='$rowu->balance',
                                  operation_type='1',
                                  currency='$rowu->currency',
                                  charges='0.00',
                                  amount='$amount',
                                  new_balance='$rowu->balance',
                                  description='The Sum of ".number_format($amount, 2)." ".$rowu->currencycode." is pending to be deposited into your account | Ref. No.: ".$reference_id."',
                                  receiver_userid='$rowu->userid',
                                  transaction_type='12',
                                  status='0',
                                  created_at=NOW()
                              ");

                              if(!$sqa){
                                  $sqdel=$cons->query("DELETE FROM crypto_deposits WHERE id='$tid'");

                                  //depositMsgError();
                                  toast_alert("error", "Sorry Something Went Wrong !");
                              }
                              else{
                                  $subject = "CRYPTO DEPOSIT - $sitetitle";
                                  $message = depositMessage($rowu->currencycode, $amount, $crypto_name, $rowu->fullname, $reference_id, $sitetitle, 'In Process');

                                  if((int)$email_note == 1){
                                      sendMail($subject, $message, lower($rowu->email));
                                  }

                                  //depositMsg();
                                  $_SESSION['alert']='1';
                                  die('<script>window.location.href="./crypto-deposit";</script>');
                                  exit();
                              }

                          }
                          else{
                              //depositMsgError();
                              toast_alert("error", "Sorry Something Went Wrong !");
                          }
                      }
                  }
              }
              else{
                  toast_alert('error', 'Failed to upload Screenshot of payment!');
              }
          }
          else{
              toast_alert('error', 'Screenshot of payment is required!');
          }
      }
  }


?>