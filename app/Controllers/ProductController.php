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
        $product = $id ? Product::find((int)$id) : null;

        if ($product === null) {
            http_response_code(404);
            echo 'Товар не найден';
            return;
        }

        require __DIR__ . '/../Views/products/show.php';
    }

    public function create(): void
    {
        $errors = [];
        $title = '';
        $price = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $price = trim($_POST['price'] ?? '');

            if ($title === '') {
                $errors[] = 'Наименование не может быть пустым.';
            }
            if (!is_numeric($price) || (float)$price < 0) {
                $errors[] = 'Цена должна быть числом больше либо равным нулю.';
            }

            if (!$errors) {
                Product::create($title, (float)$price);
                header('Location: index.php?action=indexProd');
                exit;
            }
        }

        require __DIR__ . '/../Views/products/create.php';
    }
}