<?php
require_once __DIR__ . '/../Config/database.php';
function findAdminById($id) { global $pdo; $s=$pdo->prepare('SELECT * FROM admins WHERE admin_id=?'); $s->execute([$id]); return $s->fetch(); }
function findAdminByEmail($email) { global $pdo; $s=$pdo->prepare('SELECT * FROM admins WHERE email=?'); $s->execute([$email]); return $s->fetch(); }

function createAdmin($EmployeeID,$FullName,$OfficialEmail,$password,$Department,$JoiningDate) {
    global $pdo; $s=$pdo->prepare('INSERT INTO admins(admin_id,full_name,email,password_hash,department,joining_date,status) VALUES(?,?,?,?,?,?,?)');
    return $s->execute([$EmployeeID,$FullName,$OfficialEmail,password_hash($password,PASSWORD_DEFAULT),$Department,$JoiningDate,'Active']);
}
function dashboardCounts() {
    global $pdo;
    return ['patients'=>(int)$pdo->query('SELECT COUNT(*) FROM patients')->fetchColumn(), 'doctors'=>(int)$pdo->query('SELECT COUNT(*) FROM doctors')->fetchColumn(), 'departments'=>(int)$pdo->query('SELECT COUNT(*) FROM departments')->fetchColumn(), 'appointments'=>(int)$pdo->query('SELECT COUNT(*) FROM appointments')->fetchColumn()];
}
function listDoctors($pending=false) {
    global $pdo;
    $sql="SELECT id,COALESCE(doctor_code,bmdc,CONCAT('D',id)) doctor_code,name full_name,specialty specialization,experience,phone,status FROM doctors";
    if($pending) $sql.=" WHERE status='Pending'";
    return $pdo->query($sql.' ORDER BY id DESC')->fetchAll();
}
function recentAppointments() {
    global $pdo;
    return $pdo->query("SELECT a.*,CONCAT('A',LPAD(a.id,GREATEST(4,CHAR_LENGTH(a.id)), '0')) appointment_code,a.visit_date appointment_date,p.name patient_name,d.name doctor_name,dp.department_name FROM appointments a JOIN patients p ON p.id=a.patient_id JOIN doctors d ON d.id=a.doctor_id LEFT JOIN departments dp ON dp.department_name=d.specialty ORDER BY a.visit_date DESC,a.visit_time DESC LIMIT 20")->fetchAll();
}
function verifyDoctor($id) { global $pdo; $s=$pdo->prepare("UPDATE doctors SET status='Verified',active=1 WHERE id=? AND status IN ('Pending','Rejected')"); $s->execute([$id]); return $s->rowCount(); }
function addDoctor($code,$name,$spec,$exp,$phone) {
    global $pdo; $s=$pdo->prepare('INSERT INTO doctors(doctor_code,name,specialty,experience,phone,status,active) VALUES(?,?,?,?,?,?,?)');
    return $s->execute([$code,$name,$spec,$exp,$phone,'Verified',1]);
}
function deactivateDoctor($id) { global $pdo; $s=$pdo->prepare("UPDATE doctors SET status='Rejected',active=0 WHERE id=?"); return $s->execute([$id]); }
function listDepartments() { global $pdo; return $pdo->query('SELECT * FROM departments ORDER BY id DESC')->fetchAll(); }
function addDepartment($code,$name,$head,$rooms) { global $pdo; $s=$pdo->prepare('INSERT INTO departments(department_code,department_name,head_name,rooms) VALUES(?,?,?,?)'); return $s->execute([$code,$name,$head,$rooms]); }
function deleteDepartment($id) { global $pdo; $s=$pdo->prepare('DELETE FROM departments WHERE id=?'); return $s->execute([$id]); }
function appointmentCounts($from,$to) { global $pdo; $s=$pdo->prepare('SELECT status,COUNT(*) total FROM appointments WHERE visit_date BETWEEN ? AND ? GROUP BY status'); $s->execute([$from,$to]); return $s->fetchAll(); }
function appointmentsByDepartment($from,$to) { global $pdo; $s=$pdo->prepare('SELECT dp.department_name,COUNT(a.id) total FROM appointments a JOIN doctors d ON d.id=a.doctor_id LEFT JOIN departments dp ON dp.department_name=d.specialty WHERE a.visit_date BETWEEN ? AND ? GROUP BY dp.id,dp.department_name ORDER BY total DESC'); $s->execute([$from,$to]); return $s->fetchAll(); }
