<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/database.php';

$kode_mk = $_GET['kode_mk'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM mata_kuliah WHERE kode_mk = ?");
$stmt->execute([$kode_mk]);
$mk = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$mk) {
    echo "Data mata kuliah tidak ditemukan";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM mata_kuliah WHERE kode_mk = ?");
    $stmt->execute([$kode_mk]);
    header('Location: mata-kuliah.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hapus Mata Kuliah</title>
<link rel="stylesheet" href="style.css"></head>
<body>

<h2>Hapus Mata Kuliah</h2>
<p>Yakin mau hapus <b><?= htmlspecialchars($mk['nama_mk']) ?></b>
(Kode: <?= htmlspecialchars($mk['kode_mk']) ?>)?</p>

<form method="post">
    <button type="submit">Ya, Hapus</button>
    <a href="mata-kuliah.php">Batal</a>
</form>

</body>
</html>