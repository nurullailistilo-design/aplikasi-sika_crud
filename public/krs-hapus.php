<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/database.php';

$id_krs = $_GET['id_krs'] ?? '';

$stmt = $pdo->prepare(
    "SELECT krs.*, mahasiswa.nama AS nama_mhs, mata_kuliah.nama_mk
     FROM krs
     JOIN mahasiswa ON krs.nim = mahasiswa.nim
     JOIN mata_kuliah ON krs.kode_mk = mata_kuliah.kode_mk
     WHERE krs.id_krs = ?"
);
$stmt->execute([$id_krs]);
$krs = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$krs) {
    echo "Data KRS tidak ditemukan";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM krs WHERE id_krs = ?");
    $stmt->execute([$id_krs]);
    header('Location: krs.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hapus KRS</title>
<link rel="stylesheet" href="style.css"></head>
<body>

<h2>Hapus KRS</h2>
<p>Yakin mau hapus KRS <b><?= htmlspecialchars($krs['nama_mhs']) ?></b>
- <?= htmlspecialchars($krs['nama_mk']) ?>
(<?= htmlspecialchars($krs['tahun_akademik']) ?> <?= htmlspecialchars($krs['semester_ambil']) ?>)?</p>

<form method="post">
    <button type="submit">Ya, Hapus</button>
    <a href="krs.php">Batal</a>
</form>

</body>
</html>