<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/../config/database.php';

$totalMahasiswa = $pdo->query("SELECT COUNT(*) FROM mahasiswa")->fetchColumn();
$totalDosen = $pdo->query("SELECT COUNT(*) FROM dosen")->fetchColumn();
$totalMk = $pdo->query("SELECT COUNT(*) FROM mata_kuliah")->fetchColumn();
$totalKrs = $pdo->query("SELECT COUNT(*) FROM krs")->fetchColumn();
$totalProdi = $pdo->query("SELECT COUNT(*) FROM prodi")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard SIKA</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="style.css"></head>
<body>

<h2>Dashboard SIKA</h2>
<p>Halo, <?= htmlspecialchars($_SESSION['username']) ?> 
(<?= htmlspecialchars($_SESSION['role']) ?>)</p>

<ul>
    <li>Total Mahasiswa: <?= $totalMahasiswa ?></li>
    <li>Total Dosen: <?= $totalDosen ?></li>
    <li>Total Mata Kuliah: <?= $totalMk ?></li>
    <li>Total KRS: <?= $totalKrs ?></li>
    <li>Total Prodi: <?= $totalProdi ?></li>
</ul>
<h3>Menu</h3>
<ul>
    <li><a href="mahasiswa.php">Data Mahasiswa</a></li>
    <li><a href="dosen.php">Data Dosen</a></li>
    <li><a href="mata-kuliah.php">Data Mata Kuliah</a></li>
    <li><a href="prodi.php">Data Prodi</a></li>
    <li><a href="krs.php">Data KRS</a></li>
</ul>

<a href="logout.php">Logout</a>

</body>
</html> 