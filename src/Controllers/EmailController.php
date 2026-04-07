<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/constants.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class EmailController {
    public function sendEmail($to, $subject, $body) {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = EMAIL;
            $mail->Password = PASSWORD;
            $mail->SMTPSecure = 'ssl';
            $mail->Port = 465;

            $mail->setFrom(EMAIL, 'Food Ordering System');
            $mail->addAddress($to);

            $mail->CharSet = 'UTF-8';
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;

            return $mail->send();
        } catch (Exception $e) {
            error_log("Mailer Error: " . $mail->ErrorInfo);
            return false;
        }
    }

    public function sendVerificationEmail($userEmail, $token, $rolePath = 'index.php') {
        $subject = 'Xác thực tài khoản - Food Ordering System';
        $link = "http://localhost/Online-Food-Ordering-System/php/{$rolePath}?token=" . $token;
        
        $body = "
        <html>
        <body style='font-family: sans-serif;'>
            <h2>Chào mừng bạn!</h2>
            <p>Vui lòng nhấn vào nút bên dưới để xác thực địa chỉ email.</p>
            <a href='{$link}' style='display: inline-block; padding: 10px 20px; background: #6366f1; color: white; text-decoration: none; border-radius: 5px;'>Xác Thực Email</a>
        </body>
        </html>";

        return $this->sendEmail($userEmail, $subject, $body);
    }

    public function sendPasswordResetLink($userEmail, $token, $rolePath = 'index.php') {
        $subject = 'Đặt lại mật khẩu - Food Ordering System';
        $link = "http://localhost/Online-Food-Ordering-System/php/{$rolePath}?password-token=" . $token;
        
        $body = "
        <html>
        <body style='font-family: sans-serif;'>
            <h2>Đặt lại mật khẩu</h2>
            <p>Vui lòng nhấn vào nút bên dưới để tiếp tục thay đổi mật khẩu.</p>
            <a href='{$link}' style='display: inline-block; padding: 10px 20px; background: #ef4444; color: white; text-decoration: none; border-radius: 5px;'>Đặt Lại Mật Khẩu</a>
        </body>
        </html>";

        return $this->sendEmail($userEmail, $subject, $body);
    }
}
?>
