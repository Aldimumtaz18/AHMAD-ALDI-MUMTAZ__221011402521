<?php
// users.php (aman dipasang di /public/ atau /pages/)
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();
require_level(['admin']);

$pdo  = Database::get();
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'); // untuk link & redirect

// Helper redirect konsisten ke halaman ini
function redirect_here() {
  $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
  header("Location: {$base}/users.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_verify();

  // Hapus user
  if (isset($_POST['delete_id'])) {
    $pdo->prepare("DELETE FROM users WHERE id_user=?")->execute([(int)$_POST['delete_id']]);
    redirect_here();
  }

  // Tambah / Update user
  $nama     = trim($_POST['nama_user'] ?? '');
  $username = trim($_POST['username'] ?? '');
  $id_level = (int)($_POST['id_level'] ?? 1);
  $password = $_POST['password'] ?? '';

  if (!empty($_POST['id_user'])) {
    // Update
    if ($password !== '') {
      $pdo->prepare("UPDATE users
                     SET nama_user=?, username=?, id_level=?, password_hash=?
                     WHERE id_user=?")
          ->execute([$nama, $username, $id_level, password_hash($password, PASSWORD_BCRYPT), (int)$_POST['id_user']]);
    } else {
      $pdo->prepare("UPDATE users
                     SET nama_user=?, username=?, id_level=?
                     WHERE id_user=?")
          ->execute([$nama, $username, $id_level, (int)$_POST['id_user']]);
    }
  } else {
    // Insert
    $pdo->prepare("INSERT INTO users(nama_user, username, password_hash, id_level)
                   VALUES(?,?,?,?)")
        ->execute([$nama, $username, password_hash($password ?: 'admin123', PASSWORD_BCRYPT), $id_level]);
  }
  redirect_here();
}

// edit mode
$edit = null;
if (isset($_GET['edit'])) {
  $stmt = $pdo->prepare("SELECT * FROM users WHERE id_user=?");
  $stmt->execute([(int)$_GET['edit']]);
  $edit = $stmt->fetch();
}

$levels = $pdo->query("SELECT * FROM level")->fetchAll();

$title = "Data Petugas";
ob_start();
?>
<div class="card shadow-sm mb-3">
  <div class="card-body">
    <h1 class="h5 mb-3"><?= $edit ? 'Edit Petugas' : 'Tambah Petugas' ?></h1>
    <form method="post" class="row g-2">
      <?php csrf_field(); ?>
      <input type="hidden" name="id_user" value="<?= htmlspecialchars($edit['id_user'] ?? '') ?>">

      <div class="col-md-6">
        <label class="form-label">Nama</label>
        <input class="form-control" name="nama_user" required
               value="<?= htmlspecialchars($edit['nama_user'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Username</label>
        <input class="form-control" name="username" required
               value="<?= htmlspecialchars($edit['username'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Password (kosongkan jika tidak ganti)</label>
        <input class="form-control" type="password" name="password">
      </div>
      <div class="col-md-6">
        <label class="form-label">Level</label>
        <select class="form-select" name="id_level">
          <?php foreach ($levels as $lv): ?>
            <option value="<?= $lv['id_level'] ?>"
              <?= isset($edit['id_level']) && $edit['id_level'] == $lv['id_level'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($lv['level_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-12">
        <button class="btn btn-primary"><?= $edit ? 'Update' : 'Simpan' ?></button>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <h2 class="h6 mb-3">Daftar Petugas</h2>
    <table id="tbl" class="table table-striped">
      <thead>
        <tr><th>ID</th><th>Nama</th><th>Username</th><th>Level</th><th>Aksi</th></tr>
      </thead>
      <tbody>
      <?php
      $q = "SELECT u.id_user, u.nama_user, u.username, l.level_name
            FROM users u
            JOIN level l ON l.id_level = u.id_level
            ORDER BY u.id_user DESC";
      foreach ($pdo->query($q) as $r): ?>
        <tr>
          <td><?= $r['id_user'] ?></td>
          <td><?= htmlspecialchars($r['nama_user']) ?></td>
          <td><?= htmlspecialchars($r['username']) ?></td>
          <td><?= htmlspecialchars($r['level_name']) ?></td>
          <td>
            <a class="btn btn-sm btn-warning" href="<?= $base ?>/users.php?edit=<?= $r['id_user'] ?>">Edit</a>
            <form method="post" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
              <?php csrf_field(); ?>
              <input type="hidden" name="delete_id" value="<?= $r['id_user'] ?>">
              <button class="btn btn-sm btn-danger">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => $('#tbl').DataTable());
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../includes/layout.php';
