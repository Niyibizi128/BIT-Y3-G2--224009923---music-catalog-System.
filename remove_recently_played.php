<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Check whether a listener is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'listener') {
    header("Location: listener_login.php");
    exit;
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: recently_played.php");
    exit;
}

// Validate play ID
if (!isset($_POST['play_id']) || !is_numeric($_POST['play_id'])) {
    header("Location: recently_played.php");
    exit;
}

$play_id = (int) $_POST['play_id'];
$user_id = (int) $_SESSION['user_id'];

// Delete only this listener's selected history record
$sql = "DELETE FROM recently_played
        WHERE play_id = ? AND user_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$play_id, $user_id]);

header("Location: recently_played.php");
exit;

?>