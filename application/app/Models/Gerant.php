<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Gerant
{
    public static function existe(): bool
    {
        return (int) Database::query('SELECT COUNT(*) FROM gerant')->fetchColumn() > 0;
    }

    public static function creer(string $identifiant, string $motDePasse): int
    {
        Database::query(
            'INSERT INTO gerant (identifiant, mot_de_passe_hache) VALUES (?, ?)',
            [$identifiant, password_hash($motDePasse, PASSWORD_DEFAULT)]
        );
        return (int) Database::pdo()->lastInsertId();
    }

    public static function hache(int $id): ?string
    {
        $h = Database::query('SELECT mot_de_passe_hache FROM gerant WHERE id = ?', [$id])->fetchColumn();
        return $h === false ? null : (string) $h;
    }

    /** Renvoie l'id du gérant si l'identifiant et le mot de passe sont bons. */
    public static function verifier(string $identifiant, string $motDePasse): ?int
    {
        $g = Database::query('SELECT * FROM gerant WHERE identifiant = ?', [$identifiant])->fetch();
        if ($g && password_verify($motDePasse, $g['mot_de_passe_hache'])) {
            return (int) $g['id'];
        }
        return null;
    }
}
