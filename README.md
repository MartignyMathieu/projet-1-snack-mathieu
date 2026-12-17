# Projet 1 : application de commande pour Snack Ti-Payet

[![Tests et déploiement](https://github.com/MartignyMathieu/projet-1-snack-mathieu/actions/workflows/deploiement.yml/badge.svg)](https://github.com/MartignyMathieu/projet-1-snack-mathieu/actions/workflows/deploiement.yml)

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
| [docs/07-cahier-de-recette.md](docs/07-cahier-de-recette.md) | Cahier de recette : un cas de test par critère d'acceptation |
| [application/](application/) | Code de l'application (PHP 8, MySQL) |
| [tests/](tests/) | Tests automatiques de recette et de non-régression |

## Tests automatiques

Les 38 tests vérifient chaque critère d'acceptation des user stories, les règles de gestion, le RGPD, la sécurité, l'accessibilité et l'éco-conception. Ils tournent sur GitHub avant chaque mise en ligne : si un test échoue, le site n'est pas mis à jour. Le résultat détaillé de chaque exécution se lit dans l'onglet [Actions](https://github.com/MartignyMathieu/projet-1-snack-mathieu/actions).

Pour les lancer sur un poste avec PHP 8 (extensions curl et pdo_sqlite) :

```
php tests/lancer.php
```

Pour suivre les tests en direct dans le navigateur (la liste des tests passe au vert, avec à côté l'écran que chaque test visite) :

```
php tests/lancer.php --navigateur
```

Ils utilisent une base SQLite temporaire : la vraie base et le site en ligne ne sont jamais touchés.
