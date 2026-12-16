<?php
declare(strict_types=1);

namespace App\Core;

/** Jeton anti-CSRF pour tous les formulaires. */
final class Csrf
{
    public static function jeton(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public static function champ(): string
    {
        return '<input type="hidden" name="csrf" value="' . self::jeton() . '">';
    }

    public static function verifier(): void
    {
        $envoye = $_POST['csrf'] ?? '';
        if (!is_string($envoye) || !hash_equals(self::jeton(), $envoye)) {
            http_response_code(400);
            View::afficher('erreur', [
                'titre'   => 'Formulaire expiré',
                'message' => 'La page était ouverte depuis trop longtemps. Revenez en arrière et réessayez.',
            ]);
            exit;
        }
    }
}
