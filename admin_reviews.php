<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Protect the admin page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}

// Get all listener reviews
$sql = "SELECT song_reviews.*, 
        users.username,
        songs.title AS song_title
        FROM song_reviews
        INNER JOIN users
        ON song_reviews.user_id = users.user_id
        INNER JOIN songs
        ON song_reviews.song_id = songs.song_id
        ORDER BY song_reviews.created_at DESC";

$stmt = $pdo->query($sql);

$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Reviews</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header>

    <h1>⭐ Manage Listener Reviews</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="admin_users.php">Manage Users</a>
        <a href="admin_songs.php">Manage Songs</a>
        <a href="admin_reviews.php">Manage Reviews</a>
        <a href="admin_logout.php">Logout</a>
    </nav>

</header>

<main>

    <h2>All Listener Reviews</h2>

    <?php if (!empty($reviews)): ?>

        <div class="song-container">

            <?php foreach ($reviews as $review): ?>

                <div class="song-card">

                    <h3>
                        <?= htmlspecialchars($review['song_title']) ?>
                    </h3>

                    <p>
                        Listener:
                        <?= htmlspecialchars($review['username']) ?>
                    </p>

                    <p>
                        Rating:
                        <?= str_repeat("⭐", (int)$review['rating']) ?>
                        (<?= (int)$review['rating'] ?>/5)
                    </p>

                    <p>
                        <?= nl2br(htmlspecialchars($review['review'] ?? '')) ?>
                    </p>

                    <p>
                        Reviewed on:
                        <?= htmlspecialchars($review['created_at']) ?>
                    </p>
<form action="admin_delete_review.php" method="POST"
      onsubmit="return confirm('Are you sure you want to delete this review?');">

    <input
        type="hidden"
        name="review_id"
        value="<?= (int)$review['review_id'] ?>"
    >

    <button type="submit">🗑️ Delete Review</button>

</form>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <p>No listener reviews found.</p>

    <?php endif; ?>

</main>

</body>
</html>
