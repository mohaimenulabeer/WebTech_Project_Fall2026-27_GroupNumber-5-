<?php
if (!defined('ADMIN_PAGE')) { http_response_code(403); exit(); }
 require_once __DIR__.'/../Config/config.php'; requireAdmin(); require_once __DIR__.'/../Model/AdminModel.php';
if($_SERVER['REQUEST_METHOD']==='POST'){verifyCsrf();if(($_POST['action']??'')==='add'){$code=strtoupper(trim($_POST['department_code']??''));$name=trim($_POST['department_name']??'');$head=trim($_POST['head_name']??'');$rooms=trim($_POST['rooms']??'');if($code&&$name&&$head&&$rooms){try{addDepartment($code,$name,$head,$rooms);setFlash('Department added successfully.');}catch(PDOException $e){setFlash('Department ID or name already exists.','error');}}else setFlash('Please fill in all fields.','error');}else{deleteDepartment((int)($_POST['id']??0));setFlash('Department deleted.');}header('Location: ManageDepartment.php');exit();}
$departments=listDepartments();
