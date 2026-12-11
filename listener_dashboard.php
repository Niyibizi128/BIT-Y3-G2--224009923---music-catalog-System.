<?php

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/remember_me.php';

// Restore listener login if a valid Remember Me cookie exists
restoreRememberedUser($pdo, 'listener');

// Check whether a listener is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'listener') {
    header("Location: listener_login.php");
    exit;
}
// Get all available songs
 $sql = "SELECT songs.*, artists.name AS artist_name,
        artists.profile_image AS artist_image,
        COALESCE(review_stats.average_rating, 0) AS average_rating,
        COALESCE(review_stats.total_reviews, 0) AS total_reviews
        FROM songs
        INNER JOIN artists
        ON songs.artist_id = artists.artist_id
        LEFT JOIN (
            SELECT song_id,
                   AVG(rating) AS average_rating,
                   COUNT(*) AS total_reviews
            FROM song_reviews
            GROUP BY song_id
        ) AS review_stats
        ON songs.song_id = review_stats.song_id
        ORDER BY songs.uploaded_at DESC";

$stmt = $pdo->query($sql);

$songs = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
 

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listener Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <header>

        <h1>Listener Dashboard</h1>

        <p>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</p>

          <nav>
    <a href="index.php">Home</a>
    <a href="my_favorites.php">My Favorites</a>
    <a href="my_playlists.php">My Playlists</a>
    <a href="recently_played.php">Recently Played</a>
    <a href="create_playlist.php">Create Playlist</a>
    <a href="listener_profile.php">My Profile</a>
    <a href="listener_logout.php">Logout</a>
</nav>

    </header>

    <main>
<h2>Available Songs</h2>

<div class="song-container">

<?php if (!empty($songs)): ?>

    <?php foreach ($songs as $song): ?>
         

                <div class="song-card">
<?php if (!empty($song['cover_image'])): ?>

    <img
        src="<?= htmlspecialchars($song['cover_image']) ?>"
        alt="Song Cover"
        width="200"
        height="200"
        style="object-fit: cover; border-radius: 10px;"
    >

<?php endif; ?>

<?php if (!empty($song['artist_image'])): ?>
    <img
        src="<?= htmlspecialchars($song['artist_image']) ?>"
        alt="Artist Profile Picture"
        width="100"
        height="100"
        style="border-radius: 50%; object-fit: cover;"
    >

<?php endif; ?>

                    <h3><?= htmlspecialchars($song['title']) ?></h3>
<p>
    <a href="song_details.php?id=<?= $song['song_id'] ?>">
        🎵 View Details
    </a>
</p>
<p>
    <a href="rate_song.php?id=<?= $song['song_id'] ?>">
        ⭐ Rate and Review
    </a>
</p>
                    <p>
                        Artist:
                        <?= htmlspecialchars($song['artist_name']) ?>
                    </p>

                    <p>
                        Genre:
                        <?= htmlspecialchars($song['genre'] ?? '') ?>
                    </p>
 <p>
    ⭐ Average Rating:

    <?= str_repeat("⭐", (int) round($song['average_rating'])) ?>
    <?= str_repeat("☆", 5 - (int) round($song['average_rating'])) ?>

    <?= number_format((float)$song['average_rating'], 1) ?>/5

    (<?= (int)$song['total_reviews'] ?>
    <?= (int)$song['total_reviews'] === 1 ? 'review' : 'reviews' ?>)
</p>

                     <audio controls onplay="recordPlayedSong(<?= (int)$song['song_id'] ?>)">
    <source src="<?= htmlspecialchars($song['file_path']) ?>" type="audio/mpeg">
    Your browser does not support audio.
</audio>
<p>
    <a href="add_favorite.php?id=<?= $song['song_id'] ?>">
        ❤️ Add to Favorites
    </a>
</p>
<p>
    <a href="add_to_playlist.php?id=<?= $song['song_id'] ?>">
        ➕ Add to Playlist
    </a>
</p>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No songs are available yet.</p>

        <?php endif; ?>
</div>

    </main>
<script>
function recordPlayedSong(songId) {

    fetch("record_play.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "song_id=" + encodeURIComponent(songId)
    })
    .then(response => response.text())
    .then(result => {
        console.log(result);
    })
    .catch(error => {
        console.error("Error recording song:", error);
    });

}
</script>

</body>
</html>