<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Check whether a listener is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'listener') {
    header("Location: listener_login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $playlist_name = trim($_POST["playlist_name"]);
    $description = trim($_POST["description"]);

    if (empty($playlist_name)) {

        $message = "Please enter a playlist name.";

    } else {

        $sql = "INSERT INTO playlists (user_id, playlist_name, description)
                VALUES (:user_id, :playlist_name, :description)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':user_id' => $_SESSION['user_id'],
            ':playlist_name' => $playlist_name,
            ':description' => $description
        ]);

        $message = "Playlist created successfully!";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Playlist</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <header>
        <h1>Create Your Playlist</h1>
    </header>

    <main>

        <p><?= htmlspecialchars($message) ?></p>

        <form method="POST">

            <label>Playlist Name:</label><br>
            <input type="text" name="playlist_name" required><br><br>

            <label>Description:</label><br>
            <textarea name="description"></textarea><br><br>

            <button type="submit">Create Playlist</button>

        </form>

        <p>
            <a href="listener_dashboard.php">Return to Dashboard</a>
        </p>

    </main>

</body>
</html>