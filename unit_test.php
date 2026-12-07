<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/PriorityCalculator.php';

function assertTrue(bool $condition, string $message): void {
    if (!$condition) { fwrite(STDERR, "FAIL: {$message}\n"); exit(1); }
    echo "PASS: {$message}\n";
}

$score = calculatePriority(100, 3, '2026-12-08', '2026-12-07');
assertTrue($score >= 0 && $score <= 100, 'Skor berada pada rentang 0-100');
assertTrue(calculatePriority(100, 3, '2026-12-08', '2026-12-07') >
           calculatePriority(10, 1, '2027-01-30', '2026-12-07'),
           'Pesanan dengan volume, urgensi, dan deadline lebih tinggi mendapat skor lebih tinggi');

$thrown = false;
try { calculatePriority(0, 2, '2026-12-08', '2026-12-07'); }
catch (InvalidArgumentException) { $thrown = true; }
assertTrue($thrown, 'Volume nol ditolak');

echo "Semua unit test selesai.\n";
