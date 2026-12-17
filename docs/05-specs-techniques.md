# Spécifications techniques : Snack Ti-Payet

## 1. Schéma d'architecture

```mermaid
flowchart LR
    subgraph clients["Téléphones des clients"]
        C["Navigateur<br/>(scan du QR code)"]
    end

    subgraph gerant["Téléphone du gérant"]
        G["Navigateur<br/>(espace gérant)"]
    end

    subgraph serveur["Serveur InfinityFree (offre gratuite)"]
        direction TB
        W["Application PHP<br/>partie client + espace gérant"]
        F["Dossier photos<br/>des barquettes"]
        DB[("Base MySQL")]
        W --> F
        W --> DB
    end

    C -- "HTTPS" --> W
    G -- "HTTPS + connexion" --> W
```

Une seule application web, sur un seul serveur. Le client et le gérant utilisent tous les deux le navigateur de leur téléphone : rien à installer depuis un store.

## 2. Serveur : où l'application tourne

| Élément | Choix | Pourquoi |
| --- | --- | --- |
| Hébergeur | InfinityFree, offre gratuite | Gratuite, sans carte bancaire et sans publicité imposée sur le site. Respecte le budget du client sans abonnement. |
| Langage et base | PHP 8.4 et MySQL, avec phpMyAdmin | Compatibles avec la stack prévue, rien à changer dans le code. |
| Espace disque | 5 Go | Largement suffisant pour le code, la base et les photos des plats. |
| Trafic | Environ 50 000 requêtes par jour | Suffisant pour 200 repas par jour et le rechargement de la page du gérant. |
| Adresse | Sous-domaine gratuit `snack-ti-payet.site.je` (compte créé le 16/12/2026, dossier `htdocs`) | Pas de nom de domaine à payer chaque année. |
| HTTPS | Certificat SSL fourni automatiquement par l'hébergeur pour les sous-domaines gratuits | Les coordonnées des clients circulent chiffrées. |
| Mise en ligne | Envoi automatique par FTP avec GitHub Actions, après réussite des tests | Gratuit, aucune manipulation pour le gérant. |

Chaque modification poussée sur GitHub passe les tests automatiques, puis part en ligne sur InfinityFree.

**Solution de secours :** si InfinityFree pose problème (limites atteintes), l'application passe sur **GoogieHost**, également gratuit avec PHP, MySQL, phpMyAdmin et SSL. Le code ne change pas : il suffit d'envoyer les fichiers par FTP et d'importer la base.

## 3. Technologies utilisées

| Couche | Technologie | Rôle |
| --- | --- | --- |
| Interface | HTML, CSS, JavaScript | Pages adaptées au téléphone (mobile d'abord). |
| Application installable | Manifeste web (PWA) | Le gérant ajoute l'espace gérant à son écran d'accueil comme une application. |
| Serveur | PHP 8, sans framework, organisé en MVC | Léger, maîtrisé et pris en charge par l'hébergeur. |
| Accès aux données | PDO avec requêtes préparées | Protège contre les injections SQL. |
| Base de données | MySQL | Incluse dans l'offre gratuite. |
| QR code | Générateur gratuit, image à imprimer et à publier | Pointe vers l'adresse de la carte. |
| Versionnage | Git et GitHub | Suivi du code et des documents. |

## 4. Modèle de données

```mermaid
erDiagram
    BARQUETTE ||--o{ LIGNE_COMMANDE : "figure dans"
    COMMANDE ||--|{ LIGNE_COMMANDE : "contient"
    BARQUETTE }o--o{ ALLERGENE : "contient"

    BARQUETTE {
        int id
        string nom
        string description
        decimal prix
        string photo
        bool aucun_allergene
        bool disponible
        bool publiee
    }
    COMMANDE {
        int id
        datetime date_commande
        string service
        string nom_client
        string prenom_client
        string telephone
        decimal total
        string statut "en_attente, prete, retiree, non_retiree"
    }
    LIGNE_COMMANDE {
        int id
        int quantite
        decimal prix_unitaire
    }
    ALLERGENE {
        int id
        string nom
    }
    GERANT {
        int id
        string identifiant
        string mot_de_passe_hache
    }
```

La table `ALLERGENE` contient les 14 allergènes réglementaires, remplis une fois à l'installation (RG15). Le lien entre un plat et ses allergènes se fait par une table de liaison `barquette_allergene`. Le champ `aucun_allergene` est coché quand le plat n'en contient aucun.

`prix_unitaire` garde le prix au moment de la commande : un changement de prix ne modifie pas les commandes déjà passées (RG11).

Il n'y a pas de numéro de commande affiché : au comptoir, le gérant retrouve la commande grâce au nom et au prénom du client (RG12). `id` reste un identifiant interne.

| Statut | Quand | Écran |
| --- | --- | --- |
| `en_attente` | La commande vient d'être confirmée par le client | G2, section « À préparer » |
| `prete` | Le gérant touche « Valider : commande prête » | G2, section « Prêtes à remettre » |
| `retiree` | Le gérant touche « Remise et payée » | Disparaît de la liste |
| `non_retiree` | Le gérant touche « Non retirée » | Disparaît de la liste, gardée dans l'historique |

## 5. Fonctionnement technique

| Besoin | Solution |
| --- | --- |
| Horaires de commande (RG01) | Le serveur vérifie l'heure de La Réunion avant d'enregistrer une commande. |
| Barquette épuisée (RG02) | Champ `disponible`. Une commande qui contient une barquette épuisée est refusée par le serveur. |
| Validation d'une commande (US11 à US13) | Un clic sur « Valider », « Remise et payée » ou « Non retirée » met à jour le champ `statut`. Le serveur n'accepte que les changements dans l'ordre prévu. |
| Liste des commandes à jour, sans appel | La page du gérant se recharge toute seule toutes les 30 secondes. |
| Photos | Formats JPEG ou WebP, réduites à l'envoi pour que les pages restent légères. |

## 6. Sécurité et données personnelles

- Mot de passe du gérant haché avec `password_hash`, session PHP pour rester connecté.
- Espace gérant inaccessible sans connexion (RG08). Le gérant y accède par le lien « Espace gérant » en bas de la page du menu, à côté des mentions légales.
- Jeton anti-CSRF sur tous les formulaires.
- Contrôle des fichiers envoyés : type image et taille maximale.
- Coordonnées des clients supprimées automatiquement après le délai fixé avec le gérant (RG10). L'offre gratuite n'a pas de tâches planifiées (cron) : le nettoyage se lance quand le gérant ouvre son espace.
- Mentions légales et information des clients sur l'usage de leurs données, en bas de la carte.

## 7. Limites de l'offre gratuite

- Pas d'envoi d'e-mails : l'application n'en a pas besoin, le client voit sa confirmation à l'écran.
- Pas de tâches planifiées (cron) : les traitements automatiques se lancent à l'ouverture de l'espace gérant.
- Assistance par forum seulement, sans garantie de disponibilité.
- Un compte inutilisé longtemps est supprimé par l'hébergeur : ici, l'application sert tous les jours.
- Serveurs chez iFastNet, partenaire d'InfinityFree, au Royaume-Uni : pays reconnu par l'Union européenne comme protégeant les données personnelles. C'est indiqué aux clients dans les mentions légales.
- Si le snack grandit, InfinityFree propose des offres payantes. Ce ne sera pas nécessaire pour 200 repas par jour.
