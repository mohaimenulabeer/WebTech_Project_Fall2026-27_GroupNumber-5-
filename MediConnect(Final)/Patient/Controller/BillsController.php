<?php
if (!defined("PATIENT_PAGE")) { http_response_code(403); exit; }
$page = 'bills';
require_once __DIR__ . "/Common.php";
if ($isPost) { http_response_code(405); exit; }
$bills=$model->bills($id);
$selection=(int)($_GET["id"] ?? 0);
$detail=$selection ? findRow($bills,$selection) : ($bills[0] ?? null);
        foreach ($bills as $b) { $total+=(float)$b['amount']; if ($b['status']==='Paid') $paid+=(float)$b['amount']; else $due+=(float)$b['amount']; }
