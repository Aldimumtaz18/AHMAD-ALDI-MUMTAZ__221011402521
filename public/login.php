<?php
// public/login.php
require_once __DIR__.'/../app/Database.php';
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_verify();
  $username = trim($_POST['username'] ?? '');
  $password = trim($_POST['password'] ?? '');
  $pdo = Database::get();
  $stmt = $pdo->prepare("SELECT u.*, l.level_name FROM users u JOIN level l ON l.id_level=u.id_level WHERE username=? AND is_active=1");
  $stmt->execute([$username]);
  $user = $stmt->fetch();
  if ($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['user'] = [
      'id_user' => $user['id_user'],
      'nama_user' => $user['nama_user'],
      'username' => $user['username'],
      'level_name' => $user['level_name'],
    ];
    header('Location: /index.php'); exit;
  } else {
    $error = "Username atau password salah";
  }
}
$title = "Login";
ob_start();
?>
<div class="row justify-content-center">
 <div class="col-md-4">
  <div class="card shadow-sm">
   <div class="card-body">
    <h1 class="h5 mb-3">Login</h1>
    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
      <?php csrf_field(); ?>
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input name="username" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input name="password" type="password" class="form-control" required>
      </div>
      <button class="btn btn-primary w-100">Masuk</button>
    </form>
   </div>
  </div>
 </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__.'/../includes/layout.php';