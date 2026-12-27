<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/database.php';

$id_prodi = $_GET['id_prodi'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM prodi WHERE id_prodi = ?");
$stmt->execute([$id_prodi]);
$prodi = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$prodi) {
    echo "Data prodi tidak ditemukan";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM prodi WHERE id_prodi = ?");
    $stmt->execute([$id_prodi]);
    header('Location: prodi.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hapus Prodi</title>
<link rel="stylesheet" href="style.css"></head>
<body>

<h2>Hapus Program Studi</h2>
<p>Yakin mau hapus <b><?= htmlspecialchars($prodi['nama_prodi']) ?></b>
(Kode: <?= htmlspecialchars($prodi['kode_prodi']) ?>)?</p>

<form method="post">
    <button type="submit">Ya, Hapus</button>
    <a href="prodi.php">Batal</a>
</form>

</body>
</html>