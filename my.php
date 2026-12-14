<?php
// my.php — my reports (with possible matches) and my claims
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
pageRequireLogin();

$pageTitle = 'My items';
require_once __DIR__ . '/includes/header.php';
?>
<div class="container py-4">
  <div class="row g-4">
    <div class="col-lg-8">
      <h1 class="h4 mb-3">My reports</h1>
      <div id="myItems" class="vstack gap-3"><div class="text-muted">Loading…</div></div>
    </div>
    <div class="col-lg-4">
      <h2 class="h4 mb-3">My claims</h2>
      <div id="myClaims" class="list-group"><div class="text-muted">Loading…</div></div>
    </div>
  </div>
</div>
<?php
$pageScripts = ['assets/js/my.js'];
require __DIR__ . '/includes/footer.php';
