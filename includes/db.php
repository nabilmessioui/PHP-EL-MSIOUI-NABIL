<?php
// Connexion MySQL (XAMPP : user root, mot de passe vide)
$pdo = new PDO("mysql:host=localhost;dbname=bibliotheque;charset=utf8mb4", "root", "", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
