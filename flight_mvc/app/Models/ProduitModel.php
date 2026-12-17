<?php
namespace App\Models;

use PDO;

class ProduitModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM produit ORDER BY id')->fetchAll();
    }

    public function findByCategorie(int $idCategorie): array
    {
        $st = $this->db->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id');
        $st->execute([$idCategorie]);
        return $st->fetchAll();
    }

    public function findDerniers(int $idCategorie, int $limite): array
    {
        $st = $this->db->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id DESC LIMIT ?');
        $st->execute([$idCategorie, $limite]);
        return $st->fetchAll();
    }
}
