<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Check whether a listener is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'listener') {
    header("Location: listener_login.php");
    exit;
}

// Get the song ID
$song_id = $_GET['id'] ?? null;

if (!$song_id || !ctype_digit((string)$song_id)) {
    die("Invalid song ID.");
}

// Check whether the song exists
$sql = "SELECT song_id FROM songs WHERE song_id = :song_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':song_id' => $song_id
]);

$song = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$song) {
    die("Song not found.");
}

// Add song to favorites
$sql = "INSERT IGNORE INTO favorites (user_id, song_id)
        VALUES (:user_id, :song_id)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':user_id' => $_SESSION['user_id'],
    ':song_id' => $song_id
]);

if ($stmt->rowCount() > 0) {
    echo "Song added to favorites successfully!";
} else {
    echo "This song is already in your favorites.";
}

?>

<p>
    <a href="listener_dashboard.php">Return to Dashboard</a>
</p>