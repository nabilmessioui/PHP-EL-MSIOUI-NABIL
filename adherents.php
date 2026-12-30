<?php
require 'includes/init.php';
require_login();
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    if ($nom === '' || !$email) {
        $erreur = 'Nom ou e-mail invalide.';
    } else {
        try {
            $pdo->prepare('INSERT INTO adherents (nom, email) VALUES (?,?)')->execute([$nom, $email]);
            redirect('adherents.php');
        } catch (PDOException $ex) {
            $erreur = 'Cet e-mail existe déjà.';
        }
    }
}
require 'includes/header.php';
?>
<h1>Adhérents</h1>
<p class="erreur"><?= e($erreur) ?></p>
<form method="post" class="bloc">
  <?= csrf_field() ?>
  <input name="nom" placeholder="Nom complet" required>
  <input type="email" name="email" placeholder="E-mail" required>
  <button>Ajouter</button>
</form>
<div class="table"><table>
  <tr><th>Nom</th><th>E-mail</th></tr>
  <?php foreach ($pdo->query('SELECT * FROM adherents ORDER BY nom') as $a): ?>
  <tr><td><?= e($a['nom']) ?></td><td><?= e($a['email']) ?></td></tr>
  <?php endforeach; ?>
</table></div>
<?php require 'includes/footer.php'; ?>
