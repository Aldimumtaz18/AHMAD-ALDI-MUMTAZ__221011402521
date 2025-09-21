<?php
// customers.php (aman dipasang di /public/ atau /pages/)
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$pdo  = Database::get();
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'); // untuk semua link & redirect

// Helper redirect agar konsisten
function redirect_here() {
  $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
  header("Location: {$base}/customers.php");
  exit;
}

// Handle create/update/delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_verify();

  // Hapus
  if (isset($_POST['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM customer WHERE id_customer=?");
    $stmt->execute([(int)$_POST['delete_id']]);
    redirect_here();
  }

  // Tambah / Update
  $nama   = trim($_POST['nama_customer'] ?? '');
  $alamat = trim($_POST['alamat'] ?? '');
  $telp   = trim($_POST['telp'] ?? '');
  $fax    = trim($_POST['fax'] ?? '');
  $email  = trim($_POST['email'] ?? '');

  if (!empty($_POST['id_customer'])) {
    $stmt = $pdo->prepare("UPDATE customer
                           SET nama_customer=?, alamat=?, telp=?, fax=?, email=?
                           WHERE id_customer=?");
    $stmt->execute([$nama, $alamat, $telp, $fax, $email, (int)$_POST['id_customer']]);
  } else {
    $stmt = $pdo->prepare("INSERT INTO customer(nama_customer, alamat, telp, fax, email)
                           VALUES(?,?,?,?,?)");
    $stmt->execute([$nama, $alamat, $telp, $fax, $email]);
  }
  redirect_here();
}

// edit mode
$edit = null;
if (isset($_GET['edit'])) {
  $stmt = $pdo->prepare("SELECT * FROM customer WHERE id_customer=?");
  $stmt->execute([(int)$_GET['edit']]);
  $edit = $stmt->fetch();
}

$title = "Data Customer";
ob_start();
?>
<div class="card shadow-sm mb-3">
  <div class="card-body">
    <h1 class="h5 mb-3"><?= $edit ? 'Edit Customer' : 'Tambah Customer' ?></h1>
    <form method="post" class="row g-2">
      <?php csrf_field(); ?>
      <input type="hidden" name="id_customer" value="<?= htmlspecialchars($edit['id_customer'] ?? '') ?>">

      <div class="col-md-6">
        <label class="form-label">Nama Customer</label>
        <input class="form-control" name="nama_customer" required
               value="<?= htmlspecialchars($edit['nama_customer'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" name="email"
               value="<?= htmlspecialchars($edit['email'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Telp</label>
        <input class="form-control" name="telp" value="<?= htmlspecialchars($edit['telp'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Fax</label>
        <input class="form-control" name="fax" value="<?= htmlspecialchars($edit['fax'] ?? '') ?>">
      </div>
      <div class="col-12">
        <label class="form-label">Alamat</label>
        <textarea class="form-control" name="alamat" rows="2"><?= htmlspecialchars($edit['alamat'] ?? '') ?></textarea>
      </div>

      <div class="col-12">
        <button class="btn btn-primary"><?= $edit ? 'Update' : 'Simpan' ?></button>
        <?php if ($edit): ?>
          <a class="btn btn-secondary" href="<?= $base ?>/customers.php">Batal</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <h2 class="h6 mb-3">Daftar Customer</h2>
    <table id="tbl" class="table table-striped">
      <thead>
        <tr><th>ID</th><th>Nama</th><th>Telp</th><th>Email</th><th>Aksi</th></tr>
      </thead>
      <tbody>
      <?php foreach ($pdo->query("SELECT id_customer,nama_customer,telp,email FROM customer ORDER BY id_customer DESC") as $r): ?>
        <tr>
          <td><?= $r['id_customer'] ?></td>
          <td><?= htmlspecialchars($r['nama_customer']) ?></td>
          <td><?= htmlspecialchars($r['telp']) ?></td>
          <td><?= htmlspecialchars($r['email']) ?></td>
          <td>
            <a class="btn btn-sm btn-warning" href="<?= $base ?>/customers.php?edit=<?= $r['id_customer'] ?>">Edit</a>
            <form method="post" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
              <?php csrf_field(); ?>
              <input type="hidden" name="delete_id" value="<?= $r['id_customer'] ?>">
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
