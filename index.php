<?php
require 'includes/init.php';
require_login();
$livres = $pdo->query('SELECT COUNT(*) FROM livres')->fetchColumn();
$adherents = $pdo->query('SELECT COUNT(*) FROM adherents')->fetchColumn();
$encours = $pdo->query('SELECT COUNT(*) FROM emprunts WHERE date_retour IS NULL')->fetchColumn();
require 'includes/header.php';
?>
<h1>Tableau de bord</h1>
<div class="stats">
  <a href="livres.php"><b><?= $livres ?></b>Livres</a>
  <a href="adherents.php"><b><?= $adherents ?></b>Adhérents</a>
  <a href="emprunts.php"><b><?= $encours ?></b>Emprunts en cours</a>
</div>
<?php require 'includes/footer.php'; ?>
