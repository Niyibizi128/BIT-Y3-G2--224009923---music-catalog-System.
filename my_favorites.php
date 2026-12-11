<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Check whether a listener is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'listener') {
    header("Location: listener_login.php");
    exit;
}

// Get the listener's favorite songs
$sql = "SELECT songs.*, artists.name AS artist_name
        FROM favorites
        INNER JOIN songs
        ON favorites.song_id = songs.song_id
        INNER JOIN artists
        ON songs.artist_id = artists.artist_id
        WHERE favorites.user_id = :user_id
        ORDER BY favorites.added_at DESC";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':user_id' => $_SESSION['user_id']
]);

$favorites = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Favorite Songs</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <header>

        <h1>My Favorite Songs</h1>

        <p>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</p>

        <nav>
            <a href="listener_dashboard.php">Dashboard</a>
            <a href="index.php">Home</a>
            <a href="listener_logout.php">Logout</a>
        </nav>

    </header>

    <main>

        <h2>Your Favorites ❤️</h2>

        <?php if (!empty($favorites)): ?>

            <?php foreach ($favorites as $song): ?>

                <div class="song-card">

                    <h3><?= htmlspecialchars($song['title']) ?></h3>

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
<p>
    <a href="remove_favorite.php?id=<?= $song['song_id'] ?>"
       onclick="return confirm('Are you sure you want to remove this song from your favorites?');">
        Remove from Favorites
    </a>
</p>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>You have not added any favorite songs yet.</p>

        <?php endif; ?>

    </main>

</body>
</html>