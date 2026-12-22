<?php
if (!defined('ADMIN_PAGE')) { http_response_code(403); exit(); }
 require_once __DIR__.'/../Config/config.php'; requireAdmin(); require_once __DIR__.'/../Model/AdminModel.php';
if($_SERVER['REQUEST_METHOD']==='POST'){verifyCsrf();$id=(int)($_POST['doctor_id']??0);verifyDoctor($id);setFlash('Doctor verification updated.');header('Location: Dashboard.php');exit();}
$counts=dashboardCounts(); $patients=$counts['patients']; $doctors=$counts['doctors']; $departments=$counts['departments']; $appointments=$counts['appointments'];
$pending=listDoctors(true); $recent=recentAppointments();
