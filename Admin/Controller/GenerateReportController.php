<?php
if (!defined('ADMIN_PAGE')) { http_response_code(403); exit(); }
 require_once __DIR__.'/../Config/config.php'; requireAdmin(); require_once __DIR__.'/../Model/AdminModel.php';
$from=$_GET['from']??date('Y-01-01');$to=$_GET['to']??date('Y-m-d');if($from>$to){$from=date('Y-01-01');$to=date('Y-m-d');}
$counts=['Pending'=>0,'Confirmed'=>0,'Completed'=>0,'Cancelled'=>0];foreach(appointmentCounts($from,$to) as $r)$counts[$r['status']] = (int)$r['total'];$total=array_sum($counts);
$rows=appointmentsByDepartment($from,$to);
