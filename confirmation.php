<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_login();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT b.*, m.title, s.show_date, s.show_time, GROUP_CONCAT(se.seat_number ORDER BY se.seat_number SEPARATOR ', ') AS seat_list
FROM bookings b
JOIN shows s ON s.show_id=b.show_id
JOIN movies m ON m.movie_id=s.movie_id
JOIN booking_seats bs ON bs.booking_id=b.booking_id
JOIN seats se ON se.seat_id=bs.seat_id
WHERE b.booking_id=? AND b.user_id=?
GROUP BY b.booking_id");
$stmt->execute([$id ?: 0, $_SESSION['user']['user_id']]);
$booking = $stmt->fetch();
if (!$booking) { http_response_code(404); exit('Booking not found.'); }

$pageTitle = 'Booking Confirmed';
require 'includes/header.php';
?>
<section class="section narrow">
    <div class="confirmation">
        <div class="success-icon">✓</div>
        <p class="eyebrow">BOOKING CONFIRMED</p>
        <h1>Your movie plan is set!</h1>
        <p class="muted">Booking reference #<?= (int)$booking['booking_id'] ?></p>
        <div class="ticket">
            <div class="ticket-top"><span>CINEBOOK</span><span>ADMIT ONE</span></div>
            <h2><?= e($booking['title']) ?></h2>
            <div class="ticket-grid">
                <div><small>DATE</small><strong><?= date('d M Y', strtotime($booking['show_date'])) ?></strong></div>
                <div><small>TIME</small><strong><?= date('h:i A', strtotime($booking['show_time'])) ?></strong></div>
                <div><small>SEATS</small><strong><?= e($booking['seat_list']) ?></strong></div>
                <div><small>TOTAL</small><strong>₹<?= number_format((float)$booking['total_amount'], 2) ?></strong></div>
            </div>
            <div class="ticket-bottom">Enjoy the show · Please arrive a little early</div>
        </div>
        <a class="btn btn-primary" href="mybookings.php">View my bookings</a>
    </div>
</section>
<?php require 'includes/footer.php'; ?>
