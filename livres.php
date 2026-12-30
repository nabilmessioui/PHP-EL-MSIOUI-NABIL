<?php
require 'includes/init.php';
require_login();
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'supprimer') {
        try {
            $pdo->prepare('DELETE FROM livres WHERE id = ?')->execute([$id]);
            redirect('livres.php');
        } catch (PDOException $ex) {
            $erreur = 'Impossible : ce livre figure dans des emprunts.';
        }
    } else {
        $data = [trim($_POST['titre'] ?? ''), trim($_POST['auteur'] ?? ''), max(0, (int)($_POST['quantite'] ?? 0))];
        if ($data[0] === '' || $data[1] === '') {
            $erreur = 'Titre et auteur obligatoires.';
        } else {
            $sql = $id ? 'UPDATE livres SET titre=?, auteur=?, quantite=? WHERE id=?'
                       : 'INSERT INTO livres (titre, auteur, quantite) VALUES (?,?,?)';
            if ($id) $data[] = $id;
            $pdo->prepare($sql)->execute($data);
            redirect('livres.php');
        }
    }
}

$edit = ['id' => 0, 'titre' => '', 'auteur' => '', 'quantite' => 1];
if (isset($_GET['modifier'])) {
    $q = $pdo->prepare('SELECT * FROM livres WHERE id = ?');
    $q->execute([(int)$_GET['modifier']]);
    $edit = $q->fetch() ?: $edit;
}
$recherche = trim($_GET['q'] ?? '');
$q = $pdo->prepare('SELECT * FROM livres WHERE titre LIKE ? OR auteur LIKE ? ORDER BY titre');
$q->execute(["%$recherche%", "%$recherche%"]);
require 'includes/header.php';
?>
<h1>Livres</h1>
<p class="erreur"><?= e($erreur) ?></p>
<form method="post" action="livres.php" class="bloc">
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= (int)$edit['id'] ?>">
  <input name="titre" placeholder="Titre" value="<?= e($edit['titre']) ?>" required>
  <input name="auteur" placeholder="Auteur" value="<?= e($edit['auteur']) ?>" required>
  <input type="number" name="quantite" min="0" value="<?= (int)$edit['quantite'] ?>" title="Quantité disponible">
  <button><?= $edit['id'] ? 'Enregistrer' : 'Ajouter' ?></button>
</form>
<form class="bloc">
  <input name="q" placeholder="Titre ou auteur" value="<?= e($recherche) ?>">
  <button>Rechercher</button>
</form>
<div class="table"><table>
  <tr><th>Titre</th><th>Auteur</th><th>Disponibles</th><th>Actions</th></tr>
  <?php foreach ($q as $l): ?>
  <tr>
    <td><?= e($l['titre']) ?></td><td><?= e($l['auteur']) ?></td><td><?= (int)$l['quantite'] ?></td>
    <td>
      <a href="?modifier=<?= (int)$l['id'] ?>">Modifier</a>
      <form method="post" onsubmit="return confirm('Supprimer ce livre ?')">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$l['id'] ?>">
        <button name="action" value="supprimer">Supprimer</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php require 'includes/footer.php'; ?>
