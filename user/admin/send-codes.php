<?php 
	require_once('conf/config.inc.php');
	$result=array(); $result['success']=false;

	if(isset($_POST['type']) && $_POST['type'] == 'sendOtp'){
		$uid=clean($_POST['uid']);
		$otp=clean($_POST['otp']);

		$sql=$cons->query("SELECT * FROM users WHERE userid=(SELECT userid FROM wire_transfer WHERE md5(id)='$uid' LIMIT 1)");
		$rowu=$sql->fetch_object();
		if($sql->num_rows > 0){
	        $subject = 'Transfer OTP Code | '.$sitetitle;
	        $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
	                <head>
	                    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	                    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
	                    <link rel="stylesheet" href="'.$link.'css/bootstrap.min.css">
	                  <title>Transfer OTP Code</title>
	                </head>
	              <body>
	                <img src="'.$link.'assets/img/'.$darklogo.'" alt="" style="height: 65px;" /><br /><br />
	                <p>Hi '.sentence(explode(' ', $rowu->fullname)[count(explode(' ', $rowu->fullname))-1]).'!<br>Find your transfer OTP code below.</p>
	                <h3>OTP Code: <strong>'.$otp.'</strong></h3>
	                <p><br>Thank you.<br><strong>'.$sitetitle.'</strong></p>
	                <br /><br />
	                <p><small>Kindly ignore this message if you did not initial the process.</small><br /></p>
	              </body>
	              </html>';


	        if(sendMail($subject, $body, $rowu->email)){
	        	$sq=$cons->query("UPDATE wire_transfer SET otp_code='$otp' WHERE md5(id)='$uid'");
	        	$result['success']=true;
	        }
	        else{
	        	$result['success']=false;
	        }
	    }
		else{
			$result['success']=false;
		}
	}

	if(isset($_POST['type']) && $_POST['type'] == 'sendCot'){
		$uid=clean($_POST['uid']);
		$cot=clean($_POST['cot']);

		$sql=$cons->query("SELECT * FROM users WHERE userid=(SELECT userid FROM wire_transfer WHERE md5(id)='$uid' LIMIT 1)");

		$rowu=$sql->fetch_object();
		if($sql->num_rows > 0){
	        $subject = 'Transfer CoT Code | '.$sitetitle;
	        $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
	                <head>
	                    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	                    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
	                    <link rel="stylesheet" href="'.$link.'css/bootstrap.min.css">
	                  <title>Transfer CoT Code</title>
	                </head>
	              <body>
	                <img src="'.$link.'assets/img/'.$darklogo.'" alt="" style="height: 65px;" /><br /><br />
	                <p>Hi '.sentence(explode(' ', $rowu->fullname)[count(explode(' ', $rowu->fullname))-1]).'!<br>Find your transfer CoT code below.</p>
	                <h3>CoT Code: <strong>'.$cot.'</strong></h3>
	                <p><br>Thank you.<br><strong>'.$sitetitle.'</strong></p>
	                <br /><br />
	                <p><small>Kindly ignore this message if you did not initial the process.</small><br /></p>
	              </body>
	              </html>';

	        if(sendMail($subject, $body, $rowu->email)){
	        	$sq=$cons->query("UPDATE wire_transfer SET cot_code='$cot' WHERE md5(id)='$uid'");
	        	$result['success']=true;
	        }
	        else{
	        	$result['success']=false;
	        }
	    }
		else{
			$result['success']=false;
		}
	}


	if(isset($_POST['type']) && $_POST['type'] == 'sendTax'){
		$uid=clean($_POST['uid']);
		$tax=clean($_POST['tax']);

		$sql=$cons->query("SELECT * FROM users WHERE userid=(SELECT userid FROM wire_transfer WHERE md5(id)='$uid' LIMIT 1)");
		$rowu=$sql->fetch_object();
		if($sql->num_rows > 0){
	        $subject = 'Transfer Tax Code | '.$sitetitle;
	        $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
	                <head>
	                    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	                    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
	                    <link rel="stylesheet" href="'.$link.'css/bootstrap.min.css">
	                  <title>Transfer Tax Code</title>
	                </head>
	              <body>
	                <img src="'.$link.'assets/img/'.$darklogo.'" alt="" style="height: 65px;" /><br /><br />
	                <p>Hi '.sentence(explode(' ', $rowu->fullname)[count(explode(' ', $rowu->fullname))-1]).'!<br>Find your transfer Tax code below.</p>
	                <h3>Tax Code: <strong>'.$tax.'</strong></h3>
	                <p><br>Thank you.<br><strong>'.$sitetitle.'</strong></p>
	                <br /><br />
	                <p><small>Kindly ignore this message if you did not initial the process.</small><br /></p>
	              </body>
	              </html>';


	        if(sendMail($subject, $body, $rowu->email)){
	        	$sq=$cons->query("UPDATE wire_transfer SET tax_code='$tax' WHERE md5(id)='$uid'");
	        	$result['success']=true;
	        }
	        else{
	        	$result['success']=false;
	        }
	    }
		else{
			$result['success']=false;
		}
	}


	if(isset($_POST['type']) && $_POST['type'] == 'sendAnt'){
		$uid=clean($_POST['uid']);
		$ant=clean($_POST['ant']);

		$sql=$cons->query("SELECT * FROM users WHERE userid=(SELECT userid FROM wire_transfer WHERE md5(id)='$uid' LIMIT 1)");
		$rowu=$sql->fetch_object();
		if($sql->num_rows > 0){
	        $subject = 'Transfer Ant Code | '.$sitetitle;
	        $body    = '<html xmlns="http://www.w3.org/1999/xhtml">
	                <head>
	                    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	                    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
	                    <link rel="stylesheet" href="'.$link.'css/bootstrap.min.css">
	                  <title>Transfer Ant Code</title>
	                </head>
	              <body>
	                <img src="'.$link.'assets/img/'.$darklogo.'" alt="" style="height: 65px;" /><br /><br />
	                <p>Hi '.sentence(explode(' ', $rowu->fullname)[count(explode(' ', $rowu->fullname))-1]).'!<br>Find your transfer Ant code below.</p>
	                <h3>Ant Code: <strong>'.$ant.'</strong></h3>
	                <p><br>Thank you.<br><strong>'.$sitetitle.'</strong></p>
	                <br /><br />
	                <p><small>Kindly ignore this message if you did not initial the process.</small><br /></p>
	              </body>
	              </html>';


	        if(sendMail($subject, $body, $rowu->email)){
	        	$sq=$cons->query("UPDATE wire_transfer SET ant_code='$ant' WHERE md5(id)='$uid'");
	        	$result['success']=true;
	        }
	        else{
	        	$result['success']=false;
	        }
	    }
		else{
			$result['success']=false;
		}
	}

	echo json_encode($result);
?>

