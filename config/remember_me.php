
<?php

// Remember Me settings
define('REMEMBER_COOKIE', 'music_catalog_remember');
define('REMEMBER_DAYS', 30);
define('REMEMBER_SECONDS', 30 * 24 * 60 * 60);

// Set secure cookie options
function rememberCookieOptions($expires)
{
    return [
        'expires' => $expires,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ];
}
// Create a Remember Me token for the logged-in user
function rememberUser(PDO $pdo, array $user)
{
    // Generate a secure random token
    $secret = bin2hex(random_bytes(32));

    // Store only the hashed token in the database
    $tokenHash = hash('sha256', $secret);

    // Calculate expiration date
    $expiresAt = date(
        'Y-m-d H:i:s',
        time() + REMEMBER_SECONDS
    );

    // Save the token in the database
    $sql = "INSERT INTO remember_tokens
            (user_id, token_hash, expires_at)
            VALUES (:user_id, :token_hash, :expires_at)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':user_id' => $user['user_id'],
        ':token_hash' => $tokenHash,
        ':expires_at' => $expiresAt
    ]);

    // Get the ID of the saved token
    $tokenId = $pdo->lastInsertId();

    // Set the browser cookie
    $cookieValue = $tokenId . '.' . $secret;

    setcookie(
        REMEMBER_COOKIE,
        $cookieValue,
        rememberCookieOptions(time() + REMEMBER_SECONDS)
    );

    // Remember the token ID in the current session
    $_SESSION['remember_token_id'] = $tokenId;
}
// Restore a user's login from the Remember Me cookie
function restoreRememberedUser(PDO $pdo, string $requiredRole): bool
{
    if (isset($_SESSION['user_id'])) {
        return $_SESSION['role'] === $requiredRole;
    }

    if (empty($_COOKIE[REMEMBER_COOKIE])) {
        return false;
    }

    $parts = explode('.', $_COOKIE[REMEMBER_COOKIE], 2);

    if (count($parts) !== 2 ||
        !ctype_digit($parts[0]) ||
        strlen($parts[1]) !== 64) {

        setcookie(
            REMEMBER_COOKIE,
            '',
            rememberCookieOptions(time() - 3600)
        );

        return false;
    }

    $tokenId = (int) $parts[0];
    $secret = $parts[1];

    $sql = "SELECT remember_tokens.*, users.username, users.role
            FROM remember_tokens
            INNER JOIN users
            ON remember_tokens.user_id = users.user_id
            WHERE remember_tokens.token_id = :token_id
            AND remember_tokens.expires_at > NOW()";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':token_id' => $tokenId]);

    $record = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$record ||
        !hash_equals($record['token_hash'], hash('sha256', $secret)) ||
        $record['role'] !== $requiredRole) {

        return false;
    }

    // Rotate the token after successful restoration
    $pdo->beginTransaction();

    try {
        $delete = $pdo->prepare(
            "DELETE FROM remember_tokens WHERE token_id = ?"
        );
        $delete->execute([$tokenId]);

        $user = [
            'user_id' => $record['user_id'],
            'username' => $record['username'],
            'role' => $record['role']
        ];

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        rememberUser($pdo, $user);

        $pdo->commit();

        return true;

    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}// Remove the Remember Me token during logout
function forgetRememberedUser(PDO $pdo): void
{
    $tokenId = $_SESSION['remember_token_id'] ?? null;

    // If the session has no token ID, check the browser cookie
    if (!$tokenId && !empty($_COOKIE[REMEMBER_COOKIE])) {
        $parts = explode('.', $_COOKIE[REMEMBER_COOKIE], 2);

        if (count($parts) === 2 && ctype_digit($parts[0])) {
            $tokenId = (int) $parts[0];
        }
    }

    // Delete only this browser's remembered token
    if ($tokenId) {
        $stmt = $pdo->prepare(
            "DELETE FROM remember_tokens WHERE token_id = ?"
        );

        $stmt->execute([$tokenId]);
    }

    // Clear the browser cookie
    setcookie(
        REMEMBER_COOKIE,
        '',
        rememberCookieOptions(time() - 3600)
    );

    unset($_SESSION['remember_token_id']);
}