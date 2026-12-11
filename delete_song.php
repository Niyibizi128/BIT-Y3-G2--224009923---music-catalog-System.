 
<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Check if the artist is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'artist') {
    header("Location: login.php");
    exit;
}

// Get the artist's ID
$sql = "SELECT artist_id FROM artists WHERE user_id = :user_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':user_id' => $_SESSION['user_id']
]);

$artist = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$artist) {
    die("Artist profile not found.");
}

// Get the song ID
$song_id = $_GET['id'] ?? null;

if (!$song_id) {
    die("Song ID is missing.");
}

// Delete only a song belonging to this artist
$sql = "DELETE FROM songs
        WHERE song_id = :song_id
        AND artist_id = :artist_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':song_id' => $song_id,
    ':artist_id' => $artist['artist_id']
]);

if ($stmt->rowCount() > 0) {
    echo "Song deleted successfully!";
} else {
    echo "Song not found or you are not allowed to delete it.";
}

?>

<p><a href="artist_dashboard.php">Return to Dashboard</a></p>