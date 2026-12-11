<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Check whether a listener is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'listener') {
    header("Location: listener_login.php");
    exit;
}

// Get the song ID
$song_id = $_GET['id'] ?? null;

if (!$song_id || !ctype_digit((string)$song_id)) {
    die("Invalid song ID.");
}

// Check whether the song exists
$sql = "SELECT song_id, title FROM songs WHERE song_id = :song_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':song_id' => $song_id
]);

$song = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$song) {
    die("Song not found.");
}

// Get playlists belonging to this listener
$sql = "SELECT * FROM playlists
        WHERE user_id = :user_id
        ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':user_id' => $_SESSION['user_id']
]);

$playlists = $stmt->fetchAll(PDO::FETCH_ASSOC);

$message = "";

// Add song to selected playlist
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $playlist_id = $_POST['playlist_id'] ?? '';

    if (!ctype_digit((string)$playlist_id)) {

        $message = "Please select a valid playlist.";

    } else {

        // Confirm that the playlist belongs to this listener
        $sql = "SELECT playlist_id FROM playlists
                WHERE playlist_id = :playlist_id
                AND user_id = :user_id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':playlist_id' => $playlist_id,
            ':user_id' => $_SESSION['user_id']
        ]);

        $playlist = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$playlist) {

            $message = "Playlist not found.";

        } else {

            // Add song to playlist
            $sql = "INSERT IGNORE INTO playlist_songs
                    (playlist_id, song_id)
                    VALUES (:playlist_id, :song_id)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':playlist_id' => $playlist_id,
                ':song_id' => $song_id
            ]);

            if ($stmt->rowCount() > 0) {
                $message = "Song added to playlist successfully!";
            } else {
                $message = "This song is already in that playlist.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Song to Playlist</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <header>
        <h1>Add Song to Playlist</h1>
    </header>

    <main>

        <h2><?= htmlspecialchars($song['title']) ?></h2>

        <p><?= htmlspecialchars($message) ?></p>

        <?php if (!empty($playlists)): ?>

            <form method="POST">

                <label>Select a playlist:</label>

                <select name="playlist_id" required>

                    <option value="">Choose a playlist</option>

                    <?php foreach ($playlists as $playlist): ?>

                        <option value="<?= $playlist['playlist_id'] ?>">
                            <?= htmlspecialchars($playlist['playlist_name']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <button type="submit">Add Song</button>

            </form>

        <?php else: ?>

            <p>You have not created any playlists yet.</p>

            <a href="create_playlist.php">Create Playlist</a>

        <?php endif; ?>

        <p>
            <a href="listener_dashboard.php">Return to Dashboard</a>
        </p>

    </main>

</body>
</html>