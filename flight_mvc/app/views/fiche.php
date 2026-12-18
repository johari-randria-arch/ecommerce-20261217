<section class="fiche">
  <div class="fil"><a href="/">Accueil</a> / <a href="/produits">Produits</a> /
    <b><?= htmlspecialchars($produit['nom']) ?></b></div>

  <div class="fiche-grille">
    <img src="/<?= htmlspecialchars($produit['photo']) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>"
      class="fiche-photo">

    <div class="fiche-infos">
      <a href="/categorie/<?= $produit['categorie_id'] ?>"
        class="surtitre"><?= htmlspecialchars($produit['categorie_nom']) ?></a>
      <h1 class="fiche-titre"><?= htmlspecialchars($produit['nom']) ?></h1>
      <span class="fiche-prix">$<?= number_format($produit['prix'], 2, '.', '') ?></span>
      <p class="fiche-description"><?= htmlspecialchars($produit['description']) ?></p>

      <div class="fiche-achat">
        <div class="quantite">
          <span class="quantite-label">Quantité</span>
          <button type="button" id="dec" class="quantite-btn" aria-label="Diminuer la quantité">−</button>
          <span id="qty" class="quantite-valeur">1</span>
          <button type="button" id="inc" class="quantite-btn" aria-label="Augmenter la quantité">+</button>
        </div>
        <div class="total"><span>Total</span><b id="total">$<?= number_format($produit['prix'], 2, '.', '') ?></b></div>
        <button type="button" class="bouton-panier-large">Ajouter au panier</button>
      </div>
    </div>
  </div>
</section>

<section class="similaires">
  <div class="similaires-entete">
    <h2 class="similaires-titre">Vous aimerez <em class="accent">aussi.</em></h2>
    <a href="/produits" class="rangee-lien">Tous les produits</a>
  </div>
  <div class="grille-produits">
    <?php foreach ($similaires as $p):
      include __DIR__ . '/partials/carte.php'; endforeach; ?>
  </div>
</section>

<script>
  (function () {
    var q = 1, price = <?= (float) $produit['prix'] ?>;
    var qty = document.getElementById('qty'), total = document.getElementById('total');
    function maj() { qty.textContent = q; total.textContent = '$' + (price * q).toFixed(2); }
    document.getElementById('dec').addEventListener('click', function () { q = Math.max(1, q - 1); maj(); });
    document.getElementById('inc').addEventListener('click', function () { q = Math.min(99, q + 1); maj(); });
  })();
</script>