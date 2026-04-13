<?php

class HomeController
{
    private Product $productModel;

    public function __construct()
    {
        $this->productModel = new Product();
    }

    public function index(): void
    {
        $search   = trim($_GET['search'] ?? '');
        $products = $this->productModel->getAll(true, $search);
        require BASE_PATH . '/src/views/home/index.php';
    }
}
