<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Check whether a listener is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'listener') {
    header("Location: listener_login.php");
    exit;
}

// Get playlist ID
$playlist_id = $_GET['id'] ?? null;

if (!$playlist_id || !ctype_digit((string)$playlist_id)) {
    die("Invalid playlist ID.");
}

// Get the selected playlist belonging to this listener
$sql = "SELECT * FROM playlists
        WHERE playlist_id = :playlist_id
        AND user_id = :user_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':playlist_id' => $playlist_id,
    ':user_id' => $_SESSION['user_id']
]);

$playlist = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$playlist) {
    die("Playlist not found.");
}

$message = "";

// Update playlist details
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $playlist_name = trim($_POST['playlist_name']);
    $description = trim($_POST['description']);

    if (empty($playlist_name)) {

        $message = "Please enter a playlist name.";

    } else {

        $sql = "UPDATE playlists
                SET playlist_name = :playlist_name,
                    description = :description
                WHERE playlist_id = :playlist_id
                AND user_id = :user_id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':playlist_name' => $playlist_name,
            ':description' => $description,
            ':playlist_id' => $playlist_id,
            ':user_id' => $_SESSION['user_id']
        ]);

        $message = "Playlist updated successfully!";

        // Update displayed values
        $playlist['playlist_name'] = $playlist_name;
        $playlist['description'] = $description;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Playlist</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <header>
        <h1>Edit Playlist</h1>
    </header>

    <main>

        <p><?= htmlspecialchars($message) ?></p>

        <form method="POST">

            <label>Playlist Name:</label>

            <input
                type="text"
                name="playlist_name"
                value="<?= htmlspecialchars($playlist['playlist_name']) ?>"
                required
            >

            <label>Description:</label>

            <textarea name="description"><?= htmlspecialchars($playlist['description'] ?? '') ?></textarea>

            <button type="submit">Update Playlist</button>

        </form>

        <p>
            <a href="my_playlists.php">Return to My Playlists</a>
        </p>

    </main>

</body>
</html>