<section class="hero">
<div class="hero-texte">
<span class="surtitre">Boutique en ligne · Mode femme, homme, enfant</span>
<h1 class="hero-titre">Les détails font <em class="accent-leger">toute la différence.</em></h1>
<p class="hero-intro">Des pièces choisies une à une, des coupes simples et des matières qui durent. Bienvenue chez Hexashop.</p>
<div class="hero-actions">
<a href="/produits" class="bouton">Découvrir la collection</a>
<a href="/#nouveautes" class="lien-souligne">Voir les nouveautés</a>
</div>
</div>
<div class="hero-visuel">
<img src="/assets/images/left-banner-image.jpg" alt="Femme en robe bordeaux avec des sacs de shopping" class="hero-photo">
<img src="/assets/images/baner-right-image-01.jpg" alt="Femme avec lunettes et sac" class="hero-rond">
<img src="/assets/images/explore-image-01.jpg" alt="Sac matelassé et accessoires" class="hero-vignette">
<div class="hero-pastille">Nouvelle collection</div>
</div>
</section>

<div class="bande">
<div class="bande-liste">
<?php foreach ($categories as $c): ?><span><?= htmlspecialchars($c['nom']) ?></span><?php endforeach; ?>
</div>
</div>

<section class="section-categories">
<div class="titre-ligne">
<h2 class="titre-section">Quatre façons<br>de s'habiller.</h2>
<p class="intro">Chaque univers a sa collection, ses coupes et ses nouveautés de la saison.</p>
</div>
<div class="grille-categories">
<?php foreach ($categories as $i => $c): ?>
<a href="/categorie/<?= $c['id'] ?>" class="categorie"><img src="/assets/images/<?= htmlspecialchars($c['image']) ?>" alt="<?= htmlspecialchars($c['nom']) ?>" class="categorie-image"><span class="categorie-legende"><span class="categorie-nom"><?= htmlspecialchars($c['nom']) ?></span><span class="categorie-numero">0<?= $i + 1 ?></span></span></a>
<?php endforeach; ?>
</div>
</section>

<section id="nouveautes" class="section-nouveautes">
<h2 class="titre-nouveautes">Les nouveautés</h2>

<?php foreach ($categories as $c): ?>
<div class="rangee">
<div class="categorie"><h3 class="rangee-titre"><?= htmlspecialchars($c['nom']) ?></h3><p class="rangee-texte"><?= htmlspecialchars($c['description']) ?></p><a href="/categorie/<?= $c['id'] ?>" class="rangee-lien">Tout voir</a></div>
<?php foreach ($nouveautes[$c['id']] as $p): include __DIR__ . '/partials/carte.php'; endforeach; ?>
</div>
<?php endforeach; ?>
</section>

<section class="section-cuir">
<div class="cuir">
<div class="cuir-texte">
<span class="cuir-surtitre">Maroquinerie</span>
<h2 class="cuir-titre">Sacs en cuir, <em>nouvelle collection.</em></h2>
<p class="cuir-intro">Plus de 304 produits, des modèles différents pour chaque occasion, du quotidien à la soirée.</p>
<a href="#" class="cuir-bouton">Découvrir</a>
</div>
<div class="cuir-photos">
<img src="/assets/images/explore-image-01.jpg" alt="Sac matelassé noir et accessoires" class="cuir-photo">
<img src="/assets/images/explore-image-02.jpg" alt="Femme en combinaison bleue avec un sac" class="cuir-photo">
</div>
</div>
</section>

<section class="newsletter">
<h2 class="newsletter-titre">Abonnez-vous et recevez <em class="accent">30 % de réduction.</em></h2>
<p class="newsletter-texte">Une lettre de temps en temps : nouveautés, ventes privées et coulisses de la boutique.</p>
<form class="newsletter-form">
<label for="mail-a" class="cache">Adresse e-mail</label>
<input id="mail-a" type="email" placeholder="votre@email.com" class="champ-email">
<button type="button" class="bouton-abonner">Je m'abonne</button>
</form>
</section>
