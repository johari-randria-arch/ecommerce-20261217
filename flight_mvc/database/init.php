<?php
$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('DROP TABLE IF EXISTS produit');
$pdo->exec('DROP TABLE IF EXISTS categorie');
$pdo->exec('CREATE TABLE categorie (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  nom         TEXT NOT NULL,
  description TEXT,
  image       TEXT
)');
$pdo->exec('CREATE TABLE produit (
  id           INTEGER PRIMARY KEY AUTOINCREMENT,
  nom          TEXT NOT NULL,
  prix         REAL NOT NULL,
  description  TEXT,
  photo        TEXT,
  categorie_id INTEGER NOT NULL REFERENCES categorie(id)
)');
$st = $pdo->prepare('INSERT INTO categorie (nom, description, image) VALUES (?,?,?)');
foreach ([
    ['Femmes', 'Des détails soignés, du jour au soir.', 'women-01.jpg'],
    ['Hommes', 'Des basiques solides et quelques audaces.', 'men-02.jpg'],
    ['Enfants', 'Confortable, résistant, prêt pour la récré.', 'kid-01.jpg'],
] as $row) { $st->execute($row); }
$st = $pdo->prepare('INSERT INTO produit (nom, prix, description, photo, categorie_id) VALUES (?,?,?,?,?)');
foreach ([
    ['New Green Jacket', 75.00, 'Veste verte, coupe droite.', 'assets/images/women-01.jpg', 1],
    ['Classic Dress', 45.00, 'Robe simple, du jour au soir.', 'assets/images/women-02.jpg', 1],
    ['Spring Collection', 130.00, 'Ensemble de printemps.', 'assets/images/women-03.jpg', 1],
    ['Classic Spring', 120.00, 'Tenue de printemps.', 'assets/images/men-01.jpg', 2],
    ['Air Force 1 X', 90.00, 'Basket basse blanche, talon et semelle noirs.', 'assets/images/men-02.jpg', 2],
    ["Love Nana '20", 150.00, 'Sweat à capuche.', 'assets/images/men-03.jpg', 2],
    ['School Collection', 80.00, "Tenue d'école.", 'assets/images/kid-01.jpg', 3],
    ['Summer Cap', 12.00, "Casquette d'été.", 'assets/images/kid-02.jpg', 3],
    ['Classic Kid', 30.00, 'Tenue enfant, résistante.', 'assets/images/kid-03.jpg', 3],
] as $row) { $st->execute($row); }
echo "Base créée : database/app.sqlite\n";
