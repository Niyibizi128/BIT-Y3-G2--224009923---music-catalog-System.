 <?php

session_start();

require_once __DIR__ . '/config/database.php';

// Allow administrators only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit('Access denied');
}

// Get search keyword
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

// Display matching users
if (!empty($users)):

    foreach ($users as $user):

?>

        <div class="song-card">

            <h3>
                <?= htmlspecialchars($user['username']) ?>
            </h3>

            <p>
                Email:
                <?= htmlspecialchars($user['email']) ?>
            </p>

            <p>
                Role:
                <?= htmlspecialchars($user['role']) ?>
            </p>

            <p>
                User ID:
                <?= (int)$user['user_id'] ?>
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

<?php

    endforeach;

else:

    echo "<p>No registered users found.</p>";

endif;

?>