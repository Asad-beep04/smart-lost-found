<?php
// api/register.php — create a student or staff account
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(['ok' => false, 'error' => 'Method not allowed'], 405);
}

$name     = trim($_POST['name'] ?? '');
$uid      = strtoupper(trim($_POST['uid'] ?? ''));
$email    = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';
$role     = ($_POST['role'] ?? '') === 'staff' ? 'staff' : 'student';   // nobody can register as admin

$errors = [];
if (mb_strlen($name) < 2 || mb_strlen($name) > 100)   $errors[] = 'Enter your full name.';
if (!preg_match('/^[A-Z0-9]{3,20}$/', $uid))          $errors[] = 'University ID: 3–20 letters or digits.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))       $errors[] = 'Enter a valid email.';
if (strlen($password) < 8)                            $errors[] = 'Password must be at least 8 characters.';
if ($errors) {
    json_out(['ok' => false, 'error' => implode(' ', $errors)], 400);
}

if (q($pdo, "SELECT 1 FROM users WHERE email = ?", [$email])->fetchColumn()) {
    json_out(['ok' => false, 'error' => 'An account with this email already exists.'], 409);
}

q($pdo, "INSERT INTO users (uid, name, email, password_hash, role) VALUES (?, ?, ?, ?, ?)",
  [$uid, $name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);

$user = q($pdo, "SELECT * FROM users WHERE id = ?", [(int) $pdo->lastInsertId()])->fetch();
loginUser($user);
json_out(['ok' => true, 'user' => ['name' => $user['name'], 'role' => $user['role']]]);
