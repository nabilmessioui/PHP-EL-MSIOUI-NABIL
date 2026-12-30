<?php require 'includes/header.php';
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if ($_POST['action'] === 'ajouter') {
            $pdo->prepare("INSERT INTO membres (nom,email) VALUES (?,?)")->execute([$_POST['nom'], $_POST['email']]);
        } elseif ($_POST['action'] === 'supprimer') {
            $pdo->prepare("DELETE FROM membres WHERE id=?")->execute([$_POST['id']]);
        }
    } catch (PDOException $ex) {
        $erreur = "Impossible de supprimer : ce membre a des emprunts.";
    }
}
$membres = $pdo->query("SELECT * FROM membres ORDER BY nom")->fetchAll();
?>
<h1>Membres</h1>
<?php if ($erreur): ?><div class="msg"><?= e($erreur) ?></div><?php endif; ?>
<form method="post" class="box">
  <input type="hidden" name="action" value="ajouter">
  <input name="nom" placeholder="Nom complet" required>
  <input name="email" type="email" placeholder="Email">
  <button>Ajouter</button>
</form>
<input id="search" placeholder="🔍 Rechercher..." style="width:100%;margin-bottom:10px">
<div class="table-wrap"><table>
  <thead><tr><th>Nom</th><th>Email</th><th>Action</th></tr></thead>
  <tbody>
  <?php foreach ($membres as $m): ?>
    <tr>
      <td><?= e($m['nom']) ?></td><td><?= e($m['email']) ?></td>
      <td>
        <form method="post" class="delete">
          <input type="hidden" name="action" value="supprimer">
          <input type="hidden" name="id" value="<?= $m['id'] ?>">
          <button class="danger">Supprimer</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php require 'includes/footer.php'; ?>
