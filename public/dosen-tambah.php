<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/database.php';

$prodi = $pdo->query("SELECT * FROM prodi ORDER BY nama_prodi")
             ->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nidn = trim($_POST['nidn'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $id_prodi = $_POST['id_prodi'] ?? null;

    $stmt = $pdo->prepare(
        "INSERT INTO dosen (nidn, nama, email, id_prodi)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$nidn, $nama, $email, $id_prodi]);
    header('Location: dosen.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Dosen</title>
<link rel="stylesheet" href="style.css"></head>
<body>

<h2>Tambah Dosen</h2>

<form method="post">
    <label>NIDN</label><br>
    <input type="text" name="nidn" required><br><br>

    <label>Nama</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Program Studi</label><br>
    <select name="id_prodi" required>
        <option value="">-- Pilih Prodi --</option>
        <?php foreach ($prodi as $p): ?>
        <option value="<?= $p['id_prodi'] ?>">
            <?= htmlspecialchars($p['nama_prodi']) ?>
        </option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Simpan</button>
    <a href="dosen.php">Batal</a>
</form>

</body>
</html>