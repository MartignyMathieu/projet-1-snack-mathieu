# Maquette : Snack Ti-Payet

## 1. Lien Figma

**Maquette et prototype cliquable :** [Snack Ti-Payet – Maquette MVP](https://www.figma.com/design/r9oPIWnhIgVAdGJdIqhkbY)

Deux parcours se lancent en mode Présentation : « Parcours client » et « Parcours gérant ». Les plats, prix, allergènes et noms de clients de la maquette sont des exemples fictifs.

## 2. Schéma d'enchaînement des écrans

```mermaid
flowchart TD
    QR(["Scan du QR code"]) --> E1

    subgraph client["Parcours client"]
        E1["E1 · Carte du jour"]
        E2["E2 · Ma commande"]
        E3["E3 · Vos coordonnées"]
        E4["E4 · Récapitulatif"]
        E5["E5 · Confirmation"]
        E6["E6 · Commandes fermées"]
        E1 -- "Voir ma commande" --> E2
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
        G4["G4 · Fiche repas"]
        G1 -- "Se connecter" --> G2
        G2 -- "Onglet Carte" --> G3
        G3 -- "Onglet Commandes" --> G2
        G3 -- "Ajouter ou modifier" --> G4
        G4 -- "Enregistrer" --> G3
    end
```

## 3. Écrans du MVP

| Écran | Contenu | User stories |
| --- | --- | --- |
| **E1 · Carte du jour** | Photo d'ambiance, horaires de commande, menu du jour : pour chaque plat, photo, nom, description, allergènes, prix et bouton « + Ajouter ». Photo en noir et blanc et mention « Épuisé » pour un plat épuisé. Bouton fixe « Voir ma commande » en bas. | US01, US02, US03 |
| **E2 · Ma commande** | Plats choisis avec miniature et quantité (– / +), total, rappel « Paiement en espèces, au retrait », bouton « Continuer ». | US04 |
| **E3 · Vos coordonnées** | Champs nom, prénom, téléphone, phrase sur l'usage des données, bouton « Vérifier ma commande ». | US05 |
| **E4 · Récapitulatif** | Dernière étape avant l'envoi : plats et total, coordonnées, retrait (quand, où, paiement), liens « Modifier », bouton « Confirmer la commande ». | US04, US05, US06 |
| **E5 · Confirmation** | « Mèsi ! », commande enregistrée, récapitulatif, total à payer en espèces, heure de retrait. | US06 |
| **E6 · Commandes fermées** | Message avec l'heure de réouverture des commandes, bouton « Voir le menu ». | US06 |
| **G1 · Connexion** | Identifiant, mot de passe, bouton « Se connecter ». | US07 |
| **G2 · Commandes du service** | Onglets « Commandes » et « Carte ». Liste des commandes, de la plus ancienne à la plus récente : heure, nom, prénom, téléphone, barquettes, total. | US10 |
| **G3 · Ma carte** | Liste des fiches avec interrupteur « Disponible / Épuisé », bouton « Ajouter une barquette ». | US08, US09 |
| **G4 · Fiche repas** | Photo, nom, description, prix, cases des allergènes, boutons « Enregistrer » et « Retirer de la carte ». | US08 |

## 4. États à prévoir dans Figma

| Écran | États |
| --- | --- |
| E1 | Carte normale, barquette épuisée, toutes les barquettes épuisées |
| E2 | Commande vide |
| E3 | Champ manquant, numéro de téléphone invalide |
| E4 | Plat devenu épuisé entre-temps : la commande ne peut pas être confirmée |
| G2 | Aucune commande pour ce service |
| G4 | Fiche refusée : allergènes non renseignés |

## 5. Charte graphique (version 2, après la démo)

Retours du formateur : accessibilité RGAA à revoir, couleurs trop sombres, rendu trop « généré par IA ». La charte passe sur un fond clair. L'univers réunionnais reste, mais par des touches réelles plutôt que des effets.

| Élément | Choix | Contraste |
| --- | --- | --- |
| Fond | Crème `#FBF6EE`, cartes blanches `#FFFFFF` | – |
| Texte principal | Brun `#2B1D14` | 15,2 : 1 sur crème |
| Texte secondaire | Brun clair `#6B5646` | 6,4 : 1 sur crème |
| Bouton principal | Rouille volcanique `#9A3412`, texte blanc | 7,3 : 1 |
| Prix et liens | Rouille `#9A3412` | 6,8 : 1 sur crème |
| Disponible, confirmation | Lagon `#0F766E` | 5,5 : 1 sur blanc |
| Erreur | Rouge `#B42318`, toujours avec un texte | 6,6 : 1 sur blanc |
| Bordure des champs | `#8C7A6B` | 4,1 : 1 sur blanc |
| Curcuma `#E8A33D` | Décor seulement (frise, fonds de pastilles avec texte brun), jamais pour du texte | 2 : 1, insuffisant pour du texte |
| Polices | Fraunces pour les titres, Manrope pour les textes : 16 px pour le texte courant, 14 px minimum | – |
| Format | Téléphone 390 × 844 px, vérifié aussi à 360 px | – |

Pour un rendu moins « IA » :

- Utiliser les vraies photos des barquettes du snack, prises au téléphone sur le comptoir, à la place des photos générées.
- Reprendre le vrai nom, le logo ou l'enseigne du snack, et les vrais textes du gérant.
- Retirer les effets décoratifs : dégradé sur la photo d'accueil, petites majuscules espacées, titres en italique.
- Garder une seule touche réunionnaise discrète : la frise de lambrequins.

## 6. Accessibilité (RGAA 4.1)

| Critère RGAA | Problème dans la version 1 | Correction |
| --- | --- | --- |
| 3.2 Contraste des textes | Textes de 11 px en couleur secondaire, difficiles à lire | Texte courant à 16 px, 14 px minimum, contrastes du tableau ci-dessus |
| 3.3 Contraste des composants | Bordure des champs à 1,4 : 1, interrupteur « Épuisé » peu visible | Bordure `#8C7A6B` à 4,1 : 1, interrupteur avec contour et libellé |
| 3.1 Information par la couleur | « Disponible / Épuisé » repose surtout sur la couleur | Libellé texte « Disponible » ou « Épuisé » à côté de chaque interrupteur, en plus de la photo en noir et blanc |
| 1.1 et 1.3 Images | Photos sans alternative | Texte alternatif pour chaque photo de plat, par exemple « Carri poulet servi avec riz et grains » ; photos décoratives ignorées |
| 11.1 et 11.2 Formulaires | Libellés en petites majuscules | Libellés visibles en minuscules, 15 px, reliés à leur champ |
| 11.10 et 11.11 Erreurs | – | Message d'erreur sous le champ, en texte, avec un exemple de saisie correcte |
| 10.7 Prise de focus | Non prévu | Contour de focus visible de 3 px sur les boutons, liens et champs |
| 10.4 Zoom | Non vérifié | Texte lisible à 200 % sans perte d'information |
| 8.3 Langue | – | Langue de la page déclarée en français |

Toutes les zones cliquables gardent au moins 44 × 44 px.
