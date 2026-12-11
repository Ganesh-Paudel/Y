Know1 | Task 12 | CS 305 / CIT 332
Name: Ganesh Paudel
Student ID: 903058831

LOCAL SETUP
1. Install XAMPP with PHP 8 and MySQLi. Start Apache and MySQL.
2. Place the project in C:\xampp\htdocs\login_project so login.php is directly
   inside that folder. On Linux use /opt/lampp/htdocs/login_project.
3. Visit http://localhost/phpmyadmin/ and select Import at the server level.
   Choose database/setup.sql and click Go. It creates user_auth, users and the
   demo account. Repeating the import preserves existing accounts and passwords.
4. Optionally import database/verify.sql to inspect the schema and confirm the
   student row has a 60-character bcrypt hash.
5. Open http://localhost/login_project/ in a browser.

LOCAL DEMO Credentials:
Username: admin
Password: admin123


Optional extra account
From the project folder in Windows Command Prompt run
C:\xampp\php\php.exe database\create_user.php
Use a new username. This utility calls password_hash() and inserts the
result with a prepared statement. The SQL import already supplies student.


Reflection (draft to personalize)
I learned how a PHP session carries a verified username across requests.
The part I found most challenging was protecting the dashboard when someone
opens its URL directly. Checking the session before sending HTML lets PHP
redirect that request, and destroying the session prevents access after logout.
