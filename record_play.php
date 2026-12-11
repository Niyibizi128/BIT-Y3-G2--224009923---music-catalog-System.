<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Only logged-in listeners can record played songs
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'listener') {
    http_response_code(403);
    exit("Access denied.");
}

// Check the submitted song ID
if (!isset($_POST['song_id']) || !is_numeric($_POST['song_id'])) {
    http_response_code(400);
    exit("Invalid song ID.");
}

$song_id = (int) $_POST['song_id'];
$user_id = (int) $_SESSION['user_id'];

// Record the played song
$sql = "INSERT INTO recently_played (user_id, song_id)
        VALUES (?, ?)";

$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id, $song_id]);

echo "Song recorded successfully.";

?>
