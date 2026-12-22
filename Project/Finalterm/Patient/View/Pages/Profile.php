<?php
define("PATIENT_PAGE", true);
require_once __DIR__ . "/../../Controller/ProfileController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/patient.css">
        <script src="../JS/patient.js" defer></script>
        <script src="../JS/CheckEmail.js" defer></script>
        <title>My Profile | MediConnect</title>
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
                    <a href="Profile.php" class="active">My Profile</a>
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
                            <h2>My Profile</h2>
                            <p class="note">Check and update your fictional patient information.</p>
                        </div>
                    </div>

                    <div class="content-columns">
                        <div class="main-panel">
                            <form id="profile-form" method="post" action="Profile.php" novalidate onsubmit="return collect_profile_data()" onreset="return reset_profile_form()">
                                <?= csrfField() ?>
                                <fieldset>
                                    <legend>Personal and Contact Information</legend>
                                    <div class="form-grid">
                                        <div>
                                            <label for="profile-id">Patient ID</label>
                                            <input id="profile-id" name="id" readonly value="<?= e(codeId("PAT-", $patient["id"])) ?>">
                                        </div>
                                        <div>
                                            <label for="profile-name">Full Name *</label>
                                            <input type="text" id="profile-name" name="name" required value="<?= e($old["name"] ?? "") ?>">
                                            <p id="profile-name-error" class="error-message"></p>
                                        </div>
                                        <div>
                                            <label for="profile-dob">Date of Birth *</label>
                                            <input type="date" id="profile-dob" name="dob" required value="<?= e($old["dob"] ?? "") ?>">
                                            <p id="profile-dob-error" class="error-message"></p>
                                        </div>
                                        <div>
                                            <label for="profile-gender">Gender *</label>
                                            <select id="profile-gender" name="gender" required>
                                                <option<?= selected($old["gender"] ?? "", 'Male') ?>>Male</option>
                                                <option<?= selected($old["gender"] ?? "", 'Female') ?>>Female</option>
                                                </select>
<p id="profile-gender-error" class="error-message"></p>
                                            </div>
                                        <div>
                                            <label for="profile-blood">Blood Group *</label>
                                            <select id="profile-blood" name="bloodGroup" required>
                                                <option<?= selected($old["bloodGroup"] ?? "", 'A+') ?>>A+</option>
                                                <option<?= selected($old["bloodGroup"] ?? "", 'A-') ?>>A-</option>
                                                <option<?= selected($old["bloodGroup"] ?? "", 'B+') ?>>B+</option>
                                                <option<?= selected($old["bloodGroup"] ?? "", 'B-') ?>>B-</option>
                                                <option<?= selected($old["bloodGroup"] ?? "", 'AB+') ?>>AB+</option>
                                                <option<?= selected($old["bloodGroup"] ?? "", 'AB-') ?>>AB-</option>
                                                <option<?= selected($old["bloodGroup"] ?? "", 'O+') ?>>O+</option>
                                                <option<?= selected($old["bloodGroup"] ?? "", 'O-') ?>>O-</option>
                                            </select>
<p id="profile-blood-error" class="error-message"></p>
                                        </div>
                                        <div>
                                            <label for="profile-email">Email *</label>
                                            <input type="email" id="profile-email" oninput="CheckEmail(this, 'Profile')" name="email" required value="<?= e($old["email"] ?? "") ?>">
                                            <p id="profile-email-error" class="error-message"></p>
                                            <span id="profile-email-response" class="ajax-response" aria-live="polite"></span>
                                        </div>
                                        <div>
                                            <label for="profile-phone">Mobile Number *</label>
                                            <input type="tel" id="profile-phone" name="phone" required value="<?= e($old["phone"] ?? "") ?>">
                                            <p id="profile-phone-error" class="error-message"></p>
                                        </div>
                                        <div>
                                            <label for="profile-emergency">Emergency Contact</label>
                                            <input type="tel" id="profile-emergency" name="emergency" value="<?= e($old["emergency"] ?? "") ?>">
                                            <p id="profile-emergency-error" class="error-message"></p>
                                        </div>
                                        <div class="wide">
                                            <label for="profile-address">Address *</label>
                                            <textarea id="profile-address" name="address" rows="3" required><?= e($old["address"] ?? "") ?></textarea>
                                            <p id="profile-address-error" class="error-message"></p>
                                        </div>
                                    </div>
                                    <button type="submit" class="button">Save Changes</button>
                                    <button type="reset" class="button button-light">Reset</button>
                                </fieldset>
                            </form>
                        </div>
                        <div class="info-panel">
                            <fieldset>
                                <legend>Profile Summary</legend>
                                <div class="profile-circle">P</div>
                                <h3 id="profile-summary-name"><?= e($patient["name"]) ?></h3>
                                <p id="profile-summary-id">Patient ID: <?= e(codeId("PAT-", $patient["id"])) ?></p>
                                <p id="profile-message" class="success-message"></p>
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
