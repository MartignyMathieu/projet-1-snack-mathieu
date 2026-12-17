<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Barquettes de la carte : US01 à US03 côté client, US08 et US09 côté gérant. */
final class Plat
{
    /** US01 et US02 : plats publiés, avec leurs allergènes, dans l'ordre de la carte. */
    public static function carte(): array
    {
        $plats = Database::query(
            'SELECT * FROM barquette WHERE publiee = 1 ORDER BY ordre, id'
        )->fetchAll();
        return self::avecAllergenes($plats);
    }

    /** Un plat publié, ou null s'il n'existe pas ou a été supprimé de la carte. */
    public static function trouver(int $id): ?array
    {
        $plat = Database::query('SELECT * FROM barquette WHERE id = ? AND publiee = 1', [$id])->fetch();
        if (!$plat) {
            return null;
        }
        return self::avecAllergenes([$plat])[0];
    }

    /** Plats publiés indexés par id, pour revérifier une commande au moment de la valider (RG02). */
    public static function parIds(array $ids): array
    {
        if ($ids === []) {
            return [];
        }
        $marques = implode(',', array_fill(0, count($ids), '?'));
        $lignes = Database::query(
            "SELECT * FROM barquette WHERE publiee = 1 AND id IN ($marques)",
            array_values($ids)
        )->fetchAll();
        $resultat = [];
        foreach ($lignes as $l) {
            $resultat[(int) $l['id']] = $l;
        }
        return $resultat;
    }

    /** Ajoute à chaque plat la liste de ses allergènes, en une seule requête (éco-conception). */
    private static function avecAllergenes(array $plats): array
    {
        if ($plats === []) {
            return [];
        }
        $ids = array_column($plats, 'id');
        $marques = implode(',', array_fill(0, count($ids), '?'));
        $liens = Database::query(
            "SELECT ba.barquette_id, a.id, a.nom FROM barquette_allergene ba
             JOIN allergene a ON a.id = ba.allergene_id
             WHERE ba.barquette_id IN ($marques) ORDER BY a.id",
            $ids
        )->fetchAll();
        $parPlat = [];
        foreach ($liens as $l) {
            $parPlat[(int) $l['barquette_id']][(int) $l['id']] = $l['nom'];
        }
        foreach ($plats as &$p) {
            $p['allergenes'] = $parPlat[(int) $p['id']] ?? [];
        }
        return $plats;
    }

    /** US02 : texte des allergènes affiché sous le nom du plat. */
    public static function texteAllergenes(array $plat): string
    {
        if (!empty($plat['allergenes'])) {
            return implode(', ', $plat['allergenes']);
        }
        return 'Aucun allergène';
    }

    /** US09 et RG02 : plat disponible ou épuisé pour la journée. */
    public static function changerDisponibilite(int $id, bool $disponible): void
    {
        Database::query('UPDATE barquette SET disponible = ? WHERE id = ?', [$disponible ? 1 : 0, $id]);
    }

    /**
     * US08 : crée ou modifie un plat et ses allergènes, en une transaction. Renvoie l'id.
     * Sans nouvelle photo, l'ancienne est gardée (COALESCE).
     */
    public static function enregistrer(?int $id, array $d): int
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            if ($id === null) {
                $ordre = (int) Database::query('SELECT COALESCE(MAX(ordre), 0) + 1 FROM barquette')->fetchColumn();
                Database::query(
                    'INSERT INTO barquette (nom, description, prix, photo, aucun_allergene, disponible, publiee, ordre)
                     VALUES (?, ?, ?, ?, ?, 1, 1, ?)',
                    [$d['nom'], $d['description'], $d['prix'], $d['photo'], $d['aucun_allergene'], $ordre]
                );
                $id = (int) $pdo->lastInsertId();
            } else {
                Database::query(
                    'UPDATE barquette SET nom = ?, description = ?, prix = ?, aucun_allergene = ?,
                     photo = COALESCE(?, photo) WHERE id = ?',
                    [$d['nom'], $d['description'], $d['prix'], $d['aucun_allergene'], $d['photo'], $id]
                );
                Database::query('DELETE FROM barquette_allergene WHERE barquette_id = ?', [$id]);
            }
            foreach ($d['allergenes'] as $allergeneId) {
                Database::query(
                    'INSERT INTO barquette_allergene (barquette_id, allergene_id) VALUES (?, ?)',
                    [$id, $allergeneId]
                );
            }
            $pdo->commit();
        } catch (\Throwable $ex) {
            $pdo->rollBack();
            throw $ex;
        }
        return $id;
    }

    /** US08 : retire le plat de la carte sans effacer l'historique des commandes. */
    public static function retirer(int $id): void
    {
        Database::query('UPDATE barquette SET publiee = 0 WHERE id = ?', [$id]);
    }
}
