<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/database.php';

$nidn = $_GET['nidn'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM dosen WHERE nidn = ?");
$stmt->execute([$nidn]);
$dosen = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$dosen) {
    echo "Data dosen tidak ditemukan";
    exit;
}

$prodi = $pdo->query("SELECT * FROM prodi ORDER BY nama_prodi")
             ->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $id_prodi = $_POST['id_prodi'] ?? null;

    $stmt = $pdo->prepare(
        "UPDATE dosen
         SET nama = ?, email = ?, id_prodi = ?
         WHERE nidn = ?"
    );
    $stmt->execute([$nama, $email, $id_prodi, $nidn]);
    header('Location: dosen.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Dosen</title>
<link rel="stylesheet" href="style.css"></head>
<body>

<h2>Edit Dosen</h2>

<form method="post">
    <label>NIDN</label><br>
    <input type="text" value="<?= htmlspecialchars($dosen['nidn']) ?>" readonly><br><br>

    <label>Nama</label><br>
    <input type="text" name="nama" value="<?= htmlspecialchars($dosen['nama']) ?>" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" value="<?= htmlspecialchars($dosen['email']) ?>" required><br><br>

    <label>Program Studi</label><br>
    <select name="id_prodi" required>
        <?php foreach ($prodi as $p): ?>
        <option value="<?= $p['id_prodi'] ?>"
            <?= $p['id_prodi'] == $dosen['id_prodi'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($p['nama_prodi']) ?>
        </option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Update</button>
    <a href="dosen.php">Batal</a>
</form>

</body>
</html>