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

// Remove the song from this listener's favorites
$sql = "DELETE FROM favorites
        WHERE user_id = :user_id
        AND song_id = :song_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':user_id' => $_SESSION['user_id'],
    ':song_id' => $song_id
]);

if ($stmt->rowCount() > 0) {
    echo "Song removed from favorites successfully!";
} else {
    echo "Favorite song not found.";
}

?>

<p>
    <a href="my_favorites.php">Return to My Favorites</a>
</p>