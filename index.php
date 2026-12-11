 <?php

require_once __DIR__ . '/models/Song.php';

$songModel = new Song($pdo);

$songs = $songModel->getAllSongs();
// Get recent listener reviews
$reviewSql = "SELECT song_reviews.*, 
              users.username,
              songs.title AS song_title
              FROM song_reviews
              INNER JOIN users
              ON song_reviews.user_id = users.user_id
              INNER JOIN songs
              ON song_reviews.song_id = songs.song_id
              ORDER BY song_reviews.created_at DESC
              LIMIT 5";

$reviewStmt = $pdo->query($reviewSql);

$recentReviews = $reviewStmt->fetchAll(PDO::FETCH_ASSOC);
// Get all artists
$sql = "SELECT * FROM artists ORDER BY name ASC";

$stmt = $pdo->query($sql);

$artists = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Catalog System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <h1>🎵 Music Catalog System</h1>
        <p>Discover your favorite music, artists and playlists.</p>
    </header>
<nav>
    <a href="index.php">Home</a>
    <a href="#songs">Browse Songs</a>
    <a href="#artists">Browse Artists</a>
    <a href="login.php">Artist Login</a>
    <a href="register.php">Artist Registration</a>
    <a href="listener_login.php">Listener Login</a>
    <a href="listener_register.php">Listener Registration</a>
</nav>
     

    <main>
        <section class="welcome">
            <h2>Welcome to Music Catalog</h2>
            <p>Explore music from different artists and enjoy your favorite songs.</p>
        </section>

         <section class="search">
    <h2>Find Your Music</h2>

    <input
        type="text"
        id="searchInput"
        placeholder="Search for songs or artists..."
    >

    <button onclick="searchSongs()">Search</button>
</section>

 <section class="songs" id="songs">
    <h2>Featured Songs</h2>

    <div class="song-container">

        <?php if (!empty($songs)): ?>

            <?php foreach ($songs as $song): ?>

                <div class="song-card">
                     <?php if (!empty($song['cover_image'])): ?>

    <img
        src="<?= htmlspecialchars($song['cover_image']) ?>"
        alt="Cover of <?= htmlspecialchars($song['title']) ?>"
        width="200"
        height="200"
        style="object-fit: cover; border-radius: 10px;"
    >

<?php else: ?>

    <div class="song-cover">🎵</div>

<?php endif; ?>

                    <h3><?= htmlspecialchars($song['title']) ?></h3>

                    <p>Artist: <?= htmlspecialchars($song['artist_name']) ?></p>

                    <p>Genre: <?= htmlspecialchars($song['genre'] ?? '') ?></p>
<p>
    ⭐ Average Rating:

    <?= str_repeat("⭐", (int) round($song['average_rating'])) ?>
    <?= str_repeat("☆", 5 - (int) round($song['average_rating'])) ?>

    <?= number_format((float)$song['average_rating'], 1) ?>/5

    (<?= (int)$song['total_reviews'] ?>
    <?= (int)$song['total_reviews'] === 1 ? 'review' : 'reviews' ?>)
</p>

                    <audio controls>
                        <source src="<?= htmlspecialchars($song['file_path']) ?>" type="audio/mpeg">
                        Your browser does not support audio.
                    </audio>
                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No songs available yet.</p>

        <?php endif; ?>

    </div>
</section>

  <section class="artists" id="artists">
<section id="reviews">

    <h2>⭐ Recent Listener Reviews</h2>

    <?php if (!empty($recentReviews)): ?>

        <div class="song-container">

            <?php foreach ($recentReviews as $review): ?>

                <div class="song-card">

                    <h3>
                        <?= htmlspecialchars($review['song_title']) ?>
                    </h3>

                    <p>
                        Listener:
                        <?= htmlspecialchars($review['username']) ?>
                    </p>

                    <p>
                        Rating:
                        <?= str_repeat("⭐", (int)$review['rating']) ?>
                        (<?= (int)$review['rating'] ?>/5)
                    </p>

                    <p>
                        <?= nl2br(htmlspecialchars($review['review'] ?? '')) ?>
                    </p>

                    <p>
                        <small>
                            <?= htmlspecialchars($review['created_at']) ?>
                        </small>
                    </p>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <p>No listener reviews yet.</p>

    <?php endif; ?>

</section>

    <h2>Our Artists</h2>

    <p>Discover talented artists and enjoy their music.</p>

    <div class="song-container">

        <?php if (!empty($artists)): ?>

            <?php foreach ($artists as $artist): ?>

                <div class="song-card">

<?php if (!empty($artist['profile_image'])): ?>

    <img
        src="<?= htmlspecialchars($artist['profile_image']) ?>"
        alt="Profile picture of <?= htmlspecialchars($artist['name']) ?>"
         width="150"
height="150"
        style="border-radius: 50%; object-fit: cover;"
    >

<?php endif; ?>
                    <h3><?= htmlspecialchars($artist['name']) ?></h3>
                   <p>
                        <a href="artist_profile.php?id=<?= $artist['artist_id'] ?>">
                          View Artist Profile
                      </a>
                  </p>

                    <p>
                        Genre:
                        <?= htmlspecialchars($artist['genre'] ?? '') ?>
                    </p>

                    <p>
                        <?= htmlspecialchars($artist['bio'] ?? 'No biography available.') ?>
                    </p>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No artists available yet.</p>

        <?php endif; ?>

    </div>

</section>

          </main>

    <footer>
        <p>&copy; 2026 Music Catalog System. All rights reserved.</p>
    </footer>

    <script src="assets/js/script.js"></script>

</body>
</html>