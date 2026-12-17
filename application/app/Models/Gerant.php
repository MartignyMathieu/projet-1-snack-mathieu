<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Compte du gérant (US07, RG08).
 * Le mot de passe n'est jamais stocké en clair : seul son hachage (password_hash) est gardé.
 */
final class Gerant
{
    /** Vrai dès que le compte gérant a été créé (sinon, la page de connexion propose de le créer). */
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

    /** Renvoie l'id du gérant si l'identifiant et le mot de passe sont bons, sinon null. */
    public static function verifier(string $identifiant, string $motDePasse): ?int
    {
        $g = Database::query('SELECT * FROM gerant WHERE identifiant = ?', [$identifiant])->fetch();
        if ($g && password_verify($motDePasse, $g['mot_de_passe_hache'])) {
            return (int) $g['id'];
        }
        return null;
    }

    /** Hachage du mot de passe : sert à signer le cookie « Rester connecté ». */
    public static function hache(int $id): ?string
    {
        $h = Database::query('SELECT mot_de_passe_hache FROM gerant WHERE id = ?', [$id])->fetchColumn();
        return $h === false ? null : (string) $h;
    }
}
