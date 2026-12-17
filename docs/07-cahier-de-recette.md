# 07. Cahier de recette

Application testée : https://snack-ti-payet.site.je

Le cahier contient 38 cas. Les cas R-01 à R-16 couvrent les critères d'acceptation, un par critère (voir [04-specs-fonctionnelles.md](04-specs-fonctionnelles.md)). Les cas T-01 à T-22 couvrent les règles de gestion, le RGPD, la sécurité, l'accessibilité et l'éco-conception. Les 38 cas sont aussi rejoués par le script de tests automatiques (partie 4).

## 1. Préparation

- Carte de départ : Carri poulet 8,00 €, Rougail saucisse 8,00 €, Carri porc 8,50 €, Carri poisson 9,00 €, tous disponibles.
- Commandes ouvertes de 9h à 11h30 et de 16h à 18h30. En dehors de ces créneaux, le gérant active le **mode démonstration** depuis « Ma carte » pour les tests de commande, puis le coupe pour le test R-07.
- Le compte gérant est utilisé par le candidat : le mot de passe n'est ni écrit ici ni donné à la classe.
- Statut : « OK » si le résultat obtenu correspond au résultat attendu, « KO » sinon (l'écart est décrit dans « Obtenu »).

## 2. Recette des user stories

La recette se fait sur le site en ligne, avec un téléphone pour le parcours client et un PC pour l'Espace Ti-Payet. Recette réalisée le 17/12/2026 : 16 cas sur 16 conformes.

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

## 3. Recette des règles, du RGPD, de la sécurité, de l'accessibilité et de l'éco-conception

Ces cas sont joués par le script de tests automatiques, sur une copie de l'application. Exécution du 17/12/2026 : 22 cas sur 22 conformes.

| Id | US liée | Étapes | Résultat attendu | Obtenu | Statut |
| --- | --- | --- | --- | --- | --- |
| T-01 | RG01 | Ouvrir le menu à 8h59, 9h00, 11h30, 11h31, 15h59, 16h00, 18h30, 18h31 et 21h00. | Commandes ouvertes de 9h à 11h30 et de 16h à 18h30, fermées sinon. Le soir : « Prochaine ouverture : demain à 9h ». | 9 horaires conformes, réouverture « demain à 9h » affichée le soir. | OK |
| T-02 | RG03 | Saisir le téléphone sous 7 formes : espaces, points, tirets, +262, 00262, +33, fixe 0262. | Chaque numéro est accepté et ramené à 10 chiffres (0693275481). | 7 formats acceptés et ramenés à 10 chiffres. | OK |
| T-03 | RG03 | Saisir un numéro à 9 chiffres, à 11 chiffres, avec une lettre, avec un indicatif étranger, sans 0 au début, puis vide. | Chaque saisie est refusée avec un message précis (chiffre manquant, en trop, lettres…). | 6 saisies refusées avec le bon message, numéro enregistré sur 10 chiffres. | OK |
| T-04 | RG04 | Sans rien choisir, ouvrir « Ma commande ». | Retour au menu : impossible de commander sans barquette. | Renvoi vers le menu. | OK |
| T-05 | RG13 | Passer une commande de 25,00 € et une de 8,50 €, puis ouvrir « Commandes ». | Chaque commande montre son total. Aucun total général (33,50 €). | 25,00 € et 8,50 € affichés, pas de total général. | OK |
| T-06 | RG14 | Cliquer « Remise et payée » sur une commande en attente, puis mener une commande jusqu'à « retirée » et essayer « Non retirée ». | Les statuts suivent l'ordre en attente, prête, retirée ou non retirée. Une commande terminée ne change plus. | Saut de statut refusé (« Cette commande a déjà été traitée »), statut final inchangé. | OK |
| T-07 | US08 | Supprimer le carri porc de la carte alors qu'une commande le contient. | Le plat disparaît du menu, la commande existante est gardée. | Plat absent du menu, « 1 × Carri porc » toujours visible dans la commande. | OK |
| T-08 | Démo | À 21h, activer le mode démonstration, commander, puis couper le mode. | Commande possible à 21h en mode démonstration, commandes fermées une fois le mode coupé. | Commande enregistrée à 21h, puis « Les commandes sont fermées ». | OK |
| T-09 | RG10, RGPD | Créer une commande vieille de 31 jours et une de 29 jours, puis ouvrir l'Espace Ti-Payet. | Nom, prénom et téléphone effacés pour la commande de 31 jours seulement. | Commande de 31 jours anonymisée, commande de 29 jours intacte. | OK |
| T-10 | RGPD | Commander sans cocher « Mémoriser mes coordonnées », puis en la cochant, puis cliquer « Oublier mes coordonnées ». | Pas de cookie sans accord. Formulaire prérempli avec accord. Cookie effacé après « Oublier ». | Conforme aux trois étapes. | OK |
| T-11 | RGPD | Ouvrir « Mentions légales ». | Responsable, données collectées, finalité, destinataire, durée de 30 jours, cookies, droits et recours CNIL. | Toutes les informations présentes. | OK |
| T-12 | Sécurité | Envoyer le formulaire de commande sans son jeton anti-CSRF. | Formulaire refusé (code 400). | Réponse 400 « Formulaire expiré ». | OK |
| T-13 | Sécurité | Commander avec le nom <script>alert(1)</script>, puis ouvrir « Commandes ». | Le nom s'affiche comme du texte, aucun script exécuté. | Balise affichée comme du texte. | OK |
| T-14 | Sécurité | Envoyer comme photo d'un plat un fichier PHP renommé en .jpg. | Envoi refusé. | Message « Format accepté : JPEG, PNG ou WebP ». | OK |
| T-15 | Sécurité | Se tromper 5 fois de mot de passe, puis saisir le bon. | Connexion bloquée 5 minutes. Mot de passe stocké haché en base. | Message « Trop d'essais », mot de passe haché. | OK |
| T-16 | US07 | Se connecter avec « Rester connecté », revenir sur l'appareil, puis essayer un cookie modifié. | Le gérant reste connecté. Un cookie modifié est refusé. | Connexion gardée, cookie falsifié refusé. | OK |
| T-17 | RGAA | Contrôler les 9 écrans : langue, titre de la page, lien « Aller au contenu », titre principal. | Langue française déclarée, titre différent sur chaque page, lien d'évitement, un seul titre principal. | 9 pages conformes (RGAA 8.3, 8.5, 9.1, 12.7). | OK |
| T-18 | RGAA | Contrôler les 9 écrans : images, champs de formulaire, boutons. | Chaque image a une alternative, chaque champ une étiquette, chaque bouton un nom. | Tout est nommé (RGAA 1.1, 11.1, 11.9). | OK |
| T-19 | RGAA | Ouvrir les 9 écrans et la page « Commandes ». | Aucun rechargement forcé par le navigateur. La liste des commandes se met à jour par script toutes les 30 secondes. | Aucun rechargement forcé, mise à jour par script en place. | OK |
| T-20 | RGAA | Valider « Ma commande » avec nom, prénom vides et un téléphone incomplet. | Chaque message d'erreur est relié à son champ et lu par les lecteurs d'écran. | Les 3 messages sont reliés à leur champ (RGAA 11.10). | OK |
| T-21 | Éco-conception | Mesurer le poids du menu et compter ses fichiers. | Moins de 500 Ko, moins de 15 requêtes, aucune ressource venant d'un autre site. | Menu de 252 Ko en 8 requêtes, aucune ressource externe. | OK |
| T-22 | Éco-conception | Contrôler les photos des plats et la feuille de style. | Photos de 640 px au plus et de moins de 80 Ko, aucune police téléchargée. | Photos de 640 px et d'environ 55 Ko, polices du système. | OK |

## 4. Tests automatiques

Les 38 cas de ce cahier sont rejoués par un script de tests automatiques, lancé sur le poste du développeur. Il démarre une copie de l'application avec une base de test, ce qui laisse la vraie base et le site en ligne intacts. Il ouvre ensuite le navigateur sur une page qui montre chaque test passer au vert, à côté de l'écran de l'application que le test visite.

Dernière exécution : 17/12/2026, 38 tests réussis sur 38.
