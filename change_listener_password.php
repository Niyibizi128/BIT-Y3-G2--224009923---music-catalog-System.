<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Check whether a listener is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'listener') {
    header("Location: listener_login.php");
    exit;
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Get the current hashed password
    $sql = "SELECT password_hash FROM users WHERE user_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_SESSION['user_id']]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user ||  !password_verify($current_password, $user['password_hash'])) {

        $message = "Your current password is incorrect.";

    } elseif (strlen($new_password) < 8) {

        $message = "Your new password must contain at least 8 characters.";

    } elseif ($new_password !== $confirm_password) {

        $message = "The new passwords do not match.";

    } else {

        // Hash the new password before saving it
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

         $updateSql = "UPDATE users SET password_hash = ? WHERE user_id = ?";
        $updateStmt = $pdo->prepare($updateSql);

        $updateStmt->execute([
            $hashed_password,
            $_SESSION['user_id']
        ]);

        $message = "Password changed successfully!";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Change Password</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header>

    <h1>Change My Password</h1>

    <nav>
        <a href="listener_dashboard.php">Dashboard</a>
        <a href="listener_profile.php">My Profile</a>
        <a href="listener_logout.php">Logout</a>
    </nav>

</header>

<main>

    <h2>Update Your Password</h2>

    <p><?= htmlspecialchars($message) ?></p>

    <form method="POST">

        <label>Current Password:</label>

        <input type="password" name="current_password" required>

        <br><br>

        <label>New Password:</label>

        <input type="password" name="new_password" required>

        <br><br>

        <label>Confirm New Password:</label>

        <input type="password" name="confirm_password" required>

        <br><br>

        <button type="submit">Change Password</button>

    </form>

</main>

</body>
</html>