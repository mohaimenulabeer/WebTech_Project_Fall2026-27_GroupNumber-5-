<?php require_once __DIR__ . "/../../Controller/LoginController.php"; ?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/Style.css">
    <script src="../JS/Script.js" defer></script>
    <title>Login | MediConnect</title>
</head>

<body>

    <!-- Login Header -->
    <div class="navbar">
        <div class="header">
            <div class="logo" aria-hidden= "true">+</div>
            <h1>MediConnect</h1>
        </div>
        <a href="index.php" class="login-back">
             &larr; Back to Home
        </a>
    </div>

    <div class="container login-container">

        <main>

            <section class="login-introduction">
                <h2>Welcome Back</h2>
                <p>Choose your user role to open the corresponding secure login page.</p>
            </section>

            <form action="login.php" method="post">
                <fieldset>
                    <legend>Select User Role</legend>
                    <label for="Role">User Role</label>
                    <select id="Role" name="Role" required>
                        <option value="">Select Role</option>
                        <option value="patient">Patient</option>
                        <option value="doctor">Doctor</option>
                        <option disabled>Receptionist (not integrated)</option>
                        <option value="admin">Admin</option>
                    </select>
                    <?php if ($RoleError != ""): ?>
                        <p role="alert"><?= htmlspecialchars($RoleError, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                    <button type="submit" class="button">Continue</button>
                </fieldset>
            </form>

            <div class="login-help">
                <p>
                    <strong>New Patient?</strong>
                    <a href="../../../Patient/View/Pages/Registration.php">
                        Create a patient account 
                    </a>
                </p>

            </div>

        </main>

        <div class="footer">
            <p>&copy; 2026 MediConnect | Web Technologies Group Project</p>
            <p><a href="index.php">Back to Home</a></p>
        </div>

    </div>

</body>
</html>
