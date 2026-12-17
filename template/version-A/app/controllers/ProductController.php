<?php
declare(strict_types=1);

namespace app\controllers;

use Flight;
use app\models\ProductModel;

class ProductController
{
    public function list(): void
    {
        $category = Flight::request()->query->category ?? 'all';
        $allowed = ['all', 'femmes', 'hommes', 'enfants'];
        if (!in_array($category, $allowed, true)) {
            $category = 'all';
        }

        $model = new ProductModel();
        $products = $model->findAll($category);

        Flight::renderPage('products', [
            'title' => 'HexaShop - Produits',
            'activePage' => 'products',
            'currentCategory' => $category,
            'products' => $products,
        ]);
    }

    public function show(string $id): void
    {
        $model = new ProductModel();
        $product = $model->findById((int) $id);

        if ($product === null) {
            Flight::notFound();
            return;
        }

        Flight::renderPage('single-product', [
            'title' => 'HexaShop - ' . $product['name'],
            'activePage' => 'products',
            'product' => $product,
            'relatedProducts' => $model->findRelated($product['id'], 3),
            'pageScript' => '/assets/js/product.js',
        ]);
    }
}
