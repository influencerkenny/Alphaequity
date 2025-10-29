<?php 
	require_once ('../admin/conf/config.inc.php');
	$result=array(); $result['success']=false;

	$acctno=clean($_POST['acctno']);
	$swiftcode=clean($_POST['swiftcode']);

	$sql=$cons->query("SELECT userid, swift_code FROM users WHERE userid='$acctno' OR REPLACE(card_no, ' ', '')='$acctno'");
	$row=$sql->fetch_object();
	if($sql->num_rows > 0){
		if($row->swift_code != $swiftcode){
			$result['success']=false;
		}
		else{
			$result['success']=true;
		}
	}
	else{
		$result['success']=true;
	}

	echo json_encode($result);
?>