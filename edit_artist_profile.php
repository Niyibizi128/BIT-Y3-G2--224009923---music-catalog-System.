 <?php

session_start();

require_once __DIR__ . '/config/database.php';

// Check whether the artist is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'artist') {
    header("Location: login.php");
    exit;
}

// Get the logged-in artist's profile
$sql = "SELECT * FROM artists WHERE user_id = :user_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':user_id' => $_SESSION['user_id']
]);

$artist = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$artist) {
    die("Artist profile not found.");
}

$message = "";
// Remove artist profile picture
if (isset($_POST['remove_profile_image'])) {

    if (!empty($artist['profile_image'])) {

        $imagePath = __DIR__ . '/' . $artist['profile_image'];

        // Delete the image file
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        // Remove image path from database
        $sql = "UPDATE artists
                SET profile_image = NULL
                WHERE user_id = :user_id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':user_id' => $_SESSION['user_id']
        ]);

        $artist['profile_image'] = null;

        $message = "Profile picture removed successfully!";
    }
}

// Update artist profile
 if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['remove_profile_image'])) {

    $name = trim($_POST['name']);
    $genre = trim($_POST['genre']);
    $bio = trim($_POST['bio']);

    $profileImage = $artist['profile_image'];

    if (empty($name)) {

        $message = "Please enter your artist name.";

    } else {

        // Check whether a profile picture was selected
        if (
            isset($_FILES['profile_image']) &&
            $_FILES['profile_image']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES['profile_image']['error'] !== UPLOAD_ERR_OK) {
                die("Profile picture upload failed.");
            }

            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

            $imageInfo = getimagesize($_FILES['profile_image']['tmp_name']);

            if (
                !$imageInfo ||
                !in_array($imageInfo['mime'], $allowedTypes, true)
            ) {
                die("Please upload a JPG, PNG, or WEBP image.");
            }

            if ($_FILES['profile_image']['size'] > 2 * 1024 * 1024) {
                die("Image must not be larger than 2 MB.");
            }

            $extension = image_type_to_extension($imageInfo[2], false);

            $newImageName = uniqid('artist_', true) . '.' . $extension;

            $uploadDirectory = __DIR__ . '/uploads/artists/';

            $destination = $uploadDirectory . $newImageName;
           
if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $destination)) {

    // Delete the old profile picture if one exists
    if (!empty($artist['profile_image'])) {

        $oldImagePath = __DIR__ . '/' . $artist['profile_image'];

        if (file_exists($oldImagePath)) {
            unlink($oldImagePath);
        }
    }

    $profileImage = 'uploads/artists/' . $newImageName;

} else {

    die("Could not save the profile picture.");
}

}

           

        // Update artist information and profile picture
        $sql = "UPDATE artists
                SET name = :name,
                    genre = :genre,
                    bio = :bio,
                    profile_image = :profile_image
                WHERE user_id = :user_id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':name' => $name,
            ':genre' => $genre,
            ':bio' => $bio,
            ':profile_image' => $profileImage,
            ':user_id' => $_SESSION['user_id']
        ]);

        $message = "Artist profile updated successfully!";

        // Update displayed information
        $artist['name'] = $name;
        $artist['genre'] = $genre;
        $artist['bio'] = $bio;
        $artist['profile_image'] = $profileImage;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Artist Profile</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <header>
        <h1>Edit Artist Profile</h1>
    </header>

    <main>
<?php if (!empty($artist['profile_image'])): ?>

    <h3>Current Profile Picture</h3>

    <img
        src="<?= htmlspecialchars($artist['profile_image']) ?>"
        alt="Artist Profile Picture"
        width="150"
    >

    <form method="POST">
        <button
            type="submit"
            name="remove_profile_image"
            value="1"
        >
            Remove Profile Picture
        </button>
    </form>

<?php endif; ?>
         

        <form method="POST" enctype="multipart/form-data">

            <label>Artist Name:</label>

            <input
                type="text"
                name="name"
                value="<?= htmlspecialchars($artist['name']) ?>"
                required
            >

            <label>Music Genre:</label>

            <input
                type="text"
                name="genre"
                value="<?= htmlspecialchars($artist['genre'] ?? '') ?>"
            >

            <label>Biography:</label>

            <textarea name="bio"><?= htmlspecialchars($artist['bio'] ?? '') ?></textarea>

            <label>Profile Picture:</label>

            <input
                type="file"
                name="profile_image"
                accept="image/jpeg,image/png,image/webp"
            >

            <p>Allowed formats: JPG, PNG, WEBP. Maximum size: 2 MB.</p>

            <button type="submit">Update Profile</button>

        </form>

        <p>
            <a href="artist_dashboard.php">Return to Dashboard</a>
        </p>

    </main>

</body>
</html>