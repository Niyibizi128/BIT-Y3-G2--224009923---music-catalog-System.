<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Check whether a listener is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'listener') {
    header("Location: listener_login.php");
    exit;
}

// Get recently played songs for this listener
$sql = "SELECT recently_played.*, songs.title, songs.file_path,
        songs.cover_image, songs.genre, artists.name AS artist_name
        FROM recently_played
        INNER JOIN songs ON recently_played.song_id = songs.song_id
        INNER JOIN artists ON songs.artist_id = artists.artist_id
        WHERE recently_played.user_id = ?
        ORDER BY recently_played.played_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);

$playedSongs = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recently Played Songs</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header>

    <h1>🎵 Recently Played Songs</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="listener_dashboard.php">Dashboard</a>
        <a href="my_favorites.php">My Favorites</a>
        <a href="my_playlists.php">My Playlists</a>
        <a href="listener_logout.php">Logout</a>
    </nav>

</header>

<main>

    <h2>Your Listening History</h2>
<form action="clear_recently_played.php" method="POST"
      onsubmit="return confirm('Are you sure you want to clear your listening history?');">

    <button type="submit">Clear Listening History</button>

</form>

    <div class="song-container">

        <?php if (!empty($playedSongs)): ?>

            <?php foreach ($playedSongs as $song): ?>

                <div class="song-card">

                    <?php if (!empty($song['cover_image'])): ?>

                        <img
                            src="<?= htmlspecialchars($song['cover_image']) ?>"
                            alt="Song Cover"
                            width="200"
                            height="200"
                        >

                    <?php endif; ?>

                    <h3><?= htmlspecialchars($song['title']) ?></h3>

                    <p>
                        Artist:
                        <?= htmlspecialchars($song['artist_name']) ?>
                    </p>

                    <p>
                        Genre:
                        <?= htmlspecialchars($song['genre'] ?? '') ?>
                    </p>

                    <p>
                        Played at:
                        <?= htmlspecialchars($song['played_at']) ?>
                    </p>
<form action="remove_recently_played.php" method="POST"
      onsubmit="return confirm('Remove this song from your listening history?');">

    <input type="hidden" name="play_id"
           value="<?= (int)$song['play_id'] ?>">

    <button type="submit">Remove from History</button>

</form>

                    <audio controls>
                        <source src="<?= htmlspecialchars($song['file_path']) ?>" type="audio/mpeg">
                        Your browser does not support audio.
                    </audio>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>You have not played any songs yet.</p>

        <?php endif; ?>

    </div>

</main>

</body>
</html>