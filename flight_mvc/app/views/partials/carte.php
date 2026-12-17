<a href="/produit/<?= $p['id'] ?>" class="carte">
<img src="/<?= htmlspecialchars($p['photo']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>" class="carte-image">
<span class="carte-legende"><span class="carte-nom"><?= htmlspecialchars($p['nom']) ?></span><span class="carte-prix">$<?= number_format($p['prix'], 2, '.', '') ?></span></span>
</a>
