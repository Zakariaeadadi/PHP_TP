<?php
require_once __DIR__ . '/auth.php';
if (is_logged()) { header('Location: profil.php'); exit; }

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $st = db()->prepare('SELECT * FROM membres WHERE username = ?');
    $st->execute([$username]);
    $m = $st->fetch();
    if ($m && password_verify($_POST['password'] ?? '', $m['password'])) {
        session_regenerate_id(true);                    // protège contre la fixation de session
        $_SESSION['membre_id'] = (int)$m['id'];
        $_SESSION['username'] = $m['username'];
        $_SESSION['login_time'] = time();
        header('Location: profil.php');
        exit;
    }
    $error = 'Identifiant ou mot de passe incorrect.';  // message volontairement générique
}
page_start('TP05 — Connexion');
?>
<h1>Connexion</h1>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="card">
  <label>Identifiant <input name="username" value="<?= e($username) ?>" required autofocus></label>
  <label>Mot de passe <input type="password" name="password" required></label>
  <button class="btn">Se connecter</button>
  <span class="hint">Première utilisation ? Lancez d'abord <a href="setup.php">setup.php</a> (admin / Admin@123).</span>
</form>
<?php page_end();
