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

    public static function idParIdentifiant(string $identifiant): ?int
    {
        $id = Database::query('SELECT id FROM gerant WHERE identifiant = ?', [$identifiant])->fetchColumn();
        return $id === false ? null : (int) $id;
    }

    public static function changerMotDePasse(int $id, string $motDePasse): void
    {
        Database::query(
            'UPDATE gerant SET mot_de_passe_hache = ? WHERE id = ?',
            [password_hash($motDePasse, PASSWORD_DEFAULT), $id]
        );
    }

    /**
     * Code de secours pour « Mot de passe oublié » (l'hébergeur gratuit n'envoie pas d'e-mails).
     * Seul son hachage est gardé, dans config/parametres.json. Renvoie le code en clair, à noter.
     */
    public static function nouveauCodeSecours(): string
    {
        $alphabet = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
        $code = '';
        for ($i = 0; $i < 12; $i++) {
            $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }
        $code = implode('-', str_split($code, 4));
        \App\Core\Parametres::ecrire('code_secours', password_hash($code, PASSWORD_DEFAULT));
        return $code;
    }

    public static function verifierCodeSecours(string $code): bool
    {
        $hache = \App\Core\Parametres::lire('code_secours');
        $code = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $code));
        $code = implode('-', str_split($code, 4));
        return is_string($hache) && password_verify($code, $hache);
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
