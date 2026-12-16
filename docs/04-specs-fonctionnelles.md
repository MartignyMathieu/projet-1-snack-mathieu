# Spécifications fonctionnelles : Snack Ti-Payet

## 1. Diagramme de cas d'utilisation

```mermaid
flowchart LR
    client["🧍 Client"]
    gerant["🧍 Gérant"]

    subgraph app["Application de commande Snack Ti-Payet"]
        direction TB
        UC1(["Consulter la carte"])
        UC2(["Passer une commande"])
        UC3(["Saisir ses coordonnées"])
        UC4(["Recevoir une confirmation"])
        UC5(["Se connecter"])
        UC6(["Gérer les fiches repas"])
        UC7(["Gérer le stock"])
        UC8(["Consulter les commandes"])
        UC9(["Marquer une commande retirée"])
        UC10(["Marquer une commande non retirée"])
    end

    client --- UC1
    client --- UC2
    UC2 -.->|«include»| UC3
    UC2 -.->|«include»| UC4

    gerant --- UC6
    gerant --- UC7
    gerant --- UC8
    UC6 -.->|«include»| UC5
    UC7 -.->|«include»| UC5
    UC8 -.->|«include»| UC5
    UC9 -.->|«extend»| UC8
    UC10 -.->|«extend»| UC8
```

Le cadre est l'application. Les acteurs restent dehors. «include» désigne une étape obligatoire et «extend» une étape optionnelle.

## 2. Des cas d'utilisation aux user stories

| Cas d'utilisation | User stories |
| --- | --- |
| **Consulter la carte** | US01 : En tant que client, je veux voir les barquettes du jour avec photo, nom, prix et description afin de choisir mon repas. |
| | US02 : En tant que client, je veux voir les allergènes de chaque barquette afin de manger sans risque. |
| | US03 : En tant que client, je veux voir qu'une barquette est épuisée afin de ne pas la commander pour rien. |
| **Passer une commande** | US04 : En tant que client, je veux ajouter une ou plusieurs barquettes à ma commande afin de commander pour moi ou pour d'autres. |
| | US05 : En tant que client, je veux laisser mon nom, mon prénom et mon téléphone afin que le gérant sache à qui remettre la commande. |
| | US06 : En tant que client, je veux recevoir une confirmation à l'écran afin d'être sûr que ma commande est prise. |
| **Se connecter** | US07 : En tant que gérant, je veux accéder à un espace protégé afin d'être le seul à modifier la carte et voir les commandes. |
| **Gérer les fiches repas** | US08 : En tant que gérant, je veux ajouter, modifier ou retirer une fiche repas afin de garder ma carte à jour sans aide. |
| **Gérer le stock** | US09 : En tant que gérant, je veux marquer une barquette comme épuisée d'un geste afin de ne plus recevoir de commande dessus. |
| **Consulter les commandes** | US10 : En tant que gérant, je veux voir la liste des commandes du service avec les coordonnées des clients afin de les préparer sans décrocher le téléphone. |
| | US11 : En tant que gérant, je veux valider une commande quand elle est préparée afin de savoir lesquelles sont prêtes à remettre. |
| **Marquer une commande retirée** | US12 : En tant que gérant, je veux marquer une commande prête comme remise et payée afin de savoir ce qui reste à remettre. |
| **Marquer une commande non retirée** | US13 : En tant que gérant, je veux marquer une commande comme non retirée afin de garder une trace des commandes abandonnées. |

## 3. Critères d'acceptation

**US01 : voir la carte**
```
Étant donné 3 barquettes publiées
Quand le client scanne le QR code
Alors il voit les 3 barquettes avec photo, nom, prix et description
```

**US02 : voir les allergènes**
```
Étant donné une barquette qui contient du poisson
Quand le client consulte sa fiche
Alors l'allergène « poisson » est affiché
```

**US03 : barquette épuisée**
```
Étant donné une barquette marquée épuisée
Quand le client consulte la carte
Alors elle est affichée « Épuisé » et ne peut pas être ajoutée à la commande
```

**US04 : composer sa commande**
```
Étant donné une carte avec des barquettes disponibles
Quand le client ajoute 2 carris poulet et 1 carri poisson
Alors sa commande affiche 3 barquettes et le prix total
```

**US05 : laisser ses coordonnées**
```
Étant donné une commande avec au moins une barquette
Quand le client valide sans saisir son numéro de téléphone
Alors la commande est refusée et le champ manquant est signalé
```

**US06 : confirmation**
```
Étant donné une commande complète, passée à 10 h
Quand le client la valide
Alors il voit un récapitulatif : barquettes, total à payer en espèces, heure de retrait
```
```
Étant donné qu'il est 11 h 45
Quand le client essaie de commander pour le midi
Alors un message indique que les commandes sont fermées et l'heure de réouverture
```

**US07 : espace protégé**
```
Étant donné un visiteur qui n'est pas le gérant
Quand il ouvre l'adresse de l'espace gérant
Alors il doit se connecter et ne voit aucune commande
```

**US08 : gérer les fiches**
```
Étant donné le gérant connecté
Quand il change le prix du carri poulet de 8 € à 8,50 €
Alors la carte affiche 8,50 € pour les nouvelles commandes
```
```
Étant donné une fiche sans allergènes renseignés
Quand le gérant essaie de la publier
Alors la publication est refusée
```
```
Étant donné le formulaire d'un plat
Quand le gérant ouvre la partie « Allergènes »
Alors les 14 allergènes réglementaires et « Aucun allergène » sont proposés en cases à cocher
```

**US09 : marquer épuisé**
```
Étant donné le carri poisson disponible
Quand le gérant le marque épuisé
Alors il apparaît « Épuisé » sur la carte des clients dès le rechargement de la page
```

**US10 : liste des commandes**
```
Étant donné 5 commandes passées pour le midi
Quand le gérant ouvre la liste
Alors il voit les 5 commandes, de la plus ancienne à la plus récente, avec nom, prénom, téléphone et barquettes
```

**US11 : valider une commande préparée**
```
Étant donné la commande de Lucas Técher en attente
Quand le gérant touche « Valider : commande prête »
Alors la commande passe en « Prête : à remettre à Lucas Técher »
```

**US12 : commande remise et payée**
```
Étant donné la commande de Jean-Luc Payet dans « Prêtes à remettre »
Quand le gérant touche « Remise et payée »
Alors elle quitte la liste et passe au statut « retirée »
```

**US13 : commande non retirée**
```
Étant donné une commande prête que le client n'est pas venu chercher
Quand le gérant touche « Non retirée »
Alors elle quitte la liste et passe au statut « non retirée »
```

## 4. Backlog

| ID | User story | Priorité |
| --- | --- | --- |
| US01 | Voir la carte | Must |
| US02 | Voir les allergènes | Must |
| US03 | Voir qu'une barquette est épuisée | Must |
| US04 | Composer sa commande | Must |
| US05 | Laisser ses coordonnées | Must |
| US06 | Recevoir une confirmation | Must |
| US07 | Espace gérant protégé | Must |
| US08 | Gérer les fiches repas | Must |
| US09 | Marquer une barquette épuisée | Must |
| US10 | Voir la liste des commandes | Must |
| US11 | Valider une commande préparée | Must |
| US12 | Marquer une commande remise et payée | Must |
| US13 | Marquer une commande non retirée | Must |
| Aucune | Paiement en ligne | Won't : paiement en espèces uniquement |

## 5. Story map

Les étapes du parcours se lisent de gauche à droite. Sous chaque étape, les user stories sont rangées de la plus importante à la moins importante.

```
DÉCOUVRIR             CHOISIR               COMMANDER             PRÉPARER              REMETTRE
(client)              (client)              (client)              (gérant)              (gérant)
────────────────────────────────────────────────────────────────────────────────────────────────────

MVP

US01 Voir la carte    US02 Allergènes       US04 Composer         US07 Connexion
                      US03 Épuisé           US05 Coordonnées      US08 Fiches repas
                                            US06 Confirmation     US09 Stock
                                                                  US10 Liste
                                                                  US11 Valider          US12 Remise
                                                                                        US13 Non retirée

------------------------------------- ✂ ligne de coupe du MVP --------------------------------------

VERSION 2

(aucune story pour le moment)
```

**Au-dessus de la ligne de coupe : le MVP.** Le client commande sans appeler. Le gérant reçoit les commandes, valide chacune quand elle est prête, la marque remise et payée ou non retirée, et gère seul sa carte et son stock.

**En dessous : la version 2.** Utile, mais l'application fonctionne sans. Au début, le gérant remet la barquette et encaisse sans passer par l'application.

## 6. Règles de gestion

| ID | Règle |
| --- | --- |
| RG01 | Les commandes du midi sont acceptées de 9 h à 11 h 30, celles du soir de 16 h à 18 h 30. En dehors de ces horaires, la carte reste visible mais la commande est impossible. |
| RG02 | Une barquette marquée épuisée ne peut pas être commandée. |
| RG03 | Nom, prénom et numéro de téléphone sont obligatoires pour valider une commande. Le numéro compte 10 chiffres. |
| RG04 | Une commande contient au moins une barquette. |
| RG05 | Une fiche repas ne peut être publiée sans nom, prix et allergènes. La photo est facultative. Une fiche sans allergène porte la mention « aucun allergène ». |
| RG06 | Le prix est affiché en euros, toutes taxes comprises. Le total de la commande est la somme des barquettes. |
| RG07 | Le paiement se fait uniquement en espèces, au retrait au snack. |
| RG08 | Seul le gérant, connecté, accède aux commandes et à la gestion de la carte. |
| RG09 | Une commande se retire pendant le service qui suit : de 12 h à 14 h pour le midi, à partir de 16 h pour le soir. |
| RG10 | Les coordonnées des clients ne servent qu'à la commande et sont supprimées après un délai fixé avec le gérant. |
| RG11 | Un changement de prix ne modifie pas les commandes déjà passées. |
| RG12 | Au comptoir, le client donne son nom et son prénom pour retirer sa commande. Il n'y a pas de numéro de commande. |
| RG13 | Le gérant voit le total de chaque commande, pas de total général du service. |
| RG14 | Une commande passe par les statuts « en attente », puis « prête », puis « retirée » ou « non retirée ». *(Le délai avant de marquer une commande « non retirée » est à valider avec le gérant, par exemple 30 minutes après la fin du service.)* |
| RG15 | La liste des allergènes est fixe : ce sont les 14 allergènes réglementaires (règlement européen INCO n° 1169/2011) : gluten, crustacés, œufs, poisson, arachides, soja, lait, fruits à coque, céleri, moutarde, sésame, sulfites, lupin, mollusques. Le gérant coche ceux du plat, ou « Aucun allergène ». Il n'a pas besoin d'en créer de nouveaux. |
