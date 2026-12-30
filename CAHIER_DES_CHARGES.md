# Cahier des charges — Gestion de bibliothèque

## Besoin
Remplacer le suivi sur papier des livres et des emprunts.

## Acteur
Le bibliothécaire (administrateur).

## Fonctions
- S'authentifier
- Gérer et rechercher les livres
- Enregistrer les adhérents
- Enregistrer les prêts (14 jours) et les retours

## Règles
- Pas de prêt si aucun exemplaire n'est disponible.
- Un livre présent dans des emprunts ne peut pas être supprimé.

## Contraintes
PHP, MySQL, PDO avec requêtes préparées, mots de passe hachés.
