<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Check whether an admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}

// Get user ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid user ID.");
}

$userId = (int) $_GET['id'];

// Get selected user from database
$sql = "SELECT user_id, username, email, role
        FROM users
        WHERE user_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$userId]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit User</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header>

    <h1>✏️ Edit User</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="admin_users.php">Manage Users</a>
        <a href="admin_logout.php">Logout</a>
    </nav>

</header>

<main>

    <div class="song-card">

        <h2>Update User Information</h2>

        <form action="admin_update_user.php" method="POST">

            <input
                type="hidden"
                name="user_id"
                value="<?= (int)$user['user_id'] ?>"
            >

            <label>Username:</label>

            <input
                type="text"
                name="username"
                value="<?= htmlspecialchars($user['username']) ?>"
                required
            >

            <label>Email:</label>

            <input
                type="email"
                name="email"
                value="<?= htmlspecialchars($user['email']) ?>"
                required
            >

            <label>Role:</label>

            <select name="role" required>

                <option value="listener"
                    <?= $user['role'] === 'listener' ? 'selected' : '' ?>>
                    Listener
                </option>

                <option value="artist"
                    <?= $user['role'] === 'artist' ? 'selected' : '' ?>>
                    Artist
                </option>

                <option value="admin"
                    <?= $user['role'] === 'admin' ? 'selected' : '' ?>>
                    Admin
                </option>

            </select>

            <button type="submit">Save Changes</button>

        </form>

    </div>

</main>

</body>
</html>
