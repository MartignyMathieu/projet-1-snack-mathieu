<?php
/**
 * C1 Menu du jour.
 * US01 : photo, nom, prix et courte description de chaque barquette.
 * US02 : allergènes sous chaque plat. US03 et RG02 : plat épuisé signalé, bouton + absent.
 * US04 : boutons + et −, sélection et total. US06b et RG01 : message quand les commandes sont fermées.
 */
use App\Core\Csrf;
use App\Core\Panier;
use App\Models\Plat;

$ferme = $service === null;
$nbPlats = array_sum(array_column($lignes, 'quantite'));
?>
<?php require __DIR__ . '/_bandeau.php'; ?>

<main id="contenu" class="page page-menu">
    <div class="menu-colonnes">
        <section class="menu-plats" aria-labelledby="titre-menu">
            <h1 id="titre-menu" class="titre-section">Menu du jour</h1>
            <p class="sous-titre">Les allergènes sont indiqués sous chaque plat.</p>

            <?php if ($message): ?>
                <p class="alerte" role="status"><?= e($message) ?></p>
            <?php endif; ?>

            <?php if (\App\Core\Horaires::modeDemonstration()): ?>
                <p class="alerte alerte-info" role="status"><strong>Mode démonstration :</strong> les commandes sont ouvertes à toute heure.</p>
            <?php endif; ?>

            <?php if ($ferme): ?>
                <div class="alerte alerte-info" role="status">
                    <strong>Les commandes sont fermées.</strong>
                    Prochaine ouverture : <?= e($prochaine) ?>.
                </div>
            <?php endif; ?>

            <?php if (!$plats): ?>
                <p class="vide">Aucun plat n’est encore à la carte aujourd’hui.</p>
            <?php endif; ?>

            <ul class="grille-plats" role="list">
                <?php foreach ($plats as $p):
                    $q = Panier::quantite((int) $p['id']);
                    $epuise = !$p['disponible'];
                ?>
                <li id="plat-<?= (int) $p['id'] ?>" class="carte-plat<?= $q > 0 ? ' est-choisi' : '' ?><?= $epuise ? ' est-epuise' : '' ?>">
                    <div class="carte-photo">
                        <img src="<?= e(photo_plat($p)) ?>" alt="<?= e($p['nom']) ?> en barquette" width="640" height="394" loading="lazy" decoding="async">
                        <?php if ($epuise): ?><span class="badge-epuise">Épuisé</span><?php endif; ?>
                        <span class="pastille-prix"><?= e(prix((float) $p['prix'])) ?></span>
                    </div>
                    <div class="carte-infos">
                        <h2 class="carte-nom"><?= e($p['nom']) ?></h2>
                        <?php if ($p['description'] !== ''): ?>
                            <p class="carte-description"><?= e($p['description']) ?></p>
                        <?php endif; ?>
                        <?php if ($epuise): ?>
                            <p class="carte-allergenes texte-erreur">Épuisé aujourd’hui</p>
                        <?php else: ?>
                            <p class="carte-allergenes"><span class="visuellement-cache">Allergènes : </span><?= e(Plat::texteAllergenes($p)) ?></p>
                            <form class="selecteur" method="post" action="<?= e(url('panier')) ?>">
                                <?= Csrf::champ() ?>
                                <input type="hidden" name="plat" value="<?= (int) $p['id'] ?>">
                                <button class="bouton-rond bouton-moins" name="action" value="retirer"
                                        aria-label="Retirer un <?= e(mb_strtolower($p['nom'])) ?>" <?= $q === 0 ? 'disabled' : '' ?>>−</button>
                                <span class="quantite" aria-live="polite"><span class="visuellement-cache">Quantité de <?= e(mb_strtolower($p['nom'])) ?> : </span><?= $q ?></span>
                                <button class="bouton-rond bouton-plus" name="action" value="ajouter"
                                        aria-label="Ajouter un <?= e(mb_strtolower($p['nom'])) ?>" <?= $ferme ? 'disabled' : '' ?>>+</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <aside class="ma-selection" aria-labelledby="titre-selection">
            <h2 id="titre-selection" class="titre-carte">Ma sélection</h2>
            <?php if (!$lignes): ?>
                <p class="sous-titre">Aucun plat choisi pour le moment.</p>
            <?php else: ?>
                <ul class="liste-lignes" role="list">
                    <?php foreach ($lignes as $l): ?>
                        <li><span><?= (int) $l['quantite'] ?> × <?= e($l['plat']['nom']) ?></span>
                            <strong><?= e(prix($l['quantite'] * (float) $l['plat']['prix'])) ?></strong></li>
                    <?php endforeach; ?>
                </ul>
                <p class="ligne-total"><span>Total</span><strong><?= e(prix($total)) ?></strong></p>
                <a class="bouton bouton-principal" href="<?= e(url('commande')) ?>">Voir ma commande</a>
            <?php endif; ?>
        </aside>
    </div>
</main>

<footer class="barre-bas">
    <?php if ($nbPlats > 0): ?>
        <a class="bouton bouton-principal bouton-mobile" href="<?= e(url('commande')) ?>">Voir ma commande <span class="sans-coupure">(<?= e(prix($total)) ?>)</span></a>
    <?php else: ?>
        <span class="bouton bouton-principal bouton-mobile est-desactive" aria-disabled="true">Choisissez au moins un plat</span>
    <?php endif; ?>
    <nav class="liens-bas" aria-label="Liens utiles">
        <a href="<?= e(url('mentions-legales')) ?>">Mentions légales</a>
        <a href="<?= e(url('gerant/connexion')) ?>">Espace Ti-Payet</a>
    </nav>
</footer>
