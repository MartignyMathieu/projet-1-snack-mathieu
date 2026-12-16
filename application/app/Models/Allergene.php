<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Liste fixe des 14 allergènes réglementaires (RG15). */
final class Allergene
{
    public static function tous(): array
    {
        $resultat = [];
        foreach (Database::query('SELECT id, nom FROM allergene ORDER BY id')->fetchAll() as $a) {
            $resultat[(int) $a['id']] = $a['nom'];
        }
        return $resultat;
    }
}
