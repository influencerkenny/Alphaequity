<?php 
require_once('conf/config.inc.php');

$ref=clean($_REQUEST['ref']);
$ccode=clean($_REQUEST['ccode']);

$sql=$cons->query("UPDATE users SET wire_transfer_codes='$ccode' WHERE MD5(id)='$ref'");

?>


