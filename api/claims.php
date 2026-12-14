<?php
// api/claims.php — submit a claim, list claims, admin approve / reject
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/match.php';

$action = is_string($_GET['action'] ?? null) ? $_GET['action'] : '';

/* ---------- GET: list claims ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $me = requireLogin();
    if (($_GET['scope'] ?? '') === 'admin') {
        requireRole('admin');                                   // 403 for students
        $rows = q($pdo,
            "SELECT c.id, c.item_id, c.secret_answer, c.status, c.created_at,
                    i.title, i.photo, i.building, i.hidden_detail, i.description,
                    f.name AS finder_name,
                    u.name AS claimant_name, u.uid AS claimant_uid, u.email AS claimant_email
             FROM claims c
             JOIN items i ON i.id = c.item_id
             JOIN users f ON f.id = i.user_id
             JOIN users u ON u.id = c.claimant_id
             ORDER BY c.status = 'pending' DESC, c.created_at DESC, c.id DESC
             LIMIT 100")->fetchAll();
    } else {
        $rows = q($pdo,
            "SELECT c.id, c.item_id, c.status, c.created_at, i.title, i.building
             FROM claims c JOIN items i ON i.id = c.item_id
             WHERE c.claimant_id = ?
             ORDER BY c.created_at DESC, c.id DESC", [$me['id']])->fetchAll();
    }
    json_out(['ok' => true, 'claims' => $rows]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(['ok' => false, 'error' => 'Method not allowed'], 405);
}

/* ---------- POST ?action=approve | reject : admin decision ---------- */
if ($action === 'approve' || $action === 'reject') {
    $admin   = requireRole('admin');                            // 403 otherwise
    $claimId = (int) ($_POST['claim_id'] ?? 0);

    $pdo->beginTransaction();                                   // all-or-nothing
    try {
        $claim = q($pdo,
            "SELECT c.*, u.name, u.uid FROM claims c JOIN users u ON u.id = c.claimant_id
             WHERE c.id = ? FOR UPDATE", [$claimId])->fetch();
        if (!$claim || $claim['status'] !== 'pending') {
            $pdo->rollBack();
            json_out(['ok' => false, 'error' => 'Claim not found or already decided.'], 409);
        }
        $itemId = (int) $claim['item_id'];

        if ($action === 'approve') {
            q($pdo, "UPDATE claims SET status = 'approved' WHERE id = ?", [$claimId]);
            q($pdo, "UPDATE items  SET status = 'returned' WHERE id = ?", [$itemId]);
            q($pdo, "UPDATE claims SET status = 'rejected'
                     WHERE item_id = ? AND status = 'pending'", [$itemId]);
            // the owner's own "lost" report for this item is solved too
            foreach (findMatches($pdo, $itemId) as $m) {
                if ((int) $m['user_id'] === (int) $claim['claimant_id']) {
                    q($pdo, "UPDATE items SET status = 'returned' WHERE id = ?", [$m['id']]);
                }
            }
            q($pdo, "INSERT INTO logs (item_id, admin_id, action, details)
                     VALUES (?, ?, 'handover', ?)",
              [$itemId, $admin['id'], "Claim #$claimId approved, handed to {$claim['name']} ({$claim['uid']})"]);
        } else {
            q($pdo, "UPDATE claims SET status = 'rejected' WHERE id = ?", [$claimId]);
            q($pdo, "INSERT INTO logs (item_id, admin_id, action, details)
                     VALUES (?, ?, 'rejected', ?)",
              [$itemId, $admin['id'], "Claim #$claimId by {$claim['name']} ({$claim['uid']}) rejected"]);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();                                   // nothing is half-saved
        }
        throw $e;
    }
    json_out(['ok' => true]);
}

/* ---------- POST : a student claims a found item ---------- */
$me     = requireLogin();
$itemId = (int) ($_POST['item_id'] ?? 0);
$answer = trim($_POST['secret_answer'] ?? '');

if (mb_strlen($answer) < 5 || mb_strlen($answer) > 500) {
    json_out(['ok' => false, 'error' => 'Describe the detail in 5–500 characters.'], 400);
}
$item = q($pdo, "SELECT id, user_id, type, status FROM items WHERE id = ?", [$itemId])->fetch();
if (!$item) {
    json_out(['ok' => false, 'error' => 'Item not found.'], 404);
}
if ($item['type'] !== 'found') {
    json_out(['ok' => false, 'error' => 'Only found items can be claimed.'], 400);
}
if ($item['status'] === 'returned') {
    json_out(['ok' => false, 'error' => 'This item was already returned.'], 400);
}
if ((int) $item['user_id'] === $me['id']) {
    json_out(['ok' => false, 'error' => 'You reported this item yourself.'], 400);
}
$already = q($pdo, "SELECT 1 FROM claims WHERE item_id = ? AND claimant_id = ? AND status = 'pending'",
             [$itemId, $me['id']])->fetchColumn();
if ($already) {
    json_out(['ok' => false, 'error' => 'You already have a pending claim for this item.'], 409);
}

q($pdo, "INSERT INTO claims (item_id, claimant_id, secret_answer) VALUES (?, ?, ?)",
  [$itemId, $me['id'], $answer]);
json_out(['ok' => true, 'id' => (int) $pdo->lastInsertId()]);
