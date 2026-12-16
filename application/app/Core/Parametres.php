<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Réglages modifiés depuis l'espace gérant, gardés dans config/parametres.json.
 * Ce fichier n'est pas dans le dépôt : le déploiement ne l'écrase jamais.
 */
final class Parametres
{
    private const FICHIER = '/config/parametres.json';

    public static function lire(string $cle, mixed $defaut = null): mixed
    {
        return self::tous()[$cle] ?? $defaut;
    }

    public static function ecrire(string $cle, mixed $valeur): void
    {
        $tous = self::tous();
        $tous[$cle] = $valeur;
        file_put_contents(ROOT_DIR . self::FICHIER, json_encode($tous, JSON_PRETTY_PRINT), LOCK_EX);
    }

    private static function tous(): array
    {
        $fichier = ROOT_DIR . self::FICHIER;
        if (!is_file($fichier)) {
            return [];
        }
        $donnees = json_decode((string) file_get_contents($fichier), true);
        return is_array($donnees) ? $donnees : [];
    }
}
