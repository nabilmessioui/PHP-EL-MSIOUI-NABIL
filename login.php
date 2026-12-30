<?php
require 'includes/init.php';
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q = $pdo->prepare('SELECT * FROM utilisateurs WHERE login = ?');
    $q->execute([$_POST['login'] ?? '']);
    $u = $q->fetch();
    if ($u && password_verify($_POST['mdp'] ?? '', $u['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = $u['login'];
        redirect('index.php');
    }
    $erreur = 'Login ou mot de passe incorrect.';
}
require 'includes/header.php';
?>
<h1>Connexion</h1>
<p class="erreur"><?= e($erreur) ?></p>
<form method="post" class="bloc">
  <?= csrf_field() ?>
  <input name="login" placeholder="Login" required>
  <input type="password" name="mdp" placeholder="Mot de passe" required>
  <button>Se connecter</button>
</form>
<?php require 'includes/footer.php'; ?>
