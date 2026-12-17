<?php
declare(strict_types=1);

namespace App\Core;

/**
 * US05 et RG03 : numéros de téléphone français (La Réunion et métropole).
 * Accepte « 0693 27 54 81 », « 0693.27.54.81 », « +262 693 27 54 81 », « 00262693275481 »,
 * « +33 6 12 34 56 78 »… et les ramène tous à 10 chiffres commençant par 0.
 */
final class Telephone
{
    /** Renvoie le numéro sur 10 chiffres, ou null s'il n'est pas valide. */
    public static function normaliser(string $saisie): ?string
    {
        $chiffres = preg_replace('/\D/', '', $saisie);
        if (str_starts_with(trim($saisie), '+') || str_starts_with($chiffres, '00')) {
            $chiffres = ltrim($chiffres, '0');
            if (str_starts_with($chiffres, '262')) {
                $chiffres = '0' . substr($chiffres, 3);
            } elseif (str_starts_with($chiffres, '33')) {
                $chiffres = '0' . substr($chiffres, 2);
            } else {
                return null;
            }
        }
        return preg_match('/^0[1-9]\d{8}$/', $chiffres) ? $chiffres : null;
    }

    /** Message d'erreur précis pour une saisie refusée. */
    public static function erreur(string $saisie): string
    {
        $brut = trim($saisie);
        $chiffres = preg_replace('/\D/', '', $brut);
        if (preg_match('/[^\d\s.\-+()]/', $brut)) {
            return 'Le numéro ne doit contenir que des chiffres. Exemple : 0693 27 54 81.';
        }
        if ($chiffres === '') {
            return 'Indiquez votre numéro de téléphone. Exemple : 0693 27 54 81.';
        }
        if (str_starts_with($brut, '+') || str_starts_with($chiffres, '00')) {
            return 'Seuls les numéros de La Réunion (+262) et de métropole (+33) sont acceptés.';
        }
        $n = strlen($chiffres);
        if ($n < 10) {
            $manque = 10 - $n;
            return 'Il manque ' . $manque . ' chiffre' . ($manque > 1 ? 's' : '') . '. Exemple : 0693 27 54 81.';
        }
        if ($n > 10) {
            $trop = $n - 10;
            return 'Il y a ' . $trop . ' chiffre' . ($trop > 1 ? 's' : '') . ' en trop. Un numéro compte 10 chiffres.';
        }
        return 'Le numéro doit commencer par 0, par exemple 0693 27 54 81.';
    }

    /** « 0693275481 » devient « 0693 27 54 81 » (mobile de La Réunion) ou « 06 12 34 56 78 ». */
    public static function afficher(string $numero): string
    {
        if (preg_match('/^(0(?:262|263|269|692|693|639))(\d{2})(\d{2})(\d{2})$/', $numero, $m)) {
            return "$m[1] $m[2] $m[3] $m[4]";
        }
        return trim(chunk_split($numero, 2, ' '));
    }
}
