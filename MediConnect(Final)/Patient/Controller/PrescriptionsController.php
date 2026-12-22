<?php
if (!defined("PATIENT_PAGE")) { http_response_code(403); exit; }
$page = 'prescriptions';
require_once __DIR__ . "/Common.php";
if ($isPost) { http_response_code(405); exit; }
$prescriptions=$model->prescriptions($id);
$selection=(int)($_GET["id"] ?? 0);
$detail=$selection ? findRow($prescriptions,$selection) : ($prescriptions[0] ?? null);
