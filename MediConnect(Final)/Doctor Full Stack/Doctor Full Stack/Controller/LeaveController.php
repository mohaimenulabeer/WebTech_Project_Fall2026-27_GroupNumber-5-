<?php
require_once __DIR__ . "/../Model/db.php";
session_start();
if (($_SESSION['role'] ?? '') !== 'doctor' || empty($_SESSION['doctor_id'])) { header('Location: Login.php'); exit; }
$_SESSION['doctor_csrf'] ??= bin2hex(random_bytes(32));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['doctor_csrf'], (string)($_POST['csrf'] ?? ''))) { http_response_code(403); exit('Invalid form token'); }
$db = new Database();
$conn = $db->getConnection();
$doctorId = (int)$_SESSION['doctor_id'];
if (!$db->isActiveDoctor($doctorId)) { unset($_SESSION['doctor_id'],$_SESSION['role'],$_SESSION['doctor_csrf']); header('Location: Login.php'); exit; }


function validateLeaveType($LeaveType)
{
    if($LeaveType == "")
        {
            return "Please select a leave type";
        }
    return "";
}

function validateFromDate($FromDate)
{
    if($FromDate == "")
        {
            return "From date is required";
        }
    return "";
}

function validateToDate($ToDate, $FromDate)
{
    if($ToDate == "")
        {
            return "To date is required";
        }
    if($FromDate != "" && strtotime($ToDate) < strtotime($FromDate))
        {
            return "To date cannot be earlier than from date";
        }
    return "";
}

function getLeaveDays($FromDate, $ToDate)
{
    if($FromDate == "" || $ToDate == "")
        {
            return 0;
        }
    return round((strtotime($ToDate) - strtotime($FromDate)) / (60 * 60 * 24)) + 1;
}

function validateReason($Reason)
{
    if($Reason == "")
        {
            return "Reason for leave is required";
        }
    if(strlen($Reason) < 10)
        {
            return "Reason must be at least 10 characters";
        }
    return "";
}

function validateCertificate($LeaveType, $LeaveDays)
{
    $selected = false;
    if(isset($_FILES["certificate"]) && $_FILES["certificate"]["name"] != "")
        {
            $selected = true;
        }

    if($LeaveType == "Sick Leave" && $LeaveDays > 3 && !$selected)
        {
            return "Certificate required for sick leave over 3 days";
        }

    // a file over PHP's own upload limit arrives with an error instead of a size
    if($selected && ($_FILES["certificate"]["error"] != 0 || $_FILES["certificate"]["size"] > 2 * 1024 * 1024))
        {
            return "File size must not exceed 2 MB";
        }
    return "";
}

function validateSubDoctor($SubDoctor)
{
    if($SubDoctor == "")
        {
            return "Substitute doctor name is required";
        }
    if(!preg_match("/^[A-Za-z][A-Za-z .'-]{2,}$/", $SubDoctor))
        {
            return "Use letters only, at least 3 characters";
        }
    return "";
}

function validateContactNumber($ContactNumber)
{
    if($ContactNumber == "")
        {
            return "Contact number is required";
        }
    if(!preg_match("/^01[3-9]\d{8}$/", $ContactNumber))
        {
            return "Enter 11 digits starting with 013-019";
        }
    return "";
}

$LeaveType = $FromDate = $ToDate = $Reason = $SubDoctor = $ContactNumber = "";

$LeaveTypeError = $FromDateError = $ToDateError = $ReasonError = "";
$CertificateError = $SubDoctorError = $ContactNumberError = "";
$Message = $MessageClass = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $LeaveType = $_POST["leaveType"];
        $FromDate = $_POST["fromDate"];
        $ToDate = $_POST["toDate"];
        $Reason = trim($_POST["reason"]);
        $SubDoctor = trim($_POST["subDoctor"]);
        $ContactNumber = trim($_POST["contactNumber"]);

        $LeaveTypeError = validateLeaveType($LeaveType);
        $FromDateError = validateFromDate($FromDate);
        $ToDateError = validateToDate($ToDate, $FromDate);
        $ReasonError = validateReason($Reason);
        $CertificateError = validateCertificate($LeaveType, getLeaveDays($FromDate, $ToDate));
        $SubDoctorError = validateSubDoctor($SubDoctor);
        $ContactNumberError = validateContactNumber($ContactNumber);

        if($LeaveTypeError == "" && $FromDateError == "" && $ToDateError == "" && $ReasonError == "" && $CertificateError == "" && $SubDoctorError == "" && $ContactNumberError == "")
            {
                $Message = "Leave application submitted successfully!";
                $MessageClass = "ok-msg";
            }
        else
            {
                $Message = "Please fix the errors above and try again.";
                $MessageClass = "error-msg";
            }
    }
