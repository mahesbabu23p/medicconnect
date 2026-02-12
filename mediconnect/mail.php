<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $mail = new PHPMailer(true);

    try {

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        $mail->Username   = 'yourrealgmail@gmail.com';
        $mail->Password   = 'your_app_password_here';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('yourrealgmail@gmail.com', 'MediConnect');
        $mail->addAddress('yourrealgmail@gmail.com');

        $mail->Subject = "New Login Attempt";
        $mail->Body    = "User Email: $email";

        $mail->send();

        header("Location: success.html");
        exit();

    } catch (Exception $e) {

        header("Location: error.html");
        exit();
    }
}
?>
