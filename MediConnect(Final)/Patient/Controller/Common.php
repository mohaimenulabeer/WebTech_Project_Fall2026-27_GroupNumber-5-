<?php
if (!defined("PATIENT_PAGE")) { http_response_code(403); exit; }
// Shared controller functions and session setup.
require_once __DIR__ . '/../Model/db.php';
date_default_timezone_set('Asia/Dhaka');
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
header('Cache-Control: no-store');
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function input(string $key): string { return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : ''; }
function secret(string $key): string { return is_string($_POST[$key] ?? null) ? $_POST[$key] : ''; }
function redirect(string $page): void { header('Location: ' . pageFile($page), true, 303); exit; }
function flash(string $message): void { $_SESSION['flash'] = $message; }
function validDate(string $date): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}
function patientFields(): array
{
    $p = [];
    foreach (['name','dob','gender','bloodGroup','email','phone','address','emergency'] as $key) $p[$key] = input($key);
    return $p;
}
function validatePatient(array $p): array
{
    $errors = [];
    if (strlen($p['name']) < 6 || strlen($p['name']) > 100) $errors[] = 'Name must contain 6–100 characters.';
    if (!validDate($p['dob']) || $p['dob'] > date('Y-m-d') || $p['dob'] < '1900-01-01') $errors[] = 'Enter a valid date of birth.';
    if (!in_array($p['gender'], ['Male','Female'], true)) $errors[] = 'Choose a gender.';
    if (!in_array($p['bloodGroup'], ['A+','A-','B+','B-','AB+','AB-','O+','O-'], true)) $errors[] = 'Choose a blood group.';
    if (!filter_var($p['email'], FILTER_VALIDATE_EMAIL) || strlen($p['email']) > 190) $errors[] = 'Enter a valid email address.';
    if (!preg_match('/^01[0-9]{9}$/D', $p['phone'])) $errors[] = 'Enter an 11-digit mobile number starting with 01.';
    if ($p['emergency'] !== '' && !preg_match('/^01[0-9]{9}$/D', $p['emergency'])) $errors[] = 'Enter a valid emergency contact.';
    if ($p['address'] === '' || strlen($p['address']) > 500) $errors[] = 'Address is required (maximum 500 bytes).';
    return $errors;
}
function selected($a, $b): string { return (string)$a === (string)$b ? ' selected' : ''; }
function codeId(string $prefix, $id): string { return $prefix . str_pad((string)$id, 4, '0', STR_PAD_LEFT); }
function money($amount): string { return 'BDT ' . number_format((float)$amount, 2); }
function statusBadge(string $s): string { return '<span class="status status-' . e(strtolower($s)) . '">' . e($s) . '</span>'; }
function details(array $fields): void { foreach ($fields as $key=>$value) echo '<p class="details-line"><strong>'.e($key).': </strong>'.e($value).'</p>'; }
function findRow(array $rows, int $id): ?array { foreach ($rows as $row) if ((int)$row['id']===$id) return $row; return null; }
function futureAppointment(array $a, string $now): bool { return in_array($a['status'],['Pending','Confirmed'],true) && ($a['visit_date'].' '.$a['visit_time']) > $now; }
function csrfField(): string { return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">'; }
function pageFile(string $page): string {
    $pages = ['register'=>'Registration.php', 'login'=>'Login.php', 'dashboard'=>'Dashboard.php', 'profile'=>'Profile.php', 'bookAppointment'=>'BookAppointment.php', 'myAppointment'=>'MyAppointment.php', 'medicalRecords'=>'MedicalRecords.php', 'prescriptions'=>'Prescriptions.php', 'bills'=>'Bills.php', 'logout'=>'Logout.php', 'doctors'=>'Doctors.php'];
    return $pages[$page];
}
function validatePassword(string $Password): string
{
    if ($Password === '') return 'Password is required.';
    if (strlen($Password) > 72 || str_contains($Password, "\0") || !preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/D', $Password))
        return 'Use 8–72 bytes, uppercase, lowercase, number and special character.';
    return '';
}
set_exception_handler(function (Throwable $ex): void {
    error_log($ex->getMessage());
    http_response_code(503);
    echo '<h1>Service unavailable</h1><p>Check MySQL and Model/db.php. See README.md for setup.</p>';
});
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($isPost && !hash_equals($_SESSION['csrf'], input('csrf'))) { http_response_code(403); exit('Invalid form token. Reload the page and try again.'); }
if (!in_array($page,['login','register'],true) && (empty($_SESSION['loged_in']) || ($_SESSION['role'] ?? '') !== 'patient' || !isset($_SESSION['patient_id']))) redirect('login');
$errors=[]; $old=[]; $patient=null; $now=date('Y-m-d H:i:s');
$notice=$_SESSION['flash'] ?? ''; unset($_SESSION['flash']);
if ($page==='logout') {
    if (!$isPost) { http_response_code(405); exit('Use the logout button.'); }
    $_SESSION=[];
    if (ini_get('session.use_cookies')) { $p=session_get_cookie_params(); setcookie(session_name(), '', time()-42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']); }
    session_destroy(); redirect('login');
}
$model = new Database();
    if (isset($_SESSION['patient_id'])) {
        $patient=$model->patient((int)$_SESSION['patient_id']);
        if (!$patient) { unset($_SESSION['patient_id'], $_SESSION['loged_in'], $_SESSION['role']); redirect('login'); }
    }
    if ($page==='login' && $patient) redirect('dashboard');
    if ($page==='register' && $patient) redirect('profile');
    $id=(int)($patient['id'] ?? 0);
    $appointments=$records=$prescriptions=$bills=$doctors=$upcoming=[]; $due=$paid=$total=0; $detail=null; $edit=null;
