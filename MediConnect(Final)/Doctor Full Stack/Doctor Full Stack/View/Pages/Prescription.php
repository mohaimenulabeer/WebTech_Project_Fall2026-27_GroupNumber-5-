<?php
require_once __DIR__ . "/../../Controller/PrescriptionController.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Write Prescription</title>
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
          <a href="Prescription.php" class="active">Prescription</a>
          <a href="Schedule.php">Schedule</a>
          <a href="Appointments.php">Appointments</a>
          <a href="Leave.php">Leave</a>
        </nav>
      </aside>

      <!-- Main Content -->
      <main class="main-content">
        <h1>Write Prescription</h1>

        <form
          id="prescriptionForm" method="post" action=""
          novalidate
        >
<input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['doctor_csrf']) ?>">
          <!-- Patient Fieldset -->
          <fieldset>
            <legend>Patient</legend>

            <div class="row">
              <label for="patientId">Patient ID:</label>
              <div class="field">
                <input
                  type="text"
                  id="patientId" name="patientId" value="<?php echo htmlspecialchars($PatientId); ?>"
                  placeholder="e.g. PAT-00001"
                  autocomplete="off"
                  oninput="clearPatient()" onblur="lookupPatient()"
                />
                <span class="hint" id="patientStatus" aria-live="polite"></span>
                <span class="error" id="patientIdErr"><?php echo $PatientIdError; ?></span>
              </div>
            </div>

            <div class="row">
              <label for="patientName">Patient Name:</label>
              <div class="field">
                <input
                  type="text"
                  id="patientName" name="patientName" value="<?php echo htmlspecialchars($PatientName); ?>"
                  placeholder="Enter full name"
                />
                <span class="error" id="patientNameErr"><?php echo $PatientNameError; ?></span>
              </div>
            </div>

            <div class="row">
              <label for="age">Age:</label>
              <div class="field">
                <input type="number" id="age" name="age" value="<?php echo htmlspecialchars($Age); ?>" min="1" max="120" />
                <span class="error" id="ageErr"><?php echo $AgeError; ?></span>
              </div>
            </div>

            <div class="row">
              <label for="diagnosis">Diagnosis:</label>
              <div class="field">
                <textarea
                  id="diagnosis" name="diagnosis"
                  rows="3"
                  placeholder="e.g. Viral fever with sore throat"><?php echo htmlspecialchars($Diagnosis); ?></textarea>
                <span class="error" id="diagnosisErr"><?php echo $DiagnosisError; ?></span>
              </div>
            </div>
          </fieldset>

          <!-- Medicine Fieldset -->
          <fieldset>
            <legend>Medicine</legend>

            <div class="row">
              <label for="medicineName">Medicine Name:</label>
              <div class="field">
                <input
                  type="text"
                  id="medicineName" name="medicineName" value="<?php echo htmlspecialchars($MedicineName); ?>"
                  placeholder="e.g. Napa 500"
                />
                <span class="error" id="medicineNameErr"><?php echo $MedicineNameError; ?></span>
              </div>
            </div>

            <div class="row">
              <label for="dosage">Dosage:</label>
              <div class="field">
                <input type="text" id="dosage" name="dosage" value="<?php echo htmlspecialchars($Dosage); ?>" placeholder="e.g. 1+0+1" />
                <span class="hint">Morning + Noon + Night, each 0, 1 or 2</span>
                <span class="error" id="dosageErr"><?php echo $DosageError; ?></span>
              </div>
            </div>

            <div class="row">
              <label for="duration">Duration (days):</label>
              <div class="field">
                <input
                  type="number"
                  id="duration" name="duration" value="<?php echo htmlspecialchars($Duration); ?>"
                  placeholder="1 - 90"
                  min="1"
                  max="90"
                />
                <span class="error" id="durationErr"><?php echo $DurationError; ?></span>
              </div>
            </div>

            <div class="row">
              <label>Take:</label>
              <div class="field">
                <div class="radio-group">
                  <label
                    ><input type="radio" name="take" value="Before meal" <?php if($Take == "Before meal") echo "checked"; ?> />
                    Before meal</label
                  >
                  <label
                    ><input type="radio" name="take" value="After meal" <?php if($Take == "After meal") echo "checked"; ?> />
                    After meal</label
                  >
                </div>
                <span class="error" id="takeErr"><?php echo $TakeError; ?></span>
              </div>
            </div>

            <div class="row">
              <label>Tests Advised:</label>
              <div class="field">
                <div class="check-group">
                  <label
                    ><input type="checkbox" name="tests[]" value="CBC" <?php if(in_array("CBC", $Tests)) echo "checked"; ?> />
                    CBC</label
                  >
                  <label
                    ><input type="checkbox" name="tests[]" value="X-Ray" <?php if(in_array("X-Ray", $Tests)) echo "checked"; ?> />
                    X-Ray</label
                  >
                  <label
                    ><input type="checkbox" name="tests[]" value="ECG" <?php if(in_array("ECG", $Tests)) echo "checked"; ?> />
                    ECG</label
                  >
                  <label
                    ><input type="checkbox" name="tests[]" value="Blood Sugar" <?php if(in_array("Blood Sugar", $Tests)) echo "checked"; ?> />
                    Blood Sugar</label
                  >
                </div>
                <span class="hint">Optional</span>
              </div>
            </div>
          </fieldset>

          <!-- Follow-up Fieldset -->
          <fieldset>
            <legend>Follow-up</legend>

            <div class="row">
              <label>Follow-up Needed:</label>
              <div class="field">
                <div class="radio-group">
                  <label
                    ><input type="radio" name="followup" value="Yes" <?php if($Followup == "Yes") echo "checked"; ?> />
                    Yes</label
                  >
                  <label
                    ><input type="radio" name="followup" value="No" <?php if($Followup == "No") echo "checked"; ?> /> No</label
                  >
                </div>
                <span class="error" id="followupErr"><?php echo $FollowupError; ?></span>
              </div>
            </div>
          </fieldset>

          <p class="message <?php echo $MessageClass; ?>" id="formMsg"><?php echo $Message; ?></p>

          <div class="buttons">
            <button type="submit" class="btn primary">Save Prescription</button>
            <button type="button" class="btn secondary" onclick="window.location.href='Prescription.php'">
              Reset
            </button>
          </div>
        </form>
      </main>
    </div>
    <script src="../JS/LookupPatient.js"></script>
  </body>
</html>
