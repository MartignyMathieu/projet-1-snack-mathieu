# Maquette : Snack Ti-Payet

## 1. Lien Figma

**Maquette et prototype cliquable :** [Snack Ti-Payet – Maquette V3](https://www.figma.com/design/l1SQgoyCKsEj1qVx5ybSY4)

Deux parcours se lancent depuis l'onglet Prototype : « Parcours client » et « Parcours gérant ». Les plats, prix, allergènes et noms de clients sont des exemples fictifs. Les cases « Photo » attendent les vraies photos du snack.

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
| **E1 · Menu du jour** | Nom du snack, ticket des horaires et du paiement, une étiquette par plat (photo, nom, prix, description, allergènes, bouton « + Ajouter »). Tampon « Épuisé » pour un plat épuisé. Lien vers les mentions légales. Bouton fixe « Voir ma commande ». | US01, US02, US03 |
| **E1b · Plat ajouté** | Le bouton du plat devient vert « ✓ Ajouté à la commande (1) » et la barre du bas se met à jour. | US04 |
| **E2 · Ma commande** | Ticket de commande : plats, quantités (– / +), total. Rappel « Paiement en espèces, au retrait ». | US04 |
| **E3 · Vos coordonnées** | Nom, prénom, téléphone avec exemple de saisie, phrase sur l'usage des données. | US05 |
| **E4 · Récapitulatif** | Ticket complet avant l'envoi : plats et total, coordonnées, retrait, liens « Modifier », bouton « Confirmer la commande ». | US04, US05, US06 |
| **E5 · Confirmation** | « Mèsi ! », grand numéro de commande à donner au comptoir, total à payer, heure de retrait. | US06 |
| **E6 · Commandes fermées** | Horaires de commande et prochaine ouverture. | US06 |
| **E7 · Mentions légales** | Éditeur, hébergeur, usage des données, droits des clients. | RG10 |
| **G1 · Connexion** | Identifiant, mot de passe, bouton « Se connecter ». | US07 |
| **G2 · Commandes du service** | Onglets, ticket « À préparer » avec le total par plat, puis les commandes avec heure, nom, téléphone et plats. | US10, US11 |
| **G3 · Ma carte** | Une ligne par plat avec interrupteur et libellé « Disponible » ou « Épuisé », lien « Modifier », bouton « + Ajouter un plat ». | US08, US09 |
| **G4 · Modifier un plat** | Photo, nom, description, prix, allergènes obligatoires, lien « Retirer ce plat de la carte ». | US08 |
| **G5 · Ajouter un plat** | Même formulaire, vide, avec des exemples de saisie. | US08 |

## 4. États et variantes

| Cadre Figma | Ce qu'il montre |
| --- | --- |
| État · E2 commande vide | Ticket vide, bouton « Continuer » désactivé |
| État · E3 numéro invalide | Champ en rouge et message « il manque 2 chiffres » avec un exemple |
| État · E4 plat épuisé entre-temps | Plat barré, message d'explication, confirmation bloquée |
| État · G2 aucune commande | Message avant l'ouverture des commandes |
| État · G2 nouvelle commande | Bandeau vert silencieux « Nouvelle · 10:15 », sans appel ni sonnerie |
| État · G4 allergènes manquants | Allergènes en rouge et message : le plat ne peut pas être enregistré |
| E1 et E5 · petit écran 360 px | Mise en page adaptée aux téléphones Android étroits |
| G2 · tablette 820 px | Deux colonnes : « À préparer » à gauche, commandes à droite |
| Icône d'application | Icône 180 px pour l'écran d'accueil du gérant |

## 5. Charte graphique : « Barquette et ticket » (version 3)

Retours après la démo : textes trop petits, couleurs trop sombres, rendu trop « IA », accessibilité RGAA à revoir. La nouvelle direction part de deux objets du quotidien d'un snack réunionnais : la barquette à emporter et le ticket de commande.

### Idée

- **Le fond est en papier kraft**, comme le sac ou le couvercle de la barquette.
- **Chaque plat est une étiquette** posée sur le kraft : nom en gros, prix en gros, petite photo.
- **La commande est un ticket de caisse** blanc, avec bords découpés en dents de scie, lignes en pointillés et chiffres alignés.
- **La confirmation affiche un grand numéro de commande** (« N° 27 »), comme le ticket qu'on garde pour récupérer sa barquette.
- **La frise de lambrequins** reste la seule touche décorative, en haut des écrans.

### Couleurs

| Élément | Couleur | Contraste |
| --- | --- | --- |
| Fond kraft | `#D9BF94` | – |
| Ticket et étiquettes | Blanc cassé `#FFFCF5` | – |
| Texte principal, bouton principal | Encre `#231A12` (texte blanc sur le bouton) | 16,7 : 1 sur ticket, 9,6 : 1 sur kraft |
| Texte secondaire | `#5E4B3A` sur ticket, `#4A3A2B` sur kraft | 8,1 : 1 et 6,1 : 1 |
| Étiquette « prix » et mise en avant | Jaune `#F2C14E`, texte encre | 10,2 : 1 |
| Disponible, confirmation | Vert `#0F6B4F` | 6,3 : 1 |
| Erreur, « Épuisé » en tampon | Rouge `#B42318`, toujours avec un texte | 6,4 : 1 |
| Pointillés et bordures des champs | `#8A7560` | 4,3 : 1 |

### Typographie

| Usage | Police | Taille |
| --- | --- | --- |
| Titres d'écran | Archivo Black | 36 à 40 px |
| Nom des plats | Archivo, gras | 24 px |
| Prix, quantités, total, numéro de commande | Space Mono, gras | 24 px ; 72 px pour le numéro de commande |
| Texte courant | Archivo | 18 px |
| Libellés, allergènes, heures | Archivo | 16 px minimum, jamais en dessous |
| Boutons | Archivo, gras | 18 px, bouton de 60 px de haut |

Plus aucune petite majuscule espacée, plus de dégradé ni de titre en italique.

### Photos

Les vraies photos des barquettes du snack, prises au téléphone sur le comptoir, remplacent les photos générées. Elles restent petites, dans l'étiquette du plat : c'est le nom et le prix qui priment.

## 6. Accessibilité (RGAA 4.1)

| Critère RGAA | Problème dans la version 1 | Correction |
| --- | --- | --- |
| 3.2 Contraste des textes | Textes de 11 px en couleur secondaire, difficiles à lire | Texte courant à 18 px, 16 px minimum, contrastes du tableau ci-dessus |
| 3.3 Contraste des composants | Bordure des champs à 1,4 : 1, interrupteur « Épuisé » peu visible | Bordure `#8A7560` à 4,3 : 1, interrupteur avec contour et libellé |
| 3.1 Information par la couleur | « Disponible / Épuisé » repose surtout sur la couleur | Libellé texte « Disponible » ou « Épuisé » à côté de chaque interrupteur, en plus de la photo en noir et blanc |
| 1.1 et 1.3 Images | Photos sans alternative | Texte alternatif pour chaque photo de plat, par exemple « Carri poulet servi avec riz et grains » ; photos décoratives ignorées |
| 11.1 et 11.2 Formulaires | Libellés en petites majuscules | Libellés visibles en minuscules, 16 px, reliés à leur champ |
| 11.10 et 11.11 Erreurs | – | Message d'erreur sous le champ, en texte, avec un exemple de saisie correcte |
| 10.7 Prise de focus | Non prévu | Contour de focus visible de 3 px sur les boutons, liens et champs |
| 10.4 Zoom | Non vérifié | Texte lisible à 200 % sans perte d'information |
| 8.3 Langue | – | Langue de la page déclarée en français |

Toutes les zones cliquables gardent au moins 44 × 44 px.
