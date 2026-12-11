 <?php

session_start();

require_once __DIR__ . '/config/database.php';

// Check if the artist is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'artist') {
    header("Location: login.php");
    exit;
}

// Get the logged-in artist's ID
$sql = "SELECT artist_id FROM artists WHERE user_id = :user_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':user_id' => $_SESSION['user_id']
]);

$artist = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$artist) {
    die("Artist profile not found.");
}

$artist_id = $artist['artist_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $genre = trim($_POST["genre"]);

    $uploadDirectory = __DIR__ . '/uploads/songs/';
$coverDirectory = __DIR__ . '/uploads/covers/';

    if (!isset($_FILES["song_file"]) || $_FILES["song_file"]["error"] !== UPLOAD_ERR_OK) {
        die("Please select a valid MP3 file.");
    }

    $fileName = basename($_FILES["song_file"]["name"]);
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if ($fileExtension !== "mp3") {
        die("Please upload an MP3 file.");
    }

    $newFileName = uniqid("song_", true) . ".mp3";
    $filePath = $uploadDirectory . $newFileName;
// Check cover image
if (!isset($_FILES["cover_image"]) || $_FILES["cover_image"]["error"] !== UPLOAD_ERR_OK) {
    die("Please select a cover image.");
}

$coverExtension = strtolower(pathinfo($_FILES["cover_image"]["name"], PATHINFO_EXTENSION));

$allowedCoverExtensions = ["jpg", "jpeg", "png", "webp"];

if (!in_array($coverExtension, $allowedCoverExtensions)) {
    die("Please upload a JPG, PNG, or WEBP cover image.");
}

$newCoverName = uniqid("cover_", true) . "." . $coverExtension;

$coverPath = $coverDirectory . $newCoverName;

$databaseCoverPath = "uploads/covers/" . $newCoverName;

    if (move_uploaded_file($_FILES["song_file"]["tmp_name"], $filePath)) {
if (!move_uploaded_file($_FILES["cover_image"]["tmp_name"], $coverPath)) {
    die("Cover image upload failed.");
}

        $databasePath = "uploads/songs/" . $newFileName;

         $sql = "INSERT INTO songs (artist_id, title, genre, file_path, cover_image)
        VALUES (:artist_id, :title, :genre, :file_path, :cover_image)";

        $stmt = $pdo->prepare($sql);

         $stmt->execute([
    ':artist_id' => $artist_id,
    ':title' => $title,
    ':genre' => $genre,
    ':file_path' => $databasePath,
    ':cover_image' => $databaseCoverPath
]);

        echo "Song uploaded successfully!";

    } else {
        echo "Song upload failed.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Song</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <h1>Upload Your Music</h1>
        <p>Share your music with listeners.</p>
    </header>

    <main>
        <section class="welcome">

            <h2>Song Upload Form</h2>

            <form action="" method="POST" enctype="multipart/form-data">

                <p>
                    <label>Song Title:</label><br>
                    <input type="text" name="title" required>
                </p>

                <p>
                    <label>Genre:</label><br>
                    <input type="text" name="genre" required>
                </p>

                <p>
                    <label>Select MP3 File:</label><br>
                    <input type="file" name="song_file" accept=".mp3,audio/mpeg" required>
                </p>
              <p>
                    <label>Select Song Cover Image:</label><br>
                    <input type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp" required>
                 </p>

                <button type="submit" class="play-button">
                    Upload Song
                </button>

            </form>

        </section>
    </main>

</body>
</html>