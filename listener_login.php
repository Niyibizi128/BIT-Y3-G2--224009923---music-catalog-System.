<?php

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/remember_me.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM users
            WHERE email = :email
            AND role = 'listener'";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':email' => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

     if ($user && password_verify($password, $user['password_hash'])) {

    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    if (isset($_POST['remember_me'])) {
        rememberUser($pdo, $user);
    } else {
        forgetRememberedUser($pdo);
    }

    header("Location: listener_dashboard.php");
    exit;

    } else {

        $message = "Invalid email or password.";

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Listener Login</title>
</head>

<body>

    <h1>Listener Login</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
<label>
    <input type="checkbox" name="remember_me" value="1">
    Remember Me (Stay logged in for 30 days)
</label>
<br><br>

        <button type="submit">Login</button>

    </form>

</body>
</html>