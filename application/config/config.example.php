<?php
// Modèle de configuration : copier ce fichier en config.php et le compléter.
// config.php contient le mot de passe de la base : il n'est jamais publié sur GitHub (voir .gitignore).

return [
    // Connexion à la base de données MySQL (voir « MySQL Databases » dans l'espace InfinityFree)
    'db' => [
        'dsn'      => 'mysql:host=sqlXXX.infinityfree.com;dbname=NOM_DE_LA_BASE;charset=utf8mb4',
        'user'     => 'UTILISATEUR',
        'password' => 'MOT_DE_PASSE',
    ],

    // Créneaux de commande (RG01) et heure de retrait (RG09)
    'services' => [
        'midi' => ['debut' => '09:00', 'fin' => '11:30', 'retrait' => '12h'],
        'soir' => ['debut' => '16:00', 'fin' => '18:30', 'retrait' => '16h'],
    ],

    // RG10 et RGPD : coordonnées des clients effacées après ce nombre de jours
    'conservation_jours' => 30,

    // Commandes ouvertes à toute heure (le gérant peut aussi l'activer depuis « Ma carte »)
    'commandes_toujours_ouvertes' => false,

    // Mentions légales : à compléter avec le gérant
    'editeur' => [
        'nom'       => 'Snack Ti-Payet',
        'adresse'   => 'Adresse à compléter',
        'siret'     => 'SIRET à compléter',
        'telephone' => 'Téléphone à compléter',
    ],
];
