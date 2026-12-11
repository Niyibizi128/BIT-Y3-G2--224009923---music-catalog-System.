<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Allow administrators only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit('Access denied');
}

// Get search keyword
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

// Display matching songs
if (!empty($songs)):

    foreach ($songs as $song):

?>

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

<?php

    endforeach;

else:

    echo "<p>No songs have been uploaded yet.</p>";

endif;

?>