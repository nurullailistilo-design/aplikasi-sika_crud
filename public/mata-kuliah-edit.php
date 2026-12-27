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
    $nama_mk = trim($_POST['nama_mk'] ?? '');
    $sks = trim($_POST['sks'] ?? '');
    $semester = trim($_POST['semester'] ?? '');

    $stmt = $pdo->prepare(
        "UPDATE mata_kuliah
         SET nama_mk = ?, sks = ?, semester = ?
         WHERE kode_mk = ?"
    );
    $stmt->execute([$nama_mk, $sks, $semester, $kode_mk]);
    header('Location: mata-kuliah.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Mata Kuliah</title>
<link rel="stylesheet" href="style.css"></head>
<body>

<h2>Edit Mata Kuliah</h2>

<form method="post">
    <label>Kode MK</label><br>
    <input type="text" value="<?= htmlspecialchars($mk['kode_mk']) ?>" readonly><br><br>

    <label>Nama Mata Kuliah</label><br>
    <input type="text" name="nama_mk" value="<?= htmlspecialchars($mk['nama_mk']) ?>" required><br><br>

    <label>SKS</label><br>
    <input type="number" name="sks" min="1" max="6" value="<?= htmlspecialchars($mk['sks']) ?>" required><br><br>

    <label>Semester</label><br>
    <input type="number" name="semester" min="1" max="8" value="<?= htmlspecialchars($mk['semester']) ?>" required><br><br>

    <button type="submit">Update</button>
    <a href="mata-kuliah.php">Batal</a>
</form>

</body>
</html>