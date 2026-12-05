<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT * FROM movies WHERE movie_id = ? AND is_active = 1");
$stmt->execute([$id ?: 0]);
$movie = $stmt->fetch();
if (!$movie) { http_response_code(404); exit('Movie not found.'); }

$stmt = $pdo->prepare("SELECT * FROM shows WHERE movie_id = ? AND show_date >= CURDATE() ORDER BY show_date, show_time");
$stmt->execute([$movie['movie_id']]);
$shows = $stmt->fetchAll();

$pageTitle = $movie['title'];
require 'includes/header.php';
?>
<section class="detail-hero">
    <div class="detail-poster" style="--poster: <?= e($movie['poster_color']) ?>">
        <span class="poster-tag"><?= e(strtoupper($movie['language'])) ?></span>
        <div class="poster-title"><?= e($movie['title']) ?></div>
        <div class="poster-bottom"><?= e($movie['genre']) ?></div>
    </div>
    <div class="detail-copy">
        <p class="eyebrow">MOVIE DETAILS</p>
        <h1><?= e($movie['title']) ?></h1>
        <p class="muted"><?= e($movie['genre']) ?> · <?= (int)$movie['duration'] ?> minutes · <?= e($movie['language']) ?></p>
        <p><?= e($movie['description']) ?></p>
        <h2 class="show-title">Choose a show</h2>
        <?php if (!$shows): ?>
            <p class="muted">No upcoming shows are available right now.</p>
        <?php else: ?>
            <div class="show-list">
            <?php foreach ($shows as $show): ?>
                <div class="show-row">
                    <div><strong><?= date('D, d M Y', strtotime($show['show_date'])) ?></strong><span><?= date('h:i A', strtotime($show['show_time'])) ?></span></div>
                    <span class="price">₹<?= number_format((float)$show['ticket_price'], 2) ?></span>
                    <a class="btn btn-primary btn-small" href="seats.php?show_id=<?= (int)$show['show_id'] ?>">Select seats</a>
                </div>
            <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require 'includes/footer.php'; ?>
