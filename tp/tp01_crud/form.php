<?php
// TP01 - CREATE (sans id) et UPDATE (avec ?id=) : formulaire pré-rempli en édition
require_once __DIR__ . '/../common/bootstrap.php';
$pdo = db();
$filieres = ['Informatique', 'Gestion', 'Électronique', 'Mécanique', 'Réseaux'];

$id = (int)($_GET['id'] ?? 0);
$data = ['nom' => '', 'prenom' => '', 'email' => '', 'filiere' => ''];
if ($id) {
    $st = $pdo->prepare('SELECT * FROM etudiants WHERE id = ?');
    $st->execute([$id]);
    $data = $st->fetch();
    if (!$data) { flash('Étudiant introuvable.', 'error'); header('Location: index.php'); exit; }
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nom' => trim($_POST['nom'] ?? ''),
        'prenom' => trim($_POST['prenom'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'filiere' => $_POST['filiere'] ?? '',
    ];
    if ($data['nom'] === '') $errors['nom'] = 'Le nom est obligatoire.';
    if ($data['prenom'] === '') $errors['prenom'] = 'Le prénom est obligatoire.';
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Email invalide.';
    if (!in_array($data['filiere'], $filieres, true)) $errors['filiere'] = 'Choisissez une filière.';
    if (!isset($errors['email'])) {
        $st = $pdo->prepare('SELECT COUNT(*) FROM etudiants WHERE email = ? AND id <> ?');
        $st->execute([$data['email'], $id]);
        if ($st->fetchColumn() > 0) $errors['email'] = 'Cet email est déjà utilisé.';
    }
    if (!$errors) {
        if ($id) {
            $pdo->prepare('UPDATE etudiants SET nom=?, prenom=?, email=?, filiere=? WHERE id=?')
                ->execute([$data['nom'], $data['prenom'], $data['email'], $data['filiere'], $id]);
            flash('Étudiant modifié avec succès.');
        } else {
            $pdo->prepare('INSERT INTO etudiants (nom, prenom, email, filiere) VALUES (?,?,?,?)')
                ->execute([$data['nom'], $data['prenom'], $data['email'], $data['filiere']]);
            flash('Étudiant ajouté avec succès.');
        }
        header('Location: index.php');
        exit;
    }
}
function err(array $errs, string $k): string { return isset($errs[$k]) ? '<span class="err">' . e($errs[$k]) . '</span>' : ''; }

page_start('TP01 — ' . ($id ? 'Modifier' : 'Ajouter'));
?>
<h1><?= $id ? 'Modifier' : 'Ajouter' ?> un étudiant</h1>
<form method="post" class="card" novalidate>
  <label>Nom <input name="nom" value="<?= e($data['nom']) ?>" class="<?= isset($errors['nom']) ? 'invalid' : '' ?>"><?= err($errors, 'nom') ?></label>
  <label>Prénom <input name="prenom" value="<?= e($data['prenom']) ?>" class="<?= isset($errors['prenom']) ? 'invalid' : '' ?>"><?= err($errors, 'prenom') ?></label>
  <label>Email <input type="email" name="email" value="<?= e($data['email']) ?>" class="<?= isset($errors['email']) ? 'invalid' : '' ?>"><?= err($errors, 'email') ?></label>
  <label>Filière
    <select name="filiere" class="<?= isset($errors['filiere']) ? 'invalid' : '' ?>">
      <option value="">-- Choisir --</option>
      <?php foreach ($filieres as $f): ?><option <?= $data['filiere'] === $f ? 'selected' : '' ?>><?= e($f) ?></option><?php endforeach; ?>
    </select><?= err($errors, 'filiere') ?>
  </label>
  <div><button class="btn"><?= $id ? 'Enregistrer' : 'Ajouter' ?></button> <a class="btn secondary" href="index.php">Annuler</a></div>
</form>
<?php page_end();
