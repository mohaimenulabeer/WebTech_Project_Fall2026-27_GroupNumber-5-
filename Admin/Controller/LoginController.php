<?php
if (!defined('ADMIN_PAGE')) { http_response_code(403); exit(); }

require_once __DIR__ . '/../Config/config.php';
require_once __DIR__ . '/../Model/AdminModel.php';
$AdminIDError=$PasswordError=$CaptchaError=$Message='';
$AdminID='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verifyCsrf(); $AdminID=trim($_POST['admin_id'] ?? ''); $password=$_POST['password'] ?? '';
    if ($AdminID==='') $AdminIDError='Please enter your Admin ID.';
    if ($password==='') $PasswordError='Please enter your password.';
    if (!verifyCaptcha()) $CaptchaError='Incorrect security answer. Please try again.';
    if (!$AdminIDError && !$PasswordError && !$CaptchaError) {
        $admin=findAdminById($AdminID);
        if ($admin && password_verify($password,$admin['password_hash']) && $admin['status']==='Active') {
            session_regenerate_id(true); unset($_SESSION['patient_id'],$_SESSION['loged_in'],$_SESSION['doctor_id'],$_SESSION['doctor_csrf'],$_SESSION['flash'],$_SESSION['admin_flash']); $_SESSION['role']='admin'; $_SESSION['logged_in']=true; $_SESSION['admin_id']=$admin['id']; $_SESSION['username']=$admin['full_name']; $_SESSION['admin_code']=$admin['admin_id'];
            if (!empty($_POST['remember'])) $_SESSION['remember_admin_id']=$admin['admin_id']; else unset($_SESSION['remember_admin_id']);
            header('Location: Dashboard.php'); exit();
        }
        $Message='Invalid Admin ID or password, or account is inactive.';
    }
}
