# 07. Cahier de recette

Application testée : https://snack-ti-payet.site.je

Un cas de test par critère d'acceptation (voir [04-specs-fonctionnelles.md](04-specs-fonctionnelles.md)). La recette se fait sur le site en ligne, avec un téléphone pour le parcours client et un PC pour l'Espace Ti-Payet.

## 1. Préparation

- Carte de départ : Carri poulet 8,00 €, Rougail saucisse 8,00 €, Carri porc 8,50 €, Carri poisson 9,00 €, tous disponibles.
- Commandes ouvertes de 9h à 11h30 et de 16h à 18h30. En dehors de ces créneaux, le gérant active le **mode démonstration** depuis « Ma carte » pour les tests de commande, puis le coupe pour le test R-07.
- Le compte gérant est utilisé par le candidat : le mot de passe n'est ni écrit ici ni donné à la classe.
- Statut : « À tester », puis « OK » ou « KO ». Un KO est décrit dans la colonne « Obtenu ».

## 2. Recette par la classe

| Id | US liée | Étapes | Résultat attendu | Obtenu | Statut |
| --- | --- | --- | --- | --- | --- |
| R-01 | US01 | Scanner le QR code (ou ouvrir l'adresse) et regarder le menu. | Les barquettes s'affichent avec photo, nom, prix et courte description. | | À tester |
| R-02 | US02 | Sur le menu, lire la carte du carri poisson. | L'allergène « Poisson » est affiché sous le plat. | | À tester |
| R-03 | US03 | Le gérant marque le rougail saucisse « Épuisé ». Le client recharge le menu et essaie de l'ajouter. | Le plat porte la mention « Épuisé », sans bouton « + ». Il ne peut pas être ajouté. | | À tester |
| R-04 | US04 | Toucher 2 fois « + » sur le carri poulet et 1 fois sur le carri poisson, puis « Voir ma commande ». | La commande affiche 2 × Carri poulet, 1 × Carri poisson, à payer 25,00 €. | | À tester |
| R-05 | US05 | Sur « Ma commande », remplir nom et prénom, laisser le téléphone vide, confirmer. | La commande est refusée, le champ téléphone est entouré en rouge avec le message « Indiquez votre numéro de téléphone ». | | À tester |
| R-06 | US06a | Commande complète pendant un créneau ouvert (ou en mode démonstration) : nom, prénom, téléphone, confirmer. | Page de confirmation : barquettes, total à payer en espèces, heure de retrait (12h ou 16h), nom à donner au comptoir. | | À tester |
| R-07 | US06b | Le gérant coupe le mode démonstration. Hors créneau (par exemple 11h45), ouvrir le menu. | Message « Les commandes sont fermées » avec la prochaine ouverture. La carte reste visible, le bouton « + » est grisé. | | À tester |
| R-08 | US07 | Sans être connecté, ouvrir https://snack-ti-payet.site.je/gerant/commandes. Puis essayer un mauvais mot de passe. | Renvoi vers la page de connexion, aucune commande visible. Mauvais mot de passe refusé. | | À tester |
| R-09 | US08a | Le gérant ouvre « Ma carte », « Modifier » sur le carri poulet, met le prix à 8,50, enregistre. Le client recharge le menu. | Le menu affiche 8,50 €. Les commandes déjà passées gardent l'ancien prix. | | À tester |
| R-10 | US08b | « Ajouter un plat » : nom et prix remplis, aucune case d'allergène cochée, enregistrer. | Enregistrement refusé avec le message « Cochez au moins un allergène, ou Aucun allergène ». | | À tester |
| R-11 | US08c | Ouvrir le formulaire « Ajouter un plat ». | Les 14 allergènes réglementaires et « Aucun allergène » sont proposés en cases à cocher. | | À tester |
| R-12 | US09 | Le gérant touche l'interrupteur du carri poisson. Le client recharge le menu. | Le carri poisson apparaît « Épuisé » sur le menu du client. | | À tester |
| R-13 | US10 | Cinq élèves passent chacun une commande. Le gérant ouvre « Commandes ». | Les 5 commandes sont dans « À préparer », de la plus ancienne à la plus récente, avec nom, prénom, téléphone et barquettes. | | À tester |
| R-14 | US11 | Sur la commande de Lucas Técher, toucher « Valider : commande prête ». | Message « Prête : à remettre à Lucas Técher ». La commande passe dans « Prêtes à remettre ». | | À tester |
| R-15 | US12 | Sur la commande de Jean-Luc Payet dans « Prêtes à remettre », toucher « Remise et payée ». | La commande quitte la liste (statut « retirée »). | | À tester |
| R-16 | US13 | Sur une commande prête, toucher « Non retirée ». | La commande quitte la liste (statut « non retirée »). | | À tester |

## 3. Tests automatiques

Chaque cas R-01 à R-16 est aussi rejoué par un test automatique (dossier [tests/](../tests/)), avec les mêmes données que ci-dessus. Les tests tournent sur GitHub avant chaque mise en ligne : si l'un d'eux échoue, le site n'est pas mis à jour. Le tableau complet de chaque exécution est dans l'onglet [Actions](https://github.com/MartignyMathieu/projet-1-snack-mathieu/actions) du dépôt, et le badge en haut du README indique le dernier résultat.

Dernière exécution : **38 tests réussis sur 38**.

| Id | Exigence | Ce qui est vérifié | Statut |
| --- | --- | --- | --- |
| R-01 à R-16 | US01 à US13 | Les 16 critères d'acceptation du tableau ci-dessus | OK |
| T-01 | RG01 | Créneaux 9h à 11h30 et 16h à 18h30, à la minute près, et réouverture « demain à 9h » le soir | OK |
| T-02 | RG03 | Téléphone : 7 formats acceptés (espaces, points, tirets, +262, 00262, +33) ramenés à 10 chiffres | OK |
| T-03 | RG03 | Téléphone : 6 saisies refusées avec un message précis (chiffre manquant, en trop, lettres, indicatif étranger) | OK |
| T-04 | RG04 | Sans barquette, impossible d'ouvrir « Ma commande » | OK |
| T-05 | RG13 | Total de chaque commande affiché, aucun total général | OK |
| T-06 | RG14 | Impossible de sauter un statut, une commande terminée ne change plus | OK |
| T-07 | US08 | Plat supprimé : absent du menu, commandes déjà passées gardées | OK |
| T-08 | Démo | Mode démonstration : commande possible à 21h, fermée une fois le mode coupé | OK |
| T-09 | RG10, RGPD | Coordonnées effacées après 30 jours, commandes plus récentes intactes | OK |
| T-10 | RGPD | Cookie de coordonnées posé seulement si la case est cochée, et effaçable par le client | OK |
| T-11 | RGPD | Mentions légales : responsable, finalité, destinataire, durée, droits, CNIL | OK |
| T-12 | Sécurité | Formulaire envoyé sans jeton anti-CSRF refusé | OK |
| T-13 | Sécurité | Code HTML saisi par un client affiché comme du texte (XSS) | OK |
| T-14 | Sécurité | Fichier PHP déguisé en photo refusé | OK |
| T-15 | Sécurité | Connexion bloquée après 5 mauvais mots de passe, mot de passe stocké haché | OK |
| T-16 | US07 | « Rester connecté » fonctionne, un cookie falsifié est refusé | OK |
| T-17 | RGAA | Langue, titre unique, lien d'évitement et un seul titre principal sur les 9 écrans | OK |
| T-18 | RGAA | Images avec alternative, champs avec étiquette, boutons nommés sur les 9 écrans | OK |
| T-19 | RGAA | Aucun rechargement imposé, mise à jour des commandes avec bouton pause | OK |
| T-20 | RGAA | Messages d'erreur reliés à leur champ | OK |
| T-21 | Éco-conception | Menu de moins de 500 Ko, moins de 15 requêtes, aucune ressource externe | OK |
| T-22 | Éco-conception | Photos de 640 px et moins de 80 Ko, aucune police téléchargée, compression et cache | OK |
