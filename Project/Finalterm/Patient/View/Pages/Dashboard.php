<?php
define("PATIENT_PAGE", true);
require_once __DIR__ . "/../../Controller/DashboardController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/patient.css">
        <script src="../JS/patient.js" defer></script>
        <title>Patient Dashboard | MediConnect</title>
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
                    <a href="Dashboard.php" class="active">Dashboard</a>
                    <a href="Profile.php">My Profile</a>
                    <a href="BookAppointment.php">Book Appointment</a>
                    <a href="MyAppointment.php">My Appointments</a>
                    <a href="MedicalRecords.php">Medical Records</a>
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
                            <h2>Patient Dashboard</h2>
                            <p class="note">View appointments, treatment history, prescriptions, and billing information.</p>
                        </div>
                    </div>

                    <div class="welcome patient-welcome">
                        <div>
                            <h3>Welcome, <span id="welcome-name"><?= e($patient["name"]) ?></span>!</h3>
                            <p>Patient ID: <strong id="dashboard-patient-id"><?= e(codeId("P",$patient["id"])) ?></strong></p>
                            <p>Manage your appointments and medical information here.</p>
                            <a href="BookAppointment.php" class="button">+ Book Appointment</a>
                        </div>
                        <div class="welcome-box">
                            <h3>What you can do</h3>
                            <ul><li>Book new appointments</li><li>Track visit status</li><li>Check prescriptions and bills</li></ul>
                        </div>
                    </div>
                    <div class="cards dashboard-cards">
                        <fieldset class="stat"><legend>Upcoming Visits</legend><h3 id="stat-upcoming"><?= count($upcoming) ?></h3><p>Scheduled appointments</p></fieldset>
                        <fieldset class="stat"><legend>Completed Visits</legend><h3 id="stat-completed"><?= count(array_filter($appointments,fn($a)=>$a["status"]==="Completed")) ?></h3><p>Previous consultations</p></fieldset>
                        <fieldset class="stat"><legend>Prescriptions</legend><h3 id="stat-prescriptions"><?= count($prescriptions) ?></h3><p>Prescription history</p></fieldset>
                        <fieldset class="stat"><legend>Outstanding Bills</legend><h3 id="stat-due"><?= e(money($due)) ?></h3><p>Unpaid balance</p></fieldset>
                    </div>
                    <div class="content-columns dashboard-columns">
                        <div class="main-panel">
                            <fieldset>
                                <legend>Upcoming Appointments</legend>
                                <div class="table-scroll">
                                    <table>
                                        <thead><tr><th>Appointment ID</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
                                        <tbody id="dashboard-appointments"><?php foreach ($upcoming as $a): ?><tr><td><?= e(codeId('A',$a['id'])) ?></td><td><?= e($a['doctor']) ?></td><td><?= e($a['visit_date']) ?></td><td><?= e(substr($a['visit_time'],0,5)) ?></td><td><?= statusBadge($a['status']) ?></td></tr><?php endforeach; ?></tbody>
                                    </table>
                                </div>
                                <p id="dashboard-empty" class="note" <?= $upcoming ? "hidden" : "" ?>>No upcoming appointments found.</p>
                                <p><a href="MyAppointment.php" class="button button-light">View All Appointments</a></p>
                            </fieldset>
                        </div>
                        <div class="info-panel">
                            <fieldset>
                                <legend>Quick Actions</legend>
                                <div class="quick-links">
                                    <a href="BookAppointment.php">Book Appointment</a>
                                    <a href="MyAppointment.php">My Appointments</a>
                                    <a href="MedicalRecords.php">Medical Records</a>
                                    <a href="Bills.php">Bills & Payments</a>
                                </div>
                            </fieldset>
                        </div>
                    </div>
                </main>
            </div>

            <div class="footer">
                <p>&copy; 2026 MediConnect | Web Technologies Group Project</p>
                <p><a href="Dashboard.php">Patient Home</a><?php if (!$patient): ?> | <a href="Login.php">Login</a><?php endif; ?></p>
            </div>
        </div>
    </body>
</html>
