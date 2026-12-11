<?php
// TP01 - READ (liste + recherche + tri) et DELETE
require_once __DIR__ . '/../common/bootstrap.php';
$pdo = db();

// DELETE (POST + CSRF) ; la confirmation est demandée côté navigateur (confirm)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $pdo->prepare('DELETE FROM etudiants WHERE id = ?')->execute([(int)($_POST['delete_id'] ?? 0)]);
    flash('Étudiant supprimé avec succès.');
    header('Location: index.php');
    exit;
}

$cols = ['id' => '#', 'nom' => 'Nom', 'prenom' => 'Prénom', 'email' => 'Email', 'filiere' => 'Filière'];
$sort = $_GET['sort'] ?? 'id';
if (!isset($cols[$sort])) $sort = 'id';                       // liste blanche : pas d'injection dans ORDER BY
$dir = (($_GET['dir'] ?? 'desc') === 'asc') ? 'ASC' : 'DESC';
$q = trim($_GET['q'] ?? '');
$like = '%' . $q . '%';

$st = $pdo->prepare("SELECT * FROM etudiants WHERE nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR filiere LIKE ? ORDER BY $sort $dir");
$st->execute([$like, $like, $like, $like]);
$rows = $st->fetchAll();

function sort_link(string $col, string $label, string $sort, string $dir, string $q): string {
    $next = ($sort === $col && $dir === 'ASC') ? 'desc' : 'asc';
    $arrow = $sort === $col ? ($dir === 'ASC' ? ' ▲' : ' ▼') : '';
    return '<a href="?' . e(http_build_query(['q' => $q, 'sort' => $col, 'dir' => $next])) . '">' . e($label) . $arrow . '</a>';
}

page_start('TP01 — CRUD');
?>
<h1>Étudiants <small>(<?= count($rows) ?>)</small></h1>
<div class="toolbar">
  <form method="get" class="inline">
    <input name="q" placeholder="Rechercher..." value="<?= e($q) ?>">
    <button class="btn small">Rechercher</button>
    <?php if ($q !== ''): ?><a class="btn small secondary" href="index.php">Réinitialiser</a><?php endif; ?>
  </form>
  <a class="btn" href="form.php">+ Ajouter un étudiant</a>
</div>
<table>
  <thead><tr>
    <?php foreach ($cols as $c => $label): ?><th><?= sort_link($c, $label, $sort, $dir, $q) ?></th><?php endforeach; ?>
    <th>Actions</th>
  </tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= (int)$r['id'] ?></td>
      <td><?= e($r['nom']) ?></td>
      <td><?= e($r['prenom']) ?></td>
      <td><?= e($r['email']) ?></td>
      <td><?= e($r['filiere']) ?></td>
      <td class="actions">
        <a class="btn small" href="form.php?id=<?= (int)$r['id'] ?>">Modifier</a>
        <form method="post" class="inline" onsubmit="return confirm('Voulez-vous vraiment supprimer <?= e(addslashes($r['prenom'] . ' ' . $r['nom'])) ?> ?')">
          <?= csrf_field() ?>
          <input type="hidden" name="delete_id" value="<?= (int)$r['id'] ?>">
          <button class="btn small danger">Supprimer</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="6" class="empty">Aucun résultat.</td></tr><?php endif; ?>
  </tbody>
</table>
<?php page_end();
