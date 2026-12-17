<?php
namespace App\Controllers;

use App\Models\CategorieModel;
use App\Models\ProduitModel;
use Flight;

class AccueilController extends Controller
{
    public function index(): void
    {
        $categories = (new CategorieModel(Flight::db()))->findAll();
        $model = new ProduitModel(Flight::db());

        $nouveautes = [];
        foreach ($categories as $c) {
            $nouveautes[$c['id']] = $model->findDerniers($c['id'], 3);
        }
        $this->page('home', ['titre' => 'Accueil', 'nouveautes' => $nouveautes]);
    }
}
