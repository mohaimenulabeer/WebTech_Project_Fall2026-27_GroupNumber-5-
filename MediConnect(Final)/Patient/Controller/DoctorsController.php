<?php
if (!defined("PATIENT_PAGE")) { http_response_code(403); exit; }
$page = 'doctors';
require_once __DIR__ . "/Common.php";
if ($isPost) { http_response_code(405); exit; }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($model->doctors(), JSON_THROW_ON_ERROR); exit;
