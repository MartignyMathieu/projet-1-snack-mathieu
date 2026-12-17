<?php
declare(strict_types=1);

namespace App\Core;

/** Affiche une vue (un écran de la maquette) dans la mise en page commune layout.php. */
final class View
{
    public static function afficher(string $vue, array $donnees = [], string $layout = 'layout'): void
    {
        extract($donnees, EXTR_SKIP);
        ob_start();
        require APP_DIR . '/Views/' . $vue . '.php';
        $contenu = ob_get_clean();
        require APP_DIR . '/Views/' . $layout . '.php';
    }
}
