<?php
require 'includes/init.php';
require_login();
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Transaction : l'emprunt et le stock changent ensemble
    $pdo->beginTransaction();
    if (isset($_POST['retour'])) {
        $id = (int)$_POST['retour'];
        $q = $pdo->prepare('UPDATE emprunts SET date_retour = CURDATE() WHERE id = ? AND date_retour IS NULL');
        $q->execute([$id]);
        if ($q->rowCount()) {
            $pdo->prepare('UPDATE livres SET quantite = quantite + 1 WHERE id = (SELECT livre_id FROM emprunts WHERE id = ?)')->execute([$id]);
        }
    } else {
        $livre = (int)($_POST['livre'] ?? 0);
        $q = $pdo->prepare('UPDATE livres SET quantite = quantite - 1 WHERE id = ? AND quantite > 0');
        $q->execute([$livre]);
        if ($q->rowCount()) {
            $pdo->prepare('INSERT INTO emprunts (livre_id, adherent_id, date_emprunt, date_prevue) VALUES (?,?,CURDATE(), CURDATE() + INTERVAL 14 DAY)')
                ->execute([$livre, (int)($_POST['adherent'] ?? 0)]);
        } else {
            $erreur = 'Aucun exemplaire disponible.';
        }
    }
    $pdo->commit();
    if ($erreur === '') redirect('emprunts.php');
}
$liste = $pdo->query('SELECT e.*, l.titre, a.nom FROM emprunts e JOIN livres l ON l.id = e.livre_id JOIN adherents a ON a.id = e.adherent_id ORDER BY e.date_retour IS NOT NULL, e.date_prevue');
require 'includes/header.php';
?>
<h1>Emprunts</h1>
<p class="erreur"><?= e($erreur) ?></p>
<form method="post" class="bloc">
  <?= csrf_field() ?>
  <select name="livre" required>
    <option value="">Choisir un livre</option>
    <?php foreach ($pdo->query('SELECT id, titre FROM livres WHERE quantite > 0 ORDER BY titre') as $l): ?>
    <option value="<?= (int)$l['id'] ?>"><?= e($l['titre']) ?></option>
    <?php endforeach; ?>
  </select>
  <select name="adherent" required>
    <option value="">Choisir un adhérent</option>
    <?php foreach ($pdo->query('SELECT id, nom FROM adherents ORDER BY nom') as $a): ?>
    <option value="<?= (int)$a['id'] ?>"><?= e($a['nom']) ?></option>
    <?php endforeach; ?>
  </select>
  <button>Prêter</button>
</form>
<div class="table"><table>
  <tr><th>Livre</th><th>Adhérent</th><th>À rendre le</th><th>État</th></tr>
  <?php foreach ($liste as $r): ?>
  <tr>
    <td><?= e($r['titre']) ?></td><td><?= e($r['nom']) ?></td><td><?= e($r['date_prevue']) ?></td>
    <td>
      <?php if ($r['date_retour']): ?>Rendu le <?= e($r['date_retour']) ?>
      <?php else: ?>
        <?= $r['date_prevue'] < date('Y-m-d') ? '<span class="erreur">En retard</span>' : '' ?>
        <form method="post"><?= csrf_field() ?><button name="retour" value="<?= (int)$r['id'] ?>">Retourner</button></form>
      <?php endif; ?>
    </td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php require 'includes/footer.php'; ?>
