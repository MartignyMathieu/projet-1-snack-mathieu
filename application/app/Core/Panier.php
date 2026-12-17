<?php
declare(strict_types=1);

namespace App\Core;

/**
 * US04 : sélection du client, gardée en session : [id du plat => quantité].
 * Rien n'est enregistré en base avant la validation de la commande.
 */
final class Panier
{
    /** Limite par plat, pour éviter une commande fantaisiste de centaines de barquettes. */
    public const QUANTITE_MAX = 20;

    public static function lignes(): array
    {
        return $_SESSION['panier'] ?? [];
    }

    public static function quantite(int $platId): int
    {
        return self::lignes()[$platId] ?? 0;
    }

    public static function ajouter(int $platId): void
    {
        $q = self::quantite($platId);
        if ($q < self::QUANTITE_MAX) {
            $_SESSION['panier'][$platId] = $q + 1;
        }
    }

    public static function retirer(int $platId): void
    {
        $q = self::quantite($platId);
        if ($q <= 1) {
            unset($_SESSION['panier'][$platId]);
        } else {
            $_SESSION['panier'][$platId] = $q - 1;
        }
    }

    public static function enlever(int $platId): void
    {
        unset($_SESSION['panier'][$platId]);
    }

    public static function vider(): void
    {
        unset($_SESSION['panier']);
    }

    public static function estVide(): bool
    {
        return self::lignes() === [];
    }
}
