<section class="liste-entete">
<div class="fil"><a href="/">Accueil</a> / <b><?= htmlspecialchars($titre) ?></b></div>
<h1 class="liste-titre"><?= $active === null ? 'Tous nos <em class="accent">produits.</em>' : htmlspecialchars($titre) ?></h1>
<nav class="onglets">
<a href="/produits" class="<?= $active === null ? 'actif' : '' ?>">Tout</a>
<?php foreach ($categories as $c): ?>
<a href="/categorie/<?= $c['id'] ?>" class="<?= $active === (int) $c['id'] ? 'actif' : '' ?>"><?= htmlspecialchars($c['nom']) ?></a>
<?php endforeach; ?>
</nav>
</section>

<section class="liste">
<?php if (empty($produits)): ?>
<p>Aucun produit pour le moment</p>
<?php else: ?>
<div class="grille-produits">
<?php foreach ($produits as $p): include __DIR__ . '/partials/carte.php'; endforeach; ?>
</div>
<?php endif; ?>
</section>
