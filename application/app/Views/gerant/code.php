<main id="contenu" class="page page-etroite page-centree">
    <section class="carte-blanche" aria-labelledby="titre-code">
        <h1 id="titre-code" class="titre-page"><?= e($titrePage) ?></h1>
        <p>Ce code permet de choisir un nouveau mot de passe si vous l’oubliez. Il ne s’affichera plus : notez-le sur papier ou prenez-le en photo, et gardez-le à l’abri.</p>
        <p class="code-secours" aria-label="Code de secours : <?= e(implode(' ', str_split(str_replace('-', '', $code)))) ?>"><?= e($code) ?></p>
        <a class="bouton bouton-principal" href="<?= e(url('gerant/commandes')) ?>">J’ai noté le code, continuer</a>
    </section>
</main>
