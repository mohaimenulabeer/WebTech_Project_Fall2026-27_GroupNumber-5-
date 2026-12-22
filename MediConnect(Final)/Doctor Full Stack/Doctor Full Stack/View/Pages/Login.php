<?php
require_once __DIR__ . "/../../Controller/LoginController.php";
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Doctor Login</title>
  <link rel="stylesheet" href="../Design/Design.css" />
</head>

<body>
  <div class="app-layout">
    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="brand">
        <h2>Doctor Portal</h2>
        <p>Medi Connect</p>
      </div>
      <nav class="sidebar-nav">
        <a href="../../../../commonui/View/Pages/index.php">Home</a>
        <a href="Login.php" class="active">Login</a>
        <a href="Registration.php">Registration</a>
        <a href="Prescription.php">Prescription</a>
        <a href="Schedule.php">Schedule</a>
        <a href="Appointments.php">Appointments</a>
        <a href="Leave.php">Leave</a>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <h1>Doctor Login</h1>

      <form id="loginForm" method="post" action="" novalidate>
        <fieldset>
          <legend>Sign In</legend>

          <div class="row">
            <label for="bmdc">BMDC Reg. No:</label>
            <div class="field">
              <input type="text" id="bmdc" name="bmdc" value="<?php echo htmlspecialchars($Bmdc); ?>" placeholder="e.g. A-12345" autocomplete="off" />
              <span class="error" id="bmdcErr"><?php echo $BmdcError; ?></span>
            </div>
          </div>

          <div class="row">
            <label for="password">Password:</label>
            <div class="field">
              <input type="password" id="password" name="password" placeholder="Enter password" />
              <label class="inline"><input type="checkbox" id="showPass" onclick="togglePassword()" />
                Show password</label>
              <span class="error" id="passErr"><?php echo $PasswordError; ?></span>
            </div>
          </div>

          <div class="row">
            <label for="chamber">Login To:</label>
            <div class="field">
              <select id="chamber" name="chamber">
                <option value="">-- Select Chamber --</option>
                <option value="main" <?php if($Chamber == "main") echo "selected"; ?>>Main Hospital</option>
                <option value="city" <?php if($Chamber == "city") echo "selected"; ?>>City Chamber</option>
                <option value="online" <?php if($Chamber == "online") echo "selected"; ?>>Online Chamber</option>
              </select>
              <span class="error" id="chamberErr"><?php echo $ChamberError; ?></span>
            </div>
          </div>
        </fieldset>

        <p class="note attempts-note" id="attemptInfo"><?php echo $AttemptInfo; ?></p>
        <p class="message <?php echo $MessageClass; ?>" id="formMsg"><?php echo $Message; ?></p>

        <div class="buttons">
          <button type="submit" id="loginBtn" class="btn primary" <?php if($_SESSION["attempts"] == 0) echo "disabled"; ?>>Login</button>
          <button type="button" class="btn secondary" onclick="window.location.href='Login.php'">
            Reset
          </button>
        </div>

        <p class="note">
          New doctor? <a href="Registration.php">Register here</a>
        </p>
      </form>
    </main>
  </div>

  <script src="../JS/Login.js"></script>
</body>

</html>