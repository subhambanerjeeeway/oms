<?php
// Load PHPMailer classes
require 'class.phpmailer.php';
require 'class.smtp.php';

// Create a new PHPMailer instance
$mail = new PHPMailer();

// Tell PHPMailer to use SMTP
$mail->isSMTP();

// SMTP configuration
$mail->Host       = 'smtp.mailgun.org';   // e.g. smtp.gmail.com
$mail->SMTPAuth   = true;                  // Enable SMTP authentication
$mail->Username   = 'your@email.com';      // SMTP username
$mail->Password   = 'yourpassword';        // SMTP password
$mail->SMTPSecure = 'tls';                 // 'ssl' also works if required
$mail->Port       = 587;                   // TLS = 587, SSL = 465

// From and To
$mail->setFrom('your@email.com', 'Your Name');
$mail->addAddress('recipient@example.com', 'Recipient Name');

// Email subject & body
$mail->Subject = 'Test SMTP Email (PHP 5.6)';
$mail->isHTML(true);
$mail->Body    = '<h3>This is a test email</h3><p>Sent via <b>SMTP</b> with PHPMailer on PHP 5.6</p>';

// Send email
if ($mail->send()) {
    echo "Email sent successfully!";
} else {
    echo "Mailer Error: " . $mail->ErrorInfo;
}
?>
