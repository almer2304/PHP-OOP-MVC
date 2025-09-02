<?php
class Model {
    protected $db;

    public function __construct() {
        $this->db = new mysqli('localhost', 'root', '', 'shop');

        if ($this->db->connect_error) {
            die("Koneksi gagal: " . $this->db->connect_error);
        }
    }
}
