<?php
include 'db.php';
include 'Mahasiswa.php';

$database = new Database();
$db = $database->getConnection();

$mahasiswa = new Mahasiswa($db);
$stmt = $mahasiswa->getAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        header { 
            display: flex; 
            justify-content: space-between;
            align-items: center; 
            margin-bottom: 20px; 
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        header img { height: 50px; margin-right: 20px; }
        header h1 { font-size: 24px; margin: 0; }
        header .header-text { font-size: 18px; color: gray; }
        table { width: 70%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; }
        a { text-decoration: none; color: blue; }
    </style>
</head>
<body>
    <header>
        <div style="display: flex; align-items: center;">
            <img src="logo perusahaan.jpg" alt="Logo Perusahaan">
            <h1>Data Mahasiswa</h1>
        </div>
        <div class="header-text">Header</div>
    </header>
    <a href="add.php">+ Tambah Mahasiswa</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>NPM</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['nim'] ?></td>
                <td><?= $row['jurusan'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
                    <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
    <br>
    <a href="generate_pdf.php" target="_blank" style="margin-bottom: 20px; display: inline-block;">Download PDF</a>
</body>
</html>