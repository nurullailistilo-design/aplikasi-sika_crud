<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/database.php';

$mahasiswa = $pdo->query("SELECT nim, nama FROM mahasiswa ORDER BY nama")
    ->fetchAll(PDO::FETCH_ASSOC);
$matkul = $pdo->query("SELECT kode_mk, nama_mk FROM mata_kuliah ORDER BY nama_mk")
    ->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = $_POST['nim'] ?? '';
    $kode_mk = $_POST['kode_mk'] ?? '';
    $tahun_akademik = trim($_POST['tahun_akademik'] ?? '');
    $semester_ambil = $_POST['semester_ambil'] ?? '';

    $stmt = $pdo->prepare(
        "INSERT INTO krs (nim, kode_mk, tahun_akademik, semester_ambil)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$nim, $kode_mk, $tahun_akademik, $semester_ambil]);
    header('Location: krs.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah KRS</title>
<link rel="stylesheet" href="style.css"></head>
<body>

<h2>Tambah KRS</h2>

<form method="post">
    <label>Mahasiswa</label><br>
    <select name="nim" required>
        <option value="">-- Pilih Mahasiswa --</option>
        <?php foreach ($mahasiswa as $m): ?>
        <option value="<?= htmlspecialchars($m['nim']) ?>">
            <?= htmlspecialchars($m['nim']) ?> - <?= htmlspecialchars($m['nama']) ?>
        </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Mata Kuliah</label><br>
    <select name="kode_mk" required>
        <option value="">-- Pilih Mata Kuliah --</option>
        <?php foreach ($matkul as $mk): ?>
        <option value="<?= htmlspecialchars($mk['kode_mk']) ?>">
            <?= htmlspecialchars($mk['kode_mk']) ?> - <?= htmlspecialchars($mk['nama_mk']) ?>
        </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Tahun Akademik</label><br>
    <input type="text" name="tahun_akademik" value="2026/2027" required><br><br>

    <label>Semester</label><br>
    <select name="semester_ambil" required>
        <option value="Ganjil">Ganjil</option>
        <option value="Genap">Genap</option>
    </select><br><br>

    <button type="submit">Simpan</button>
    <a href="krs.php">Batal</a>
</form>

</body>
</html>