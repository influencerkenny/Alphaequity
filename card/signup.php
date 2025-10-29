<?php include_once('admin/conf/config.inc.php'); 

if(isset($_POST['process'])){
    $cur=clean($_POST['cur']);
    $pass1=hash_hmac('sha256', $_POST['password'], $salt);
    $pass2=hash_hmac('sha256', $_POST['confirm-password'], $salt);
    $nok=upper(clean($_POST['nok']));
    $zipcode=clean($_POST['country']);
    $country=upper(clean($_POST['country']));
    $state=upper(clean($_POST['state']));
    $city=upper(clean($_POST['city']));
    $address=clean($_POST['address']);
    $gender=clean($_POST['gender']);
    $dob=date('Y-m-d', strtotime(clean($_POST['dob'])));
    $title=upper(clean($_POST['title']));
    $phone=clean($_POST['phone']);
    $email=lower(clean($_POST['email']));
    $lastname=upper(clean($_POST['lastname']));
    $firstname=upper(clean($_POST['firstname']));
    $logo=basename($_FILES['fileToUpload']['name']);

    $fullname=$firstname.' '.$lastname;
    $fullphone=$zipcode.$phone;

    ////////check if email already exists
    $sqe=$cons->query("SELECT * FROM users WHERE email='$email' OR phone='$phone'");
    if($sqe->num_rows > 0){
      $_SESSION['alert']='<div class="alert alert-danger">
              <i class="fas fa-times-circle"></i> Email address or phone number already used!
            </div>';
    }
    else{
        if(!empty($logo)){
          $ext=pathinfo(clean($_FILES['fileToUpload']['name']), PATHINFO_EXTENSION);
          if(lower($ext) != 'jpg' && lower($ext) != 'jpeg' && lower($ext) != 'png' && lower($ext) != 'gif'){
                $_SESSION['alert']='<div class="alert alert-danger">
                          <i class="fas fa-times-circle"></i> Invalid Passport Format!
                        </div>';
          }
          else{
            $fpath = str_replace(array('/', '.', ' ', '@'), '', $email).'.'.$ext;
            if(!move_uploaded_file($_FILES['fileToUpload']['tmp_name'], './assets/img/users/'.$fpath)){
                $_SESSION['alert']='<div class="alert alert-danger">
                          <i class="fas fa-times-circle"></i> Passport could not be updated!
                        </div>';
            }
            else{
              $sqw=$cons->query("INSERT INTO users SET 
                title='$title', 
                fullname='$fullname', 
                gender='$gender', 
                birthdate='$dob', 
                zipcode='$zipcode', 
                phone='$phone', 
                full_phone='fullphone', 
                email='$email', 
                country='$country', 
                state='$state', 
                city='$city', 
                contact_address='$address', 
                next_of_kin='$nok', 
                password='$pass1', 
                account_type='1', 
                currency='$cur', 
                transfer_pin=MD5(0000), 
                user_role='10', 
                passport='$fpath', 
                status='1', 
                email_verified='1', 
                created_at=NOW()
              ");

              if($sqw){
                $_SESSION['alert']='<div class="alert alert-success">
                                    Your Signup has been Completed! Kindly signin with your details below.
                                    </div>';
                ?>
                <script type="text/javascript">
                  window.location.href='./?signin';
                </script>
                <?php
                exit();
              }
              else{
                  $_SESSION['alert']='<div class="alert alert-danger">
                          <i class="fas fa-times-circle"></i> Passport could not be updated!
                        </div>';
              }
            }
          }
        }
        else{
          $_SESSION['alert']='<div class="alert alert-danger">
                  <i class="fas fa-times-circle"></i> Passport is required!
                </div>';
        }
    }

}


?>
<!DOCTYPE html>
<html lang="en" style="" class=" js flexbox flexboxlegacy canvas canvastext webgl no-touch geolocation postmessage no-websqldatabase indexeddb hashchange history draganddrop websockets rgba hsla multiplebgs backgroundsize borderimage borderradius boxshadow textshadow opacity cssanimations csscolumns cssgradients no-cssreflections csstransforms csstransforms3d csstransitions fontface generatedcontent video audio localstorage sessionstorage webworkers no-applicationcache svg inlinesvg smil svgclippaths"><!-- Mirrored from www.westpremiumcu.com/secure/signup by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 17 Jan 2023 09:51:51 GMT --><!-- Added by HTTrack -->
<head><meta http-equiv="content-type" content="text/html; charset=UTF-8"><!-- /Added by HTTrack -->

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="What would you like to do for yourself, your family, your business and your community. At <?=$sitetitle?>, our purpose is to help make financial lives better through the power of every connection.">
    <meta name="author" content="<?=$sitetitle?>">
    <title><?=$sitetitle?> | Create a Free Account</title>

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
					<!--<a href="../" id="logo"><img src="../assets/images/resources/logo-1.png" width="100" alt=""></a>-->
					<div>
						<figure><img src="scripts/bg.svg" width="200" alt="" class="img-fluid"></figure>
						<h2>Create a Free Account</h2>
						<p>Enter your information and proceed to the next step so we can<br>build your account.</p>
						<a href="<?=$tx?>" class="btn_1 rounded" target="_parent">Back to Home</a>
						<a href="<?=$tx?>" class="btn_1 rounded mobile_btn">Back to Home</a>
						<br>Are you already a member? <a href="./?login">Login here</a>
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
					<form id="wrapped" method="POST" enctype="multipart/form-data" novalidate="novalidate" class="wizard-form">
						<input id="website" name="website" type="text">
						<div id="middle-wizard" class="wizard-branch wizard-wrapper">
							<div class="step wizard-step current" style="">
								<h3 class="main_question wizard-header"><strong>Basic Information</strong></h3>
		                        <?php if(isset($_SESSION['alert'])){
                        			echo $_SESSION['alert']; 
                        			unset($_SESSION['alert']);
                        	   	}?>            	
								<div class="form-group">
									<input type="text" name="firstname" class="form-control required" placeholder="First Name">
								</div>
								<div class="form-group">
									<input type="text" name="lastname" class="form-control required" placeholder="Last Name">
								</div>
								<div class="form-group">
									<input type="email" name="email" class="form-control required" placeholder="Email">
								</div>
								<div class="form-group">
									<input type="tel" name="phone" class="form-control required" placeholder="Phone">
								</div>
								<div class="form-group">
									<div class="styled-select required clearfix">
										<label for="title"><strong>Select Title</strong></label>
										<select class="wide required" name="title" style="display: none;">
											<option value="Mr" selected="selected">Mr</option>
											<option value="Mrs">Mrs</option>
											<option value="Ms">Ms</option>
											<option value="Miss">Miss</option>
										</select><div class="nice-select wide required" tabindex="0"><span class="current">Mr</span><ul class="list"><li data-value="Mr" class="option selected">Mr</li><li data-value="Mrs" class="option">Mrs</li><li data-value="Ms" class="option">Ms</li><li data-value="Miss" class="option">Miss</li></ul></div>
									</div>
								</div>
								<div class="row">
									<div class="col-5">
										<div class="form-group">
											<label for="dbirth">Date of Birth</label>
											<input type="date" name="dob" class="required form-control" placeholder="Age">
										</div>
									</div>
									<div class="col-7">
										<label for="gender" style="padding-left: 12px;">Gender</label>
										<div class="form-group radio_input required">
											<label class="container_radio">Male
												<input type="radio" name="gender" value="1" class="required">
												<span class="checkmark"></span>
											</label>
											<label class="container_radio">Female
												<input type="radio" name="gender" value="2" class="required">
												<span class="checkmark"></span>
											</label>
										</div>
									</div>
								</div>
								<div class="form-group">
									<input type="text" name="address" class="form-control required" placeholder="House Address">
								</div>
								<div class="form-group">
									<input type="text" name="city" class="form-control required" placeholder="City">
								</div>
								<div class="row">
									<div class="col-7">
										<div class="form-group">
											<input type="text" name="state" class="form-control required" placeholder="State">
										</div>
									</div>
									<div class="col-5">
										<div class="form-group">
											<input type="text" name="zipcode" class="form-control required" placeholder="Zip Code">
										</div>
									</div>
								</div>
								<div class="form-group">
									<div class="styled-select clearfix">
										<select class="wide" name="country" required>
											<?php 
											$sqc=$cons->query("SELECT * FROM countries ORDER BY country ASC");
											while($roc=$sqc->fetch_object()){
												?>
												<option value="<?=$roc->id?>"><?=upper($roc->country)?></option>
												<?php
											}
											?>
										</select>
									</div>
								</div>

								<!-- /row -->
								<div class="form-group terms">
									<label class="container_check">Please accept our <a href="#" data-bs-toggle="modal" data-bs-target="#terms-txt">Terms and conditions</a>
										
                                        <input class="input-checkbox required" id="agree-term-2" type="checkbox" name="ac" value="v">
										<span class="checkmark"></span>
									</label>
								</div>
							</div>

							<!-- /step-->
							<div class="submit step wizard-step" style="display: none;">
								<h3 class="main_question"><strong>Final Stage</strong></h3>
								<div class="form-group">
									<div class="styled-select required clearfix">
										<label for="cur">Currency</label>
										<select class="wide required" name="cur" style="display: none;">
											<option value="1" selected="selected">America (United States) Dollars
												– USD</option>
											<!--<option value="AFN">Afghanistan Afghanis – AFN-->
											<!--</option>-->
											<!--<option value="ALL">Albania Leke – ALL</option>-->
											<!--<option value="DZD">Algeria Dinars – DZD</option>-->
											<!--<option value="ARS">Argentina Pesos – ARS</option>-->
											<!--<option value="AUD">Australia Dollars – AUD</option>-->
											<!--<option value="ATS">Austria Schillings – ATS-->
											<!--</option>-->

											<!--<option value="BSD">Bahamas Dollars – BSD</option>-->
											<!--<option value="BHD">Bahrain Dinars – BHD</option>-->
											<!--<option value="BDT">Bangladesh Taka – BDT</option>-->
											<!--<option value="BBD">Barbados Dollars – BBD</option>-->
											<!--<option value="BEF">Belgium Francs – BEF</option>-->
											<!--<option value="BMD">Bermuda Dollars – BMD</option>-->

											<!--<option value="BRL">Brazil Reais – BRL</option>-->
											<!--<option value="BGN">Bulgaria Leva – BGN</option>-->
											<!--<option value="CAD">Canada Dollars – CAD</option>-->
											<!--<option value="XOF">CFA BCEAO Francs – XOF</option>-->
											<!--<option value="XAF">CFA BEAC Francs – XAF</option>-->
											<!--<option value="CLP">Chile Pesos – CLP</option>-->

											<!--<option value="CNY">China Yuan Renminbi – CNY-->
											<!--</option>-->
											<!--<option value="CNY">RMB (China Yuan Renminbi) – CNY-->
											<!--</option>-->
											<!--<option value="COP">Colombia Pesos – COP</option>-->
											<!--<option value="XPF">CFP Francs – XPF</option>-->
											<!--<option value="CRC">Costa Rica Colones – CRC-->
											<!--</option>-->
											<!--<option value="HRK">Croatia Kuna – HRK</option>-->

											<!--<option value="CYP">Cyprus Pounds – CYP</option>-->
											<!--<option value="CZK">Czech Republic Koruny – CZK-->
											<!--</option>-->
											<!--<option value="DKK">Denmark Kroner – DKK</option>-->
											<!--<option value="DEM">Deutsche (Germany) Marks – DEM-->
											<!--</option>-->
											<!--<option value="DOP">Dominican Republic Pesos – DOP-->
											<!--</option>-->
											<!--<option value="NLG">Dutch (Netherlands) Guilders –-->
											<!--	NLG</option>-->

											<!--<option value="XCD">Eastern Caribbean Dollars – XCD-->
											<!--</option>-->
											<!--<option value="EGP">Egypt Pounds – EGP</option>-->
											<!--<option value="EEK">Estonia Krooni – EEK</option>-->
											<!--<option value="EUR">Euro – EUR</option>-->
											<!--<option value="FJD">Fiji Dollars – FJD</option>-->
											<!--<option value="FIM">Finland Markkaa – FIM</option>-->

											<!--<option value="FRF*">France Francs – FRF*</option>-->
											<!--<option value="DEM">Germany Deutsche Marks – DEM-->
											<!--</option>-->
											<!--<option value="XAU">Gold Ounces – XAU</option>-->
											<!--<option value="GRD">Greece Drachmae – GRD</option>-->
											<!--<option value="GTQ">Guatemalan Quetzal – GTQ-->
											<!--</option>-->
											<!--<option value="NLG">Holland (Netherlands) Guilders –-->
											<!--	NLG</option>-->
											<!--<option value="HKD">Hong Kong Dollars – HKD</option>-->

											<!--<option value="HUF">Hungary Forint – HUF</option>-->
											<!--<option value="ISK">Iceland Kronur – ISK</option>-->
											<!--<option value="XDR">IMF Special Drawing Right – XDR-->
											<!--</option>-->
											<!--<option value="INR">India Rupees – INR</option>-->
											<!--<option value="IDR">Indonesia Rupiahs – IDR</option>-->
											<!--<option value="IRR">Iran Rials – IRR</option>-->

											<!--<option value="IQD">Iraq Dinars – IQD</option>-->
											<!--<option value="IEP*">Ireland Pounds – IEP*</option>-->
											<!--<option value="ILS">Israel New Shekels – ILS-->
											<!--</option>-->
											<!--<option value="ITL*">Italy Lire – ITL*</option>-->
											<!--<option value="JMD">Jamaica Dollars – JMD</option>-->
											<!--<option value="JPY">Japan Yen – JPY</option>-->

											<!--<option value="JOD">Jordan Dinars – JOD</option>-->
											<!--<option value="KES">Kenya Shillings – KES</option>-->
											<!--<option value="KRW">Korea (South) Won – KRW</option>-->
											<!--<option value="KWD">Kuwait Dinars – KWD</option>-->
											<!--<option value="LBP">Lebanon Pounds – LBP</option>-->
											<!--<option value="LUF">Luxembourg Francs – LUF</option>-->

											<!--<option value="MYR">Malaysia Ringgits – MYR</option>-->
											<!--<option value="MTL">Malta Liri – MTL</option>-->
											<!--<option value="MUR">Mauritius Rupees – MUR</option>-->
											<!--<option value="MXN">Mexico Pesos – MXN</option>-->
											<!--<option value="MAD">Morocco Dirhams – MAD</option>-->
											<!--<option value="NLG">Netherlands Guilders – NLG-->
											<!--</option>-->

											<!--<option value="NZD">New Zealand Dollars – NZD-->
											<!--</option>-->
											<!--<option value="NGN">Nigeria Naira – NGN</option>-->
											<!--<option value="NOK">Norway Kroner – NOK</option>-->
											<!--<option value="OMR">Oman Rials – OMR</option>-->
											<!--<option value="PKR">Pakistan Rupees – PKR</option>-->
											<!--<option value="XPD">Palladium Ounces – XPD</option>-->
											<!--<option value="PEN">Peru Nuevos Soles – PEN</option>-->

											<!--<option value="PHP">Philippines Pesos – PHP</option>-->
											<!--<option value="XPT">Platinum Ounces – XPT</option>-->
											<!--<option value="PLN">Poland Zlotych – PLN</option>-->
											<!--<option value="PTE">Portugal Escudos – PTE</option>-->
											<!--<option value="QAR">Qatar Riyals – QAR</option>-->
											<!--<option value="RON">Romania New Lei – RON</option>-->

											<!--<option value="ROL">Romania Lei – ROL</option>-->
											<!--<option value="RUB">Russia Rubles – RUB</option>-->
											<!--<option value="SAR">Saudi Arabia Riyals – SAR-->
											<!--</option>-->
											<!--<option value="XAG">Silver Ounces – XAG</option>-->
											<!--<option value="SGD">Singapore Dollars – SGD</option>-->
											<!--<option value="SKK">Slovakia Koruny – SKK</option>-->

											<!--<option value="SIT">Slovenia Tolars – SIT</option>-->
											<!--<option value="ZAR">South Africa Rand – ZAR</option>-->
											<!--<option value="KRW">South Korea Won – KRW</option>-->
											<!--<option value="ESP">Spain Pesetas – ESP</option>-->

											<!--<option value="SDD">Sudan Dinars – SDD</option>-->
											<!--<option value="SEK">Sweden Kronor – SEK</option>-->
											<!--<option value="CHF">Switzerland Francs – CHF-->
											<!--</option>-->
											<!--<option value="TWD">Taiwan New Dollars – TWD-->
											<!--</option>-->
											<!--<option value="THB">Thailand Baht – THB</option>-->
											<!--<option value="TTD">Trinidad and Tobago Dollars –-->
											<!--	TTD</option>-->

											<!--<option value="TND">Tunisia Dinars – TND</option>-->
											<!--<option value="TRY">Turkey New Lira – TRY</option>-->
											<!--<option value="AED">United Arab Emirates Dirhams –-->
											<!--	AED</option>-->
											<!--<option value="GBP">United Kingdom Pounds – GBP-->
											<!--</option>-->
											<!--<option value="USD">United States Dollars – USD-->
											<!--</option>-->
											<!--<option value="VEB">Venezuela Bolivares – VEB-->
											<!--</option>-->

											<!--<option value="VND">Vietnam Dong – VND</option>-->
											<!--<option value="ZMK">Zambia Kwacha – ZMK</option>-->
										</select>
										<!-- <div class="nice-select wide required" tabindex="0"><span class="current">America (United States) Dollars
												– USD</span><ul class="list"><li data-value="1" class="option selected">America (United States) Dollars
												– USD</li></ul></div> -->
									</div>
								</div>
								<div class="form-group">
									<input type="text" name="nok" class="form-control required" placeholder="Next of Kin">
								</div>
								<div class="form-group">
									<div class="hideShowPassword-wrapper" style="position: relative; display: block; vertical-align: baseline; margin: 0px;"><input class="form-control required hideShowPassword-field" type="password" id="password1" name="password" placeholder="Password" onchange="getVals(this, 'password');" style="margin: 0px; padding-right: 51px;"><button type="button" role="button" aria-label="Show Password" title="Show Password" tabindex="0" class="my-toggle hideShowPassword-toggle-show" style="position: absolute; right: 0px; top: 50%; margin-top: -15px; display: none;" aria-pressed="false">Show</button></div>
								</div>
								<div class="form-group">
									<div class="hideShowPassword-wrapper" style="position: relative; display: block; vertical-align: baseline; margin: 0px;"><input class="form-control required hideShowPassword-field" type="password" id="password2" name="confirm-password" placeholder="Confirm Password" style="margin: 0px; padding-right: 51px;"><button type="button" role="button" aria-label="Show Password" title="Show Password" tabindex="0" class="my-toggle hideShowPassword-toggle-show" style="position: absolute; right: 0px; top: 50%; margin-top: -15px; display: none;" aria-pressed="false">Show</button></div>
								</div>
								<div id="pass-info" class="clearfix"></div>
								<div class="form-group add_top_30">
									<label>Upload Passport<br><small>(Files accepted: jpg, jpeg, png)</small></label>
									<div class="fileupload">
									    
										<input type="file" name="fileToUpload" accept=".jpg,.jpeg,.png," onchange="getVals(this, 'fileupload');">
									</div>
								</div>
								<!--<div class="form-group" class="clearfix">-->
								<!--										<label for="random">Verification Code: <b style="color: #e81616;">22755</b></label>-->
								<!--	<input name="random1" hidden type="number" value="22755" required>-->
								<!--	<input class="form-control required" name="random2" type="number" placeholder="Enter verification code">-->
								<!--</div>-->
							</div>
						</div>
						<!-- /middle-wizard -->

						<div id="bottom-wizard">
							<button type="button" name="backward" class="backward" disabled="disabled">Prev</button>
							<button type="button" name="forward" class="forward">Next</button>
							<button type="submit" name="process" class="submit" disabled="disabled">Complete Registration</button>
						</div>
						<!-- /bottom-wizard -->
					</form>
				</div>
				<!-- /Wizard container -->
			</div>
			<!-- /content-right-->
		</div>
		<!-- /row-->
	</div>
	<!-- /container-fluid -->

	<div class="modal fade" id="terms-txt" tabindex="-1" role="dialog" aria-labelledby=" termsLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="termsLabel">User Terms and Conditions</h4>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<p>Before you can start using our online service you must agree to 
						be bound by the conditions below. You must read the conditions before 
						you decide whether to accept them. If you agree to be bound by these 
						conditions, please click the I accept button below. If you click on the
						Decline button, you will not be able to continue your registration
						 for our online services. We strongly recommend that you print a copy of
						these conditions for your reference.
					</p>

					<h6>1. DEFINITIONS.</h6>
					In these conditions the following words have the following meanings.
					<br><br>
					<h6>ACCOUNT:</h6> Any account which you hold and access via our online service.<br><br>

					<h6>ADDITIONAL SECURITY DETAILS:</h6> The additional information you give us to
					help us identify you including the additional security question you
					provide yourself.<br><br>

					<h6>IDENTITY DETAILS:</h6> The access code we may provide you with.
					<br><br>
					<?=$sitetitle?> ACCOUNT NUMBER, PASSWORD and ACCOUNT PIN you choose to identify
					yourself when you use our online service.<br><br>


					YOU, YOUR and YOURSELF refer to the person who has entered into this
					agreement with us.<br><br>

					<h6>2. USING THE ONLINE SERVICE.</h6>

					a. These conditions apply to your use of our online service and in 
					relation to any accounts. They explain the relationship between you and
					us in relation to our online service. You should read these 
					conditions carefully to understand how these services work and your and 
					our rights and duties under them.<br><br>
					If there is a conflict between these conditions and your account 
					conditions, these conditions will apply. This means
					that, when you use our online service both sets of conditions will 
					apply unless they contradict each other in which case, the relevant 
					condition in these conditions apply.<br><br>

					b. If any of your accounts is a joint account, these conditions 
						apply to all of you together and any of you separately. If more than one
						 of you uses our online service you must each choose your own username, 
						password and additional security details.<br><br>

					c. By registering to use our online service, you accept these 
					conditions and agree that we may communicate with you by e-mail or 
					through our website.<br><br>

					d. When you use our online service you must follow the instructions
					 we give you from time to time. You are responsible for ensuring that 
					your computer, software and other equipment are capable of being used 
					with our online service.<br><br>

					e. Our online sites are secure. Disconnection from the Internet or 
					leaving these sites will not automatically log you off. You must always
					use the log off facility when you are finished and never leave your
					 machine unattended while you are logged in. <br><br>As a security measure, if
					you have not used the sites for more than a specified period of time we will ask you to log in again.<br><br>

					<h6>3. WHAT RULES APPLY TO SECURITY?</h6>

					a. As part of the registration for our online service you must 
					provide us with identity details before we will allow you to use the 
					services for the first time. <br><br>You must enter your identity details immediately after signing in, so we can identify you.<br><br>

					b. Every time you use our online service you must give us your 
					username, your password and the answer to an additional security 
					question.<br><br>

					c. You can change your username or password online by following the instructions on the screen.<br><br>

					d. For administration or security reasons, we can require you to 
					choose a new username or change your password before you use (or carry 
					on using) our online service.<br><br>

					e. You must not write down, store (whether encrypted or otherwise) 
					on your computer or let anyone else know your password, identity details
					 or additional security details, and the fact that they are for use 
					with your accounts.<br><br>

					f. If you think that someone else knows your password or any of 
					your additional security details or has used any of them to use our 
					online service, you must do the following:<br><br>

					For your password, change it online as soon as possible. If you 
					have difficulty changing your password, you must contact support us 
					immediately. You need to provide your username only to change your 
					password.<br><br>

					For your additional security details, you will need to contact 
					support us immediately to change your additional security details.<br><br>

					g. We may give the police or any prosecuting authority any 
					information they need if we think it will help them find out if someone 
					else is using your username, password or any of your additional security 
					details.<br><br>

					h. We may also keep any e-mails sent to or from us. We do this to check what was written and also to help train our staff.<br><br>

					i. If we think that:<br>

					- someone else is trying to use our service for your accounts;<br><br>

					- the wrong username, password or any of your additional security
					details have has been used for your account;<br><br>

					- you or someone else is using our online service illegally;<br><br>

					- you are not keeping to these conditions or the conditions of any of
					your accounts; or<br><br>

					- your username, password or any of your additional security details
					might be known or used by someone else,<br><br>

					we can stop you (or someone else) using our online service. We will tell you as soon as possible if we do this.<br><br>

					j. We may require you to provide one or more of the additional 
					security details and/or enter your password again before we accept 
					instructions about your account.<br><br>

					k. You must not tell anyone your password or additional security 
						details. You can give the Helpdesk your username if you need help to
					change your password or need to report that someone else knows your
					 password, username or additional security details.<br><br>

					l. For your protection, we occasionally check requests to move or 
						transfer money. Therefore, some transactions may be subject to a delay
					of up to 24 hours whilst these checks are carried out.<br><br>

					<h6>4. WHAT IS THE EXTENT OF YOUR LIABILITY?</h6>

					a. If you are a victim of online fraud, we guarantee that you wont 
						lose any money on your accounts and will always be reimbursed in full.<br><br>

					b. Unless you are a victim of fraud you are responsible for all 
						instructions and other information sent using your username, password or
						additional security details.<br><br>

					c. You will not be held responsible for any instructions or 
						information sent after you have told us that someone knows your password
						 or additional security details and has used any of them to access our 
							online service.<br><br>

					d. <?=$sitetitle?> do not accept responsibility for any loss you or 
						anybody else may suffer because any instructions or information you sent
						 us are sent in error, fail to reach us or are distorted unless you have been the 
						victim of fraud.<br><br>

					e. <?=$sitetitle?> do not accept responsibility for any loss you or 
						anybody else may suffer because any instructions or information we send 
						you fail to reach you or are distorted unless you have been the victim of fraud.<br><br>

					<h6> HOW WE CAN CHANGE THESE CONDITIONS</h6>

					a. <?=$sitetitle?> change these conditions for any reason by giving you written notice or publishing the change on our website.<br><br>

					b. We may send all written notices to you at the last e-mail 
					address you gave us. You must let us know immediately if you change your
					 e-mail address (you can do so online), to make sure that we have your 
					current e-mail address at all times.<br><br>

					<h6>6. GENERAL</h6>

					<?=$sitetitle?> service is available to you if you are 18 years of age and above.<p></p>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn_1" data-bs-dismiss="modal">Close</button>
				</div>
			</div>
			<!-- /.modal-content -->
		</div>
		<!-- /.modal-dialog -->
	</div>

	<!-- COMMON SCRIPTS -->
	<script src="scripts/jquery-3.5.1.min.js"></script>
	<script src="scripts/common_scripts.min.js"></script>
	<script src="scripts/velocity.min.js"></script>
	<script src="scripts/functions.js"></script>
	<script src="scripts/pw_strenght.js"></script>
	<script src="scripts/file-validator.js"></script>

	 <!--Wizard script -->
	<script src="scripts/survey_func.js"></script>


