<?php
// sales_view.php (aman di /public/ atau /pages/)
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

$pdo  = Database::get();
$id   = (int)($_GET['id'] ?? 0);
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');

// Ambil header sales
$h = $pdo->prepare("
  SELECT s.*, c.nama_customer, c.alamat, u.nama_user
  FROM sales s
  JOIN customer c ON c.id_customer = s.id_customer
  LEFT JOIN users u ON u.id_user = s.created_by
  WHERE s.id_sales = ?
");
$h->execute([$id]);
$h = $h->fetch();

// Jika tidak ada data, kembali ke form transaksi
if (!$h) {
  header("Location: {$base}/sales_new.php");
  exit;
}

// Ambil detail
$d = $pdo->prepare("
  SELECT d.*, i.nama_item
  FROM transaction_detail d
  JOIN item i ON i.id_item = d.id_item
  WHERE d.id_sales = ?
");
$d->execute([$id]);
$d = $d->fetchAll();

$title = "Detail Penjualan #{$id}";
ob_start();
?>
<div class="card shadow-sm">
  <div class="card-body">
    <h1 class="h5 mb-2">Invoice #<?= (int)$h['id_sales'] ?></h1>
    <div class="mb-2">
      Tanggal: <?= htmlspecialchars($h['tgl_sales']) ?> |
      Customer: <strong><?= htmlspecialchars($h['nama_customer']) ?></strong>
    </div>
    <div class="mb-3">Petugas: <?= htmlspecialchars($h['nama_user'] ?? '-') ?></div>

    <table class="table table-sm">
      <thead>
        <tr>
          <th>Item</th>
          <th class="text-end">Qty</th>
          <th class="text-end">Harga</th>
          <th class="text-end">Subtotal</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($d as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['nama_item']) ?></td>
          <td class="text-end"><?= (int)$r['quantity'] ?></td>
          <td class="text-end"><?= number_format($r['price'], 2, ',', '.') ?></td>
          <td class="text-end"><?= number_format($r['amount'], 2, ',', '.') ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <th colspan="3" class="text-end">Total</th>
          <th class="text-end"><?= number_format($h['total_amount'], 2, ',', '.') ?></th>
        </tr>
      </tfoot>
    </table>

    <!-- Kembali ke form transaksi baru -->
    <a class="btn btn-secondary" href="<?= $base ?>/sales_new.php">Transaksi Baru</a>
  </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../includes/layout.php';
