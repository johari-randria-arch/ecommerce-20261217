<footer id="contact" class="pied">
<div class="pied-grille">
<div class="categorie"><span class="pied-logo">Hexashop</span><p class="pied-adresse">16501 Collins Ave, Sunny Isles Beach, FL 33160, United States</p><p class="pied-contact">hexashop@company.com<br>010-020-0340</p></div>
<div class="pied-colonne"><b class="pied-titre">Boutique</b>
<?php foreach ($categories as $c): ?><a href="/categorie/<?= $c['id'] ?>" class="pied-lien"><?= htmlspecialchars($c['nom']) ?></a><?php endforeach; ?>
</div>
<div class="pied-colonne"><b class="pied-titre">Liens utiles</b><a href="#" class="pied-lien">Accueil</a><a href="#" class="pied-lien">À propos</a><a href="#" class="pied-lien">Aide</a><a href="#" class="pied-lien">Contact</a></div>
<div class="pied-colonne"><b class="pied-titre">Horaires</b><span>Tous les jours<br>07:30 - 21:30</span><span>North Miami Beach</span></div>
</div>
<div class="pied-copyright">Copyright © 2022 HexaShop Co., Ltd. Tous droits réservés. Design d'origine : TemplateMo.</div>
</footer>
