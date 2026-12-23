<?php

$name = $_POST['full_name'];
$email = $_POST['email'];
$Number = $_POST['phone'];
// $Message = $_POST['message'];


$to = "contact@signageanddesign.com";
$subject = 'Admin Notification | Signage And Design';
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= 'From: ' . $email. "\r\n";
$headers .= 'Cc: '. "\r\n";
$message = '<p>email:'. $email.'</p><p>number:'. $Number.'</p><p>username:'. $name.'</p><br>';
$result = @mail($to, $subject, $message, $headers);
echo  '<script>alert("Mail sent successfully !")</script>';
echo  '<script>window.location.href="index.php";</script>';
?>