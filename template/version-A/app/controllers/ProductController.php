<?php
declare(strict_types=1);

namespace app\controllers;

use Flight;
use app\models\CategoryModel;
use app\models\ProductModel;

class ProductController
{
    public function list(): void
    {
        $db = Flight::db();
        $categoryModel = new CategoryModel($db);
        $productModel = new ProductModel($db);

        $rawCategory = Flight::request()->query->category ?? '';
        $currentCategoryId = is_numeric($rawCategory) && (int) $rawCategory > 0
            ? (int) $rawCategory
            : null;

        Flight::renderPage('products', [
            'title' => 'HexaShop - Produits',
            'activePage' => 'products',
            'currentCategoryId' => $currentCategoryId,
            'categories' => $categoryModel->findAll(),
            'products' => $productModel->findAll($currentCategoryId),
        ]);
    }

    public function show(string $id): void
    {
        $db = Flight::db();
        $productModel = new ProductModel($db);
        $product = $productModel->findById((int) $id);

        if ($product === null) {
            Flight::notFound();
            return;
        }

        Flight::renderPage('single-product', [
            'title' => 'HexaShop - ' . $product['nom'],
            'activePage' => 'products',
            'product' => $product,
            'relatedProducts' => $productModel->findRelated((int) $product['id'], 3),
            'pageScript' => '/assets/js/product.js',
        ]);
    }
}
