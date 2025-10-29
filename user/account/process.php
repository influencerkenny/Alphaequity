<?php 
	require_once('../admin/conf/config.inc.php');
	$result=array();

	if(isset($_POST['type']) && $_POST['type'] == 'sendCompose'){
		$errors=array();
		$userid=clean($_POST['userid']);
		$sqo=$cons->query("SELECT * FROM users WHERE email='$userid' LIMIT 1");
		$rowp=$sqo->fetch_object();

		$to=lower(clean($_POST['to']));
		$subject=trim(addslashes($_POST['subject']));
		$msg=trim(addslashes($_POST['msg']));

		if(empty($to)){
			$errors['to']='Recipient Email Address is required!';
		}
		if(empty($subject)){
			$errors['subject']='Email Subject is required!';
		}
		if(empty($msg)){
			$errors['msg']='Message cannot be empty!';
		}

		if(!empty($errors)){
			$result['errors']=$errors;
			$result['success']=false;
		}
		else{
			$type=array('pdf', 'PDF', 'doc', 'DOC', 'docx', 'DOCX', 'txt', 'TXT', 'jpg', 'JPG', 'JPEG', 'jpeg', 'png', 'PNG', 'bmp', 'BMP', 'gif', 'GIF');
			$fpath=''; $files=''; $files2='';

				if(isset($_FILES['attachment']['name'][0]) && !empty($_FILES['attachment']['name'][0])){
					$i=0; $f=1;
					while($i < count($_FILES['attachment']['name'])){
						$ext=pathinfo($_FILES['attachment']['name'][$i], PATHINFO_EXTENSION);
						if(!in_array($ext, $type)){
							$result['error']='Invalid files '.$_FILES['attachment']['name'][$i];
						}
						else{
							$fpath=str_replace('/','',str_replace(' ','_',$rowp->userid)).$f.'_'.basename(str_replace(' ','_',$_FILES['attachment']['name'][$i]));
							if(!move_uploaded_file($_FILES['attachment']['tmp_name'][$i], '../assets/img/mailbox/'.$fpath)){
								$result['error']='Failed to upload file - '.$_FILES['attachment']['name'][$i];
							}
							else{
								if(empty($files)){
									$files = $fpath;
								}
								else{
									$files .= ';'.$fpath;
							    }
							    
								if(empty($files2)){
									$files2 = '<br /><br /><strong>Attachment:</strong> <br /><a href="'.$link.'assets/img/mailbox/'.$fpath.'">'.basename(str_replace(' ','_',$_FILES['attachment']['name'][$i])).'</a>';
								}
								else{
									$files2 .= '<br /><a href="'.$link.'assets/img/mailbox/'.$fpath.'">'.basename(str_replace(' ','_',$_FILES['attachment']['name'][$i])).'</a>';
							    }
							    
								$f++;
							}
						}
						$i++;
					}
				}


				$sqw=$cons->query("INSERT INTO mailbox SET 
					fullname='Staff/Customercare',
					email='$to',
					email_from='$userid',
					subject='$subject',
					message='$msg<br /><br /><br />$files2',
					fpath='$files',
					mdatetime=NOW()
				");

				/////////////send email
            	$subject = $subject;
            	$body    = '<!DOCTYPE html><html><head><title>'.$sitename.' | '.$subject.'</title><meta charset="utf-8"></head><body><strong><img src="'.$link.'assets/img/logo.png" alt="" /></strong><br /><br /><br />'.$msg.'<br /><br /><br />'.$files2.'<br><br><br><strong><small>'.$sitename.'</small></strong> <br /><br /></body></html>';
            		
            		
               	////////////send email
            	if(sendMail($subject, $body, $to)){}
            	/*else{
					$result['error']='Recipient/Destination Email Address is NOT registered in this company!';
					$result['success']=false;
            	}*/

            	$result['success']=true;
		}

		echo json_encode($result);
	}



	if(isset($_POST['type']) && $_POST['type'] == 'deleteMail'){
		$id=clean($_POST['id']);
		$sql=$cons->query("SELECT * FROM mailbox WHERE id='$id'");
		if(!$sql){
			$result['success']=false;
			$result['error']=$cons->error;
		}
		else{
			$ro=$sql->fetch_assoc();
			$file=explode(';', $ro['fpath']);

			$del=$cons->query("DELETE FROM mailbox WHERE id='$id'");
			if(!$del){
				$result['success']=false;
				$result['error']=$cons->error;
			}
			else{
				$j=0; 
				if(!empty($ro['fpath'])){
					if(count($file) >= 1){
						while($j < count($file)){
							if(file_exists($file[$j])){
								if(!unlink($file[$j])){
									$result['error']='Mail has been deleted but unable to delete attachment(s)!';
								}
							}
							$j++;
						}
					}
				}
				$result['success']=true;
			}
		}
		echo json_encode($result);
	}

?>