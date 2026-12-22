<?php
define("PATIENT_PAGE", true);
require_once __DIR__ . "/../../Controller/LoginController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Patient Login | MediConnect</title><link rel="stylesheet" href="../Design/patient.css"></head>
<body>
<div class="navbar"><div class="header"><div class="logo" aria-hidden="true">+</div><h1><a href="../../../commonui/View/Pages/index.php">MediConnect</a></h1></div><a href="Registration.php">New Patient Registration</a></div>
<div class="patient-container"><div class="portal-layout"><div class="side-menu"><h2>Patient Portal</h2><a class="active" href="Login.php">Login</a><a href="Registration.php">Registration</a></div><main class="page-content">
<div class="page-heading"><p class="page-type">PATIENT PORTAL</p><h2>Patient Login</h2><p class="note">Sign in to access your appointments and clinic records.</p></div>
<?php if ($notice): ?><p class="success-message" role="status"><?= e($notice) ?></p><?php endif; ?>
<?php if ($errors): ?><ul class="error-message" role="alert"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul><?php endif; ?>
<div class="content-columns"><div class="main-panel"><form action="Login.php" method="post"><?= csrfField() ?><fieldset><legend>Account Information</legend><p><label for="email">Email Address</label><input id="email" name="email" type="email" value="<?= e($old['email'] ?? '') ?>" autocomplete="username" required></p><p><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required></p><p><label><input type="checkbox" name="remember" value="1" <?= $Remember ? "checked" : "" ?>> Remember Me (email only)</label></p><button type="submit" class="button">Login</button><a href="Registration.php" class="button button-light">Register</a></fieldset></form></div><div class="info-panel"><fieldset><legend>Classroom demo</legend><p>Use fictional information only.</p><p>Demo email: patient@example.com</p><p>Demo password: Patient@123</p></fieldset></div></div>
</main></div><div class="footer"><p>&copy; 2026 MediConnect | Web Technologies Group Project</p></div></div></body></html>
