<?php
require 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

include 'db.php';
include 'Mahasiswa.php';

$database = new Database();
$db = $database->getConnection();

$mahasiswa = new Mahasiswa($db);
$stmt = $mahasiswa->getAll();

ob_start();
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
        header .left-section { 
            display: flex; 
            align-items: center; 
        }
        header img { height: 50px; margin-right: 20px; }
        header h1 { font-size: 24px; margin: 0; }
        header .right-section { 
            display: flex; 
            align-items: center; 
            margin-left: auto; 
        }
        header .header-text { font-size: 18px; color: gray; margin-left: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <header>
        <div class="left-section">
            <img src="http://localhost/crud/logo%20perusahaan.jpg" alt="Logo Perusahaan">
            <h1>Data Mahasiswa</h1>
        </div>
        <div class="right-section">
            <div class="header-text">Header</div>
        </div>
    </header>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>NPM</th>
            <th>Jurusan</th>
        </tr>
        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['nim'] ?></td>
                <td><?= $row['jurusan'] ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
<?php
$html = ob_get_clean();

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();

$dompdf->stream("data_mahasiswa.pdf", ["Attachment" => true]);
?>