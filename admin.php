<?php
// admin.php — admin office dashboard: numbers, claims to check, handover log
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
$user = pageRequireLogin();
if ($user['role'] !== 'admin') {
    http_response_code(403);
}

$pageTitle = 'Admin dashboard';
require_once __DIR__ . '/includes/header.php';
?>
<div class="container py-4">
<?php if ($user['role'] !== 'admin'): ?>
  <div class="alert alert-danger">Only the admin office can open this page.</div>
<?php else: ?>
  <h1 class="h3 mb-3">Admin dashboard</h1>

  <div class="row g-3 mb-4" id="stats">
    <div class="col-6 col-md-3"><div class="card stat"><div class="card-body"><div class="stat-num" id="sOpen">–</div><div class="text-muted">Open</div></div></div></div>
    <div class="col-6 col-md-3"><div class="card stat"><div class="card-body"><div class="stat-num" id="sMatched">–</div><div class="text-muted">Matched</div></div></div></div>
    <div class="col-6 col-md-3"><div class="card stat"><div class="card-body"><div class="stat-num" id="sReturned">–</div><div class="text-muted">Returned</div></div></div></div>
    <div class="col-6 col-md-3"><div class="card stat stat-accent"><div class="card-body"><div class="stat-num" id="sPending">–</div><div class="text-muted">Claims to check</div></div></div></div>
  </div>

  <div class="card shadow-sm mb-4">
    <div class="card-header fw-semibold">Claims</div>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead><tr><th>Item</th><th>Finder’s private detail</th><th>Claimant’s answer</th><th>Claimant</th><th>Status</th><th></th></tr></thead>
        <tbody id="claimRows"><tr><td colspan="6" class="text-muted">Loading…</td></tr></tbody>
      </table>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-md-4">
      <div class="card shadow-sm"><div class="card-header fw-semibold">Hotspot buildings</div><ul class="list-group list-group-flush" id="hotspots"></ul></div>
    </div>
    <div class="col-md-8">
      <div class="card shadow-sm"><div class="card-header fw-semibold">Handover log</div><ul class="list-group list-group-flush" id="logs"></ul></div>
    </div>
  </div>
<?php endif; ?>
</div>
<?php
$pageScripts = $user['role'] === 'admin' ? ['assets/js/admin.js'] : [];
require __DIR__ . '/includes/footer.php';
