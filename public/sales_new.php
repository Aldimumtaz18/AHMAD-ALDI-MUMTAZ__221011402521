<?php
// sales_new.php (aman dipasang di /public/ atau /pages/)
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$pdo        = Database::get();
$session_id = session_id();
$base       = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'); // untuk link & redirect
$error      = null; // tampung pesan error untuk ditampilkan

// Helper redirect konsisten ke halaman ini
function redirect_here() {
  $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
  header("Location: {$base}/sales_new.php");
  exit;
}

// ==============================
// Aksi: Tambah item ke keranjang
// ==============================
if (isset($_POST['add_to_cart'])) {
  csrf_verify();

  $id_item = (int)($_POST['id_item'] ?? 0);
  $qty     = max(1, (int)($_POST['quantity'] ?? 1));

  if ($id_item <= 0) {
    $error = "Silakan pilih item terlebih dahulu.";
  } else {
    // ambil harga jual
    $stmt  = $pdo->prepare("SELECT harga_jual FROM item WHERE id_item=?");
    $stmt->execute([$id_item]);
    $price = $stmt->fetchColumn();

    if ($price === false) {
      $error = "Item tidak ditemukan.";
    } else {
      $amount = $qty * (float)$price;
      $stmt   = $pdo->prepare("INSERT INTO transaction_temp(id_item,quantity,price,amount,session_id)
                               VALUES(?,?,?,?,?)");
      $stmt->execute([$id_item, $qty, (float)$price, $amount, $session_id]);
      redirect_here();
    }
  }
}

// ========================
// Aksi: Hapus dari keranjang
// ========================
if (isset($_POST['remove_temp'])) {
  csrf_verify();
  $stmt = $pdo->prepare("DELETE FROM transaction_temp
                         WHERE id_transaction=? AND session_id=?");
  $stmt->execute([(int)$_POST['id_transaction'], $session_id]);
  redirect_here();
}

// ===================
// Aksi: Simpan jualan
// ===================
if (isset($_POST['commit_sale'])) {
  csrf_verify();

  $id_customer = (int)($_POST['id_customer'] ?? 0);

  // ambil keranjang
  $rowsStmt = $pdo->prepare("SELECT * FROM transaction_temp WHERE session_id=?");
  $rowsStmt->execute([$session_id]);
  $rows  = $rowsStmt->fetchAll();
  $total = array_sum(array_column($rows, 'amount'));

  if ($id_customer <= 0) {
    $error = "Silakan pilih customer terlebih dahulu.";
  } elseif (empty($rows)) {
    $error = "Keranjang masih kosong. Tambahkan item dulu.";
  } else {
    $pdo->beginTransaction();
    try {
      $tgl = date('Y-m-d');

      // header sales
      $stmt = $pdo->prepare("INSERT INTO sales
          (tgl_sales,id_customer,do_number,status,total_amount,created_by)
          VALUES(?,?,?,?,?,?)");
      $stmt->execute([
        $tgl,
        $id_customer,
        $_POST['do_number'] ?? null,
        'posted',
        $total,
        current_user()['id_user'] ?? null
      ]);
      $id_sales = (int)$pdo->lastInsertId();

      // detail + kurangi stok
      $det = $pdo->prepare("INSERT INTO transaction_detail
          (id_sales,id_item,quantity,price,amount) VALUES(?,?,?,?,?)");
      $dec = $pdo->prepare("UPDATE item SET stok = stok - ? WHERE id_item=?");

      foreach ($rows as $r) {
        $det->execute([$id_sales, $r['id_item'], $r['quantity'], $r['price'], $r['amount']]);
        $dec->execute([$r['quantity'], $r['id_item']]);
      }

      // bersihkan keranjang
      $pdo->prepare("DELETE FROM transaction_temp WHERE session_id=?")->execute([$session_id]);

      $pdo->commit();

      header("Location: {$base}/sales_view.php?id={$id_sales}");
      exit;
    } catch (Exception $e) {
      $pdo->rollBack();
      $error = "Gagal menyimpan transaksi: " . $e->getMessage();
    }
  }
}

// ===================
// Render Halaman
// ===================
$title = "Transaksi Baru";
ob_start();

// dropdowns
$customers = $pdo->query("SELECT id_customer, nama_customer FROM customer ORDER BY nama_customer")->fetchAll();
$items     = $pdo->query("SELECT id_item, nama_item, harga_jual, stok FROM item ORDER BY nama_item")->fetchAll();

$cart = $pdo->prepare("SELECT t.id_transaction, i.nama_item, t.quantity, t.price, t.amount
                       FROM transaction_temp t
                       JOIN item i ON i.id_item = t.id_item
                       WHERE session_id=?
                       ORDER BY t.id_transaction DESC");
$cart->execute([$session_id]);
$cart  = $cart->fetchAll();
$grand = array_sum(array_column($cart, 'amount'));
?>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h2 class="h6">Tambah Item</h2>
        <?php if ($error): ?>
          <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="post" class="row g-2">
          <?php csrf_field(); ?>
          <div class="col-12">
            <label class="form-label">Item</label>
            <select class="form-select" name="id_item" required>
              <option value="">- pilih -</option>
              <?php foreach ($items as $it): ?>
                <option value="<?= $it['id_item'] ?>">
                  <?= htmlspecialchars($it['nama_item']) ?> (stok: <?= (int)$it['stok'] ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label">Qty</label>
            <input class="form-control" type="number" name="quantity" value="1" min="1" required>
          </div>
          <div class="col-12">
            <button class="btn btn-primary w-100" name="add_to_cart" value="1"
                    <?= empty($items) ? 'disabled' : '' ?>>
              Tambah
            </button>
            <?php if (empty($items)): ?>
              <small class="text-muted">Belum ada item. Tambahkan dulu di menu <b>Item</b>.</small>
            <?php endif; ?>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card shadow-sm mb-3">
      <div class="card-body">
        <h2 class="h6">Keranjang</h2>
        <table class="table table-sm">
          <thead>
            <tr><th>Item</th><th class="text-end">Qty</th><th class="text-end">Harga</th><th class="text-end">Subtotal</th><th></th></tr>
          </thead>
          <tbody>
          <?php foreach ($cart as $row): ?>
            <tr>
              <td><?= htmlspecialchars($row['nama_item']) ?></td>
              <td class="text-end"><?= (int)$row['quantity'] ?></td>
              <td class="text-end"><?= number_format($row['price'], 2, ',', '.') ?></td>
              <td class="text-end"><?= number_format($row['amount'], 2, ',', '.') ?></td>
              <td>
                <form method="post" class="d-inline">
                  <?php csrf_field(); ?>
                  <input type="hidden" name="id_transaction" value="<?= (int)$row['id_transaction'] ?>">
                  <button class="btn btn-sm btn-outline-danger" name="remove_temp" value="1">&times;</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="3" class="text-end">Grand Total</th>
              <th class="text-end"><?= number_format($grand, 2, ',', '.') ?></th>
              <th></th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <h2 class="h6">Customer & Simpan</h2>
        <form method="post" class="row g-2">
          <?php csrf_field(); ?>
          <div class="col-md-6">
            <label class="form-label">Customer</label>
            <select class="form-select" name="id_customer" required>
              <option value="">- pilih -</option>
              <?php foreach ($customers as $c): ?>
                <option value="<?= $c['id_customer'] ?>"><?= htmlspecialchars($c['nama_customer']) ?></option>
              <?php endforeach; ?>
            </select>
            <?php if (empty($customers)): ?>
              <small class="text-muted">Belum ada customer. Tambahkan dulu di menu <b>Customer</b>.</small>
            <?php endif; ?>
          </div>
          <div class="col-md-6">
            <label class="form-label">DO Number (opsional)</label>
            <input class="form-control" name="do_number">
          </div>
          <div class="col-12">
            <button class="btn btn-success" name="commit_sale" value="1"
                    <?= ($grand <= 0 || empty($customers)) ? 'disabled' : '' ?>>
              Simpan Transaksi
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../includes/layout.php';
