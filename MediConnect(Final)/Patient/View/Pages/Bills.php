<?php
define("PATIENT_PAGE", true);
require_once __DIR__ . "/../../Controller/BillsController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/patient.css">
        <script src="../JS/patient.js" defer></script>
        <title>Bills & Payments | MediConnect</title>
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
                    <a href="MedicalRecords.php">Medical Records</a>
                    <a href="Prescriptions.php">Prescriptions</a>
                    <a href="Bills.php" class="active">Bills & Payments</a>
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
                            <h2>Bills & Payments</h2>
                            <p class="note">Check invoices, payment status and print receipts.</p>
                        </div>
                    </div>

                    <div class="cards dashboard-cards">
                        <fieldset class="stat"><legend>Total Billed</legend><h3 id="bill-total"><?= e(money($total)) ?></h3></fieldset>
                        <fieldset class="stat"><legend>Paid</legend><h3 id="bill-paid"><?= e(money($paid)) ?></h3></fieldset>
                        <fieldset class="stat"><legend>Outstanding</legend><h3 id="bill-unpaid"><?= e(money($due)) ?></h3></fieldset>
                    </div>
                    <div class="content-columns records-columns">
                        <div class="main-panel">
                            <fieldset>
                                <legend>My Invoices</legend>
                                <div class="search-row">
                                    <div><label for="bill-search">Search</label><input type="text" id="bill-search" placeholder="Bill ID or service"></div>
                                    <div><label for="bill-filter">Status</label><select id="bill-filter"><option value="">All bills</option><option>Paid</option><option>Unpaid</option></select></div>
                                </div>
                                <div class="table-scroll">
                                    <table>
                                        <thead><tr><th>Bill ID</th><th>Service</th><th>Date</th><th>Amount</th><th>Status</th><th>Action</th></tr></thead>
                                        <tbody id="bills-table"><?php foreach ($bills as $r): ?><tr><td><?= e(codeId('B',$r['id'])) ?></td><td><?= e($r["service"]) ?></td><td><?= e($r["bill_date"]) ?></td><td><?= money($r["amount"]) ?></td><td><?= statusBadge($r["status"]) ?></td><td><a class="table-button" href="Bills.php?id=<?= e($r['id']) ?>">View</a></td></tr><?php endforeach; ?></tbody>
                                    </table>
                                </div>
                                <p id="bills-empty" class="note" <?= $bills ? "hidden" : "" ?>>No invoices found.</p>
                            </fieldset>
                        </div>
                        <div class="info-panel print-panel">
                            <fieldset>
                                <legend>Payment Summary / Receipt</legend>
                                <div id="bill-detail"><?php if ($detail): details(['Bill ID'=>codeId('B',$detail['id']), 'Service'=>$detail["service"] ?? "", 'Date'=>$detail["bill_date"] ?? "", 'Amount'=>money($detail['amount']), 'Status'=>$detail["status"] ?? "", 'Method'=>$detail["payment_method"] ?? ""]); else: ?><p>No record selected.</p><?php endif; ?></div>
                                
                                <button type="button" class="button button-light" id="bill-print"<?= !$detail ? " disabled" : "" ?>><?= ($detail && $detail["status"] === "Paid") ? "Print Receipt" : "Print Invoice" ?></button>
                                <p id="bills-message" class="success-message"></p>
                                <p class="note">Payment status is managed by clinic staff. No online payment gateway is included.</p>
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