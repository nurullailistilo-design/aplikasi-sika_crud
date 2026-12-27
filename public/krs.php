<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/database.php';

$stmt = $pdo->query(
    "SELECT krs.*, mahasiswa.nama AS nama_mhs,
            mata_kuliah.nama_mk, mata_kuliah.sks
     FROM krs
     JOIN mahasiswa ON krs.nim = mahasiswa.nim
     JOIN mata_kuliah ON krs.kode_mk = mata_kuliah.kode_mk
     ORDER BY mahasiswa.nama, mata_kuliah.nama_mk"
);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data KRS</title>
<link rel="stylesheet" href="style.css"></head>
<body>

<h2>Data KRS</h2>
<a href="dashboard.php">Kembali ke Dashboard</a>
| <a href="krs-tambah.php">Tambah KRS</a>
<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>NIM</th>
        <th>Nama Mahasiswa</th>
        <th>Kode MK</th>
        <th>Mata Kuliah</th>
        <th>SKS</th>
        <th>Tahun Akademik</th>
        <th>Semester</th>
        <th>Aksi</th>
    </tr>
    <?php foreach ($data as $row): ?>
    <tr>
        <td><?= htmlspecialchars($row['nim']) ?></td>
        <td><?= htmlspecialchars($row['nama_mhs']) ?></td>
        <td><?= htmlspecialchars($row['kode_mk']) ?></td>
        <td><?= htmlspecialchars($row['nama_mk']) ?></td>
        <td><?= htmlspecialchars($row['sks']) ?></td>
        <td><?= htmlspecialchars($row['tahun_akademik']) ?></td>
        <td><?= htmlspecialchars($row['semester_ambil']) ?></td>
        <td>
            <a href="krs-edit.php?id_krs=<?= urlencode($row['id_krs']) ?>">Edit</a>
            | <a href="krs-hapus.php?id_krs=<?= urlencode($row['id_krs']) ?>">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>