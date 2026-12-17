<?php
/**
 * C2 Ma commande et coordonnées.
 * US04 : barquettes choisies, quantités modifiables, total de la commande (RG06, RG13).
 * US05 et RG03 : nom, prénom et téléphone obligatoires, erreurs reliées aux champs (RGAA 11.10).
 * RGPD : case « Mémoriser mes coordonnées » décochée par défaut (consentement).
 */
use App\Core\Csrf;

$err = fn (string $c) => $erreurs[$c] ?? null;
$idsEpuises = array_column($epuises, 'id');
?>
<main id="contenu" class="page page-commande">
    <div class="entete-page">
        <a class="lien lien-retour" href="<?= e(url('')) ?>">Retour au menu</a>
        <h1 class="titre-page">Ma commande</h1>
    </div>

    <?php if (!empty($erreurs['general'])): ?>
        <p class="alerte alerte-erreur" role="alert"><?= e($erreurs['general']) ?></p>
    <?php elseif ($service === null): ?>
        <p class="alerte alerte-info" role="status">Les commandes sont fermées. Prochaine ouverture : <?= e($prochaine) ?>.</p>
    <?php endif; ?>

    <div class="deux-colonnes">
        <section class="carte-blanche" aria-labelledby="titre-recap">
            <h2 id="titre-recap" class="titre-carte">Votre commande</h2>
            <ul class="liste-lignes" role="list">
                <?php foreach ($lignes as $l):
                    $epuise = in_array($l['plat']['id'], $idsEpuises, true); ?>
                    <li class="<?= $epuise ? 'ligne-epuisee' : '' ?>">
                        <span><?= (int) $l['quantite'] ?> × <?= e($l['plat']['nom']) ?>
                            <?php if ($epuise): ?><span class="texte-erreur"> (épuisé)</span><?php endif; ?></span>
                        <span class="ligne-droite">
                            <strong><?= e(prix($l['quantite'] * (float) $l['plat']['prix'])) ?></strong>
                            <?php if ($epuise): ?>
                                <form method="post" action="<?= e(url('panier')) ?>">
                                    <?= Csrf::champ() ?>
                                    <input type="hidden" name="plat" value="<?= (int) $l['plat']['id'] ?>">
                                    <input type="hidden" name="retour" value="commande">
                                    <button class="lien lien-bouton" name="action" value="enlever">Retirer</button>
                                </form>
                            <?php endif; ?>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="ligne-total"><span>À payer en espèces</span><strong><?= e(prix($total)) ?></strong></p>
            <a class="lien" href="<?= e(url('')) ?>">Modifier ma commande</a>
        </section>

        <section class="carte-blanche" aria-labelledby="titre-coord">
            <h2 id="titre-coord" class="titre-carte">Vos coordonnées</h2>
            <form method="post" action="<?= e(url('commande')) ?>" novalidate>
                <?= Csrf::champ() ?>
                <?php foreach ([
                    'nom'       => ['Nom', 'family-name', 'text'],
                    'prenom'    => ['Prénom', 'given-name', 'text'],
                    'telephone' => ['Téléphone portable ou fixe', 'tel', 'tel'],
                ] as $champ => [$libelle, $auto, $type]): ?>
                    <div class="champ<?= $err($champ) ? ' champ-erreur' : '' ?>">
                        <label for="<?= $champ ?>"><?= $libelle ?></label>
                        <input id="<?= $champ ?>" name="<?= $champ ?>" type="<?= $type ?>" autocomplete="<?= $auto ?>" required
                               <?= $champ === 'telephone' ? 'inputmode="tel" maxlength="20" data-telephone aria-describedby="aide-tel' . ($err($champ) ? ' erreur-telephone' : '') . '"' : 'maxlength="60"' . ($err($champ) ? ' aria-describedby="erreur-' . $champ . '"' : '') ?>
                               <?= $err($champ) ? 'aria-invalid="true"' : '' ?>
                               value="<?= e($saisie[$champ] ?? '') ?>">
                        <?php if ($champ === 'telephone'): ?>
                            <p id="aide-tel" class="aide">10 chiffres, par exemple 0693 27 54 81. Les numéros en +262 et +33 sont acceptés.</p>
                        <?php endif; ?>
                        <?php if ($err($champ)): ?>
                            <p id="erreur-<?= $champ ?>" class="message-erreur"><?= e($err($champ)) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <label class="case"><input type="checkbox" name="memoriser" value="1" <?= $memorise ? 'checked' : '' ?>> Mémoriser mes coordonnées sur cet appareil pour la prochaine commande</label>
                <button class="bouton bouton-principal" type="submit" <?= ($epuises || $service === null) ? 'disabled' : '' ?>>
                    Confirmer <span class="sans-coupure">(<?= e(prix($total)) ?>)</span>
                </button>
            </form>
            <?php if ($memorise): ?>
                <form method="post" action="<?= e(url('oublier-coordonnees')) ?>" class="oublier">
                    <?= Csrf::champ() ?>
                    <button class="lien lien-bouton lien-discret">Oublier mes coordonnées sur cet appareil</button>
                </form>
            <?php endif; ?>
        </section>
    </div>
</main>
