<?php
require_once __DIR__ . '/../Models/Product.php';

class ProductController
{
    public function index(): void
    {
        $products = Product::all();
        require __DIR__ . '/../Views/products/index.php';
    }

    public function show(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $products = $id ? products::find((int) $id) : null;
        require __DIR__ . '/../Views/products/show.php';
    }

    public function create(): void
    {
        $errors = [];
        $name = '';
        $title = '';
        $price = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $title = trim($_POST['title'] ?? '');
            $price = trim($_POST['price'] ?? '');

            if ($name === '') {
                $errors[] = 'Укажите имя товара.';
            }
            if (!filter_var($title, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Укажите корректное название товара.';
            }

            if (!$errors) {
                Student::create($name, $title);
                header('Location: index.php');
                exit;
            }
        }

        require __DIR__ . '/../Views/products/create.php';
    }

    public function statistics(): void
    {
        $products = Product::all();
        $totalProducts = count($products);
        require __DIR__ . '/../Views/products/statistics.php';
    }
    
}

