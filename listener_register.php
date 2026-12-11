<?php

require_once __DIR__ . '/config/database.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($username) || empty($email) || empty($password)) {

        $message = "Please fill in all fields.";

    } else {

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        try {

            $sql = "INSERT INTO users (username, email, password_hash, role)
                    VALUES (:username, :email, :password_hash, 'listener')";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':password_hash' => $password_hash
            ]);

            $message = "Listener account created successfully!";

        } catch (PDOException $e) {

            $message = "Registration failed. This email may already be registered.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Listener Registration</title>
</head>

<body>

    <h1>Create Listener Account</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Register</button>

    </form>

</body>
</html>