# CineBook — Movie Ticket Booking (DBMS CA-2)

Colorful dark-theme PHP + MySQL cinema booking demo.

## Features
- Registration, login, logout with password hashing
- Movie listing and search
- Show selection and interactive seat selection
- Server-side ticket total calculation
- Booking confirmation and booking history
- Admin dashboard: add movies, add shows, activate/hide movies
- Prepared statements, CSRF tokens, transactions, unique show-seat constraint

## Stack
PHP 8+, MySQL/MariaDB, HTML, CSS, JavaScript. No paid API required.

## Local setup with XAMPP
1. Install XAMPP and start Apache + MySQL.
2. Copy this folder to `C:\xampp\htdocs\MovieTicketBooking`.
3. Open `http://localhost/phpmyadmin/`.
4. Import `database.sql` using the Import tab.
5. Open `http://localhost/MovieTicketBooking/`.
6. Register and test a booking.

Default local DB: host `127.0.0.1`, database `MovieBookingDB`, user `root`, blank password. If different, create `config/local.php` using `config/local.example.php`.

## Free live hosting: InfinityFree + MySQL
GitHub stores your source code; InfinityFree runs PHP and provides MySQL. GitHub Pages itself cannot run PHP.

1. Create an account at https://www.infinityfree.com/ and create a free subdomain.
2. In the hosting Control Panel, open **MySQL Databases** and create a database.
3. Copy the exact database host, database name, username and password shown in the panel. Do not assume the host is `localhost`.
4. Open the hosting phpMyAdmin and import `database.sql`.
5. Copy `config/local.example.php` to `config/local.php` on your computer and enter the hosting database credentials. Keep `local.php` private; it is ignored by Git.
6. Upload the project files to the hosting account's `htdocs` folder using its File Manager or FTP. Upload `config/local.php` separately to `htdocs/config/`.
7. Visit your free subdomain over HTTPS and test the complete booking flow.

The host's MySQL database is meant to be accessed by PHP running on its servers. Test locally with XAMPP's own MySQL, then test the hosted site.

## Put code on GitHub
1. Create a Public repository named `cinebook-movie-ticket-booking`.
2. Extract this ZIP. Upload the project files/folders (not the outer ZIP) using **Add file → Upload files** or GitHub Desktop.
3. Commit to `main`.
4. Never upload `config/local.php`, database passwords, or private keys.
5. Upload the same project files separately to InfinityFree `htdocs`. GitHub Pages is not the PHP host.

## Make your account an admin
1. Register normally through the website.
2. In phpMyAdmin, select your database and run:
   `UPDATE users SET role='admin' WHERE email='your-email@example.com';`
3. Log out and log in again. The Admin link will appear.

## Notes
- Educational demo only; no real payments are processed.
- Use test data only; do not store payment-card data.
- Free hosting has resource limits and terms can change. Keep your own database exports/backups.
- Never publish database credentials in a public repository.
