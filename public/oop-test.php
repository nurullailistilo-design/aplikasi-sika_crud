<?php

require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/Dosen.php';

function e($v) {
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

// 2 object Mahasiswa dengan state berbeda
$mahasiswa1 = new Mahasiswa('Andi Saputra', 'andi@kampus.ac.id', '24010001', 2024);
$mahasiswa2 = new Mahasiswa('Budi Santoso', 'budi@kampus.ac.id', '24010002', 2024);

// 2 object Dosen dengan state berbeda
$dosen1 = new Dosen('Jihadul Akbar', 'jihadul@kampus.ac.id', '0123456789');
$dosen2 = new Dosen('Siti Rahma', 'siti@kampus.ac.id', '9876543210');

$daftar = [$mahasiswa1, $mahasiswa2, $dosen1, $dosen2];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Pengujian OOP SIKA</title>
<link rel="stylesheet" href="style.css"></head>
<body>
    <h1>Pengujian OOP SIKA Bab 7</h1>

    <?php foreach ($daftar as $orang): ?>
        <p>
            <strong><?= e($orang->peran()) ?>:</strong>
            <?= e($orang->perkenalan()) ?>
        </p>
    <?php endforeach; ?>

    <h2>Bukti Getter dan Method Khusus</h2>
    <p>Mahasiswa 1: <?= e($mahasiswa1->getNama()) ?> - <?= e($mahasiswa1->getNim()) ?> - <?= e($mahasiswa1->getAngkatan()) ?></p>
    <p>Mahasiswa 2: <?= e($mahasiswa2->getNama()) ?> - <?= e($mahasiswa2->getNim()) ?> - <?= e($mahasiswa2->getAngkatan()) ?></p>
    <p>Dosen 1: <?= e($dosen1->getNama()) ?> - <?= e($dosen1->getNidn()) ?></p>
    <p>Dosen 2: <?= e($dosen2->getNama()) ?> - <?= e($dosen2->getNidn()) ?></p>
</body>
</html> 