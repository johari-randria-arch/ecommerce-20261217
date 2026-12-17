<?php
namespace App\Controllers;

use App\Models\CategorieModel;
use Flight;

class Controller
{
    protected function page(string $vue, array $donnees = []): void
    {
        $donnees['categories'] = (new CategorieModel(Flight::db()))->findAll();

        Flight::render('partials/header', $donnees, 'header');
        Flight::render('partials/footer', $donnees, 'footer');
        Flight::render($vue, $donnees, 'contenu');
        Flight::render('layout', $donnees);
    }
}
