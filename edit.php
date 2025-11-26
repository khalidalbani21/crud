<?php
include 'db.php';
include 'Mahasiswa.php';

$database = new Database();
$db = $database->getConnection();
$mahasiswa = new Mahasiswa($db);

$id = $_GET['id'];
$data = $mahasiswa->getById($id);

if (isset($_POST['update'])) {
    $mahasiswa->nama = $_POST['nama'];
    $mahasiswa->nim = $_POST['nim'];
    $mahasiswa->jurusan = $_POST['jurusan'];
    if ($mahasiswa->update($id)) {
        echo "<p>Data berhasil diperbarui!</p>";
        $data = $mahasiswa->getById($id);
    } else {
        echo "<p>Gagal memperbarui data.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
</head>
<body>
    <h2>Edit Data Mahasiswa</h2>
    <form method="POST">
        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?= $data['nama'] ?>" required><br><br>

        <label>NIM:</label><br>
        <input type="text" name="nim" value="<?= $data['nim'] ?>" required><br><br>

        <label>Jurusan:</label><br>
        <input type="text" name="jurusan" value="<?= $data['jurusan'] ?>" required><br><br>

        <input type="submit" name="update" value="Update">
    </form>
    <a href="index.php">Kembali</a>
</body>
</html>