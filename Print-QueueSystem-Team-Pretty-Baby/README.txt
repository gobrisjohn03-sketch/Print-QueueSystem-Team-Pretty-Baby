PRINT QUEUE SYSTEM - SORSU BULAN SCHOOL PROJECT

ONLINE HOST (cPanel or similar)
1. Create a MySQL database + user in the host's panel. Note host, user, password, database name.
2. phpMyAdmin > select that database > Import > database/printqueue.sql (it also creates the demo accounts).
3. Edit conn.php and replace DB_HOST, DB_USER, DB_PASSWORD, DB_NAME.
4. Upload everything into the site's public folder (public_html or htdocs). Delete the database folder afterwards.
5. Turn on the free SSL certificate and open the site with https://. If the site does not load, delete the https block in .htaccess.

XAMPP (local)
Copy to C:\xampp\htdocs\printqueue, import database/printqueue.sql into a database named printqueue,
and set conn.php to: new mysqli("localhost","root","","printqueue").

Demo accounts and passwords: see CREDENTIALS.txt (not part of the upload; change the passwords after first login).
Payments are a DEMO: no real money, no e-wallet numbers, no PINs. Cash is paid at the counter.
