<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/database.php';

$prodi = $pdo->query("SELECT * FROM prodi ORDER BY nama_prodi")
             ->fetchAll(PDO::FETCH_ASSOC);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = trim($_POST['nim'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $angkatan = trim($_POST['angkatan'] ?? '');
    $id_prodi = $_POST['id_prodi'] ?? null;

    try {
        $stmt = $pdo->prepare(
            "INSERT INTO mahasiswa (nim, nama, email, angkatan, id_prodi)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$nim, $nama, $email, $angkatan, $id_prodi]);
        header('Location: mahasiswa.php');
        exit;
    } catch (PDOException $e) {
        $error = 'Gagal menyimpan. NIM mungkin sudah dipakai.';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Mahasiswa</title>
<link rel="stylesheet" href="style.css"></head>
<body>

<h2>Tambah Mahasiswa</h2>

<?php if ($error): ?>
<p style="color:red"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">
    <label>NIM</label><br>
    <input type="text" name="nim" required><br><br>

    <label>Nama</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Angkatan</label><br>
    <input type="text" name="angkatan" required><br><br>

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
    <a href="mahasiswa.php">Batal</a>
</form>

</body>
</html>