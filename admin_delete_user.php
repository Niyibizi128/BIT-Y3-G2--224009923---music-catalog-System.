<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Check administrator access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}

// Allow POST requests only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: admin_users.php");
    exit;
}

// Get user ID
$userId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);

if (!$userId) {
    die("Invalid user ID.");
}

// Prevent deleting your own account
if ($userId === (int)$_SESSION['user_id']) {
    die("You cannot delete your own administrator account.");
}

try {

    $pdo->beginTransaction();

    // Find the selected user
    $stmt = $pdo->prepare(
        "SELECT role FROM users WHERE user_id = ?"
    );

    $stmt->execute([$userId]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        throw new Exception("User not found.");
    }

    // Protect the last administrator
    if ($user['role'] === 'admin') {

        $stmt = $pdo->query(
            "SELECT COUNT(*) FROM users WHERE role = 'admin'"
        );

        $adminCount = (int)$stmt->fetchColumn();

        if ($adminCount <= 1) {
            throw new Exception(
                "You cannot delete the last administrator."
            );
        }
    }

    // Check whether this user has an artist profile
    $stmt = $pdo->prepare(
        "SELECT artist_id FROM artists WHERE user_id = ?"
    );

    $stmt->execute([$userId]);

    $artist = $stmt->fetch(PDO::FETCH_ASSOC);

    // Protect uploaded songs
    if ($artist) {

        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM songs WHERE artist_id = ?"
        );

        $stmt->execute([$artist['artist_id']]);

        $songCount = (int)$stmt->fetchColumn();

        if ($songCount > 0) {
            throw new Exception(
                "This artist has uploaded songs. Reassign or handle those songs before deleting the account."
            );
        }
    }

    // Delete playlist-song connections first
    $stmt = $pdo->prepare(
        "DELETE ps FROM playlist_songs ps
         INNER JOIN playlists p
         ON ps.playlist_id = p.playlist_id
         WHERE p.user_id = ?"
    );

    $stmt->execute([$userId]);

    // Delete user's playlists
    $stmt = $pdo->prepare(
        "DELETE FROM playlists WHERE user_id = ?"
    );

    $stmt->execute([$userId]);

    // Delete user's favorites
    $stmt = $pdo->prepare(
        "DELETE FROM favorites WHERE user_id = ?"
    );

    $stmt->execute([$userId]);

    // Delete artist profile if one exists
    $stmt = $pdo->prepare(
        "DELETE FROM artists WHERE user_id = ?"
    );

    $stmt->execute([$userId]);

    // Delete user account
    // Reviews and listening history are removed through CASCADE
    $stmt = $pdo->prepare(
        "DELETE FROM users WHERE user_id = ?"
    );

    $stmt->execute([$userId]);

    $pdo->commit();

    header("Location: admin_users.php");
    exit;

} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    die(htmlspecialchars($e->getMessage()));

}

?>
