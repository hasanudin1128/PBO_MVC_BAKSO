<?php
require_once 'config/Database.php';
require_once 'models/Bakso.php';

class BaksoController {
    private $model;

    public function __construct() {
        $database = new Database();
        $db = $database->connect();
        $this->model = new Bakso($db);
    }

    public function index() {
        if (isset($_GET['keyword']) && !empty($_GET['keyword'])) {
            $data = $this->model->search($_GET['keyword']);
        } else {
            $data = $this->model->getAll();
        }
        require 'views/list.php';
    }

    public function tambah() {
        require 'views/tambah.php';
    }

    public function simpan($post_data) {
        $this->model->create($post_data['nama_menu'], $post_data['harga'], $post_data['stok']);
        header("Location: index.php");
    }

    public function edit($id) {
        $data_bakso = $this->model->getById($id)->fetch_assoc();
        require 'views/edit.php';
    }

    public function update($post_data) {
        $this->model->update($post_data['id'], $post_data['nama_menu'], $post_data['harga'], $post_data['stok']);
        header("Location: index.php");
    }

    public function hapus($id) {
        $this->model->delete($id);
        header("Location: index.php");
    }
}
?>