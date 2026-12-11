<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Protect this page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}

 // Search registered users
$search = trim($_GET['search'] ?? '');

$sql = "SELECT user_id, username, email, role, created_at
        FROM users
        WHERE username LIKE ?
        OR email LIKE ?
        OR role LIKE ?
        ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);

$searchTerm = "%" . $search . "%";

$stmt->execute([
    $searchTerm,
    $searchTerm,
    $searchTerm
]);

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Users</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header>

    <h1>👥 Manage Users</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="admin_users.php">Manage Users</a>
        <a href="admin_logout.php">Logout</a>
    </nav>

</header>

<main>

    <h2>Registered Users</h2>

<input
    type="text"
    id="userSearch"
    placeholder="Search by username, email or role..."
>

<a href="admin_users.php">Clear Search</a>
<div id="userResults">

    <?php if (!empty($users)): ?>

        <?php foreach ($users as $user): ?>

            <div class="song-card">

                <h3>
                    <?= htmlspecialchars($user['username']) ?>
                </h3>

                <p>
                    User ID:
                    <?= (int)$user['user_id'] ?>
                </p>

                <p>
                    Email:
                    <?= htmlspecialchars($user['email']) ?>
                </p>

                <p>
                    Role:
                    <?= htmlspecialchars($user['role']) ?>
                </p>

                <p>
                    Registered:
                    <?= htmlspecialchars($user['created_at']) ?>
                </p>
<a href="admin_edit_user.php?id=<?= (int)$user['user_id'] ?>">
    ✏️ Edit User
</a>
<form action="admin_delete_user.php" method="POST"
      onsubmit="return confirm('Are you sure you want to permanently delete this user account?');">

    <input
        type="hidden"
        name="user_id"
        value="<?= (int)$user['user_id'] ?>"
    >

    <button type="submit">🗑️ Delete User</button>

</form>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>No registered users found.</p>

    <?php endif; ?>
</div>

</main>
<script>

const userSearch = document.getElementById('userSearch');
const userResults = document.getElementById('userResults');

userSearch.addEventListener('input', function () {

    const searchValue = this.value;

    fetch('search_users.php?search=' + encodeURIComponent(searchValue))
        .then(response => response.text())
        .then(data => {
            userResults.innerHTML = data;
        })
        .catch(error => {
            console.error('Search error:', error);
        });

});

</script>

</body>
</html>
