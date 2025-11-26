<?php
include 'db.php';
include 'Mahasiswa.php';

$database = new Database();
$db = $database->getConnection();
$mahasiswa = new Mahasiswa($db);

$id = $_GET['id'];
if ($mahasiswa->delete($id)) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menghapus data.";
}
?>