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

// Delete this listener's listening history
$sql = "DELETE FROM recently_played WHERE user_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);

// Return to listening history
header("Location: recently_played.php");
exit;

?>