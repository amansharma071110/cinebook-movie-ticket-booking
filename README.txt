CINEBOOK - MOVIE TICKET BOOKING SYSTEM (DBMS CA-2)
=================================================

TECH STACK
- Frontend: HTML, CSS, JavaScript
- Backend: PHP 8+
- Database: MySQL (XAMPP)
- Database administration: phpMyAdmin

SETUP ON WINDOWS
1. Install XAMPP from https://www.apachefriends.org/
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Extract this folder into:
   C:\xampp\htdocs\MovieTicketBooking
4. Open http://localhost/phpmyadmin
5. Click Import, choose database.sql from this folder, and click Import/Go.
   (Alternatively open the SQL tab and paste database.sql.)
6. Check config/database.php:
   host = 127.0.0.1, database = MovieBookingDB, user = root, password = ''
   This is the default XAMPP setup. If your MySQL root password is different,
   update $pass in that file.
7. Open:
   http://localhost/MovieTicketBooking/

FIRST USE
1. Click Sign up and create a customer account.
2. Log in.
3. Choose a movie and an available show.
4. Select one or more seats and continue.
5. View the confirmation and My Bookings page.

MAKE YOUR ACCOUNT AN ADMIN
1. Register and log in once through the website.
2. Open phpMyAdmin > MovieBookingDB > SQL.
3. Run this query with your own registered email:
   UPDATE users SET role='admin' WHERE email='your-email@example.com';
4. Log out and log in again.
5. The Admin link will appear in the top navigation.
6. Admin can add movies, add show timings, and hide/reactivate movies.

IMPORTANT
- This is an educational/local demo. It does not take real payments.
- Do not expose this XAMPP development setup directly to the public internet.
- The app uses prepared SQL statements, password hashing, CSRF tokens,
  database transactions, and a unique (show_id, seat_id) constraint to prevent
  the same seat being booked twice for one show.
- Google Fonts are optional; the site still works if internet is unavailable.
