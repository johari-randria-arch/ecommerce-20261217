<?php
namespace App\Controllers;

use App\Models\CategorieModel;
use App\Models\ProduitModel;
use Flight;

class ProduitController extends Controller
{
    public function index(): void
    {
        $produits = (new ProduitModel(Flight::db()))->findAll();
        $this->page('produits', [
            'titre'    => 'Produits',
            'produits' => $produits,
            'active'   => null,
        ]);
    }

    public function categorie(string $id): void
    {
        $categorie = (new CategorieModel(Flight::db()))->find((int) $id);
        if ($categorie === null) {
            Flight::notFound();
            return;
        }
        $produits = (new ProduitModel(Flight::db()))->findByCategorie((int) $id);
        $this->page('produits', [
            'titre'    => $categorie['nom'],
            'produits' => $produits,
            'active'   => (int) $id,
        ]);
    }

    public function fiche(string $id): void
    {
        $model = new ProduitModel(Flight::db());
        $produit = $model->findFiche((int) $id);
        if ($produit === null) {
            Flight::notFound();
            return;
        }
        $similaires = $model->findSimilaires($produit['id'], $produit['categorie_id'], 3);
        $this->page('fiche', [
            'titre'      => $produit['nom'],
            'produit'    => $produit,
            'similaires' => $similaires,
        ]);
    }
}