# Application Snack Ti-Payet

Application web de commande par QR code : le client choisit ses barquettes, donne son nom, son prénom et son téléphone, puis paie en espèces au comptoir. Le gérant voit les commandes du service et gère sa carte depuis l'Espace Ti-Payet.

Adresse en ligne : https://snack-ti-payet.site.je

PHP 8 sans framework (MVC), PDO, MySQL. Aucune dépendance à installer.

## Organisation

| Dossier | Contenu |
| --- | --- |
| `index.php` | Point d'entrée unique et liste des adresses, chacune reliée à sa user story |
| `app/Core/` | Routeur, base de données, sessions, jeton anti-CSRF, horaires, sélection du client, téléphone, cookies |
| `app/Models/` | Plats, allergènes, commandes, gérant |
| `app/Controllers/` | Parcours client (écrans C1 à C4) et Espace Ti-Payet (écrans G1 à G5) |
| `app/Views/` | Une vue par écran de la maquette |
| `assets/` | CSS (charte Vanille Bourbon), JavaScript, images |
| `config/` | Modèle de configuration (le vrai fichier est créé au déploiement) |
| `sql/schema.sql` | Tables, les 14 allergènes et 4 plats d'exemple |
| `uploads/` | Photos des plats envoyées par le gérant |

Chaque fichier commence par un commentaire qui indique l'écran de la maquette et les user stories (US) ou règles de gestion (RG) concernées.

## Mise en ligne

La mise en ligne est automatique : à chaque modification du dossier `application` poussée sur la branche `main`, GitHub Actions lance les tests, puis envoie les fichiers sur InfinityFree par FTP si tout est vert. Les identifiants (base de données et FTP) sont rangés dans les secrets du dépôt et n'apparaissent jamais dans le code.

Première installation chez un nouvel hébergeur : importer `sql/schema.sql` avec phpMyAdmin, renseigner les secrets du dépôt, lancer le déploiement depuis l'onglet Actions, puis ouvrir `/gerant/connexion` pour créer le compte gérant.

## Ce qui est géré

- Commandes seulement de 9h à 11h30 et de 16h à 18h30, heure de La Réunion (RG01). En dehors, la carte reste visible.
- Plat épuisé : impossible à commander, y compris s'il devient épuisé pendant la commande (RG02).
- Nom, prénom et téléphone obligatoires (RG03). Le numéro accepte les espaces, points, tirets et les formats +262 et +33, puis il est ramené à 10 chiffres. Les messages d'erreur sont précis (chiffre manquant ou en trop, lettres, indicatif étranger).
- Prix figé au moment de la commande (RG11), total par commande et pas de total général (RG13).
- Statuts dans l'ordre : en attente, prête, puis retirée ou non retirée (RG14).
- Allergènes obligatoires parmi les 14 allergènes réglementaires, ou « Aucun allergène » (RG05, RG15). Photo facultative.
- Liste des commandes mise à jour toutes les 30 secondes, avec un bandeau silencieux pour une nouvelle commande.
- Mode démonstration, depuis « Ma carte » : commandes ouvertes à toute heure pour présenter l'application.

## RGPD

- Seules les données utiles à la commande sont demandées : nom, prénom, téléphone. Pas de compte client, pas d'e-mail, pas de paiement en ligne.
- Coordonnées des clients effacées après 30 jours (RG10). Le nettoyage se fait à l'ouverture de l'Espace Ti-Payet, car l'offre gratuite n'a pas de tâche planifiée.
- Aucun cookie publicitaire ni de mesure d'audience, aucun service extérieur. Les cookies de confort (« Mémoriser mes coordonnées », « Rester connecté ») ne sont posés que si la case est cochée, et le client peut effacer les siens à tout moment.
- La page « Mentions légales » informe le client : responsable, finalité, destinataire, durée de conservation, droits et recours auprès de la CNIL.

## Accessibilité (RGAA)

Langue déclarée, lien d'évitement, titre précis sur chaque page, un seul titre principal, vrais boutons et étiquettes, boutons « − » et « + » annoncés avec le nom du plat, messages d'erreur reliés aux champs, focus visible, textes de 16 px minimum, cibles tactiles de 44 px, contrastes vérifiés. La mise à jour automatique des commandes peut être mise en pause. Tout fonctionne sans JavaScript.

## Éco-conception

Aucune bibliothèque ni police à télécharger, une seule feuille de style et un script d’environ 5 Ko. Photos réduites à 640 px (environ 55 Ko chacune), chargées au fil du défilement. Fichiers compressés et gardés en cache par le navigateur. La liste des commandes ne se recharge que si l'onglet est affiché. Le menu complet pèse moins de 500 Ko.

## Sécurité

- Requêtes préparées PDO, affichage échappé, jeton anti-CSRF sur tous les formulaires.
- Mot de passe haché avec `password_hash`, essais limités à 5 toutes les 5 minutes.
- Photos vérifiées (type réel et taille), réduites et réenregistrées en JPEG. Aucun script ne peut s'exécuter dans `uploads/`.
- Dossiers `app`, `config` et `sql` inaccessibles depuis le navigateur.

## Si le gérant perd son mot de passe

Le cahier des charges ne prévoit pas de récupération en ligne. La personne qui assure la maintenance ouvre phpMyAdmin chez l'hébergeur et vide la table `gerant` : à la visite suivante de `/gerant/connexion`, l'application propose de créer à nouveau le compte. La carte et les commandes ne sont pas touchées.
