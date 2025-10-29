<?php include_once('admin/conf/config.inc.php'); ?>
<!DOCTYPE html>
<html lang="en" style="" class="js flexbox flexboxlegacy canvas canvastext webgl no-touch geolocation postmessage no-websqldatabase indexeddb hashchange history draganddrop websockets rgba hsla multiplebgs backgroundsize borderimage borderradius boxshadow textshadow opacity cssanimations csscolumns cssgradients no-cssreflections csstransforms csstransforms3d csstransitions fontface generatedcontent video audio localstorage sessionstorage webworkers no-applicationcache svg inlinesvg smil svgclippaths"><!-- Mirrored from www.westpremiumcu.com/secure/ by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 17 Jan 2023 09:51:35 GMT --><!-- Added by HTTrack --><head><meta http-equiv="content-type" content="text/html; charset=UTF-8"><!-- /Added by HTTrack -->

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="What would you like to do for yourself, your family, your business and your community. At <?=$sitetitle?>, our purpose is to help make financial lives better through the power of every connection.">
    <meta name="author" content="<?=$sitetitle?>">
    <title><?=$sitetitle?> | User Account Login</title>

    <!-- Favicon -->
    <link rel="icon" href="assets/img/<?=$favicon?>">
    
    <link rel="apple-touch-icon" sizes="180x180" href="scripts/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="scripts/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="scripts/favicon-16x16.png">

    <!-- GOOGLE WEB FONT -->
    <link href="scripts/css3283.css" rel="stylesheet">

    <!-- BASE CSS -->
    <link href="scripts/bootstrap.min.css" rel="stylesheet">
    <link href="scripts/menu.css" rel="stylesheet">
    <link href="scripts/sign-style.css" rel="stylesheet">
    <link href="scripts/vendors.css" rel="stylesheet">

    <!-- MODERNIZR MENU -->
    <script src="scripts/modernizr.js"></script>
</head>
<body style="overflow: visible;">

	<div class="container-fluid full-height">
		<div class="row row-height">
			<div class="col-lg-6 content-left">
				<div class="content-left-wrapper">
					<!--<a href="../" id="logo"><img src="../assets/images/resources/logo-1.png" alt="" width="100"></a>-->
					<div>
						<figure><img src="scripts/bg.svg" width="200" alt="" class="img-fluid"></figure>
						<h2>Account Login</h2>
						<p>Enter your User Login details to access<br>your user dashboard</p>
						<a href="<?=$tx?>" class="btn_1 rounded" target="_parent">Back to Home</a>
						<a href="<?=$tx?>" class="btn_1 rounded mobile_btn">Back to Home</a>
					</div>
					<div class="copy">© <?=date('Y')?> <?=$sitetitle?></div>
				</div>
				<!-- /content-left-wrapper -->
			</div>
			<!-- /content-left -->

			<div class="col-lg-6 content-right" id="start">
				<div id="wizard_container" class="wizard">
					<div id="top-wizard">
						<div id="progressbar" class="ui-progressbar ui-widget ui-widget-content ui-corner-all" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><div class="ui-progressbar-value ui-widget-header ui-corner-left" style="display: none; width: 0%;"></div></div>
					</div>
					<!-- /top-wizard -->
					<form method="post" action="./?signin" class="wizard-form" onsubmit="javascript: document.getElementById('btnSignin1').innerHTML='Please wait...'; document.getElementById('btnSignin1').setAttribute('disabled', true);">
                        <?php if(isset($_SESSION['alert'])){
                        			echo $_SESSION['alert']; 
                        			unset($_SESSION['alert']);
                        	   }?>            	
						<h3 class="main_question wizard-header"><strong>Secure Login</strong></h3>
						<div class="form-group">
							<input type="text" name="details" class="form-control required" required="" placeholder="Email or Account Number">
						</div>
						<div class="form-group">
							<input type="hidden" name="btnSignin" value="btnSignin">
							<div class="hideShowPassword-wrapper" style="position: relative; display: block; vertical-align: baseline; margin: 0px;"><input class="form-control required hideShowPassword-field" type="password" id="password1" required="" name="password" placeholder="Password" style="margin: 0px; padding-right: 50.9333px;"><button type="submit" role="button" aria-label="Show Password" title="Show Password" tabindex="0" class="my-toggle hideShowPassword-toggle-show" style="position: absolute; right: 0px; top: 50%; margin-top: -15px; display: none;" aria-pressed="false">Show</button></div>
						</div>
						Forgot Password? <a href="./?forgot">Reset</a><br><br>
						<button type="submit" class="btn" style="background: #0b198a; color: #ffffff; padding: 6px 50px;" name="btnSignin1" id="btnSignin1">Login</button>
					</form><br><br>
					<h6>New here? <a href="./?signup"><b>Register a Free Account.</b></a></h6>
				</div>
				<!-- /Wizard container -->
			</div>
			<!-- /content-right-->
		</div>
		<!-- /row-->
	</div>
	<!-- /container-fluid -->

	<!-- COMMON SCRIPTS -->
<script src="scripts/jquery-3.5.1.min.js"></script>
<script src="scripts/common_scripts.min.js"></script>
<script src="scripts/velocity.min.js"></script>
<script src="scripts/functions.js"></script>
<script src="scripts/pw_strenght.js"></script>
<script src="scripts/file-validator.js"></script>

<!-- Wizard script -->
<script src="scripts/survey_func.js"></script>
<script>
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>


