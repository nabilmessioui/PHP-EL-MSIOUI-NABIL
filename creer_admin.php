<?php
// À lancer une fois dans le terminal : php creer_admin.php login motdepasse
if (PHP_SAPI !== 'cli' || $argc !== 3) exit("Usage : php creer_admin.php login motdepasse\n");
require 'config/database.php';
$pdo->prepare('INSERT INTO utilisateurs (login, mot_de_passe) VALUES (?, ?)')
    ->execute([$argv[1], password_hash($argv[2], PASSWORD_DEFAULT)]);
echo "Administrateur créé.\n";
