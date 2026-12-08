# StudyTrack setup (XAMPP)

1. Copy this folder into `C:\xampp\htdocs\` so you have `C:\xampp\htdocs\student-task-tracker\`.
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Go to http://localhost/phpmyadmin, open the **Import** tab, choose `database/student_tracker.sql`, and click Import.
4. Open http://localhost/student-task-tracker/ and register an account.

If you rename the folder, change `BASE_URL` in `includes/db_connect.php`.
If your MySQL root user has a password, set it in the same file.
