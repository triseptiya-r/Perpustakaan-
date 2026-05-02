<?php
class Buku {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        
        $sql = "SELECT * FROM buku"; 
        return $this->conn->query($sql);
    }

    public function getById($id) {
        return $this->conn->query("SELECT * FROM buku WHERE id_buku=$id");
    }

    public function create($judul, $kategori, $penulis) {
        return $this->conn->query("INSERT INTO buku (judul_buku, nama_kategori, nama_penulis) 
                                   VALUES('$judul', '$kategori', '$penulis')");
    }

    public function update($id, $judul, $kategori, $penulis) {
        return $this->conn->query("UPDATE buku SET 
                                   judul_buku='$judul', 
                                   nama_kategori='$kategori', 
                                   nama_penulis='$penulis' 
                                   WHERE id_buku=$id");
    }

    public function delete($id) {
        return $this->conn->query("DELETE FROM buku WHERE id_buku=$id");
    }
}
?>