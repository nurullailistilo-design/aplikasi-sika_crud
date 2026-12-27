<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/database.php';

$nidn = $_GET['nidn'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM dosen WHERE nidn = ?");
$stmt->execute([$nidn]);
$dosen = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$dosen) {
    echo "Data dosen tidak ditemukan";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM dosen WHERE nidn = ?");
    $stmt->execute([$nidn]);
    header('Location: dosen.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hapus Dosen</title>
<link rel="stylesheet" href="style.css"></head>
<body>

<h2>Hapus Dosen</h2>
<p>Yakin mau hapus <b><?= htmlspecialchars($dosen['nama']) ?></b>
(NIDN: <?= htmlspecialchars($dosen['nidn']) ?>)?</p>

<form method="post">
    <button type="submit">Ya, Hapus</button>
    <a href="dosen.php">Batal</a>
</form>

</body>
</html>