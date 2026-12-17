<?php
declare(strict_types=1);

namespace App\Core;

/** US07 : accès réservé au gérant (RG08). Les pages de l'Espace Ti-Payet appellent Auth::exiger(). */
final class Auth
{
    public static function connecter(int $gerantId): void
    {
        session_regenerate_id(true);
        $_SESSION['gerant_id'] = $gerantId;
    }

    public static function deconnecter(): void
    {
        Souvenir::oublierConnexion();
        unset($_SESSION['gerant_id']);
        session_regenerate_id(true);
    }

    public static function estConnecte(): bool
    {
        if (isset($_SESSION['gerant_id'])) {
            return true;
        }
        // « Rester connecté » : cookie signé valable 30 jours
        $id = Souvenir::connexion(fn (int $id) => \App\Models\Gerant::hache($id));
        if ($id !== null) {
            self::connecter($id);
            return true;
        }
        return false;
    }

    public static function exiger(): void
    {
        if (!self::estConnecte()) {
            rediriger('gerant/connexion');
        }
    }

    /** Freine les essais de mot de passe : 5 essais, puis attente de 5 minutes. */
    public static function tropDEssais(): bool
    {
        $e = $_SESSION['essais'] ?? ['n' => 0, 't' => 0];
        if ($e['n'] >= 5 && time() - $e['t'] < 300) {
            return true;
        }
        if (time() - $e['t'] >= 300) {
            $_SESSION['essais'] = ['n' => 0, 't' => time()];
        }
        return false;
    }

    public static function noterEchec(): void
    {
        $e = $_SESSION['essais'] ?? ['n' => 0, 't' => time()];
        $_SESSION['essais'] = ['n' => $e['n'] + 1, 't' => time()];
    }
}
