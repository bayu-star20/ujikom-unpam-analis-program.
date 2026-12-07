<?php
declare(strict_types=1);
session_start();
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/PesananRepository.php';

$repo = new PesananRepository($pdo);
$orders = $repo->allActive();
$total = count($repo->all());
$waiting = $repo->countByStatus('Menunggu');
$processing = $repo->countByStatus('Diproses');
$completed = $repo->countByStatus('Selesai');

function e(string|int|float|null $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(APP_NAME) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-primary">
  <div class="container"><span class="navbar-brand"><?= e(APP_NAME) ?></span></div>
</nav>
<main class="container py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <div><h1 class="h3 mb-1">Dashboard</h1><p class="text-muted mb-0">Ringkasan dan antrean pesanan cetak</p></div>
    <a class="btn btn-light border" href="form.php">+ Tambah Pesanan</a>
  </div>
  <?php if (isset($_GET['msg'])): ?><div class="alert alert-info"><?= e($_GET['msg']) ?></div><?php endif; ?>
  <div class="row g-3 mb-4">
    <?php foreach (['Total'=>$total,'Menunggu'=>$waiting,'Diproses'=>$processing,'Selesai'=>$completed] as $label=>$value): ?>
    <div class="col-6 col-lg-3"><div class="card shadow-sm"><div class="card-body">
      <div class="text-muted"><?= e($label) ?></div><div class="display-6"><?= e($value) ?></div>
    </div></div></div>
    <?php endforeach; ?>
  </div>
  <div class="card shadow-sm"><div class="card-body">
    <h2 class="h5">Daftar antrean aktif</h2>
    <div class="table-responsive"><table class="table table-striped align-middle">
      <thead><tr><th>ID</th><th>Pesanan</th><th>Jenis</th><th>Jumlah</th><th>Urgensi</th><th>Deadline</th><th>Skor</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php if (!$orders): ?><tr><td colspan="9" class="text-center text-muted">Belum ada antrean aktif.</td></tr><?php endif; ?>
      <?php foreach ($orders as $order): ?>
      <tr>
        <td><?= e($order['id']) ?></td><td><?= e($order['nama_pesanan']) ?></td>
        <td><?= e($order['jenis_cetak']) ?></td><td><?= e($order['jumlah']) ?></td>
        <td><?= e($order['urgensi']) ?></td><td><?= e($order['deadline']) ?></td>
        <td><strong><?= e($order['prioritas']) ?></strong></td><td><?= e($order['status']) ?></td>
        <td class="text-nowrap">
          <a class="btn btn-sm btn-outline-primary" href="form.php?id=<?= e($order['id']) ?>">Edit</a>
          <form class="d-inline" method="post" action="action.php" onsubmit="return confirm('Hapus pesanan ini?')">
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf'] ?? '') ?>">
            <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($order['id']) ?>">
            <button class="btn btn-sm btn-outline-danger">Hapus</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </div></div>
  <p class="small text-muted mt-3">Skor prioritas adalah rumus simulasi latihan. Pesanan selesai tidak ditampilkan pada antrean aktif.</p>
</main>
</body></html>
