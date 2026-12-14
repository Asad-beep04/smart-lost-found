<?php
// api/stats.php — numbers for the admin dashboard
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth.php';

requireRole('admin');

$byStatus = q($pdo, "SELECT status, COUNT(*) FROM items GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
$pending  = (int) q($pdo, "SELECT COUNT(*) FROM claims WHERE status = 'pending'")->fetchColumn();

$hotspots = q($pdo,
    "SELECT building, COUNT(*) AS total FROM items
     GROUP BY building ORDER BY total DESC LIMIT 5")->fetchAll();
foreach ($hotspots as &$h) {
    $h['name'] = $config['buildings'][$h['building']]['name'] ?? $h['building'];
}
unset($h);

$logs = q($pdo,
    "SELECT l.created_at, l.action, l.details, i.id AS item_id, i.title, u.name AS admin_name
     FROM logs l
     JOIN items i ON i.id = l.item_id
     JOIN users u ON u.id = l.admin_id
     ORDER BY l.id DESC LIMIT 15")->fetchAll();

json_out([
    'ok'       => true,
    'open'     => (int) ($byStatus['open'] ?? 0),
    'matched'  => (int) ($byStatus['matched'] ?? 0),
    'returned' => (int) ($byStatus['returned'] ?? 0),
    'pending'  => $pending,
    'hotspots' => $hotspots,
    'logs'     => $logs,
]);
