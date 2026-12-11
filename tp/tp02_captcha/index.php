<?php
require_once __DIR__ . '/../common/bootstrap.php';
require_once __DIR__ . '/lib.php';

$mode = ($_REQUEST['mode'] ?? 'code') === 'math' ? 'math' : 'code';
$errors = [];
$success = false;
$nom = $message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($nom === '') $errors['nom'] = 'Le nom est obligatoire.';
    if ($message === '') $errors['message'] = 'Le message est obligatoire.';
    if (!captcha_check($mode, $_POST['captcha'] ?? '')) {
        $errors['captcha'] = $mode === 'math' ? 'Résultat incorrect, un nouveau calcul a été généré.'
                                              : 'Code incorrect (attention aux majuscules/minuscules), un nouveau code a été généré.';
    }
    if (!$errors) { $success = true; }
}
// Nouveau défi à chaque affichage (premier chargement, rafraîchissement, échec ou succès)
captcha_new($mode);
if ($success) { $recapNom = $nom; $recapMsg = $message; $nom = $message = ''; }

page_start('TP02 — CAPTCHA');
?>
<h1>Formulaire protégé par CAPTCHA</h1>
<p>
  Type de défi :
  <a class="btn small <?= $mode === 'code' ? '' : 'secondary' ?>" href="?mode=code">Code alphanumérique</a>
  <a class="btn small <?= $mode === 'math' ? '' : 'secondary' ?>" href="?mode=math">Calcul arithmétique</a>
</p>

<?php if ($success): ?>
  <div class="alert success">Vérification réussie : message de <strong><?= e($recapNom) ?></strong> accepté (« <?= e($recapMsg) ?> »).</div>
<?php endif; ?>

<form method="post" class="card" novalidate>
  <input type="hidden" name="mode" value="<?= e($mode) ?>">
  <label>Nom <input name="nom" value="<?= e($nom) ?>" class="<?= isset($errors['nom']) ? 'invalid' : '' ?>">
    <?php if (isset($errors['nom'])): ?><span class="err"><?= e($errors['nom']) ?></span><?php endif; ?></label>
  <label>Message <textarea name="message" rows="3" class="<?= isset($errors['message']) ? 'invalid' : '' ?>"><?= e($message) ?></textarea>
    <?php if (isset($errors['message'])): ?><span class="err"><?= e($errors['message']) ?></span><?php endif; ?></label>

  <div class="captcha">
    <?php if ($mode === 'math'): ?>
      <span class="question"><?= e($_SESSION['cap_question']) ?></span>
      <a class="btn small" href="?mode=math" title="Nouveau calcul">↻ Rafraîchir</a>
    <?php else: ?>
      <img src="image.php?t=<?= time() ?>" id="cap-img" alt="CAPTCHA">
      <button type="button" class="btn small" onclick="document.getElementById('cap-img').src='image.php?t='+Date.now()">↻ Rafraîchir</button>
    <?php endif; ?>
  </div>
  <label><?= $mode === 'math' ? 'Résultat du calcul' : 'Recopiez le code (casse respectée)' ?>
    <input name="captcha" autocomplete="off" class="<?= isset($errors['captcha']) ? 'invalid' : '' ?>">
    <?php if (isset($errors['captcha'])): ?><span class="err"><?= e($errors['captcha']) ?></span><?php endif; ?></label>
  <button class="btn">Envoyer</button>
</form>
<?php page_end();
