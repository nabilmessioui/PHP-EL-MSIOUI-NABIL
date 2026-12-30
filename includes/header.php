<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bibliothèque</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
  <strong>Bibliothèque</strong>
  <?php if (!empty($_SESSION['user'])): ?>
  <nav>
    <a href="index.php">Accueil</a>
    <a href="livres.php">Livres</a>
    <a href="adherents.php">Adhérents</a>
    <a href="emprunts.php">Emprunts</a>
    <a href="logout.php">Déconnexion</a>
  </nav>
  <?php endif; ?>
</header>
<main>
