<?php
use App\Core\Csrf;

$err = fn (string $c) => $erreurs[$c] ?? null;
?>
<main id="contenu" class="page page-etroite page-centree">
    <section class="carte-blanche" aria-labelledby="titre-oubli">
        <h1 id="titre-oubli" class="titre-page">Mot de passe oublié</h1>
        <p class="sous-titre">Saisissez votre identifiant et le code de secours noté à la création du compte.</p>
        <?php if (!empty($erreurs['general'])): ?>
            <p class="alerte alerte-erreur" role="alert"><?= e($erreurs['general']) ?></p>
        <?php endif; ?>
        <form method="post" action="<?= e(url('gerant/mot-de-passe-oublie')) ?>" novalidate>
            <?= Csrf::champ() ?>
            <?php foreach ([
                'identifiant'  => ['Identifiant', 'text', 'username', ''],
                'code'         => ['Code de secours', 'text', 'off', 'Par exemple ABCD-EFGH-JKLM.'],
                'mot_de_passe' => ['Nouveau mot de passe', 'password', 'new-password', 'Au moins 10 caractères.'],
                'confirmation' => ['Confirmer le nouveau mot de passe', 'password', 'new-password', ''],
            ] as $champ => [$libelle, $type, $auto, $aide]): ?>
                <div class="champ<?= $err($champ) ? ' champ-erreur' : '' ?>">
                    <label for="<?= $champ ?>"><?= $libelle ?></label>
                    <input id="<?= $champ ?>" name="<?= $champ ?>" type="<?= $type ?>" autocomplete="<?= $auto ?>" required
                           <?= $champ === 'code' ? 'autocapitalize="characters" spellcheck="false"' : '' ?>
                           <?= $aide ? 'aria-describedby="aide-' . $champ . '"' : '' ?> <?= $err($champ) ? 'aria-invalid="true"' : '' ?>
                           value="<?= $champ === 'identifiant' ? e($identifiant) : '' ?>">
                    <?php if ($aide): ?><p id="aide-<?= $champ ?>" class="aide"><?= $aide ?></p><?php endif; ?>
                    <?php if ($err($champ)): ?><p class="message-erreur"><?= e($err($champ)) ?></p><?php endif; ?>
                </div>
            <?php endforeach; ?>
            <button class="bouton bouton-principal">Changer le mot de passe</button>
        </form>
    </section>
    <a class="lien" href="<?= e(url('gerant/connexion')) ?>">Retour à la connexion</a>
</main>
