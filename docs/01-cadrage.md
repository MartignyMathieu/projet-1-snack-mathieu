# Projet 1 : commande en ligne pour un snack traiteur

## Demande du client (réunion 1)

- Snack traiteur, service du midi.
- Aujourd'hui, les clients appellent ou envoient un message pour commander. Cela prend trop de temps au traiteur.
- Souhait : une application de commande sur téléphone, ouverte par QR code. Le client voit les repas en photo et commande ; le traiteur reçoit la commande directement sur son téléphone.
- Le snack veut garder la main pour modifier lui-même les fiches repas.
- Pas de budget pour un abonnement.

## QQOQCCP

| Question | Ce que l'on sait | Ce qu'il reste à demander |
| --- | --- | --- |
| **Qui ?** | Les clients du snack commandent. Le traiteur reçoit les commandes et modifie les fiches repas. | Combien de personnes travaillent au snack ? Qui prépare, qui encaisse, qui décide ? |
| **Quoi ?** | Afficher les repas en photo, passer commande, recevoir la commande sur téléphone, modifier les fiches. | Paiement en ligne ou non ? Retrait ou livraison ? Options, suppléments, plat épuisé ? |
| **Où ?** | Sur téléphone, accès par QR code. | Où sera affiché le QR code ? Commande sur place ou à distance ? Zone de livraison ? |
| **Quand ?** | Pour le service de 12 h. | Heure d'ouverture et heure limite des commandes ? Jours d'ouverture ? Date de mise en service souhaitée ? |
| **Comment ?** | Aujourd'hui par appel ou message. | Comment la commande est-elle notée ? Par quel canal (SMS, WhatsApp) ? Comment le menu est-il fixé ? |
| **Combien ?** | Pas de budget pour un abonnement. | Combien de commandes par service, de plats à la carte ? Un budget de lancement est-il possible ? |
| **Pourquoi ?** | Gagner le temps passé au téléphone. | Combien de temps perdu par jour ? Y a-t-il des erreurs de commande ? Veut-il aussi plus de clients ? |

Une case de la colonne de droite = une question pour la réunion 2.

À noter : « pas d'abonnement » ne veut pas dire « zéro coût ». Il reste un nom de domaine, d'éventuelles limites d'un hébergement gratuit et des frais par transaction si le paiement se fait en ligne.

## SWOT

| | Positif | Négatif |
| --- | --- | --- |
| **Interne** | **Forces** : besoin clair et limité ; un seul service par jour ; clientèle déjà habituée à commander à distance ; client motivé. | **Faiblesses** : aucun budget récurrent ; peu de temps pour gérer un outil ; un seul téléphone pour recevoir les commandes pendant le rush ; aisance technique du traiteur inconnue. |
| **Externe** | **Opportunités** : clients habitués aux QR codes et à la commande en ligne ; historique des commandes pour prévoir les quantités et limiter le gaspillage ; application web sans passer par les stores. | **Menaces** : plateformes de livraison concurrentes ; obligation d'informer sur les 14 allergènes, y compris en vente à distance ; RGPD pour les noms et numéros des clients ; frais et sécurité du paiement en ligne ; commandes fantômes ; panne réseau pendant le service. |

Points légaux à vérifier avant de développer : affichage des allergènes, mentions légales, information des clients sur leurs données.
