<?php
/**
 * G4 Modifier un plat et G5 Ajouter un plat.
 * US08a : prix modifiable. US08b, RG05 : allergènes obligatoires. US08c, RG15 : 14 allergènes en cases à cocher.
 * Photo facultative.
 */
use App\Core\Csrf;

$err = fn (string $c) => $erreurs[$c] ?? null;
$action = $plat ? url('gerant/plats/' . (int) $plat['id']) : url('gerant/plats/nouveau');
?>
<main id="contenu" class="page page-gerant">
    <div class="entete-page">
        <a class="lien lien-retour" href="<?= e(url('gerant/carte')) ?>">Retour à ma carte</a>
        <h1 class="titre-page"><?= e($titrePage) ?></h1>
    </div>

    <?php if ($erreurs): ?>
        <p class="alerte alerte-erreur" role="alert">Le plat n’a pas été enregistré. Corrigez les champs signalés.</p>
    <?php endif; ?>

    <form method="post" action="<?= e($action) ?>" enctype="multipart/form-data" novalidate class="deux-colonnes">
        <?= Csrf::champ() ?>
        <div class="carte-blanche">
            <div class="champ<?= $err('nom') ? ' champ-erreur' : '' ?>">
                <label for="nom">Nom du plat</label>
                <input id="nom" name="nom" required maxlength="80" placeholder="Ex. : Carri poulet" value="<?= e($saisie['nom']) ?>" <?= $err('nom') ? 'aria-invalid="true" aria-describedby="erreur-nom"' : '' ?>>
                <?php if ($err('nom')): ?><p id="erreur-nom" class="message-erreur"><?= e($err('nom')) ?></p><?php endif; ?>
            </div>
            <div class="champ<?= $err('description') ? ' champ-erreur' : '' ?>">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3" maxlength="255" placeholder="Ex. : Poulet au curcuma, riz, grains"><?= e($saisie['description']) ?></textarea>
                <?php if ($err('description')): ?><p class="message-erreur"><?= e($err('description')) ?></p><?php endif; ?>
            </div>
            <div class="champ<?= $err('prix') ? ' champ-erreur' : '' ?>">
                <label for="prix">Prix (€)</label>
                <input id="prix" name="prix" inputmode="decimal" required placeholder="Ex. : 8,00" value="<?= e($saisie['prix']) ?>" <?= $err('prix') ? 'aria-invalid="true" aria-describedby="erreur-prix"' : '' ?>>
                <?php if ($err('prix')): ?><p id="erreur-prix" class="message-erreur"><?= e($err('prix')) ?></p><?php endif; ?>
            </div>
        </div>

        <div class="carte-blanche">
            <fieldset class="allergenes<?= $err('allergenes') ? ' champ-erreur' : '' ?>" <?= $err('allergenes') ? 'aria-describedby="erreur-allergenes"' : '' ?>>
                <legend>Allergènes (obligatoire)</legend>
                <div class="puces">
                    <?php foreach ($allergenes as $id => $nom): ?>
                        <label class="puce"><input type="checkbox" name="allergenes[]" value="<?= (int) $id ?>"
                            <?= in_array($id, $saisie['allergenes'], true) ? 'checked' : '' ?>><span><?= e($nom) ?></span></label>
                    <?php endforeach; ?>
                    <label class="puce"><input type="checkbox" name="aucun_allergene" value="1"
                        <?= $saisie['aucun_allergene'] ? 'checked' : '' ?>><span>Aucun allergène</span></label>
                </div>
                <?php if ($err('allergenes')): ?><p id="erreur-allergenes" class="message-erreur"><?= e($err('allergenes')) ?></p><?php endif; ?>
            </fieldset>

            <div class="champ<?= $err('photo') ? ' champ-erreur' : '' ?>">
                <label for="photo"><?= $plat && $plat['photo'] ? 'Changer la photo' : 'Ajouter une photo' ?> (facultatif)</label>
                <?php if ($plat): ?>
                    <img class="apercu-photo" src="<?= e(photo_plat($plat)) ?>" alt="Photo actuelle de <?= e($plat['nom']) ?>">
                <?php endif; ?>
                <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="aide-photo">
                <p id="aide-photo" class="aide">JPEG, PNG ou WebP, 5 Mo au plus.</p>
                <?php if ($err('photo')): ?><p class="message-erreur"><?= e($err('photo')) ?></p><?php endif; ?>
            </div>

            <button class="bouton bouton-principal"><?= $plat ? 'Enregistrer' : 'Ajouter à la carte' ?></button>
        </div>
    </form>

    <?php if ($plat): ?>
        <form method="post" action="<?= e(url('gerant/plats/' . (int) $plat['id'] . '/retirer')) ?>" class="retirer-plat" data-confirmer="Supprimer « <?= e($plat['nom']) ?> » de la carte ? Les commandes déjà passées sont gardées.">
            <?= Csrf::champ() ?>
            <button class="bouton bouton-danger">Supprimer ce plat</button>
        </form>
    <?php endif; ?>
</main>
