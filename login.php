 <?php

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/remember_me.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email = :email AND role = 'artist'";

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

        header("Location: artist_dashboard.php");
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artist Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <h1>Artist Login</h1>
        <p>Welcome back to your music account.</p>
    </header>

    <main>
        <section class="welcome">

            <h2>Login Here</h2>

            <p><?= htmlspecialchars($message) ?></p>

            <form method="POST">

                <p>
                    <label>Email:</label><br>
                    <input type="email" name="email" required>
                </p>

                <p>
                    <label>Password:</label><br>
                        <input type="password" name="password" required>
                </p>
<p>
    <label>
        <input type="checkbox" name="remember_me" value="1">
        Remember Me (Stay logged in for 30 days)
    </label>
</p>

                <button type="submit" class="play-button">
                    Login
                </button>

            </form>

        </section>
    </main>

</body>
</html>