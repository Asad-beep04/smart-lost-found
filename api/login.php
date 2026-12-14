<?php
// api/login.php — check email + password and start a session
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(['ok' => false, 'error' => 'Method not allowed'], 405);
}

$email    = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

$user = q($pdo, "SELECT * FROM users WHERE email = ?", [$email])->fetch();

// same message for "no such user" and "wrong password", so emails cannot be guessed
if (!$user || !password_verify($password, $user['password_hash'])) {
    json_out(['ok' => false, 'error' => 'Wrong email or password.'], 401);
}

loginUser($user);
json_out(['ok' => true, 'user' => ['name' => $user['name'], 'role' => $user['role']]]);
