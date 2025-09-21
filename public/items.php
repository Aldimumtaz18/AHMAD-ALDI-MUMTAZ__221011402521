<?php
// items.php (aman dipasang di /public/ atau /pages/)
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();
require_level(['admin','manager']);

$pdo  = Database::get();
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'); // untuk link & redirect

// Helper redirect konsisten ke halaman ini
function redirect_here() {
  $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
  header("Location: {$base}/items.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_verify();

  // Hapus
  if (isset($_POST['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM item WHERE id_item=?");
    $stmt->execute([(int)$_POST['delete_id']]);
    redirect_here();
  }

  // Simpan / Update
  $nama = trim($_POST['nama_item'] ?? '');
  $uom  = trim($_POST['uom'] ?? '');
  $hb   = (float)($_POST['harga_beli'] ?? 0);
  $hj   = (float)($_POST['harga_jual'] ?? 0);
  $stok = (int)($_POST['stok'] ?? 0);

  if (!empty($_POST['id_item'])) {
    $stmt = $pdo->prepare("UPDATE item
                           SET nama_item=?, uom=?, harga_beli=?, harga_jual=?, stok=?
                           WHERE id_item=?");
    $stmt->execute([$nama, $uom, $hb, $hj, $stok, (int)$_POST['id_item']]);
  } else {
    $stmt = $pdo->prepare("INSERT INTO item(nama_item,uom,harga_beli,harga_jual,stok)
                           VALUES(?,?,?,?,?)");
    $stmt->execute([$nama, $uom, $hb, $hj, $stok]);
  }
  redirect_here();
}

// edit mode
$edit = null;
if (isset($_GET['edit'])) {
  $stmt = $pdo->prepare("SELECT * FROM item WHERE id_item=?");
  $stmt->execute([(int)$_GET['edit']]);
  $edit = $stmt->fetch();
}

$title = "Data Item";
ob_start();
?>
<div class="card shadow-sm mb-3">
  <div class="card-body">
    <h1 class="h5 mb-3"><?= $edit ? 'Edit Item' : 'Tambah Item' ?></h1>
    <form method="post" class="row g-2">
      <?php csrf_field(); ?>
      <input type="hidden" name="id_item" value="<?= htmlspecialchars($edit['id_item'] ?? '') ?>">

      <div class="col-md-6">
        <label class="form-label">Nama Item</label>
        <input class="form-control" name="nama_item" required
               value="<?= htmlspecialchars($edit['nama_item'] ?? '') ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label">Satuan (UoM)</label>
        <input class="form-control" name="uom" required
               value="<?= htmlspecialchars($edit['uom'] ?? '') ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label">Stok</label>
        <input class="form-control" type="number" name="stok"
               value="<?= htmlspecialchars($edit['stok'] ?? 0) ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Harga Beli</label>
        <input class="form-control" type="number" step="0.01" name="harga_beli"
               value="<?= htmlspecialchars($edit['harga_beli'] ?? 0) ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Harga Jual</label>
        <input class="form-control" type="number" step="0.01" name="harga_jual"
               value="<?= htmlspecialchars($edit['harga_jual'] ?? 0) ?>">
      </div>

      <div class="col-12">
        <button class="btn btn-primary"><?= $edit ? 'Update' : 'Simpan' ?></button>
        <?php if ($edit): ?>
          <a class="btn btn-secondary" href="<?= $base ?>/items.php">Batal</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <h2 class="h6 mb-3">Daftar Item</h2>
    <table id="tbl" class="table table-striped">
      <thead>
        <tr><th>ID</th><th>Nama</th><th>UoM</th><th>Harga Jual</th><th>Stok</th><th>Aksi</th></tr>
      </thead>
      <tbody>
      <?php foreach ($pdo->query("SELECT * FROM item ORDER BY id_item DESC") as $r): ?>
        <tr>
          <td><?= $r['id_item'] ?></td>
          <td><?= htmlspecialchars($r['nama_item']) ?></td>
          <td><?= htmlspecialchars($r['uom']) ?></td>
          <td><?= number_format($r['harga_jual'], 2, ',', '.') ?></td>
          <td><?= $r['stok'] ?></td>
          <td>
            <a class="btn btn-sm btn-warning" href="<?= $base ?>/items.php?edit=<?= $r['id_item'] ?>">Edit</a>
            <form method="post" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
              <?php csrf_field(); ?>
              <input type="hidden" name="delete_id" value="<?= $r['id_item'] ?>">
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
