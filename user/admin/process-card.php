<?php 
	require_once('../admin/conf/config.inc.php');
	$result=array(); $result['success']=false;

	if(isset($_POST['type']) && $_POST['type'] == 'Approve'){
		$cid=clean($_POST['cid']);
		$sql=$cons->query("UPDATE creditcards SET 
			status='1' 
			WHERE md5(id)='$cid'
		");

		if($sql){
			$result['msg']='<div class="alert alert-success text-success bg-transparent text-center">
								<i class="fas fa-check-circle fa-3x"></i> 
								<span class="d-block lead">
									VIRTUAL CARD HAS BEEN APPROVED SUCCESSFULLY!
								</span>
							</div>';
			$result['success']=true;
		}
		else{
			$result['msg']='<div class="alert alert-danger text-danger bg-transparent text-center">
								<i class="fas fa-times-circle fa-3x"></i> 
								<span class="d-block lead">
									VIRTUAL CARD COULD NOT BE APPROVED!
								</span>
							</div>';
			$result['success']=false;
		}
	}


	if(isset($_POST['type']) && $_POST['type'] == 'Reject'){
		$cid=clean($_POST['cid']);
		$sql=$cons->query("UPDATE creditcards SET 
			status='2' 
			WHERE md5(id)='$cid'
		");

		if($sql){
			$result['msg']='<div class="alert alert-success text-success bg-transparent text-center">
								<i class="fas fa-check-circle fa-3x"></i> 
								<span class="d-block lead">
									VIRTUAL CARD HAS BEEN REJECTED SUCCESSFULLY!
								</span>
							</div>';
			$result['success']=true;
		}
		else{
			$result['msg']='<div class="alert alert-danger text-danger bg-transparent text-center">
								<i class="fas fa-times-circle fa-3x"></i> 
								<span class="d-block lead">
									VIRTUAL CARD COULD NOT BE REJECTED!
								</span>
							</div>';
			$result['success']=false;
		}
	}


	if(isset($_POST['type']) && $_POST['type'] == 'Un-Block'){
		$cid=clean($_POST['cid']);
		$ctype=clean($_POST['ref-type']);

		if($ctype == 'BLOCK'){
			$sql=$cons->query("UPDATE creditcards SET 
				status='3' 
				WHERE md5(id)='$cid'
			");

			if($sql){
				$result['msg']='<div class="alert alert-success text-success bg-transparent text-center">
									<i class="fas fa-check-circle fa-3x"></i> 
									<span class="d-block lead">
										VIRTUAL CARD HAS BEEN BLOCKED SUCCESSFULLY!
									</span>
								</div>';
				$result['success']=true;
			}
			else{
				$result['msg']='<div class="alert alert-danger text-danger bg-transparent text-center">
									<i class="fas fa-times-circle fa-3x"></i> 
									<span class="d-block lead">
										VIRTUAL CARD COULD NOT BE BLOCKED!
									</span>
								</div>';
				$result['success']=false;
			}
		}
		else{
			$sql=$cons->query("UPDATE creditcards SET 
				status='1' 
				WHERE md5(id)='$cid'
			");

			if($sql){
				$result['msg']='<div class="alert alert-success text-success bg-transparent text-center">
									<i class="fas fa-check-circle fa-3x"></i> 
									<span class="d-block lead">
										VIRTUAL CARD HAS BEEN ACTIVATED SUCCESSFULLY!
									</span>
								</div>';
				$result['success']=true;
			}
			else{
				$result['msg']='<div class="alert alert-danger text-danger bg-transparent text-center">
									<i class="fas fa-times-circle fa-3x"></i> 
									<span class="d-block lead">
										VIRTUAL CARD COULD NOT BE ACTIVATED!
									</span>
								</div>';
				$result['success']=false;
			}
		}
	}


	echo json_encode($result);

?>
