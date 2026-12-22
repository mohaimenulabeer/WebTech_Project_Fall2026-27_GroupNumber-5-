<?php
$Role = "";
$RoleError = "";
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $Role = $_POST["Role"] ?? "";
    if ($Role === "patient")
    {
        header("Location: ../../../Patient/View/Pages/Login.php", true, 303);
        exit;
    }
    else if ($Role === "doctor")
    {
        header("Location: ../../../Doctor%20Full%20Stack/Doctor%20Full%20Stack/View/Pages/Login.php", true, 303);
        exit;
    }
    else if ($Role === "admin")
    {
        header("Location: ../../../Admin/View/Pages/AdminLogin.php", true, 303);
        exit;
    }
    else
    {
        $RoleError = "Please select an available user role.";
    }
}
