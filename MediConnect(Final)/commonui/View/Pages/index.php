<?php require_once __DIR__ . "/../../Controller/HomeController.php"; ?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/Style.css">
        <script src="../JS/Script.js" defer></script>
        <title>Home | MediConnect</title>
    </head>
    <body>
        <div class="navbar">
                <div class="header">
                    <div class="logo" aria-hidden="true">+</div>
                    <h1>MediConnect</h1>
                </div>
                <div class="topnav">
                    <a href="index.php" class="active">Home</a>
                    <a href="#services">Services</a>
                    <a href="#doctors">Doctors</a>
                    <a href="#contact">Contact</a>
                    <a href="../../../Patient/View/Pages/Registration.php">Patient Registration</a>
                    <a href="login.php" class="login-btn">Sign In</a> 
                </div>
            </div>
        <div class="container">
            <main>
                <div class="welcome">
                    <div>
                        <h2>Care appointments made simple</h2>
                    </div>
                    <div class="welcome-box">
                        <h3>What you can do</h3>
                        <ul>
                            <li>Choose a doctor and request a visit</li>
                            <li>Check appointment status</li>
                            <li>Review prescriptions and bills</li>
                        </ul>
                    </div>
                </div>

                
                <section id="portals" aria-labelledby="portals-title">
                    <h2 id="portals-title">Choose Your Portal</h2>
                    <div class="portal-buttons">
                        <a href="../../../Patient/View/Pages/Registration.php" class="button portal-button">Patient</a>
                        <a href="../../../Doctor%20Full%20Stack/Doctor%20Full%20Stack/View/Pages/Login.php" class="button portal-button">Doctor</a>
                        <a href="login.php" class="button portal-button">Receptionist (unavailable)</a>
                        <a href="../../../Admin/View/Pages/AdminLogin.php" class="button portal-button">Admin</a>
                    </div>
                </section>

                <section id="services">
                    <h2>Our Services</h2>
                    <div class="cards">
                        <fieldset>
                            <legend>General Medicine</legend>
                            <p>Routine consultations and general health advice.</p>
                        </fieldset>
                        <fieldset>
                            <legend>Cardiology</legend>
                            <p>Heart health consultations and follow-up visits.</p>
                        </fieldset>
                        <fieldset>
                            <legend>Dermatology</legend>
                            <p>Skin and hair concerns with specialist guidance.</p>
                        </fieldset>
                        <fieldset>
                            <legend>Laboratory</legend>
                            <p>Example laboratory tests and reports.</p>
                        </fieldset>
                    </div>
                </section>

                <section id="doctors">
                    <h2>Meet Our Doctors</h2>
                    <p class="note">Doctors listed in the shared clinic database (classroom demonstration).</p>
                    <div class="table-scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>Doctor</th>
                                    <th>Specialty</th>
                                    <th>Consultation Fee</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($DoctorError != ""): ?>
                                    <tr><td colspan="3"><?= htmlspecialchars($DoctorError, ENT_QUOTES, 'UTF-8') ?></td></tr>
                                <?php elseif (empty($Doctors)): ?>
                                    <tr><td colspan="3">No doctors available.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($Doctors as $Doctor): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($Doctor['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                            <td><?= htmlspecialchars($Doctor['specialty'], ENT_QUOTES, 'UTF-8') ?></td>
                                            <td>BDT <?= number_format((float)$Doctor['fee'], 2) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section id="contact">
                    <h2>Contact Us</h2>
                    <fieldset>
                        <legend>Clinic Information</legend>
                        <p><strong>Address:</strong> Example Clinic Road, Dhaka, Bangladesh</p>
                        <p><strong>Phone:</strong> 01XXXXXXXXX (sample)</p>
                        <p><strong>Email:</strong> clinic@example.com (sample)</p>
                        <p class="note">These are placeholder contact details, not an operating clinic.</p>
                    </fieldset>
                </section>
            </main>

            <div class="footer">
                <p>&copy; 2026 Clinic Management System | Web Technologies Group Project</p>
                <p><a href="login.php">Login</a> | <a href="../../../Patient/View/Pages/Registration.php">Patient Registration</a></p>
            </div>
        </div>
    </body>
</html>
