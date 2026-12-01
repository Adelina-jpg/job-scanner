<?php
/*
 * Vorlage für die Konfiguration.
 * Auf dem Server als api/config.php kopieren und ausfüllen.
 * api/config.php steht in .gitignore und kommt nie ins Repo.
 */
return [
    'db' => [
        'host' => 'localhost',
        'name' => 'jobscanner',
        'user' => 'jobscanner',
        'pass' => 'HIER-PASSWORT',
    ],
    // Passwort für den Besitzer-Modus (login.php). Als Hash speichern:
    // php -r "echo password_hash('meinpasswort', PASSWORD_DEFAULT);"
    'admin_hash' => '',
    // Wie oft Besucher den Scanner starten dürfen (Sekunden)
    'scan_cooldown' => 600,
];
