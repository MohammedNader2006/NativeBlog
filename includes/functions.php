<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/mail.php';
require_once __DIR__ . '/../config/database.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly'=>true, 'samesite'=>'Lax', 'secure'=>!empty($_SERVER['HTTPS'])]);
    session_start();
}
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function redirect(string $path): never { header('Location: ' . BASE_URL . '/' . ltrim($path, '/')); exit; }
function is_logged_in(): bool { return !empty($_SESSION['user']); }
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function is_admin(): bool {
    return is_logged_in()
        && (current_user()['role'] ?? 'user') === 'admin';
}
function require_login(): void { if (!is_logged_in()) { flash('error','Please log in first.'); redirect('auth/login.php'); } }
function require_admin(): void { require_login(); if (!is_admin()) { http_response_code(403); exit('403 - Admin access required.'); } }
function flash(string $type, string $message): void { $_SESSION['flash'] = compact('type','message'); }
function get_flash(): ?array { $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void { if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); exit('Invalid request token. Refresh and try again.'); } }
function excerpt(string $text, int $length=150): string { $text = trim(strip_tags($text)); return mb_strlen($text)>$length ? mb_substr($text,0,$length).'…' : $text; }


function send_verification_email(
    string $email,
    string $name,
    string $token
): bool {

    $link = BASE_URL . '/auth/verify.php?token=' . urlencode($token);

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = MAIL_HOST;
        $mail->SMTPAuth = true;

        $mail->Username = MAIL_USERNAME;
        $mail->Password = MAIL_PASSWORD;

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = MAIL_PORT;

        $mail->CharSet = 'UTF-8';

        $mail->setFrom(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = 'Verify Your Email - Native Blog';

        $mail->Body = "
            <h2>Welcome to Native Blog, {$name}!</h2>
            <p>Please click the button below to verify your email:</p>
            <a href='{$link}'
               style='background:#2563eb;color:white;padding:12px 20px;
               text-decoration:none;border-radius:6px;'>
               Verify Email
            </a>
            <p>If you did not create this account, ignore this email.</p>
        ";

        $mail->AltBody = "Verify your email using this link: {$link}";

        $mail->send();

        return true;

    } catch (Exception $e) {
        error_log('Email sending failed: ' . $mail->ErrorInfo);
        return false;
    }
}
function set_user_session(array $user): void {
    
    $_SESSION['user'] = ['id'=>(int)$user['id'],'name'=>$user['name'],'email'=>$user['email'],'role'=>$user['role']];
}
