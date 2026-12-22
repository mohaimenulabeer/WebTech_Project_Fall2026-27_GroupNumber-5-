<?php
define("PATIENT_PAGE", true);
require_once __DIR__ . "/../../Controller/BookAppointmentController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/patient.css">
        <script src="../JS/patient.js" defer></script>
        <script src="../JS/CheckAppointment.js" defer></script>
        <title>Book Appointment | MediConnect</title>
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
                    <a href="BookAppointment.php" class="active">Book Appointment</a>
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
                            <h2><?= $edit ? "Reschedule Appointment" : "Book Appointment" ?></h2>
                            <p class="note">Choose a doctor, preferred date and time, then submit a demo request.</p>
                        </div>
                    </div>

                    <div class="content-columns">
                        <div class="main-panel">
                            <form id="booking-form" method="post" action="BookAppointment.php" novalidate onsubmit="return collect_booking_data()" onreset="clear_booking_errors()">
                                <?= csrfField() ?>
                                <?php if ($edit): ?><input type="hidden" name="appointmentId" value="<?= e($edit["id"]) ?>"><?php endif; ?>
                                <fieldset>
                                    <legend>Appointment Request</legend>
                                    <div class="form-grid">
                                        <div>
                                            <label for="book-specialty">Specialty *</label>
                                            <select id="book-specialty" name="specialty" required><option value="">Select specialty</option>
                                                <?php foreach (array_unique(array_column($doctors,"specialty")) as $specialty): ?><option<?= selected($old["specialty"] ?? "", $specialty) ?>><?= e($specialty) ?></option><?php endforeach; ?></select>
<p id="book-specialty-error" class="error-message"></p>
                                        </div>
                                        <div>
                                            <label for="book-doctor">Doctor *</label>
                                            <select id="book-doctor" name="doctorId" required><option value="">Choose doctor</option><?php foreach ($doctors as $d): ?><option value="<?= e($d['id']) ?>" data-specialty="<?= e($d['specialty']) ?>" data-fee="<?= e(money($d['fee'])) ?>"<?= selected($old['doctorId'] ?? '',$d['id']) ?>><?= e($d['name']) ?></option><?php endforeach; ?></select>
                                            <p id="book-doctor-error" class="error-message"></p>
                                        </div>
                                        <div><label for="book-date">Preferred Date *</label><input type="date" id="book-date" name="date" required value="<?= e($old["date"] ?? "") ?>"><p id="book-date-error" class="error-message"></p></div>
                                        <div>
                                            <label for="book-time">Preferred Time *</label>
                                            <select id="book-time" name="time" required>
                                                <option value=""<?= selected($old["time"] ?? "", '') ?>>Select time</option>
                                                <option value="09:00"<?= selected($old["time"] ?? "", '09:00') ?>>09:00 AM</option><option value="10:00"<?= selected($old["time"] ?? "", '10:00') ?>>10:00 AM</option>
                                                <option value="11:30"<?= selected($old["time"] ?? "", '11:30') ?>>11:30 AM</option><option value="14:00"<?= selected($old["time"] ?? "", '14:00') ?>>02:00 PM</option>
                                            </select>
<p id="book-time-error" class="error-message"></p><span id="slot-response" class="ajax-response" aria-live="polite"></span>
                                        </div>
                                        <div><label for="book-type">Visit Type *</label><select id="book-type" name="type"><option<?= selected($old["type"] ?? "", 'In-person') ?>>In-person</option><option<?= selected($old["type"] ?? "", 'Online') ?>>Online</option></select></div>
                                        <div><label for="book-reason">Reason for Visit *</label><input type="text" id="book-reason" name="reason" placeholder="E.g. Routine checkup" required value="<?= e($old["reason"] ?? "") ?>"><p id="book-reason-error" class="error-message"></p></div>
                                        <div class="wide"><label for="book-symptoms">Symptoms / Additional Notes</label><textarea id="book-symptoms" name="symptoms" rows="4" placeholder="Optional notes"><?= e($old["symptoms"] ?? "") ?></textarea></div>
                                    </div>
                                    <p><label class="check"><input type="checkbox" id="book-confirm" name="confirm" value="1" required> I confirm this is a sample appointment request.</label></p>
                                    <p id="book-confirm-error" class="error-message"></p>
                                    <p id="booking-message" class="error-message"></p>
                                    <button class="button" type="submit"><?= $edit ? "Save New Slot" : "Confirm Booking" ?></button>
                                    <button class="button button-light" type="reset">Reset</button>
                                </fieldset>
                            </form>
                        </div>
                        <div class="info-panel">
                            <fieldset>
                                <legend>Selected Doctor</legend>
                                <h3 id="doctor-name">Choose a doctor</h3>
                                <p id="doctor-specialty">Specialty will appear here.</p>
                                <p><strong>Consultation Fee: </strong><span id="doctor-fee">Not selected</span></p>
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