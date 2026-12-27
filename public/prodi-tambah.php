<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_prodi = trim($_POST['kode_prodi'] ?? '');
    $nama_prodi = trim($_POST['nama_prodi'] ?? '');

    $stmt = $pdo->prepare(
        "INSERT INTO prodi (kode_prodi, nama_prodi)
         VALUES (?, ?)"
    );
    $stmt->execute([$kode_prodi, $nama_prodi]);
    header('Location: prodi.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Prodi</title>
<link rel="stylesheet" href="style.css"></head>
<body>

<h2>Tambah Program Studi</h2>

<form method="post">
    <label>Kode Prodi</label><br>
    <input type="text" name="kode_prodi" required><br><br>

    <label>Nama Program Studi</label><br>
    <input type="text" name="nama_prodi" required><br><br>

    <button type="submit">Simpan</button>
    <a href="prodi.php">Batal</a>
</form>

</body>
</html>