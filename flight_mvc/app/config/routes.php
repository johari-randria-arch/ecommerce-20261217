<?php
use App\Controllers\AccueilController;
use App\Controllers\ProduitController;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /produits', [ProduitController::class, 'index']);
Flight::route('GET /categorie/@id:[0-9]+', [ProduitController::class, 'categorie']);
Flight::route('GET /produit/@id:[0-9]+', [ProduitController::class, 'fiche']);