<?php
require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim     = $_POST['npm'];
    $nama    = $_POST['nama'];
    $jurusan = $_POST['jurusan'];


    $sql  = "INSERT INTO mahasiswa (npm, nama, jurusan) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([$nim, $nama, $jurusan])) {
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
</head>
<body>
    <h2>Tambah Mahasiswa</h2>
    
    <form method="POST" action="">
        <label for="npm">NIM:</label><br>
        <input type="text" id="npm" name="npm" required>
        <br><br>

        <label for="nama">Nama:</label><br>
        <input type="text" id="nama" name="nama" required>
        <br><br>

        <label for="jurusan">Jurusan:</label><br>
        <input type="text" id="jurusan" name="jurusan" required>
        <br><br>

        <button type="submit">Simpan Data</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>