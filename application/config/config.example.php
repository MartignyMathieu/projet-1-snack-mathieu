<?php
// Copier ce fichier en config.php et remplir les valeurs.
// config.php n'est jamais envoyé sur GitHub (voir .gitignore).

return [
    // Connexion à la base de données
    // En local (WampServer) : hôte localhost, utilisateur root, mot de passe vide.
    // Sur InfinityFree : voir « MySQL Databases » dans l'espace client.
    'db' => [
        'dsn'      => 'mysql:host=localhost;dbname=snack_ti_payet;charset=utf8mb4',
        'user'     => 'root',
        'password' => '',
    ],

    // Créneaux de commande (RG01) et heure de retrait (RG09)
    'services' => [
        'midi' => ['debut' => '09:00', 'fin' => '11:30', 'retrait' => '12h'],
        'soir' => ['debut' => '16:00', 'fin' => '18:30', 'retrait' => '16h'],
    ],

    // Coordonnées des clients effacées après ce nombre de jours (RG10)
    'conservation_jours' => 30,

    // Mettre à true seulement pour tester en dehors des créneaux
    'commandes_toujours_ouvertes' => false,

    // Mentions légales : à compléter avec le gérant
    'editeur' => [
        'nom'     => 'Snack Ti-Payet',
        'adresse' => 'Adresse à compléter',
        'siret'   => 'SIRET à compléter',
        'telephone' => 'Téléphone à compléter',
    ],
];
