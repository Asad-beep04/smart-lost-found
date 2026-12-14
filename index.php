<?php
// index.php — home page: search all lost and found items
$pageTitle = 'Search';
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero text-white py-5 mb-4">
  <div class="container">
    <h1 class="display-6 fw-bold">Lost something on campus?</h1>
    <p class="lead mb-4">Search found items, or report what you lost or found. Matching reports are linked automatically.</p>
    <a class="btn btn-accent btn-lg me-2 mb-2" href="report.php?type=lost"><i class="bi bi-question-circle"></i> I lost something</a>
    <a class="btn btn-outline-light btn-lg mb-2" href="report.php?type=found"><i class="bi bi-hand-thumbs-up"></i> I found something</a>
  </div>
</section>

<div class="container">
  <form id="searchForm" class="card card-body shadow-sm mb-4">
    <div class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label small" for="q">Keyword</label>
        <input class="form-control" id="q" name="q" placeholder="e.g. iPhone, blue bag">
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small" for="type">Type</label>
        <select class="form-select" id="type" name="type">
          <option value="">All</option><option value="lost">Lost</option><option value="found">Found</option>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small" for="category">Category</label>
        <select class="form-select" id="category" name="category">
          <option value="">All</option>
          <?php foreach ($config['categories'] as $c): ?><option><?= $e($c) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small" for="building">Building</label>
        <select class="form-select" id="building" name="building">
          <option value="">All</option>
          <?php foreach ($config['buildings'] as $code => $b): ?><option value="<?= $e($code) ?>"><?= $e($b['name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-1">
        <label class="form-label small" for="from">From</label>
        <input class="form-control" type="date" id="from" name="from">
      </div>
      <div class="col-6 col-md-1">
        <label class="form-label small" for="to">To</label>
        <input class="form-control" type="date" id="to" name="to">
      </div>
      <div class="col-6 col-md-1">
        <button class="btn btn-navy w-100" type="submit"><i class="bi bi-search"></i></button>
      </div>
    </div>
    <div class="form-check mt-2">
      <input class="form-check-input" type="checkbox" id="showReturned" name="status" value="all">
      <label class="form-check-label small" for="showReturned">Also show returned items</label>
    </div>
  </form>

  <p class="text-muted small" id="count"></p>
  <div id="results" class="row g-3"></div>
  <p id="empty" class="text-muted d-none">No items match your search.</p>
</div>
<?php
$pageScripts = ['assets/js/search.js'];
require __DIR__ . '/includes/footer.php';
