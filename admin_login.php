<?php

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/remember_me.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $sql = "SELECT * FROM users
            WHERE email = ? AND role = 'admin'";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

     if ($admin && password_verify($password, $admin['password_hash'])) {

    session_regenerate_id(true);

    $_SESSION['user_id'] = $admin['user_id'];
    $_SESSION['username'] = $admin['username'];
    $_SESSION['role'] = 'admin';

    if (isset($_POST['remember_me'])) {
        rememberUser($pdo, $admin);
    } else {
        forgetRememberedUser($pdo);
    }

    header("Location: admin_dashboard.php");
    exit;
} 
else {

        $message = "Invalid administrator email or password.";

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header>

    <h1>🔐 Administrator Login</h1>

    <nav>
        <a href="index.php">Home</a>
    </nav>

</header>

<main>

    <h2>Login to Admin Account</h2>

    <p><?= htmlspecialchars($message) ?></p>

    <form method="POST">

    <label>Email Address:</label>

    <input
        type="email"
        name="email"
        required
    >

    <br><br>

    <label>Password:</label>

    <input
        type="password"
        name="password"
        required
    >

    <br><br>

    <label>
        <input type="checkbox" name="remember_me" value="1">
        Remember Me (Stay logged in for 30 days)
    </label>

    <br><br>

    <button type="submit">Login</button>

</form>

</main>

</body>
</html>
