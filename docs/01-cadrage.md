# Projet 1 : commande en ligne pour un snack traiteur

## Demande du client (réunion 1)

- Snack traiteur, service du midi.
- Aujourd'hui, les clients appellent ou envoient un message pour commander. Cela prend trop de temps au traiteur.
- Souhait : une application de commande sur téléphone, ouverte par QR code. Le client voit les repas en photo et commande ; le traiteur reçoit la commande directement sur son téléphone.
- Le snack veut garder la main pour modifier lui-même les fiches repas.
- Pas de budget pour un abonnement.

## QQOQCCP

| Question | Réponse du client |
| --- | --- |
| **Qui ?** | Les clients du snack commandent. Le traiteur reçoit les commandes et modifie les fiches repas. |
| **Quoi ?** | Afficher les repas en photo, passer commande, recevoir la commande sur téléphone, modifier les fiches. |
| **Où ?** | Sur téléphone, accès par QR code. |
| **Quand ?** | Pour le service de 12 h. |
| **Comment ?** | Aujourd'hui par appel ou message. |
| **Combien ?** | Pas de budget pour un abonnement. |
| **Pourquoi ?** | Gagner le temps passé au téléphone. |

À noter : « pas d'abonnement » ne veut pas dire « zéro coût ». Il reste un nom de domaine, d'éventuelles limites d'un hébergement gratuit et des frais par transaction si le paiement se fait en ligne.

## SWOT

| | Positif | Négatif |
| --- | --- | --- |
| **Interne** | **Forces** : besoin clair et limité ; un seul service par jour ; clientèle déjà habituée à commander à distance ; client motivé. | **Faiblesses** : aucun budget récurrent ; peu de temps pour gérer un outil ; un seul téléphone pour recevoir les commandes pendant le rush ; aisance technique du traiteur inconnue. |
| **Externe** | **Opportunités** : clients habitués aux QR codes et à la commande en ligne ; historique des commandes pour prévoir les quantités et limiter le gaspillage ; application web sans passer par les stores. | **Menaces** : plateformes de livraison concurrentes ; obligation d'informer sur les 14 allergènes, y compris en vente à distance ; RGPD pour les noms et numéros des clients ; frais et sécurité du paiement en ligne ; commandes fantômes ; panne réseau pendant le service. |

Points légaux à vérifier avant de développer : affichage des allergènes, mentions légales, information des clients sur leurs données.
