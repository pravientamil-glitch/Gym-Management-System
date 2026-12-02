<?php
session_start();
header('Content-Type: application/json');
require 'db.php';
$email=$_POST['email']??''; $inputOtp=trim($_POST['otp']??'');
$sessionOtp=$_SESSION['otp_code']??'';
if(empty($sessionOtp) && file_exists('otp_backup.txt')) $sessionOtp=trim(file_get_contents('otp_backup.txt'));
if(empty($sessionOtp)){echo json_encode(['status'=>'error','message'=>'Session expired. Send OTP again']);exit;}
$stmt=$conn->prepare("SELECT otp_expiry FROM users WHERE email=? AND otp_code=?");
$stmt->bind_param("ss",$email,$sessionOtp); $stmt->execute(); $result=$stmt->get_result();
if($result->num_rows==0){echo json_encode(['status'=>'error','message'=>'Invalid OTP']);exit;}
$row=$result->fetch_assoc();
if(strtotime($row['otp_expiry']) < time()){echo json_encode(['status'=>'error','message'=>'OTP expired']);exit;}
if($inputOtp==$sessionOtp){
  $_SESSION['logged_in']=true; $_SESSION['user_email']=$email;
  echo json_encode(['status'=>'success','message'=>'Login success']);
} else {
  echo json_encode(['status'=>'error','message'=>'Wrong OTP']);
}
?>