<?php
require_once __DIR__ . "/../../Database/db.php";

class Database extends DatabaseConnection
{
    private function rows(string $sql, array $params = []): array
    {
        $stmt = $this->conn->prepare($sql);
        if ($params) {
            $types = "";
            foreach ($params as $param) $types .= is_int($param) ? "i" : "s";
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }
    private function write(string $sql, array $params): int
    {
        $stmt = $this->conn->prepare($sql);
        if ($params) {
            $types = "";
            foreach ($params as $param) $types .= is_int($param) ? "i" : "s";
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $count = $stmt->affected_rows;
        $stmt->close();
        return $count;
    }
    public function byEmail(string $email): ?array
    {
        return $this->rows('SELECT * FROM patients WHERE email = ?', [$email])[0] ?? null;
    }
    public function loginUser(string $email, string $password): ?array
    {
        $user = $this->byEmail($email);
        if ($user && password_verify($password, $user['password_hash'])) return $user;
        return null;
    }
    public function patient(int $id): ?array
    {
        return $this->rows('SELECT * FROM patients WHERE id = ?', [$id])[0] ?? null;
    }
    public function register(array $p, string $password): int
    {
        $this->write('INSERT INTO patients (name,dob,gender,bloodGroup,email,phone,address,emergency,password_hash) VALUES (?,?,?,?,?,?,?,?,?)', [
            $p['name'],$p['dob'],$p['gender'],$p['bloodGroup'],$p['email'],$p['phone'],$p['address'],$p['emergency'],password_hash($password, PASSWORD_DEFAULT)
        ]);
        return (int)$this->conn->insert_id;
    }
    public function updateProfile(int $id, array $p): void
    {
        $this->write('UPDATE patients SET name=?,dob=?,gender=?,bloodGroup=?,email=?,phone=?,address=?,emergency=? WHERE id=?', [
            $p['name'],$p['dob'],$p['gender'],$p['bloodGroup'],$p['email'],$p['phone'],$p['address'],$p['emergency'],$id
        ]);
    }
    public function doctors(): array
    {
        return $this->rows('SELECT id,name,specialty,fee FROM doctors WHERE active=1 ORDER BY specialty,name');
    }
    public function appointments(int $id): array
    {
        return $this->rows('SELECT a.*, d.name AS doctor, d.specialty FROM appointments a JOIN doctors d ON d.id=a.doctor_id WHERE a.patient_id=? ORDER BY a.visit_date DESC,a.visit_time DESC', [$id]);
    }
    public function scheduleAllows(int $doctor, string $date, string $time, string $type, int $edit): bool
    {
        $account=$this->rows('SELECT bmdc FROM doctors WHERE id=?',[$doctor])[0] ?? null;
        if (!$account) return false;
        if (!$account['bmdc']) return true;
        $day=date('l',strtotime($date));
        $s=$this->rows('SELECT * FROM doctor_schedules WHERE doctor_id=? AND weekday=?',[$doctor,$day])[0] ?? null;
        if (!$s || !in_array($type,explode(',',$s['modes']),true)) return false;
        $start=strtotime($date.' '.$s['start_time']); $end=strtotime($date.' '.$s['end_time']); $t=strtotime($date.' '.$time);
        if ($t<$start || $t+$s['minutes']*60>$end || ($t-$start)%($s['minutes']*60)!==0) return false;
        $count=$this->rows("SELECT COUNT(*) AS n FROM appointments WHERE doctor_id=? AND visit_date=? AND status<>'Cancelled' AND id<>?",[$doctor,$date,$edit])[0]['n'];
        return $count < $s['max_patients'];
    }
    public function slotTaken(int $id, int $doctor, string $date, string $time, int $edit): bool
    {
        return (bool)$this->rows("SELECT id FROM appointments WHERE (patient_id=? OR doctor_id=?) AND visit_date=? AND visit_time=? AND status <> 'Cancelled' AND NOT (id=? AND patient_id=?)", [$id,$doctor,$date,$time,$edit,$id]);
    }
    public function book(int $id, array $p): void
    {
        $this->write("INSERT INTO appointments (patient_id,doctor_id,visit_date,visit_time,visit_type,reason,symptoms,status) VALUES (?,?,?,?,?,?,?,'Pending')", [$id,$p['doctorId'],$p['date'],$p['time'],$p['type'],$p['reason'],$p['symptoms']]);
    }
    public function reschedule(int $id, int $appointment, array $p, string $now): int
    {
        return $this->write("UPDATE appointments SET doctor_id=?,visit_date=?,visit_time=?,visit_type=?,reason=?,symptoms=?,status='Pending' WHERE id=? AND patient_id=? AND status IN ('Pending','Confirmed') AND TIMESTAMP(visit_date,visit_time)>?", [$p['doctorId'],$p['date'],$p['time'],$p['type'],$p['reason'],$p['symptoms'],$appointment,$id,$now]);
    }
    public function cancel(int $id, int $appointment, string $now): int
    {
        return $this->write("UPDATE appointments SET status='Cancelled' WHERE id=? AND patient_id=? AND status IN ('Pending','Confirmed') AND TIMESTAMP(visit_date,visit_time)>?", [$appointment,$id,$now]);
    }
    public function records(int $id): array
    {
        return $this->rows('SELECT r.*,d.name AS doctor FROM medical_records r JOIN doctors d ON d.id=r.doctor_id WHERE r.patient_id=? ORDER BY r.visit_date DESC,r.id DESC', [$id]);
    }
    public function prescriptions(int $id): array
    {
        return $this->rows('SELECT p.*,d.name AS doctor FROM prescriptions p JOIN doctors d ON d.id=p.doctor_id WHERE p.patient_id=? ORDER BY p.visit_date DESC,p.id DESC', [$id]);
    }
    public function bills(int $id): array
    {
        return $this->rows('SELECT * FROM bills WHERE patient_id=? ORDER BY bill_date DESC,id DESC', [$id]);
    }
}
