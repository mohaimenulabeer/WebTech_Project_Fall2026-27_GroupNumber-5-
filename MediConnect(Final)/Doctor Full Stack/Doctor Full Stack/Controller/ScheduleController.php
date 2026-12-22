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


function validateChamberRoom($ChamberRoom)
{
    if($ChamberRoom == "")
        {
            return "Chamber room is required";
        }
    return "";
}

function validateDay($Day)
{
    if($Day == "")
        {
            return "Please select a day";
        }
    return "";
}

function validateVisitMode($VisitMode)
{
    if(count($VisitMode) == 0)
        {
            return "Please select at least one visit mode";
        }
    return "";
}

function timeToMinutes($Time)
{
    $parts = explode(":", $Time);
    return (int)$parts[0] * 60 + (int)$parts[1];
}

// hospital hours are 08:00 - 23:00
function validateStartTime($StartTime)
{
    if($StartTime == "")
        {
            return "Start time is required";
        }
    if(timeToMinutes($StartTime) < 8 * 60 || timeToMinutes($StartTime) > 23 * 60)
        {
            return "Start time must be within 08:00 - 23:00";
        }
    return "";
}

function validateEndTime($EndTime, $StartTime)
{
    if($EndTime == "")
        {
            return "End time is required";
        }
    if(timeToMinutes($EndTime) < 8 * 60 || timeToMinutes($EndTime) > 23 * 60)
        {
            return "End time must be within 08:00 - 23:00";
        }
    if($StartTime != "")
        {
            $duration = timeToMinutes($EndTime) - timeToMinutes($StartTime);
            if($duration <= 0)
                {
                    return "End time must be after start time";
                }
            if($duration < 60 || $duration > 360)
                {
                    return "Session duration must be between 1 and 6 hours";
                }
        }
    return "";
}

function validateTimePerPatient($TimePerPatient)
{
    if($TimePerPatient == "")
        {
            return "Please select time per patient";
        }
    return "";
}

function validateMaxPatients($MaxPatients)
{
    if($MaxPatients == "")
        {
            return "Max patients is required";
        }
    if(filter_var($MaxPatients, FILTER_VALIDATE_INT) === false || $MaxPatients < 1 || $MaxPatients > 40)
        {
            return "Enter a whole number between 1 and 40";
        }
    return "";
}

function validateFee($Fee)
{
    if($Fee == "")
        {
            return "Consultation fee is required";
        }
    if(filter_var($Fee, FILTER_VALIDATE_INT) === false || $Fee < 300 || $Fee > 5000)
        {
            return "Fee must be between 300 and 5000 BDT";
        }
    return "";
}

$ChamberRoom = $Day = $StartTime = $EndTime = $TimePerPatient = $MaxPatients = $Fee = "";
$VisitMode = [];

$ChamberRoomError = $DayError = $VisitModeError = $StartTimeError = "";
$EndTimeError = $TimePerPatientError = $MaxPatientsError = $FeeError = "";
$Message = $MessageClass = "";

if(isset($_POST['appointment_action'])) {
    $status = $_POST['appointment_action'];
    if (in_array($status, ['Confirmed','Cancelled','Completed'], true)) {
        $appointmentId = (int)($_POST['appointment_id'] ?? 0);
        $stmt = $conn->prepare("UPDATE appointments SET status=? WHERE id=? AND doctor_id=? AND status IN ('Pending','Confirmed') AND (? <> 'Completed' OR status='Confirmed')");
        $stmt->bind_param('siis', $status, $appointmentId, $doctorId, $status); $stmt->execute();
    }
    header('Location: Schedule.php', true, 303); exit;
}
if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $ChamberRoom = trim($_POST["chamberRoom"]);
        $Day = $_POST["day"];
        if(isset($_POST["visitMode"]))
            {
                $VisitMode = $_POST["visitMode"];
            }
        $StartTime = $_POST["startTime"];
        $EndTime = $_POST["endTime"];
        $TimePerPatient = $_POST["timePerPatient"];
        $MaxPatients = trim($_POST["maxPatients"]);
        $Fee = trim($_POST["fee"]);

        $ChamberRoomError = validateChamberRoom($ChamberRoom);
        $DayError = validateDay($Day);
        $VisitModeError = validateVisitMode($VisitMode);
        $StartTimeError = validateStartTime($StartTime);
        $EndTimeError = validateEndTime($EndTime, $StartTime);
        $TimePerPatientError = validateTimePerPatient($TimePerPatient);
        $MaxPatientsError = validateMaxPatients($MaxPatients);
        $FeeError = validateFee($Fee);

        if($ChamberRoomError == "" && $DayError == "" && $VisitModeError == "" && $StartTimeError == "" && $EndTimeError == "" && $TimePerPatientError == "" && $MaxPatientsError == "" && $FeeError == "")
            {
                $modes = implode(',', $VisitMode);
                $stmt = $conn->prepare("INSERT INTO doctor_schedules (doctor_id,weekday,room,start_time,end_time,minutes,max_patients,modes) VALUES (?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE room=VALUES(room),start_time=VALUES(start_time),end_time=VALUES(end_time),minutes=VALUES(minutes),max_patients=VALUES(max_patients),modes=VALUES(modes)");
                $stmt->bind_param('issssiis', $doctorId,$Day,$ChamberRoom,$StartTime,$EndTime,$TimePerPatient,$MaxPatients,$modes); $stmt->execute();
                $stmt = $conn->prepare('UPDATE doctors SET fee=? WHERE id=?'); $stmt->bind_param('di',$Fee,$doctorId); $stmt->execute();
                $Message = "Schedule saved successfully!";
                $MessageClass = "ok-msg";
            }
        else
            {
                $Message = "Please fix the errors above and try again.";
                $MessageClass = "error-msg";
            }
    }

$stmt = $conn->prepare('SELECT a.*,p.name FROM appointments a JOIN patients p ON p.id=a.patient_id WHERE a.doctor_id=? ORDER BY a.visit_date,a.visit_time');
$stmt->bind_param('i',$doctorId); $stmt->execute(); $appointments=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
