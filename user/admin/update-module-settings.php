<?php 
$result=array(); $result['success']=false;

require_once('conf/config.inc.php');
$id=clean($_POST['id']);
$status=clean($_POST['status']);

$sql=$cons->query("UPDATE module_settings SET status='$status' WHERE module_code='$id'");
if(!$sql){
	$result['msg']='UNABLED TO UPDATE MODULE STATUS!';
	$result['success']=false;
}
else{
	if((int)$status == 1){
		$result['status']='success';
		if((int)$id == 1){
			$result['msg']='DEPOSIT/ADD MONEY MODULE HAS BEEN ACTIVATED SUCCESSFULLY!';
		}
		elseif((int)$id == 2){
			$result['msg']='MAKE PAYMENT MODULE HAS BEEN ACTIVATED SUCCESSFULLY!';
		}
		elseif((int)$id == 3){
			$result['msg']='REQUEST MONEY MODULE HAS BEEN ACTIVATED SUCCESSFULLY!';
		}
		elseif((int)$id == 4){
			$result['msg']='TRANSFER MONEY MODULE HAS BEEN ACTIVATED SUCCESSFULLY!';
		}
		elseif((int)$id == 5){
			$result['msg']='WITHDRAW MONEY MODULE HAS BEEN ACTIVATED SUCCESSFULLY!';
		}
	}
	else{
		$result['status']='info';
		if((int)$id == 1){
			$result['msg']='DEPOSIT/ADD MONEY MODULE HAS BEEN DEACTIVATED SUCCESSFULLY!';
		}
		elseif((int)$id == 2){
			$result['msg']='MAKE PAYMENT MODULE HAS BEEN DEACTIVATED SUCCESSFULLY!';
		}
		elseif((int)$id == 3){
			$result['msg']='REQUEST MONEY MODULE HAS BEEN DEACTIVATED SUCCESSFULLY!';
		}
		elseif((int)$id == 4){
			$result['msg']='TRANSFER MONEY MODULE HAS BEEN DEACTIVATED SUCCESSFULLY!';
		}
		elseif((int)$id == 5){
			$result['msg']='WITHDRAW MONEY MODULE HAS BEEN DEACTIVATED SUCCESSFULLY!';
		}
	}
	$result['success']=true;
}

echo json_encode($result);
?>