<?php
include 'user/admin/conf/config.inc.php';

// Check if form was submitted
if(isset($_POST['btnAdminSignin'])){
    $details = clean($_POST['details']);
    $password = $_POST['password'];
    
    // Validate inputs
    if(empty($details) || empty($password)){
        $_SESSION['alert'] = '<div class="alert alert-danger">Please fill in all fields.</div>';
        header('Location: admin-login.php');
        exit();
    }
    
    // Hash the password
    $hashed_password = hash_hmac('sha256', $password, $salt);
    
    // Query for admin user (user_role = 1) - using same approach as original login handler
    $sql = $cons->query("SELECT * FROM users WHERE (REPLACE(card_no, ' ', '')='$details' OR userid='$details' OR email='$details') AND password='$hashed_password' AND user_role=1 AND status != 2");
    $rowu = $sql->fetch_object();
    
    if($sql->num_rows > 0){
        // Set admin session
        $_SESSION['userid_a'] = md5($rowu->id);
        
        // Log admin activity
        $browse = $browser['name'].' Version: '.$browser['version'];
        $os = upper($browser['platform'].' OS');
        $ip = $_SERVER['REMOTE_ADDR'];
        
        if(!empty($geoplugin)){
            $city = $geoplugin['geoplugin_city'];
            $country = $geoplugin['geoplugin_countryName'];
            $countrycode = $geoplugin['geoplugin_countryCode'];
            $lat = $geoplugin['geoplugin_latitude'];
            $long = $geoplugin['geoplugin_longitude'];
        } else {
            $city = '';
            $country = '';
            $countrycode = '';
            $lat = '';
            $long = '';
        }
        
        // Insert admin login log
        $log_query = "INSERT INTO users_logs SET 
            userid='$rowu->userid',
            user_ip='$ip',
            city='$city',
            country='$country',
            country_code='$countrycode',
            latitude='$lat',
            longitude='$long',
            browser_agent='$browse',
            os='$os',
            activity_description='ADMIN SIGNED IN',
            created_at=NOW()
        ";
        $cons->query($log_query);
        
        // Update last login
        $cons->query("UPDATE users SET lastlogin = NOW() WHERE userid = '$rowu->userid'");
        
        // Redirect to admin dashboard
        header('Location: user/admin/');
        exit();
        
    } else {
        // Invalid credentials
        $_SESSION['alert'] = '<div class="alert alert-danger">Invalid admin credentials. Access denied.</div>';
        header('Location: admin-login.php');
        exit();
    }
} else {
    // No form submission
    header('Location: admin-login.php');
    exit();
}
?>
