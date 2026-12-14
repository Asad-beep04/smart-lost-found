<?php
// item.php — one item: details, pickup point on the map, claim form
$pageTitle = 'Item';
require_once __DIR__ . '/includes/header.php';
$id = (int) ($_GET['id'] ?? 0);
?>
<div class="container py-4">
  <a href="index.php" class="small text-decoration-none"><i class="bi bi-arrow-left"></i> Back to search</a>
  <div id="item" class="mt-3" data-id="<?= $id ?>">
    <div class="text-muted">Loading…</div>
  </div>
</div>
<?php
$pageScripts = ['assets/js/item.js'];
require __DIR__ . '/includes/footer.php';
