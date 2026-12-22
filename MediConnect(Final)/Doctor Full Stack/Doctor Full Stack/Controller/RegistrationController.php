<?php
require_once __DIR__ ."/../Model/db.php";

function validateFullName($FullName)
{
    if($FullName == "")
        {
            return "Full name is required";
        }
    if(!preg_match("/^[A-Za-z][A-Za-z .'-]{2,}$/", $FullName))
        {
            return "Use letters only, at least 3 characters";
        }
    return "";
}

function validateEmail($Email)
{
    if($Email == "")
        {
            return "Email is required";
        }
    if(!preg_match("/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/", $Email))
        {
            return "Enter a valid email address";
        }
    return "";
}

function validatePhone($Phone)
{
    if($Phone == "")
        {
            return "Phone number is required";
        }
    if(!preg_match("/^01[3-9]\d{8}$/", $Phone))
        {
            return "Enter 11 digits starting with 013-019 (e.g. 01712345678)";
        }
    return "";
}

function validateGender($Gender)
{
    if($Gender == "")
        {
            return "Please select a gender";
        }
    return "";
}

function getAge($Dob)
{
    $difference = date_diff(date_create($Dob), date_create("today"));
    return $difference->y;
}

function validateDob($Dob)
{
    if($Dob == "")
        {
            return "Date of birth is required";
        }
    if(strtotime($Dob) > time())
        {
            return "Date of birth cannot be in the future";
        }
    if(getAge($Dob) < 24)
        {
            return "Doctor must be at least 24 years old";
        }
    if(getAge($Dob) > 80)
        {
            return "Please enter a valid date of birth";
        }
    return "";
}

function validateBmdc($Bmdc)
{
    if($Bmdc == "")
        {
            return "BMDC Reg. No is required";
        }
    if(!preg_match("/^[A-Za-z]-\d{4,6}$/", $Bmdc))
        {
            return "Format must be like A-12345";
        }
    $db = new Database();
    if($db->doctorExist(strtoupper($Bmdc)))
        {
            return "This BMDC number is already registered";
        }
    return "";
}

function validateSpecialization($Specialization)
{
    if($Specialization == "")
        {
            return "Please select a specialization";
        }
    return "";
}

function validateExperience($Experience, $Dob)
{
    if($Experience == "")
        {
            return "Experience is required";
        }
    if(filter_var($Experience, FILTER_VALIDATE_INT) === false || $Experience < 0 || $Experience > 50)
        {
            return "Enter a whole number between 0 and 50";
        }
    // experience cannot be more than the years since age 22
    if($Dob != "" && $Experience > max(getAge($Dob) - 22, 0))
        {
            return "Experience is too high for your age";
        }
    return "";
}

function validateDays($Days)
{
    if(count($Days) < 2)
        {
            return "Select at least 2 days";
        }
    return "";
}

function validateUserName($UserName)
{
    if($UserName == "")
        {
            return "Username is required";
        }
    if(strlen($UserName) < 4 || strlen($UserName) > 15)
        {
            return "Username must be 4 - 15 characters";
        }
    if(!preg_match("/^[A-Za-z][A-Za-z0-9_]*$/", $UserName))
        {
            return "Start with a letter; use only letters, numbers and _";
        }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
        {
            return "Password is required";
        }
    if(strlen($Password) < 8 || !preg_match("/[A-Z]/", $Password) || !preg_match("/[a-z]/", $Password) || !preg_match("/\d/", $Password))
        {
            return "Need 8+ characters with uppercase, lowercase and a number";
        }
    return "";
}

function validateConfirmPassword($ConfirmPassword, $Password)
{
    if($ConfirmPassword == "")
        {
            return "Please confirm your password";
        }
    if($ConfirmPassword != $Password)
        {
            return "Passwords do not match";
        }
    return "";
}

// AJAX: check one BMDC number, reply in plain text and stop
if(isset($_POST["checkBmdc"]))
    {
        header("Content-Type: text/plain; charset=UTF-8");
        $error = validateBmdc(trim($_POST["bmdc"] ?? ""));
        echo $error == "" ? "BMDC number is available" : $error;
        exit;
    }

$FullName = $Email = $Phone = $Gender = $Dob = $Bmdc = "";
$Specialization = $Experience = $UserName = $Password = $ConfirmPassword = "";
$Days = [];

$FullNameError = $EmailError = $PhoneError = $GenderError = $DobError = $BmdcError = "";
$SpecializationError = $ExperienceError = $DaysError = $UserNameError = $PasswordError = $ConfirmPasswordError = "";
$Message = $MessageClass = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $FullName = trim($_POST["fullName"]);
        $Email = trim($_POST["email"]);
        $Phone = trim($_POST["phone"]);
        if(isset($_POST["gender"]))
            {
                $Gender = $_POST["gender"];
            }
        $Dob = $_POST["dob"];
        $Bmdc = trim($_POST["bmdc"]);
        $Specialization = $_POST["specialization"];
        $Experience = trim($_POST["experience"]);
        if(isset($_POST["days"]))
            {
                $Days = $_POST["days"];
            }
        $UserName = trim($_POST["username"]);
        $Password = $_POST["password"];
        $ConfirmPassword = $_POST["confirmPassword"];

        $FullNameError = validateFullName($FullName);
        $EmailError = validateEmail($Email);
        $PhoneError = validatePhone($Phone);
        $GenderError = validateGender($Gender);
        $DobError = validateDob($Dob);
        $BmdcError = validateBmdc($Bmdc);
        $SpecializationError = validateSpecialization($Specialization);
        $ExperienceError = validateExperience($Experience, $Dob);
        $DaysError = validateDays($Days);
        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);
        $ConfirmPasswordError = validateConfirmPassword($ConfirmPassword, $Password);

        if($FullNameError == "" && $EmailError == "" && $PhoneError == "" && $GenderError == "" && $DobError == "" && $BmdcError == "" && $SpecializationError == "" && $ExperienceError == "" && $DaysError == "" && $UserNameError == "" && $PasswordError == "" && $ConfirmPasswordError == "")
            {
                $db = new Database();
                if($db->createDoctor($FullName, $Email, $Phone, $Gender, $Dob, strtoupper($Bmdc), $Specialization, $Experience, implode(",", $Days), $UserName, $Password))
                    {
                        $Message = "Registration successful! Admin verification is required before login.";
                        $MessageClass = "ok-msg";
                        header("Refresh: 2; url=Login.php");
                    }
                else
                    {
                        $Message = "Failed for Registration";
                        $MessageClass = "error-msg";
                    }
            }
        else
            {
                $Message = "Please fix the errors above and try again.";
                $MessageClass = "error-msg";
            }
    }
