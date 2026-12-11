<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Check whether a listener is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'listener') {
    header("Location: listener_login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

$message = "";

// Get current user information
$sql = "SELECT username, email FROM users WHERE user_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    exit("User account not found.");
}

// Update profile when the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid username and email address.";

    } else {

        // Check whether another account already uses this email
        $checkSql = "SELECT user_id FROM users
                     WHERE email = ? AND user_id != ?";

        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([$email, $user_id]);

        if ($checkStmt->fetch()) {

            $message = "This email address is already in use.";

        } else {

            $updateSql = "UPDATE users
                          SET username = ?, email = ?
                          WHERE user_id = ?";

            $updateStmt = $pdo->prepare($updateSql);
            $updateStmt->execute([$username, $email, $user_id]);

            $message = "Profile updated successfully!";

            // Refresh displayed information
            $user['username'] = $username;
            $user['email'] = $email;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Listener Profile</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header>

    <h1>Edit My Profile</h1>

    <nav>
        <a href="listener_dashboard.php">Dashboard</a>
        <a href="listener_profile.php">My Profile</a>
        <a href="listener_logout.php">Logout</a>
    </nav>

</header>

<main>

    <h2>Update Account Information</h2>

    <p><?= htmlspecialchars($message) ?></p>

    <form method="POST">

        <label>Username:</label>

        <input
            type="text"
            name="username"
            value="<?= htmlspecialchars($user['username']) ?>"
            required
        >

        <br><br>

        <label>Email Address:</label>

        <input
            type="email"
            name="email"
            value="<?= htmlspecialchars($user['email']) ?>"
            required
        >

        <br><br>

        <button type="submit">Save Changes</button>

    </form>

</main>

</body>
</html>