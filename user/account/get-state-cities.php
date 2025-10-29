<?php 
require_once('../admin/conf/config.inc.php');
$result=array();
$result['success']=false;
$ref=clean($_REQUEST['ref']);
$html='<option value="">State/Province</option>';

if(isset($_REQUEST['type']) && $_REQUEST['type'] == 'getStates'){
	$html='<option value="">State/Province</option>';
	$sql=$cons->query("SELECT * FROM states WHERE country='$ref' ORDER BY state ASC");
	if($sql){
		while($row=$sql->fetch_object()){
			$html.='<option value="'.$row->id.'">'.upper($row->state).'</option>';
		}
	}
}

if(isset($_REQUEST['type']) && $_REQUEST['type'] == 'getCities'){
	$html='<option value="">City/Town</option>';
	$state = clean($_REQUEST['state']);
	$sql=$cons->query("SELECT * FROM cities WHERE country='$ref' AND state='$state' ORDER BY city ASC");
	if($sql){
		while($row=$sql->fetch_object()){
			$html.='<option value="'.$row->id.'">'.upper($row->city).'</option>';
		}
	}
}

echo $html;
?>


