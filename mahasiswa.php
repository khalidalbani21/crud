<?php
class Mahasiswa {
    private $conn;
    private $table = "mahasiswa";

    public $id;
    public $nama;
    public $nim;
    public $jurusan;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " (nama, nim, jurusan) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$this->nama, $this->nim, $this->jurusan]);
    }

    public function update($id) {
        $query = "UPDATE " . $this->table . " SET nama=?, nim=?, jurusan=? WHERE id=?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$this->nama, $this->nim, $this->jurusan, $id]);
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id=?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }
}
?>