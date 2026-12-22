<?php
define("PATIENT_PAGE", true);
require_once __DIR__ . "/../../Controller/MedicalRecordsController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/patient.css">
        <script src="../JS/patient.js" defer></script>
        <title>Medical Records | MediConnect</title>
    </head>
    <body>
        <div class="navbar">
            <div class="header">
                <div class="logo" aria-hidden= "true">+</div>
                <h1><a href="../../../commonui/View/Pages/index.php">MediConnect</a></h1>
            </div>
            <a href="Dashboard.php" class="login-back">
             &larr; Patient Home
            </a>
        </div>

        <div class="container patient-container">
            <div class="portal-layout">
                <div class="side-menu">
                    <h2>Patient Portal</h2>
                    <p id="menu-patient"><?= e($patient["name"] ?? "Not signed in") ?></p>
                    <a href="Registration.php">Registration</a>
                    <a href="Dashboard.php">Dashboard</a>
                    <a href="Profile.php">My Profile</a>
                    <a href="BookAppointment.php">Book Appointment</a>
                    <a href="MyAppointment.php">My Appointments</a>
                    <a href="MedicalRecords.php" class="active">Medical Records</a>
                    <a href="Prescriptions.php">Prescriptions</a>
                    <a href="Bills.php">Bills & Payments</a>
                    <a href="Dashboard.php">Patient Home</a>
                    <?php if ($patient): ?>
                    <form method="post" action="Logout.php"><?= csrfField() ?><button class="logout-link" type="submit">Logout</button></form>
                    <?php else: ?><a href="Login.php">Login</a><?php endif; ?>
                </div>

                <main class="page-content">
                    <?php if ($notice): ?><p class="success-message" role="status"><?= e($notice) ?></p><?php endif; ?>
                    <?php if ($errors): ?><ul class="error-message" role="alert"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul><?php endif; ?>
                    <div class="page-heading">
                        <div>
                            <p class="page-type">PATIENT PORTAL</p>
                            <h2>Medical Records</h2>
                            <p class="note">Read your visit history and fictional treatment details.</p>
                        </div>
                    </div>

                    <div class="content-columns records-columns">
                        <div class="main-panel">
                            <fieldset>
                                <legend>Visit History</legend>
                                <label for="record-search">Search by Doctor or Diagnosis</label>
                                <input id="record-search" type="text" placeholder="Search medical records">
                                <div class="table-scroll">
                                    <table>
                                        <thead><tr><th>Record ID</th><th>Visit Date</th><th>Doctor</th><th>Diagnosis</th><th>Action</th></tr></thead>
                                        <tbody id="records-table"><?php foreach ($records as $r): ?><tr><td><?= e(codeId('M',$r['id'])) ?></td><td><?= e($r["visit_date"]) ?></td><td><?= e($r["doctor"]) ?></td><td><?= e($r["diagnosis"]) ?></td><td><a class="table-button" href="MedicalRecords.php?id=<?= e($r['id']) ?>">View</a></td></tr><?php endforeach; ?></tbody>
                                    </table>
                                </div>
                                <p id="records-empty" class="note" <?= $records ? "hidden" : "" ?>>No records found.</p>
                            </fieldset>
                        </div>
                        <div class="info-panel print-panel">
                            <fieldset>
                                <legend>Selected Medical Record</legend>
                                <div id="record-detail"><?php if ($detail): details(['Record ID'=>codeId('M',$detail['id']), 'Date'=>$detail["visit_date"] ?? "", 'Doctor'=>$detail["doctor"] ?? "", 'Diagnosis'=>$detail["diagnosis"] ?? "", 'Treatment'=>$detail["treatment"] ?? "", 'Follow-up'=>$detail["follow_up"] ?? ""]); else: ?><p>No record selected.</p><?php endif; ?></div>
                                <button class="button" id="record-print" type="button"<?= !$detail ? " disabled" : "" ?>>Print Record</button>
                            </fieldset>
                        </div>
                    </div>
                </main>
            </div>

            <div class="footer">
                <p>&copy; 2026 MediConnect | Web Technologies Group Project</p>
                <p class="note">Classroom PHP demonstration using fictional data. No real payments.</p>
                <p><a href="Dashboard.php">Patient Home</a><?php if (!$patient): ?> | <a href="Login.php">Login</a><?php endif; ?></p>
            </div>
        </div>
    </body>
</html>