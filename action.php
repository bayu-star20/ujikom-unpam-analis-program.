<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/PesananRepository.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); exit('Metode tidak diizinkan.');
}
if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
    http_response_code(403); exit('Token keamanan tidak valid. Muat ulang halaman.');
}

$repo = new PesananRepository($pdo);
$action = $_POST['action'] ?? '';
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

try {
    if ($action === 'create' || $action === 'update') {
        $data = [
            'nama_pesanan' => trim($_POST['nama_pesanan'] ?? ''),
            'jenis_cetak' => trim($_POST['jenis_cetak'] ?? ''),
            'jumlah' => filter_var($_POST['jumlah'] ?? null, FILTER_VALIDATE_INT),
            'urgensi' => filter_var($_POST['urgensi'] ?? null, FILTER_VALIDATE_INT),
            'deadline' => $_POST['deadline'] ?? '',
        ];
        if ($data['nama_pesanan'] === '' || $data['jenis_cetak'] === '' ||
            !$data['jumlah'] || $data['jumlah'] < 1 ||
            !$data['urgensi'] || $data['urgensi'] < 1 || $data['urgensi'] > 3) {
            throw new InvalidArgumentException('Periksa kembali isian pesanan.');
        }
        if ($action === 'create') $repo->create($data);
        else {
            if (!$id) throw new InvalidArgumentException('ID pesanan tidak valid.');
            $repo->update($id, $data);
        }
        $message = 'Pesanan berhasil disimpan.';
    } elseif ($action === 'delete') {
        if (!$id) throw new InvalidArgumentException('ID pesanan tidak valid.');
        $repo->delete($id);
        $message = 'Pesanan berhasil dihapus.';
    } else {
        throw new InvalidArgumentException('Aksi tidak dikenal.');
    }
    header('Location: index.php?msg=' . urlencode($message));
    exit;
} catch (Throwable $e) {
    http_response_code(400);
    echo htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}
