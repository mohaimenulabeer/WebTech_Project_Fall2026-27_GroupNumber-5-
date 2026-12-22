<?php
require_once __DIR__ ."/../Model/db.php";
session_start();
if (isset($_POST['doctor_logout']) && isset($_SESSION['doctor_csrf']) && hash_equals($_SESSION['doctor_csrf'], (string)($_POST['csrf'] ?? ''))) {
    unset($_SESSION['doctor_id'],$_SESSION['role'],$_SESSION['doctor_csrf']);
    header('Location: Login.php', true, 303); exit;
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
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
        {
            return "Password is required";
        }
    if(strlen($Password) < 8)
        {
            return "Password must be at least 8 characters";
        }
    return "";
}

function validateChamber($Chamber)
{
    if($Chamber == "")
        {
            return "Please select a chamber";
        }
    return "";
}

$Bmdc = $Password = $Chamber = "";
$BmdcError = $PasswordError = $ChamberError = "";
$Message = $MessageClass = "";

if(!isset($_SESSION["attempts"]))
    {
        $_SESSION["attempts"] = 3;
    }

if($_SERVER["REQUEST_METHOD"] == "POST" && $_SESSION["attempts"] > 0)
    {
        $Bmdc = trim($_POST["bmdc"]);
        $Password = $_POST["password"];
        $Chamber = $_POST["chamber"];

        $BmdcError = validateBmdc($Bmdc);
        $PasswordError = validatePassword($Password);
        $ChamberError = validateChamber($Chamber);

        if($BmdcError == "" && $PasswordError == "" && $ChamberError == "")
            {
                $db = new Database();
                $correct = false;

                $correct = $db->loginDoctor(strtoupper($Bmdc), $Password);

                if($correct > 0)
                    {
                        session_regenerate_id(true);
                        unset($_SESSION["patient_id"], $_SESSION["loged_in"], $_SESSION["admin_id"], $_SESSION["logged_in"], $_SESSION["admin_code"], $_SESSION["username"], $_SESSION["admin_flash"]);
                        $_SESSION["role"] = "doctor";
                        $_SESSION["doctor_id"] = $correct;
                        $_SESSION["attempts"] = 3;
                        $Message = "Login successful. Redirecting...";
                        $MessageClass = "ok-msg";
                        header("Refresh: 1; url=Schedule.php");
                    }
                else if($correct === -1)
                    {
                        $Message = "Your doctor account requires admin verification or reactivation.";
                        $MessageClass = "error-msg";
                    }
                else
                    {
                        $_SESSION["attempts"] = $_SESSION["attempts"] - 1;
                        $Message = "Wrong BMDC Reg. No or password.";
                        $MessageClass = "error-msg";
                    }
            }
    }

$AttemptInfo = "You have " . $_SESSION["attempts"] . " attempts";

if($_SESSION["attempts"] == 1)
    {
        $AttemptInfo = "You have 1 attempt";
    }

if($_SESSION["attempts"] == 0)
    {
        $AttemptInfo = "No attempts left";
        $Message = "Too many failed attempts. Login is locked.";
        $MessageClass = "error-msg";
    }
