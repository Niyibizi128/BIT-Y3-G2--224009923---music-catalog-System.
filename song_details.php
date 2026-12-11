<?php

require_once __DIR__ . '/config/database.php';

// Check whether a song ID was provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid song ID.");
}

$song_id = (int) $_GET['id'];

// Get song details and artist name
$sql = "SELECT songs.*, artists.name AS artist_name
        FROM songs
        INNER JOIN artists
        ON songs.artist_id = artists.artist_id
        WHERE songs.song_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$song_id]);
 $song = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$song) {
    die("Song not found.");
}

// Get ratings and reviews for this song
$reviewSql = "SELECT song_reviews.*, users.username
              FROM song_reviews
              INNER JOIN users
              ON song_reviews.user_id = users.user_id
              WHERE song_reviews.song_id = ?
              ORDER BY song_reviews.created_at DESC";

$reviewStmt = $pdo->prepare($reviewSql);
$reviewStmt->execute([$song_id]);

$reviews = $reviewStmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($song['title']) ?> - Music Catalog</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header>
    <h1>🎵 Song Details</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="listener_dashboard.php">Listener Dashboard</a>
    </nav>
</header>

<main>

    <div class="song-card">

        <?php if (!empty($song['cover_image'])): ?>

            <img
                src="<?= htmlspecialchars($song['cover_image']) ?>"
                alt="Song Cover"
                width="200"
                height="200"
            >

        <?php endif; ?>

        <h2><?= htmlspecialchars($song['title']) ?></h2>

        <p>
            Artist:
            <?= htmlspecialchars($song['artist_name']) ?>
        </p>

        <p>
            Genre:
            <?= htmlspecialchars($song['genre'] ?? '') ?>
        </p>

        <audio controls>
            <source src="<?= htmlspecialchars($song['file_path']) ?>" type="audio/mpeg">
            Your browser does not support audio.
        </audio>
<hr>

<h2>⭐ Listener Ratings and Reviews</h2>

<?php if (!empty($reviews)): ?>

    <?php foreach ($reviews as $review): ?>

        <div class="song-card">

            <h3>
                <?= htmlspecialchars($review['username']) ?>
            </h3>

            <p>
                Rating:
                <?= str_repeat("⭐", (int)$review['rating']) ?>
                (<?= (int)$review['rating'] ?>/5)
            </p>

            <p>
                <?= nl2br(htmlspecialchars($review['review'] ?? '')) ?>
            </p>

            <p>
                <small>
                    Reviewed on:
                    <?= htmlspecialchars($review['created_at']) ?>
                </small>
            </p>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <p>No reviews have been submitted for this song yet.</p>

<?php endif; ?>

    </div>

</main>

</body>
</html>