# Gestion de bibliothèque

**Étudiant(e) :** EL MSIOUI NABIL , GI 2éme année 

## Description et objectifs
Site web pour gérer les livres, les adhérents et les emprunts d'une bibliothèque.

## Technologies
HTML, CSS, PHP 8 (PDO), MySQL.

## Fonctionnalités réalisées
- Connexion de l'administrateur
- Ajout, modification, suppression et recherche de livres
- Ajout et liste des adhérents
- Prêt, retour et signalement des retards

## Fonctionnalités restantes
- Modification et suppression des adhérents
- Pagination

## Installation
1. Installer XAMPP (PHP 8 et MySQL) et copier le projet dans `htdocs`.
2. Importer `database.sql` dans phpMyAdmin (onglet Importer).
3. Copier `.env.example` en `.env` et renseigner les paramètres.
4. Créer l'administrateur : `php creer_admin.php login motdepasse`
5. Ouvrir `http://localhost/bibliotheque/login.php`
