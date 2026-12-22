<?php
if (!defined('ADMIN_PAGE') && !isset($_POST['checkUser'])) { http_response_code(403); exit(); }

require_once __DIR__ . '/../Config/config.php';
require_once __DIR__ . '/../Model/AdminModel.php';
if (isset($_POST['checkUser'])) {
    header('Content-Type: text/plain; charset=UTF-8');
    $username=strtoupper(trim($_POST['username'] ?? ''));
    if ($username==='') { echo 'Please enter an Admin ID.'; exit(); }
    echo findAdminById($username) ? 'This Admin ID is already taken.' : 'This Admin ID is available.'; exit();
}
$FullName=$OfficialEmail=$EmployeeID=$Department=$JoiningDate='';
$FullNameError=$EmailError=$PasswordError=$EmployeeIDError=$DepartmentError=$AuthCodeError=$JoiningDateError=$AgreeError=$CaptchaError=$Message='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verifyCsrf();
    $FullName=trim($_POST['full_name'] ?? ''); $OfficialEmail=trim($_POST['email'] ?? ''); $EmployeeID=strtoupper(trim($_POST['admin_id'] ?? ''));
    $Department=trim($_POST['department'] ?? ''); $JoiningDate=$_POST['joining_date'] ?? ''; $password=$_POST['password'] ?? ''; $auth=trim($_POST['auth_code'] ?? '');
    if ($FullName==='') $FullNameError='Full name is required.';
    if (!filter_var($OfficialEmail,FILTER_VALIDATE_EMAIL)) $EmailError='Enter a valid email address.';
    if (strlen($password)<8) $PasswordError='Password must contain at least 8 characters.';
    if (!preg_match('/^[A-Z0-9-]{4,20}$/',$EmployeeID)) $EmployeeIDError='Enter a valid Admin ID.';
    if ($Department==='') $DepartmentError='Please select a department.';
    if (!hash_equals(ADMIN_AUTH_CODE,$auth)) $AuthCodeError='Invalid authorization code.';
    if ($JoiningDate==='' || $JoiningDate>date('Y-m-d')) $JoiningDateError='Enter a valid joining date.';
    if (empty($_POST['agree_terms'])) $AgreeError='You must agree to the terms.';
    if (!verifyCaptcha()) $CaptchaError='Incorrect security answer.';
    if (!$FullNameError&&!$EmailError&&!$PasswordError&&!$EmployeeIDError&&!$DepartmentError&&!$AuthCodeError&&!$JoiningDateError&&!$AgreeError&&!$CaptchaError) {
        try {
            $success=createAdmin($EmployeeID,$FullName,$OfficialEmail,$password,$Department,$JoiningDate);
            setFlash('Admin account created successfully. Please log in.'); header('Location: AdminLogin.php'); exit();
        } catch (PDOException $ex) { $Message='Admin ID or email already exists.'; }
    }
}
