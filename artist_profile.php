 <?php

require_once __DIR__ . '/config/database.php';

// Get artist ID
$artist_id = $_GET['id'] ?? null;

// Validate artist ID
if (!$artist_id || !ctype_digit((string)$artist_id)) {
    die("Invalid artist ID.");
}

// Get artist information
$sql = "SELECT * FROM artists WHERE artist_id = :artist_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':artist_id' => $artist_id
]);

$artist = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$artist) {
    die("Artist not found.");
}

// Get songs uploaded by this artist
$sql = "SELECT * FROM songs
        WHERE artist_id = :artist_id
        ORDER BY uploaded_at DESC";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':artist_id' => $artist_id
]);

$songs = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artist Profile</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <header>
        <h1>Artist Profile</h1>
    </header>

    <main>

        <section class="welcome">

            <?php if (!empty($artist['profile_image'])): ?>

                <img
                    src="<?= htmlspecialchars($artist['profile_image']) ?>"
                    alt="Profile picture of <?= htmlspecialchars($artist['name']) ?>"
                    width="200"
                    style="border-radius: 50%; object-fit: cover;"
                >

            <?php endif; ?>

            <h2><?= htmlspecialchars($artist['name']) ?></h2>

            <p>
                <strong>Music Genre:</strong>
                <?= htmlspecialchars($artist['genre'] ?? '') ?>
            </p>

            <p>
                <strong>Biography:</strong>
                <?= htmlspecialchars($artist['bio'] ?? 'No biography available.') ?>
            </p>

        </section>

        <section class="songs">

            <h2>Songs by <?= htmlspecialchars($artist['name']) ?></h2>

            <?php if (!empty($songs)): ?>

                <?php foreach ($songs as $song): ?>

                    <div class="song-card">

                        <h3><?= htmlspecialchars($song['title']) ?></h3>

                        <p>
                            Genre:
                            <?= htmlspecialchars($song['genre'] ?? '') ?>
                        </p>

                        <audio controls>
                            <source src="<?= htmlspecialchars($song['file_path']) ?>" type="audio/mpeg">
                            Your browser does not support audio.
                        </audio>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p>This artist has not uploaded any songs yet.</p>

            <?php endif; ?>

        </section>

        <p>
            <a href="index.php">Return to Homepage</a>
        </p>

    </main>

</body>
</html>