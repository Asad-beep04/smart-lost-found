<?php
// report.php — form to report a lost or found item
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
pageRequireLogin();

$pageTitle = 'Report an item';
require_once __DIR__ . '/includes/header.php';
$preType = ($_GET['type'] ?? '') === 'found' ? 'found' : 'lost';
?>
<div class="container py-4" style="max-width: 820px;">
  <h1 class="h3 mb-3">Report an item</h1>

  <form id="reportForm" class="card card-body shadow-sm needs-validation" novalidate>
    <div class="btn-group mb-3" role="group" aria-label="Lost or found">
      <input type="radio" class="btn-check" name="type" id="typeLost" value="lost" <?= $preType === 'lost' ? 'checked' : '' ?>>
      <label class="btn btn-outline-warning" for="typeLost"><i class="bi bi-question-circle"></i> I lost it</label>
      <input type="radio" class="btn-check" name="type" id="typeFound" value="found" <?= $preType === 'found' ? 'checked' : '' ?>>
      <label class="btn btn-outline-success" for="typeFound"><i class="bi bi-hand-thumbs-up"></i> I found it</label>
    </div>

    <div class="row g-3">
      <div class="col-md-8">
        <label class="form-label" for="title">Title</label>
        <input class="form-control" id="title" name="title" required minlength="3" maxlength="100" placeholder="e.g. Black iPhone 13 in a blue case">
        <div class="invalid-feedback">3–100 characters.</div>
      </div>
      <div class="col-md-4">
        <label class="form-label" for="category">Category</label>
        <select class="form-select" id="category" name="category" required>
          <option value="">Choose…</option>
          <?php foreach ($config['categories'] as $c): ?><option><?= $e($c) ?></option><?php endforeach; ?>
        </select>
        <div class="invalid-feedback">Choose a category.</div>
      </div>
      <div class="col-md-6">
        <label class="form-label" for="building">Building</label>
        <select class="form-select" id="building" name="building" required>
          <option value="">Choose…</option>
          <?php foreach ($config['buildings'] as $code => $b): ?><option value="<?= $e($code) ?>"><?= $e($b['name']) ?></option><?php endforeach; ?>
        </select>
        <div class="invalid-feedback">Choose a building.</div>
      </div>
      <div class="col-md-6">
        <label class="form-label" for="date">Date lost / found</label>
        <input class="form-control" type="date" id="date" name="date" required max="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>">
        <div class="invalid-feedback">Pick a date, not in the future.</div>
      </div>
      <div class="col-12">
        <label class="form-label" for="description">Description <span class="text-muted small">(public)</span></label>
        <textarea class="form-control" id="description" name="description" rows="3" maxlength="1000" placeholder="Colour, brand, where exactly…"></textarea>
      </div>
      <div class="col-12">
        <label class="form-label" for="hidden_detail">Private detail <span class="text-muted small">(only you and the admin office see this)</span></label>
        <input class="form-control" id="hidden_detail" name="hidden_detail" maxlength="255" placeholder="e.g. lock-screen picture, sticker on the back, name inside">
        <div class="form-text">The admin compares this with what a claimant says, to check who the real owner is.</div>
      </div>
      <div class="col-12">
        <label class="form-label" for="photo">Photo <span class="text-muted small">(JPG, PNG or WEBP, max 5 MB)</span></label>
        <input class="form-control" type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
        <img id="preview" class="img-thumbnail mt-2 d-none" alt="Photo preview" style="max-height: 180px;">
      </div>
    </div>

    <button class="btn btn-navy btn-lg mt-4" type="submit">
      <span class="spinner-border spinner-border-sm d-none" id="spinner"></span> Post report
    </button>
  </form>

  <div id="matchBox" class="mt-4"></div>
</div>
<?php
$pageScripts = ['assets/js/report.js'];
require __DIR__ . '/includes/footer.php';
