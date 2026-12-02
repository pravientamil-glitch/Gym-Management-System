<?php
session_start();
header('Content-Type: application/json');
require 'db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$email = trim($_POST['email'] ?? '');
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    // If you open directly, show helpful message
    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        echo json_encode(['status'=>'info','message'=>'Open login.php first. This file needs POST email.']);
    } else {
        echo json_encode(['status'=>'error','message'=>'Invalid email']);
    }
    exit;
}

$otp = rand(100000, 999999);
$_SESSION['otp_code'] = $otp;
$_SESSION['otp_email'] = $email;
file_put_contents('otp_backup.txt', $otp);

$expiry = date('Y-m-d H:i:s', strtotime('+5 minutes'));
$stmt = $conn->prepare("INSERT INTO users (email, otp_code, otp_expiry) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE otp_code=?, otp_expiry=?");
$stmt->bind_param("sssss", $email, $otp, $expiry, $otp, $expiry);
$stmt->execute();

// ===== PUT YOUR GMAIL DETAILS HERE =====
$MY_GMAIL = "pravientamil@gmail.com";
$MY_APP_PASSWORD = "adxoocrmbdnmvznj"; // <-- PUT REAL ONE

// If app password still empty, give OTP without email (so login not stuck)
if ($MY_APP_PASSWORD == "PUT_YOUR_16_LETTER_APP_PASSWORD_HERE" || empty($MY_APP_PASSWORD)) {
    file_put_contents('last_otp.txt', "Email: $email OTP: $otp");
    echo json_encode(['status'=>'success','message'=>"OTP: $otp (Email skipped - Add App Password for real email). Check last_otp.txt"]);
    exit;
}

// Real email
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = $MY_GMAIL;
    $mail->Password = str_replace(' ', '', $MY_APP_PASSWORD);
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;
    $mail->Timeout = 10;
    $mail->setFrom($MY_GMAIL, 'FitZone Gym');
    $mail->addAddress($email);
    $mail->isHTML(true);
    $mail->Subject = "FitZone OTP";
    $mail->Body = "<h1>$otp</h1><p>Valid 5 minutes</p>";
    $mail->send();
    echo json_encode(['status'=>'success','message'=>'OTP sent to '.$email.' Check inbox/spam']);
} catch (Exception $e) {
    file_put_contents('last_otp.txt', "Email: $email OTP: $otp Error: ".$e->getMessage());
    echo json_encode(['status'=>'success','message'=>"Email failed ({$e->getMessage()}) but OTP is: $otp. Use this for now. Add correct App Password"]);
}
?>