<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/database.php';

$id_krs = $_GET['id_krs'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM krs WHERE id_krs = ?");
$stmt->execute([$id_krs]);
$krs = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$krs) {
    echo "Data KRS tidak ditemukan";
    exit;
}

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
        "UPDATE krs
         SET nim = ?, kode_mk = ?, tahun_akademik = ?, semester_ambil = ?
         WHERE id_krs = ?"
    );
    $stmt->execute([$nim, $kode_mk, $tahun_akademik, $semester_ambil, $id_krs]);
    header('Location: krs.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit KRS</title>
<link rel="stylesheet" href="style.css"></head>
<body>

<h2>Edit KRS</h2>

<form method="post">
    <label>Mahasiswa</label><br>
    <select name="nim" required>
        <?php foreach ($mahasiswa as $m): ?>
        <option value="<?= htmlspecialchars($m['nim']) ?>"
            <?= $m['nim'] == $krs['nim'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($m['nim']) ?> - <?= htmlspecialchars($m['nama']) ?>
        </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Mata Kuliah</label><br>
    <select name="kode_mk" required>
        <?php foreach ($matkul as $mk): ?>
        <option value="<?= htmlspecialchars($mk['kode_mk']) ?>"
            <?= $mk['kode_mk'] == $krs['kode_mk'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($mk['kode_mk']) ?> - <?= htmlspecialchars($mk['nama_mk']) ?>
        </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Tahun Akademik</label><br>
    <input type="text" name="tahun_akademik" value="<?= htmlspecialchars($krs['tahun_akademik']) ?>" required><br><br>

    <label>Semester</label><br>
    <select name="semester_ambil" required>
        <option value="Ganjil" <?= $krs['semester_ambil'] == 'Ganjil' ? 'selected' : '' ?>>Ganjil</option>
        <option value="Genap" <?= $krs['semester_ambil'] == 'Genap' ? 'selected' : '' ?>>Genap</option>
    </select><br><br>

    <button type="submit">Update</button>
    <a href="krs.php">Batal</a>
</form>

</body>
</html>