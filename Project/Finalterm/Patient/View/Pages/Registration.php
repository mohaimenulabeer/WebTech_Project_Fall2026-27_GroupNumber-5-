<?php
define("PATIENT_PAGE", true);
require_once __DIR__ . "/../../Controller/RegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/patient.css">
        <script src="../JS/patient.js" defer></script>
        <script src="../JS/CheckEmail.js" defer></script>
        <title>New Patient Registration | MediConnect</title>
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
                    <a href="Registration.php" class="active">Registration</a>
                    <a href="Dashboard.php">Dashboard</a>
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
                            <h2>New Patient Registration</h2>
                        </div>
                    </div>

                    <div class="content-columns">
                        <div class="main-panel">
                            <form id="registration-form" method="post" action="Registration.php" novalidate onsubmit="return collect_registration_data()" onreset="clear_registration_errors()">
                                <?= csrfField() ?>
                                <fieldset>
                                    <legend>Personal Information</legend>
                                    <div class="form-grid">
                                        <div>
                                            <label for="reg-name">Full Name *</label>
                                            <input type="text" id="reg-name" name="name" placeholder="Enter your full name" required value="<?= e($old["name"] ?? "") ?>">
                                            <p id="reg-name-error" class="error-message"></p>
                                        </div>
                                        <div>
                                            <label for="reg-dob">Date of Birth *</label>
                                            <input type="date" id="reg-dob" name="dob" required value="<?= e($old["dob"] ?? "") ?>">
                                            <p id="reg-dob-error" class="error-message"></p>
                                        </div>
                                        <div>
                                            <label for="reg-gender">Gender *</label>
                                            <select id="reg-gender" name="gender" required>
                                                <option value=""<?= selected($old["gender"] ?? "", '') ?>>Select gender</option>
                                                <option<?= selected($old["gender"] ?? "", 'Male') ?>>Male</option>
                                                <option<?= selected($old["gender"] ?? "", 'Female') ?>>Female</option>
                                            </select>
<p id="reg-gender-error" class="error-message"></p>
                                        </div>
                                        <div>
                                            <label for="reg-blood">Blood Group *</label>
                                            <select id="reg-blood" name="bloodGroup" required>
                                                <option value=""<?= selected($old["bloodGroup"] ?? "", '') ?>>Select blood group</option>
                                                <option<?= selected($old["bloodGroup"] ?? "", 'A+') ?>>A+</option>
                                                <option<?= selected($old["bloodGroup"] ?? "", 'A-') ?>>A-</option>
                                                <option<?= selected($old["bloodGroup"] ?? "", 'B+') ?>>B+</option>
                                                <option<?= selected($old["bloodGroup"] ?? "", 'B-') ?>>B-</option>
                                                <option<?= selected($old["bloodGroup"] ?? "", 'AB+') ?>>AB+</option>
                                                <option<?= selected($old["bloodGroup"] ?? "", 'AB-') ?>>AB-</option>
                                                <option<?= selected($old["bloodGroup"] ?? "", 'O+') ?>>O+</option>
                                                <option<?= selected($old["bloodGroup"] ?? "", 'O-') ?>>O-</option>
                                            </select>
<p id="reg-blood-error" class="error-message"></p>
                                        </div>
                                        <div>
                                            <label for="reg-email">Email Address *</label>
                                            <input type="email" id="reg-email" oninput="CheckEmail(this, 'Registration')" name="email" placeholder="patient@example.com" required value="<?= e($old["email"] ?? "") ?>">
                                            <p id="reg-email-error" class="error-message"></p>
                                            <span id="reg-email-response" class="ajax-response" aria-live="polite"></span>
                                        </div>
                                        <div>
                                            <label for="reg-phone">Mobile Number *</label>
                                            <input type="tel" id="reg-phone" name="phone" placeholder="01XXXXXXXXX" required value="<?= e($old["phone"] ?? "") ?>">
                                            <p id="reg-phone-error" class="error-message"></p>
                                        </div>
                                        <div class="wide">
                                            <label for="reg-address">Address *</label>
                                            <input type="text" id="reg-address" name="address" placeholder="Enter your address" required value="<?= e($old["address"] ?? "") ?>">
                                            <p id="reg-address-error" class="error-message"></p>
                                        </div>
                                        <div class="wide">
                                            <label for="reg-emergency">Emergency Contact</label>
                                            <input type="tel" id="reg-emergency" name="emergency" placeholder="01XXXXXXXXX" value="<?= e($old["emergency"] ?? "") ?>">
                                            <p id="reg-emergency-error" class="error-message"></p>
                                        </div>
                                    </div>
                                </fieldset>
                                <fieldset>
                                    <legend>Account Information</legend>
                                    <div class="form-grid">
                                        <div>
                                            <label for="reg-password">Password *</label>
                                            <input type="password" id="reg-password" name="password" minlength="8" required>
                                            <p id="reg-password-error" class="error-message"></p>
                                        </div>
                                        <div>
                                            <label for="reg-confirm">Confirm Password *</label>
                                            <input type="password" id="reg-confirm" name="confirm" minlength="8" required>
                                            <p id="reg-confirm-error" class="error-message"></p>
                                        </div>
                                    </div>
                                    <p><label class="check"><input type="checkbox" id="reg-consent" name="consent" value="1" required> I agree to use fictional details for this classroom demonstration.</label></p>
                                    <p id="reg-consent-error" class="error-message"></p>
                                    <p id="registration-message" class="success-message"></p>
                                    <button type="submit" class="button">Register</button>
                                    <button type="reset" class="button button-light">Reset</button>
                                </fieldset>
                            </form>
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
