<?php
// db.php — one shared database connection + small helpers used by every file

$configFile = __DIR__ . '/config.php';
if (!file_exists($configFile)) {
    http_response_code(500);
    exit('Missing config.php: copy config.sample.php to config.php and fill it in.');
}
$config = require $configFile;
date_default_timezone_set('Europe/Riga');           // our time zone, not the server's

// Send a JSON answer with an HTTP status code and stop
function json_out(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// Prepare + execute in one line: q($pdo, "SELECT ... WHERE id = ?", [$id])
function q(PDO $pdo, string $sql, array $params = []): PDOStatement
{
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

// Any unexpected error: log the details on the server, show a short message to the user
set_exception_handler(function (Throwable $e) {
    error_log((string) $e);
    if (str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/api/')) {
        json_out(['ok' => false, 'error' => 'Server error. Please try again.'], 500);
    }
    http_response_code(500);
    echo 'Server error. Please try again.';
});

$pdo = new PDO(
    "mysql:host={$config['db']['host']};dbname={$config['db']['name']};charset=utf8mb4",
    $config['db']['user'],
    $config['db']['pass'],
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // SQL errors become exceptions
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // rows as ['column' => value]
        PDO::ATTR_EMULATE_PREPARES   => false,                   // real prepared statements
    ]
);

// MySQL uses the same time zone, so created_at shows Riga time
$pdo->exec("SET time_zone = '" . date('P') . "'");
