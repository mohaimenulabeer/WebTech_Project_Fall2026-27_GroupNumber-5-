<?php
if (!defined("PATIENT_PAGE")) { http_response_code(403); exit; }
$page = 'login';
require_once __DIR__ . "/Common.php";
$Remember = isset($_COOKIE['remember_patient_email']) && is_string($_COOKIE['remember_patient_email']);
$old = ['email'=>$Remember ? $_COOKIE['remember_patient_email'] : ''];
if ($isPost) {
    $old = ['email'=>input('email')];
    $Remember = isset($_POST['remember']);
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[]='Enter a valid email address.';
    if (secret('password')==='') $errors[]='Password is required.';
    if (!$errors) {
        $account=$model->loginUser($old['email'], secret('password'));
        if ($account) {
            session_regenerate_id(true);
            unset($_SESSION['doctor_id'],$_SESSION['doctor_csrf'],$_SESSION['admin_id'],$_SESSION['logged_in'],$_SESSION['admin_code'],$_SESSION['username'],$_SESSION['admin_flash']);
            $_SESSION['loged_in']=true;
            $_SESSION['patient_id']=(int)$account['id'];
            $_SESSION['role']='patient';
            $_SESSION['csrf']=bin2hex(random_bytes(32));
            setcookie('remember_patient_email', $Remember ? $old['email'] : '', [
                'expires'=>time()+($Remember ? 3600 : -3600), 'path'=>'/', 'httponly'=>true,
                'samesite'=>'Lax', 'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
            ]);
            redirect('dashboard');
        }
        $errors[]='Incorrect email or password.';
    }
}
