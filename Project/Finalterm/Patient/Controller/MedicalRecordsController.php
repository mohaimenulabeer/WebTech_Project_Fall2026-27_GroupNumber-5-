<?php
if (!defined("PATIENT_PAGE")) { http_response_code(403); exit; }
$page = 'medicalRecords';
require_once __DIR__ . "/Common.php";
if ($isPost) { http_response_code(405); exit; }
$records=$model->records($id);
$selection=(int)($_GET["id"] ?? 0);
$detail=$selection ? findRow($records,$selection) : ($records[0] ?? null);
