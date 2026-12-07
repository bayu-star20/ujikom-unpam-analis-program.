<?php
declare(strict_types=1);
session_start();
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/PesananRepository.php';
$repo = new PesananRepository($pdo);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: null;
$order = $id ? $repo->find($id) : null;
if ($id && !$order) { http_response_code(404); exit('Pesanan tidak ditemukan.'); }
function e(string|int|null $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Form Pesanan</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><main class="container py-5"><div class="card shadow-sm mx-auto" style="max-width:680px"><div class="card-body p-4">
<h1 class="h4 mb-3"><?= $id ? 'Edit Pesanan' : 'Tambah Pesanan' ?></h1>
<form method="post" action="action.php">
<input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
<input type="hidden" name="action" value="<?= $id ? 'update' : 'create' ?>">
<?php if ($id): ?><input type="hidden" name="id" value="<?= e($id) ?>"><?php endif; ?>
<div class="mb-3"><label class="form-label">Nama pesanan</label><input class="form-control" name="nama_pesanan" maxlength="100" required value="<?= e($order['nama_pesanan'] ?? '') ?>"></div>
<div class="mb-3"><label class="form-label">Jenis cetak</label><input class="form-control" name="jenis_cetak" maxlength="100" required value="<?= e($order['jenis_cetak'] ?? '') ?>"></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Jumlah</label><input class="form-control" type="number" name="jumlah" min="1" required value="<?= e($order['jumlah'] ?? 1) ?>"></div>
<div class="col-md-6 mb-3"><label class="form-label">Urgensi</label><select class="form-select" name="urgensi" required>
<?php for ($i=1;$i<=3;$i++): ?><option value="<?= $i ?>" <?= (int)($order['urgensi'] ?? 2)===$i?'selected':'' ?>><?= $i ?> - <?= ['','Rendah','Sedang','Tinggi'][$i] ?></option><?php endfor; ?>
</select></div></div>
<div class="mb-3"><label class="form-label">Deadline</label><input class="form-control" type="date" name="deadline" required value="<?= e($order['deadline'] ?? date('Y-m-d')) ?>"></div>
<button class="btn btn-primary">Simpan</button> <a class="btn btn-outline-secondary" href="index.php">Kembali</a>
</form></div></div></main></body></html>
