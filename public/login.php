<?php
require_once __DIR__ . '/../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // default admin account (as requested): admin/admin
    if ($username === 'admin' && $password === 'admin') {
        $_SESSION['admin_id'] = 1;
        header('Location: admin/dashboard.php');
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
require_once __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="card-title mb-3">Admin Login</h4>
        <?php if($error): ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif; ?>
        <form method="post">
          <div class="mb-2"><input name="username" class="form-control" placeholder="Username" required></div>
          <div class="mb-2"><input name="password" type="password" class="form-control" placeholder="Password" required></div>
          <button class="btn btn-primary w-100">Login</button>
        </form>
        <hr>
        <p class="small text-muted mb-0">default credentials: <strong>admin / admin</strong></p>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
