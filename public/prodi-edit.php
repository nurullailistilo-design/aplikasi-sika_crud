<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/database.php';

$id_prodi = $_GET['id_prodi'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM prodi WHERE id_prodi = ?");
$stmt->execute([$id_prodi]);
$prodi = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$prodi) {
    echo "Data prodi tidak ditemukan";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_prodi = trim($_POST['kode_prodi'] ?? '');
    $nama_prodi = trim($_POST['nama_prodi'] ?? '');

    $stmt = $pdo->prepare(
        "UPDATE prodi
         SET kode_prodi = ?, nama_prodi = ?
         WHERE id_prodi = ?"
    );
    $stmt->execute([$kode_prodi, $nama_prodi, $id_prodi]);
    header('Location: prodi.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Prodi</title>
<link rel="stylesheet" href="style.css"></head>
<body>

<h2>Edit Program Studi</h2>

<form method="post">
    <label>Kode Prodi</label><br>
    <input type="text" name="kode_prodi" value="<?= htmlspecialchars($prodi['kode_prodi']) ?>" required><br><br>

    <label>Nama Program Studi</label><br>
    <input type="text" name="nama_prodi" value="<?= htmlspecialchars($prodi['nama_prodi']) ?>" required><br><br>

    <button type="submit">Update</button>
    <a href="prodi.php">Batal</a>
</form>

</body>
</html>