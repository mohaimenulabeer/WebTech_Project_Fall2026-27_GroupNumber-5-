<?php
require_once __DIR__ . "/../../../Database/db.php";

class Database extends DatabaseConnection{
    public function doctorExist($bmdc)
    {
        $sql = "SELECT id FROM doctors WHERE bmdc = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $bmdc);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows()>0;
        $stmt->close();
        return $exist;
    }

    public function countDoctors()
    {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM doctors");
        $row = $result->fetch_assoc();
        return $row["total"];
    }

    public function createDoctor($fullName, $email, $phone, $gender, $dob, $bmdc, $specialization, $experience, $days, $username, $password)
    {
        $hasspassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO doctors (name, email, phone, gender, dob, bmdc, specialty, experience, days, username, password, status, active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', 0)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssssisss", $fullName, $email, $phone, $gender, $dob, $bmdc, $specialization, $experience, $days, $username, $hasspassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginDoctor($bmdc, $password)
    {
        $sql = "SELECT id, password, status, active FROM doctors WHERE bmdc = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $bmdc);
        $stmt->execute();
        $doctor = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if($doctor && password_verify($password, $doctor["password"]))
            {
                return $doctor["status"] === "Verified" && (int)$doctor["active"] === 1 ? (int)$doctor["id"] : -1;
            }
        return false;
    }
    public function isActiveDoctor($id)
    {
        $stmt = $this->conn->prepare("SELECT id FROM doctors WHERE id=? AND active=1 AND status='Verified'");
        $stmt->bind_param("i", $id); $stmt->execute(); $stmt->store_result();
        $active = $stmt->num_rows > 0; $stmt->close(); return $active;
    }
}
