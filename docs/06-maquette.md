# Maquette : Snack Ti-Payet

## 1. Wireframes des écrans du MVP

[Wireframes papier : téléphone et PC](https://www.figma.com/design/Ac6C2EF7f0sGrpNbOsGhy4/Snack-Ti-Payet---Maquette-Ardoise?node-id=55-446)

## 2. Maquette Figma de chaque écran du MVP

- [Maquette téléphone (iPhone 18 Pro)](https://www.figma.com/design/Ac6C2EF7f0sGrpNbOsGhy4/Snack-Ti-Payet---Maquette-Ardoise?node-id=0-1)
- [Maquette PC (MacBook Pro 14")](https://www.figma.com/design/Ac6C2EF7f0sGrpNbOsGhy4/Snack-Ti-Payet---Maquette-Ardoise?node-id=20-977)

## 3. Prototype cliquable et schéma d'enchaînement

**Prototype :** dans Figma, ouvrir la page Téléphone ou PC, choisir le flux « Client · téléphone », « Gérant · téléphone », « Client · PC » ou « Gérant · PC », puis cliquer sur **▶ Présenter**.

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

    C1 -- "Espace gérant (bas de page)" --> G1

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
