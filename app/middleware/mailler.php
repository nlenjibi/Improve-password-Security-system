<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// require_once __DIR__ . '/../../vendor/autoload.php';
class MailService {
    private static $mailer = null;

    public static function getMailer() {
        if (self::$mailer === null) {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'projects.moderntech@gmail.com';
            $mail->Password   = 'gehxbgsgixorrhly'; // Gmail app password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->setFrom('projects.moderntech@gmail.com', 'CKT-UTAS MIS');
            $mail->isHTML(true);

            $mail->SMTPKeepAlive = true;
            self::$mailer = $mail;
        }
        return self::$mailer;
    }
}

// usage anywhere:


function send_verification_email($to, $subject, $body)
{
    $mail = MailService::getMailer();
    try {
        $mail->clearAddresses();
        $mail->addAddress($to);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->send();
        return ['message' => 'Email sent successfully', 'status' => 'success', 'success' => true];
    } catch (Exception $e) {
        return ['message' => "Mailer Error: {$mail->ErrorInfo}", 'status' => 'error', 'success' => false];
    }
}

