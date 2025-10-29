<?php 
  require_once('../admin/conf/config.inc.php');
  $result=array();
  $result['success']=false;

  $userid=clean($_POST['userid']);

  if(strlen($userid) < 5){
    $result['success']=false;
    $result['data']='<span class="text-danger">NO MATCH: Recipient Record Not Found!</span>';
  }
  else{
    $sql=$cons->query("SELECT fullname, userid FROM users WHERE userid = '$userid' LIMIT 1");
    if($sql){
      $row=$sql->fetch_object();
      if($sql->num_rows == 0){
        $result['success']=false;
        $result['data']='<span class="text-danger font-weight-bold fas fa-info-circle"> NO MATCH: Recipient Record Not Found!</span>';
      }
      else{
      	$result['success']=true;
        $result['data']='<span class="font-weight-bold fas fa-user-alt"> USER: '.upper($row->fullname).'</span>';
        $result['acc']=$row->userid;
      }
    }
    else{
    	$result['success']=false;
      $result['data']='<span class="text-danger font-weight-bold fas fa-exclamation-triangle"> ERROR: Unable to retrieve recipient info.!</span>';
    }
  }
  echo json_encode($result);
 ?>
