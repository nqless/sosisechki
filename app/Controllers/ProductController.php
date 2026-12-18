<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Product;
use App\Repositories\ProductRepository;

final class ProductController
{
    public function __construct(private ProductRepository $products) {}

    public function index(): void
    {
        $products = $this->products->findAll();

        require APP_ROOT . '/app/Views/products/index.php';
    }

    public function show(int $id): void
    {
        $product = $this->products->findById($id);

        if ($product === null) {
            http_response_code(404);
        }

        require APP_ROOT . '/app/Views/products/show.php';
    }

    public function create(): void
    {
        $errors = [];
        $title = '';
        $price = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim((string) ($_POST['title'] ?? ''));
            $price = trim((string) ($_POST['price'] ?? ''));

            if ($title === '') {
                $errors[] = 'Наименование товара не может быть пустым.';
            }
            if ($price === '' || !is_numeric($price) || !is_finite((float) $price) || (float) $price < 0) {
                $errors[] = 'Цена должна быть числом больше либо равным нулю.';
            }

            if (!$errors) {
                $this->products->create(new Product(null, $title, $price));
                header('Location: index.php?action=indexProd');
                exit;
            }
        }

        require APP_ROOT . '/app/Views/products/create.php';
    }
}
