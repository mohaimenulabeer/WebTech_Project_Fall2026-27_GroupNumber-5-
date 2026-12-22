<?php
if (!defined("PATIENT_PAGE")) { http_response_code(403); exit; }
$page = 'dashboard';
require_once __DIR__ . "/Common.php";
if ($isPost) { http_response_code(405); exit; }
$appointments=$model->appointments($id);
$prescriptions=$model->prescriptions($id);
$bills=$model->bills($id);
        $upcoming=array_values(array_filter($appointments,fn($a)=>futureAppointment($a,$now)));
        usort($upcoming,fn($a,$b)=>strcmp($a['visit_date'].' '.$a['visit_time'],$b['visit_date'].' '.$b['visit_time']));
        foreach ($bills as $b) { $total+=(float)$b['amount']; if ($b['status']==='Paid') $paid+=(float)$b['amount']; else $due+=(float)$b['amount']; }
