<?php /* Bandeau commun au parcours client : nom du snack et créneaux de commande (RG01). */ ?>
<header class="bandeau">
    <div class="bandeau-texte">
        <p class="bandeau-nom">Snack Ti-Payet</p>
        <p class="bandeau-horaires"><?= e(\App\Core\Horaires::phraseCreneaux()) ?></p>
    </div>
</header>
