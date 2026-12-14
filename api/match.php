<?php
// api/match.php — the auto-match rule (used by api/items.php)

// Find open reports that could be the "other half" of item $id
function findMatches(PDO $pdo, int $id): array
{
    global $config;
    $days = (int) $config['match_days'];
    $sql = "SELECT b.id, b.user_id, b.title, b.type, b.item_date, b.building,
                   u.name AS owner_name, u.email AS owner_email
            FROM items a
            JOIN items b ON b.category = a.category
                        AND b.building = a.building
                        AND b.type <> a.type                       -- lost vs found
                        AND ABS(DATEDIFF(a.item_date, b.item_date)) <= ?
            JOIN users u ON u.id = b.user_id
            WHERE a.id = ?
              AND b.status <> 'returned'
              AND b.user_id <> a.user_id";
    return q($pdo, $sql, [$days, $id])->fetchAll();
}

// Mark the new item and its matches as 'matched'
function markMatched(PDO $pdo, int $id, array $matches): void
{
    $ids = array_merge([$id], array_column($matches, 'id'));
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    q($pdo, "UPDATE items SET status = 'matched' WHERE status = 'open' AND id IN ($placeholders)", $ids);
}

// Only the fields the browser may see (no emails)
function publicMatches(array $matches): array
{
    return array_map(fn($m) => [
        'id'        => (int) $m['id'],
        'title'     => $m['title'],
        'type'      => $m['type'],
        'item_date' => $m['item_date'],
        'building'  => $m['building'],
    ], $matches);
}

// This file only holds functions: opening it directly shows nothing
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(404);
    exit;
}
