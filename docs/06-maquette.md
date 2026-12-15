# Maquette : Snack Ti-Payet

## 1. Lien Figma

**Maquette et prototype cliquable :** [Snack Ti-Payet – Maquette Ardoise](https://www.figma.com/design/Ac6C2EF7f0sGrpNbOsGhy4)

Deux parcours se lancent depuis l'onglet Prototype : « Parcours client » et « Parcours gérant ». Les plats, prix, allergènes et noms de clients sont des exemples fictifs. Le menu n'a pas de photos : comme sur l'ardoise du snack, ce sont les noms et les prix qui priment.

## 2. Schéma d'enchaînement des écrans

```mermaid
flowchart TD
    QR(["Scan du QR code"]) --> E1

    subgraph client["Parcours client"]
        E1["E1 · Menu du jour"]
        E1b["E1b · Plat ajouté"]
        E2["E2 · Ma commande"]
        E3["E3 · Vos coordonnées"]
        E4["E4 · Récapitulatif"]
        E5["E5 · Confirmation"]
        E6["E6 · Commandes fermées"]
        E7["E7 · Mentions légales"]
        E1 -- "+ Ajouter" --> E1b
        E1 -- "Voir ma commande" --> E2
        E1b -- "Voir ma commande" --> E2
        E1 -- "Mentions légales" --> E7
        E7 -- "Menu" --> E1
        E2 -- "Continuer" --> E3
        E2 -- "Menu" --> E1
        E3 -- "Vérifier ma commande" --> E4
        E3 -- "Hors horaires" --> E6
        E4 -- "Confirmer la commande" --> E5
        E4 -- "Modifier les plats" --> E2
        E4 -- "Modifier les coordonnées" --> E3
        E5 -- "Retour au menu" --> E1
        E6 -- "Voir le menu" --> E1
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

## 3. Écrans du MVP

| Écran | Contenu | User stories |
| --- | --- | --- |
| **E1 · Menu du jour** | Tous les plats visibles sans faire défiler. Nom du snack, une ligne d'horaires, puis l'ardoise du menu : pour chaque plat, nom et prix à la craie, allergènes, bouton « + ». Un plat épuisé est barré avec « Épuisé aujourd'hui ». Lien vers les mentions légales. Bouton fixe « Voir ma commande ». | US01, US02, US03 |
| **E1b · Plat ajouté** | Le bouton « + » du plat affiche la quantité (« 1 ») en jaune craie et la barre du bas se met à jour. | US04 |
| **E2 · Ma commande** | Plats, quantités (– / +), total. Rappel « Paiement en espèces, au retrait ». | US04 |
| **E3 · Vos coordonnées** | Nom, prénom, téléphone avec exemple de saisie, phrase sur l'usage des données. | US05 |
| **E4 · Récapitulatif** | Récapitulatif complet avant l'envoi : plats et total, coordonnées, retrait, liens « Modifier », bouton « Confirmer la commande ». | US04, US05, US06 |
| **E5 · Confirmation** | Ardoise avec « Mèsi Sarah ! » et, en grand à la craie, le nom à donner au comptoir à donner au comptoir, total à payer, heure de retrait. | US06 |
| **E6 · Commandes fermées** | Ardoise des horaires de commande et prochaine ouverture. | US06 |
| **E7 · Mentions légales** | Éditeur, hébergeur, usage des données, droits des clients. | RG10 |
| **G1 · Connexion** | Identifiant, mot de passe, bouton « Se connecter ». | US07 |
| **G2 · Commandes du service** | Onglets, puis une carte par commande : heure, nom, plats, téléphone, total de la commande et bouton « Valider : commande prête ». Pas de total général. | US10, US11 |
| **G3 · Ma carte** | Une ligne par plat avec interrupteur et libellé « Disponible » ou « Épuisé », lien « Modifier », bouton « + Ajouter un plat ». | US08, US09 |
| **G4 · Modifier un plat** | Nom, description, prix, photo facultative, allergènes obligatoires, lien « Retirer ce plat de la carte ». | US08 |
| **G5 · Ajouter un plat** | Même formulaire, vide, avec des exemples de saisie. | US08 |

## 4. États et variantes

| Cadre Figma | Ce qu'il montre |
| --- | --- |
| État · E2 commande vide | Commande vide, bouton « Continuer » désactivé |
| État · E3 numéro invalide | Champ en rouge et message « il manque 2 chiffres » avec un exemple |
| État · E4 plat épuisé entre-temps | Plat barré, message d'explication, confirmation bloquée |
| État · G2 commande validée | La commande de Sarah Hoarau passe en vert « Prête : à remettre à Sarah Hoarau » |
| État · G2 aucune commande | Message avant l'ouverture des commandes |
| État · G2 nouvelle commande | Bandeau vert silencieux « Nouvelle commande · 10:15 », sans appel ni sonnerie |
| État · G4 allergènes manquants | Allergènes en rouge et message : le plat ne peut pas être enregistré |
| E1 et E5 · petit écran 360 px | Mise en page adaptée aux téléphones Android étroits |
| PC · Menu et commande (client) | Ardoise du menu à gauche, commande et coordonnées à droite sur la même page |
| PC · Commandes du service (gérant) | Grille de commandes sur trois colonnes, chacune avec son bouton « Valider » |
| Icône d'application | Icône 180 px pour l'écran d'accueil du gérant |

## 5. Responsive : téléphone et PC

La maquette est présentée sur deux formats : téléphone (390 px) et PC (1440 px). Le contenu et les couleurs ne changent pas, seule la disposition s'adapte.

| Largeur d'écran | Client | Gérant |
| --- | --- | --- |
| Moins de 768 px (téléphone) | Une seule colonne : menu, puis écrans successifs Ma commande → Vos coordonnées → Récapitulatif → Confirmation. Bouton « Voir ma commande » fixe en bas. | Une colonne de commandes, une sous l'autre. |
| 768 à 1023 px (tablette) | Même parcours que le téléphone, contenu centré sur 600 px de large. | Commandes sur deux colonnes. |
| 1024 px et plus (PC) | Deux colonnes sur la même page : ardoise du menu à gauche, commande et coordonnées à droite. Le récapitulatif et la confirmation s'affichent dans la colonne de droite. | Grille de commandes sur trois colonnes. |

Règles communes :

- Largeur de contenu limitée à 1200 px sur PC, centrée.
- Mêmes tailles de texte sur tous les formats : 18 px pour le texte courant, jamais moins de 16 px.
- Zones cliquables d'au moins 44 × 44 px, même sur PC.
- Vérification à 360 px de large pour les petits téléphones Android (cadres « petit écran 360 px » dans Figma).

## 6. Charte graphique : « L'ardoise du snack »

Retours sur les versions précédentes : textes trop petits, couleurs trop sombres, rendu trop « IA », accessibilité RGAA à revoir. Cette direction reprend l'ardoise écrite à la main au-dessus du comptoir des snacks réunionnais.

### Idée

- **Le fond est clair**, comme le mur peint d'une case.
- **Le menu est écrit à la craie sur une ardoise** encadrée de bois : noms des plats et prix en grosses lettres manuscrites.
- **Un plat épuisé est barré à la craie**, avec « Épuisé aujourd'hui ! » écrit à côté, comme le fait le gérant.
- **La confirmation et le « À préparer » du gérant** sont aussi des ardoises.
- **Pas de photos sur le menu** : c'est le nom et le prix qui priment, comme au comptoir.
- **La frise de lambrequins** reste la seule décoration, en haut des écrans.

### Couleurs

| Élément | Couleur | Contraste |
| --- | --- | --- |
| Fond | Mur crème `#FAF6EC`, cartes blanches | – |
| Texte principal | Encre `#1E2421` | 14,6 : 1 sur crème |
| Texte secondaire | `#4B5550` | 7,2 : 1 sur crème |
| Ardoise | `#2E3A34`, cadre bois `#8B5A2B` | – |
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
| Titres, noms des plats, prix, numéro de commande | Caveat, gras (écriture à la craie) | 30 à 56 px ; 96 px pour le numéro |
| Texte courant, boutons, formulaires | Atkinson Hyperlegible, conçue pour les personnes malvoyantes | 18 px |
| Libellés, allergènes, heures | Atkinson Hyperlegible | 16 px minimum |
| Boutons | Atkinson Hyperlegible, gras | 18 px, bouton de 60 px de haut |

L'écriture manuscrite est réservée aux textes courts et en grand. Tout ce qui se lit en détail reste en Atkinson Hyperlegible.

## 7. Accessibilité (RGAA 4.1)

| Critère RGAA | Problème dans la version 1 | Correction |
| --- | --- | --- |
| 3.2 Contraste des textes | Textes de 11 px en couleur secondaire, difficiles à lire | Texte courant à 18 px, 16 px minimum, contrastes du tableau ci-dessus |
| 3.3 Contraste des composants | Bordure des champs à 1,4 : 1, interrupteur « Épuisé » peu visible | Bordure `#6F7A74` à 4,5 : 1, interrupteur avec contour et libellé |
| 3.1 Information par la couleur | « Disponible / Épuisé » repose surtout sur la couleur | Libellé texte « Disponible » ou « Épuisé » à côté de chaque interrupteur ; plat barré avec le mot « Épuisé » sur l'ardoise |
| 1.1 et 1.3 Images | Photos sans alternative | Texte alternatif pour chaque photo de plat, par exemple « Carri poulet servi avec riz et grains » ; photos décoratives ignorées |
| 11.1 et 11.2 Formulaires | Libellés en petites majuscules | Libellés visibles en minuscules, 16 px, reliés à leur champ |
| 11.10 et 11.11 Erreurs | – | Message d'erreur sous le champ, en texte, avec un exemple de saisie correcte |
| 10.7 Prise de focus | Non prévu | Contour de focus visible de 3 px sur les boutons, liens et champs |
| 10.4 Zoom | Non vérifié | Texte lisible à 200 % sans perte d'information |
| 8.3 Langue | – | Langue de la page déclarée en français |

Toutes les zones cliquables gardent au moins 44 × 44 px.
