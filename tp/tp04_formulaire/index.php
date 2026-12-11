<?php
require_once __DIR__ . '/../common/bootstrap.php';

$fields = ['nom', 'prenom', 'email', 'telephone', 'password', 'password2'];
$v = array_fill_keys($fields, '');
$cgu = false;
$errors = [];
$done = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération assainie des entrées avec filter_input
    foreach ($fields as $f) {
        $v[$f] = $f === 'password' || $f === 'password2'
            ? (string)filter_input(INPUT_POST, $f, FILTER_UNSAFE_RAW)
            : trim((string)filter_input(INPUT_POST, $f, FILTER_UNSAFE_RAW));
    }
    $cgu = filter_input(INPUT_POST, 'cgu') !== null;

    // Nom / prénom : lettres, espaces, apostrophes, tirets
    foreach (['nom' => 'Le nom', 'prenom' => 'Le prénom'] as $f => $label) {
        if ($v[$f] === '') $errors[$f] = "$label est obligatoire.";
        elseif (!preg_match('/^\p{L}[\p{L} \'\-]{1,49}$/u', $v[$f])) $errors[$f] = "$label ne doit contenir que des lettres (2 à 50 caractères).";
    }
    // Email
    if ($v['email'] === '') $errors['email'] = "L'email est obligatoire.";
    elseif (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = "Le format de l'email est invalide.";
    // Téléphone
    if ($v['telephone'] === '') $errors['telephone'] = 'Le téléphone est obligatoire.';
    elseif (!preg_match('/^\+?[0-9][0-9 .\-]{7,17}$/', $v['telephone'])) $errors['telephone'] = 'Téléphone invalide (ex : +212 6 12 34 56 78).';
    // Mot de passe robuste
    if ($v['password'] === '') $errors['password'] = 'Le mot de passe est obligatoire.';
    elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/', $v['password']))
        $errors['password'] = 'Au moins 8 caractères avec une majuscule, une minuscule, un chiffre et un symbole.';
    if ($v['password2'] === '') $errors['password2'] = 'Veuillez confirmer le mot de passe.';
    elseif ($v['password'] !== $v['password2']) $errors['password2'] = 'Les mots de passe ne correspondent pas.';
    // Conditions
    if (!$cgu) $errors['cgu'] = "Vous devez accepter les conditions d'utilisation.";

    if (!$errors) $done = true;
}

function err(array $errs, string $k): string { return isset($errs[$k]) ? '<span class="err">' . e($errs[$k]) . '</span>' : ''; }
function cls(array $errs, string $k): string { return isset($errs[$k]) ? 'invalid' : ''; }

page_start('TP04 — FORMULAIRE');
?>
<?php if ($done): ?>
  <h1>Inscription validée ✅</h1>
  <div class="card">
    <p>Récapitulatif de vos informations :</p>
    <dl>
      <dt>Nom</dt><dd><?= e($v['nom']) ?></dd>
      <dt>Prénom</dt><dd><?= e($v['prenom']) ?></dd>
      <dt>Email</dt><dd><?= e($v['email']) ?></dd>
      <dt>Téléphone</dt><dd><?= e($v['telephone']) ?></dd>
      <dt>Mot de passe</dt><dd><?= str_repeat('•', strlen($v['password'])) ?> (haché : <code><?= e(substr(password_hash($v['password'], PASSWORD_DEFAULT), 0, 20)) ?>…</code>)</dd>
    </dl>
    <p><a class="btn" href="index.php">Nouvelle inscription</a></p>
  </div>
<?php else: ?>
  <h1>Formulaire d'inscription</h1>
  <?php if ($errors): ?><div class="alert error">Le formulaire contient <?= count($errors) ?> erreur(s). Corrigez les champs signalés.</div><?php endif; ?>
  <form method="post" class="card" novalidate>
    <label>Nom <input name="nom" value="<?= e($v['nom']) ?>" class="<?= cls($errors, 'nom') ?>"><?= err($errors, 'nom') ?></label>
    <label>Prénom <input name="prenom" value="<?= e($v['prenom']) ?>" class="<?= cls($errors, 'prenom') ?>"><?= err($errors, 'prenom') ?></label>
    <label>Email <input name="email" type="email" value="<?= e($v['email']) ?>" class="<?= cls($errors, 'email') ?>"><?= err($errors, 'email') ?></label>
    <label>Téléphone <input name="telephone" value="<?= e($v['telephone']) ?>" class="<?= cls($errors, 'telephone') ?>"><?= err($errors, 'telephone') ?></label>
    <label>Mot de passe <input name="password" type="password" class="<?= cls($errors, 'password') ?>">
      <span class="hint">8 caractères min. : majuscule, minuscule, chiffre, symbole</span><?= err($errors, 'password') ?></label>
    <label>Confirmation <input name="password2" type="password" class="<?= cls($errors, 'password2') ?>"><?= err($errors, 'password2') ?></label>
    <label class="check"><input type="checkbox" name="cgu" value="1" <?= $cgu ? 'checked' : '' ?>> J'accepte les conditions d'utilisation</label>
    <?= err($errors, 'cgu') ?>
    <button class="btn">S'inscrire</button>
  </form>
<?php endif; ?>
<?php page_end();
