<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php'); exit;
}
verify_csrf();

$showId = filter_input(INPUT_POST, 'show_id', FILTER_VALIDATE_INT);
$seatIds = $_POST['seats'] ?? [];
if (!$showId || !is_array($seatIds) || count($seatIds) < 1 || count($seatIds) > 10) {
    flash('Please select between 1 and 10 seats.', 'error');
    header('Location: index.php'); exit;
}
$seatIds = array_values(array_unique(array_filter(array_map('intval', $seatIds), fn($n) => $n > 0)));
if (!$seatIds) { flash('Invalid seat selection.', 'error'); header('Location: index.php'); exit; }

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("SELECT ticket_price FROM shows WHERE show_id=? AND show_date >= CURDATE() FOR UPDATE");
    $stmt->execute([$showId]);
    $show = $stmt->fetch();
    if (!$show) { throw new RuntimeException('This show is not available.'); }

    $placeholders = implode(',', array_fill(0, count($seatIds), '?'));
    $stmt = $pdo->prepare("SELECT seat_id FROM seats WHERE seat_id IN ($placeholders)");
    $stmt->execute($seatIds);
    $validSeats = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    if (count($validSeats) !== count($seatIds)) { throw new RuntimeException('Invalid seat selection.'); }

    $stmt = $pdo->prepare("INSERT INTO bookings (user_id, show_id, total_amount, status) VALUES (?, ?, ?, 'Confirmed')");
    $stmt->execute([$_SESSION['user']['user_id'], $showId, count($seatIds) * (float)$show['ticket_price']]);
    $bookingId = (int)$pdo->lastInsertId();

    $insert = $pdo->prepare("INSERT INTO booking_seats (booking_id, show_id, seat_id) VALUES (?, ?, ?)");
    foreach ($seatIds as $seatId) {
        $insert->execute([$bookingId, $showId, $seatId]);
    }

    $pdo->commit();
    header('Location: confirmation.php?id=' . $bookingId);
    exit;
} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    if ($e->getCode() === '23000') {
        flash('One or more selected seats were just booked. Please choose different seats.', 'error');
    } else {
        flash('Booking could not be completed. Please try again.', 'error');
    }
    header('Location: seats.php?show_id=' . (int)$showId);
    exit;
} catch (RuntimeException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash($e->getMessage(), 'error');
    header('Location: seats.php?show_id=' . (int)$showId);
    exit;
}
