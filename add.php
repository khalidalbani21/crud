<?php
include 'db.php';
include 'Mahasiswa.php';

$database = new Database();
$db = $database->getConnection();
$mahasiswa = new Mahasiswa($db);

if (isset($_POST['submit'])) {
    $mahasiswa->nama = $_POST['nama'];
    $mahasiswa->nim = $_POST['nim'];
    $mahasiswa->jurusan = $_POST['jurusan'];

    if ($mahasiswa->create()) {
        echo "<p>Data berhasil ditambahkan!</p>";
    } else {
        echo "<p>Gagal menambah data.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
</head>
<body>
    <h2>Tambah Mahasiswa</h2>
    <form method="POST">
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>NPM:</label><br>
        <input type="text" name="nim" required><br><br>

        <label>Jurusan:</label><br>
        <input type="text" name="jurusan" required><br><br>

        <input type="submit" name="submit" value="Simpan">
    </form>

    <a href="index.php">Kembali</a>
</body>
</html>