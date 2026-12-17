<div class="bandeau">Livraison offerte dès 100 $ · Nouvelle collection de printemps</div>

<header class="entete">
<a href="/" class="logo">Hexashop</a>
<nav class="menu">
<a href="#" class="menu-lien">Accueil</a>
<?php foreach ($categories as $c): ?><a href="/categorie/<?= $c['id'] ?>" class="menu-lien"><?= htmlspecialchars($c['nom']) ?></a><?php endforeach; ?>
<a href="/produits" class="menu-lien">Produits</a><a href="#" class="menu-lien">À propos</a><a href="/#contact" class="menu-lien">Contact</a>
</nav>
<a href="#" class="bouton-panier">Panier (0)</a>
</header>
