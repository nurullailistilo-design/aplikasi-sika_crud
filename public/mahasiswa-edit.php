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

$prodi = $pdo->query("SELECT * FROM prodi ORDER BY nama_prodi")
             ->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $angkatan = trim($_POST['angkatan'] ?? '');
    $id_prodi = $_POST['id_prodi'] ?? null;

    $stmt = $pdo->prepare(
        "UPDATE mahasiswa
         SET nama = ?, email = ?, angkatan = ?, id_prodi = ?
         WHERE nim = ?"
    );
    $stmt->execute([$nama, $email, $angkatan, $id_prodi, $nim]);
    header('Location: mahasiswa.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Mahasiswa</title>
<link rel="stylesheet" href="style.css"></head>
<body>

<h2>Edit Mahasiswa</h2>

<form method="post">
    <label>NIM</label><br>
    <input type="text" value="<?= htmlspecialchars($mhs['nim']) ?>" readonly><br><br>

    <label>Nama</label><br>
    <input type="text" name="nama" value="<?= htmlspecialchars($mhs['nama']) ?>" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" value="<?= htmlspecialchars($mhs['email']) ?>" required><br><br>

    <label>Angkatan</label><br>
    <input type="text" name="angkatan" value="<?= htmlspecialchars($mhs['angkatan']) ?>" required><br><br>

    <label>Program Studi</label><br>
    <select name="id_prodi" required>
        <?php foreach ($prodi as $p): ?>
        <option value="<?= $p['id_prodi'] ?>"
            <?= $p['id_prodi'] == $mhs['id_prodi'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($p['nama_prodi']) ?>
        </option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Update</button>
    <a href="mahasiswa.php">Batal</a>
</form>

</body>
</html>