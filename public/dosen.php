<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/database.php';

$stmt = $pdo->query(
    "SELECT dosen.*, prodi.nama_prodi
     FROM dosen
     LEFT JOIN prodi ON dosen.id_prodi = prodi.id_prodi
     ORDER BY dosen.nama"
);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Dosen</title>
<link rel="stylesheet" href="style.css"></head>
<body>

<h2>Data Dosen</h2>
<a href="dashboard.php">Kembali ke Dashboard</a>
| <a href="dosen-tambah.php">Tambah Dosen</a>
<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>NIDN</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Program Studi</th>
        <th>Aksi</th>
    </tr>
    <?php foreach ($data as $row): ?>
    <tr>
        <td><?= htmlspecialchars($row['nidn']) ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['nama_prodi'] ?? '-') ?></td>
        <td>
            <a href="dosen-edit.php?nidn=<?= urlencode($row['nidn']) ?>">Edit</a>
            | <a href="dosen-hapus.php?nidn=<?= urlencode($row['nidn']) ?>">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>