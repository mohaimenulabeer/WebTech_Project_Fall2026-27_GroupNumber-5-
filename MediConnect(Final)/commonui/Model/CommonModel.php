<?php
require_once __DIR__ . "/db.php";
class CommonModel
{
    public function getDoctors()
    {
        $db = new Database();
        $conn = $db->getConnection();
        $stmt = $conn->prepare("SELECT name, specialty, fee FROM doctors WHERE active = 1 ORDER BY name");
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }
}
