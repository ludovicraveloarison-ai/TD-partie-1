<?php
declare(strict_types=1);

namespace app\controllers;

use Flight;
use app\models\CategoryModel;
use app\models\ProductModel;

class HomeController
{
    public function index(): void
    {
        $db = Flight::db();
        $categoryModel = new CategoryModel($db);
        $productModel = new ProductModel($db);

        $categories = $categoryModel->findAll();
        $allProducts = $productModel->findAll();

        $productsByCategory = [];
        foreach ($allProducts as $product) {
            $catId = (int) $product['categorie_id'];
            $productsByCategory[$catId][] = $product;
        }

        // Les 3 premières catégories (Femmes, Hommes, Enfants) ont des produits associés
        $featuredCategories = array_values(array_filter(
            $categories,
            static fn(array $cat): bool => !empty($productsByCategory[(int) $cat['id']])
        ));

        Flight::renderPage('index', [
            'title' => 'HexaShop - Atelier éditorial',
            'activePage' => 'home',
            'categories' => $categories,
            'featuredCategories' => $featuredCategories,
            'productsByCategory' => $productsByCategory,
        ]);
    }
}
