<?php
require_once __DIR__ . "/../Model/db.php";
session_start();
if (($_SESSION['role'] ?? '') !== 'doctor' || empty($_SESSION['doctor_id'])) { header('Location: Login.php'); exit; }
$_SESSION['doctor_csrf'] ??= bin2hex(random_bytes(32));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['doctor_csrf'], (string)($_POST['csrf'] ?? ''))) { http_response_code(403); exit('Invalid form token'); }
$db = new Database();
$conn = $db->getConnection();
$doctorId = (int)$_SESSION['doctor_id'];
if (!$db->isActiveDoctor($doctorId)) { unset($_SESSION['doctor_id'],$_SESSION['role'],$_SESSION['doctor_csrf']); header('Location: Login.php'); exit; }

if(isset($_POST['appointment_action'])) {
    $status = $_POST['appointment_action'];
    if (in_array($status, ['Confirmed','Cancelled','Completed'], true)) {
        $appointmentId = (int)($_POST['appointment_id'] ?? 0);
        $stmt = $conn->prepare("UPDATE appointments SET status=? WHERE id=? AND doctor_id=? AND status IN ('Pending','Confirmed') AND (? <> 'Completed' OR status='Confirmed')");
        $stmt->bind_param('siis', $status, $appointmentId, $doctorId, $status); $stmt->execute();
    }
    header('Location: Appointments.php', true, 303); exit;
}
$stmt = $conn->prepare('SELECT a.*,p.name FROM appointments a JOIN patients p ON p.id=a.patient_id WHERE a.doctor_id=? ORDER BY a.visit_date,a.visit_time');
$stmt->bind_param('i',$doctorId); $stmt->execute(); $appointments=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
