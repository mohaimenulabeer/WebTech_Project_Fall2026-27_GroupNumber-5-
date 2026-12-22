<?php
if (!defined("PATIENT_PAGE")) {
    if (!isset($_POST["checkEmail"])) { http_response_code(403); exit; }
    define("PATIENT_PAGE", true);
}
$page = 'profile';
require_once __DIR__ . "/Common.php";
if(isset($_POST["checkEmail"]))
{
    $Email = input("email");
    $EmailError = "";
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL) || strlen($Email) > 190)
        $EmailError = "Enter a valid email address.";
    else {
        $existing = $model->byEmail($Email);
        if($existing && (int)$existing["id"] !== $id)
            $EmailError = "Email Already Exists";
    }
    echo $EmailError == "" ? "<span class='ajax-success'>Email Available</span>" : $EmailError;
    exit();
}
if ($isPost) {
            $old=patientFields(); $errors=validatePatient($old);
            $existing=$model->byEmail($old['email']);
            if ($existing && (int)$existing['id']!==$id) $errors[]='This email is already registered.';
    if (!$errors) {
        try { $model->updateProfile($id,$old); flash('Profile updated successfully.'); redirect('profile'); }
        catch (mysqli_sql_exception $ex) { if ($ex->getCode()!==1062) throw $ex; $errors[]='Email already registered.'; }
    }
} else $old=$patient;
