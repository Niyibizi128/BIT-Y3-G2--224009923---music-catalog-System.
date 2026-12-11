<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Protect this action
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: admin_songs.php");
    exit;
}

// Validate song ID
if (!isset($_POST['song_id']) || !is_numeric($_POST['song_id'])) {
    header("Location: admin_songs.php");
    exit;
}

$song_id = (int) $_POST['song_id'];

// Find the song
$sql = "SELECT file_path, cover_image
        FROM songs
        WHERE song_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$song_id]);

$song = $stmt->fetch(PDO::FETCH_ASSOC);

if ($song) {

    // Delete the song record
    $deleteSql = "DELETE FROM songs WHERE song_id = ?";

    $deleteStmt = $pdo->prepare($deleteSql);
    $deleteStmt->execute([$song_id]);

    // Delete the audio file
    if (!empty($song['file_path']) && is_file(__DIR__ . '/' . $song['file_path'])) {
        unlink(__DIR__ . '/' . $song['file_path']);
    }

    // Delete the cover image
    if (!empty($song['cover_image']) && is_file(__DIR__ . '/' . $song['cover_image'])) {
        unlink(__DIR__ . '/' . $song['cover_image']);
    }
}

header("Location: admin_songs.php");
exit;

?>