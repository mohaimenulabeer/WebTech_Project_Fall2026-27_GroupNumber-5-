<?php
define("PATIENT_PAGE", true);
require_once __DIR__ . "/../../Controller/MyAppointmentController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/patient.css">
        <script src="../JS/patient.js" defer></script>
        <script src="../JS/CancelAppointment.js" defer></script>
        <title>My Appointments | MediConnect</title>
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
                    <a href="MyAppointment.php" class="active">My Appointments</a>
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
                            <h2>My Appointments</h2>
                        </div>
                    </div>

                    <div class="cards dashboard-cards">
                        <fieldset class="stat"><legend>Total Appointments</legend><h3 id="appointment-total"><?= count($appointments) ?></h3></fieldset>
                        <fieldset class="stat"><legend>Confirmed</legend><h3 id="appointment-confirmed"><?= count(array_filter($appointments,fn($a)=>$a["status"]==="Confirmed")) ?></h3></fieldset>
                        <fieldset class="stat"><legend>Pending</legend><h3 id="appointment-pending"><?= count(array_filter($appointments,fn($a)=>$a["status"]==="Pending")) ?></h3></fieldset>
                    </div>
                    <fieldset>
                        <legend>Appointment History</legend>
                        <div class="search-row">
                            <div><label for="appointment-search">Search</label><input id="appointment-search" type="text" placeholder="Doctor name or appointment ID"></div>
                            <div><label for="appointment-filter">Status</label><select id="appointment-filter"><option value="">All statuses</option><option>Pending</option><option>Confirmed</option><option>Completed</option><option>Cancelled</option></select></div>
                            <a href="BookAppointment.php" class="button">+ New Booking</a>
                        </div>
                        <div class="table-scroll">
                            <table>
                                <thead><tr><th>Appointment ID</th><th>Doctor</th><th>Specialty</th><th>Date</th><th>Time</th><th>Status</th><th>Action</th></tr></thead>
                                <tbody id="appointments-table"><?php foreach ($appointments as $a): ?><tr><td><?= e(codeId('A',$a['id'])) ?></td><td><?= e($a['doctor']) ?></td><td><?= e($a['specialty']) ?></td><td><?= e($a['visit_date']) ?></td><td><?= e(substr($a['visit_time'],0,5)) ?></td><td><?= statusBadge($a['status']) ?></td><td><?php if (futureAppointment($a,$now)): ?><a class="table-button" href="BookAppointment.php?edit=<?= e($a['id']) ?>">Reschedule</a><form class="inline-form" method="post" action="MyAppointment.php" onsubmit="return CancelAppointment(this)"><?= csrfField() ?><input type="hidden" name="appointmentId" value="<?= e($a['id']) ?>"><button class="table-button danger" name="action" value="cancel">Cancel</button></form><?php else: ?>No action<?php endif; ?></td></tr><?php endforeach; ?></tbody>
                            </table>
                        </div>
                        <p id="appointments-empty" class="note" <?= $appointments ? "hidden" : "" ?>>No appointments found.</p>
                        <p id="appointments-message" class="success-message"></p>
                    </fieldset>
                </main>
            </div>

            <div class="footer">
                <p>&copy; 2026 MediConnect | Web Technologies Group Project</p>
                <p><a href="Dashboard.php">Patient Home</a><?php if (!$patient): ?> | <a href="Login.php">Login</a><?php endif; ?></p>
            </div>
        </div>
    </body>
</html>