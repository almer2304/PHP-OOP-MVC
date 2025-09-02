<?php
require_once "../core/Model.php";

class Product extends Model {
    public function getAll() {
        $result = $this->db->query("SELECT * FROM products");
        $products = [];

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
        }

        return $products;
    }
}