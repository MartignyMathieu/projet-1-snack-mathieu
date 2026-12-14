# Compte rendu : réunion client 2

**Projet :** application de commande pour Snack-ti-payet
**Date :** 14 décembre 2026
**Participants :** le gérant de Snack-ti-payet (client)

## Ce que le client a dit

### Le snack aujourd'hui

- Ouvert de 12 h à 14 h, puis de 16 h à 21 h, où il vend les invendus.
- Environ 200 repas par jour au total.
- 3 carris dans la semaine, 4 le vendredi avec un carri poisson. Les plats changent peu.
- Le gérant travaille seul et veut le rester.
- L'application est accessible par QR code.

### Le problème

- Il ne veut plus recevoir d'appels pour les commandes.

### Ce que l'application doit faire

- Pour chaque barquette : nom, photo, prix, courte description et allergènes.
- Le gérant modifie lui-même les fiches.
- Le gérant indique lui-même quand une barquette n'est plus en stock.
- À chaque commande, il voit le nom, le prénom et le numéro de téléphone du client.
- Commandes ouvertes de 9 h à 11 h 30 pour le midi, et de 16 h à 19 h pour le soir.
- Les clients commandent en scannant un QR code. Il pourra aussi être partagé sur Facebook et Instagram. Le gérant ne sait pas encore où le placer dans le snack.

### Contraintes

- Paiement uniquement en espèces, au retrait de la barquette. Pas de paiement en ligne.
- Budget : 400 € en une seule fois, si possible sans frais d'hébergement. C'est un outil pour lui, pas un site vitrine.
- Mise en service le plus vite possible.

## Décisions prises

- Pas de paiement en ligne : le client paie en espèces au snack.
- Le gérant gère seul les fiches repas et les ruptures de stock.
- Les clients accèdent à l'application par un QR code.

## Points à éclaircir

- **Emplacement du QR code :** où le placer (comptoir, vitrine, barquettes, réseaux sociaux) ?
- **Mise en ligne :** les clients scannent le QR code depuis leur téléphone, donc l'application doit être accessible sur Internet. Il faut une solution gratuite, sans abonnement ni nom de domaine payant.
- **Notifications :** les appels disparaissent, mais comment veut-il être prévenu d'une nouvelle commande (notification, son, simple liste à consulter) ?
- **Créneau du soir :** de 16 h à 21 h, vend-il seulement les invendus du midi, ou aussi des plats commandés ?
- **Commandes non retirées :** sans paiement à l'avance, que fait-il d'une barquette commandée mais jamais récupérée ?
- **Données des clients :** nom, prénom et téléphone sont des données personnelles (RGPD). Il faudra informer les clients et prévoir une durée de conservation.
- **Allergènes :** l'information est une obligation légale, à afficher pour chaque plat.

## Tableau des actions

| Acteur | Action | Échéance | Moyen |
| --- | --- | --- | --- |
| Vous | Envoyer le compte rendu au client | Sous 24 h | E-mail |
| Client | Valider ou corriger le compte rendu | Avant la séquence 3 | Réponse à l'e-mail |
| Client | Envoyer la liste des barquettes avec leurs allergènes | Avant la séquence 3 | E-mail |
| Vous | Proposer le périmètre du MVP | Réunion de validation | Présentation au client |
