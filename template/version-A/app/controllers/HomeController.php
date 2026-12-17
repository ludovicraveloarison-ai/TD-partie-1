<?php
declare(strict_types=1);

namespace app\controllers;

use Flight;
use app\models\ProductModel;

class HomeController
{
    public function index(): void
    {
        $model = new ProductModel();

        Flight::renderPage('index', [
            'title' => 'HexaShop - Atelier éditorial',
            'activePage' => 'home',
            'womenProducts' => $model->findAll('femmes'),
            'menProducts' => $model->findAll('hommes'),
            'kidsProducts' => $model->findAll('enfants'),
        ]);
    }
}
