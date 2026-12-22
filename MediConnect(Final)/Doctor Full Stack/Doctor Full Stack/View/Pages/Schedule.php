<?php
require_once __DIR__ . "/../../Controller/ScheduleController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Set Consultation Schedule</title>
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
          <a href="Schedule.php" class="active">Schedule</a>
          <a href="Appointments.php">Appointments</a>
          <a href="Leave.php">Leave</a>
        </nav>
      </aside>

      <!-- Main Content -->
      <main class="main-content">
        <h1>Set Consultation Schedule</h1>

        <form
          id="scheduleForm" method="post" action=""
          novalidate
        >
<input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['doctor_csrf']) ?>">
          <!-- Chamber and Day Fieldset -->
          <fieldset>
            <legend>Chamber and Day</legend>

            <div class="row">
              <label for="chamberRoom">Chamber Room:</label>
              <div class="field">
                <input
                  type="text"
                  id="chamberRoom" name="chamberRoom" value="<?php echo htmlspecialchars($ChamberRoom); ?>"
                  placeholder="e.g. R-204"
                  autocomplete="off"
                />
                <span class="error" id="chamberRoomErr"><?php echo $ChamberRoomError; ?></span>
              </div>
            </div>

            <div class="row">
              <label for="day">Day:</label>
              <div class="field">
                <select id="day" name="day">
                  <option value="">-- Select Day --</option>
                  <option value="Saturday" <?php if($Day == "Saturday") echo "selected"; ?>>Saturday</option>
                  <option value="Sunday" <?php if($Day == "Sunday") echo "selected"; ?>>Sunday</option>
                  <option value="Monday" <?php if($Day == "Monday") echo "selected"; ?>>Monday</option>
                  <option value="Tuesday" <?php if($Day == "Tuesday") echo "selected"; ?>>Tuesday</option>
                  <option value="Wednesday" <?php if($Day == "Wednesday") echo "selected"; ?>>Wednesday</option>
                  <option value="Thursday" <?php if($Day == "Thursday") echo "selected"; ?>>Thursday</option>
                  <option value="Friday" <?php if($Day == "Friday") echo "selected"; ?>>Friday</option>
                </select>
                <span class="error" id="dayErr"><?php echo $DayError; ?></span>
              </div>
            </div>

            <div class="row">
              <label>Visit Mode:</label>
              <div class="field">
                <div class="check-group">
                  <label
                    ><input type="checkbox" name="visitMode[]" value="In-person" <?php if(in_array("In-person", $VisitMode)) echo "checked"; ?> />
                    In-person</label
                  >
                  <label
                    ><input type="checkbox" name="visitMode[]" value="Online" <?php if(in_array("Online", $VisitMode)) echo "checked"; ?> />
                    Online</label
                  >
                </div>
                <span class="error" id="visitModeErr"><?php echo $VisitModeError; ?></span>
              </div>
            </div>
          </fieldset>

          <!-- Time and Patients Fieldset -->
          <fieldset>
            <legend>Time and Patients</legend>

            <div class="row">
              <label for="startTime">Start Time:</label>
              <div class="field">
                <input type="time" id="startTime" name="startTime" value="<?php echo htmlspecialchars($StartTime); ?>" />
                <span class="error" id="startTimeErr"><?php echo $StartTimeError; ?></span>
              </div>
            </div>

            <div class="row">
              <label for="endTime">End Time:</label>
              <div class="field">
                <input type="time" id="endTime" name="endTime" value="<?php echo htmlspecialchars($EndTime); ?>" />
                <span class="hint"
                  >Hospital hours 08:00 - 23:00, one session is 1 - 6 hours</span
                >
                <span class="error" id="endTimeErr"><?php echo $EndTimeError; ?></span>
              </div>
            </div>

            <div class="row">
              <label for="timePerPatient">Time per Patient:</label>
              <div class="field">
                <select id="timePerPatient" name="timePerPatient">
                  <option value="">-- Select --</option>
                  <option value="10" <?php if($TimePerPatient == "10") echo "selected"; ?>>10 minutes</option>
                  <option value="15" <?php if($TimePerPatient == "15") echo "selected"; ?>>15 minutes</option>
                  <option value="20" <?php if($TimePerPatient == "20") echo "selected"; ?>>20 minutes</option>
                  <option value="30" <?php if($TimePerPatient == "30") echo "selected"; ?>>30 minutes</option>
                </select>
                <span class="error" id="timePerPatientErr"><?php echo $TimePerPatientError; ?></span>
              </div>
            </div>

            <div class="row">
              <label for="maxPatients">Max Patients:</label>
              <div class="field">
                <input
                  type="number"
                  id="maxPatients" name="maxPatients" value="<?php echo htmlspecialchars($MaxPatients); ?>"
                  placeholder="1 - 40"
                  min="1"
                  max="40"
                />
                <span class="error" id="maxPatientsErr"><?php echo $MaxPatientsError; ?></span>
              </div>
            </div>

            <div class="row">
              <label for="fee">Consultation Fee (BDT):</label>
              <div class="field">
                <input
                  type="number"
                  id="fee" name="fee" value="<?php echo htmlspecialchars($Fee); ?>"
                  placeholder="300 - 5000"
                  min="300"
                  max="5000"
                />
                <span class="error" id="feeErr"><?php echo $FeeError; ?></span>
              </div>
            </div>
          </fieldset>

          <p class="message <?php echo $MessageClass; ?>" id="formMsg"><?php echo $Message; ?></p>

          <div class="buttons">
            <button type="submit" class="btn primary">Save Schedule</button>
            <button type="button" class="btn secondary" onclick="window.location.href='Schedule.php'">
              Reset
            </button>
          </div>
        </form>
<h2>Patient appointments</h2>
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
