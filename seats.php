<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_login();

$showId = filter_input(INPUT_GET, 'show_id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT s.*, m.title FROM shows s JOIN movies m ON m.movie_id=s.movie_id WHERE s.show_id=? AND s.show_date >= CURDATE()");
$stmt->execute([$showId ?: 0]);
$show = $stmt->fetch();
if (!$show) { http_response_code(404); exit('Show not found or already finished.'); }

$stmt = $pdo->prepare("SELECT seat_id, seat_number, seat_type FROM seats ORDER BY seat_number");
$stmt->execute();
$seats = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT seat_id FROM booking_seats WHERE show_id=?");
$stmt->execute([$show['show_id']]);
$booked = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));

$pageTitle = 'Select Seats';
require 'includes/header.php';
?>
<section class="section narrow">
    <p class="eyebrow">STEP 1 OF 2</p>
    <h1>Select your seats</h1>
    <p class="muted"><?= e($show['title']) ?> · <?= date('d M Y', strtotime($show['show_date'])) ?> · <?= date('h:i A', strtotime($show['show_time'])) ?></p>
    <div class="seat-panel">
        <div class="screen">SCREEN THIS WAY</div>
        <form action="booking.php" method="post" id="seatForm">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="show_id" value="<?= (int)$show['show_id'] ?>">
            <div class="seat-grid">
            <?php foreach ($seats as $seat): $isBooked = in_array((int)$seat['seat_id'], $booked, true); ?>
                <label class="seat-label <?= $isBooked ? 'booked' : '' ?>">
                    <input type="checkbox" name="seats[]" value="<?= (int)$seat['seat_id'] ?>" <?= $isBooked ? 'disabled' : '' ?> data-price="<?= e((string)$show['ticket_price']) ?>">
                    <span><?= e($seat['seat_number']) ?></span>
                </label>
            <?php endforeach; ?>
            </div>
            <div class="seat-legend"><span><i class="legend available"></i>Available</span><span><i class="legend selected"></i>Selected</span><span><i class="legend booked"></i>Booked</span></div>
            <div class="booking-bar"><div><span class="muted">Selected seats</span><strong id="selectedCount">0</strong></div><div><span class="muted">Total amount</span><strong id="totalPrice">₹0.00</strong></div><button class="btn btn-primary" type="submit">Continue to booking</button></div>
        </form>
    </div>
</section>
<?php require 'includes/footer.php'; ?>
