<?php
require_once "../app/models/Product.php";

class ProductController extends Controller {
    public function index() {
        $productModel = new Product();
        $products = $productModel->getAll();
        $this->render('products', ['products' => $products]);
    }
}
