<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Check whether a listener is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'listener') {
    header("Location: listener_login.php");
    exit;
}
 // Get playlists belonging to the logged-in listener
$sql = "SELECT * FROM playlists
        WHERE user_id = :user_id
        ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':user_id' => $_SESSION['user_id']
]);

$playlists = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get songs inside each playlist
foreach ($playlists as &$playlist) {

    $sql = "SELECT songs.*, artists.name AS artist_name
            FROM playlist_songs
            INNER JOIN songs
            ON playlist_songs.song_id = songs.song_id
            INNER JOIN artists
            ON songs.artist_id = artists.artist_id
            WHERE playlist_songs.playlist_id = :playlist_id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':playlist_id' => $playlist['playlist_id']
    ]);

    $playlist['songs'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

unset($playlist);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Playlists</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <header>

        <h1>My Playlists</h1>

        <p>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</p>

        <nav>
            <a href="listener_dashboard.php">Dashboard</a>
            <a href="create_playlist.php">Create Playlist</a>
            <a href="my_favorites.php">My Favorites</a>
            <a href="listener_logout.php">Logout</a>
        </nav>

    </header>

    <main>

        <h2>Your Playlists</h2>

        <?php if (!empty($playlists)): ?>
<?php foreach ($playlists as $playlist): ?>

    <div class="song-card">

        <h3><?= htmlspecialchars($playlist['playlist_name']) ?></h3>

        <p>
            Description:
            <?= htmlspecialchars($playlist['description'] ?? '') ?>
        </p>

        <p>
            Created:
            <?= htmlspecialchars($playlist['created_at']) ?>
        </p>
<p>
    <a href="delete_playlist.php?id=<?= $playlist['playlist_id'] ?>"
       onclick="return confirm('Are you sure you want to delete this playlist?');">
        ❌ Delete Playlist
    </a>
</p>
<p>
    <a href="edit_playlist.php?id=<?= $playlist['playlist_id'] ?>">
        ✏️ Edit Playlist
    </a>
</p>

        <hr>

        <h4>Songs in this Playlist</h4>

        <?php if (!empty($playlist['songs'])): ?>

            <?php foreach ($playlist['songs'] as $song): ?>

                <div>

                    <h4><?= htmlspecialchars($song['title']) ?></h4>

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
    <a href="remove_from_playlist.php?playlist_id=<?= $playlist['playlist_id'] ?>&song_id=<?= $song['song_id'] ?>"
       onclick="return confirm('Are you sure you want to remove this song from the playlist?');">
        ❌ Remove from Playlist
    </a>
</p>
                
     </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No songs have been added to this playlist yet.</p>

        <?php endif; ?>

    </div>

<?php endforeach; ?>
            

        <?php else: ?>

            <p>You have not created any playlists yet.</p>

        <?php endif; ?>

    </main>

</body>
</html>