<?php include_once('admin/conf/config.inc.php'); 

        $cname=strip_tags(upper(clean($_POST['name'])));
        $email=strip_tags(lower(clean($_POST['email'])));
        $phone=strip_tags(clean($_POST['phone_number']));
        $subject=strip_tags(clean($_POST['msg_subject']));
        $message=strip_tags(clean($_POST['message']));

        $msg='Phone: '.$phone.'<br>Email: '.$email.'<br>'.$message;

        $emailTo       = $contact_email;

        try {
            if (sendMail($subject, $msg, $emailTo)) {
                 echo 'success';
            } else {
                echo 'Email failed to send due to technical issues. Please, try again later';
            }
        } catch(Exception $e) {
            echo $e->getMessage();
        }

?>
