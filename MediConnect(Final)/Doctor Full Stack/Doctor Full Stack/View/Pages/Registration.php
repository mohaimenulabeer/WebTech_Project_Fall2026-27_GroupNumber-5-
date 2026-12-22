<?php
require_once __DIR__ . "/../../Controller/RegistrationController.php";
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Doctor Registration</title>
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
        <a href="Login.php">Login</a>
        <a href="Registration.php" class="active">Registration</a>
        <a href="Prescription.php">Prescription</a>
        <a href="Schedule.php">Schedule</a>
        <a href="Appointments.php">Appointments</a>
        <a href="Leave.php">Leave</a>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <h1>Doctor Registration Form</h1>

      <form id="regForm" method="post" action="" novalidate>
        <fieldset>
          <legend>Personal Information</legend>

          <div class="row">
            <label for="fullName">Full Name:</label>
            <div class="field">
              <input type="text" id="fullName" name="fullName" value="<?php echo htmlspecialchars($FullName); ?>" placeholder="Enter full name" />
              <span class="error" id="fullNameErr"><?php echo $FullNameError; ?></span>
            </div>
          </div>

          <div class="row">
            <label for="email">Email:</label>
            <div class="field">
              <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($Email); ?>" placeholder="Enter email" />
              <span class="error" id="emailErr"><?php echo $EmailError; ?></span>
            </div>
          </div>

          <div class="row">
            <label for="phone">Phone:</label>
            <div class="field">
              <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($Phone); ?>" placeholder="e.g. 01712345678" maxlength="11" />
              <span class="error" id="phoneErr"><?php echo $PhoneError; ?></span>
            </div>
          </div>

          <div class="row">
            <label>Gender:</label>
            <div class="field">
              <div class="radio-group">
                <label><input type="radio" name="gender" value="Male" <?php if($Gender == "Male") echo "checked"; ?> /> Male</label>
                <label><input type="radio" name="gender" value="Female" <?php if($Gender == "Female") echo "checked"; ?> />
                  Female</label>
                <label><input type="radio" name="gender" value="Other" <?php if($Gender == "Other") echo "checked"; ?> />
                  Other</label>
              </div>
              <span class="error" id="genderErr"><?php echo $GenderError; ?></span>
            </div>
          </div>

          <div class="row">
            <label for="dob">Date of Birth:</label>
            <div class="field">
              <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($Dob); ?>" />
              <span class="error" id="dobErr"><?php echo $DobError; ?></span>
            </div>
          </div>
        </fieldset>

        <fieldset>
          <legend>Professional Information</legend>

          <div class="row">
            <label for="bmdc">BMDC Reg. No:</label>
            <div class="field">
              <input type="text" id="bmdc" name="bmdc" value="<?php echo htmlspecialchars($Bmdc); ?>" placeholder="e.g. A-12345" autocomplete="off" oninput="clearBmdcStatus()" onblur="checkBmdc()" />
              <span class="hint" id="bmdcStatus" aria-live="polite"></span>
              <span class="error" id="bmdcErr"><?php echo $BmdcError; ?></span>
            </div>
          </div>

          <div class="row">
            <label for="specialization">Specialization:</label>
            <div class="field">
              <select id="specialization" name="specialization">
                <option value="">-- Select Specialization --</option>
                <option <?php if($Specialization == "Medicine") echo "selected"; ?>>Medicine</option>
                <option <?php if($Specialization == "Cardiology") echo "selected"; ?>>Cardiology</option>
                <option <?php if($Specialization == "Neurology") echo "selected"; ?>>Neurology</option>
                <option <?php if($Specialization == "Orthopedics") echo "selected"; ?>>Orthopedics</option>
                <option <?php if($Specialization == "Pediatrics") echo "selected"; ?>>Pediatrics</option>
                <option <?php if($Specialization == "Gynecology") echo "selected"; ?>>Gynecology</option>
                <option <?php if($Specialization == "Dermatology") echo "selected"; ?>>Dermatology</option>
                <option <?php if($Specialization == "ENT") echo "selected"; ?>>ENT</option>
              </select>
              <span class="error" id="specializationErr"><?php echo $SpecializationError; ?></span>
            </div>
          </div>

          <div class="row">
            <label for="experience">Experience (years):</label>
            <div class="field">
              <input type="number" id="experience" name="experience" value="<?php echo htmlspecialchars($Experience); ?>" placeholder="0 - 50" min="0" max="50" />
              <span class="error" id="experienceErr"><?php echo $ExperienceError; ?></span>
            </div>
          </div>

          <div class="row">
            <label>Available Days:</label>
            <div class="field">
              <div class="check-group">
                <label><input type="checkbox" name="days[]" value="Sat" <?php if(in_array("Sat", $Days)) echo "checked"; ?> /> Sat</label>
                <label><input type="checkbox" name="days[]" value="Sun" <?php if(in_array("Sun", $Days)) echo "checked"; ?> /> Sun</label>
                <label><input type="checkbox" name="days[]" value="Mon" <?php if(in_array("Mon", $Days)) echo "checked"; ?> /> Mon</label>
                <label><input type="checkbox" name="days[]" value="Tue" <?php if(in_array("Tue", $Days)) echo "checked"; ?> /> Tue</label>
                <label><input type="checkbox" name="days[]" value="Wed" <?php if(in_array("Wed", $Days)) echo "checked"; ?> /> Wed</label>
                <label><input type="checkbox" name="days[]" value="Thu" <?php if(in_array("Thu", $Days)) echo "checked"; ?> /> Thu</label>
              </div>
              <span class="hint">Select at least 2 days</span>
              <span class="error" id="daysErr"><?php echo $DaysError; ?></span>
            </div>
          </div>
        </fieldset>

        <fieldset>
          <legend>Account</legend>

          <div class="row">
            <label for="username">Username:</label>
            <div class="field">
              <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($UserName); ?>" placeholder="4 - 15 characters" autocomplete="off" />
              <span class="error" id="usernameErr"><?php echo $UserNameError; ?></span>
            </div>
          </div>

          <div class="row">
            <label for="password">Password:</label>
            <div class="field">
              <input type="password" id="password" name="password" placeholder="Enter password" />
              <span class="hint">At least 8 characters with an uppercase letter, a lowercase
                letter and a number</span>
              <span class="error" id="passwordErr"><?php echo $PasswordError; ?></span>
            </div>
          </div>

          <div class="row">
            <label for="confirmPassword">Confirm Password:</label>
            <div class="field">
              <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Re-enter password" />
              <span class="error" id="confirmPasswordErr"><?php echo $ConfirmPasswordError; ?></span>
            </div>
          </div>
        </fieldset>

        <p class="message <?php echo $MessageClass; ?>" id="formMsg"><?php echo $Message; ?></p>

        <div class="buttons">
          <button type="submit" class="btn primary">Register</button>
          <button type="button" class="btn secondary" onclick="window.location.href='Registration.php'">
            Reset
          </button>
        </div>
      </form>
    </main>
  </div>
  <script src="../JS/CheckBmdc.js"></script>
</body>

</html>