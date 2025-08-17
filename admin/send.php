<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require('../config/autoload.php');


require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

$dao = new DataAccess();

    $info = $dao->getData('*', 'doc_table', 'docid=' . $_GET['id']);

    $docname=$info[0]['docname'];
    $rid=$info[0]['rid'];
    $pass=$info[0]['pass'];
    $email=$info[0]['email'];

    $mail= new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username ='docname949@gmail.com';//Your Gmail
    $mail->Password = 'rdlk zhxh nxiv hcvd';//Your Gmail App Password
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;

    $mail->setFrom('docname949@gmail.com');  //Your Gmail

    $mail->addAddress($email);

    $mail->isHTML(true);

    //$mail->Subject = $_POST["subject"];
    $mail->Subject = 'Your account has been created successfully';

    //$mail->Body = $_POST["message"];
    $mail->Body = 'You can login using your register Id and password given below. Register ID :'.$rid.' and Password :'.$pass.'.Use the link given below.  http://localhost/doctor_patient_portal/doctor/doctorlogin.php';

    $mail->send();

    echo
    "
    <script> alert('Sent Successfully'); 
    document.location.href = 'docsendmail.php';
    </script>
    ";



?>