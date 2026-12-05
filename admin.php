<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_admin();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'add_movie') {
        $title = trim($_POST['title'] ?? '');
        $genre = trim($_POST['genre'] ?? '');
        $duration = (int)($_POST['duration'] ?? 0);
        $language = trim($_POST['language'] ?? 'Hindi');
        $description = trim($_POST['description'] ?? '');
        $color = $_POST['poster_color'] ?? '#5b21b6';
        if ($title === '' || $genre === '' || $duration < 1) {
            $error = 'Enter a title, genre and valid duration.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO movies (title, genre, duration, language, description, poster_color) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $genre, $duration, $language, $description, $color]);
            flash('Movie added successfully.');
            header('Location: admin.php'); exit;
        }
    } elseif ($action === 'add_show') {
        $movieId = (int)($_POST['movie_id'] ?? 0);
        $date = $_POST['show_date'] ?? '';
        $time = $_POST['show_time'] ?? '';
        $price = (float)($_POST['ticket_price'] ?? 0);
        $stmt = $pdo->prepare("INSERT INTO shows (movie_id, show_date, show_time, ticket_price) VALUES (?, ?, ?, ?)");
        $stmt->execute([$movieId, $date, $time, $price]);
        flash('Show added successfully.');
        header('Location: admin.php'); exit;
    } elseif ($action === 'toggle_movie') {
        $stmt = $pdo->prepare("UPDATE movies SET is_active = IF(is_active=1,0,1) WHERE movie_id=?");
        $stmt->execute([(int)($_POST['movie_id'] ?? 0)]);
        flash('Movie status updated.');
        header('Location: admin.php'); exit;
    }
}
$movies = $pdo->query("SELECT * FROM movies ORDER BY movie_id DESC")->fetchAll();
$pageTitle = 'Admin Panel';
require 'includes/header.php';
?>
<section class="section">
    <p class="eyebrow">CONTROL CENTRE</p><h1>Admin dashboard</h1>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <div class="admin-grid">
        <div class="panel">
            <h2>Add a movie</h2>
            <form method="post" class="form-stack">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="add_movie">
                <label>Movie title<input name="title" required></label>
                <label>Genre<input name="genre" required placeholder="Action, Drama..."></label>
                <label>Duration (minutes)<input type="number" name="duration" min="1" required></label>
                <label>Language<input name="language" value="Hindi" required></label>
                <label>Poster colour<input type="color" name="poster_color" value="#5b21b6"></label>
                <label>Description<textarea name="description" rows="3"></textarea></label>
                <button class="btn btn-primary">Add movie</button>
            </form>
        </div>
        <div class="panel">
            <h2>Add a show</h2>
            <form method="post" class="form-stack">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="add_show">
                <label>Movie<select name="movie_id" required><?php foreach ($movies as $m): ?><option value="<?= (int)$m['movie_id'] ?>"><?= e($m['title']) ?></option><?php endforeach; ?></select></label>
                <label>Date<input type="date" name="show_date" min="<?= date('Y-m-d') ?>" required></label>
                <label>Time<input type="time" name="show_time" required></label>
                <label>Ticket price (₹)<input type="number" name="ticket_price" min="1" step="0.01" required></label>
                <button class="btn btn-primary">Add show</button>
            </form>
        </div>
    </div>
    <div class="panel admin-list"><h2>Manage movies</h2>
        <div class="table-wrap"><table><thead><tr><th>Movie</th><th>Genre</th><th>Status</th><th>Action</th></tr></thead><tbody>
        <?php foreach ($movies as $m): ?><tr><td><?= e($m['title']) ?></td><td><?= e($m['genre']) ?></td><td><?= $m['is_active'] ? 'Active' : 'Hidden' ?></td><td>
            <form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="toggle_movie"><input type="hidden" name="movie_id" value="<?= (int)$m['movie_id'] ?>"><button class="btn btn-secondary btn-small"><?= $m['is_active'] ? 'Hide' : 'Activate' ?></button></form>
        </td></tr><?php endforeach; ?>
        </tbody></table></div>
    </div>
</section>
<?php require 'includes/footer.php'; ?>
