CREATE DATABASE IF NOT EXISTS MovieBookingDB CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE MovieBookingDB;

CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS movies (
    movie_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(120) NOT NULL,
    genre VARCHAR(60) NOT NULL,
    duration INT NOT NULL,
    language VARCHAR(40) NOT NULL DEFAULT 'Hindi',
    description TEXT,
    poster_color VARCHAR(20) NOT NULL DEFAULT '#5b21b6',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS shows (
    show_id INT AUTO_INCREMENT PRIMARY KEY,
    movie_id INT NOT NULL,
    show_date DATE NOT NULL,
    show_time TIME NOT NULL,
    ticket_price DECIMAL(8,2) NOT NULL,
    CONSTRAINT fk_shows_movie FOREIGN KEY (movie_id) REFERENCES movies(movie_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS seats (
    seat_id INT AUTO_INCREMENT PRIMARY KEY,
    seat_number VARCHAR(8) NOT NULL UNIQUE,
    seat_type ENUM('Regular','Premium') NOT NULL DEFAULT 'Regular'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    show_id INT NOT NULL,
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('Confirmed','Cancelled') NOT NULL DEFAULT 'Confirmed',
    CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users(user_id),
    CONSTRAINT fk_bookings_show FOREIGN KEY (show_id) REFERENCES shows(show_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS booking_seats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    show_id INT NOT NULL,
    seat_id INT NOT NULL,
    CONSTRAINT fk_bs_booking FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE,
    CONSTRAINT fk_bs_show FOREIGN KEY (show_id) REFERENCES shows(show_id),
    CONSTRAINT fk_bs_seat FOREIGN KEY (seat_id) REFERENCES seats(seat_id),
    CONSTRAINT uq_show_seat UNIQUE (show_id, seat_id)
) ENGINE=InnoDB;

INSERT INTO movies (title, genre, duration, language, description, poster_color) VALUES
('Interstellar', 'Sci-Fi / Adventure', 169, 'English', 'A team travels beyond this galaxy to find a future for humanity.', '#6d3c91'),
('The Dark Knight', 'Action / Crime', 152, 'English', 'A masked hero faces a dangerous challenge in Gotham City.', '#24435f'),
('3 Idiots', 'Comedy / Drama', 170, 'Hindi', 'Three friends discover learning, friendship and the meaning of success.', '#b65c34')
ON DUPLICATE KEY UPDATE title=VALUES(title);

INSERT INTO seats (seat_number, seat_type) VALUES
('A1','Regular'),('A2','Regular'),('A3','Regular'),('A4','Regular'),('A5','Regular'),('A6','Regular'),('A7','Regular'),('A8','Regular'),
('B1','Regular'),('B2','Regular'),('B3','Regular'),('B4','Regular'),('B5','Regular'),('B6','Regular'),('B7','Regular'),('B8','Regular'),
('C1','Premium'),('C2','Premium'),('C3','Premium'),('C4','Premium'),('C5','Premium'),('C6','Premium'),('C7','Premium'),('C8','Premium'),
('D1','Premium'),('D2','Premium'),('D3','Premium'),('D4','Premium'),('D5','Premium'),('D6','Premium'),('D7','Premium'),('D8','Premium')
ON DUPLICATE KEY UPDATE seat_number=VALUES(seat_number);

-- Sample shows are created for today and the next two days.
INSERT INTO shows (movie_id, show_date, show_time, ticket_price)
SELECT movie_id, CURDATE(), '18:30:00', 180.00 FROM movies WHERE title='Interstellar'
AND NOT EXISTS (SELECT 1 FROM shows WHERE movie_id=movies.movie_id AND show_date=CURDATE() AND show_time='18:30:00');

INSERT INTO shows (movie_id, show_date, show_time, ticket_price)
SELECT movie_id, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '20:00:00', 200.00 FROM movies WHERE title='The Dark Knight'
AND NOT EXISTS (SELECT 1 FROM shows WHERE movie_id=movies.movie_id AND show_date=DATE_ADD(CURDATE(), INTERVAL 1 DAY) AND show_time='20:00:00');

INSERT INTO shows (movie_id, show_date, show_time, ticket_price)
SELECT movie_id, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '17:00:00', 150.00 FROM movies WHERE title='3 Idiots'
AND NOT EXISTS (SELECT 1 FROM shows WHERE movie_id=movies.movie_id AND show_date=DATE_ADD(CURDATE(), INTERVAL 2 DAY) AND show_time='17:00:00');

-- Create the first admin after importing the database:
-- Register normally through the website, then run this query using that email:
-- UPDATE users SET role='admin' WHERE email='your-email@example.com';
