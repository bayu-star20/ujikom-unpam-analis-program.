<?php
declare(strict_types=1);

require_once __DIR__ . '/PriorityCalculator.php';

final class PesananRepository
{
    public function __construct(private PDO $pdo) {}

    public function allActive(): array
    {
        $sql = "SELECT * FROM pesanan
                WHERE status <> 'Selesai'
                ORDER BY prioritas DESC, created_at ASC, id ASC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function all(): array
    {
        return $this->pdo->query(
            "SELECT * FROM pesanan ORDER BY created_at DESC, id DESC"
        )->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM pesanan WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $priority = calculatePriority(
            (int)$data['jumlah'],
            (int)$data['urgensi'],
            $data['deadline']
        );
        $stmt = $this->pdo->prepare(
            'INSERT INTO pesanan
             (nama_pesanan, jenis_cetak, jumlah, urgensi, deadline, prioritas)
             VALUES (:nama, :jenis, :jumlah, :urgensi, :deadline, :prioritas)'
        );
        $stmt->execute([
            ':nama' => $data['nama_pesanan'],
            ':jenis' => $data['jenis_cetak'],
            ':jumlah' => (int)$data['jumlah'],
            ':urgensi' => (int)$data['urgensi'],
            ':deadline' => $data['deadline'],
            ':prioritas' => $priority,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $priority = calculatePriority(
            (int)$data['jumlah'],
            (int)$data['urgensi'],
            $data['deadline']
        );
        $stmt = $this->pdo->prepare(
            'UPDATE pesanan SET nama_pesanan=:nama, jenis_cetak=:jenis,
             jumlah=:jumlah, urgensi=:urgensi, deadline=:deadline,
             prioritas=:prioritas WHERE id=:id'
        );
        return $stmt->execute([
            ':nama' => $data['nama_pesanan'],
            ':jenis' => $data['jenis_cetak'],
            ':jumlah' => (int)$data['jumlah'],
            ':urgensi' => (int)$data['urgensi'],
            ':deadline' => $data['deadline'],
            ':prioritas' => $priority,
            ':id' => $id,
        ]);
    }

    public function updateStatus(int $id, string $status): bool
    {
        $allowed = ['Menunggu', 'Diproses', 'Selesai'];
        if (!in_array($status, $allowed, true)) {
            throw new InvalidArgumentException('Status tidak valid.');
        }
        $stmt = $this->pdo->prepare('UPDATE pesanan SET status=? WHERE id=?');
        return $stmt->execute([$status, $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM pesanan WHERE id=?');
        return $stmt->execute([$id]);
    }

    public function countByStatus(string $status): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM pesanan WHERE status=?');
        $stmt->execute([$status]);
        return (int)$stmt->fetchColumn();
    }
}
