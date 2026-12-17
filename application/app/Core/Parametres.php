<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Réglages modifiés depuis l'espace gérant (mode démonstration), gardés dans config/parametres.json.
 * Ce fichier n'est pas dans le dépôt : le déploiement ne l'écrase jamais.
 */
final class Parametres
{

    public static function lire(string $cle, mixed $defaut = null): mixed
    {
        return self::tous()[$cle] ?? $defaut;
    }

    public static function ecrire(string $cle, mixed $valeur): void
    {
        $tous = self::tous();
        $tous[$cle] = $valeur;
        file_put_contents(self::fichier(), json_encode($tous, JSON_PRETTY_PRINT), LOCK_EX);
    }

    /** Emplacement du fichier (les tests utilisent un fichier temporaire). */
    private static function fichier(): string
    {
        return (string) config('fichier_parametres', ROOT_DIR . '/config/parametres.json');
    }

    private static function tous(): array
    {
        $fichier = self::fichier();
        if (!is_file($fichier)) {
            return [];
        }
        $donnees = json_decode((string) file_get_contents($fichier), true);
        return is_array($donnees) ? $donnees : [];
    }
}
