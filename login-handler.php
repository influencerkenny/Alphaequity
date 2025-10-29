<?php
include_once('user/admin/conf/config.inc.php');

$msg = '';
$success = false;

if(isset($_POST['btnSignin'])){
    $userid = clean($_POST['details']);
    $passw = hash_hmac('sha256', $_POST['password'], $salt);

    $sql = $cons->query("SELECT * FROM users WHERE REPLACE(card_no, ' ', '')='$userid' OR userid='$userid' OR email='$userid'");
    $row = $sql->fetch_object();

    if($sql->num_rows == 0){
        $_SESSION['alert'] = '<div class="alert alert-danger">
                <i class="fas fa-times-circle"></i> User Account does NOT exists!
              </div>';
        header('Location: signin.php');
        exit();
    }
    
    // Check if this is an admin trying to login through regular form
    if((int)$row->user_role == 1){
        $_SESSION['alert'] = '<div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i> Admin accounts must use the <a href="admin-login.php" class="alert-link">Admin Portal</a> for login.
              </div>';
        header('Location: signin.php');
        exit();
    }
    else{
        if($passw === $row->password){
            if((int)$row->status === 2){ ////////validate account status
                $_SESSION['alert'] = '<div class="alert alert-danger">
                        <i class="fas fa-times-circle"></i> Your Account has been Banned! Contact Customer care for more details at: '.$contact_email.'
                      </div>';
                header('Location: signin.php');
                exit();
            }
            else{
                $success = true;

                ///////////////////USER LOGS
                $browse = $browser['name'].' Version: '.$browser['version'];
                $os = upper($browser['platform'].' OS');

                $ip = $_SERVER['REMOTE_ADDR'];

                if(!empty($geoplugin)){
                    $city = $geoplugin['geoplugin_city'];
                    $country = $geoplugin['geoplugin_countryName'];
                    $countrycode = $geoplugin['geoplugin_countryCode'];
                    $lat = $geoplugin['geoplugin_latitude'];
                    $long = $geoplugin['geoplugin_longitude'];
                }
                else{
                    $city = '';
                    $country = '';
                    $countrycode = '';
                    $lat = '';
                    $long = '';
                }

                $sqa = $cons->query("INSERT INTO users_logs SET 
                    userid='$row->userid',
                    user_ip='$ip',
                    city='$city',
                    country='$country',
                    country_code='$countrycode',
                    latitude='$lat',
                    longitude='$long',
                    browser_agent='$browse',
                    os='$os',
                    activity_description='USER SIGN IN',
                    created_at=NOW()
                ");

                ///////////LAST LOGIN
                $sqt = $cons->query("UPDATE users SET lastlogin=NOW() WHERE id='$row->id'");

                //////SEND EMAIL/SMS ALERT//////////////////////////////////////////////
                if((int)$email_note == 1){
                    ////////////send email to reciever
                    try {
                        $subject = "User Sign In | ".$sitetitle;
                        $body = '<html xmlns="http://www.w3.org/1999/xhtml">
                                    <head>
                                        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                                        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                                        <link rel="stylesheet" href="'.$link.'user/assets/css/adminlte.min.css">
                                    </head>

                                    <body>
                                    <strong><img src="'.$link.'user/assets/img/'.$darklogo.'" style="height: 50px;" alt="'.$sitetitle.'" /></strong><br />
                                    <strong><h2><u>User Sign In</u></h2></strong><br />
                                    <small style="font-size: 16px;">Hi '.sentence(explode(' ', $row->fullname)[1]).', <br><br>Your Account has been SIGNED IN successfully.<br><br>If you did NOT initiate this action, we strongly advise you to contact any of our agent/branch immediately at '.$contact_email.'.</small><br />Thank you for using <strong>'.$sitetitle.'</strong></body></html>';

                        if(!empty($row->email) && !is_null($row->email)){
                            sendMail($subject, $body, $row->email);
                        }
                    } catch (Exception $e) {
                        error_log("Email sending failed during login: " . $e->getMessage());
                        // Continue with login even if email fails
                    }
                }
                //////////////END OF EMAIL NOTIFICATION/////////////////////////////

                // Set session variables for regular users only
                $_SESSION['userid_id'] = md5($row->id);
                // Redirect regular user to user dashboard
                header('Location: user/account/');
                exit();
            }
        }
        else{
            $_SESSION['alert'] = '<div class="alert alert-danger">
                    <i class="fas fa-times-circle"></i> Incorrect Account Number or Password!
                  </div>';
            header('Location: signin.php');
            exit();
        }
    }
}
else{
    // If no form submission, redirect to signin page
    header('Location: signin.php');
    exit();
}
?>
