<?php
// login.php — log in or create an account
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
if (currentUser()) {              // already logged in
    header('Location: index.php');
    exit;
}
$pageTitle = 'Log in';
require_once __DIR__ . '/includes/header.php';
?>
<div class="container py-5" style="max-width: 960px;">
  <div class="row g-4">
    <div class="col-md-6">
      <form id="loginForm" class="card card-body shadow-sm">
        <h1 class="h4 mb-3">Log in</h1>
        <label class="form-label" for="loginEmail">Email</label>
        <input class="form-control mb-3" type="email" id="loginEmail" name="email" required autocomplete="email">
        <label class="form-label" for="loginPassword">Password</label>
        <input class="form-control mb-3" type="password" id="loginPassword" name="password" required autocomplete="current-password">
        <button class="btn btn-navy" type="submit">Log in</button>
      </form>
    </div>
    <div class="col-md-6">
      <form id="registerForm" class="card card-body shadow-sm">
        <h2 class="h4 mb-3">Create an account</h2>
        <label class="form-label" for="regName">Full name</label>
        <input class="form-control mb-3" id="regName" name="name" required autocomplete="name">
        <label class="form-label" for="regUid">University ID</label>
        <input class="form-control mb-3" id="regUid" name="uid" required placeholder="e.g. 231ADB295">
        <label class="form-label" for="regEmail">Email</label>
        <input class="form-control mb-3" type="email" id="regEmail" name="email" required autocomplete="email">
        <label class="form-label" for="regPassword">Password <span class="text-muted small">(min. 8 characters)</span></label>
        <input class="form-control mb-3" type="password" id="regPassword" name="password" required minlength="8" autocomplete="new-password">
        <label class="form-label" for="regRole">I am</label>
        <select class="form-select mb-3" id="regRole" name="role">
          <option value="student">a student</option>
          <option value="staff">staff</option>
        </select>
        <button class="btn btn-accent" type="submit">Create account</button>
      </form>
    </div>
  </div>
</div>
<?php
$pageScripts = ['assets/js/auth.js'];
require __DIR__ . '/includes/footer.php';
