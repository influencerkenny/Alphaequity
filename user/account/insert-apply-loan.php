<?php
  	require_once('../admin/conf/config.inc.php');
  	$result=array(); $result['success']=false; 
  

    $userid=clean($_POST['userid']);

    $sqr=$cons->query("SELECT * FROM loans WHERE userid=(SELECT userid FROM users WHERE md5(id)='$userid' LIMIT 1) AND status='0'");
    if($sqr->num_rows > 0){
		$result['error']='YOU ALREADY HAVE AN ACTIVE LOAN';
		$result['success']=false;
    }
    else{
	    $ratetype=clean($_POST['ratetype']);
	    $principal=str_replace(array(",", " "), "", clean($_POST['principal']));
	    $repayment=str_replace(array(",", " "), "", clean($_POST['repayment']));
	    $period=str_replace(array(",", " "), "", clean($_POST['period']));
	    $payable=str_replace(array(",", " "), "", clean($_POST['totalrepayment']));
	    $mnth=date('m');
	    $yr=date('Y');

	    $interest = ($payable - $principal);

	    $data=unserialize($_POST['data']);

	    $sqi=$cons->query("SELECT * FROM loan_types WHERE id='$ratetype'");
	    $roi=$sqi->fetch_object();
	    if($sqi->num_rows > 0){
	    	$rate=$roi->rate;
	    }
	    else{
	    	$rate=0;
	    }

	    if((int)$ratetype == 1){
	    	$itype='FLAT RATE';
	    }
	    elseif((int)$ratetype == 2){
	    	$itype='FIXED RATE';
	    }
	    elseif((int)$ratetype == 3){
	    	$itype='MORTGAGE AMORTIZATION';
	    }

	    $releaseddate=date('Y-m', strtotime('+'.$period.' month', strtotime($yr.'-'.str_pad($mnth,2,'0',STR_PAD_LEFT))));
	    $rmnth=explode('-', $releaseddate)[1];
	    $ryr=explode('-', $releaseddate)[0];


	    if(!empty($userid)){
		    $sqlu=$cons->query("INSERT INTO loans SET 
		    	userid=(SELECT userid FROM users WHERE md5(id)='$userid' LIMIT 1), 
		    	fullname=(SELECT fullname FROM users WHERE md5(id)='$userid' LIMIT 1), 
		    	principal='$principal', 
		    	rate='$rate',
		    	rate_type='$itype', 
		    	term='$period', 
		    	monthly_repayment='$repayment', 
		    	total_payable='$payable', 
		    	interest='$interest', 
		    	outstanding_month='$period', 
		    	total_outstanding='$payable', 
		    	start_month=MONTH(NOW()), 
		    	start_year=YEAR(NOW()), 
		    	release_month='$rmnth', 
		    	release_year='$ryr', 
		    	month_year='".$mnth."-".$yr."', 
		    	created_at=NOW()
		    ");

		    if($sqlu){
		    	$loanid=$cons->insert_id;
		    	$r=0; $x=1;
		    	while($r < count($data)){
		    		$newmnth=explode('-', $data[$r]['date'])[1];
		    		$newyear=explode('-', $data[$r]['date'])[0];

		    		$sqi=$cons->query("INSERT INTO loan_schedules SET 
		    			loan_id='$loanid', 
		    			userid=(SELECT userid FROM users WHERE md5(id)='$userid' LIMIT 1), 
		    			cmonth='$newmnth', 
		    			cyear='$newyear', 
		    			principal='".$data[$r]['monthlyprincipal']."', 
		    			interest='".$data[$r]['monthlyinterest']."', 
		    			amount='".$data[$r]['repayment']."', 
		    			payment='".($x * $data[$r]['repayment'])."', 
		    			outstanding='".$data[$r]['balance']."', 
		    			created_at=NOW()
		    		");
		    		$x++;
		    		$r++;
		    	}


		    	/////USER LOG
		    	userLogs($userid, $descr='APPLIED FOR NEW LOAN', $geoplugin, $browser, $cons);
		    	$result['success']=true;
		    }
		    else{
		    	$result['error']='UNABLED TO SUBMIT LOAN';
		    	$result['success']=false;
		    }
		}
		else{
			$result['error']='UNABLED TO SUBMIT LOAN';
			$result['success']=false;
		}
	}


	echo json_encode($result);


?>