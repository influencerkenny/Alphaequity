<?php 
  require_once('../admin/conf/config.inc.php');
  $result=array();
  $result['success']=false;

  $usernn=$_POST['usernn'];
  $status=$_POST['status'];

  $sql=$cons->query("UPDATE users SET hide_balance='$status' WHERE md5(id)='$usernn'");
  if($sql){
  	$result['success']=true;
  }
  else{
  	$result['success']=false;
  }

  echo json_encode($result);
 ?>
