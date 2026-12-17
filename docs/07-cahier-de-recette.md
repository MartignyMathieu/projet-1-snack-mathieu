# 07. Cahier de recette

Application testée : https://snack-ti-payet.site.je

Un cas de test par critère d'acceptation (voir [04-specs-fonctionnelles.md](04-specs-fonctionnelles.md)). La recette se fait sur le site en ligne, avec un téléphone pour le parcours client et un PC pour l'Espace Ti-Payet.

## 1. Préparation

- Carte de départ : Carri poulet 8,00 €, Rougail saucisse 8,00 €, Carri porc 8,50 €, Carri poisson 9,00 €, tous disponibles.
- Commandes ouvertes de 9h à 11h30 et de 16h à 18h30. En dehors de ces créneaux, le gérant active le **mode démonstration** depuis « Ma carte » pour les tests de commande, puis le coupe pour le test R-07.
- Le compte gérant est utilisé par le candidat : le mot de passe n'est ni écrit ici ni donné à la classe.
- Statut : « OK » si le résultat obtenu correspond au résultat attendu, « KO » sinon (l'écart est décrit dans « Obtenu »).

## 2. Recette

Recette réalisée le 17/12/2026, chaque cas étant aussi rejoué par les tests automatiques du dossier tests/ : 16 cas sur 16 conformes.

| Id | US liée | Étapes | Résultat attendu | Obtenu | Statut |
| --- | --- | --- | --- | --- | --- |
| R-01 | US01 | Scanner le QR code (ou ouvrir l'adresse) et regarder le menu. | Les barquettes s'affichent avec photo, nom, prix et courte description. | 4 barquettes affichées, chacune avec photo, nom, prix et description. | OK |
| R-02 | US02 | Sur le menu, lire la carte du carri poisson. | L'allergène « Poisson » est affiché sous le plat. | « Allergènes : Poisson » affiché sous le carri poisson. | OK |
| R-03 | US03 | Le gérant marque le rougail saucisse « Épuisé ». Le client recharge le menu et essaie de l'ajouter. | Le plat porte la mention « Épuisé », sans bouton « + ». Il ne peut pas être ajouté. | Badge « Épuisé », plus de bouton « + ». Ajout refusé : « Rougail saucisse est épuisé aujourd’hui ». | OK |
| R-04 | US04 | Toucher 2 fois « + » sur le carri poulet et 1 fois sur le carri poisson, puis « Voir ma commande ». | La commande affiche 2 × Carri poulet, 1 × Carri poisson, à payer 25,00 €. | 2 × Carri poulet (16,00 €), 1 × Carri poisson (9,00 €), à payer en espèces 25,00 €. | OK |
| R-05 | US05 | Sur « Ma commande », remplir nom et prénom, laisser le téléphone vide, confirmer. | La commande est refusée, le champ téléphone est entouré en rouge avec le message « Indiquez votre numéro de téléphone ». | Commande refusée, champ téléphone en rouge : « Indiquez votre numéro de téléphone ». Aucune commande enregistrée. | OK |
| R-06 | US06a | Commande complète pendant un créneau ouvert (ou en mode démonstration) : nom, prénom, téléphone, confirmer. | Page de confirmation : barquettes, total à payer en espèces, heure de retrait (12h ou 16h), nom à donner au comptoir. | « Votre commande est enregistrée », nom Lucas Técher, barquettes, 25,00 € en espèces, retrait à 12h. | OK |
| R-07 | US06b | Le gérant coupe le mode démonstration. Hors créneau (par exemple 11h45), ouvrir le menu. | Message « Les commandes sont fermées » avec la prochaine ouverture. La carte reste visible, le bouton « + » est grisé. | « Les commandes sont fermées. Prochaine ouverture : aujourd’hui à 16h. » Carte visible, validation refusée. | OK |
| R-08 | US07 | Sans être connecté, ouvrir https://snack-ti-payet.site.je/gerant/commandes. Puis essayer un mauvais mot de passe. | Renvoi vers la page de connexion, aucune commande visible. Mauvais mot de passe refusé. | Renvoi vers la connexion depuis les 3 pages du gérant, aucune commande visible. Mauvais mot de passe : « Identifiant ou mot de passe incorrect ». | OK |
| R-09 | US08a | Le gérant ouvre « Ma carte », « Modifier » sur le carri poulet, met le prix à 8,50, enregistre. Le client recharge le menu. | Le menu affiche 8,50 €. Les commandes déjà passées gardent l'ancien prix. | « Plat enregistré », menu à 8,50 €. La commande passée avant reste à 8,00 €. | OK |
| R-10 | US08b | « Ajouter un plat » : nom et prix remplis, aucune case d'allergène cochée, enregistrer. | Enregistrement refusé avec le message « Cochez au moins un allergène, ou Aucun allergène ». | Refus : « Cochez au moins un allergène, ou Aucun allergène ». Plat non enregistré. | OK |
| R-11 | US08c | Ouvrir le formulaire « Ajouter un plat ». | Les 14 allergènes réglementaires et « Aucun allergène » sont proposés en cases à cocher. | 14 cases réglementaires, de Gluten à Mollusques, et la case « Aucun allergène ». | OK |
| R-12 | US09 | Le gérant touche l'interrupteur du carri poisson. Le client recharge le menu. | Le carri poisson apparaît « Épuisé » sur le menu du client. | Interrupteur sur « Épuisé », badge « Épuisé » sur le menu client après rechargement. | OK |
| R-13 | US10 | Cinq élèves passent chacun une commande. Le gérant ouvre « Commandes ». | Les 5 commandes sont dans « À préparer », de la plus ancienne à la plus récente, avec nom, prénom, téléphone et barquettes. | « À préparer (5) », de la plus ancienne à la plus récente, avec nom, prénom, téléphone et barquettes. | OK |
| R-14 | US11 | Sur la commande de Lucas Técher, toucher « Valider : commande prête ». | Message « Prête : à remettre à Lucas Técher ». La commande passe dans « Prêtes à remettre ». | « Prête : à remettre à Lucas Técher », commande dans « Prêtes à remettre ». | OK |
| R-15 | US12 | Sur la commande de Jean-Luc Payet dans « Prêtes à remettre », toucher « Remise et payée ». | La commande quitte la liste (statut « retirée »). | « Commande remise et payée », la commande quitte la liste (statut retirée). | OK |
| R-16 | US13 | Sur une commande prête, toucher « Non retirée ». | La commande quitte la liste (statut « non retirée »). | « Commande marquée non retirée », la commande quitte la liste (statut non retirée). | OK |
