<?php
// includes/layout.php
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= $title ?? 'Koperasi' ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-3">
  <div class="container">
   <?php $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'); ?>
<a class="navbar-brand" href="<?= $base ?>/index.php">Koperasi</a>
<li class="nav-item"><a class="nav-link" href="<?= $base ?>/customers.php">Customer</a></li>
<li class="nav-item"><a class="nav-link" href="<?= $base ?>/items.php">Item</a></li>
<li class="nav-item"><a class="nav-link" href="<?= $base ?>/sales_new.php">Transaksi</a></li>
<li class="nav-item"><a class="nav-link" href="<?= $base ?>/users.php">Petugas</a></li>
<a class="text-white" href="<?= $base ?>/logout.php">Logout</a>
</li>
      </ul>
      <span class="navbar-text">
        <?php if (!empty($_SESSION['user'])): ?>
         <?= htmlspecialchars($_SESSION['user']['nama_user']) ?> (<?= htmlspecialchars($_SESSION['user']['level_name']) ?>) |
         <a class="text-white" href="/logout.php">Logout</a>
        <?php endif; ?>
      </span>
    </div>
  </div>
</nav>
<div class="container">
  <?= $content ?? '' ?>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
</body>
</html>