 <?php

session_start();

require_once __DIR__ . '/config/database.php';

// Check admin access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}

// Allow POST requests only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: admin_users.php");
    exit;
}

// Get submitted information
$userId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$role = $_POST['role'] ?? '';

// Validate information
if (!$userId || $username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid user information.");
}

$allowedRoles = ['listener', 'artist', 'admin'];

if (!in_array($role, $allowedRoles, true)) {
    die("Invalid user role.");
}

// Get the existing user's role
$stmt = $pdo->prepare(
    "SELECT role FROM users WHERE user_id = ?"
);
$stmt->execute([$userId]);

$existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$existingUser) {
    die("User not found.");
}

// Prevent administrator from changing their own role
if (
    $userId === (int)$_SESSION['user_id']
    && $role !== 'admin'
) {
    die("You cannot change your own administrator role.");
}

// Prevent demoting the last administrator
if ($existingUser['role'] === 'admin' && $role !== 'admin') {

    $stmt = $pdo->query(
        "SELECT COUNT(*) FROM users WHERE role = 'admin'"
    );

    $adminCount = (int)$stmt->fetchColumn();

    if ($adminCount <= 1) {
        die("You cannot remove the last administrator.");
    }
}

// Prevent duplicate email addresses
$sql = "SELECT user_id FROM users
        WHERE email = ? AND user_id != ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$email, $userId]);

if ($stmt->fetch()) {
    die("This email address is already used by another account.");
}

// Update user information
$sql = "UPDATE users
        SET username = ?, email = ?, role = ?
        WHERE user_id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $username,
    $email,
    $role,
    $userId
]);

header("Location: admin_users.php");
exit;

?>