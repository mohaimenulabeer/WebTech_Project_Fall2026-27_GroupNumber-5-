<?php
require_once __DIR__ . "/../../Controller/AppointmentsController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Patient Appointments</title>
    <link rel="stylesheet" href="../Design/Design.css" />
  </head>
  <body>
    <div class="app-layout">
      <!-- Sidebar -->
      <aside class="sidebar">
        <div class="brand">
          <h2>Doctor Portal</h2>
          <p>Hospital Management System</p>
        </div>
        <nav class="sidebar-nav">
          <a href="../../../../commonui/View/Pages/index.php">Home</a>
          <form method="post" action="Login.php"><input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['doctor_csrf']) ?>"><button name="doctor_logout" value="1">Logout</button></form>
          <a href="Registration.php">Registration</a>
          <a href="Prescription.php">Prescription</a>
          <a href="Schedule.php">Schedule</a>
          <a href="Appointments.php" class="active">Appointments</a>
          <a href="Leave.php">Leave</a>
        </nav>
      </aside>

      <!-- Main Content -->
      <main class="main-content">
        <h1>Patient Appointments</h1>
<?php foreach ($appointments as $a): ?>
<p><?= htmlspecialchars('PAT-'.str_pad($a['patient_id'],5,'0',STR_PAD_LEFT).' | '.$a['name'].' | '.$a['visit_date'].' '.$a['visit_time'].' | '.$a['status']) ?></p>
<?php if(in_array($a['status'], ['Pending','Confirmed'])): ?>
<form method="post"><input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['doctor_csrf']) ?>"><input type="hidden" name="appointment_id" value="<?= (int)$a['id'] ?>">
<?php if($a['status']==='Pending'): ?><button name="appointment_action" value="Confirmed">Confirm</button><?php else: ?><button name="appointment_action" value="Completed">Complete</button><?php endif; ?>
<button name="appointment_action" value="Cancelled">Cancel</button></form>
<?php endif; endforeach; ?>
      </main>
    </div>
  </body>
</html>
