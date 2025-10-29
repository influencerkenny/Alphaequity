<?php 
if((session_id()=='')||(!isset($_COOKIE['PHPSESSID']))||(!isset($_SESSION))){
    ob_start();
    session_start();
}
include_once('user/admin/conf/config.inc.php'); 

if(isset($_POST['process'])){
    $cur=clean($_POST['cur']);
    $pass1=hash_hmac('sha256', $_POST['password'], $salt);
    $pass2=hash_hmac('sha256', $_POST['confirm-password'], $salt);
    $nok=upper(clean($_POST['nok']));
    $zipcode=clean($_POST['zipcode']);
    $country=1; // Default to 1 for now since country field expects int
    $state=upper(clean($_POST['state']));
    $city=upper(clean($_POST['city']));
    $address=clean($_POST['address']);
    $gender=clean($_POST['gender']);
    $marital_status=clean($_POST['marital_status']);
    $dob=date('Y-m-d', strtotime(clean($_POST['dob'])));
    $phone=clean($_POST['phone']);
    $email=lower(clean($_POST['email']));
    $lastname=upper(clean($_POST['lastname']));
    $firstname=upper(clean($_POST['firstname']));
    $account_type=clean($_POST['account_type']);
    $logo=basename($_FILES['fileToUpload']['name']);
    $transfer_pin=md5(clean($_POST['transfer_pin']));

    $fullname=$firstname.' '.$lastname;
    $fullphone=$zipcode.$phone;
    
    // Generate unique user ID
    $userid = 'AE' . date('Y') . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);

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
                userid='$userid',
                fullname='$fullname', 
                gender='$gender', 
                marital_status='$marital_status',
                birthdate='$dob', 
                zipcode='$zipcode', 
                phone='$phone', 
                full_phone='$fullphone', 
                email='$email', 
                country='$country', 
                state='$state', 
                city='$city', 
                contact_address='$address', 
                next_of_kin='$nok', 
                password='$pass1', 
                account_type='$account_type', 
                currency='$cur', 
                transfer_pin='$transfer_pin', 
                user_role='10', 
                passport='$fpath', 
                status='1', 
                email_verified='1', 
                created_at=NOW()
              ");

              if($sqw){
                $_SESSION['alert']='<div class="alert alert-success">
                                    <h4>Registration Successful!</h4>
                                    <p><strong>Your Account Number:</strong> '.$userid.'</p>
                                    <p>Please save this account number for future reference.</p>
                                    <p>Kindly signin with your details below.</p>
                                    </div>';
                ?>
                <script type="text/javascript">
                  window.location.href='signin.php';
                </script>
                <?php
                exit();
              }
              else{
                  $_SESSION['alert']='<div class="alert alert-danger">
                          <i class="fas fa-times-circle"></i> Registration failed! Please try again.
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
<!doctype html>
<html class="no-js" lang="zxx">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="x-ua-compatible" content="ie=edge">
      <!-- Site Title  -->
      <title><?=$sitetitle?> - Register</title>
      <!-- Sites meta Data -->
      <meta name="author" content="<?=$sitetitle?>">
      <meta name="description" content="<?=$sitetitle?> - HTML Website Template for companies and private individuals that Banking and Finance business.">
      <meta name="keywords" content="<?=$sitetitle?> - HTML Website Template for companies and private individuals that Banking and Finance business.">
      <meta name="robots" content="INDEX,FOLLOW">
      <!-- Mobile Specific Metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <!-- Favicon -->
      <link rel="shortcut icon" href="assets/img/favicons/favicon.png">
      <!-- ===============>> Google Fonts <<================= -->
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
      <!-- ===============>> All Css Files <<================= -->
      <!-- Bootstrap -->
      <link rel="stylesheet" href="assets/css/bootstrap.min.css">
      <!-- Fontawesome Icon -->
      <link rel="stylesheet" href="assets/css/font-awesome-pro.css">
      <!-- Magnific Popup -->
      <link rel="stylesheet" href="assets/css/magnific-popup.min.css">
      <!-- Slick Slider -->
      <link rel="stylesheet" href="assets/css/slick.min.css">
      <!-- Theme Custom CSS -->
      <link rel="stylesheet" href="assets/css/style.css">
      
      <style>
        .form-step {
            display: none;
        }
        .form-step.active {
            display: block;
        }
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }
        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e5e7eb;
            color: #6b7280;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 15px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .step.active {
            background: var(--theme-color);
            color: white;
        }
        .step.completed {
            background: #10b981;
            color: white;
        }
        .step-line {
            width: 50px;
            height: 2px;
            background: #e5e7eb;
            margin-top: 19px;
        }
        .step-line.completed {
            background: #10b981;
        }
      </style>
   </head>
   <body>
      <!-- ===============>> Account section start here <<================= -->
      <div class="account-pages my-5 pt-sm-5">
         <div class="container">
            <div class="row justify-content-center">
               <div class="col-md-10 col-lg-8 col-xl-7">
                  <div class="card overflow-hidden">
                     <div class="bg-tetiary">
                        <div class="row">
                           <div class="col-7">
                              <div class="text-primary p-4">
                                 <h5 class="text-title2 fs-md mb-2 fw-bold">Free Register !</h5>
                                 <p class="mb-3 cu-tl text-title2">Get your free <?=$sitetitle?> account now..</p>
                              </div>
                           </div>
                           <div class="col-5 align-self-end">
                              <img src="assets/img/auth/profile-img.png" alt="" class="img-fluid">
                           </div>
                        </div>
                     </div>
                     <div class="card-body bg-gradient1 pt-0">
                        <div class="auth-logo">
                           <a href="index.php" class="auth-logo-dark">
                              <div class="avatar-md profile-user-wid mb-4">
                                 <span class="avater-title rounded-circle bg-light">
                                 <img src="assets/img/auth/Cauldron-logo.png" alt="" class="rounded-circle" height="34">
                                 </span>
                              </div>
                           </a>
                        </div>
                        
                        <div class="step-indicator">
                           <div class="step active" id="step1-indicator">1</div>
                           <div class="step-line" id="line1"></div>
                           <div class="step" id="step2-indicator">2</div>
                           <div class="step-line" id="line2"></div>
                           <div class="step" id="step3-indicator">3</div>
                        </div>
                        
                        <div class="p-2">
                           <?php if(isset($_SESSION['alert'])){
                               echo $_SESSION['alert']; 
                               unset($_SESSION['alert']);
                           }?>
                           
                           <form class="form-horizontal" method="POST" enctype="multipart/form-data" id="registrationForm">
                              <!-- Step 1: Personal Information -->
                              <div class="form-step active" id="step1">
                                 <h6 class="text-center mb-4">Personal Information</h6>
                                 
                                 <div class="row">
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label for="marital_status" class="form-label">Marital Status</label>
                                          <select class="form-control" name="marital_status" required>
                                             <option value="1">Single</option>
                                             <option value="2">Married</option>
                                             <option value="3">Divorced</option>
                                             <option value="4">Widowed</option>
                                          </select>
                                       </div>
                                    </div>
                                 </div>
                                 
                                 <div class="row">
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label for="firstname" class="form-label">First Name</label>
                                          <input type="text" class="form-control" name="firstname" placeholder="Enter first name" required>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label for="lastname" class="form-label">Last Name</label>
                                          <input type="text" class="form-control" name="lastname" placeholder="Enter last name" required>
                                       </div>
                                    </div>
                                 </div>
                                 
                                 <div class="row">
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label for="email" class="form-label">Email Address</label>
                                          <input type="email" class="form-control" name="email" placeholder="your_name@company.com" required>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label for="phone" class="form-label">Phone Number</label>
                                          <input type="tel" class="form-control" name="phone" placeholder="Enter phone number" required>
                                       </div>
                                    </div>
                                 </div>
                                 
                                 <div class="row">
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label for="dob" class="form-label">Date of Birth</label>
                                          <input type="date" class="form-control" name="dob" required>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label class="form-label">Gender</label>
                                          <div class="d-flex gap-3">
                                             <div class="form-check">
                                                <input class="form-check-input" type="radio" name="gender" value="1" id="male" required>
                                                <label class="form-check-label" for="male">Male</label>
                                             </div>
                                             <div class="form-check">
                                                <input class="form-check-input" type="radio" name="gender" value="2" id="female" required>
                                                <label class="form-check-label" for="female">Female</label>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                                 
                                 <div class="text-center mt-4">
                                    <button type="button" class="btn bg-theme fw-bold cu-btn" onclick="goToStep(2)">Next Step</button>
                                 </div>
                              </div>
                              
                              <!-- Step 2: Address Information -->
                              <div class="form-step" id="step2">
                                 <h6 class="text-center mb-4">Address Information</h6>
                                 
                                 <div class="mb-3">
                                    <label for="address" class="form-label">Address</label>
                                    <input type="text" class="form-control" name="address" placeholder="Enter your full address" required>
                                 </div>
                                 
                                 <div class="row">
                                    <div class="col-md-4">
                                       <div class="mb-3">
                                          <label for="city" class="form-label">City</label>
                                          <input type="text" class="form-control" name="city" placeholder="Enter city" required>
                                       </div>
                                    </div>
                                    <div class="col-md-4">
                                       <div class="mb-3">
                                          <label for="state" class="form-label">State</label>
                                          <input type="text" class="form-control" name="state" placeholder="Enter state" required>
                                       </div>
                                    </div>
                                    <div class="col-md-4">
                                       <div class="mb-3">
                                          <label for="zipcode" class="form-label">Zip Code</label>
                                          <input type="text" class="form-control" name="zipcode" placeholder="Enter zip code" required>
                                       </div>
                                    </div>
                                 </div>
                                 
                                 <div class="mb-3">
                                    <label for="country" class="form-label">Country</label>
                                    <select class="form-control" name="country" required>
                                       <option value="">Select Country</option>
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
                                 
                                 <div class="text-center mt-4">
                                    <button type="button" class="btn btn-secondary me-2" onclick="goToStep(1)">Previous</button>
                                    <button type="button" class="btn bg-theme fw-bold cu-btn" onclick="goToStep(3)">Next Step</button>
                                 </div>
                              </div>
                              
                              <!-- Step 3: Account Details -->
                              <div class="form-step" id="step3">
                                 <h6 class="text-center mb-4">Account Details</h6>
                                 
                                 <div class="row">
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label for="account_type" class="form-label">Account Type</label>
                                          <select class="form-control" name="account_type" required>
                                             <option value="1">Personal Account</option>
                                             <option value="2">Business Account</option>
                                             <option value="3">Savings Account</option>
                                             <option value="4">Checking Account</option>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label for="cur" class="form-label">Currency</label>
                                          <select class="form-control" name="cur" required>
                                             <option value="">Select Currency</option>
                                             <option value="1">USD - US Dollar</option>
                                             <option value="2">EUR - Euro</option>
                                             <option value="3">GBP - British Pound</option>
                                             <option value="4">JPY - Japanese Yen</option>
                                             <option value="5">AUD - Australian Dollar</option>
                                             <option value="6">CAD - Canadian Dollar</option>
                                             <option value="7">CHF - Swiss Franc</option>
                                             <option value="8">CNY - Chinese Yuan</option>
                                             <option value="9">SEK - Swedish Krona</option>
                                             <option value="10">NZD - New Zealand Dollar</option>
                                             <option value="11">MXN - Mexican Peso</option>
                                             <option value="12">SGD - Singapore Dollar</option>
                                             <option value="13">HKD - Hong Kong Dollar</option>
                                             <option value="14">NOK - Norwegian Krone</option>
                                             <option value="15">TRY - Turkish Lira</option>
                                             <option value="16">RUB - Russian Ruble</option>
                                             <option value="17">INR - Indian Rupee</option>
                                             <option value="18">BRL - Brazilian Real</option>
                                             <option value="19">ZAR - South African Rand</option>
                                             <option value="20">KRW - South Korean Won</option>
                                             <option value="21">PLN - Polish Zloty</option>
                                             <option value="22">TWD - Taiwan Dollar</option>
                                             <option value="23">THB - Thai Baht</option>
                                             <option value="24">DKK - Danish Krone</option>
                                             <option value="25">CZK - Czech Koruna</option>
                                             <option value="26">HUF - Hungarian Forint</option>
                                             <option value="27">ILS - Israeli Shekel</option>
                                             <option value="28">CLP - Chilean Peso</option>
                                             <option value="29">PHP - Philippine Peso</option>
                                             <option value="30">AED - UAE Dirham</option>
                                             <option value="31">COP - Colombian Peso</option>
                                             <option value="32">SAR - Saudi Riyal</option>
                                             <option value="33">MYR - Malaysian Ringgit</option>
                                             <option value="34">RON - Romanian Leu</option>
                                             <option value="35">BGN - Bulgarian Lev</option>
                                             <option value="36">HRK - Croatian Kuna</option>
                                             <option value="37">ISK - Icelandic Krona</option>
                                             <option value="38">UAH - Ukrainian Hryvnia</option>
                                             <option value="39">LTL - Lithuanian Litas</option>
                                             <option value="40">LVL - Latvian Lats</option>
                                             <option value="41">EEK - Estonian Kroon</option>
                                             <option value="42">SKK - Slovak Koruna</option>
                                             <option value="43">SIT - Slovenian Tolar</option>
                                             <option value="44">MTL - Maltese Lira</option>
                                             <option value="45">CYP - Cypriot Pound</option>
                                             <option value="46">NGN - Nigerian Naira</option>
                                             <option value="47">GHS - Ghanaian Cedi</option>
                                             <option value="48">KES - Kenyan Shilling</option>
                                             <option value="49">UGX - Ugandan Shilling</option>
                                             <option value="50">TZS - Tanzanian Shilling</option>
                                             <option value="51">ETB - Ethiopian Birr</option>
                                             <option value="52">MAD - Moroccan Dirham</option>
                                             <option value="53">TND - Tunisian Dinar</option>
                                             <option value="54">DZD - Algerian Dinar</option>
                                             <option value="55">EGP - Egyptian Pound</option>
                                             <option value="56">LYD - Libyan Dinar</option>
                                             <option value="57">SDG - Sudanese Pound</option>
                                             <option value="58">SOS - Somali Shilling</option>
                                             <option value="59">DJF - Djiboutian Franc</option>
                                             <option value="60">KMF - Comorian Franc</option>
                                             <option value="61">MUR - Mauritian Rupee</option>
                                             <option value="62">SCR - Seychellois Rupee</option>
                                             <option value="63">MVR - Maldivian Rufiyaa</option>
                                             <option value="64">BIF - Burundian Franc</option>
                                             <option value="65">RWF - Rwandan Franc</option>
                                             <option value="66">MWK - Malawian Kwacha</option>
                                             <option value="67">ZMW - Zambian Kwacha</option>
                                             <option value="68">BWP - Botswanan Pula</option>
                                             <option value="69">SZL - Swazi Lilangeni</option>
                                             <option value="70">LSL - Lesotho Loti</option>
                                             <option value="71">NAD - Namibian Dollar</option>
                                             <option value="72">AOA - Angolan Kwanza</option>
                                             <option value="73">MZN - Mozambican Metical</option>
                                             <option value="74">MGA - Malagasy Ariary</option>
                                             <option value="75">CDF - Congolese Franc</option>
                                             <option value="76">XAF - Central African CFA Franc</option>
                                             <option value="77">XOF - West African CFA Franc</option>
                                             <option value="78">XPF - CFP Franc</option>
                                          </select>
                                       </div>
                                    </div>
                                 </div>
                                 
                                 <div class="mb-3">
                                    <label for="nok" class="form-label">Next of Kin</label>
                                    <input type="text" class="form-control" name="nok" placeholder="Enter next of kin name" required>
                                 </div>
                                 
                                 <div class="mb-3">
                                    <label for="transfer_pin" class="form-label">Transfer Pin</label>
                                    <input type="number" class="form-control" name="transfer_pin" placeholder="Enter 4-digit transfer pin" maxlength="4" pattern="[0-9]{4}" required>
                                    <small class="text-muted">Enter a 4-digit code for transfers and transactions</small>
                                 </div>
                                 
                                 <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <div class="input-group auth-pass-inputgroup">
                                       <input type="password" class="form-control" name="password" placeholder="Enter password" required>
                                    </div>
                                 </div>
                                 
                                 <div class="mb-3">
                                    <label for="confirm-password" class="form-label">Confirm Password</label>
                                    <div class="input-group auth-pass-inputgroup">
                                       <input type="password" class="form-control" name="confirm-password" placeholder="Re-type Password" required>
                                    </div>
                                 </div>
                                 
                                 <div class="mb-3">
                                    <label class="form-label">Passport/ID Document</label>
                                    <input type="file" class="form-control" name="fileToUpload" accept=".jpg,.jpeg,.png" required>
                                    <small class="text-muted">Files accepted: jpg, jpeg, png</small>
                                 </div>
                                 
                                 <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="terms" name="ac" value="v" required>
                                    <label class="form-check-label label-cu" for="terms">
                                       I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Terms and Conditions</a>
                                    </label>
                                 </div>
                                 
                                 <div class="text-center mt-4">
                                    <button type="button" class="btn btn-secondary me-2" onclick="goToStep(2)">Previous</button>
                                    <button type="submit" name="process" class="btn bg-theme fw-bold cu-btn">Create Account</button>
                                 </div>
                              </div>
                           </form>
                        </div>
                     </div>
                  </div>
                  <div class="mt-5 text-center">
                     <div>
                        <p>Already have an account ? <a href="signin.php" class="fw-medium text-theme"> Login now </a> </p>
                        <!-- <p>
                           © <script>document.write(new Date().getFullYear())</script> <?=$sitetitle?>. Made with <i class="fa fa-heart text-danger"></i> by WublexDesign
                        </p> -->
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      
      <!-- Terms Modal -->
      <div class="modal fade" id="termsModal" tabindex="-1">
         <div class="modal-dialog modal-lg">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title">Terms and Conditions</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
               </div>
               <div class="modal-body">
                  <p>By creating an account with <?=$sitetitle?>, you agree to our terms and conditions. Please read them carefully before proceeding.</p>
                  <p>Your account information will be kept secure and confidential. We use industry-standard encryption to protect your data.</p>
                  <p>You are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account.</p>
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
               </div>
            </div>
         </div>
      </div>
      
      <!-- ===============>> Account section end here <<================= -->
      <!-- ===============>>  scrollToTop start here <<================= -->
      <div class="scroll-top show">
         <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 250.424;"></path>
         </svg>
      </div>
      <!-- ===============>> scrollToTop end here <<================= -->
      <!-- ===============>> All Js Files <<================= -->
      <!-- Jquery -->
      <script src="assets/js/vendor/jquery-3.6.0.min.js"></script>
      <!-- Slick Slider -->
      <script src="assets/js/slick.min.js"></script>
      <!-- Bootstrap -->
      <script src="assets/js/bootstrap.min.js"></script>
      <!-- Magnific Popup -->
      <script src="assets/js/jquery.magnific-popup.min.js"></script>
      <!-- Counter Up -->
      <script src="assets/js/jquery.counterup.min.js"></script>
      <!-- Range Slider -->
      <script src="assets/js/jquery-ui.min.js"></script>
      <!-- Detect Images -->
      <script src="assets/js/imagesloaded.pkgd.min.js"></script>
      <!-- tilt image -->
      <script src="assets/js/tilt.min.js"></script>
      <!-- Circle Progress -->
      <script src="assets/js/circle-progress.js"></script>
      <!-- Main Js File -->
      <script src="assets/js/main.js"></script>
      
      <script>
         function goToStep(step) {
            // Hide all steps
            document.querySelectorAll('.form-step').forEach(s => s.classList.remove('active'));
            
            // Show current step
            document.getElementById('step' + step).classList.add('active');
            
            // Update indicators
            document.querySelectorAll('.step').forEach(s => s.classList.remove('active', 'completed'));
            document.querySelectorAll('.step-line').forEach(l => l.classList.remove('completed'));
            
            if (step === 1) {
               document.getElementById('step1-indicator').classList.add('active');
            } else if (step === 2) {
               document.getElementById('step1-indicator').classList.add('completed');
               document.getElementById('step2-indicator').classList.add('active');
               document.getElementById('line1').classList.add('completed');
            } else if (step === 3) {
               document.getElementById('step1-indicator').classList.add('completed');
               document.getElementById('step2-indicator').classList.add('completed');
               document.getElementById('step3-indicator').classList.add('active');
               document.getElementById('line1').classList.add('completed');
               document.getElementById('line2').classList.add('completed');
            }
         }
         
         // Form validation
         document.getElementById('registrationForm').addEventListener('submit', function(e) {
            const password = document.querySelector('input[name="password"]').value;
            const confirmPassword = document.querySelector('input[name="confirm-password"]').value;
            
            if (password !== confirmPassword) {
               e.preventDefault();
               alert('Passwords do not match!');
               return false;
            }
         });
      </script>
   </body>
</html>