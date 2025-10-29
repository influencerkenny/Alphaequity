<?php
	if((session_id()=='')||(!isset($_COOKIE['PHPSESSID']))||(!isset($_SESSION))){
		ob_start();
		session_start();
	}

  /////////////////////////////////////////////////////
  $req='./'; $paging='';
  $tk=explode("/", $_SERVER['REQUEST_URI']);
  
  // Debug URL parsing (uncomment for debugging)
  // error_log("URL Debug - REQUEST_URI: " . $_SERVER['REQUEST_URI']);
  // error_log("URL Debug - URL parts: " . print_r($tk, true));
  
  // Enable debug mode by setting this to true
  $debug_url_parsing = false;

  // Check if we're in admin or user dashboard
  $admin_pos = array_search('admin', $tk);
  $user_pos = array_search('account', $tk);
  
  if($admin_pos !== false && isset($tk[$admin_pos + 1])){
    // Admin dashboard URL parsing
    $pag = explode('?', $tk[$admin_pos + 1]);
    $req = $pag[0];
    
    // Only set $req if it's not empty and not 'assets'
    if(empty($req) || $req === 'assets'){
      $req = './';
    }

    if(count($pag) > 1){
    	if(substr($pag[1], 0, 3) == 'pg='){
    		$paging = $pag[1];
    	}
    }
  }
  elseif($user_pos !== false && isset($tk[$user_pos + 1])){
    // User dashboard URL parsing
    $pag = explode('?', $tk[$user_pos + 1]);
    $req = $pag[0];
    
    // Only set $req if it's not empty
    if(empty($req)){
      $req = './';
    }

    if(count($pag) > 1){
    	if(substr($pag[1], 0, 3) == 'pg='){
    		$paging = $pag[1];
    	}
    }
  }
  
  // Debug final $req value (uncomment for debugging)
  // error_log("URL Debug - Final req value: " . $req);
  
  // Show debug info if debug mode is enabled
  if($debug_url_parsing && isset($_GET['debug'])){
    echo "<div style='background: #f0f0f0; padding: 10px; margin: 10px; border: 1px solid #ccc;'>";
    echo "<h3>URL Debug Information</h3>";
    echo "<p><strong>REQUEST_URI:</strong> " . $_SERVER['REQUEST_URI'] . "</p>";
    echo "<p><strong>URL Parts:</strong> " . print_r($tk, true) . "</p>";
    echo "<p><strong>Admin Position:</strong> " . ($admin_pos !== false ? $admin_pos : 'Not found') . "</p>";
    echo "<p><strong>User Position:</strong> " . ($user_pos !== false ? $user_pos : 'Not found') . "</p>";
    echo "<p><strong>Final req:</strong> '" . $req . "'</p>";
    echo "<p><strong>Final paging:</strong> '" . $paging . "'</p>";
    echo "</div>";
  }
  /////////////////////////////////////////////////////


	require_once  (__DIR__.'/phpmailer/PHPMailerAutoload.php');
	require_once  (__DIR__.'/cardFunction.php');

	///////////GET CLIENT LOCATION

	///////////////CHECK FOR INTERNET CONNECTION
	function is_connected()
	{
	    $connected = @fsockopen("www.google.com", 80); //website, port  (try 80 or 443)
	    if ($connected){
	        $is_conn = true; //action when connected
	        fclose($connected);
	    }else{
	        $is_conn = false; //action in connection failure
	    }
	    return $is_conn;
	}

function curl_get_file_contents($URL)
{
    $c = curl_init();
    curl_setopt($c, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($c, CURLOPT_URL, $URL);
    $contents = curl_exec($c);
    curl_close($c);

    if ($contents) return $contents;
    else return FALSE;
} 
 
 
	// Simplified geolocation - avoid external API calls that might fail
	$geoplugin = array();
	//$geoplugin->locate();


	////////LOCAL CONNECTION
	global $cons;	
	define('DBHOST','localhost');
	define('DBUSER','root');
	define('DBPASS','');
	define('DBNAME','alphaequity');

	$salt = '44444';
	
	$sitemail = 'customer@horizontrustequity.com'; 
	$sitename = 'Horizontrust Equity';
	$sitephone='';
	$licence="Horizontrust Equity";
	$version="v5.4";
	$link='https://customer@horizontrustequity.com';
	
	//set timezone SHOW DATABASES LIKE 'dbname';
	date_default_timezone_set('Europe/London'); 
	setlocale(LC_MONETARY,"en_US");


	//////chech if database exists
	$mysqli = @new mysqli(DBHOST, DBUSER, DBPASS, 'INFORMATION_SCHEMA');
	$sql = "SELECT COUNT(*) AS 'exists' FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMATA.SCHEMA_NAME='".DBNAME."'";

	$query = $mysqli->query($sql);
	if (!$query) {
	    throw new Exception($mysqli->error, $mysqli->errno);
		exit();
	}
	else{
		$dd =  $query->fetch_object();

		if((bool)$dd->exists != 1){
			echo 'No Database found!';
			exit();
		}
		else{
			try {
				$cons = new mysqli(DBHOST,DBUSER,DBPASS,DBNAME);
				if($cons->connect_error) {
					error_log("Database connection failed: " . $cons->connect_error);
					$cons = null;
				}
			} catch (Exception $e) {
				error_log("Database connection exception: " . $e->getMessage());
				$cons = null;
			}

			
		    $det=$cons->query("SELECT * FROM contact_us LIMIT 1");
			if(!$det){
				goto getAddress;
			}
			else{
				$dro=$det->fetch_assoc();
				if($det->num_rows == 0){
					getAddress:
					$contact_title='';
					$contact_heading='';
					$contact_address='';
					$contact_email='';
					$contact_phone='';
					$contact_office='';
				}
				else{
					$contact_title=$dro['title'];
					$contact_heading=$dro['heading'];
					$contact_address=$dro['address'];
					$contact_email=$dro['email'];
					$contact_phone=$dro['phone'];
					$contact_office=$dro['office_hours'];
				}
			}


		    $detx=$cons->query("SELECT general_settings.*, (SELECT currency_symbol FROM currencies WHERE id=general_settings.currency) AS currency_symbol, (SELECT currency_code FROM currencies WHERE id=general_settings.currency) AS currency_code, (SELECT rate FROM currencies WHERE id=general_settings.currency) AS rate FROM general_settings ORDER BY id ASC LIMIT 1");
			if(!$detx){
				goto getSettings;
			}
			else{
				$dro=$detx->fetch_assoc();
				if($detx->num_rows == 0){
					getSettings:

					$sitetitle='';
					$sitedesc='';
					$sitekeywords='';
					$default_currency='';
					$currency_symbol='$';
					$currency_code='USD';
					$default_rate='0';
					$sms_note='0';
					$email_note='0';

					$darklogo='';
					$lightlogo='';
					$favicon='';
				}
				else{
					$sitetitle=$dro['sitename'];
					$sitedesc=$dro['meta_description'];
					$sitekeywords=$dro['meta_keywords'];
					$default_currency=$dro['currency'];
					$currency_symbol=$dro['currency_symbol'];
					$currency_code=$dro['currency_code'];
					$default_rate=$dro['rate'];
					$sms_note=$dro['sms_notification'];
					$email_note=$dro['email_notification'];

					$darklogo=$dro['dark_logo'];
					$lightlogo=$dro['light_logo'];
					$favicon=$dro['favicon'];
				}
			}


			//////////////GET DEFAULT CURRENCY
			/*$currency='NGN'; $currency_symbol='&#8358;';
		    $detx=$cons->query("SELECT * FROM currencies WHERE is_default='1' LIMIT 1");
			if($detx){
				$dro=$detx->fetch_object();
				if($detx->num_rows > 0){
					$currency=$dro->currency_code;
					$currency_symbol=$dro->currency_symbol;
				}
			}*/
		}


		///////////////UPDATE LOANS REPAYMENT
		$today=date('d', strtotime(date('Y-m-d H:i:s')));
		$lastday=date('t', strtotime(date('Y-m-d H:i:s')));

		if((int)$today == (int)$lastday){
			$sqlo=$cons->query("SELECT * FROM loans WHERE status='0' AND app_status='1' ORDER BY id ASC");

			$thismonth = date('m', strtotime(date('Y-m-d H:i:s')));
			$thisyear = date('Y', strtotime(date('Y-m-d H:i:s')));

			while($rol=$sqlo->fetch_object()){
				$sqlc=$cons->query("UPDATE loan_schedules SET status='1' WHERE loan_id='$rol->id' AND cmonth='$thismonth' AND cyear='$thisyear' AND userid='$rol->userid'");

				if($sqlc){
					///////////CHECKS IF PAYMENT IS OVER
					$paidmonth=((int)$rol->paid_month + 1);
					$outstandingmonth=((int)$rol->outstanding_month - 1);

					$totalpaid=((float)$rol->total_paid + (float)$rol->monthly_repayment);
					$outstanding=((float)$rol->total_outstanding - (float)$rol->monthly_repayment);

					if((int)$paidmonth >= (int)$rol->outstanding_month){
						$sqr=$cons->query("UPDATE loans SET 
							status='1', 
							total_paid='$totalpaid', 
							total_outstanding='0.00', 
							paid_month='$paidmonth', 
							outstanding_month='$outstandingmonth' 
							WHERE id='$rol->id' AND userid='$rol->userid'
						");

						if(!$sqr){
							$sqlcx=$cons->query("UPDATE loan_schedules SET status='0' WHERE loan_id='$rol->id' AND cmonth='$thismonth' AND cyear='$thisyear' AND userid='$rol->userid'");
						}
						else{
							$sqlcx=$cons->query("UPDATE users SET balance=(balance - $rol->monthly_repayment) WHERE userid='$rol->userid'");
						}
					}
					else{
						$sqr=$cons->query("UPDATE loans SET 
							total_paid='$totalpaid', 
							total_outstanding='$outstanding', 
							paid_month='$paidmonth', 
							outstanding_month='$outstandingmonth' 
							WHERE id='$rol->id' AND userid='$rol->userid'
						");

						if(!$sqr){
							$sqlcx=$cons->query("UPDATE loan_schedules SET status='0' WHERE loan_id='$rol->id' AND cmonth='$thismonth' AND cyear='$thisyear' AND userid='$rol->userid'");
						}
						else{
							$sqlcx=$cons->query("UPDATE users SET balance=(balance - $rol->monthly_repayment) WHERE userid='$rol->userid'");
						}
					}
				}
			}
		}
	}





	/////////////////////////////////////////////////////
	$t=explode("/", $_SERVER['REQUEST_URI']);
	$tx=''; 
	for($i=0;$i<count($t)-1;$i++){
		$tx .= $t[$i].'/';
	}
	/////////////////////////////////////////////////////
	
	function clean($data){
		global $cons;
		$data = trim($data);
		$data = stripslashes($data);
		//$data = filter_var($data, FILTER_SANITIZE_STRING);
		$data = mysqli_real_escape_string($cons, $data);
		return $data;
	}
	
	function upper($data){
		return strtoupper(strtolower($data));
	}
	
	function lower($data){
		return strtolower($data);
	}
	
	function sentence($data){
		return ucwords(strtolower($data));
	}
	
	
	////////abbrevate name
	function abbr($str){
		$names = explode(' ', $str);
		$itemx='';
		for($i = 0; $i < count($names); $i++){
			if($i < 2){
				if(empty($itemx)){
					$itemx=$names[$i];
				}
				else{
					$itemx .= ' '.$names[$i];
				}
			}
			else{
				$itemx .= ' '.substr(strtoupper(strtolower($names[$i])), 0, 1).'.';
			}
		}
		return $itemx;
	}
	
	//////session userid
	if(isset($_SESSION['guestid'])){ //&& !isset($_SESSION['userid'])
		$guestid=$_SESSION['guestid'];
	}
	else{
		// Use alternative method since exec() is disabled on hosting
		$guestid = uniqid('guest_', true);
		$_SESSION['guestid']=$guestid;
	}
	
	//////////////////user ip address
	$_SESSION['userip']=$_SERVER['REMOTE_ADDR'];

	//////////////////display likes in k-format
	function numToKs($number) {
	    if ($number >= 1000) {
	        return number_format(($number / 1000), 1) . 'k+';
	    } else {
	        return $number;
	    }
	}

	
	/////////date format for 10sec ago, 10mins ago, etc
	/* function to return the highrst defference fount */
	function formatOutput($diff){
		$diff=new DateTime($diff);
		$now=new DateTime();
		$diff = $now->diff($diff);

		if(!is_object($diff)){
			return;
		}
		if($diff->y > 0){
			return $diff->y .(" year".($diff->y > 1?"s":"")." ago");
		}
		if($diff->m > 0){
			return $diff->m .(" month".($diff->m > 1?"s":"")." ago");
		}
		if($diff->d > 0){
			return $diff->d .(" day".($diff->d > 1?"s":"")." ago");
		}
		if($diff->h > 0){
			return $diff->h .(" hour".($diff->h > 1?"s":"")." ago");
		}
		if($diff->i > 0){
			return $diff->i .(" minute".($diff->i > 1?"s":"")." ago");
		}
		if($diff->s > 0){
			return $diff->s .(" second".($diff->s > 1?"s":"")." ago");
		}
	}

	function truncateText($txt, $num){
	    $txt = strip_tags(html_entity_decode($txt));
	    if(strlen($txt) > $num){
	      ///truncate string
	      $txt=substr($txt, 0, $num);
	      $end=strrpos($txt, ' ');

	      ///if the string doesnt contain any space 
	      //$txt=$end ?substr($txt, 0, $end) : substr($txt, 0);
	      $txt .= '... ';
	    }
	    
	   return $txt;
	}


	function dateTime($str){
		$dt=new DateTime($str);
		return $dt->format('M jS, Y');
	}

	
	
	/////////////////pagging
	$reclimit=100;

	if(isset($_REQUEST['pg'])){
		$pg=clean($_REQUEST['pg']);
		$offset= $pg * $reclimit;
	}
	else{
		$pg=0;
		$offset=0;
	}

	if(isset($_REQUEST['pgr'])){
		$pgr=clean($_REQUEST['pgr']);
		$offsetr= $pgr * $reclimit;
	}
	else{
		$pgr=0;
		$offsetr=0;
	}

	if(!empty($paging)){
		$pg=explode('=', explode('&',clean($paging))[0])[1];
		$offset= $pg * $reclimit;
	}
	else{
		$pg=0;
		$offset=0;
	}

	$pg++; $pgr++;



	function get_client_ip() {
	    if (getenv('HTTP_CLIENT_IP')){
	        $ipaddress = getenv('HTTP_CLIENT_IP');
	    }
	    else if(getenv('HTTP_X_FORWARDED_FOR')){
	        $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
	    }
	    else if(getenv('HTTP_X_FORWARDED')){
	        $ipaddress = getenv('HTTP_X_FORWARDED');
	    }
	    else if(getenv('HTTP_FORWARDED_FOR')){
	        $ipaddress = getenv('HTTP_FORWARDED_FOR');
	    }
	    else if(getenv('HTTP_FORWARDED')){
	       $ipaddress = getenv('HTTP_FORWARDED');
	    }
	    else if(getenv('REMOTE_ADDR')){
	        $ipaddress = getenv('REMOTE_ADDR');
	    }
	    else{
	        $ipaddress = 'UNKNOWN';
	    }
	    return $ipaddress;
	}

	function get_browser_name($user_agent)
	{
	    if (strpos($user_agent, 'Opera') || strpos($user_agent, 'OPR/')) return 'Opera';
	    elseif (strpos($user_agent, 'Edge')) return 'Edge';
	    elseif (strpos($user_agent, 'Chrome')) return 'Chrome';
	    elseif (strpos($user_agent, 'Safari')) return 'Safari';
	    elseif (strpos($user_agent, 'Firefox')) return 'Firefox';
	    elseif (strpos($user_agent, 'MSIE') || strpos($user_agent, 'Trident/7')) return 'Internet Explorer';
	    
	    return 'Other';
	}

	//////it example: echo get_browser_name($_SERVER['HTTP_USER_AGENT']);


	function getBrowser() 
	{ 
	    $u_agent = $_SERVER['HTTP_USER_AGENT']; 
	    $bname = 'Unknown';
	    $platform = 'Unknown';
	    $version= "";

	    //First get the platform?
	    if (preg_match('/linux/i', $u_agent)) {
	        $platform = 'linux';
	    }
	    elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
	        $platform = 'mac';
	    }
	    elseif (preg_match('/windows|win32/i', $u_agent)) {
	        $platform = 'windows';
	    }
	    
	    // Next get the name of the useragent yes seperately and for good reason
	    if(preg_match('/MSIE/i',$u_agent) && !preg_match('/Opera/i',$u_agent)) 
	    { 
	        $bname = 'Internet Explorer'; 
	        $ub = "MSIE"; 
	    } 
	    elseif(preg_match('/Firefox/i',$u_agent)) 
	    { 
	        $bname = 'Mozilla Firefox'; 
	        $ub = "Firefox"; 
	    } 
	    elseif(preg_match('/Chrome/i',$u_agent)) 
	    { 
	        $bname = 'Google Chrome'; 
	        $ub = "Chrome"; 
	    } 
	    elseif(preg_match('/Safari/i',$u_agent)) 
	    { 
	        $bname = 'Apple Safari'; 
	        $ub = "Safari"; 
	    } 
	    elseif(preg_match('/Opera/i',$u_agent)) 
	    { 
	        $bname = 'Opera'; 
	        $ub = "Opera"; 
	    } 
	    elseif(preg_match('/Netscape/i',$u_agent)) 
	    { 
	        $bname = 'Netscape'; 
	        $ub = "Netscape"; 
	    }
	    else{
	        $ub='Unknown';
	    }
	    
	    // finally get the correct version number
	    $known = array('Version', $ub, 'other');
	    $pattern = '#(?<browser>' . join('|', $known) .
	    ')[/ ]+(?<version>[0-9.|a-zA-Z.]*)#';
	    if (!preg_match_all($pattern, $u_agent, $matches)) {
	        // we have no matching number just continue
	    }
	    
	    // ensure $matches has the expected structure
	    if (!isset($matches['browser']) || !isset($matches['version'])) {
	        $matches['browser'] = array();
	        $matches['version'] = array();
	    }
	    
	    // see how many we have
	    $i = count($matches['browser']);
	    if ($i != 1) {
	        //we will have two since we are not using 'other' argument yet
	        //see if version is before or after the name
	        if (strripos($u_agent,"Version") < strripos($u_agent,$ub)){
	            $version= isset($matches['version'][0]) ? $matches['version'][0] : "?";
	        }
	        else {
	            $version= (isset($matches['version'][1]) ? $matches['version'][1] : (isset($matches['version'][0]) ? $matches['version'][0] : "?"));
	        }
	    }
	    else {
	        $version= isset($matches['version'][0]) ? $matches['version'][0] : "?";
	    }
	    
	    // check if we have a number
	    if ($version==null || $version=="") {$version="?";}
	    
	    return array(
	        'userAgent' => $u_agent,
	        'name'      => $bname,
	        'version'   => $version,
	        'platform'  => $platform,
	        'pattern'    => $pattern
	    );
	}  

	$browser=getBrowser(); 
	////////////////////////////////////////////////////////////////////////
	///////////////EMAILING FUNCTION

function userLogs($userid, $descr, $geoplugin, $browser, $cons){

  ///////////////////USER LOGS
  $browse=$browser['name'].' Version: '.$browser['version'];
  $os=upper($browser['platform'].' OS');

  $ip=$_SERVER['REMOTE_ADDR'];

  if(!empty($geoplugin)){
    $city=$geoplugin['geoplugin_city'];
    $country=$geoplugin['geoplugin_countryName'];
    $countrycode=$geoplugin['geoplugin_countryCode'];
    $lat=$geoplugin['geoplugin_latitude'];
    $long=$geoplugin['geoplugin_longitude'];
  }
  else{
    $city='';
    $country='';
    $countrycode='';
    $lat='';
    $long='';
  }


  $sqa=$cons->query("INSERT INTO users_logs SET 
    userid='$userid',
    user_ip='$ip',
    city='$city',
    country='$country',
    country_code='$countrycode',
    latitude='$lat',
    longitude='$long',
    browser_agent='$browse',
    os='$os',
    activity_description='$descr',
    created_at=NOW()
  ");


}


function transStatus($result){
    if ((int)$result->status === 0) {
        return '<span class="badge outline-badge-secondary shadow-none col-md-12">In Progress</span>';
    }
    if((int)$result->status === 2){
        return  '<span class="badge outline-badge-danger shadow-none col-md-12">Hold</span>';
    }

    if((int)$result->status === 3) {
        return '<span class="badge outline-badge-danger shadow-none col-md-12">Cancelled</span>';
    }

    if((int)$result->status === 1) {
        return '<span class="badge outline-badge-primary shadow-none col-md-12">Completed</span>';
    }
}

function depositMessage($currency,$amount,$crypto_name,$fullName,$trans_id, $APP_NAME, $crypto_status){
	global $favicon, $sitetitle, $darklogo, $lightlogo, $link;
    return "<!DOCTYPE html>
	<html>

	<head>
	    <title></title>
	    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
	    <meta name='viewport' content='width=device-width, initial-scale=1'>
	    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
	    <style type='text/css'>
	        @media screen {
	            @font-face {
	                font-family: 'Lato';
	                font-style: normal;
	                font-weight: 400;
	                src: local('Lato Regular'), local('Lato-Regular'), url(https://fonts.gstatic.com/s/lato/v11/qIIYRU-oROkIk8vfvxw6QvesZW2xOQ-xsNqO47m55DA.woff) format('woff');
	            }

	            @font-face {
	                font-family: 'Lato';
	                font-style: normal;
	                font-weight: 700;
	                src: local('Lato Bold'), local('Lato-Bold'), url(https://fonts.gstatic.com/s/lato/v11/qdgUG4U09HnJwhYI-uK18wLUuEpTyoUstqEm5AMlJo4.woff) format('woff');
	            }

	            @font-face {
	                font-family: 'Lato';
	                font-style: italic;
	                font-weight: 400;
	                src: local('Lato Italic'), local('Lato-Italic'), url(https://fonts.gstatic.com/s/lato/v11/RYyZNoeFgb0l7W3Vu1aSWOvvDin1pK8aKteLpeZ5c0A.woff) format('woff');
	            }

	            @font-face {
	                font-family: 'Lato';
	                font-style: italic;
	                font-weight: 700;
	                src: local('Lato Bold Italic'), local('Lato-BoldItalic'), url(https://fonts.gstatic.com/s/lato/v11/HkF_qI1x_noxlxhrhMQYELO3LdcAZYWl9Si6vvxL-qU.woff) format('woff');
	            }
	        }

	        /* CLIENT-SPECIFIC STYLES */
	        body,
	        table,
	        td,
	        a {
	            -webkit-text-size-adjust: 100%;
	            -ms-text-size-adjust: 100%;
	        }

	        table,
	        td {
	            mso-table-lspace: 0pt;
	            mso-table-rspace: 0pt;
	        }

	        img {
	            -ms-interpolation-mode: bicubic;
	        }

	        /* RESET STYLES */
	        img {
	            border: 0;
	            height: auto;
	            line-height: 100%;
	            outline: none;
	            text-decoration: none;
	        }

	        table {
	            border-collapse: collapse !important;
	        }

	        body {
	            height: 100% !important;
	            margin: 0 !important;
	            padding: 0 !important;
	            width: 100% !important;
	        }

	        /* iOS BLUE LINKS */
	        a[x-apple-data-detectors] {
	            color: inherit !important;
	            text-decoration: none !important;
	            font-size: inherit !important;
	            font-family: inherit !important;
	            font-weight: inherit !important;
	            line-height: inherit !important;
	        }

	        /* MOBILE STYLES */
	        @media screen and (max-width:600px) {
	            h1 {
	                font-size: 32px !important;
	                line-height: 32px !important;
	            }
	        }

	        /* ANDROID CENTER FIX */
	        div[style*='margin: 16px 0;'] {
	            margin: 0 !important;
	        }
	    </style>
	</head>

	<body style='background-color: #f4f4f4; margin: 0 !important; padding: 0 !important;'>
	    <!-- HIDDEN PREHEADER TEXT -->
	    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
	        <!-- LOGO -->
	        <tr>
	            <td bgcolor='#FFA73B' align='center'>
	                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
	                    <tr>
	                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'> </td>
	                    </tr>
	                </table>
	            </td>
	        </tr>
	        <tr>
	            <td bgcolor='#FFA73B' align='center' style='padding: 0px 10px 0px 10px;'>
	                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
	                    <tr>
	                        <td bgcolor='#ffffff' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 4px 4px 0px 0px; color: #111111; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 48px; font-weight: 400; letter-spacing: 4px; line-height: 48px;'>
	                            <img src='".$link."assets/img/".$darklogo."' width='125' height='120' style='display: block; border: 0px;' />
	                        </td>
	                    </tr>
	                </table>
	            </td>
	        </tr>
	        <tr>
	            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 15px 0px 15px;'>
	                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
	                    <tr>
	                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 40px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>
	                            <p style='margin: 0;'>Dear $fullName You just made a Deposit of $currency$amount in Your Account </p>
	                        </td>
	                    </tr>
	                    <tr>
	                        <td bgcolor='#ffffff' align='' style='padding: 0px 15px 0px 15px;'>
	                            <table width='100%' border='2' cellspacing='5' cellpadding='5' >
	                                <tr>
	                                    <td bgcolor='#ffffff' align='' >Amount</td>
	                                    <td bgcolor='#ffffff' align='' >$currency $amount</td>
	                                </tr>
	                                <tr>
	                                    <td bgcolor='#ffffff' align='' >Transaction ID</td>
	                                    <td bgcolor='#ffffff' align='' >$trans_id</td>
	                                </tr>
	                                <tr>
	                                    <td bgcolor='#ffffff' align='' >Payment Method</td>
	                                    <td bgcolor='#ffffff' align='' >$crypto_name</td>
	                                </tr>

	                                <tr>
	                                    <td bgcolor='#ffffff' align='' >Status</td>
	                                    <td bgcolor='#ffffff' align='' >$crypto_status</td>
	                                </tr>
	                            </table>
	                        </td>
	                    </tr> 
	              
	                
	                    <tr>
	                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>
	                            <p style='margin: 0;'>If you have any questions, just reply to this email—we're always happy to help out.</p>
	                        </td>
	                    </tr>
	                    <tr>
	                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>
	                            <p style='margin: 0;'>Cheers,<br>$APP_NAME</p>
	                        </td>
	                    </tr>
	                </table>
	            </td>
	        </tr>
	        <tr>
	            <td bgcolor='#f4f4f4' align='center' style='padding: 30px 10px 0px 10px;'>
	                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
	                    <tr>
	                        <td bgcolor='#FFECD1' align='center' style='padding: 30px 30px 30px 30px; border-radius: 4px 4px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>
	                            <h2 style='font-size: 20px; font-weight: 400; color: #111111; margin: 0;'>Need more help?</h2>
	                            <p style='margin: 0;'><a href='#' target='_blank' style='color: #FFA73B;'>We&rsquo;re here to help you out</a></p>
	                        </td>
	                    </tr>
	                </table>
	            </td>
	        </tr>
	        <tr>
	            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 10px 0px 10px;'>
	                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
	                    <tr>
	                        <td bgcolor='#f4f4f4' align='left' style='padding: 0px 30px 30px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 14px; font-weight: 400; line-height: 18px;'> <br>
	                            <p style='margin: 0;'>If these emails get annoying, please feel free to <a href='#' target='_blank' style='color: #111111; font-weight: 700;'>unsubscribe</a>.</p>
	                        </td>
	                    </tr>
	                </table>
	            </td>
	        </tr>
	    </table>
	</body>

	</html>";

}


function transferMessage($currency,$amount,$crypto_name,$fullName,$trans_id, $APP_NAME){
	global $favicon, $sitetitle, $darklogo, $lightlogo, $link;
    return "<!DOCTYPE html>
	<html>

	<head>
	    <title></title>
	    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
	    <meta name='viewport' content='width=device-width, initial-scale=1'>
	    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
	    <style type='text/css'>
	        @media screen {
	            @font-face {
	                font-family: 'Lato';
	                font-style: normal;
	                font-weight: 400;
	                src: local('Lato Regular'), local('Lato-Regular'), url(https://fonts.gstatic.com/s/lato/v11/qIIYRU-oROkIk8vfvxw6QvesZW2xOQ-xsNqO47m55DA.woff) format('woff');
	            }

	            @font-face {
	                font-family: 'Lato';
	                font-style: normal;
	                font-weight: 700;
	                src: local('Lato Bold'), local('Lato-Bold'), url(https://fonts.gstatic.com/s/lato/v11/qdgUG4U09HnJwhYI-uK18wLUuEpTyoUstqEm5AMlJo4.woff) format('woff');
	            }

	            @font-face {
	                font-family: 'Lato';
	                font-style: italic;
	                font-weight: 400;
	                src: local('Lato Italic'), local('Lato-Italic'), url(https://fonts.gstatic.com/s/lato/v11/RYyZNoeFgb0l7W3Vu1aSWOvvDin1pK8aKteLpeZ5c0A.woff) format('woff');
	            }

	            @font-face {
	                font-family: 'Lato';
	                font-style: italic;
	                font-weight: 700;
	                src: local('Lato Bold Italic'), local('Lato-BoldItalic'), url(https://fonts.gstatic.com/s/lato/v11/HkF_qI1x_noxlxhrhMQYELO3LdcAZYWl9Si6vvxL-qU.woff) format('woff');
	            }
	        }

	        /* CLIENT-SPECIFIC STYLES */
	        body,
	        table,
	        td,
	        a {
	            -webkit-text-size-adjust: 100%;
	            -ms-text-size-adjust: 100%;
	        }

	        table,
	        td {
	            mso-table-lspace: 0pt;
	            mso-table-rspace: 0pt;
	        }

	        img {
	            -ms-interpolation-mode: bicubic;
	        }

	        /* RESET STYLES */
	        img {
	            border: 0;
	            height: auto;
	            line-height: 100%;
	            outline: none;
	            text-decoration: none;
	        }

	        table {
	            border-collapse: collapse !important;
	        }

	        body {
	            height: 100% !important;
	            margin: 0 !important;
	            padding: 0 !important;
	            width: 100% !important;
	        }

	        /* iOS BLUE LINKS */
	        a[x-apple-data-detectors] {
	            color: inherit !important;
	            text-decoration: none !important;
	            font-size: inherit !important;
	            font-family: inherit !important;
	            font-weight: inherit !important;
	            line-height: inherit !important;
	        }

	        /* MOBILE STYLES */
	        @media screen and (max-width:600px) {
	            h1 {
	                font-size: 32px !important;
	                line-height: 32px !important;
	            }
	        }

	        /* ANDROID CENTER FIX */
	        div[style*='margin: 16px 0;'] {
	            margin: 0 !important;
	        }
	    </style>
	</head>

	<body style='background-color: #f4f4f4; margin: 0 !important; padding: 0 !important;'>
	    <!-- HIDDEN PREHEADER TEXT -->
	    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
	        <!-- LOGO -->
	        <tr>
	            <td bgcolor='#FFA73B' align='center'>
	                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
	                    <tr>
	                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'> </td>
	                    </tr>
	                </table>
	            </td>
	        </tr>
	        <tr>
	            <td bgcolor='#FFA73B' align='center' style='padding: 0px 10px 0px 10px;'>
	                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
	                    <tr>
	                        <td bgcolor='#ffffff' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 4px 4px 0px 0px; color: #111111; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 48px; font-weight: 400; letter-spacing: 4px; line-height: 48px;'>
	                            <img src='".$link."assets/img/".$darklogo."' width='125' height='120' style='display: block; border: 0px;' />
	                        </td>
	                    </tr>
	                </table>
	            </td>
	        </tr>
	        <tr>
	            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 15px 0px 15px;'>
	                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
	                    <tr>
	                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 40px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>
	                            <p style='margin: 0;'>Dear $fullName You just made a Transfer of $currency$amount to Your Wallet </p>
	                        </td>
	                    </tr>
	                    <tr>
	                        <td bgcolor='#ffffff' align='' style='padding: 0px 15px 0px 15px;'>
	                            <table width='100%' border='2' cellspacing='5' cellpadding='5' >
	                                <tr>
	                                    <td bgcolor='#ffffff' align='' >Amount</td>
	                                    <td bgcolor='#ffffff' align='' >$currency $amount</td>
	                                </tr>
	                                <tr>
	                                    <td bgcolor='#ffffff' align='' >Transaction ID</td>
	                                    <td bgcolor='#ffffff' align='' >$trans_id</td>
	                                </tr>
	                                <tr>
	                                    <td bgcolor='#ffffff' align='' >Transfer Method</td>
	                                    <td bgcolor='#ffffff' align='' >$crypto_name</td>
	                                </tr>

	                                <tr>
	                                    <td bgcolor='#ffffff' align='' >Status</td>
	                                    <td bgcolor='#ffffff' align='' >Processing</td>
	                                </tr>
	                            </table>
	                        </td>
	                    </tr> 
	              
	                
	                    <tr>
	                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>
	                            <p style='margin: 0;'>If you have any questions, just reply to this email—we're always happy to help out.</p>
	                        </td>
	                    </tr>
	                    <tr>
	                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>
	                            <p style='margin: 0;'>Cheers,<br>$APP_NAME</p>
	                        </td>
	                    </tr>
	                </table>
	            </td>
	        </tr>
	        <tr>
	            <td bgcolor='#f4f4f4' align='center' style='padding: 30px 10px 0px 10px;'>
	                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
	                    <tr>
	                        <td bgcolor='#FFECD1' align='center' style='padding: 30px 30px 30px 30px; border-radius: 4px 4px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>
	                            <h2 style='font-size: 20px; font-weight: 400; color: #111111; margin: 0;'>Need more help?</h2>
	                            <p style='margin: 0;'><a href='#' target='_blank' style='color: #FFA73B;'>We&rsquo;re here to help you out</a></p>
	                        </td>
	                    </tr>
	                </table>
	            </td>
	        </tr>
	        <tr>
	            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 10px 0px 10px;'>
	                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
	                    <tr>
	                        <td bgcolor='#f4f4f4' align='left' style='padding: 0px 30px 30px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 14px; font-weight: 400; line-height: 18px;'> <br>
	                            <p style='margin: 0;'>If these emails get annoying, please feel free to <a href='#' target='_blank' style='color: #111111; font-weight: 700;'>unsubscribe</a>.</p>
	                        </td>
	                    </tr>
	                </table>
	            </td>
	        </tr>
	    </table>
	</body>

	</html>";

}



function depositMsg(){
	return '<script type="text/javascript">
			$(document).ready(function(){
			     swal({
			      title: "Thanks!",
			      text: "Your Deposit is been Processed",
			      type: "success",
			      padding: "2em"
			    })
			});
			</script>';
}


function depositMsgError(){
	return '<script type="text/javascript">
			$(document).ready(function(){
			     swal({
			      title: "Failed!",
			      text: "Your Deposit could not be Processed",
			      type: "error",
			      padding: "2em"
			    })
			});
			</script>';
}

function toast_alert($type, $msg, $title = false){
    if ($title === false){
        $alert_title = "Ops!!";
    }else{
        $alert_title = $title;
    }
    $toast = '<script type="text/javascript">
        $(document).ready(function(){
        
          swal({
            type: "'.$type.'",
            title: "'.$alert_title.'",
            text: "'.$msg.'",
            padding: "2em",
          }); 
        });
    </script>';
    echo $toast;
}

function toast_alert_deposit($type, $msg, $title = false){
    if ($title === false){
        $alert_title = "Ops!!";
    }else{
        $alert_title = $title;
    }
    $toast = '<script type="text/javascript">
        $(document).ready(function(){
        
          swal({
            type: "'.$type.'",
            title: "'.$alert_title.'",
            text: "'.$msg.'",
            padding: "2em",
          }).then(function() { 
	            window.location.href = "./crypto-deposit";
	      }); 
        });
    </script>';
    echo $toast;
}


function toast_alert_transfer($type, $msg, $title = false){
    if ($title === false){
        $alert_title = "Ops!!";
    }else{
        $alert_title = $title;
    }
    $toast = '<script type="text/javascript">
        $(document).ready(function(){
        
          swal({
            type: "'.$type.'",
            title: "'.$alert_title.'",
            text: "'.$msg.'",
            padding: "2em",
          }).then(function() { 
	            window.location.href = "./crypto-withdrawal";
	      }); 
        });
    </script>';
    echo $toast;
}


function notify_alert($msg,$colorType,$duration,$action = false){
    if($colorType === 'success'){
        $color = "#1abc9c";
    }elseif ($colorType  === 'danger'){
        $color = "#e7515a";
    }elseif ($colorType === 'warning'){
        $color = "#e2a03f";
    }elseif ($colorType === 'info'){
        $color = "#2196f3";
    }else{
        $color = "#4361ee";
    }

    if($action === false){
        $actionMsg = "DISMISS";
    }else{
        $actionMsg = $action;
    }



    $toast = '<script type="text/javascript">
        $(document).ready(function(){
        Snackbar.show({
                text: "'.$msg.'",
                actionTextColor: "#fff",
                backgroundColor: "'.$color.'",
                pos: "top-right",
                duration: "'.$duration.'",
                actionText: "'.$actionMsg.'"
            });
        });
    </script>';
    echo $toast;
}

//DEPOSIT TRANSACTION STATUS
function depositStatus($result){
    if ((int)$result === 0) {
        return '<div class="bg-secondary text-center pl-2 pr-2 pb-1">In Progress</div>';
    }
    if((int)$result === 2){
        return  '<div class="bg-danger text-center pl-2 pr-2 pb-1">Hold</div>';
    }

    if((int)$result === 3) {
        return '<div class="bg-danger text-center pl-2 pr-2 pb-1">Cancelled</div>';
    }

    if((int)$result === 1) {
        return '<div class="bg-success text-center pl-2 pr-2 pb-1">Completed</div>';
    }
}







function sendMail($subject, $msg, $email) {
    global $cons, $sitetitle;
	$sqe=$cons->query("SELECT * FROM email_config WHERE status='1'");
	$roe=$sqe->fetch_object();

	if($sqe->num_rows == 0){
		$host = 'mail.horizontrustequity.com'; //smtp.rahamapoly.com
		$userz='no-reply@horizontrustequity.com';
		$pass='Terminal2024#';
		$port='465';
		$secure='ssl'; ///////// 587 => tls, ssl=>465
		$title='Horizon Trust Equity'; ///////// 587 => tls, ssl=>465
	}
	else{
		$host = $roe->host; //smtp.rahamapoly.com
		$userz=$roe->username;
		$pass=$roe->password;
		$port=$roe->port;
		$secure=$roe->encryption; ///////// 587 => tls, ssl=>465
		$title=$roe->title;
	}


    $mail = new PHPMailer;
    $mail->isSMTP();
    $mail->SMTPDebug = 0;
    $mail->Debugoutput = '';
    $mail->Host = $host;
    $mail->Port = $port;
    $mail->SMTPAuth = true;
    $mail->Username = $userz;
    $mail->Password = $pass;
    $mail->SMTPSecure = $secure;
    $mail->setFrom($userz, $title);
    $mail->addReplyTo($userz);
    $mail->addAddress($email);
    $mail->Subject = $subject;
    $mail->msgHTML($msg);
    $mail->isHTML( true );
    
    try {
        if($mail->Send()) {
            return true;
        } else {
            error_log("Email sending failed: " . $mail->ErrorInfo);
            return false;
        }
    } catch (Exception $e) {
        error_log("Email sending exception: " . $e->getMessage());
        return false;
    }
}




function sendSMS($to, $msg){
	$smsapi='wWPSN3hFfpEZYf8Meg2AaGxYm5PwE3GcSISQ3jEwbYEQ1Cw7Sl';
	$smsurl='https://app.smartsmssolutions.com/io/api/client/v1/sms/';
	$smsrouting=4;
	$senderid='Helpfinder'; ////required
	$smstype=1; ////plain text

	$curl = curl_init();

	curl_setopt_array($curl, array(
	  CURLOPT_URL => 'https://app.smartsmssolutions.com/io/api/client/v1/sms/',
	  CURLOPT_RETURNTRANSFER => true,
	  CURLOPT_ENCODING => '',
	  CURLOPT_MAXREDIRS => 10,
	  CURLOPT_TIMEOUT => 0,
	  CURLOPT_FOLLOWLOCATION => true,
	  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	  CURLOPT_CUSTOMREQUEST => 'POST',
	  CURLOPT_POSTFIELDS => array('token' => 'wWPSN3hFfpEZYf8Meg2AaGxYm5PwE3GcSISQ3jEwbYEQ1Cw7Sl','sender' => $senderid,'to' => $to,'message' => $msg,'type' => $smstype,'routing' => $smsrouting),
	));

	$response = curl_exec($curl);

	curl_close($curl);
	//var_dump($response);	
}

function sendOTP($to, $otp){
	$smsapi='wWPSN3hFfpEZYf8Meg2AaGxYm5PwE3GcSISQ3jEwbYEQ1Cw7Sl';
	$smsurl='https://app.smartsmssolutions.com/io/api/client/v1/smsotp/send/';
	$smsrouting=3;
	$senderid='HelpfOTP'; ////required
	$smstype=1; ////plain text
	$tempcode='7153792424';
	$appname='3403456012';

	$curl = curl_init();

	curl_setopt_array($curl, array(
	  CURLOPT_URL => 'https://app.smartsmssolutions.com/io/api/client/v1/smsotp/send/',
	  CURLOPT_RETURNTRANSFER => true,
	  CURLOPT_ENCODING => '',
	  CURLOPT_MAXREDIRS => 10,
	  CURLOPT_TIMEOUT => 0,
	  CURLOPT_FOLLOWLOCATION => true,
	  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	  CURLOPT_CUSTOMREQUEST => 'POST',
	  CURLOPT_POSTFIELDS => array('token' => 'wWPSN3hFfpEZYf8Meg2AaGxYm5PwE3GcSISQ3jEwbYEQ1Cw7Sl','phone' => $to,'otp' => $otp,'sender' => $senderid,'template_code' => $tempcode,'ref_id' => $senderid, 'app_name_code' => $appname),
	));

	$response = curl_exec($curl);

	curl_close($curl);
}
////////////FLUTTERWAVE
//Banks
//Banks for Mobile Money (MoMo) Transfers 
///GH: AIRTEL, VODAFONE, TIGO, MTN
///KE, UG, ZM, RW: MPS
////represent account_bank
function getBanks($country = 'NG', $pubkey='FLWPUBK_TEST-6d183cfb3e57448d6f9f9ef1bc4fcfc8-X', $seckey='FLWSECK_TEST-085ce5b9081a84c6b4c6c5a6b23129fc-X', $enckey='FLWSECK_TEST7253176a0bc8'){
	
	$basedAPI='https://api.flutterwave.com/v3/banks/'.$country;
	$curl = curl_init();

	curl_setopt_array($curl, array(
	  CURLOPT_URL => "$basedAPI",
	  CURLOPT_RETURNTRANSFER => true,
	  CURLOPT_ENCODING => "",
	  CURLOPT_MAXREDIRS => 10,
	  CURLOPT_TIMEOUT => 0,
	  CURLOPT_FOLLOWLOCATION => true,
	  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	  CURLOPT_CUSTOMREQUEST => "GET",
	  CURLOPT_HTTPHEADER => array(
	    "Authorization: Bearer ".$seckey
	  ),
	));

	$response = curl_exec($curl);

	curl_close($curl);
	return $response;
}


////BILL PAYMENTS
function billCategories($url='https://api.flutterwave.com/v3/bill-categories', $pubkey='FLWPUBK_TEST-6d183cfb3e57448d6f9f9ef1bc4fcfc8-X', $seckey='FLWSECK_TEST-085ce5b9081a84c6b4c6c5a6b23129fc-X', $enckey='FLWSECK_TEST7253176a0bc8'){
	$curl = curl_init();

	curl_setopt_array($curl, array(
	  CURLOPT_URL => $url,
	  CURLOPT_RETURNTRANSFER => true,
	  CURLOPT_ENCODING => '',
	  CURLOPT_MAXREDIRS => 10,
	  CURLOPT_TIMEOUT => 0,
	  CURLOPT_FOLLOWLOCATION => true,
	  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	  CURLOPT_CUSTOMREQUEST => 'GET',
	  CURLOPT_HTTPHEADER => array(
	    'Authorization: Bearer '.$seckey,
	    'Content-Type: application/json'
	  ),
	));

	$response = curl_exec($curl);

	curl_close($curl);
	return $response;
}





?>