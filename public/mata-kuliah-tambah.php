<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_mk = trim($_POST['kode_mk'] ?? '');
    $nama_mk = trim($_POST['nama_mk'] ?? '');
    $sks = trim($_POST['sks'] ?? '');
    $semester = trim($_POST['semester'] ?? '');

    $stmt = $pdo->prepare(
        "INSERT INTO mata_kuliah (kode_mk, nama_mk, sks, semester)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$kode_mk, $nama_mk, $sks, $semester]);
    header('Location: mata-kuliah.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Mata Kuliah</title>
<link rel="stylesheet" href="style.css"></head>
<body>

<h2>Tambah Mata Kuliah</h2>

<form method="post">
    <label>Kode MK</label><br>
    <input type="text" name="kode_mk" required><br><br>

    <label>Nama Mata Kuliah</label><br>
    <input type="text" name="nama_mk" required><br><br>

    <label>SKS</label><br>
    <input type="number" name="sks" min="1" max="6" required><br><br>

    <label>Semester</label><br>
    <input type="number" name="semester" min="1" max="8" required><br><br>

    <button type="submit">Simpan</button>
    <a href="mata-kuliah.php">Batal</a>
</form>

</body>
</html>