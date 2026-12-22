CLINIC MANAGEMENT SYSTEM - ADMIN (PHP + MYSQL)

This module is now integrated into MediConnect. Do not install a separate Admin database.
See ../README.md for XAMPP setup and shared workflow, and ../CHANGE_LOG.md for all changes.

Admin uses Model/AdminModel.php for PDO SQL queries, Controller/ for validation and request logic,
View/Pages/ for HTML/PHP rendering, and View/Design, View/JS and View/Images for original assets.
Config/database.php reads the central ../Database/db.php settings (relative to the Admin folder).
Config/config.php retains the admin authorization code and session/captcha/CSRF helpers.

Login with Admin ID and password; use the configured authorization code for registration.
Admin ID availability uses the original XMLHttpRequest plain-text response (no JSON).
The dashboard reads central patient, doctor and appointment records. Doctor verification controls
availability in the patient portal. Deactivation retains history and can be reversed.
Department reports match department name to doctor specialty. No matching department = Unassigned.
Admin-added directory profiles are not doctor login accounts. For a login account, use Doctor Registration.
No real data should be used in this classroom project. Change the authorization code before use.
