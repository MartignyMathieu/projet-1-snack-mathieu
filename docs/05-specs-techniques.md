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
| Mise en ligne | Envoi des fichiers par FTP (FileZilla) ou par le gestionnaire de fichiers d'InfinityFree | Gratuit. |

Les tests automatiques sont lancés sur le poste du développeur avant chaque mise en ligne sur InfinityFree.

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

## 4. Limites de l'offre gratuite

- Pas d'envoi d'e-mails : l'application n'en a pas besoin, le client voit sa confirmation à l'écran.
- Pas de tâches planifiées (cron) : les traitements automatiques se lancent à l'ouverture de l'espace gérant.
- Assistance par forum seulement, sans garantie de disponibilité.
- Un compte inutilisé longtemps est supprimé par l'hébergeur : ici, l'application sert tous les jours.
- Serveurs chez iFastNet, partenaire d'InfinityFree, au Royaume-Uni : pays reconnu par l'Union européenne comme protégeant les données personnelles. C'est indiqué aux clients dans les mentions légales.
- Si le snack grandit, InfinityFree propose des offres payantes. Ce ne sera pas nécessaire pour 200 repas par jour.
