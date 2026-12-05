<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_login();

$stmt = $pdo->prepare("SELECT b.booking_id, b.booking_date, b.total_amount, b.status, m.title, s.show_date, s.show_time,
GROUP_CONCAT(se.seat_number ORDER BY se.seat_number SEPARATOR ', ') AS seat_list
FROM bookings b
JOIN shows s ON s.show_id=b.show_id
JOIN movies m ON m.movie_id=s.movie_id
JOIN booking_seats bs ON bs.booking_id=b.booking_id
JOIN seats se ON se.seat_id=bs.seat_id
WHERE b.user_id=?
GROUP BY b.booking_id ORDER BY b.booking_id DESC");
$stmt->execute([$_SESSION['user']['user_id']]);
$bookings = $stmt->fetchAll();

$pageTitle = 'My Bookings';
require 'includes/header.php';
?>
<section class="section">
    <p class="eyebrow">YOUR TICKETS</p><h1>My bookings</h1>
    <?php if (!$bookings): ?>
        <div class="empty-state">You have no bookings yet. <a href="index.php">Explore movies</a>.</div>
    <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Booking</th><th>Movie</th><th>Show</th><th>Seats</th><th>Amount</th><th>Status</th></tr></thead>
            <tbody><?php foreach ($bookings as $b): ?>
                <tr><td>#<?= (int)$b['booking_id'] ?></td><td><?= e($b['title']) ?></td>
                <td><?= date('d M Y', strtotime($b['show_date'])) ?><br><span class="muted"><?= date('h:i A', strtotime($b['show_time'])) ?></span></td>
                <td><?= e($b['seat_list']) ?></td><td>₹<?= number_format((float)$b['total_amount'], 2) ?></td>
                <td><span class="status"><?= e($b['status']) ?></span></td></tr>
            <?php endforeach; ?></tbody>
        </table></div>
    <?php endif; ?>
</section>
<?php require 'includes/footer.php'; ?>
