<?php
class Bakso {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        return $this->conn->query("SELECT * FROM menu_bakso");
    }

    public function search($keyword) {
        return $this->conn->query("SELECT * FROM menu_bakso WHERE nama_menu LIKE '%$keyword%'");
    }

    public function getById($id) {
        return $this->conn->query("SELECT * FROM menu_bakso WHERE id = $id");
    }

    public function create($nama_menu, $harga, $stok) {
        return $this->conn->query("INSERT INTO menu_bakso (nama_menu, harga, stok) VALUES ('$nama_menu', '$harga', '$stok')");
    }

    public function update($id, $nama_menu, $harga, $stok) {
        return $this->conn->query("UPDATE menu_bakso SET nama_menu='$nama_menu', harga='$harga', stok='$stok' WHERE id=$id");
    }

    public function delete($id) {
        return $this->conn->query("DELETE FROM menu_bakso WHERE id=$id");
    }
}
?>