# MediConnect centralized database MVC (Patient, Doctor, Admin)

## XAMPP setup
1. Extract the `MediConnect-Final-Merged` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP. Use phpMyAdmin at http://localhost/phpmyadmin/.
3. For a new installation, import `Database/mediconnect.sql`. For an existing `mediconnect_patient_lab` database, export a backup first and import `Database/migration.sql` instead. Neither script drops any table. Both target the same database, `mediconnect_patient_lab`. The upgrade is intended for the schema supplied in MediConnect-Final.zip (MariaDB 10.4 syntax).
4. If needed, edit the four constants in `Database/db.php` (DB_HOST, DB_USER, DB_PASS, DB_NAME). If changing DB_NAME, also change CREATE DATABASE/USE in the SQL scripts before import. MySQLi and PDO use those same constants. Enable mysqli and pdo_mysql in PHP if they are disabled.
5. Set your own private `ADMIN_AUTH_CODE` in `Admin/Config/config.php` before registering an admin. The original classroom code was retained, but should be replaced. No account is seeded.
6. Open http://localhost/MediConnect-Final-Merged/ (or your chosen folder name). Select Admin, Doctor or Patient. The receptionist option is unavailable because neither archive contains that module.

## Shared workflow (use separate browser profiles for simultaneous roles)
- Admin: open Admin login > Register here; register with your configured authorization code, then sign in with Admin ID and password.
- Doctor: register through Doctor > Registration. New doctor accounts are Pending and inactive. Admin verifies the doctor on Dashboard. Doctor can then sign in and save a schedule covering one of the original patient slots (09:00, 10:00, 11:30, 14:00), with a matching day and visit type.
- Patient: register, sign in, select the verified doctor, and book an available appointment. Admin Dashboard shows the same appointment, with the same numeric ID displayed as A0001, etc.
- Doctor: open Schedule, confirm the appointment, and issue a prescription using the PAT- patient ID shown in the schedule. The patient can then view prescriptions and records. Admin reports include Pending, Confirmed, Completed and Cancelled appointments.
- Admin departments: use a department name that matches the doctor's specialty; matching appointments appear under that department. Otherwise they appear as Unassigned. This is a name-based mapping, not a new department foreign key.
- Admin Add Doctors creates a directory profile with a supplied doctor code, not a login account. Such profiles have no BMDC/password or saved schedule; as in the original Patient code, they can be booked without a schedule and have no doctor portal access. For an end-to-end workflow, register the doctor through Doctor Registration instead. Do not create both profiles for the same person.
- Admin Deactivate hides the doctor from patient booking and blocks access to the doctor portal without deleting historical records. Reactivate restores access for doctors with login credentials. Existing appointments are not automatically cancelled.

## Limitations and migration
- The uploaded SQL files define schema only; they contain no exported live admin, patient or appointment rows. Existing rows already in mediconnect_patient_lab are retained by the migration. Existing active doctors are marked Verified; inactive doctors are marked Rejected when the new column is first added. Existing data in a separate clinic_management or section_cc database is NOT automatically copied. Export and reconcile any such data separately, including ID conflicts.
- Doctor leave is validation only; billing is read-only; Receptionist is absent. Existing scheduling capacity checks are not fully transactional. The original doctor login attempt limit is session-based. Admin registration is classroom-oriented and must be restricted before deployment. Use fictional data only.
- PHP lint, JS syntax checks and limited local routing checks were performed. A full MySQL/MariaDB and browser test on XAMPP is still required (the execution environment lacks a database server and PHP MySQL drivers).
- See `CHANGE_LOG.md` and `MERGE_DIFF.txt` for exact integration changes. The existing module directory names are kept, including the nested Doctor Full Stack folder.
