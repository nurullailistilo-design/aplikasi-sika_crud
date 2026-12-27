<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/database.php';

$sql = "SELECT m.nim, m.nama, m.email, m.angkatan, p.nama_prodi
        FROM mahasiswa m
        LEFT JOIN prodi p ON p.id_prodi = m.id_prodi
        ORDER BY m.nama";
$data = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Mahasiswa</title>
<link rel="stylesheet" href="style.css"></head>
<body>

<h2>Data Mahasiswa</h2>
<a href="dashboard.php">Kembali ke Dashboard</a>
| <a href="mahasiswa-tambah.php">Tambah Mahasiswa</a>
<br><br>

<table border="1" cellpadding="8" cellspacing="0">
<tr>
    <th>NIM</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Angkatan</th>
    <th>Program Studi</th>
        <th>Aksi</th>
</tr>

<?php foreach ($data as $row): ?>
<tr>
    <td><?= htmlspecialchars($row['nim']) ?></td>
    <td><?= htmlspecialchars($row['nama']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
    <td><?= htmlspecialchars($row['angkatan']) ?></td>
    <td><?= htmlspecialchars($row['nama_prodi'] ?? '-') ?></td>
        <td>
        <a href="mahasiswa-edit.php?nim=<?= urlencode($row['nim']) ?>">Edit</a>
                | <a href="mahasiswa-hapus.php?nim=<?= urlencode($row['nim']) ?>">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>

</table>
</body>
</html>