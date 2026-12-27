<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/database.php';

$stmt = $pdo->query(
    "SELECT * FROM mata_kuliah ORDER BY semester, nama_mk"
);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Mata Kuliah</title>
<link rel="stylesheet" href="style.css"></head>
<body>

<h2>Data Mata Kuliah</h2>
<a href="dashboard.php">Kembali ke Dashboard</a>
| <a href="mata-kuliah-tambah.php">Tambah Mata Kuliah</a>
<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Kode MK</th>
        <th>Nama Mata Kuliah</th>
        <th>SKS</th>
        <th>Semester</th>
        <th>Aksi</th>
    </tr>
    <?php foreach ($data as $row): ?>
    <tr>
        <td><?= htmlspecialchars($row['kode_mk']) ?></td>
        <td><?= htmlspecialchars($row['nama_mk']) ?></td>
        <td><?= htmlspecialchars($row['sks']) ?></td>
        <td><?= htmlspecialchars($row['semester']) ?></td>
        <td>
            <a href="mata-kuliah-edit.php?kode_mk=<?= urlencode($row['kode_mk']) ?>">Edit</a>
            | <a href="mata-kuliah-hapus.php?kode_mk=<?= urlencode($row['kode_mk']) ?>">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>