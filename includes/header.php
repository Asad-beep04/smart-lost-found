<?php
// includes/header.php — top of every page: <head> and the navigation bar
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth.php';

$me      = currentUser();
$e       = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$current = basename($_SERVER['SCRIPT_NAME']);
$navLink = function (string $file, string $label, string $icon) use ($current, $e) {
    $active = $current === $file ? ' active' : '';
    return '<li class="nav-item"><a class="nav-link' . $active . '" href="' . $file . '"><i class="bi ' . $icon . '"></i> ' . $e($label) . '</a></li>';
};
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $e($pageTitle ?? 'Home') ?> · Smart Lost &amp; Found</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-navy">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-search-heart"></i> Smart Lost &amp; Found</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <?= $navLink('index.php', 'Search', 'bi-grid') ?>
        <?= $navLink('report.php', 'Report item', 'bi-plus-circle') ?>
        <?php if ($me): ?>
          <?= $navLink('my.php', 'My items', 'bi-person') ?>
        <?php endif; ?>
        <?php if ($me && $me['role'] === 'admin'): ?>
          <?= $navLink('admin.php', 'Admin', 'bi-shield-check') ?>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav">
        <?php if ($me): ?>
          <li class="nav-item"><span class="navbar-text me-3"><?= $e($me['name']) ?> <span class="badge bg-accent text-dark"><?= $e($me['role']) ?></span></span></li>
          <li class="nav-item"><a class="nav-link" href="api/logout.php"><i class="bi bi-box-arrow-right"></i> Log out</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="btn btn-accent btn-sm" href="login.php">Log in / Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
