<?php
declare(strict_types=1);

/**
 * Kalkulator skor prioritas untuk simulasi pembelajaran.
 * Skor 0-100; volume dinormalisasi terhadap 100 unit.
 * Urgensi: 1 (rendah) sampai 3 (tinggi).
 * Deadline: semakin dekat, skor deadline semakin tinggi.
 */
function calculatePriority(int $volume, int $urgency, string $deadline, ?string $today = null): float
{
    if ($volume <= 0) {
        throw new InvalidArgumentException('Volume harus lebih dari 0.');
    }
    if ($urgency < 1 || $urgency > 3) {
        throw new InvalidArgumentException('Urgensi harus berada pada skala 1 sampai 3.');
    }

    $todayDate = new DateTimeImmutable($today ?? date('Y-m-d'));
    $deadlineDate = DateTimeImmutable::createFromFormat('!Y-m-d', $deadline);
    if (!$deadlineDate || $deadlineDate->format('Y-m-d') !== $deadline) {
        throw new InvalidArgumentException('Format deadline harus YYYY-MM-DD.');
    }

    $days = (int) $todayDate->diff($deadlineDate)->format('%r%a');
    $volumeScore = min($volume / 100, 1);
    $urgencyScore = $urgency / 3;
    $deadlineScore = max(0, min(1, 1 - ($days / 30)));

    $score = (($volumeScore * 0.30) + ($urgencyScore * 0.40) + ($deadlineScore * 0.30)) * 100;
    return round($score, 2);
}
