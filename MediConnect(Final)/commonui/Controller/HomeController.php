<?php
require_once __DIR__ . "/../Model/CommonModel.php";
$Doctors = [];
$DoctorError = "";
try
{
    $model = new CommonModel();
    $Doctors = $model->getDoctors();
}
catch (Throwable $ex)
{
    error_log($ex->getMessage());
    $DoctorError = "Doctor information is temporarily unavailable.";
}
