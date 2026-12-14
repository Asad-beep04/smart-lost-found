<?php
// auth.php — sessions, login checks and roles

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,                     // JavaScript cannot read the session cookie
        'samesite' => 'Lax',                    // other sites cannot send our forms with it
        'secure'   => !empty($_SERVER['HTTPS']) // cookie only over HTTPS when the site uses it
    ]);
    session_start();
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function loginUser(array $user): void
{
    session_regenerate_id(true);                // new session id after login
    $_SESSION['user'] = [
        'id'    => (int) $user['id'],
        'name'  => $user['name'],
        'email' => $user['email'],
        'role'  => $user['role'],
    ];
}

// For API files: answer 401 / 403 as JSON
function requireLogin(): array
{
    $user = currentUser();
    if (!$user) {
        json_out(['ok' => false, 'error' => 'Please log in first.'], 401);
    }
    return $user;
}

function requireRole(string $role): array
{
    $user = requireLogin();
    if ($user['role'] !== $role) {
        json_out(['ok' => false, 'error' => 'Only an admin can do this.'], 403);
    }
    return $user;
}

// For pages: send the visitor to the login page instead
function pageRequireLogin(): array
{
    $user = currentUser();
    if (!$user) {
        header('Location: login.php?next=' . urlencode(basename($_SERVER['SCRIPT_NAME']) . (empty($_SERVER['QUERY_STRING']) ? '' : '?' . $_SERVER['QUERY_STRING'])));
        exit;
    }
    return $user;
}
