<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . "/vendor/autoload.php";


// Get the form values
$name = $_POST["name"] ?? "";
$email = $_POST["email"] ?? "";
$message = $_POST["message"] ?? "";



// Create the email sender
$mail = new PHPMailer(true);

try {
    // Gmail SMTP settings
    $mail->isSMTP();
    $mail->Host = "smtp.gmail.com";
    $mail->SMTPAuth = true;
    $mail->Username = "heena.11012003@gmail.com";
    $mail->Password = "nkzy wrco ygge nhty";
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Email details
    $mail->setFrom("heena.11012003@gmail.com", "Website Contact Form");
    $mail->addAddress("heena.11012003@gmail.com");
    $mail->addReplyTo($email, $name);

    // Email content
    $mail->Subject = "New Contact Form Message";
    $mail->Body = "Name: $name\nEmail: $email\nMessage: $message";

    // Send the email
   // Send the email
if ($mail->send()) {
    $safeName = htmlspecialchars($name, ENT_QUOTES, "UTF-8");

    echo '
    <!DOCTYPE html>
    <html>
    <head>
        <title>Message Sent</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #f2f7f4;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                margin: 0;
            }

            .success-card {
                background: white;
                padding: 35px;
                border-radius: 12px;
                text-align: center;
                box-shadow: 0 4px 15px #0002;
            }

            .check {
                font-size: 50px;
                color: #1D1A4F;
            }

            a {
                display: inline-block;
                margin-top: 15px;
                padding: 12px 20px;
                background: #1D1A4F;
                color: white;
                text-decoration: none;
                border-radius: 6px;
            }
        </style>
    </head>
    <body>
        <div class="success-card">
            <div class="check">✓</div>
            <h2>Thank you, ' . $safeName . '!</h2>
            <p>Your message has been sent successfully.</p>
            <p>We will get back to you soon.</p>
            <a href="index.html">Back to Contact Form</a>
        </div>
    </body>
    </html>
    ';
} else {
    echo "Sorry, your message could not be sent. Please try again.";
}

} catch (Exception $e) {
    echo "Email could not be sent: " . $mail->ErrorInfo;
}