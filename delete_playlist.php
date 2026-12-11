<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Check whether a listener is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'listener') {
    header("Location: listener_login.php");
    exit;
}

// Get the playlist ID
$playlist_id = $_GET['id'] ?? null;

// Validate the playlist ID
if (!$playlist_id || !ctype_digit((string)$playlist_id)) {
    die("Invalid playlist ID.");
}

// Delete the playlist only if it belongs to this listener
$sql = "DELETE FROM playlists
        WHERE playlist_id = :playlist_id
        AND user_id = :user_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':playlist_id' => $playlist_id,
    ':user_id' => $_SESSION['user_id']
]);

if ($stmt->rowCount() > 0) {
    echo "Playlist deleted successfully!";
} else {
    echo "Playlist not found.";
}

?>

<p>
    <a href="my_playlists.php">Return to My Playlists</a>
</p>