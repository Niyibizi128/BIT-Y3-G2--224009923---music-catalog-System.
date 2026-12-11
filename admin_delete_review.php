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
    header("Location: admin_reviews.php");
    exit;
}

// Validate review ID
if (!isset($_POST['review_id']) || !is_numeric($_POST['review_id'])) {
    header("Location: admin_reviews.php");
    exit;
}

$review_id = (int) $_POST['review_id'];

// Delete the selected review
$sql = "DELETE FROM song_reviews WHERE review_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$review_id]);

// Return to Manage Reviews
header("Location: admin_reviews.php");
exit;

?>