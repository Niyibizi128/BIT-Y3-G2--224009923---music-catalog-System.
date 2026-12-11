<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Check whether a listener is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'listener') {
    header("Location: listener_login.php");
    exit;
}

// Get playlist ID and song ID
$playlist_id = $_GET['playlist_id'] ?? null;
$song_id = $_GET['song_id'] ?? null;

// Validate IDs
if (
    !$playlist_id || !ctype_digit((string)$playlist_id) ||
    !$song_id || !ctype_digit((string)$song_id)
) {
    die("Invalid playlist or song ID.");
}

// Remove the song only if the playlist belongs to this listener
$sql = "DELETE playlist_songs
        FROM playlist_songs
        INNER JOIN playlists
        ON playlist_songs.playlist_id = playlists.playlist_id
        WHERE playlist_songs.playlist_id = :playlist_id
        AND playlist_songs.song_id = :song_id
        AND playlists.user_id = :user_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':playlist_id' => $playlist_id,
    ':song_id' => $song_id,
    ':user_id' => $_SESSION['user_id']
]);

if ($stmt->rowCount() > 0) {
    echo "Song removed from playlist successfully!";
} else {
    echo "Song not found in this playlist.";
}

?>

<p>
    <a href="my_playlists.php">Return to My Playlists</a>
</p>