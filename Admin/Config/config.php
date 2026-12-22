<?php
if (session_status() === PHP_SESSION_NONE) session_start();
define('ADMIN_AUTH_CODE', 'CMS-ADMIN-2026');
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function requireAdmin() {
    if (($_SESSION['role'] ?? '') !== 'admin' || empty($_SESSION['logged_in']) || empty($_SESSION['admin_id'])) {
        header('Location: AdminLogin.php'); exit();
    }
}
function setFlash($message, $type='success') { $_SESSION['admin_flash']=['message'=>$message,'type'=>$type]; }
function showFlash() {
    if (!empty($_SESSION['admin_flash'])) {
        $f=$_SESSION['admin_flash']; echo '<p class="flash '.e($f['type']).'">'.e($f['message']).'</p>'; unset($_SESSION['admin_flash']);
    }
}
function csrfToken() {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token']=bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verifyCsrf() {
    if ($_SERVER['REQUEST_METHOD']==='POST' && (empty($_SESSION['csrf_token']) || !isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', (string)$_POST['csrf_token']))) {
        http_response_code(403); exit('Invalid request token. Please go back and try again.');
    }
}
function captchaQuestion() {
    $a=random_int(1,9); $b=random_int(1,9); $_SESSION['captcha_answer']=$a+$b; return "$a + $b = ?";
}
function verifyCaptcha() {
    return isset($_POST['captcha']) && isset($_SESSION['captcha_answer']) && (int)$_POST['captcha']===(int)$_SESSION['captcha_answer'];
}
