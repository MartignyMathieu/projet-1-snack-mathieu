# Projet 1 : application de commande pour Snack Ti-Payet

Application de commande par QR code pour un snack traiteur de La Réunion, de l'analyse des besoins à la mise en ligne.

Application en ligne : https://snack-ti-payet.site.je

| Fichier | Contenu |
| --- | --- |
| [docs/01-cadrage.md](docs/01-cadrage.md) | Demande du client, QQOQCCP, SWOT |
| [docs/02-compte-rendu.md](docs/02-compte-rendu.md) | Compte rendu de la réunion 2 |
| [docs/03-utilisateurs.md](docs/03-utilisateurs.md) | Personas, carte d'empathie, parcours client, benchmark |
| [docs/04-specs-fonctionnelles.md](docs/04-specs-fonctionnelles.md) | Cas d'utilisation, user stories, story map, règles de gestion |
| [docs/05-specs-techniques.md](docs/05-specs-techniques.md) | Schéma d'architecture, serveur, technologies, modèle de données |
| [docs/06-maquette.md](docs/06-maquette.md) | Lien Figma, schéma d'enchaînement des écrans |
| [docs/07-cahier-de-recette.md](docs/07-cahier-de-recette.md) | Cahier de recette : 38 cas de test, avec leur résultat |
| [application/](application/) | Code de l'application (PHP 8, MySQL) |

## Tests

Le [cahier de recette](docs/07-cahier-de-recette.md) contient 38 cas : un par critère d'acceptation des user stories, plus les règles de gestion, le RGPD, la sécurité, l'accessibilité et l'éco-conception. Les 38 cas sont rejoués par un script de tests automatiques lancé sur le poste du développeur. Le dernier lancement a donné 38 réussites sur 38.
