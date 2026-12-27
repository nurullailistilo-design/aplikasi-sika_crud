<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/database.php';

$stmt = $pdo->query("SELECT * FROM prodi ORDER BY nama_prodi");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Program Studi</title>
<link rel="stylesheet" href="style.css"></head>
<body>

<h2>Data Program Studi</h2>
<a href="dashboard.php">Kembali ke Dashboard</a>
| <a href="prodi-tambah.php">Tambah Prodi</a>
<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Kode Prodi</th>
        <th>Nama Program Studi</th>
        <th>Aksi</th>
    </tr>
    <?php foreach ($data as $row): ?>
    <tr>
        <td><?= htmlspecialchars($row['id_prodi']) ?></td>
        <td><?= htmlspecialchars($row['kode_prodi']) ?></td>
        <td><?= htmlspecialchars($row['nama_prodi']) ?></td>
        <td>
            <a href="prodi-edit.php?id_prodi=<?= urlencode($row['id_prodi']) ?>">Edit</a>
            | <a href="prodi-hapus.php?id_prodi=<?= urlencode($row['id_prodi']) ?>">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>