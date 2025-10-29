<?php 
require_once '../admin/conf/config.inc.php';
	$result = array(); // array to pass back data

	$userid=str_replace(' ','_', str_replace('/','',clean($_POST['userid'])));

	////////////passport upload 
	$ppath=''; $passport=''; $passx='';
	if(isset($_POST['image'])){
		$arrg = explode(';base64,',$_POST['image']);
		$extg = str_replace('data:image/', '', $arrg[0]);
		$imageg = str_replace(' ', '+', $arrg[1]);
		   
		$passport=base64_decode($imageg);
		$ppath='qrcodes/'.$userid.'.'.$extg;
		//$ppath='qrcodes/'.$userid.'.'.$extg;
			
		$fileg = fopen($ppath, "wb");
		fwrite($fileg, $passport);
		fclose($fileg);

		//////////////resize image
		$image = imagecreatefrompng($ppath);
		$width = imagesx($image) * 5;
		$height = imagesy($image) * 5;
		$new_image = imagecreatetruecolor($width, $height);
		imagecopyresampled($new_image, $image, 0, 0, 0, 0, $width, $height, imagesx($image), imagesy($image));

		$image = $new_image; // $image has now been replaced with the resized one.

		imagepng($new_image, $ppath);

		$result['link']=$ppath;
		$result['success']=true;	
	}
	else{
		$result['success']=false;
	}
				
	echo json_encode($result);
?>