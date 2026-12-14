<?php
// includes/footer.php — bottom of every page: toasts, scripts and settings for JavaScript
$appData = [
    'me'        => $me ? ['id' => $me['id'], 'name' => $me['name'], 'role' => $me['role']] : null,
    'buildings' => $config['buildings'],
    'mapsKey'   => $config['google_maps_key'],
];
?>
<footer class="text-center text-muted small py-4 mt-5 border-top">
  Smart Lost &amp; Found · RTU IT project
</footer>
<div id="toastBox" class="toast-container position-fixed bottom-0 end-0 p-3"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>window.APP = <?= json_encode($appData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
<script src="assets/js/app.js"></script>
<?php foreach ($pageScripts ?? [] as $src): ?>
<script src="<?= $e($src) ?>"></script>
<?php endforeach; ?>
</body>
</html>
