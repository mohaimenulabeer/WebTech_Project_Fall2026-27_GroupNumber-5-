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

// AJAX: find one of this doctor's patients by ID.
// Replies "OK|age|name" or "ERROR|message" in plain text.
if (isset($_POST['lookupPatient'])) {
    header('Content-Type: text/plain; charset=UTF-8');
    $id = trim($_POST['patientId'] ?? '');
    if (!preg_match('/^PAT-\d{3,6}$/i', $id)) { echo 'ERROR|Format must be like PAT-00001'; exit; }
    $pid = (int)substr($id, 4);
    // same rule as saving: only patients with a confirmed or completed appointment with this doctor
    $stmt = $conn->prepare("SELECT p.name, TIMESTAMPDIFF(YEAR, p.dob, CURDATE()) AS age FROM patients p JOIN appointments a ON a.patient_id=p.id WHERE p.id=? AND a.doctor_id=? AND a.status IN ('Confirmed','Completed') LIMIT 1");
    $stmt->bind_param('ii', $pid, $doctorId); $stmt->execute();
    $patient = $stmt->get_result()->fetch_assoc();
    echo $patient ? 'OK|' . $patient['age'] . '|' . $patient['name'] : 'ERROR|No confirmed or completed appointment with this patient';
    exit;
}

function validatePatientId($PatientId)
{
    if($PatientId == "")
        {
            return "Patient ID is required";
        }
    if(!preg_match("/^PAT-\d{3,6}$/i", $PatientId))
        {
            return "Format must be like PAT-00001";
        }
    return "";
}

function validatePatientName($PatientName)
{
    if($PatientName == "")
        {
            return "Patient name is required";
        }
    if(!preg_match("/^[A-Za-z][A-Za-z .'-]{2,}$/", $PatientName))
        {
            return "Use letters only, at least 3 characters";
        }
    return "";
}

function validateAge($Age)
{
    if($Age == "")
        {
            return "Age is required";
        }
    if(filter_var($Age, FILTER_VALIDATE_INT) === false || $Age < 1 || $Age > 120)
        {
            return "Enter a valid age between 1 and 120";
        }
    return "";
}

function validateDiagnosis($Diagnosis)
{
    if($Diagnosis == "")
        {
            return "Diagnosis is required";
        }
    return "";
}

function validateMedicineName($MedicineName)
{
    if($MedicineName == "")
        {
            return "Medicine name is required";
        }
    return "";
}

function validateDosage($Dosage)
{
    if($Dosage == "")
        {
            return "Dosage is required";
        }
    if(!preg_match("/^[0-2]\+[0-2]\+[0-2]$/", $Dosage))
        {
            return "Format must be like 1+0+1 (each 0, 1 or 2)";
        }
    return "";
}

function validateDuration($Duration)
{
    if($Duration == "")
        {
            return "Duration is required";
        }
    if(filter_var($Duration, FILTER_VALIDATE_INT) === false || $Duration < 1 || $Duration > 90)
        {
            return "Duration must be between 1 and 90 days";
        }
    return "";
}

function validateTake($Take)
{
    if($Take == "")
        {
            return "Please specify when to take medicine";
        }
    return "";
}

function validateFollowup($Followup)
{
    if($Followup == "")
        {
            return "Please select follow-up status";
        }
    return "";
}

$PatientId = $PatientName = $Age = $Diagnosis = $MedicineName = "";
$Dosage = $Duration = $Take = $Followup = "";
$Tests = [];

$PatientIdError = $PatientNameError = $AgeError = $DiagnosisError = $MedicineNameError = "";
$DosageError = $DurationError = $TakeError = $FollowupError = "";
$Message = $MessageClass = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $PatientId = trim($_POST["patientId"]);
        $PatientName = trim($_POST["patientName"]);
        $Age = trim($_POST["age"]);
        $Diagnosis = trim($_POST["diagnosis"]);
        $MedicineName = trim($_POST["medicineName"]);
        $Dosage = trim($_POST["dosage"]);
        $Duration = trim($_POST["duration"]);
        if(isset($_POST["take"]))
            {
                $Take = $_POST["take"];
            }
        if(isset($_POST["tests"]))
            {
                $Tests = $_POST["tests"];
            }
        if(isset($_POST["followup"]))
            {
                $Followup = $_POST["followup"];
            }

        $PatientIdError = validatePatientId($PatientId);
        $PatientNameError = validatePatientName($PatientName);
        $AgeError = validateAge($Age);
        $DiagnosisError = validateDiagnosis($Diagnosis);
        $MedicineNameError = validateMedicineName($MedicineName);
        $DosageError = validateDosage($Dosage);
        $DurationError = validateDuration($Duration);
        $TakeError = validateTake($Take);
        $FollowupError = validateFollowup($Followup);

        if($PatientIdError == "" && $PatientNameError == "" && $AgeError == "" && $DiagnosisError == "" && $MedicineNameError == "" && $DosageError == "" && $DurationError == "" && $TakeError == "" && $FollowupError == "")
            {
                $pid = (int)substr($PatientId,4);
                $stmt = $conn->prepare("SELECT p.id FROM patients p JOIN appointments a ON a.patient_id=p.id WHERE p.id=? AND a.doctor_id=? AND a.status IN ('Confirmed','Completed') LIMIT 1");
                $stmt->bind_param('ii',$pid,$doctorId); $stmt->execute();
                if (!$stmt->get_result()->fetch_assoc()) { $Message='Patient must have a confirmed or completed appointment with you.'; $MessageClass='error-msg'; }
                else {
                    $instructions=$Take.'; Tests: '.implode(', ', $Tests).'; Follow-up: '.$Followup;
                    $durationText=$Duration.' days';
                    $conn->begin_transaction();
                    try {
                        $stmt=$conn->prepare('INSERT INTO prescriptions (patient_id,doctor_id,visit_date,diagnosis,medicine,dosage,duration,instructions) VALUES (?,?,CURDATE(),?,?,?,?,?)');
                        $stmt->bind_param('iisssss',$pid,$doctorId,$Diagnosis,$MedicineName,$Dosage,$durationText,$instructions); $stmt->execute();
                        $treatment=$MedicineName.'; '.$Dosage.'; '.$durationText.'; '.$instructions;
                        $stmt=$conn->prepare('INSERT INTO medical_records (patient_id,doctor_id,visit_date,diagnosis,treatment,follow_up) VALUES (?,?,CURDATE(),?,?,?)');
                        $followDate = null;
                        $stmt->bind_param('iisss',$pid,$doctorId,$Diagnosis,$treatment,$followDate); $stmt->execute();
                        $conn->commit(); $Message='Prescription saved successfully!';
                    } catch (Throwable $ex) { $conn->rollback(); throw $ex; }
                }
                if ($MessageClass !== "error-msg") $MessageClass = "ok-msg";
            }
        else
            {
                $Message = "Please fix the errors above and try again.";
                $MessageClass = "error-msg";
            }
    }
