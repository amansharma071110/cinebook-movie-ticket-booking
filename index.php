<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$pageTitle = 'Now Showing';
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $stmt = $pdo->prepare("SELECT * FROM movies WHERE is_active = 1 AND (title LIKE ? OR genre LIKE ? OR language LIKE ?) ORDER BY movie_id DESC");
    $like = "%$search%";
    $stmt->execute([$like, $like, $like]);
} else {
    $stmt = $pdo->query("SELECT * FROM movies WHERE is_active = 1 ORDER BY movie_id DESC");
}
$movies = $stmt->fetchAll();

require 'includes/header.php';
?>
<section class="hero">
    <div class="hero-content">
        <p class="eyebrow">YOUR SEAT. YOUR SHOW. YOUR MOVIE.</p>
        <h1>Movies are better<br><span>on the big screen.</span></h1>
        <p class="hero-copy">Discover movies, choose your show, pick your seats and book your tickets in minutes.</p>
        <a class="btn btn-primary" href="#movies">Explore movies <span>→</span></a>
    </div>
    <div class="hero-art" aria-hidden="true"><div class="reel">CINE<br>BOOK</div><div class="hero-orbit"></div></div>
</section>

<section id="movies" class="section">
    <div class="section-heading">
        <div><p class="eyebrow">NOW SHOWING</p><h2>Find your next movie</h2></div>
        <form class="search-form" method="get">
            <input type="search" name="q" placeholder="Search title, genre..." value="<?= e($search) ?>">
            <button class="btn btn-secondary" type="submit">Search</button>
        </form>
    </div>
    <?php if (!$movies): ?>
        <div class="empty-state">No movies found. Try another search.</div>
    <?php else: ?>
        <div class="movie-grid">
        <?php foreach ($movies as $movie): ?>
            <article class="movie-card">
                <div class="poster" style="--poster: <?= e($movie['poster_color']) ?>">
                    <span class="poster-tag"><?= e(strtoupper($movie['language'])) ?></span>
                    <div class="poster-title"><?= e($movie['title']) ?></div>
                    <div class="poster-bottom"><?= e($movie['genre']) ?> · <?= (int)$movie['duration'] ?> min</div>
                </div>
                <div class="movie-info">
                    <div><h3><?= e($movie['title']) ?></h3><p><?= e($movie['genre']) ?> <span>·</span> <?= (int)$movie['duration'] ?> min</p></div>
                    <a class="btn btn-primary btn-small" href="movie.php?id=<?= (int)$movie['movie_id'] ?>">Book now</a>
                </div>
            </article>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php require 'includes/footer.php'; ?>
