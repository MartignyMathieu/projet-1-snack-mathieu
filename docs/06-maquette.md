# Maquette : Snack Ti-Payet

## 1. Lien Figma

**Maquette et prototype cliquable :** [Snack Ti-Payet – Maquette Ardoise](https://www.figma.com/design/Ac6C2EF7f0sGrpNbOsGhy4)

Le fichier contient trois pages :

- **Wireframes (croquis)** : les wireframes basse fidélité des 9 écrans du MVP, à regarder en premier.
- **Téléphone** : les écrans au format iPhone 18 Pro (402 × 874 px), leurs états, les versions petit écran 360 px, les composants et la fiche d'accessibilité RGAA.
- **PC** : les mêmes vues au format MacBook Pro 14" (1512 × 982 px).

Les plats, prix, allergènes et noms de clients sont des exemples fictifs. Les photos des plats ont été générées pour la maquette : elles seront remplacées par les vraies photos du snack.

### Présenter la maquette dans Figma

1. Ouvrir la page **Téléphone** ou **PC** dans la colonne de gauche.
2. Dans le panneau de droite, onglet **Prototype**, choisir l'appareil : **iPhone 18 Pro** pour la page Téléphone, **MacBook Pro 14"** pour la page PC.
3. Dans la partie **Flux** du même panneau, cliquer sur le flux à présenter : « Client · téléphone », « Gérant · téléphone », « Client · PC » ou « Gérant · PC ».
4. Cliquer sur **▶ Présenter**, puis naviguer en cliquant sur les boutons et les liens soulignés. La touche **R** recommence le parcours depuis le début.
5. Pour montrer les états d'erreur et les versions 360 px, revenir dans l'éditeur et zoomer sur la deuxième et la troisième rangée de la page Téléphone.

## 2. Wireframes basse fidélité

Avant la maquette, les 9 écrans du MVP ont été dessinés en croquis noir et blanc (page **Wireframes (croquis)** du fichier Figma). Ils servent à valider le contenu et l'ordre des écrans, sans se laisser distraire par les couleurs ou les photos.

- **Style papier** : écriture manuscrite, traits noirs, cases barrées d'une croix pour les photos, barres grises pour les paragraphes, boutons principaux grisés.
- **Parcours client** (1re rangée) : C1 Menu du jour → C2 Ma commande et coordonnées → C3 Confirmation, plus C4 Mentions légales.
- **Parcours gérant** (2e rangée) : G1 Connexion → G2 Commandes du service → G3 Ma carte → G4 Modifier un plat → G5 Ajouter un plat.

| Écran | Ce que montre le croquis |
| --- | --- |
| C1 | Nom du snack et horaires, ardoise avec les 4 plats (photo, nom, allergènes, prix, « – » / « + »), plat épuisé barré, paiement en espèces, lien mentions légales, bouton « Voir ma commande » avec le total |
| C2 | Retour au menu, récapitulatif et total, lien « Modifier ma commande », champs Nom, Prénom, Téléphone, bouton « Confirmer la commande » |
| C3 | Coche de validation, « Merci Lucas ! », nom à donner au comptoir en grand, total à payer en espèces, heure de retrait |
| C4 | Retour au menu et 4 rubriques : éditeur, hébergeur, données, droits |
| G1 | Identifiant, mot de passe, bouton « Se connecter » |
| G2 | Onglets Commandes / Carte, commande « À préparer » avec « Valider : commande prête », commande « Prête à remettre » avec « Remise et payée » et « Non retirée », sans total général |
| G3 | Liste des plats avec photo, interrupteur Disponible / Épuisé et lien « Modifier », bouton « + Ajouter un plat » |
| G4 | Nom, description, prix, allergènes obligatoires, photo facultative, « Enregistrer », lien « Retirer ce plat de la carte » |
| G5 | Même formulaire vide avec des exemples, bouton « Ajouter à la carte » |

## 3. Schéma d'enchaînement des écrans

```mermaid
flowchart TD
    QR(["Scan du QR code"]) --> C1

    subgraph client["Parcours client : 3 écrans"]
        C1["C1 · Menu du jour<br/>plats, quantités, paiement en espèces"]
        C2["C2 · Ma commande<br/>récapitulatif et coordonnées"]
        C3["C3 · Confirmation"]
        C4["C4 · Mentions légales"]
        C1 -- "Voir ma commande" --> C2
        C1 -- "Mentions légales" --> C4
        C4 -- "Retour au menu" --> C1
        C2 -- "Retour au menu / Modifier" --> C1
        C2 -- "Confirmer la commande" --> C3
        C3 -- "Retour au menu" --> C1
    end

    subgraph gerant["Parcours gérant"]
        G1["G1 · Connexion"]
        G2["G2 · Commandes du service"]
        G3["G3 · Ma carte"]
        G4["G4 · Modifier un plat"]
        G5["G5 · Ajouter un plat"]
        G1 -- "Se connecter" --> G2
        G2 -- "Onglet Carte" --> G3
        G3 -- "Onglet Commandes" --> G2
        G3 -- "Modifier" --> G4
        G3 -- "+ Ajouter un plat" --> G5
        G4 -- "Enregistrer" --> G3
        G5 -- "Ajouter à la carte" --> G3
    end
```

## 4. Écrans du MVP

| Écran | Contenu | User stories |
| --- | --- | --- |
| **C1 · Menu du jour** | Tous les plats sur l'ardoise, visibles sans faire défiler : photo, nom, prix, allergènes (« Allergènes indiqués sous chaque plat » sous le titre) et boutons « – » / « + » pour choisir ou retirer un plat. Plat épuisé barré. En bas : « Paiement en espèces », lien « Mentions légales » et bouton « Voir ma commande » avec le nombre de plats et le total. | US01, US02, US03, US04 |
| **C2 · Ma commande et coordonnées** | Récapitulatif des plats et du total à payer en espèces, lien « Modifier ma commande », champs Nom, Prénom, Téléphone, bouton « Confirmer la commande ». | US04, US05, US06 |
| **C3 · Confirmation** | Ardoise « Merci Lucas ! », nom à donner au comptoir écrit en grand, total à payer, heure de retrait. | US06 |
| **C4 · Mentions légales** | Page ouverte par le lien du menu : éditeur, hébergeur, usage des données, droits des clients. | RG10 |
| **G1 · Connexion** | Identifiant, mot de passe, bouton « Se connecter ». | US07 |
| **G2 · Commandes du service** | Titre « Commandes » et onglets. Section « À préparer » : une carte par commande (heure, nom, plats, téléphone, total de la commande) avec « Valider : commande prête ». Section « Prêtes à remettre » : boutons « Remise et payée » et « Non retirée ». Pas de total général. | US10 à US13 |
| **G3 · Ma carte** | Une ligne par plat avec photo, interrupteur et libellé « Disponible » ou « Épuisé », lien « Modifier », bouton « + Ajouter un plat ». | US08, US09 |
| **G4 · Modifier un plat** | Nom, description, prix, allergènes obligatoires, photo facultative, lien « Retirer ce plat de la carte ». | US08 |
| **G5 · Ajouter un plat** | Même formulaire, vide, avec des exemples de saisie. | US08 |

## 5. États et variantes

| Cadre Figma | Ce qu'il montre |
| --- | --- |
| État · C1 aucun plat choisi | Toutes les quantités à 0, boutons « – » grisés, bouton du bas désactivé « Choisissez au moins un plat » |
| État · C1 commandes fermées | Horaires de commande et prochaine ouverture |
| État · C2 numéro invalide | Champ en rouge et message « il manque 2 chiffres » avec un exemple |
| État · C2 plat épuisé entre-temps | Plat barré, message d'explication, confirmation bloquée |
| État · G2 commande validée | La commande passe en vert « Prête : à remettre à Lucas Técher » |
| État · G2 aucune commande | Message avant l'ouverture des commandes |
| État · G2 nouvelle commande | Bandeau vert silencieux « Nouvelle commande · 10:15 », sans appel ni sonnerie |
| État · G4 allergènes manquants | Allergènes en rouge et message : le plat ne peut pas être enregistré |
| C1 et C3 · petit écran 360 px | Mise en page vérifiée sur les téléphones étroits |
| Page PC | C1 à C4 et G1 à G5 au format MacBook Pro 14" (1512 × 982 px), plus les 7 états ci-dessus en version PC (cadres « PC · État · … ») |
| Affiche QR code (format A5) | Affiche pour le comptoir et les réseaux sociaux : « Commandez sans appeler », QR code, les 3 étapes, horaires, paiement en espèces. Le QR code dessiné est factice : il sera généré avec l'adresse réelle à la mise en ligne. |
| États de focus clavier | Exemples de contour de focus sur un bouton, un lien, un champ et le bouton « + » de l'ardoise (RGAA 10.7) |
| Icône d'application | Icône 180 px pour l'écran d'accueil du gérant |

## 6. Responsive : téléphone et PC

Le contenu, les couleurs et les tailles de texte sont les mêmes partout. Seule la disposition change.

| Largeur d'écran | Client | Gérant |
| --- | --- | --- |
| Moins de 768 px (téléphone, maquette en 402 px) | Une colonne. C1 : ardoise du menu, puis barre fixe en bas avec le paiement, les mentions légales et « Voir ma commande ». C2 : récapitulatif puis coordonnées, bouton fixe en bas. | Une colonne de commandes ; formulaires sur une colonne. |
| 768 à 1023 px (tablette) | Disposition du téléphone, contenu centré sur 600 px. | Commandes et plats sur deux colonnes. |
| 1024 px et plus (PC, maquette en 1512 px) | C1 : ardoise à gauche, encadré « Ma sélection » à droite avec le total et « Voir ma commande ». C2 : récapitulatif à gauche, coordonnées à droite. C3 et C4 centrés. | G2 : grille de commandes sur trois colonnes. G3 : plats sur deux colonnes. G4 et G5 : informations à gauche, allergènes et photo à droite. |

Règles communes :

- Contenu limité à 1200 px de large sur PC, centré.
- Marge de 62 px en haut des écrans téléphone, pour ne pas passer sous la Dynamic Island et la barre d'état.
- Texte courant à 18 px, jamais moins de 16 px, sur tous les formats.
- Zones cliquables d'au moins 44 × 44 px, y compris les boutons « – » et « + ».
- Aucun défilement horizontal à 320 px de large ; mise en page vérifiée à 360 px.

## 7. Charte graphique : « L'ardoise du snack »

Retours sur les versions précédentes : textes trop petits, couleurs trop sombres, rendu trop « IA », accessibilité RGAA à revoir. Cette direction reprend l'ardoise écrite à la main au-dessus du comptoir des snacks réunionnais.

### Idée

- **Le fond est clair**, comme le mur peint d'une case.
- **Le menu est écrit à la craie sur une ardoise** avec un cadre beige clair : titres à la craie, noms des plats et prix bien lisibles.
- **Un plat épuisé est barré à la craie**, avec « Épuisé aujourd'hui ! » écrit à côté, comme le fait le gérant.
- **La confirmation et le « À préparer » du gérant** sont aussi des ardoises.
- **Une petite photo par plat**, à côté du nom : le nom et le prix restent l'information principale.
- **Une barre d'état iPhone réaliste** (heure, réseau, Wi-Fi, batterie) en haut des écrans téléphone, à la place de l'ancienne frise décorative.

### Couleurs

| Élément | Couleur | Contraste |
| --- | --- | --- |
| Fond | Mur crème `#FAF6EC`, cartes blanches | – |
| Texte principal | Encre `#1E2421` | 14,6 : 1 sur crème |
| Texte secondaire | `#4B5550` | 7,2 : 1 sur crème |
| Ardoise | `#2E3A34`, cadre beige `#E6D5B3` | – |
| Craie blanche | `#F5F3EA` sur ardoise | 10,7 : 1 |
| Craie claire (descriptions) | `#D9D6CB` sur ardoise | 8,2 : 1 |
| Craie jaune (prix, numéro) | `#F4D35E` sur ardoise | 8,1 : 1 |
| Craie rose (« Épuisé ») | `#FF9C8A` sur ardoise, toujours avec le mot « Épuisé » | 5,9 : 1 |
| Bouton principal | Ardoise `#2E3A34`, texte blanc | 11,9 : 1 |
| Disponible | Vert `#1E6B4A` | 6,0 : 1 sur crème |
| Erreur | Rouge `#B42318`, toujours avec un texte | 6,1 : 1 sur crème |
| Bordures des champs | `#6F7A74` | 4,5 : 1 sur blanc |

### Typographie

| Usage | Police | Taille |
| --- | --- | --- |
| Titres et nom du client sur la confirmation | Caveat, gras (écriture à la craie) | 34 à 72 px |
| Noms des plats et prix | Atkinson Hyperlegible, gras, plus lisible pour les personnes dyslexiques | 22 px sur téléphone, 26 px sur PC |
| Texte courant, boutons, formulaires | Atkinson Hyperlegible, conçue pour les personnes malvoyantes | 18 px |
| Libellés, allergènes, heures | Atkinson Hyperlegible | 16 px minimum |
| Boutons | Atkinson Hyperlegible, gras | 18 px, bouton de 60 px de haut |

L'écriture manuscrite est réservée aux titres. Tout ce qui se lit en détail, y compris les noms des plats et les prix, est en Atkinson Hyperlegible.

### Dans Figma : variables, styles et composants

- **15 variables de couleur** dans la collection « Snack Ti-Payet » (Fond, Texte, Ardoise, Craie, État, Bordure), reliées à tous les écrans des deux pages. Changer une couleur dans les variables la change partout.
- **Styles de texte** nommés par usage et taille : « Craie/52 », « Texte gras/18 », « Texte/17 »…
- **Composants regroupés en variantes** : Bouton (Principal, Secondaire, Danger), Plat ardoise (Zéro, Choisi, Épuisé), Interrupteur (Disponible, Épuisé), Onglets (Commandes, Carte). Ils servent de base pour coder les composants de l'interface.

## 8. Accessibilité (RGAA 4.1.2)

Référence : [Référentiel général d'amélioration de l'accessibilité](https://accessibilite.numerique.gouv.fr/), version 4.1.2, 106 critères. Les critères ci-dessous sont ceux qui concernent cette application. Ils sont aussi affichés dans le cadre « Notes d'accessibilité » de la page Téléphone dans Figma.

| Critère RGAA | Application dans la maquette |
| --- | --- |
| 1.1 et 1.2 · Images | Texte alternatif pour chaque photo de plat, par exemple « Carri poulet en barquette, avec riz et grains » ; icônes de la barre d'état décoratives, ignorées par les lecteurs d'écran. |
| 3.1 · Information par la couleur | « Épuisé » et « Disponible » sont écrits en toutes lettres, le plat épuisé est barré, les erreurs sont expliquées en texte. |
| 3.2 · Contraste du texte | De 5,9 : 1 à 14,6 : 1 (voir la charte). |
| 3.3 · Contraste des composants | Bordures des champs à 4,5 : 1, boutons « – » et « + » contrastés sur l'ardoise. |
| 6.1 · Liens explicites | « Retour au menu », « Modifier ma commande », « Mentions légales », « Modifier » : chaque lien dit où il mène. |
| 7.5 · Messages de statut | Le changement de quantité, le total de la barre et le bandeau « Nouvelle commande » sont annoncés aux lecteurs d'écran. |
| 8.3 · Langue | Langue française déclarée. |
| 8.5 et 8.6 · Titre de page | Un titre précis par page, par exemple « Ma commande · Snack Ti-Payet ». |
| 9.1 · Titres | Un titre de niveau 1 par page (Menu du jour, Ma commande), puis des titres de niveau 2 (Vos coordonnées). |
| 10.4 · Zoom à 200 % | Texte lisible à 200 % sans perte d'information. |
| 10.7 · Focus visible | Contour de 3 px autour de l'élément sélectionné au clavier ; jaune craie sur l'ardoise. Exemples dans le cadre « États de focus clavier ». |
| 10.11 · Petit écran | Aucun défilement horizontal à 320 px de large. |
| 11.1 et 11.2 · Étiquettes | Nom, Prénom, Téléphone : étiquettes visibles et reliées à leur champ, jamais remplacées par un texte d'exemple. |
| 11.9 · Intitulé des boutons | Les boutons « – » et « + » sont annoncés « Retirer un carri poulet » et « Ajouter un carri poulet ». « Valider : commande prête », « Remise et payée » et « Non retirée » disent l'action. |
| 11.10 et 11.11 · Erreurs de saisie | Message en texte sous le champ concerné, avec un exemple de saisie correcte. |
| 11.13 · Remplissage automatique | Champs déclarés comme nom, prénom et téléphone. |
| 12.7 · Lien d'évitement | Lien « Aller au contenu » en premier dans la page. |
| 12.8 · Ordre de tabulation | Menu, quantités, puis barre du bas ; formulaire dans l'ordre Nom, Prénom, Téléphone, Confirmer. |
| 13.1 · Limite de temps | Aucune limite de temps pour commander ; la mise à jour automatique du gérant ne fait pas perdre la saisie. |
| 13.8 · Contenu en mouvement | Aucune animation ni clignotement ; le bandeau « Nouvelle commande » ne clignote pas. |

Toutes les zones cliquables font au moins 44 × 44 px.
