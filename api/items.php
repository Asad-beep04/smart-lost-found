<?php
// api/items.php — POST: create a report · GET: search, one item, or my items
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/match.php';
require_once __DIR__ . '/../lib/upload.php';
require_once __DIR__ . '/../lib/mailer.php';

// read a GET value as a trimmed string ('' if missing)
function get(string $key): string
{
    return is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : '';
}

/* ---------- POST: create a lost / found report ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = requireLogin();                       // 401 if no session

    $type        = $_POST['type'] ?? '';
    $title       = trim($_POST['title'] ?? '');
    $category    = $_POST['category'] ?? '';
    $building    = $_POST['building'] ?? '';
    $date        = $_POST['date'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $hidden      = trim($_POST['hidden_detail'] ?? '');

    $errors = [];
    if (!in_array($type, ['lost', 'found'], true))            $errors[] = 'Choose lost or found.';
    if (mb_strlen($title) < 3 || mb_strlen($title) > 100)     $errors[] = 'Title must be 3–100 characters.';
    if (!in_array($category, $config['categories'], true))    $errors[] = 'Choose a valid category.';
    if (!isset($config['buildings'][$building]))              $errors[] = 'Choose a valid building.';
    $d = DateTime::createFromFormat('!Y-m-d', (string) $date);
    if (!$d || $d->format('Y-m-d') !== $date || $d > new DateTime('today')) {
        $errors[] = 'Enter a valid date (not in the future).';
    }
    if (mb_strlen($description) > 1000)                       $errors[] = 'Description is too long.';
    if (mb_strlen($hidden) > 255)                             $errors[] = 'Private detail is too long.';
    if ($errors) {
        json_out(['ok' => false, 'error' => implode(' ', $errors)], 400);
    }

    $photo = null;
    if (!empty($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $photo = savePhoto($_FILES['photo']);     // 400 if it is not a real image
    }

    $stmt = $pdo->prepare(
        "INSERT INTO items (user_id, type, title, description, category,
                            building, item_date, photo, hidden_detail, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'open')");
    $stmt->execute([$user['id'], $type, $title, $description, $category,
                    $building, $date, $photo, $hidden !== '' ? $hidden : null]);
    $id = (int) $pdo->lastInsertId();

    $matches = findMatches($pdo, $id);           // api/match.php
    if ($matches) {
        markMatched($pdo, $id, $matches);
        foreach ($matches as $m) {
            sendMatchEmail($pdo, $id, $m);        // PHPMailer, lib/mailer.php
        }
    }
    json_out(['ok' => true, 'id' => $id, 'matches' => publicMatches($matches)]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_out(['ok' => false, 'error' => 'Method not allowed'], 405);
}

/* ---------- GET ?id=5 : one item ---------- */
if (get('id') !== '') {
    $item = q($pdo,
        "SELECT i.*, u.name AS reporter
         FROM items i JOIN users u ON u.id = i.user_id
         WHERE i.id = ?", [(int) get('id')])->fetch();
    if (!$item) {
        json_out(['ok' => false, 'error' => 'Item not found.'], 404);
    }
    $me = currentUser();
    $item['is_mine'] = $me && $me['id'] === (int) $item['user_id'];
    if (!$item['is_mine'] && (!$me || $me['role'] !== 'admin')) {
        unset($item['hidden_detail']);            // private: only owner and admin see it
    }
    json_out(['ok' => true, 'item' => $item]);
}

/* ---------- GET ?mine=1 : my reports + their matches ---------- */
if (get('mine') !== '') {
    $me = requireLogin();
    $items = q($pdo, "SELECT * FROM items WHERE user_id = ? ORDER BY created_at DESC, id DESC", [$me['id']])->fetchAll();
    foreach ($items as &$it) {
        $it['matches'] = $it['status'] === 'returned' ? [] : publicMatches(findMatches($pdo, (int) $it['id']));
    }
    unset($it);
    json_out(['ok' => true, 'items' => $items]);
}

/* ---------- GET : search with filters ---------- */
$where  = [];
$params = [];

$status = get('status');
if ($status === 'returned')  $where[] = "i.status = 'returned'";
elseif ($status !== 'all')   $where[] = "i.status <> 'returned'";   // default: still waiting

if (get('q') !== '') {
    $where[]  = '(i.title LIKE ? OR i.description LIKE ?)';
    $params[] = '%' . get('q') . '%';
    $params[] = '%' . get('q') . '%';
}
foreach (['type', 'category', 'building'] as $field) {      // fixed column names, values bound
    if (get($field) !== '') {
        $where[]  = "i.$field = ?";
        $params[] = get($field);
    }
}
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', get('from'))) { $where[] = 'i.item_date >= ?'; $params[] = get('from'); }
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', get('to')))   { $where[] = 'i.item_date <= ?'; $params[] = get('to'); }

$sql = "SELECT i.id, i.type, i.title, i.description, i.category, i.building,
               i.item_date, i.photo, i.status, i.created_at
        FROM items i"
     . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
     . ' ORDER BY i.created_at DESC, i.id DESC LIMIT 100';

json_out(['ok' => true, 'items' => q($pdo, $sql, $params)->fetchAll()]);
