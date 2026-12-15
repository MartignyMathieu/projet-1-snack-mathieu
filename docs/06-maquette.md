# Maquette : Snack-ti-payet

## 1. Lien Figma

**Maquette et prototype cliquable :** [Snack-ti-payet – Maquette MVP](https://www.figma.com/design/r9oPIWnhIgVAdGJdIqhkbY)

Deux parcours se lancent en mode Présentation : « Parcours client » et « Parcours gérant ». Les plats, prix, allergènes et noms de clients de la maquette sont des exemples fictifs.

## 2. Schéma d'enchaînement des écrans

```mermaid
flowchart TD
    QR(["Scan du QR code"]) --> E1

    subgraph client["Parcours client"]
        E1["E1 · Carte du jour"]
        E2["E2 · Ma commande"]
        E3["E3 · Mes coordonnées"]
        E4["E4 · Confirmation"]
        E5["E5 · Commandes fermées"]
        E1 -- "Ajouter des barquettes" --> E2
        E2 -- "Continuer" --> E3
        E2 -- "Modifier" --> E1
        E3 -- "Valider la commande" --> E4
        E3 -- "Hors horaires" --> E5
        E4 -- "Retour à la carte" --> E1
        E5 -- "Retour à la carte" --> E1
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
| **E1 · Carte du jour** | Nom du snack, horaires de commande, une carte par barquette : photo, nom, prix, description, allergènes, bouton « + ». Mention « Épuisé » à la place du bouton. Barre « Voir ma commande (3) – 24 € » en bas. | US01, US02, US03 |
| **E2 · Ma commande** | Liste des barquettes choisies avec quantité (– / +), total, rappel « Paiement en espèces au retrait », bouton « Continuer ». | US04 |
| **E3 · Mes coordonnées** | Champs nom, prénom, téléphone, phrase sur l'usage des données, bouton « Valider la commande ». | US05 |
| **E4 · Confirmation** | Message « Commande enregistrée », récapitulatif, total à payer en espèces, heure de retrait. | US06 |
| **E5 · Commandes fermées** | Message avec l'heure de réouverture des commandes. La carte reste consultable. | US06 |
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
| G2 | Aucune commande pour ce service |
| G4 | Fiche refusée : allergènes non renseignés |

## 5. Charte proposée

| Élément | Choix |
| --- | --- |
| Couleur principale | Orange curcuma `#C2410C`, pour les boutons d'action |
| Couleur secondaire | Vert feuille `#166534`, pour « Disponible » et les confirmations |
| Erreur | Rouge `#B91C1C`, toujours accompagné d'un texte |
| Fond et texte | Fond crème `#FFF8F0`, texte `#1F2937` |
| Police | Une police lisible sans empattement, par exemple Inter : 16 px minimum pour le texte |
| Boutons | Au moins 44 px de haut, coins arrondis de 12 px |
| Format | Téléphone, 390 × 844 px |

Le logo et les vraies photos des barquettes restent à fournir par le client. En attendant, la maquette utilise des images de remplacement.
