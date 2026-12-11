<?php

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/remember_me.php';

// Restore artist login if a valid Remember Me cookie exists
restoreRememberedUser($pdo, 'artist');

// Check whether the artist is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'artist') {
    header("Location: login.php");
    exit;
}

// Get the artist's profile
$sql = "SELECT * FROM artists WHERE user_id = :user_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':user_id' => $_SESSION['user_id']
]);
$artist = $stmt->fetch(PDO::FETCH_ASSOC);

// Get songs uploaded by this artist
$sql = "SELECT * FROM songs
        WHERE artist_id = :artist_id
        ORDER BY uploaded_at DESC";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':artist_id' => $artist['artist_id']
]);

$mySongs = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
 

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artist Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
<header>
    <h1>Artist Dashboard</h1>
    <p>Welcome to your music account.</p>

    <nav>
        <a href="index.php">Home</a>
        <a href="upload_song.php">Upload Song</a>
        <a href="edit_artist_profile.php">Edit Artist Profile</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>
     

    <main>

        <section class="welcome">
<?php if (!empty($artist['profile_image'])): ?>

    <img
        src="<?= htmlspecialchars($artist['profile_image']) ?>"
        alt="Artist Profile Picture"
        width="150"
        style="border-radius: 50%; object-fit: cover;"
    >

<?php endif; ?>

            <h2>
                Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!
            </h2>

            <?php if ($artist): ?>

                <h3>Your Artist Profile</h3>

                <p>
                    <strong>Artist Name:</strong>
                    <?= htmlspecialchars($artist['name']) ?>
                </p>

                <p>
                    <strong>Music Genre:</strong>
                    <?= htmlspecialchars($artist['genre'] ?? '') ?>
                </p>

                <p>
                    <strong>Biography:</strong>
                    <?= htmlspecialchars($artist['bio'] ?? 'No biography added yet.') ?>
                </p>

            <?php else: ?>

                <p>Artist profile not found.</p>

            <?php endif; ?>
<p>You are successfully logged in!</p>

            <hr>

            <h3>My Uploaded Songs</h3>

            <?php if (!empty($mySongs)): ?>

                <?php foreach ($mySongs as $song): ?>

                    <div class="song-card">

                        <h4><?= htmlspecialchars($song['title']) ?></h4>

                        <p>
                            Genre:
                            <?= htmlspecialchars($song['genre'] ?? '') ?>
                        </p>

                        <audio controls>
                            <source src="<?= htmlspecialchars($song['file_path']) ?>" type="audio/mpeg">
                            Your browser does not support audio.
                        </audio>
<p>
    <a href="delete_song.php?id=<?= $song['song_id'] ?>"
       onclick="return confirm('Are you sure you want to delete this song?');">
        Delete Song
    </a>
</p>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p>You have not uploaded any songs yet.</p>

            <?php endif; ?>

        </section>
            

    </main>

</body>

</html>