<?php
require 'connection.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $npm     = $_POST['npm'];
    $nama    = $_POST['nama'];
    $jurusan = $_POST['jurusan'];


    $sql  = "UPDATE mahasiswa SET npm = ?, nama = ?, jurusan = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([$npm, $nama, $jurusan, $id])) {
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
</head>
<body>
    <h2>Edit Mahasiswa</h2>
    
    <form method="POST" action="">
        <label for="npm">NIM:</label><br>
        <input type="text" id="npm" name="npm" value="<?= htmlspecialchars($data['npm']); ?>" required>
        <br><br>

        <label for="nama">Nama:</label><br>
        <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required>
        <br><br>

        <label for="jurusan">Jurusan:</label><br>
        <input type="text" id="jurusan" name="jurusan" value="<?= htmlspecialchars($data['jurusan']); ?>" required>
        <br><br>

        <button type="submit">Update Data</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>