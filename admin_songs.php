<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Protect this page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}
 // Search uploaded songs
$search = trim($_GET['search'] ?? '');

$sql = "SELECT songs.*, artists.name AS artist_name
        FROM songs
        INNER JOIN artists
        ON songs.artist_id = artists.artist_id
        WHERE songs.title LIKE ?
        OR artists.name LIKE ?
        OR songs.genre LIKE ?
        ORDER BY songs.uploaded_at DESC";

$stmt = $pdo->prepare($sql);

$searchTerm = "%" . $search . "%";

$stmt->execute([
    $searchTerm,
    $searchTerm,
    $searchTerm
]);

$songs = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Songs</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header>

    <h1>🎵 Manage Songs</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="admin_users.php">Manage Users</a>
        <a href="admin_songs.php">Manage Songs</a>
        <a href="admin_logout.php">Logout</a>
    </nav>

</header>

<main>

    <h2>All Uploaded Songs</h2>
 <input
    type="text"
    id="songSearch"
    placeholder="Search by song title, artist or genre..."
>

<a href="admin_songs.php">Clear Search</a>

<div id="songResults">

    <?php if (!empty($songs)): ?>

        <div class="song-container">

            <?php foreach ($songs as $song): ?>

                <div class="song-card">

                    <h3>
                        <?= htmlspecialchars($song['title']) ?>
                    </h3>

                    <p>
                        Artist:
                        <?= htmlspecialchars($song['artist_name']) ?>
                    </p>

                    <p>
                        Genre:
                        <?= htmlspecialchars($song['genre'] ?? '') ?>
                    </p>

                    <p>
                        Song ID:
                        <?= (int)$song['song_id'] ?>
                    </p>

                    <audio controls>
                        <source src="<?= htmlspecialchars($song['file_path']) ?>" type="audio/mpeg">
                        Your browser does not support audio.
                    </audio>
<form action="admin_delete_song.php" method="POST"
      onsubmit="return confirm('Are you sure you want to permanently delete this song?');">

    <input
        type="hidden"
        name="song_id"
        value="<?= (int)$song['song_id'] ?>"
    >

    <button type="submit">🗑️ Delete Song</button>

</form>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <p>No songs have been uploaded yet.</p>

    <?php endif; ?>
</div>

</main>
<script>

const songSearch = document.getElementById('songSearch');
const songResults = document.getElementById('songResults');

songSearch.addEventListener('input', function () {

    const searchValue = this.value;

    fetch('search_songs.php?search=' + encodeURIComponent(searchValue))
        .then(response => response.text())
        .then(data => {
            songResults.innerHTML = data;
        })
        .catch(error => {
            console.error('Search error:', error);
        });

});

</script>

</body>
</html>