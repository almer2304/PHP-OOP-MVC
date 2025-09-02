<?php
require_once "../core/Controller.php";
require_once "../core/Model.php";
require_once "../core/View.php";
require_once "../app/controllers/ProductController.php";

$view = new View();
$controller = new ProductController($view);
$controller->index();
