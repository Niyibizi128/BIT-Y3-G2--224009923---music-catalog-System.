<?php

require_once __DIR__ . '/config/database.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $artist_name = trim($_POST["artist_name"]);
    $genre = trim($_POST["genre"]);

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    try {

        $pdo->beginTransaction();

        $sql = "INSERT INTO users (username, email, password_hash, role)
                VALUES (:username, :email, :password_hash, 'artist')";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':password_hash' => $password_hash
        ]);

        $user_id = $pdo->lastInsertId();

        $sql = "INSERT INTO artists (user_id, name, genre)
                VALUES (:user_id, :name, :genre)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':user_id' => $user_id,
            ':name' => $artist_name,
            ':genre' => $genre
        ]);

        $pdo->commit();

        $message = "Artist registered successfully!";

    } catch (PDOException $e) {

        $pdo->rollBack();

        $message = "Registration failed. This email may already exist.";

    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Artist Registration</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <h1>Artist Registration</h1>
        <p>Create your artist account.</p>
    </header>

    <main>
        <section class="welcome">

            <h2>Register Here</h2>

            <p><?= htmlspecialchars($message) ?></p>

            <form method="POST">

                <p>
                    <label>Username:</label><br>
                    <input type="text" name="username" required>
                </p>

                <p>
                    <label>Email:</label><br>
                    <input type="email" name="email" required>
                </p>

                <p>
                    <label>Password:</label><br>
                    <input type="password" name="password" required minlength="8">
                </p>

                <p>
                    <label>Artist Name:</label><br>
                    <input type="text" name="artist_name" required>
                </p>

                <p>
                    <label>Music Genre:</label><br>
                    <input type="text" name="genre" required>
                </p>

                <button type="submit" class="play-button">
                    Register
                </button>

            </form>

        </section>
    </main>

</body>
</html>