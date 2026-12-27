<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/database.php';

$nim = $_GET['nim'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE nim = ?");
$stmt->execute([$nim]);
$mhs = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$mhs) {
    echo "Data mahasiswa tidak ditemukan";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM mahasiswa WHERE nim = ?");
    $stmt->execute([$nim]);
    header('Location: mahasiswa.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hapus Mahasiswa</title>
<link rel="stylesheet" href="style.css"></head>
<body>

<h2>Hapus Mahasiswa</h2>
<p>Yakin mau hapus <b><?= htmlspecialchars($mhs['nama']) ?></b>
(NIM: <?= htmlspecialchars($mhs['nim']) ?>)?</p>

<form method="post">
    <button type="submit">Ya, Hapus</button>
    <a href="mahasiswa.php">Batal</a>
</form>

</body>
</html>