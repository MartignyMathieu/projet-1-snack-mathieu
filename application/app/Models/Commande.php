<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Commandes des clients (US05, US06) et leur suivi par le gérant (US10 à US13, RG14). */
final class Commande
{
    /** RG14 : changements de statut autorisés, dans l'ordre prévu. Une commande traitée ne revient pas en arrière. */
    private const TRANSITIONS = [
        'en_attente' => ['prete'],
        'prete'      => ['retiree', 'non_retiree'],
    ];

    /**
     * US05 et US06 : enregistre une commande. $lignes : [['plat' => array, 'quantite' => int], ...]
     * Le prix et le nom du plat sont figés au moment de la commande (RG11).
     * RG07 : le total est payé en espèces au retrait, rien n'est encaissé en ligne.
     */
    public static function creer(string $service, string $nom, string $prenom, string $telephone, array $lignes): int
    {
        $total = 0.0;
        foreach ($lignes as $l) {
            $total += (float) $l['plat']['prix'] * $l['quantite'];
        }
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            Database::query(
                'INSERT INTO commande (date_commande, service, nom_client, prenom_client, telephone, total, statut)
                 VALUES (?, ?, ?, ?, ?, ?, ?)',
                [date('Y-m-d H:i:s'), $service, $nom, $prenom, $telephone, $total, 'en_attente']
            );
            $id = (int) $pdo->lastInsertId();
            foreach ($lignes as $l) {
                Database::query(
                    'INSERT INTO ligne_commande (commande_id, barquette_id, nom_plat, quantite, prix_unitaire)
                     VALUES (?, ?, ?, ?, ?)',
                    [$id, $l['plat']['id'], $l['plat']['nom'], $l['quantite'], $l['plat']['prix']]
                );
            }
            $pdo->commit();
        } catch (\Throwable $ex) {
            $pdo->rollBack();
            throw $ex;
        }
        return $id;
    }

    /** Une commande et ses lignes (écran C3 Confirmation). */
    public static function trouver(int $id): ?array
    {
        $c = Database::query('SELECT * FROM commande WHERE id = ?', [$id])->fetch();
        if (!$c) {
            return null;
        }
        $c['lignes'] = Database::query(
            'SELECT * FROM ligne_commande WHERE commande_id = ? ORDER BY id',
            [$id]
        )->fetchAll();
        return $c;
    }

    /** US10 : commandes du jour pour un statut donné, les plus anciennes d'abord. */
    public static function duJour(string $statut): array
    {
        $commandes = Database::query(
            'SELECT * FROM commande WHERE statut = ? AND date_commande >= ? AND date_commande < ?
             ORDER BY date_commande',
            [$statut, date('Y-m-d 00:00:00'), date('Y-m-d 00:00:00', strtotime('+1 day'))]
        )->fetchAll();
        foreach ($commandes as &$c) {
            $c['lignes'] = Database::query(
                'SELECT nom_plat, quantite FROM ligne_commande WHERE commande_id = ? ORDER BY id',
                [$c['id']]
            )->fetchAll();
        }
        return $commandes;
    }

    /** US11, US12, US13 : change le statut si la transition est autorisée (RG14). Renvoie false sinon. */
    public static function changerStatut(int $id, string $nouveau): bool
    {
        $c = Database::query('SELECT statut FROM commande WHERE id = ?', [$id])->fetch();
        if (!$c || !in_array($nouveau, self::TRANSITIONS[$c['statut']] ?? [], true)) {
            return false;
        }
        Database::query('UPDATE commande SET statut = ? WHERE id = ?', [$nouveau, $id]);
        return true;
    }

    /**
     * RG10 et RGPD (limitation de la conservation) : efface nom, prénom et téléphone
     * des commandes plus anciennes que le délai (30 jours). La commande reste pour l'historique, sans donnée personnelle.
     */
    public static function anonymiserAnciennes(int $jours): void
    {
        Database::query(
            "UPDATE commande SET nom_client = 'Client', prenom_client = '', telephone = ''
             WHERE date_commande < ? AND telephone <> ''",
            [date('Y-m-d H:i:s', strtotime("-$jours days"))]
        );
    }

    /** US10 : « 2 × Carri poulet, 1 × Carri poisson ». */
    public static function texteLignes(array $commande): string
    {
        return implode(', ', array_map(
            fn ($l) => $l['quantite'] . ' × ' . $l['nom_plat'],
            $commande['lignes']
        ));
    }
}
