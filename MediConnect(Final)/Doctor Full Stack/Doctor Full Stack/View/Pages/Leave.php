<?php
require_once __DIR__ . "/../../Controller/LeaveController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Leave Application</title>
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
          <a href="Appointments.php">Appointments</a>
          <a href="Leave.php" class="active">Leave</a>
        </nav>
      </aside>

      <!-- Main Content -->
      <main class="main-content">
        <h1>Leave Application</h1>

        <form id="leaveForm" method="post" action="" enctype="multipart/form-data" novalidate>
<input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['doctor_csrf']) ?>">
          <!-- Leave Details Fieldset -->
          <fieldset>
            <legend>Leave Details</legend>

            <div class="row">
              <label for="leaveType">Leave Type:</label>
              <div class="field">
                <select id="leaveType" name="leaveType">
                  <option value="">-- Select Leave Type --</option>
                  <option value="Casual Leave" <?php if($LeaveType == "Casual Leave") echo "selected"; ?>>Casual Leave</option>
                  <option value="Sick Leave" <?php if($LeaveType == "Sick Leave") echo "selected"; ?>>Sick Leave</option>
                  <option value="Annual Leave" <?php if($LeaveType == "Annual Leave") echo "selected"; ?>>Annual Leave</option>
                  <option value="Emergency Leave" <?php if($LeaveType == "Emergency Leave") echo "selected"; ?>>Emergency Leave</option>
                </select>
                <span class="error" id="leaveTypeErr"><?php echo $LeaveTypeError; ?></span>
              </div>
            </div>

            <div class="row">
              <label for="fromDate">From Date:</label>
              <div class="field">
                <input type="date" id="fromDate" name="fromDate" value="<?php echo htmlspecialchars($FromDate); ?>" />
                <span class="error" id="fromDateErr"><?php echo $FromDateError; ?></span>
              </div>
            </div>

            <div class="row">
              <label for="toDate">To Date:</label>
              <div class="field">
                <input type="date" id="toDate" name="toDate" value="<?php echo htmlspecialchars($ToDate); ?>" />
                <span class="error" id="toDateErr"><?php echo $ToDateError; ?></span>
              </div>
            </div>

            <div class="row">
              <label for="reason">Reason:</label>
              <div class="field">
                <textarea
                  id="reason" name="reason"
                  rows="3"
                  placeholder="Explain the reason for leave"
                  maxlength="300"
                  oninput="updateCharCount()"><?php echo htmlspecialchars($Reason); ?></textarea>
                <span class="char-count" id="charCount"><?php echo strlen($Reason); ?> / 300 characters</span>
                <span class="error" id="reasonErr"><?php echo $ReasonError; ?></span>
              </div>
            </div>

            <div class="row">
              <label for="certificate">Medical Certificate:</label>
              <div class="field">
                <input
                  type="file"
                  id="certificate" name="certificate"
                  accept=".pdf,.jpg,.jpeg,.png"
                />
                <span class="hint"
                  >Required for sick leave longer than 3 days (PDF, JPG or PNG, up
                  to 2 MB)</span
                >
                <span class="error" id="certificateErr"><?php echo $CertificateError; ?></span>
              </div>
            </div>
          </fieldset>

          <!-- While You Are Away Fieldset -->
          <fieldset>
            <legend>While You Are Away</legend>

            <div class="row">
              <label for="subDoctor">Substitute Doctor:</label>
              <div class="field">
                <input
                  type="text"
                  id="subDoctor" name="subDoctor" value="<?php echo htmlspecialchars($SubDoctor); ?>"
                  placeholder="Full name of substitute"
                />
                <span class="error" id="subDoctorErr"><?php echo $SubDoctorError; ?></span>
              </div>
            </div>

            <div class="row">
              <label for="contactNumber">Contact Number:</label>
              <div class="field">
                <input
                  type="tel"
                  id="contactNumber" name="contactNumber" value="<?php echo htmlspecialchars($ContactNumber); ?>"
                  placeholder="e.g. 01712345678"
                  maxlength="11"
                />
                <span class="error" id="contactNumberErr"><?php echo $ContactNumberError; ?></span>
              </div>
            </div>
          </fieldset>

          <p class="message <?php echo $MessageClass; ?>" id="formMsg"><?php echo $Message; ?></p>

          <div class="buttons">
            <button type="submit" class="btn primary">Apply</button>
            <button type="button" class="btn secondary" onclick="window.location.href='Leave.php'">
              Reset
            </button>
          </div>
        </form>
      </main>
    </div>

    <script src="../JS/Leave.js"></script>
  </body>
</html>
