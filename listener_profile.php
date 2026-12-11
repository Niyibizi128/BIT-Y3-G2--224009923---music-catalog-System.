<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Check whether a listener is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'listener') {
    header("Location: listener_login.php");
    exit;
}

// Get the logged-in listener's information
$sql = "SELECT user_id, username, email, role
        FROM users
        WHERE user_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    exit("User account not found.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header>

    <h1>My Listener Profile</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="listener_dashboard.php">Dashboard</a>
        <a href="my_favorites.php">My Favorites</a>
        <a href="my_playlists.php">My Playlists</a>
        <a href="recently_played.php">Recently Played</a>
        <a href="listener_logout.php">Logout</a>
    </nav>

</header>

<main>

    <h2>Account Information</h2>

    <div class="song-card">

        <p>
            <strong>Username:</strong>
            <?= htmlspecialchars($user['username']) ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?= htmlspecialchars($user['email']) ?>
        </p>

        <p>
            <strong>Account Role:</strong>
            <?= htmlspecialchars($user['role']) ?>
        </p>

    </div>
<p>
    <a href="edit_listener_profile.php">Edit My Profile</a>
<p>
    <a href="change_listener_password.php">Change My Password</a>
</p>
</p>

</main>

</body>
</html>