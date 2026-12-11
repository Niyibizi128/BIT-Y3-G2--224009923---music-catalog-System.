<?php

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/remember_me.php';

restoreRememberedUser($pdo, 'admin');
 
// Protect the admin dashboard
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}

// Count registered users
$userSql = "SELECT COUNT(*) FROM users";
$totalUsers = $pdo->query($userSql)->fetchColumn();

// Count artists
$artistSql = "SELECT COUNT(*) FROM users WHERE role = 'artist'";
$totalArtists = $pdo->query($artistSql)->fetchColumn();

// Count listeners
$listenerSql = "SELECT COUNT(*) FROM users WHERE role = 'listener'";
$totalListeners = $pdo->query($listenerSql)->fetchColumn();

// Count songs
$songSql = "SELECT COUNT(*) FROM songs";
$totalSongs = $pdo->query($songSql)->fetchColumn();

// Count reviews
$reviewSql = "SELECT COUNT(*) FROM song_reviews";
$totalReviews = $pdo->query($reviewSql)->fetchColumn();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

 <header>

    <h1>🎵 Admin Dashboard</h1>

    <p>
        Welcome,
        <?= htmlspecialchars($_SESSION['username']) ?>!
    </p>
</nav>
 

     <nav>
    <a href="index.php">Home</a>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="admin_users.php">👥 Manage Users</a>
    <a href="admin_songs.php">🎵 Manage Songs</a>
    <a href="admin_reviews.php">⭐ Manage Reviews</a>
    <a href="admin_logout.php">Logout</a>
</nav>

</header>

<main>

    <h2>Platform Overview</h2>

    <div class="song-container">

        <div class="song-card">
            <h3>Total Users</h3>
            <p><?= $totalUsers ?></p>
        </div>

        <div class="song-card">
            <h3>Total Artists</h3>
            <p><?= $totalArtists ?></p>
        </div>

        <div class="song-card">
            <h3>Total Listeners</h3>
            <p><?= $totalListeners ?></p>
        </div>

        <div class="song-card">
            <h3>Total Songs</h3>
            <p><?= $totalSongs ?></p>
        </div>

        <div class="song-card">
            <h3>Total Reviews</h3>
            <p><?= $totalReviews ?></p>
        </div>

    </div>

</main>

</body>
</html>