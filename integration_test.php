<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/PesananRepository.php';

$repo = new PesananRepository($pdo);
$name = 'TEST-' . bin2hex(random_bytes(4));
$id = null;

try {
    $id = $repo->create([
        'nama_pesanan' => $name,
        'jenis_cetak' => 'Uji Integrasi',
        'jumlah' => 25,
        'urgensi' => 2,
        'deadline' => date('Y-m-d', strtotime('+2 days')),
    ]);
    $found = $repo->find($id);
    if (!$found || $found['nama_pesanan'] !== $name) {
        throw new RuntimeException('Data tidak ditemukan setelah insert.');
    }
    $repo->updateStatus($id, 'Diproses');
    $updated = $repo->find($id);
    if ($updated['status'] !== 'Diproses') {
        throw new RuntimeException('Perubahan status gagal.');
    }
    echo "PASS: create, read, dan update status terintegrasi.\n";
} finally {
    if ($id !== null) $repo->delete($id);
}
