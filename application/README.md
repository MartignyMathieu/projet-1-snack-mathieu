# Application Snack Ti-Payet

Application web de commande par QR code : le client choisit ses barquettes, donne son nom, son prénom et son téléphone, puis paie en espèces au comptoir. Le gérant voit les commandes du service et gère sa carte.

PHP 8 sans framework (MVC), PDO, MySQL. Aucune dépendance à installer.

## Organisation

| Dossier | Contenu |
| --- | --- |
| `index.php` | Point d'entrée unique et liste des adresses (routes) |
| `app/Core/` | Routeur, base de données, sessions, jeton anti-CSRF, horaires, sélection du client |
| `app/Models/` | Plats, allergènes, commandes, gérant |
| `app/Controllers/` | Parcours client (C1 à C4) et espace gérant (G1 à G5) |
| `app/Views/` | Une vue par écran de la maquette |
| `assets/` | CSS (charte Vanille Bourbon), JavaScript, images, polices |
| `config/` | `config.example.php` à copier en `config.php` (jamais envoyé sur GitHub) |
| `sql/schema.sql` | Tables, les 14 allergènes et 4 plats d'exemple |
| `uploads/` | Photos des plats envoyées par le gérant |

## Installation en local (WampServer)

1. Copier le dossier `application` dans `C:\wamp64\www\` et le renommer `snack-ti-payet`.
2. Dans WampServer, activer le module Apache `rewrite_module`.
3. Ouvrir phpMyAdmin, créer la base `snack_ti_payet` (interclassement `utf8mb4_unicode_ci`), puis importer `sql/schema.sql`.
4. Copier `config/config.example.php` en `config/config.php`. Les valeurs par défaut conviennent pour WampServer. Pour tester en dehors des créneaux de commande, mettre `commandes_toujours_ouvertes` à `true`.
5. Ouvrir http://localhost/snack-ti-payet/ pour le menu.
6. Ouvrir http://localhost/snack-ti-payet/gerant/connexion (Espace Ti-Payet) : au premier passage, la page propose de créer le compte gérant.

Pour tester sur téléphone, ouvrir l'adresse IP du PC (par exemple http://192.168.1.20/snack-ti-payet/) avec le téléphone connecté au même Wi-Fi.

## Mise en ligne sur InfinityFree

1. Dans l'espace client, ouvrir phpMyAdmin pour la base `if0_43709673_snack` et importer `sql/schema.sql`.
2. Préparer `config/config.php` avec les informations de « MySQL Databases » :
   `mysql:host=sqlXXX.infinityfree.com;dbname=if0_43709673_snack;charset=utf8mb4`, l'utilisateur `if0_43709673` et le mot de passe du compte d'hébergement.
3. Avec FileZilla, envoyer tout le contenu du dossier `application` dans `htdocs`.
4. Ouvrir https://snack-ti-payet.site.je/gerant/connexion et créer le compte gérant.
5. Générer le QR code vers https://snack-ti-payet.site.je/ et l'imprimer avec l'affiche.

## Ce qui est géré

- Commandes seulement de 9h à 11h30 et de 16h à 18h30, heure de La Réunion (RG01). En dehors, la carte reste visible.
- Plat épuisé : impossible à commander, y compris s'il devient épuisé pendant la commande (RG02).
- Nom, prénom et téléphone obligatoires (RG03). Le numéro accepte les espaces, points, tirets et les formats +262 et +33, puis il est ramené à 10 chiffres. Les chiffres se regroupent pendant la saisie et les messages d'erreur sont précis (chiffre manquant ou en trop, lettres, indicatif étranger).
- Cookies de confort, seulement si la case est cochée : coordonnées du client gardées 6 mois sur son appareil, et « Rester connecté » 30 jours pour l'Espace Ti-Payet (jeton signé, invalide si le mot de passe change).
- Prix figé au moment de la commande (RG11), total par commande et pas de total général (RG13).
- Statuts dans l'ordre : en attente, prête, puis retirée ou non retirée (RG14).
- Allergènes obligatoires parmi les 14 allergènes réglementaires, ou « Aucun allergène » (RG05, RG15). Photo facultative.
- Liste des commandes rechargée toutes les 30 secondes, avec un bandeau silencieux pour une nouvelle commande.
- Coordonnées des clients effacées après 30 jours (RG10). Le nettoyage se fait à l'ouverture de l'espace gérant, car l'offre gratuite n'a pas de tâche planifiée.

## Mot de passe oublié

L'hébergeur gratuit n'envoie pas d'e-mails : la récupération passe par un **code de secours**.

- Il s'affiche une seule fois à la création du compte gérant : le noter sur papier.
- En cas d'oubli : lien « Mot de passe oublié ? » sur la connexion, puis identifiant, code de secours et nouveau mot de passe. Un nouveau code est alors donné.
- Depuis « Ma carte », le gérant peut générer un nouveau code à tout moment (l'ancien ne marche plus).
- Seul le hachage du code est gardé, dans `config/parametres.json`, qui n'est ni dans le dépôt ni accessible depuis le navigateur.

## Sécurité et accessibilité

- Requêtes préparées PDO, affichage échappé avec `htmlspecialchars`, jeton anti-CSRF sur tous les formulaires.
- Mot de passe haché avec `password_hash`, essais limités à 5 toutes les 5 minutes.
- Photos vérifiées (type réel et taille), réduites à 900 px et réenregistrées en JPEG. Aucun script ne peut s'exécuter dans `uploads/`.
- Dossiers `app`, `config` et `sql` inaccessibles depuis le navigateur.
- RGAA : langue déclarée, lien d'évitement, titres de page précis, vrais boutons et étiquettes, boutons « − » et « + » annoncés avec le nom du plat, messages d'erreur reliés aux champs, focus visible, textes de 16 px minimum, cibles de 44 px. Tout fonctionne sans JavaScript.
