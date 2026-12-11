<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Check whether a listener is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'listener') {
    header("Location: listener_login.php");
    exit;
}

// Get the song ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    exit("Invalid song ID.");
}

$song_id = (int) $_GET['id'];
$user_id = (int) $_SESSION['user_id'];

$message = "";

// Get song information
$sql = "SELECT title FROM songs WHERE song_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$song_id]);

$song = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$song) {
    exit("Song not found.");
}

// Check whether this listener has already reviewed this song
$checkSql = "SELECT review_id FROM song_reviews
             WHERE user_id = ? AND song_id = ?";

$checkStmt = $pdo->prepare($checkSql);
$checkStmt->execute([$user_id, $song_id]);

$existingReview = $checkStmt->fetch(PDO::FETCH_ASSOC);

// Save the rating and review
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $rating = (int) ($_POST['rating'] ?? 0);
    $review = trim($_POST['review'] ?? '');

    if ($rating < 1 || $rating > 5) {

        $message = "Please select a rating between 1 and 5.";

    } elseif ($existingReview) {

        $message = "You have already reviewed this song.";

    } else {

        $insertSql = "INSERT INTO song_reviews
                      (user_id, song_id, rating, review)
                      VALUES (?, ?, ?, ?)";

        $insertStmt = $pdo->prepare($insertSql);

        $insertStmt->execute([
            $user_id,
            $song_id,
            $rating,
            $review
        ]);

        $message = "Your rating and review were submitted successfully!";
        
        $existingReview = true;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Rate Song</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header>

    <h1>⭐ Rate and Review Song</h1>

    <nav>
        <a href="listener_dashboard.php">Dashboard</a>
        <a href="index.php">Home</a>
        <a href="listener_profile.php">My Profile</a>
        <a href="listener_logout.php">Logout</a>
    </nav>

</header>

<main>

    <h2><?= htmlspecialchars($song['title']) ?></h2>

    <p><?= htmlspecialchars($message) ?></p>

    <?php if (!$existingReview): ?>

        <form method="POST">

            <label>Choose Your Rating:</label>

            <select name="rating" required>

                <option value="">Select rating</option>
                <option value="1">⭐ 1 - Poor</option>
                <option value="2">⭐⭐ 2 - Fair</option>
                <option value="3">⭐⭐⭐ 3 - Good</option>
                <option value="4">⭐⭐⭐⭐ 4 - Very Good</option>
                <option value="5">⭐⭐⭐⭐⭐ 5 - Excellent</option>

            </select>

            <br><br>

            <label>Write Your Review:</label>

            <br><br>

            <textarea
                name="review"
                rows="5"
                placeholder="Write your opinion about this song..."
            ></textarea>

            <br><br>

            <button type="submit">Submit Review</button>

        </form>

    <?php else: ?>

        <p>You have already submitted a review for this song.</p>

    <?php endif; ?>

</main>

</body>
</html>